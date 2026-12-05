<?php
declare(strict_types=1);
/** Meta Pixel + CAPI do Kit RDC. Não contém credenciais. */
const OD_META_PIXEL_ID = '1426979209595089';

function od_meta_purchase_id(string $id): string {
    return 'od_purchase_'.substr(hash('sha256', $id), 0, 32);
}

/** Insere o pixel apenas nas páginas comerciais e no retorno de uma compra confirmada. */
function od_meta_pixel_head(string $page): string {
    $event = '';
    $amount = 67.00;
    $eventId = '';
    $purchase = $GLOBALS['od_meta_verified_order'] ?? null;
    if (!is_array($purchase)) {
        $purchase = $_SESSION['od_meta_pending_purchase'] ?? null;
    }
    if (is_array($purchase) && !empty($purchase['id']) && !empty($purchase['amount_cents'])) {
        $event = 'Purchase';
        $amount = (int)$purchase['amount_cents'] / 100;
        $eventId = od_meta_purchase_id((string)$purchase['id']);
        unset($_SESSION['od_meta_pending_purchase']);
    } elseif ($page === 'inicio') {
        $event = 'ViewContent';
    } elseif ($page === 'checkout') {
        $event = 'InitiateCheckout';
    } elseif ($page !== 'pedido') {
        return '';
    }
    $extra = '';
    if ($event !== '') {
        $data = json_encode([
            'value' => $amount,
            'currency' => 'BRL',
            'content_type' => 'product',
            'content_ids' => ['kit-rdc']
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        if (!is_string($data)) return '';
        $extra = "fbq('track', '".$event."', ".$data;
        if ($event === 'Purchase') {
            $id = json_encode($eventId, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
            $extra .= ", {eventID: ".$id."}";
        }
        $extra .= ");";
    }
    // Trecho padrão da Meta, executado diretamente no HEAD. Sem script de controle de cookies.
    return '<!-- Meta Pixel Code -->'
        .'<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?'
        .'n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;'
        .'n.push=n;n.loaded=!0;n.version="2.0";n.queue=[];t=b.createElement(e);'
        .'t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)'
        .'}(window,document,"script","https://connect.facebook.net/en_US/fbevents.js");'
        ."fbq('init', '".OD_META_PIXEL_ID."');"
        ."fbq('track', 'PageView');"
        .$extra
        .'</script>'
        .'<noscript><img height="1" width="1" style="display:none" alt="" src="https://www.facebook.com/tr?id='
        .OD_META_PIXEL_ID.'&amp;ev=PageView&amp;noscript=1"></noscript>'
        .'<!-- End Meta Pixel Code -->';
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
        $fbp = substr((string)($_COOKIE['_fbp'] ?? ''), 0, 200);
        $fbc = substr((string)($_COOKIE['_fbc'] ?? ''), 0, 200);
        if (!preg_match('/^fb\.[0-9]+\.[0-9]+\.[A-Za-z0-9._-]+$/', $fbp)) $fbp = '';
        if (!preg_match('/^fb\.[0-9]+\.[0-9]+\.[A-Za-z0-9._-]+$/', $fbc)) $fbc = '';
        $fbc=od_capi_session_fbc($fbc,time());
        $ua = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 400);
        $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
        if (!filter_var($ip, FILTER_VALIDATE_IP)) $ip = '';
        $stmt = $db->prepare('INSERT OR IGNORE INTO od_meta_checkout_tracking
            (order_id,consent,fbp,fbc,user_agent,ip) VALUES (?,1,?,?,?,?)');
        $stmt->execute([$orderId, $fbp, $fbc, $ua, $ip]);
    } catch (Throwable $e) {
        error_log('[Odonto Meta] Falha ao guardar consentimento do pedido');
    }
}

require_once __DIR__.'/tracking/capi.php';
/** Queue on verified transition; immediate attempt is bounded and optional. */
function od_meta_capi_purchase(array $order,bool $newlyPaid=false):void{
    if(($order['status']??'')!=='paid'||empty($order['id']))return;
    try{
        $db=od_orders_db();od_capi_schema($db);
        if($newlyPaid)od_capi_enqueue($db,(string)$order['id'],time());
        od_capi_attempt($db,(string)$order['id'],time(),static fn(array $row)=>od_capi_send($row,od_capi_token()));
    }catch(Throwable $e){error_log('[Odonto CAPI] isolated delivery failure');}
}
