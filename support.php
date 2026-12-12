<?php
declare(strict_types=1);

// Suporte autenticado da área de membros. Nunca incluir dados de pacientes.
function od_support_categories():array {
    return [
        'acesso'=>'Acesso à minha conta',
        'documentos'=>'Documentos e edição',
        'uso'=>'Como usar a plataforma',
        'pagamento'=>'Pagamento e compra',
        'erro'=>'Erro ou problema técnico',
        'outro'=>'Outro assunto',
    ];
}

function od_support_recipient(string $default):string {
    $to=defined('OD_SUPPORT_TO')?(string)OD_SUPPORT_TO:(string)(getenv('OD_SUPPORT_TO')?:'');
    return filter_var($to,FILTER_VALIDATE_EMAIL)?$to:$default;
}

/** Avisa a equipe pelo mesmo canal do e-mail de acesso (Resend, com mail() de reserva). */
function od_support_notify(int $id,string $title,string $body,string $replyTo,string $to):string {
    try {
        return od_access_send_via($to,'[Odonto em Dia] Suporte #'.$id.' - '.$title,$body,$replyTo,'Suporte Odonto em Dia','suporte');
    } catch(Throwable $e) {
        error_log('[Odonto suporte] Falha ao notificar o chamado '.$id.': '.get_class($e));
        return '';
    }
}

function od_support_db():PDO {
    $p=db();
    $p->exec("CREATE TABLE IF NOT EXISTS od_support_tickets (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        clinic_id INTEGER NOT NULL,
        email TEXT NOT NULL,
        clinic_name TEXT NOT NULL,
        category TEXT NOT NULL,
        subject TEXT NOT NULL,
        message TEXT NOT NULL,
        email_status TEXT NOT NULL DEFAULT 'pending',
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )");
    $p->exec('CREATE INDEX IF NOT EXISTS od_support_by_user ON od_support_tickets(user_id,created_at)');
    return $p;
}

function od_support_post():never {
    $uid=(int)(user()??0);
    $clinic=clinic();
    if($uid<1 || !$clinic){http_response_code(403);exit('Acesso necessário.');}

    $category=$_POST['category']??null;
    $subject=$_POST['subject']??null;
    $message=$_POST['message']??null;
    $website=$_POST['website']??'';
    if(!is_string($category)||!is_string($subject)||!is_string($message)||!is_string($website)){
        flash('Preencha os campos corretamente.');
        redirect('?page=suporte');
    }
    // Campo antispam invisível para usuários reais.
    if($website!==''){redirect('?page=suporte');}
    $categories=od_support_categories();
    $subject=trim(preg_replace('/[\r\n]+/u',' ',$subject)??'');
    $message=trim(str_replace(["\r\n","\r"],"\n",$message));
    if(!isset($categories[$category])||mb_strlen($subject)<5||mb_strlen($subject)>120||
       mb_strlen($message)<20||mb_strlen($message)>3000){
        flash('Escolha um assunto, escreva um título de 5 a 120 caracteres e detalhe o pedido em 20 a 3.000 caracteres.');
        redirect('?page=suporte');
    }

    $db=od_support_db();
    $limit=$db->prepare("SELECT COUNT(*) FROM od_support_tickets WHERE user_id=? AND created_at >= datetime('now','-1 hour')");
    $limit->execute([$uid]);
    if((int)$limit->fetchColumn()>=3){
        flash('Você já abriu três solicitações na última hora. Aguarde um pouco antes de enviar outra.');
        redirect('?page=suporte');
    }

    $q=$db->prepare('SELECT email FROM users WHERE id=?');
    $q->execute([$uid]);
    $email=(string)$q->fetchColumn();
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){http_response_code(422);exit('E-mail de cadastro inválido.');}
    $clinicName=mb_substr((string)$clinic['name'],0,180);

    $insert=$db->prepare('INSERT INTO od_support_tickets(user_id,clinic_id,email,clinic_name,category,subject,message) VALUES(?,?,?,?,?,?,?)');
    $insert->execute([$uid,(int)$clinic['id'],$email,$clinicName,$category,$subject,$message]);
    $id=(int)$db->lastInsertId();

    $body="NOVO CHAMADO - ODONTO EM DIA\r\n"
        ."Protocolo: #".$id."\r\n"
        ."Categoria: ".$categories[$category]."\r\n"
        ."Assunto: ".$subject."\r\n"
        ."Clínica: ".$clinicName."\r\n"
        ."Usuário ID: ".$uid."\r\n"
        ."E-mail de resposta: ".$email."\r\n"
        ."Enviado em: ".date('d/m/Y H:i:s')."\r\n"
        ."\r\nMENSAGEM:\r\n".$message."\r\n\r\n"
        ."Responda diretamente a este e-mail para atender a solicitação.\r\n"
        ."Todos os chamados também ficam em https://odontonegocios.com/rdc/?page=chamados\r\n";
    // Destino padrão dos avisos; OD_SUPPORT_TO no arquivo privado de configuração substitui.
    $supportDefault=('titecweb@gmail.com');
    $via=od_support_notify($id,$categories[$category].' - '.$subject,$body,$email,od_support_recipient($supportDefault));
    $db->prepare('UPDATE od_support_tickets SET email_status=? WHERE id=?')->execute([$via!==''?$via:'failed',$id]);
    flash('Solicitação #'.$id.' recebida. Nossa equipe vai responder no e-mail '.$email.'.');
    redirect('?page=suporte');
}

function od_support_page():never {
    $uid=(int)(user()??0);
    if($uid<1){http_response_code(403);exit('Faça login.');}
    $q=od_support_db()->prepare('SELECT id,category,subject,email_status,created_at FROM od_support_tickets WHERE user_id=? ORDER BY id DESC LIMIT 5');
    $q->execute([$uid]);
    $tickets=$q->fetchAll();
    h('Suporte',false);
    echo '<div class="od-support-page"><header class="od-support-head"><span class="od-support-eyebrow">CENTRAL DE AJUDA</span><h1>Como podemos ajudar?</h1><p>Tem alguma dúvida sobre o kit, os documentos ou o acesso? Envie uma mensagem e nossa equipe poderá responder pelo e-mail cadastrado.</p></header>';
    echo '<div class="od-support-grid"><section class="od-support-card"><div class="od-support-card-heading"><h2>Enviar solicitação</h2><p>Descreva o que aconteceu ou o que você precisa.</p></div>';
    echo '<form class="od-support-form" method="post" action="?page=suporte">'.token().'<input type="hidden" name="act" value="support_create"><div class="od-support-honeypot" aria-hidden="true"><label>Seu site<input name="website" tabindex="-1" autocomplete="off"></label></div>';
    echo '<label for="od-support-category">Sobre o que precisa de ajuda?</label><select id="od-support-category" name="category" required><option value="" selected disabled>Selecione um assunto</option>';
    foreach(od_support_categories() as $value=>$label)echo '<option value="'.esc($value).'">'.esc($label).'</option>';
    echo '</select><label for="od-support-subject">Título da solicitação</label><input id="od-support-subject" type="text" name="subject" required minlength="5" maxlength="120" placeholder="Ex.: Não consigo editar um POP">';
    echo '<label for="od-support-message">Conte o que aconteceu</label><textarea id="od-support-message" name="message" required minlength="20" maxlength="3000" rows="7" placeholder="Explique sua dúvida, informe em qual tela está e o que tentou fazer."></textarea>';
    echo '<p class="od-support-privacy">Não envie nomes, prontuários, fotos ou informações pessoais de pacientes.</p><button type="submit" class="od-support-submit">Enviar solicitação</button></form></section>';
    echo '<aside class="od-support-aside"><section class="od-support-aside-card"><span class="od-support-aside-kicker">COMO FUNCIONA</span><h2>Atendimento pelo painel</h2><p>Envie sua solicitação pelo formulário. Nossa equipe recebe os detalhes e pode responder no e-mail cadastrado na sua conta.</p></section>';
    echo '<section class="od-support-aside-card od-support-tip"><h2>Para agilizar o atendimento</h2><p>Informe qual documento ou funcionalidade está usando e descreva o erro exibido. Evite compartilhar dados de pacientes.</p></section></aside></div>';
    if($tickets){
        echo '<section class="od-support-history"><h2>Suas últimas solicitações</h2><div class="od-support-history-list">';
        foreach($tickets as $t){
            echo '<div class="od-support-ticket"><span class="od-support-ticket-number">#'.(int)$t['id'].'</span><div><strong>'.esc($t['subject']).'</strong><small>'.esc($t['created_at']).'</small></div><span class="od-support-status is-queued">Recebida</span></div>';
        }
        echo '</div></section>';
    }
    echo '</div>';
    foot();exit;
}

/** Lista de chamados para o proprietário (somente leitura). Mostra também os que o aviso por e-mail não entregou. */
function od_support_admin_page():never {
    if(!user()){redirect('?page=entrar');}
    if((int)user()!==1||!od_is_pilot((int)user())){http_response_code(403);exit('Acesso restrito.');}
    $rows=od_support_db()->query('SELECT * FROM od_support_tickets ORDER BY id DESC LIMIT 100')->fetchAll(PDO::FETCH_ASSOC);
    $cats=od_support_categories();
    $label=['resend'=>'Aviso enviado (Resend)','mail'=>'Aviso enviado (servidor)','queued'=>'Aviso pelo método antigo (sem garantia de entrega)','failed'=>'Aviso não enviado','pending'=>'Aviso não enviado'];
    h('Chamados',false);
    echo '<div class="od-launch od-adm"><a href="?page=painel">← Voltar ao painel</a><span class="od-launch-kicker">ACESSO RESTRITO AO PROPRIETÁRIO · SOMENTE LEITURA</span><h1>Chamados de suporte</h1>';
    echo '<p>Últimos 100 chamados, do mais novo para o mais antigo. Horário do servidor (UTC). Para responder, clique no e-mail do cliente.</p>';
    if(!$rows){echo '<p><strong>Nenhum chamado registrado.</strong></p></div>';foot();exit;}
    foreach($rows as $r){
        $st=(string)$r['email_status'];
        $mailto='mailto:'.rawurlencode((string)$r['email']).'?subject='.rawurlencode('Re: Suporte #'.(int)$r['id'].' - '.(string)$r['subject']);
        echo '<section class="card" style="margin:0 0 14px"><h2 style="margin:0 0 6px">#'.(int)$r['id'].' · '.esc((string)$r['subject']).'</h2>'
            .'<p style="margin:0 0 8px;font-size:13.5px;color:#5c7476">'.esc((string)$r['created_at']).' · '.esc($cats[$r['category']]??(string)$r['category']).' · '.esc((string)$r['clinic_name']).' · <a href="'.esc($mailto).'">'.esc((string)$r['email']).'</a> · '.esc($label[$st]??$st).'</p>'
            .'<div style="white-space:pre-wrap;font-size:14.5px;line-height:1.5">'.esc((string)$r['message']).'</div></section>';
    }
    echo '</div>';foot();exit;
}
