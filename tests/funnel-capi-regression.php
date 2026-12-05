<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/../meta-pixel.php';
function ok($v,$m){if(!$v)throw new RuntimeException($m);echo "PASS: $m\n";}
$db=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$t=time();$_SESSION=[];$_COOKIE=[];
$ticket=od_funnel_page('inicio');$r=$_SESSION['od_meta_tickets'][$ticket['ticket']];$u=['client_user_agent'=>'QA','client_ip_address'=>'127.0.0.1'];$choice='yes.'.str_repeat('a',32);
ok(od_funnel_events($db,$r,'no',$u,$t)===0,'no permission no event');
ok(od_funnel_events($db,$r,$choice,$u,$t)===2,'page view and view content stored');
ok(od_funnel_events($db,$r,$choice,$u,$t)===0,'idempotent same ticket');
$x=$db->query("SELECT * FROM od_meta_funnel_queue WHERE event_name='ViewContent'")->fetch(PDO::FETCH_ASSOC);$event=json_decode($x['payload'],true);ok($event['event_id']===$ticket['events']['ViewContent']&&$event['custom_data']['value']==67,'same browser and server ID');
$t2=od_funnel_page('checkout');ok(od_funnel_events($db,$_SESSION['od_meta_tickets'][$t2['ticket']],$choice,$u,$t)===2,'checkout pair');
$fail=od_funnel_tick($db,$t,fn($e)=>['ok'=>false,'http'=>503,'reason'=>'api_rejected']);ok($fail['checked']===4&&$fail['sent']===0,'transient failure retained');
$db->exec("UPDATE od_meta_funnel_queue SET next_at=0");
$send=od_funnel_tick($db,time(),fn($e)=>['ok'=>true,'http'=>200,'reason'=>'accepted']);ok($send['sent']===4,'retry accepted');
ok((int)$db->query("SELECT COUNT(*) FROM od_meta_funnel_queue WHERE payload<>''")->fetchColumn()===0,'accepted payload deleted');
ok(od_funnel_tick($db,time(),fn($e)=>throw new Exception('must not send'))['checked']===0,'no replay');
$ticket=od_funnel_page('inicio');od_funnel_events($db,$_SESSION['od_meta_tickets'][$ticket['ticket']],$choice,$u,time());od_funnel_revoke($db,$choice);ok((int)$db->query("SELECT COUNT(*) FROM od_meta_funnel_queue WHERE state='revoked' AND payload=''")->fetchColumn()===2,'withdrawal removes pending payload');
ok(od_funnel_phone_hash('(21) 99999-9999')===hash('sha256','5521999999999'),'Brazil phone normalization');
ok(od_funnel_phone_hash('123')==='','invalid phone rejected');
ok(od_meta_pixel_head('painel')==='','no clinical tracking');
ok(str_contains(od_meta_pixel_head('inicio'),'odMetaConfig'),'commercial page config');
ok(od_capi_sdk(),'official SDK installed');
\FacebookAds\Api::init(null,null,'not-a-real-token',false);$api=\FacebookAds\Api::instance();$api->setDefaultGraphVersion('25.0');$req=$api->prepareRequest('/'.OD_META_PIXEL_ID.'/events','POST');$url=$req->getUrl();ok(str_contains($url,'/v25.0/'.OD_META_PIXEL_ID.'/events')&&!str_contains($url,'/vv'),'actual SDK URL correct');
$u=(new \FacebookAds\Object\ServerSide\UserData())->setEmails([hash('sha256','example@example.test')])->setPhones([hash('sha256','5521999999999')]);$j=json_encode($u->normalize());ok(str_contains($j,hash('sha256','example@example.test'))&&str_contains($j,hash('sha256','5521999999999')),'SDK preserves prehashed identifiers');
