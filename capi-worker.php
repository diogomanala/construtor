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
    echo json_encode(['utc'=>gmdate('c'),'php'=>PHP_VERSION,'token_present'=>$token!=='','sdk_present'=>od_capi_sdk(),'curl_present'=>function_exists('curl_init'),'queue'=>$result],JSON_THROW_ON_ERROR).PHP_EOL;
}catch(Throwable $e){fwrite(STDERR,"Odonto CAPI worker unavailable\n");exit(1);}
