<?php
/**
 * Odonto em Dia | Pedidos (somente leitura, só o proprietário).
 * Mostra status, valor, bumps, liberação do acesso, liberação da IA e envio do e-mail
 * de acesso. Não altera nada. Na lista os e-mails aparecem mascarados; o e-mail
 * completo só aparece quando o proprietário busca por ele.
 */
declare(strict_types=1);

function od_adm_mask(string $email): string {
    $p=explode('@',$email,2);if(count($p)<2)return '***';
    return mb_substr($p[0],0,2).'***@'.$p[1];
}

function od_adm_brt(?string $utc): string {
    if(!$utc)return '';
    $t=strtotime($utc.' UTC');return $t?gmdate('d/m H:i',$t-3*3600):'';
}

function od_adm_orders_page(): never {
    if(!user()){redirect('?page=entrar');}
    if((int)user()!==1||!od_is_pilot((int)user())){http_response_code(403);exit('Acesso restrito.');}
    $q=mb_strtolower(trim((string)($_GET['email']??'')));
    if($q!==''&&!filter_var($q,FILTER_VALIDATE_EMAIL))$q='';
    $db=od_orders_db();
    try{od_access_db();}catch(Throwable $e){}
    $sql="SELECT o.id,o.public_code,o.buyer_email,o.addon,o.addon_ia,o.amount_cents,o.status,o.activated_user_id,o.created_at,o.updated_at,
            e.status AS ent_status,e.expires_at AS ent_expires,
            d.status AS mail_status,d.sent_at AS mail_sent,d.attempts AS mail_attempts
          FROM od_orders o
          LEFT JOIN od_entitlements e ON e.order_id=o.id
          LEFT JOIN od_access_delivery d ON d.order_id=o.id";
    if($q!==''){$st=$db->prepare($sql.' WHERE lower(o.buyer_email)=? ORDER BY o.created_at DESC LIMIT 20');$st->execute([$q]);}
    else{$st=$db->query($sql." WHERE o.status='paid' OR o.created_at>=datetime('now','-3 days') ORDER BY o.created_at DESC LIMIT 60");}
    $rows=$st->fetchAll(PDO::FETCH_ASSOC);
    $upsell=[];
    try{
        $u=od_ai_schema()->query("SELECT user_id FROM od_upsell_orders WHERE product='ia_refinar' AND status='paid'");
        foreach($u?:[] as $r)$upsell[(int)$r['user_id']]=true;
    }catch(Throwable $e){}
    // Conta do usuário buscado: acesso ao kit e liberação da IA, pela mesma regra da plataforma.
    $acct=null;
    if($q!==''){
        $u=db()->prepare('SELECT id,created_at FROM users WHERE lower(email)=?');$u->execute([$q]);$usr=$u->fetch(PDO::FETCH_ASSOC);
        if($usr){
            $uid=(int)$usr['id'];$ent=od_mp_entitlement($uid);
            $iaBump=false;try{$e=$db->prepare("SELECT 1 FROM od_entitlements e JOIN od_orders o ON o.id=e.order_id WHERE e.user_id=? AND e.status='active' AND (e.expires_at IS NULL OR e.expires_at>=CURRENT_TIMESTAMP) AND o.status='paid' AND o.addon_ia=1 LIMIT 1");$e->execute([$uid]);$iaBump=$e->fetchColumn()!==false;}catch(Throwable $ex){}
            $iaUp=false;try{$e=od_ai_schema()->prepare("SELECT 1 FROM od_upsell_orders WHERE user_id=? AND product='ia_refinar' AND status='paid' LIMIT 1");$e->execute([$uid]);$iaUp=$e->fetchColumn()!==false;}catch(Throwable $ex){}
            $addon=$ent?(int)($ent['addon']??0):0;
            $ord=$db->prepare('SELECT id,buyer_email,amount_cents,status,addon,addon_ia,created_at FROM od_orders WHERE activated_user_id=? ORDER BY created_at DESC');$ord->execute([$uid]);
            $acct=['uid'=>$uid,'created'=>(string)$usr['created_at'],'ent'=>$ent,'addon'=>$addon,'ia'=>$iaBump||$iaUp,'ia_via'=>$iaBump?'order bump':($iaUp?'compra na plataforma':''),'orders'=>$ord->fetchAll(PDO::FETCH_ASSOC)];
        } else $acct=['uid'=>0];
    }
    h('Pedidos',false);
    echo '<div class="od-launch od-adm"><a href="?page=painel">← Voltar ao painel</a><span class="od-launch-kicker">ACESSO RESTRITO AO PROPRIETÁRIO · SOMENTE LEITURA</span><h1>Pedidos</h1>';
    echo '<p>'.($q!==''?'Pedidos do e-mail buscado.':'Vendas pagas e pedidos dos últimos 3 dias, inclusive os ainda não pagos. Os e-mails aparecem mascarados; busque pelo e-mail completo para ver um comprador.').' Horários em Brasília.</p>';
    echo '<form method="get" class="od-adm-search"><input type="hidden" name="page" value="pedidos"><input type="email" name="email" placeholder="E-mail do comprador" value="'.esc($q).'" autocomplete="off"><button class="btn">Buscar</button>'.($q!==''?' <a href="?page=pedidos">Limpar</a>':'').'</form>';
    if($acct!==null){
        echo '<div class="od-adm-acct"><h2>Conta na plataforma</h2>';
        if(!$acct['uid'])echo '<p><strong>Não existe conta com esse e-mail.</strong> O acesso é criado quando o pagamento é confirmado pelo Mercado Pago e o comprador ativa pelo link do e-mail.</p>';
        else{
            $e=$acct['ent'];
            echo '<ul><li>Conta criada em '.od_adm_brt($acct['created']).'</li>';
            echo '<li>Kit: '.($e?'<strong>liberado</strong> até '.esc(substr((string)$e['expires_at'],0,10)):'<strong>não liberado</strong>').'</li>';
            echo '<li>Autoinspeção 360: '.($e&&$acct['addon']?'<strong>liberada</strong>':'não liberada').'</li>';
            echo '<li>Refinar com IA: '.($acct['ia']?'<strong>liberado</strong> ('.esc($acct['ia_via']).')':'<strong>não liberado</strong>').'</li>';
            echo '<li>Pedidos ligados a esta conta: '.count($acct['orders']).'</li></ul>';
        }
        echo '</div>';
    }
    if(!$rows){echo '<p><strong>Nenhum pedido com esse e-mail.</strong> Se o comprador usou outro e-mail no Mercado Pago, limpe a busca: a lista mostra também os pedidos dos últimos 3 dias, inclusive os ainda não pagos.</p><style>.od-adm-acct{background:#fff;border:1px solid #e1ebe7;border-radius:14px;padding:14px 18px;margin:0 0 16px}.od-adm-acct h2{font-size:17px;margin:0 0 8px}.od-adm-acct ul{margin:0;padding-left:18px;line-height:1.7}</style></div>';foot();exit;}
    echo '<div class="od-adm-wrap"><table class="od-adm-table"><thead><tr><th>Data</th><th>Comprador</th><th>Valor</th><th>Itens</th><th>Pagamento</th><th>Acesso ao kit</th><th>Refinar com IA</th><th>E-mail de acesso</th></tr></thead><tbody>';
    foreach($rows as $r){
        $paid=$r['status']==='paid';
        $itens='Kit'.((int)$r['addon']?' + Autoinspeção':'').((int)$r['addon_ia']?' + IA':'');
        $kit=$r['activated_user_id']?(($r['ent_status']??'')==='active'?'Liberado até '.esc(substr((string)$r['ent_expires'],0,10)):'Conta criada, acesso '.esc((string)($r['ent_status']??'sem registro'))):($paid?'Pago, conta ainda não ativada':'Aguardando pagamento');
        $uid=(int)($r['activated_user_id']??0);
        $ia=(int)$r['addon_ia']?($paid&&$uid&&($r['ent_status']??'')==='active'?'Liberada (bump)':'Comprada, aguardando ativação'):(isset($upsell[$uid])?'Liberada (compra na plataforma)':'Não comprou');
        $mail=$r['mail_status']?esc((string)$r['mail_status']).($r['mail_sent']?' em '.od_adm_brt((string)$r['mail_sent']):'').' ('.(int)$r['mail_attempts'].' tentativa'.((int)$r['mail_attempts']===1?'':'s').')':'Sem registro';
        echo '<tr><td>'.od_adm_brt((string)$r['created_at']).'</td><td>'.esc($q!==''?(string)$r['buyer_email']:od_adm_mask((string)$r['buyer_email'])).'</td><td>R$ '.number_format((int)$r['amount_cents']/100,2,',','.').'</td><td>'.esc($itens).'</td><td>'.($paid?'Pago':($r['status']==='pending'?'Aguardando confirmação':esc((string)$r['status']))).'</td><td>'.$kit.'</td><td>'.$ia.'</td><td>'.$mail.'</td></tr>';
    }
    echo '</tbody></table></div><style>.od-adm-search{display:flex;gap:8px;flex-wrap:wrap;margin:12px 0 18px}.od-adm-search input{flex:1;min-width:220px;padding:11px 12px;border:1.5px solid #d6e5e0;border-radius:10px;font:inherit}.od-adm-wrap{overflow-x:auto}.od-adm-table{width:100%;border-collapse:collapse;font-size:13.5px;background:#fff}.od-adm-table th,.od-adm-table td{padding:9px 10px;border-bottom:1px solid #e6eeeb;text-align:left;vertical-align:top}.od-adm-table th{font-size:12px;color:#5c7476;background:#f5f9f8;white-space:nowrap}.od-adm-acct{background:#fff;border:1px solid #e1ebe7;border-radius:14px;padding:14px 18px;margin:0 0 16px}.od-adm-acct h2{font-size:17px;margin:0 0 8px}.od-adm-acct ul{margin:0;padding-left:18px;line-height:1.7}</style></div>';
    foot();exit;
}
