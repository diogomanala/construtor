<?php
/**
 * Recuperação de pedidos não pagos por e-mail (sem custo: usa od_access_send e o cron da CAPI).
 * Etapa 1: ~35 min após o pedido (depois que o Pix de 30 min expira, para nunca haver dois Pix válidos).
 * Etapa 2: ~24 h após o pedido. Um e-mail por etapa e por endereço; nunca para quem já pagou.
 * Desligar: defina OD_RECOVERY_ENABLED como '0' em odonto-env.php ou no ambiente.
 */
declare(strict_types=1);
const OD_RECOVERY_STAGE1_MIN=35*60;
const OD_RECOVERY_STAGE1_MAX=6*3600;
const OD_RECOVERY_STAGE2_MIN=24*3600;
const OD_RECOVERY_STAGE2_MAX=48*3600;
const OD_RECOVERY_URL='https://odontonegocios.com/rdc/';

function od_recovery_enabled():bool{
    od_mp_config();
    $flag=defined('OD_RECOVERY_ENABLED')?(string)OD_RECOVERY_ENABLED:(string)getenv('OD_RECOVERY_ENABLED');
    return $flag!=='0';
}
function od_recovery_secret():string{
    $cfg=od_mp_config();return (string)$cfg['webhook_secret'];
}
function od_recovery_sig(string $orderId,string $purpose):string{
    $s=od_recovery_secret();if(strlen($s)<20)return '';
    return substr(hash_hmac('sha256','od-recovery|'.$purpose.'|'.$orderId,$s),0,32);
}
function od_recovery_link(string $orderId,string $purpose):string{
    $page=$purpose==='stop'?'parar-lembretes':'retomar';
    return OD_RECOVERY_URL.'?page='.$page.'&o='.rawurlencode($orderId).'&s='.od_recovery_sig($orderId,$purpose);
}
function od_recovery_schema(PDO $db):void{
    $db->exec('CREATE TABLE IF NOT EXISTS od_recovery_mail(email TEXT NOT NULL, stage INTEGER NOT NULL, order_id TEXT NOT NULL, sent_at INTEGER NOT NULL, ok INTEGER NOT NULL DEFAULT 0, PRIMARY KEY(email,stage,order_id))');
    $db->exec('CREATE TABLE IF NOT EXISTS od_recovery_optout(email TEXT PRIMARY KEY, created_at INTEGER NOT NULL)');
    $db->exec('CREATE TABLE IF NOT EXISTS od_recovery_meta(k TEXT PRIMARY KEY, v TEXT NOT NULL)');
    $db->exec('CREATE TABLE IF NOT EXISTS od_order_contacts (order_id TEXT PRIMARY KEY, buyer_name TEXT NOT NULL, buyer_phone TEXT NOT NULL, created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
}
/** Pedido mais recente por e-mail; ignora quem já pagou, quem pediu para parar e pedidos anteriores à ativação (-24 h). */
function od_recovery_candidates(PDO $db,int $now):array{
    $q=$db->prepare("SELECT v FROM od_recovery_meta WHERE k='enabled_at'");$q->execute();$enabled=(int)($q->fetchColumn()?:0);
    if($enabled===0){$enabled=$now;$db->prepare("INSERT OR IGNORE INTO od_recovery_meta(k,v) VALUES('enabled_at',?)")->execute([(string)$now]);}
    $since=gmdate('Y-m-d H:i:s',max($enabled-86400,$now-OD_RECOVERY_STAGE2_MAX));
    $sql="SELECT o.*, c.buyer_name, c.buyer_phone FROM od_orders o LEFT JOIN od_order_contacts c ON c.order_id=o.id
          WHERE o.status IN ('pending','canceled') AND o.buyer_email<>'' AND o.created_at>=?
          AND o.created_at=(SELECT MAX(o2.created_at) FROM od_orders o2 WHERE lower(o2.buyer_email)=lower(o.buyer_email))
          AND NOT EXISTS(SELECT 1 FROM od_orders p WHERE lower(p.buyer_email)=lower(o.buyer_email) AND p.status='paid')
          AND NOT EXISTS(SELECT 1 FROM od_recovery_optout x WHERE x.email=lower(o.buyer_email))
          ORDER BY o.created_at";
    $q=$db->prepare($sql);$q->execute([$since]);return $q->fetchAll();
}
function od_recovery_stage(array $order,int $now):int{
    $age=$now-(int)strtotime($order['created_at'].' UTC');
    if($age>=OD_RECOVERY_STAGE2_MIN&&$age<OD_RECOVERY_STAGE2_MAX)return 2;
    if($age>=OD_RECOVERY_STAGE1_MIN&&$age<OD_RECOVERY_STAGE1_MAX)return 1;
    return 0;
}
/** Consulta somente leitura ao Mercado Pago: não altera o pedido (webhook e páginas continuam responsáveis por isso). */
function od_recovery_paid_at_provider(array $order):bool{
    if(empty($order['provider_order_id']))return false;
    $r=od_mp_api('GET','/v1/orders/'.rawurlencode((string)$order['provider_order_id']));
    if(!$r['ok'])return true; // na dúvida, não envia
    return in_array((string)($r['data']['status']??''),['processed','processing'],true);
}
function od_recovery_money(int $cents):string{return 'R$ '.number_format($cents/100,2,',','.');}
function od_recovery_message(array $order,int $stage):array{
    $first=trim(explode(' ',trim((string)($order['buyer_name']??'')))[0]??'');
    $hello=$first!==''?'Olá, '.$first.'!':'Olá!';
    $items='- Odonto em Dia (kit documental e plataforma): R$ 67,00'."\r\n";
    if((int)$order['addon']===1)$items.='- Autoinspeção 360: R$ 37,00'."\r\n";
    $items.='Total: '.od_recovery_money((int)$order['amount_cents'])."\r\n";
    $resume=od_recovery_link((string)$order['id'],'resume');$stop=od_recovery_link((string)$order['id'],'stop');
    if($stage===1){
        $subject='Seu pedido do Odonto em Dia não foi concluído';
        $body=$hello."\r\n\r\nVocê começou sua compra do Odonto em Dia, mas não identificamos o pagamento.\r\n"
            ."Se usou Pix, o código vale 30 minutos e já expirou.\r\n\r\n"
            ."Seus dados ficaram salvos. Para finalizar, abra o link abaixo e pague com Pix ou cartão:\r\n\r\n"
            .$resume."\r\n\r\n";
    }else{
        $subject='Ainda dá tempo de finalizar seu pedido do Odonto em Dia';
        $body=$hello."\r\n\r\nOntem você começou sua compra do Odonto em Dia e o pagamento não foi concluído.\r\n\r\n"
            ."O que você recebe:\r\n- 30 materiais de referência\r\n- Editor online e videoaulas\r\n- Pasta A4 com a identidade visual da sua clínica\r\n\r\n"
            ."Para finalizar com seus dados já preenchidos:\r\n\r\n".$resume."\r\n\r\n";
    }
    $body.="Seu pedido:\r\n".$items."Pagamento único, sem mensalidade, 7 dias para desistência.\r\n\r\n"
        ."Se você já concluiu a compra, desconsidere este e-mail.\r\n\r\n"
        ."Equipe Odonto em Dia\r\n\r\n"
        ."Não quer receber lembretes sobre este pedido? ".$stop."\r\n";
    return [$subject,$body];
}
/** Chamado pelo cron. $send recebe (email, assunto, corpo) e devolve bool. */
function od_recovery_tick(PDO $db,int $now,callable $send,?callable $paidCheck=null,int $limit=20):array{
    $out=['checked'=>0,'sent'=>0,'failed'=>0,'skipped_paid'=>0];
    if(!od_recovery_enabled()||od_recovery_secret()==='')return $out+['disabled'=>1];
    od_recovery_schema($db);$paidCheck=$paidCheck??'od_recovery_paid_at_provider';
    foreach(od_recovery_candidates($db,$now) as $o){
        if($out['sent']+$out['failed']>=$limit)break;
        $stage=od_recovery_stage($o,$now);if($stage===0)continue;
        $email=strtolower(trim((string)$o['buyer_email']));if(!filter_var($email,FILTER_VALIDATE_EMAIL))continue;
        // Uma vez por etapa e por e-mail (se a etapa 2 já saiu, a 1 não sai mais).
        $q=$db->prepare('SELECT 1 FROM od_recovery_mail WHERE email=? AND stage>=? AND sent_at>=?');$q->execute([$email,$stage,$now-7*86400]);
        if($q->fetchColumn())continue;
        $out['checked']++;
        if($paidCheck($o)){$out['skipped_paid']++;continue;}
        // Reserva antes de enviar: nunca dois envios da mesma etapa, mesmo se o cron rodar em paralelo.
        $ins=$db->prepare('INSERT OR IGNORE INTO od_recovery_mail(email,stage,order_id,sent_at,ok) VALUES(?,?,?,?,0)');$ins->execute([$email,$stage,(string)$o['id'],$now]);
        if($ins->rowCount()===0)continue;
        [$subject,$body]=od_recovery_message($o,$stage);
        $ok=false;try{$ok=(bool)$send($email,$subject,$body);}catch(Throwable $e){$ok=false;}
        $db->prepare('UPDATE od_recovery_mail SET ok=? WHERE email=? AND stage=? AND order_id=?')->execute([$ok?1:0,$email,$stage,(string)$o['id']]);
        $ok?$out['sent']++:$out['failed']++;
    }
    return $out;
}
function od_recovery_order_from_link(string $purpose):?array{
    $id=(string)($_GET['o']??'');$sig=(string)($_GET['s']??'');
    if(!preg_match('/^od[a-f0-9]{28}$/',$id)||!preg_match('/^[a-f0-9]{32}$/',$sig))return null;
    $expected=od_recovery_sig($id,$purpose);if($expected===''||!hash_equals($expected,$sig))return null;
    $db=od_orders_db();od_recovery_schema($db);
    $q=$db->prepare('SELECT o.*, c.buyer_name, c.buyer_phone FROM od_orders o LEFT JOIN od_order_contacts c ON c.order_id=o.id WHERE o.id=?');$q->execute([$id]);
    return $q->fetch()?:null;
}
/** Link do e-mail: confere o pedido e abre o checkout com nome, e-mail, WhatsApp e complemento já preenchidos. */
function od_recovery_resume_page():never{
    $o=od_recovery_order_from_link('resume');
    if(!$o){flash('Link inválido. Você pode finalizar sua compra por aqui.');redirect('?page=checkout');}
    $o=od_order_sync($o);
    $q=od_orders_db()->prepare("SELECT 1 FROM od_orders WHERE lower(buyer_email)=lower(?) AND status='paid' LIMIT 1");$q->execute([(string)$o['buyer_email']]);
    if($o['status']==='paid'||$q->fetchColumn()){flash('Este e-mail já tem uma compra confirmada. Use a opção abaixo para receber o link de acesso.');redirect('?page=recuperar-acesso');}
    if($o['status']==='pending'&&!empty($o['provider_order_id'])&&time()-(int)strtotime($o['created_at'].' UTC')<OD_RECOVERY_STAGE1_MIN){
        flash('Seu pagamento anterior ainda pode ser confirmado. Aguarde alguns minutos antes de pagar de novo.');redirect('?page=checkout');
    }
    $_SESSION['od_recovery_prefill']=['name'=>(string)($o['buyer_name']??''),'email'=>(string)$o['buyer_email'],'phone'=>(string)($o['buyer_phone']??''),'addon'=>(int)$o['addon']===1];
    unset($_SESSION['od_transparent_attempt']);
    redirect('?page=checkout&utm_source=email&utm_medium=recuperacao');
}
function od_recovery_take_prefill():array{
    $p=$_SESSION['od_recovery_prefill']??null;unset($_SESSION['od_recovery_prefill']);
    return is_array($p)?$p:[];
}
function od_recovery_stop_page():never{
    $o=od_recovery_order_from_link('stop');
    h('Lembretes',false);
    if(!$o){echo '<div class="card" style="max-width:600px;margin:25px auto;padding:26px"><p>Link inválido.</p></div>';foot();exit;}
    od_orders_db()->prepare('INSERT OR IGNORE INTO od_recovery_optout(email,created_at) VALUES(?,?)')->execute([strtolower((string)$o['buyer_email']),time()]);
    echo '<div class="card" style="max-width:600px;margin:25px auto;padding:26px"><h2>Pronto</h2><p>Você não vai receber mais lembretes sobre pedidos não concluídos.</p><a class="btn" href="?page=inicio">Voltar ao site</a></div>';foot();exit;
}
