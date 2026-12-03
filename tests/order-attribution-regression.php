<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/../order-attribution.php';
function ok(bool $v,string $m):void{if(!$v)throw new RuntimeException($m);echo "PASS: ".$m.PHP_EOL;}
$t=1700000000;
$db=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$db->exec("CREATE TABLE od_orders(id TEXT PRIMARY KEY, status TEXT, amount_cents INTEGER, created_at TEXT, updated_at TEXT)");
$db->exec("INSERT INTO od_orders VALUES('paid1','paid',6700,'2026-12-03','2026-12-03'),('pending1','pending',6700,'2026-12-03','2026-12-03'),('old','paid',10400,'2026-12-02','2026-12-02')");
$touch=od_attr_touch(['utm_source'=>'ig','campaign_id'=>'120252336620700171','adset_id'=>'120252336620710171','ad_id'=>'120252336750170171','fbclid'=>'test-click','email'=>'private@example.test'],$t);
ok($touch['ad_id']==='120252336750170171'&&$touch['meta_click']===1&&!isset($touch['fbclid'])&&!isset($touch['email']),'allowlist identifiers; no raw click or PII');
ok(od_attr_touch(['utm_source'=>['bad'],'ad_id'=>'<script>','utm_content'=>'email@test.com'],$t)===null,'malformed values ignored');
ok(od_attr_touch([],$t)===null,'direct visit has no attribution');
od_attr_save($db,'paid1',$touch,$t+10);
od_attr_save($db,'paid1',od_attr_touch(['ad_id'=>'123456789'],$t+11),$t+11);
od_attr_save($db,'pending1',$touch,$t+10);
od_attr_save($db,'expired',$touch,$t+8*86400);
$rows=od_attr_audit($db);
ok(count($rows)===2&&$rows[0]['ad_id']==='120252336750170171','only paid rows; immutable per-order attribution');
ok($rows[1]['ad_id']===null&&$rows[1]['capi']==='Sem registro','old order unknown without fabricating data');
ok((int)$db->query("SELECT COUNT(*) FROM od_order_attribution WHERE order_id='expired'")->fetchColumn()===0,'expired session touch ignored');
$db->exec("CREATE TABLE od_meta_checkout_tracking(order_id TEXT PRIMARY KEY,sent_at TEXT,fbc TEXT)");
$db->exec("INSERT INTO od_meta_checkout_tracking VALUES('paid1','2026-12-03','signal')");
ok(od_attr_audit($db)[0]['capi']==='Enviado','existing CAPI delivery diagnostic');
$_SERVER['REQUEST_METHOD']='GET';$_SESSION=[];$_GET=['page'=>'inicio','utm_source'=>'fb','ad_id'=>'123456789'];od_attr_capture_landing();
$_GET=['page'=>'checkout'];od_attr_capture_landing();
ok($_SESSION['od_order_attribution']['ad_id']==='123456789','landing to checkout retains session touch');
$_GET=['page'=>'pedido','ad_id'=>'999999999'];od_attr_capture_landing();
ok($_SESSION['od_order_attribution']['ad_id']==='123456789','return page cannot overwrite origin');
