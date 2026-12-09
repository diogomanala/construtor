<?php
declare(strict_types=1);
/** Meta Pixel + CAPI do Kit RDC. Não contém credenciais. */
const OD_META_PIXEL_ID = '1426979209595089';

function od_meta_purchase_id(string $id): string {
    return 'od_purchase_'.substr(hash('sha256', $id), 0, 32);
}

/** Pixel on public commercial pages for every visitor, with matching IDs for CAPI dedup. */
function od_meta_pixel_head(string $page):string {
    // After payment the buyer is logged in and redirected to the member area: the pending Purchase must still fire there.
    if(!in_array($page,['inicio','checkout','pedido','diagnostico-gratis'],true)&&is_array($_SESSION['od_meta_pending_purchase']??null))$page='pedido';
    if(!in_array($page,['inicio','checkout','pedido','diagnostico-gratis'],true)||($_SERVER['REQUEST_METHOD']??'GET')!=='GET')return '';
    try{
        $config=od_funnel_page($page);$config['pixel']=OD_META_PIXEL_ID;
        $config['purchase']=null;
        $purchase=$GLOBALS['od_meta_verified_order']??$_SESSION['od_meta_pending_purchase']??null;
        if($page==='pedido'&&is_array($purchase)&&!empty($purchase['id'])&&!empty($purchase['amount_cents'])){
            $config['purchase']=['id'=>od_meta_purchase_id((string)$purchase['id']),'value'=>(int)$purchase['amount_cents']/100];
            unset($_SESSION['od_meta_pending_purchase']);
        }
        $json=json_encode($config,JSON_THROW_ON_ERROR|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT);
        return '<script>window.odMetaConfig='.$json.';</script><script src="/rdc/assets/meta-funnel.js?v=2" defer></script>';
    }catch(Throwable $e){error_log('[Odonto Meta] render unavailable');return '';}
}

/** Guarda somente informações necessárias à atribuição da compra na API de Conversões. */
function od_meta_capture_checkout(string $orderId): void {
    try {
        $db = od_orders_db();
        $db->exec('CREATE TABLE IF NOT EXISTS od_meta_checkout_tracking (
            order_id TEXT PRIMARY KEY,
            consent INTEGER NOT NULL DEFAULT 0,
            fbp TEXT DEFAULT \'\',
            fbc TEXT DEFAULT \'\',
            user_agent TEXT DEFAULT \'\',
            ip TEXT DEFAULT \'\',
            sending_at TEXT,
            sent_at TEXT
        )');
        $allowed=true;
        $fbp = $allowed?substr((string)($_COOKIE['_fbp'] ?? ''),0,600):'';
        $fbc = $allowed?substr((string)($_COOKIE['_fbc'] ?? ''),0,600):'';
        if (!preg_match('/^fb\.[0-9]+\.[0-9]+\.[A-Za-z0-9._-]+$/', $fbp)) $fbp = '';
        if (!preg_match('/^fb\.[0-9]+\.[0-9]+\.[A-Za-z0-9._-]+$/', $fbc)) $fbc = '';
        if($allowed)$fbc=od_capi_session_fbc($fbc,time());
        $ua = $allowed?substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''),0,400):'';
        $ip = $allowed?(string)($_SERVER['REMOTE_ADDR'] ?? ''):'';
        if (!filter_var($ip, FILTER_VALIDATE_IP)) $ip = '';
        $stmt = $db->prepare('INSERT OR IGNORE INTO od_meta_checkout_tracking
            (order_id,consent,fbp,fbc,user_agent,ip) VALUES (?,?,?,?,?,?)');
        $stmt->execute([$orderId,$allowed?1:0,$fbp,$fbc,$ua,$ip]);
        if($allowed){od_funnel_schema($db);$db->prepare('INSERT OR IGNORE INTO od_meta_order_authorizations VALUES(?,?,?)')->execute([$orderId,OD_FUNNEL_REF,time()]);}
    } catch (Throwable $e) {
        error_log('[Odonto Meta] Falha ao guardar dados de atribuicao do pedido');
    }
}

require_once __DIR__.'/tracking/capi.php';
require_once __DIR__.'/tracking/funnel.php';
/** Queue on verified transition; immediate attempt is bounded and optional. */
function od_meta_capi_purchase(array $order,bool $newlyPaid=false):void{
    if(($order['status']??'')!=='paid'||empty($order['id']))return;
    try{
        $db=od_orders_db();od_capi_schema($db);
        if($newlyPaid)od_capi_enqueue($db,(string)$order['id'],time());
        // The worker sends independently of checkout latency and payment delivery.
    }catch(Throwable $e){error_log('[Odonto CAPI] isolated delivery failure');}
}
