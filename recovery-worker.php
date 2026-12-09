<?php
declare(strict_types=1);
/** Cron (via tracking/run-capi.sh): e-mails de recuperação de pedidos não pagos. Saída sem dados de clientes. */
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
ini_set('display_errors','0');error_reporting(E_ALL);
if(!function_exists('db')){function db():PDO{
    static $db=null;if($db)return $db;
    $file=__DIR__.'/data/odonto_em_dia.sqlite';if(!is_file($file))throw new RuntimeException('Database missing');
    $db=new PDO('sqlite:'.$file,null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    $db->exec('PRAGMA busy_timeout=5000');return $db;
}}
require_once __DIR__.'/payments.php';
require_once __DIR__.'/access-delivery.php';
require_once __DIR__.'/recovery.php';
try{
    $r=od_recovery_tick(od_orders_db(),time(),static fn(string $to,string $subject,string $body)=>od_access_send($to,$subject,$body));
    echo json_encode(['recovery'=>$r]),"\n";
}catch(Throwable $e){fwrite(STDERR,"Odonto recovery worker unavailable\n");exit(1);}
