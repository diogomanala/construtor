<?php
declare(strict_types=1);
/** Optional measurement, separate from payment and clinical data. */
function od_funnel_choice():string{
    $v=$_COOKIE['od_meta_choice']??'';
    return is_string($v)&&preg_match('/^(?:no|yes\.[a-f0-9]{32})$/D',$v)?$v:'';
}
function od_funnel_opted_in():bool{return str_starts_with(od_funnel_choice(),'yes.');}
function od_funnel_phone_hash(string $phone):string{
    $p=preg_replace('/\D/','',$phone);
    if(strlen($p)===10||strlen($p)===11)$p='55'.$p;
    return preg_match('/^55[1-9][0-9][2-9][0-9]{7,8}$/D',$p)?hash('sha256',$p):'';
}
function od_funnel_schema(PDO $db):void{
    $db->exec("CREATE TABLE IF NOT EXISTS od_meta_funnel_queue(event_id TEXT PRIMARY KEY,event_name TEXT NOT NULL,event_time INTEGER NOT NULL,choice_ref TEXT NOT NULL,payload TEXT NOT NULL,state TEXT NOT NULL DEFAULT 'pending',attempts INTEGER NOT NULL DEFAULT 0,next_at INTEGER NOT NULL,lease_until INTEGER NOT NULL DEFAULT 0,lease_token TEXT NOT NULL DEFAULT '',last_http INTEGER NOT NULL DEFAULT 0,last_code INTEGER NOT NULL DEFAULT 0,last_reason TEXT NOT NULL DEFAULT '',sent_at INTEGER)");
    $db->exec("CREATE INDEX IF NOT EXISTS od_meta_funnel_due ON od_meta_funnel_queue(state,next_at)");
    $db->exec("CREATE TABLE IF NOT EXISTS od_meta_order_authorizations(order_id TEXT PRIMARY KEY,choice_ref TEXT NOT NULL,authorized_at INTEGER NOT NULL)");
}
function od_funnel_authorized_phone(PDO $db,string $id):string{
    $q=$db->prepare("SELECT buyer_phone FROM od_order_contacts c JOIN od_meta_order_authorizations a ON a.order_id=c.order_id JOIN od_meta_checkout_tracking m ON m.order_id=c.order_id WHERE c.order_id=? AND m.consent=1");
    $q->execute([$id]);return (string)($q->fetchColumn()?:'');
}
function od_funnel_revoke(PDO $db,string $choice):void{
    if(!str_starts_with($choice,'yes.'))return;
    od_funnel_schema($db);$ref=hash('sha256',$choice);
    $db->prepare("UPDATE od_meta_funnel_queue SET state='revoked',payload='' WHERE choice_ref=? AND state='pending'")->execute([$ref]);
    $exists=$db->query("SELECT 1 FROM sqlite_master WHERE type='table' AND name='od_meta_checkout_tracking'")->fetchColumn();
    if($exists)$db->prepare("UPDATE od_meta_checkout_tracking SET consent=0,fbp='',fbc='',user_agent='',ip='' WHERE sent_at IS NULL AND order_id IN (SELECT order_id FROM od_meta_order_authorizations WHERE choice_ref=?)")->execute([$ref]);
    $db->prepare("DELETE FROM od_meta_order_authorizations WHERE choice_ref=?")->execute([$ref]);
}
function od_funnel_page(string $page):array{
    $now=time();$tickets=$_SESSION['od_meta_tickets']??[];
    if(!is_array($tickets))$tickets=[];
    $tickets=array_filter($tickets,static fn($t)=>is_array($t)&&($t['at']??0)>=$now-1800);
    $key=bin2hex(random_bytes(16));$events=['PageView'=>'od_page_'.bin2hex(random_bytes(16))];
    if($page==='inicio')$events['ViewContent']='od_view_'.bin2hex(random_bytes(16));
    if($page==='checkout')$events['InitiateCheckout']='od_checkout_'.bin2hex(random_bytes(16));
    $click=$_GET['fbclid']??'';if(!is_string($click)||!preg_match('/^[A-Za-z0-9_-]{5,512}$/D',$click))$click='';
    $tickets[$key]=['at'=>$now,'page'=>$page,'events'=>$events,'used'=>false,'click'=>$click];
    $_SESSION['od_meta_tickets']=array_slice($tickets,-12,null,true);
    return ['ticket'=>$key,'events'=>$events];
}
function od_funnel_user():array{
    $u=[];$ua=substr((string)($_SERVER['HTTP_USER_AGENT']??''),0,400);if($ua!=='')$u['client_user_agent']=$ua;
    $ip=(string)($_SERVER['REMOTE_ADDR']??'');if(filter_var($ip,FILTER_VALIDATE_IP))$u['client_ip_address']=$ip;
    $fbp=od_capi_cookie($_COOKIE['_fbp']??'');$fbc=od_capi_session_fbc(od_capi_cookie($_COOKIE['_fbc']??''),time());
    if($fbp!=='')$u['fbp']=$fbp;if($fbc!=='')$u['fbc']=$fbc;
    return $u;
}
function od_funnel_events(PDO $db,array $ticket,string $choice,array $user,int $now):int{
    if(!preg_match('/^yes\.[a-f0-9]{32}$/D',$choice)||empty($user)||$now-(int)$ticket['at']>1800)return 0;
    $page=$ticket['page'];if(!in_array($page,['inicio','checkout','pedido'],true))return 0;
    od_funnel_schema($db);$ref=hash('sha256',$choice);
    $q=$db->prepare("INSERT OR IGNORE INTO od_meta_funnel_queue(event_id,event_name,event_time,choice_ref,payload,next_at) VALUES(?,?,?,?,?,?)");$n=0;
    foreach($ticket['events'] as $name=>$id){
        if(!in_array($name,['PageView','ViewContent','InitiateCheckout'],true)||!preg_match('/^od_(?:page|view|checkout)_[a-f0-9]{32}$/D',$id))continue;
        $ev=['event_name'=>$name,'event_time'=>$now,'event_id'=>$id,'action_source'=>'website','event_source_url'=>'https://odontonegocios.com/rdc/?page='.$page,'user_data'=>$user];
        if($name!=='PageView')$ev['custom_data']=['currency'=>'BRL','value'=>67.0,'content_type'=>'product','content_ids'=>['kit-rdc']];
        $q->execute([$id,$name,$now,$ref,json_encode($ev,JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES),$now]);$n+=$q->rowCount();
    }
    return $n;
}
function od_funnel_endpoint():never{
    header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
    if(($_SERVER['REQUEST_METHOD']??'')!=='POST'||($_SERVER['HTTP_ORIGIN']??'')!=='https://odontonegocios.com'){http_response_code(403);echo '{"ok":false}';exit;}
    $key=$_POST['ticket']??'';$action=$_POST['action']??'';
    $ticket=is_string($key)?($_SESSION['od_meta_tickets'][$key]??null):null;
    if(!is_array($ticket)||time()-(int)$ticket['at']>1800){http_response_code(403);echo '{"ok":false}';exit;}
    try{
        if($action==='accept'||$action==='decline'){
            $old=od_funnel_choice();$choice=$action==='accept'?(od_funnel_opted_in()?$old:'yes.'.bin2hex(random_bytes(16))):'no';
            if($action==='accept'&&!empty($ticket['click'])){
                $click=$ticket['click'];$fbc='fb.1.'.(string)((int)$ticket['at']*1000).'.'.$click;
                $_SESSION['od_capi_click']=['click'=>$click,'fbc'=>$fbc,'seen'=>(int)$ticket['at']];
            }
            if($action==='decline'){od_funnel_revoke(od_orders_db(),$old);unset($_SESSION['od_capi_click'],$_SESSION['od_order_attribution']);}
            setcookie('od_meta_choice',$choice,['expires'=>time()+180*86400,'path'=>'/rdc','secure'=>true,'httponly'=>true,'samesite'=>'Lax']);
            echo '{"ok":true}';exit;
        }
        if($action!=='events'||!od_funnel_opted_in()){http_response_code(403);echo '{"ok":false}';exit;}
        if(empty($ticket['used'])){
            od_funnel_events(od_orders_db(),$ticket,od_funnel_choice(),od_funnel_user(),time());
            $_SESSION['od_meta_tickets'][$key]['used']=true;
        }
        echo '{"ok":true}';exit;
    }catch(Throwable $e){http_response_code(503);echo '{"ok":false}';exit;}
}
function od_funnel_tick(PDO $db,int $now,callable $send,int $limit=30):array{
    od_funnel_schema($db);
    $db->prepare("UPDATE od_meta_funnel_queue SET state='expired',payload='' WHERE state='pending' AND event_time<? AND lease_until<=?")->execute([$now-86400,$now]);
    $db->prepare("DELETE FROM od_meta_funnel_queue WHERE event_time<? AND state!='pending'")->execute([$now-30*86400]);
    $q=$db->prepare("SELECT event_id FROM od_meta_funnel_queue WHERE state='pending' AND next_at<=? AND lease_until<=? ORDER BY next_at LIMIT ".max(1,min(40,$limit)));$q->execute([$now,$now]);$ids=$q->fetchAll(PDO::FETCH_COLUMN);
    $checked=0;$sent=0;
    foreach($ids as $id){
        $ts=time();$lease=bin2hex(random_bytes(12));
        $q=$db->prepare("UPDATE od_meta_funnel_queue SET lease_until=?,lease_token=?,attempts=attempts+1 WHERE event_id=? AND state='pending' AND next_at<=? AND lease_until<=?");
        $q->execute([$ts+90,$lease,$id,$ts,$ts]);if($q->rowCount()!==1)continue;
        $q=$db->prepare("SELECT * FROM od_meta_funnel_queue WHERE event_id=? AND lease_token=? AND state='pending'");$q->execute([$id,$lease]);$r=$q->fetch(PDO::FETCH_ASSOC);if(!$r)continue;
        $checked++;
        try{$ev=json_decode($r['payload'],true,512,JSON_THROW_ON_ERROR);$result=$send($ev);}catch(Throwable $e){$result=['ok'=>false,'reason'=>'transport_exception'];}
        $ok=($result['ok']??false)===true;$reason=(string)($result['reason']??'unknown');if(!preg_match('/^[a-z_]{1,40}$/D',$reason))$reason='unknown';
        $q=$db->prepare("UPDATE od_meta_funnel_queue SET state=?,payload=CASE WHEN CAST(? AS INTEGER)=1 THEN '' ELSE payload END,next_at=?,lease_until=0,lease_token='',last_http=?,last_code=?,last_reason=?,sent_at=? WHERE event_id=? AND lease_token=? AND state='pending'");
        $q->execute([$ok?'sent':'pending',$ok?1:0,$ts+min(3600,60*(2**min(6,(int)$r['attempts']))),(int)($result['http']??0),(int)($result['code']??0),$reason,$ok?$ts:null,$id,$lease]);
        if($ok)$sent++;
    }
    return ['checked'=>$checked,'sent'=>$sent];
}
function od_funnel_health(PDO $db):array{
    od_funnel_schema($db);
    return $db->query("SELECT event_name,state,COUNT(*) AS qty,MAX(last_http) AS last_http,MAX(last_code) AS last_code FROM od_meta_funnel_queue GROUP BY event_name,state")->fetchAll(PDO::FETCH_ASSOC);
}
