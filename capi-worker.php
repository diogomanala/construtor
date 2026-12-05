<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
ini_set('display_errors','0');error_reporting(E_ALL);
function db():PDO{
    static $db=null;if($db)return $db;
    $file=__DIR__.'/data/odonto_em_dia.sqlite';if(!is_file($file))throw new RuntimeException('Database missing');
    $db=new PDO('sqlite:'.$file,null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    $db->exec('PRAGMA busy_timeout=5000');return $db;
}
require_once __DIR__.'/payments.php';
try{
    $db=od_orders_db();od_capi_schema($db);$token=od_capi_token();
    $db->prepare("INSERT INTO od_meta_worker_health(id,checked_at,token_present,sdk_present,curl_present) VALUES(1,?,?,?,?) ON CONFLICT(id) DO UPDATE SET checked_at=excluded.checked_at,token_present=excluded.token_present,sdk_present=excluded.sdk_present,curl_present=excluded.curl_present")->execute([time(),$token!==''?1:0,od_capi_sdk()?1:0,function_exists('curl_init')?1:0]);
    $result=['checked'=>0,'sent'=>0];
    if(!in_array('--health-only',$argv,true)&&$token!=='')$result=od_capi_tick($db,time(),static fn(array $row)=>od_capi_send($row,$token));
    $funnel=['checked'=>0,'sent'=>0];
    if(!in_array('--health-only',$argv,true)&&$token!=='')$funnel=od_funnel_tick($db,time(),static fn(array $event)=>od_capi_send_event($event,$token));
    // Operational summary only: never log credentials, raw click identifiers or buyer data.
    $health=od_capi_health($db);
    $recent=[];
    try{
        require_once __DIR__.'/order-attribution.php';
        foreach(array_slice(od_attr_audit($db),0,3) as $row){
            $recent[]=['updated_at'=>$row['updated_at'],'campaign_id'=>$row['campaign_id'],'adset_id'=>$row['adset_id'],'ad_id'=>$row['ad_id'],'source'=>$row['source'],'capi'=>$row['capi'],'click_signal'=>!empty($row['meta_click'])||!empty($row['click_cookie'])];
        }
    }catch(Throwable $e){$recent=[];}
    echo json_encode(['utc'=>gmdate('c'),'php'=>PHP_VERSION,'token_present'=>$token!=='','sdk_present'=>od_capi_sdk(),'curl_present'=>function_exists('curl_init'),'queue'=>$result,'funnel'=>$funnel,'funnel_states'=>od_funnel_health($db),'queue_states'=>$health['states'],'queue_diagnostics'=>$health['errors'],'recent_paid'=>$recent],JSON_THROW_ON_ERROR).PHP_EOL;
}catch(Throwable $e){fwrite(STDERR,"Odonto CAPI worker unavailable\n");exit(1);}
