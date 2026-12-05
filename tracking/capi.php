<?php
declare(strict_types=1);
/** Local outbox. Never send a Purchase without verified paid order. */
function od_capi_sdk():bool {
    static $ready=null;
    if($ready!==null)return $ready;
    try{
        $file=__DIR__.'/vendor/autoload.php';
        if(is_file($file))require_once $file;
        return $ready=class_exists(\FacebookAds\ParamBuilder::class)&&class_exists(\FacebookAds\Object\ServerSide\EventRequest::class);
    }catch(Throwable $e){return $ready=false;}
}
function od_capi_token():string{
    $private=dirname(__DIR__,3).'/odonto-env.php';
    if(is_file($private))require_once $private;
    return trim(defined('OD_META_CAPI_TOKEN')?(string)constant('OD_META_CAPI_TOKEN'):(string)(getenv('OD_META_CAPI_TOKEN')?:''));
}
function od_capi_cookie($v):string{
    return is_string($v)&&strlen($v)<=600&&preg_match('/^fb\.[0-9]+\.[0-9]+\.[A-Za-z0-9._-]+$/D',$v)?$v:'';
}
function od_capi_capture_landing():void{
    try{
        if(($_SERVER['REQUEST_METHOD']??'')!=='GET'||!in_array($_GET['page']??'inicio',['inicio','checkout'],true)||isset($_GET['odtc_status']))return;
        $click=$_GET['fbclid']??null;
        if(!is_string($click)||!preg_match('/^[A-Za-z0-9_-]{5,512}$/D',$click))return;
        $old=$_SESSION['od_capi_click']??[];
        if(is_array($old)&&($old['click']??'')===$click&&time()-(int)($old['seen']??0)<604800)return;
        $fbc='';$existing=od_capi_cookie($_COOKIE['_fbc']??null);
        if($existing!==''&&(explode('.',$existing)[3]??'')===$click)$fbc=$existing;
        if(!$fbc&&od_capi_sdk()){
            $builder=new \FacebookAds\ParamBuilder(['odontonegocios.com']);
            $builder->processRequest('odontonegocios.com',['fbclid'=>$click],['_fbc'=>$existing],null,null,$_SERVER['REMOTE_ADDR']??null);
            $candidate=od_capi_cookie($builder->getFbc());
            if($candidate!==''&&(explode('.',$candidate)[3]??'')===$click)$fbc=$candidate;
        }
        if(!$fbc)$fbc='fb.1.'.(string)(int)floor(microtime(true)*1000).'.'.$click;
        $_SESSION['od_capi_click']=['click'=>$click,'fbc'=>$fbc,'seen'=>time()];
    }catch(Throwable $e){error_log('[Odonto CAPI] click capture failed');}
}
function od_capi_session_fbc(string $cookie,int $now):string{
    $touch=$_SESSION['od_capi_click']??null;
    if(!is_array($touch)||$now-(int)($touch['seen']??0)>604800||$now<(int)($touch['seen']??0))return $cookie;
    return od_capi_cookie($touch['fbc']??null)?:$cookie;
}
function od_capi_schema(PDO $db):void{
    $db->exec("CREATE TABLE IF NOT EXISTS od_meta_delivery_queue (
        order_id TEXT PRIMARY KEY,event_time INTEGER NOT NULL,attempts INTEGER NOT NULL DEFAULT 0,
        next_at INTEGER NOT NULL,lease_until INTEGER NOT NULL DEFAULT 0,lease_token TEXT NOT NULL DEFAULT '',
        state TEXT NOT NULL DEFAULT 'pending',last_http INTEGER NOT NULL DEFAULT 0,
        last_code INTEGER NOT NULL DEFAULT 0,last_subcode INTEGER NOT NULL DEFAULT 0,
        last_reason TEXT NOT NULL DEFAULT '',transport TEXT NOT NULL DEFAULT '',sent_at INTEGER)");
    $db->exec("CREATE INDEX IF NOT EXISTS od_meta_delivery_due ON od_meta_delivery_queue(state,next_at)");
    $db->exec("CREATE TABLE IF NOT EXISTS od_meta_worker_health (id INTEGER PRIMARY KEY CHECK(id=1),checked_at INTEGER NOT NULL,token_present INTEGER NOT NULL,sdk_present INTEGER NOT NULL,curl_present INTEGER NOT NULL)");
}
function od_capi_enqueue(PDO $db,string $id,int $now):void{
    od_capi_schema($db);
    // Existing accepted events must never be replayed. Old paid orders are not auto-imported.
    $q=$db->prepare("INSERT OR IGNORE INTO od_meta_delivery_queue(order_id,event_time,next_at)
      SELECT o.id,?,? FROM od_orders o WHERE o.id=? AND o.status='paid'
      AND EXISTS(SELECT 1 FROM od_meta_checkout_tracking m WHERE m.order_id=o.id AND m.consent=1 AND m.sent_at IS NULL)");
    $q->execute([$now,$now,$id]);
}
function od_capi_event(array $r):array{
    $user=[];$em=strtolower(trim((string)$r['buyer_email']));if(filter_var($em,FILTER_VALIDATE_EMAIL))$user['em']=[hash('sha256',$em)];
    if(!empty($r['user_agent']))$user['client_user_agent']=(string)$r['user_agent'];
    if(filter_var($r['ip']??'',FILTER_VALIDATE_IP))$user['client_ip_address']=$r['ip'];
    foreach(['fbp','fbc'] as $key)if($v=od_capi_cookie($r[$key]??null))$user[$key]=$v;
    if(!empty($r['buyer_phone'])&&($phone=od_funnel_phone_hash((string)$r['buyer_phone'])))$user['ph']=[$phone];
    return ['event_name'=>'Purchase','event_time'=>(int)$r['event_time'],'event_id'=>od_meta_purchase_id((string)$r['order_id']),
        'action_source'=>'website','event_source_url'=>'https://odontonegocios.com/rdc/?page=pedido',
        'user_data'=>$user,'custom_data'=>['currency'=>'BRL','value'=>(int)$r['amount_cents']/100,'content_type'=>'product','content_ids'=>['kit-rdc']]];
}
function od_capi_send(array $r,string $token):array{
    if($token==='')return ['ok'=>false,'reason'=>'token_missing'];
    return od_capi_send_event(od_capi_event($r),$token);
}
function od_capi_send_event(array $event,string $token):array{
    if($token==='')return ['ok'=>false,'reason'=>'token_missing'];
    // Prefer SDK with bounded cURL timeout. Fallback only if SDK unavailable before sending.
    if(od_capi_sdk()){
        try{
            \FacebookAds\Api::init(null,null,$token,false);
            $api=\FacebookAds\Api::instance();
            $api->setDefaultGraphVersion('25.0');
            $adapter=$api->getHttpClient()->getAdapter();
            $opts=$adapter->getOpts();$opts[CURLOPT_CONNECTTIMEOUT]=2;$opts[CURLOPT_TIMEOUT]=5;$opts[CURLOPT_SSL_VERIFYPEER]=true;
            $adapter->setOpts($opts);
            $u=new \FacebookAds\Object\ServerSide\UserData();
            if(!empty($event['user_data']['em']))$u->setEmails($event['user_data']['em']);
            if(!empty($event['user_data']['ph']))$u->setPhones($event['user_data']['ph']);
            foreach(['client_user_agent'=>'setClientUserAgent','client_ip_address'=>'setClientIpAddress','fbp'=>'setFbp','fbc'=>'setFbc'] as $key=>$method)
                if(isset($event['user_data'][$key]))$u->$method($event['user_data'][$key]);
            $e=(new \FacebookAds\Object\ServerSide\Event())->setEventName($event['event_name'])->setEventTime($event['event_time'])->setEventId($event['event_id'])->setEventSourceUrl($event['event_source_url'])->setActionSource('website')->setUserData($u);
            if(isset($event['custom_data'])){
                $c=(new \FacebookAds\Object\ServerSide\CustomData())->setCurrency('BRL')->setValue($event['custom_data']['value'])->setContentType('product')->setContentIds(['kit-rdc']);
                $e->setCustomData($c);
            }
            $response=(new \FacebookAds\Object\ServerSide\EventRequest(OD_META_PIXEL_ID))->setEvents([$e])->execute();
            $ok=(int)$response->getEventsReceived()>0;
            return ['ok'=>$ok,'http'=>200,'reason'=>$ok?'accepted':'no_events','transport'=>'sdk'];
        }catch(Throwable $e){
            // Never include exception message or payload (may contain token/PII).
            $http=method_exists($e,'getHttpStatusCode')?(int)$e->getHttpStatusCode():0;
            $sub=method_exists($e,'getErrorSubcode')?(int)$e->getErrorSubcode():0;
            return ['ok'=>false,'http'=>$http,'code'=>(int)$e->getCode(),'subcode'=>$sub,'reason'=>'sdk_error','transport'=>'sdk'];
        }
    }
    if(!function_exists('curl_init'))return ['ok'=>false,'reason'=>'curl_missing'];
    $body=json_encode(['data'=>[$event]],JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES);
    $ch=curl_init('https://graph.facebook.com/v25.0/'.OD_META_PIXEL_ID.'/events');
    curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$body,CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$token,'Content-Type: application/json'],CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>2,CURLOPT_TIMEOUT=>5,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_FOLLOWLOCATION=>false]);
    $response=curl_exec($ch);$http=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);$errno=curl_errno($ch);curl_close($ch);
    $p=is_string($response)?json_decode($response,true):null;
    $ok=$http>=200&&$http<300&&is_array($p)&&(int)($p['events_received']??0)>0;
    return ['ok'=>$ok,'http'=>$http,'code'=>(int)($p['error']['code']??0),'subcode'=>(int)($p['error']['error_subcode']??0),'reason'=>$ok?'accepted':($errno?'network_error':'api_rejected'),'transport'=>'curl'];
}
function od_capi_attempt(PDO $db,string $id,int $now,callable $send):bool{
    // Stop retrying after 24h: conservatively inside Meta's browser/server deduplication window.
    $db->prepare("UPDATE od_meta_delivery_queue SET state='expired',last_reason='retry_window_elapsed' WHERE order_id=? AND state='pending' AND event_time<? AND lease_until<=?")->execute([$id,$now-86400,$now]);
    $lease=bin2hex(random_bytes(12));
    $q=$db->prepare("UPDATE od_meta_delivery_queue SET lease_until=?,lease_token=?,attempts=attempts+1
      WHERE order_id=? AND state='pending' AND next_at<=? AND lease_until<=? AND event_time>=?
      AND EXISTS(SELECT 1 FROM od_orders o WHERE o.id=order_id AND o.status='paid')
      AND EXISTS(SELECT 1 FROM od_meta_checkout_tracking m WHERE m.order_id=od_meta_delivery_queue.order_id AND m.consent=1 AND m.sent_at IS NULL)");
    $q->execute([$now+90,$lease,$id,$now,$now,$now-86400]);if($q->rowCount()!==1)return false;
    $q=$db->prepare("SELECT q.*,o.buyer_email,o.amount_cents,m.user_agent,m.ip,m.fbp,m.fbc FROM od_meta_delivery_queue q JOIN od_orders o ON o.id=q.order_id JOIN od_meta_checkout_tracking m ON m.order_id=q.order_id WHERE q.order_id=? AND q.lease_token=? AND o.status='paid' AND m.consent=1 AND m.sent_at IS NULL");
    $q->execute([$id,$lease]);$row=$q->fetch(PDO::FETCH_ASSOC);
    if(!$row){$db->prepare("UPDATE od_meta_delivery_queue SET state='skipped',lease_until=0,lease_token='',last_reason='no_longer_eligible' WHERE order_id=? AND lease_token=?")->execute([$id,$lease]);return false;}
    try{$row['buyer_phone']=od_funnel_authorized_phone($db,$id);}catch(Throwable $e){}
    try{$result=$send($row);}catch(Throwable $e){$result=['ok'=>false,'reason'=>'transport_exception'];}
    $ok=($result['ok']??false)===true;
    $reason=(string)($result['reason']??'unknown');if(!preg_match('/^[a-z_]{1,40}$/D',$reason))$reason='unknown';
    $transport=(string)($result['transport']??'');if(!in_array($transport,['sdk','curl'],true))$transport='';
    $next=$now+min(3600,60*(2**min(6,(int)$row['attempts'])));
    $db->beginTransaction();
    try{
        $q=$db->prepare("UPDATE od_meta_delivery_queue SET state=?,next_at=?,lease_until=0,lease_token='',last_http=?,last_code=?,last_subcode=?,last_reason=?,transport=?,sent_at=? WHERE order_id=? AND lease_token=?");
        $q->execute([$ok?'sent':'pending',$next,(int)($result['http']??0),(int)($result['code']??0),(int)($result['subcode']??0),$reason,$transport,$ok?$now:null,$id,$lease]);
        if($ok&&$q->rowCount()===1)$db->prepare("UPDATE od_meta_checkout_tracking SET sent_at=CURRENT_TIMESTAMP,sending_at=NULL WHERE order_id=? AND sent_at IS NULL")->execute([$id]);
        $db->commit();
    }catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
    return $ok;
}
function od_capi_tick(PDO $db,int $now,callable $send,int $limit=5):array{
    od_capi_schema($db);
    $db->prepare("UPDATE od_meta_delivery_queue SET state='expired',last_reason='retry_window_elapsed' WHERE state='pending' AND event_time<? AND lease_until<=?")->execute([$now-86400,$now]);
    $db->exec("UPDATE od_meta_delivery_queue SET state='skipped',last_reason='no_longer_eligible' WHERE state='pending' AND lease_until<=strftime('%s','now') AND (NOT EXISTS(SELECT 1 FROM od_orders o WHERE o.id=od_meta_delivery_queue.order_id AND o.status='paid') OR NOT EXISTS(SELECT 1 FROM od_meta_checkout_tracking m WHERE m.order_id=od_meta_delivery_queue.order_id AND m.consent=1 AND m.sent_at IS NULL))");
    $q=$db->prepare("SELECT order_id FROM od_meta_delivery_queue WHERE state='pending' AND next_at<=? AND lease_until<=? ORDER BY next_at LIMIT ".max(1,min(10,$limit)));
    $q->execute([$now,$now]);$ids=$q->fetchAll(PDO::FETCH_COLUMN);
    $sent=0;foreach($ids as $id)if(od_capi_attempt($db,(string)$id,$now,$send))$sent++;
    return ['checked'=>count($ids),'sent'=>$sent];
}
function od_capi_health(PDO $db):array{
    od_capi_schema($db);
    return ['sdk'=>od_capi_sdk(),'token'=>od_capi_token()!=='','curl'=>function_exists('curl_init'),
      'worker'=>$db->query('SELECT * FROM od_meta_worker_health WHERE id=1')->fetch(PDO::FETCH_ASSOC)?:null,
      'states'=>$db->query('SELECT state,COUNT(*) AS qty FROM od_meta_delivery_queue GROUP BY state')->fetchAll(PDO::FETCH_ASSOC),
      'errors'=>$db->query("SELECT state,last_reason,last_http,last_code,last_subcode,attempts,transport FROM od_meta_delivery_queue ORDER BY event_time DESC LIMIT 15")->fetchAll(PDO::FETCH_ASSOC)];
}
