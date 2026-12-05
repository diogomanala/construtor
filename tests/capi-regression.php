<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/../meta-pixel.php';
function ok(bool $v,string $m):void{if(!$v)throw new RuntimeException($m);echo "PASS: ".$m.PHP_EOL;}
$db=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$db->exec("CREATE TABLE od_orders(id TEXT PRIMARY KEY,status TEXT,buyer_email TEXT,amount_cents INTEGER)");
$db->exec("CREATE TABLE od_meta_checkout_tracking(order_id TEXT PRIMARY KEY,consent INTEGER,sent_at TEXT,sending_at TEXT,fbp TEXT,fbc TEXT,user_agent TEXT,ip TEXT)");
foreach(['paid','pending','old','revoke','expiry','no-consent'] as $id){
    $db->prepare("INSERT INTO od_orders VALUES(?,?,?,?)")->execute([$id,$id==='pending'?'pending':'paid','test@example.test',10400]);
    $db->prepare("INSERT INTO od_meta_checkout_tracking VALUES(?,?,?,NULL,'fb.1.1234.1234','fb.1.1234.actualclick','','')")->execute([$id,$id==='no-consent'?0:1,$id==='old'?'2026-12-01':null]);
}
$t=time();foreach(['paid','pending','old','revoke','expiry','no-consent'] as $id)od_capi_enqueue($db,$id,$t);
ok((int)$db->query('SELECT COUNT(*) FROM od_meta_delivery_queue')->fetchColumn()===3,'only eligible verified paid orders queued');
od_capi_enqueue($db,'paid',$t+5);
ok((int)$db->query("SELECT event_time FROM od_meta_delivery_queue WHERE order_id='paid'")->fetchColumn()===$t,'immutable time and idempotence');
$calls=0;$fail=function($r)use(&$calls,$t){$calls++;$e=od_capi_event($r);ok($e['event_time']===$t&&$e['custom_data']['value']==104&&$e['event_id']===od_meta_purchase_id('paid'),'real timestamp, amount and shared ID');return ['ok'=>false,'http'=>503,'reason'=>'api_rejected','transport'=>'curl'];};
ok(!od_capi_attempt($db,'paid',$t,$fail)&&$calls===1,'failure recorded');
ok(!od_capi_attempt($db,'paid',$t+5,$fail)&&$calls===1,'backoff prevents rapid retry');
$success=function($r)use(&$calls,$t){$calls++;ok($r['event_time']===$t,'retry preserves original payment time');return ['ok'=>true,'http'=>200,'reason'=>'accepted','transport'=>'sdk'];};
ok(od_capi_attempt($db,'paid',$t+121,$success),'retry accepted');
ok(!od_capi_attempt($db,'paid',$t+500,$success)&&$calls===2,'sent event never replayed');
ok((bool)$db->query("SELECT sent_at FROM od_meta_checkout_tracking WHERE order_id='paid'")->fetchColumn(),'legacy acceptance record preserved');
$db->exec("UPDATE od_orders SET status='canceled' WHERE id='revoke'");
ok(!od_capi_attempt($db,'revoke',$t+10,$success),'canceled order not sent');
ok(!od_capi_attempt($db,'expiry',$t+86401,$success),'expired event not replayed');
$_SESSION=['od_capi_click'=>['fbc'=>'fb.1.1234.actualclick','seen'=>$t]];
ok(od_capi_session_fbc('',$t+10)==='fb.1.1234.actualclick','actual click persists to checkout');
ok(od_capi_session_fbc('',$t+604801)==='','expired click not reused');
ok(od_capi_cookie('<script>')==='','malformed identifiers rejected');
$e=od_meta_pixel_head('inicio');ok(str_contains($e,'ViewContent')&&str_contains($e,OD_META_PIXEL_ID),'existing browser event preserved');
if(od_capi_sdk()){
    $u=(new \FacebookAds\Object\ServerSide\UserData())->setEmail('test@example.test')->setFbc('fb.1.1234.actualclick');
    $normalized=$u->normalize();ok(str_contains(json_encode($normalized),hash('sha256','test@example.test')),'real SDK normalizes email');
    $b=new \FacebookAds\ParamBuilder(['odontonegocios.com']);$b->processRequest('odontonegocios.com',['fbclid'=>'actualclick'],[],null,null,'127.0.0.1');ok((explode('.',(string)$b->getFbc())[3]??'')==='actualclick','real Parameter Builder captures click');
    \FacebookAds\Api::init(null,null,'not-a-real-token',false);
    $adapter=\FacebookAds\Api::instance()->getHttpClient()->getAdapter();$opts=$adapter->getOpts();$opts[CURLOPT_TIMEOUT]=5;$adapter->setOpts($opts);
    ok(true,'SDK timeout adapter available (no network)');
}else throw new RuntimeException('SDK dependencies missing from QA');
