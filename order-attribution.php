<?php
declare(strict_types=1);
/** Local campaign attribution only. Never changes payment, access delivery or Meta events.
 * No extra cookie, click ID, customer data or arbitrary URL text is stored here.
 */
function od_attr_id($value):string {
    return is_string($value)&&preg_match('/^[0-9]{5,32}$/D',$value)?$value:'';
}
function od_attr_touch(array $query,int $now):?array {
    $campaign=od_attr_id($query['campaign_id']??null)?:od_attr_id($query['utm_id']??null);
    $adset=od_attr_id($query['adset_id']??null)?:od_attr_id($query['utm_term']??null);
    $ad=od_attr_id($query['ad_id']??null)?:od_attr_id($query['utm_content']??null);
    $s=$query['utm_source']??'';$s=is_string($s)?strtolower(trim($s)):'';
    $source=in_array($s,['fb','ig','facebook','instagram','meta','an','msg','messenger','audience_network','google','bing','tiktok','email','whatsapp'],true)?$s:'';
    $click=$query['fbclid']??null;
    $meta=is_string($click)&&strlen($click)<=512&&preg_match('/^[A-Za-z0-9_-]{5,512}$/D',$click)?1:0;
    if(!$campaign&&!$adset&&!$ad&&!$source&&!$meta)return null;
    return ['campaign_id'=>$campaign,'adset_id'=>$adset,'ad_id'=>$ad,'source'=>$source,'meta_click'=>$meta,'seen_at'=>$now];
}
function od_attr_capture_landing():void {
    try{
        if(($_SERVER['REQUEST_METHOD']??'')!=='GET'||!in_array($_GET['page']??'inicio',['inicio','checkout'],true)||isset($_GET['odtc_status']))return;
        $touch=od_attr_touch($_GET,time());
        if($touch!==null)$_SESSION['od_order_attribution']=$touch;
    }catch(Throwable $e){error_log('[Odonto Attribution] Captura indisponível');}
}
function od_attr_schema(PDO $db):void {
    $db->exec("CREATE TABLE IF NOT EXISTS od_order_attribution (
        order_id TEXT PRIMARY KEY, campaign_id TEXT NOT NULL DEFAULT '', adset_id TEXT NOT NULL DEFAULT '',
        ad_id TEXT NOT NULL DEFAULT '', source TEXT NOT NULL DEFAULT '', meta_click INTEGER NOT NULL DEFAULT 0,
        seen_at INTEGER NOT NULL, created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )");
}
function od_attr_save(PDO $db,string $orderId,array $touch,int $now):void {
    $seen=(int)($touch['seen_at']??0);
    if($seen<=0||$seen>$now||$now-$seen>7*86400)return;
    // Revalidate session fields before persistence; never associate a second touch with an existing order.
    $safe=od_attr_touch(['campaign_id'=>$touch['campaign_id']??'','adset_id'=>$touch['adset_id']??'','ad_id'=>$touch['ad_id']??'','utm_source'=>$touch['source']??'','fbclid'=>(($touch['meta_click']??0)===1?'signal_only':'')],$seen);
    if($safe===null)return;
    od_attr_schema($db);
    $q=$db->prepare('INSERT OR IGNORE INTO od_order_attribution(order_id,campaign_id,adset_id,ad_id,source,meta_click,seen_at) VALUES(?,?,?,?,?,?,?)');
    $q->execute([$orderId,$safe['campaign_id'],$safe['adset_id'],$safe['ad_id'],$safe['source'],$safe['meta_click'],$seen]);
}
function od_attr_attach_order(string $orderId):void {
    try{
        $touch=$_SESSION['od_order_attribution']??null;
        if(is_array($touch))od_attr_save(od_orders_db(),$orderId,$touch,time());
    }catch(Throwable $e){error_log('[Odonto Attribution] Registro auxiliar indisponível');}
}
function od_attr_audit(PDO $db):array {
    od_attr_schema($db);
    $exists=(bool)$db->query("SELECT 1 FROM sqlite_master WHERE type='table' AND name='od_meta_checkout_tracking'")->fetchColumn();
    $meta=$exists?", CASE WHEN m.order_id IS NULL THEN 'Sem registro' WHEN m.sent_at IS NOT NULL THEN 'Enviado' ELSE 'Sem confirmação de envio' END AS capi, CASE WHEN m.fbc<>'' THEN 1 ELSE 0 END AS click_cookie":" , 'Sem registro' AS capi, 0 AS click_cookie";
    $join=$exists?' LEFT JOIN od_meta_checkout_tracking m ON m.order_id=o.id':'';
    return $db->query("SELECT o.created_at,o.updated_at,o.amount_cents,a.source,a.campaign_id,a.adset_id,a.ad_id,a.meta_click".$meta." FROM od_orders o LEFT JOIN od_order_attribution a ON a.order_id=o.id".$join." WHERE o.status='paid' ORDER BY o.updated_at DESC LIMIT 40")->fetchAll(PDO::FETCH_ASSOC);
}
