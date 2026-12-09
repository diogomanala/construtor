<?php
/**
 * Diagnóstico gratuito de adequação à RDC 1.002/2025 (isca de leads).
 * Rota pública: ?page=diagnostico-gratis (também /rdc/diagnostico via .htaccess).
 * Envio: act=diag_lead (POST com CSRF), responde JSON com o resultado completo.
 * Meta: Lead no navegador + CAPI (fila od_meta_funnel_queue, mesmo event_id).
 * Não é certificação nem parecer: não usar "conforme", "aprovado" ou "certificado".
 */
declare(strict_types=1);

const OD_DIAG_VERSION='v1-20261209';

/** Perguntas de perfil (não pontuam, só definem o que se aplica). */
function od_diag_profile():array{
    return [
        ['id'=>'p_consult','q'=>'Quantos consultórios odontológicos funcionam no seu estabelecimento?','opts'=>['1'=>'Apenas 1','2'=>'2 ou mais']],
        ['id'=>'p_ester','q'=>'Onde os instrumentais da clínica são esterilizados?','opts'=>['interna'=>'Na própria clínica, com autoclave','terceirizada'=>'Em serviço terceirizado']],
        ['id'=>'p_rx','q'=>'A clínica tem aparelho de raio X?','opts'=>['sim'=>'Sim','nao'=>'Não']],
    ];
}

/**
 * Perguntas pontuadas. Base: RDC Anvisa 1.002/2025 (DOU 16/12/2025). Artigos conferidos em 09/12/2026.
 * w = peso; when = condição de perfil; kit = material do kit que ajuda (null quando o kit não resolve).
 */
function od_diag_questions():array{
    return [
        ['id'=>'q_lic','w'=>3,'q'=>'A clínica tem licença sanitária (alvará sanitário) válida?','title'=>'Licença sanitária','ref'=>'Art. 8º',
         'text'=>'O serviço só pode funcionar depois de concedida a licença sanitária inicial. Confira a validade e a lista de documentos pedida pela vigilância sanitária do seu município.','kit'=>null],
        ['id'=>'q_rt','w'=>3,'q'=>'Existe um cirurgião-dentista formalmente designado como Responsável Técnico (RT), com substituto quando há mais de um dentista?','title'=>'Responsável Técnico e substituto','ref'=>'Arts. 5º e 7º',
         'text'=>'O responsável legal deve designar um cirurgião-dentista habilitado como RT e, quando houver mais de um dentista, um substituto. A troca de RT deve ser comunicada à vigilância sanitária.','kit'=>null],
        ['id'=>'q_sdbpf','w'=>3,'q'=>'A clínica tem a Série de Documentos de Boas Práticas de Funcionamento (SDBPF) por escrito, assinada pelo responsável legal e revisada nos últimos 2 anos?','title'=>'SDBPF escrita, assinada e revisada','ref'=>'Arts. 110, 111 e 113',
         'text'=>'A SDBPF reúne as rotinas, os POPs e os planos da clínica. Ela precisa estar adaptada à realidade do serviço, acessível à equipe e à fiscalização, aprovada e assinada pelo responsável legal e revisada ao menos a cada 2 anos, quando aplicável. O art. 113 lista os documentos mínimos.','kit'=>'Manual-mestre da SDBPF e mapa dos 17 grupos'],
        ['id'=>'q_cap','w'=>2,'q'=>'A equipe assinou ciência dos procedimentos e recebe capacitação na admissão e periodicamente, com registro?','title'=>'Ciência e capacitação da equipe','ref'=>'Arts. 6º, 113 e 114',
         'text'=>'Os profissionais devem assinar ciência da SDBPF e receber capacitação admissional e periódica sobre os procedimentos. A SDBPF também deve ter um plano anual de educação permanente.','kit'=>'POP 17, Plano Anual de Educação Permanente e Termo de ciência da equipe'],
        ['id'=>'q_pop','w'=>2,'q'=>'Existe POP escrito para cada etapa do processamento dos instrumentais (recolhimento, limpeza, inspeção, embalagem, esterilização e guarda)?','title'=>'POPs do processamento de instrumentais','ref'=>'Arts. 57 e 113',
         'text'=>'O RT deve elaborar um POP detalhado para cada etapa do processamento dos dispositivos médicos. Mesmo com esterilização terceirizada, as etapas feitas dentro da clínica precisam estar descritas.','kit'=>'POPs 05 a 10, do recolhimento à desinfecção'],
        ['id'=>'q_ind','w'=>3,'when'=>['p_ester'=>'interna'],'q'=>'A autoclave é monitorada toda semana com indicador biológico e integrador químico (tipo 5 ou 6), cada pacote tem etiqueta com data, responsável e lote, e os registros de cada carga ficam guardados?','title'=>'Monitoramento da esterilização e rastreabilidade','ref'=>'Arts. 78 a 81, 89, 91 e 92',
         'text'=>'A RDC pede indicador tipo 1 e etiqueta com data, responsável e lote da carga em cada pacote, monitoramento semanal com indicador biológico e integrador químico tipo 5 ou 6, registro de cada carga e guarda desses registros por, no mínimo, 5 anos.','kit'=>'POP 07, POP 08 e POP 09, com formulários de registro'],
        ['id'=>'q_pgrss','w'=>2,'q'=>'A clínica tem Plano de Gerenciamento de Resíduos de Serviços de Saúde (PGRSS) atualizado?','title'=>'PGRSS','ref'=>'Art. 122',
         'text'=>'O PGRSS deve seguir a RDC 222/2018. A elaboração pode ser terceirizada, mas a execução do plano é verificada no local pela vigilância sanitária.','kit'=>'Roteiro estruturado do PGRSS e POP 11'],
        ['id'=>'q_psp','w'=>2,'q'=>'Existe Plano de Segurança do Paciente (PSP) e uma rotina para registrar e notificar incidentes e eventos adversos?','q2'=>'Existe Plano de Segurança do Paciente (PSP), Núcleo de Segurança do Paciente (NSP) constituído e uma rotina para notificar incidentes e eventos adversos?','title'=>'Segurança do paciente','ref'=>'Arts. 117 a 120',
         'text'=>'O PSP deve abranger, entre outros pontos, identificação do paciente, higiene das mãos, medicamentos, equipamentos e eventos adversos. Incidentes e eventos adversos são notificados mensalmente nas ferramentas da Anvisa.',
         'text2'=>' Com 2 ou mais consultórios individuais, a clínica também precisa constituir um Núcleo de Segurança do Paciente (NSP).','kit'=>'Plano de Segurança do Paciente e POP 14'],
        ['id'=>'q_man','w'=>2,'q'=>'Existe plano de manutenção dos equipamentos e registro de cada manutenção, com identificação do equipamento, serviço feito e assinatura?','title'=>'Manutenção e gerenciamento de tecnologias','ref'=>'Arts. 113, 131 e 134',
         'text'=>'A RDC pede plano de manutenção, Plano de Gerenciamento de Tecnologias conforme a RDC 509/2021 e registros com identificação do equipamento, detalhamento do serviço e assinatura do responsável.','kit'=>'PGTS, Plano Anual de Manutenção e POP 18'],
        ['id'=>'q_agua','w'=>2,'q'=>'Existe plano de monitoramento e controle da água, com registros, incluindo a água do equipo?','title'=>'Controle da água','ref'=>'Arts. 40 e 113',
         'text'=>'A água do equipo deve ser potável, e a SDBPF precisa incluir um plano de monitoramento e controle da água, com registros.','kit'=>'Plano de Monitoramento e Controle da Água e POP 15'],
        ['id'=>'q_urg','w'=>2,'q'=>'A clínica tem protocolos escritos para urgências e emergências e para acidentes com material biológico ou perfurocortante?','title'=>'Urgências e acidentes com material biológico','ref'=>'Arts. 113, 115 e 116',
         'text'=>'O serviço deve manter protocolo de atendimento a urgências e emergências, prestando assistência até a remoção segura do paciente, e protocolo de encaminhamento em caso de acidente com material biológico.','kit'=>'POP 12 e POP 13'],
        ['id'=>'q_rx','w'=>2,'when'=>['p_rx'=>'sim'],'q'=>'O raio X está cadastrado na vigilância sanitária, com levantamento radiométrico atualizado, vestimenta plumbífera e Programa de Proteção Radiológica?','title'=>'Radiologia','ref'=>'Arts. 139, 141, 144 e 146',
         'text'=>'O equipamento deve estar cadastrado na vigilância local, o levantamento radiométrico deve ser atualizado a cada 4 anos (ou quando mudar a área ou o equipamento), cada aparelho intraoral precisa de vestimenta plumbífera e a clínica deve implantar um Programa de Proteção Radiológica.','kit'=>null],
    ];
}
function od_diag_answers():array{return ['sim'=>'Sim','parcial'=>'Em parte','nao'=>'Não','naosei'=>'Não sei'];}

/** Calcula a nota no servidor a partir das respostas (o navegador só mostra a prévia). */
function od_diag_score(array $answers):array{
    $profile=[];
    foreach(od_diag_profile() as $p){$v=(string)($answers[$p['id']]??'');if(!isset($p['opts'][$v]))return ['ok'=>false];$profile[$p['id']]=$v;}
    $max=0;$got=0;$pend=[];$seen=0;
    foreach(od_diag_questions() as $q){
        $applies=true;foreach(($q['when']??[]) as $k=>$v)if(($profile[$k]??'')!==$v)$applies=false;
        if(!$applies)continue;
        $a=(string)($answers[$q['id']]??'');if(!isset(od_diag_answers()[$a]))return ['ok'=>false];
        $seen++;$max+=$q['w']*2;$pts=$a==='sim'?2:($a==='parcial'?1:0);$got+=$q['w']*$pts;
        if($a!=='sim'){
            $multi=$profile['p_consult']==='2';
            $pend[]=['id'=>$q['id'],'title'=>$q['title'],'ref'=>$q['ref'],'answer'=>od_diag_answers()[$a],'answer_key'=>$a,
                'text'=>$q['text'].($multi?($q['text2']??''):''),'kit'=>$q['kit'],'weight'=>$q['w']];
        }
    }
    usort($pend,static fn($x,$y)=>[$y['weight'],$x['answer_key']==='parcial'?1:0]<=>[$x['weight'],$y['answer_key']==='parcial'?1:0]);
    $score=$max>0?(int)round($got*100/$max):0;
    $band=$score>=80?'bom':($score>=50?'atencao':'alto');
    return ['ok'=>true,'score'=>$score,'band'=>$band,'pending'=>$pend,'answered'=>$seen,'profile'=>$profile];
}
function od_diag_band_label(string $band):array{
    return [
        'bom'=>['Bom caminho','Sua clínica já tem boa parte da base documental. Feche as pendências abaixo e mantenha os registros em dia.'],
        'atencao'=>['Atenção','Há pontos importantes em aberto. Vale organizar as pendências abaixo antes de uma visita da vigilância sanitária.'],
        'alto'=>['Prioridade alta','Boa parte dos itens básicos ainda não está organizada. Comece pelas pendências de maior peso, no topo da lista.'],
    ][$band]??['',''];
}

function od_diag_db():PDO{
    $db=od_orders_db();
    $db->exec("CREATE TABLE IF NOT EXISTS od_diag_leads(id INTEGER PRIMARY KEY,created_at INTEGER NOT NULL,name TEXT NOT NULL,email TEXT NOT NULL,phone TEXT NOT NULL,score INTEGER NOT NULL,band TEXT NOT NULL,pending_count INTEGER NOT NULL,answers TEXT NOT NULL,version TEXT NOT NULL,utm TEXT NOT NULL DEFAULT '',ip_hash TEXT NOT NULL DEFAULT '',mail_ok INTEGER NOT NULL DEFAULT 0,event_id TEXT NOT NULL DEFAULT '')");
    $db->exec("CREATE INDEX IF NOT EXISTS od_diag_leads_email ON od_diag_leads(email)");
    $db->exec("CREATE INDEX IF NOT EXISTS od_diag_leads_ip ON od_diag_leads(ip_hash,created_at)");
    return $db;
}
function od_diag_json(array $data,int $status=200):never{
    http_response_code($status);header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
    echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG);exit;
}
function od_diag_phone(string $raw):string{
    $p=preg_replace('/\D/','',$raw)??'';if(strlen($p)>=12&&str_starts_with($p,'55'))$p=substr($p,2);
    return preg_match('/^[1-9][0-9][2-9][0-9]{7,8}$/D',$p)?$p:'';
}
function od_diag_utm():string{
    $u=$_SESSION['od_diag_utm']??[];return is_array($u)?json_encode($u,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES):'';
}
function od_diag_capture_utm():void{
    $keep=[];foreach(['utm_source','utm_medium','utm_campaign','utm_content','utm_term'] as $k){$v=$_GET[$k]??'';if(is_string($v)&&$v!==''&&strlen($v)<=150)$keep[$k]=preg_replace('/[^\p{L}\p{N}._|:+\- ]/u','',$v);}
    if($keep)$_SESSION['od_diag_utm']=$keep;
}

/** Fila CAPI: Lead com e-mail, telefone e nome em hash, mesmo event_id do navegador. */
function od_diag_capi_lead(PDO $db,string $eventId,string $email,string $phone,string $name,int $now):void{
    try{
        od_funnel_schema($db);
        $user=od_funnel_user();
        $user['em']=[hash('sha256',strtolower(trim($email)))];
        if($ph=od_funnel_phone_hash($phone))$user['ph']=[$ph];
        $first=mb_strtolower(trim(explode(' ',trim($name))[0]??''),'UTF-8');
        if($first!=='')$user['fn']=[hash('sha256',$first)];
        $user['external_id']=[hash('sha256','od-lead|'.strtolower(trim($email)))];
        $ev=['event_name'=>'Lead','event_time'=>$now,'event_id'=>$eventId,'action_source'=>'website',
             'event_source_url'=>'https://odontonegocios.com/rdc/diagnostico','user_data'=>$user,
             'custom_data'=>['content_name'=>'diagnostico-rdc','content_category'=>'lead_magnet']];
        $db->prepare("INSERT OR IGNORE INTO od_meta_funnel_queue(event_id,event_name,event_time,choice_ref,payload,next_at) VALUES(?,?,?,?,?,?)")
           ->execute([$eventId,'Lead',$now,OD_FUNNEL_REF,json_encode($ev,JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES),$now]);
    }catch(Throwable $e){error_log('[Odonto Diag] CAPI lead queue failed');}
}

function od_diag_email_body(string $name,array $r):string{
    $first=trim(explode(' ',trim($name))[0]??'');
    [$label,$desc]=od_diag_band_label($r['band']);
    $b=($first!==''?'Olá, '.$first.'!':'Olá!')."\r\n\r\n";
    $b.="Aqui está o resultado do seu Diagnóstico de adequação à RDC 1.002/2025.\r\n\r\n";
    $b.='Nota: '.$r['score'].' de 100 ('.$label.")\r\n".$desc."\r\n\r\n";
    if(!$r['pending']){$b.="Você respondeu Sim em todos os itens avaliados. Mantenha os registros atualizados e revise a documentação com o RT periodicamente.\r\n\r\n";}
    else{
        $b.='Pendências encontradas: '.count($r['pending'])."\r\n\r\n";
        $i=1;foreach($r['pending'] as $p){
            $b.=$i++.'. '.$p['title'].' ('.$p['ref'].'). Sua resposta: '.$p['answer']."\r\n".$p['text']."\r\n";
            if($p['kit'])$b.='No kit Odonto em Dia: '.$p['kit']."\r\n";
            $b.="\r\n";
        }
    }
    $b.="Quer resolver a parte documental sem começar do zero?\r\nO kit Odonto em Dia traz 30 modelos editáveis (POPs, planos e formulários) organizados pela RDC 1.002/2025, com editor online e pasta para impressão, por R$ 67 em pagamento único:\r\n";
    $b.="https://odontonegocios.com/rdc/?utm_source=diagnostico&utm_medium=email&utm_campaign=diagnostico-rdc\r\n\r\n";
    $b.="Importante: este diagnóstico é uma autoavaliação orientativa feita a partir das suas respostas. Não é inspeção, parecer técnico ou certificação, e não tem vínculo com a Anvisa. A aplicação de cada requisito depende do seu serviço e deve ser confirmada com o responsável técnico e a vigilância sanitária local.\r\n\r\n";
    $b.="Odonto em Dia\r\nVocê recebeu este e-mail porque fez o diagnóstico em odontonegocios.com/rdc/diagnostico. Para não receber mais mensagens, responda com SAIR.\r\n";
    return $b;
}

function od_diag_submit():never{
    $now=time();
    if(!empty($_POST['website']))od_diag_json(['ok'=>true,'result'=>null]); // honeypot
    $answers=json_decode((string)($_POST['answers']??''),true);
    if(!is_array($answers))od_diag_json(['error'=>'Respostas inválidas. Recarregue a página.'],422);
    $r=od_diag_score($answers);if(!$r['ok'])od_diag_json(['error'=>'Responda todas as perguntas.'],422);
    $name=trim(preg_replace('/\s+/u',' ',(string)($_POST['name']??''))??'');
    $email=strtolower(trim((string)($_POST['email']??'')));
    $phone=od_diag_phone((string)($_POST['phone']??''));
    if(mb_strlen($name)<2||mb_strlen($name)>120||!preg_match('/^[\p{L}\p{M}][\p{L}\p{M}\s\'’.-]*$/u',$name))od_diag_json(['error'=>'Informe seu nome.','field'=>'name'],422);
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>180)od_diag_json(['error'=>'Confira o e-mail. É nele que você recebe o resultado.','field'=>'email'],422);
    if($phone==='')od_diag_json(['error'=>'Informe o WhatsApp com DDD.','field'=>'phone'],422);
    $eventId=(string)($_POST['event_id']??'');if(!preg_match('/^od_lead_[a-f0-9]{32}$/D',$eventId))$eventId='od_lead_'.bin2hex(random_bytes(16));
    $db=od_diag_db();
    $ip=(string)($_SERVER['REMOTE_ADDR']??'');$ipHash=hash('sha256','od-diag|'.$ip);
    $q=$db->prepare('SELECT COUNT(*) FROM od_diag_leads WHERE ip_hash=? AND created_at>?');$q->execute([$ipHash,$now-3600]);
    if((int)$q->fetchColumn()>=8)od_diag_json(['error'=>'Muitos envios seguidos. Tente de novo em alguns minutos.'],429);
    // Um e-mail de resultado por endereço a cada 10 minutos (evita abuso do envio).
    $q=$db->prepare('SELECT COUNT(*) FROM od_diag_leads WHERE email=? AND created_at>? AND mail_ok=1');$q->execute([$email,$now-600]);$recentMail=(int)$q->fetchColumn()>0;
    $ins=$db->prepare('INSERT INTO od_diag_leads(created_at,name,email,phone,score,band,pending_count,answers,version,utm,ip_hash,event_id) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)');
    $ins->execute([$now,$name,$email,$phone,$r['score'],$r['band'],count($r['pending']),json_encode($answers,JSON_UNESCAPED_UNICODE),OD_DIAG_VERSION,od_diag_utm(),$ipHash,$eventId]);
    $leadId=(int)$db->lastInsertId();
    $firstLead=true;$q=$db->prepare('SELECT COUNT(*) FROM od_diag_leads WHERE email=? AND id<>?');$q->execute([$email,$leadId]);if((int)$q->fetchColumn()>0)$firstLead=false;
    if($firstLead)od_diag_capi_lead($db,$eventId,$email,$phone,$name,$now);
    $mailOk=false;
    if(!$recentMail){
        try{$mailOk=od_access_send($email,'Seu resultado: nota '.$r['score'].' no diagnóstico da RDC 1.002',od_diag_email_body($name,$r));}catch(Throwable $e){$mailOk=false;}
        $db->prepare('UPDATE od_diag_leads SET mail_ok=? WHERE id=?')->execute([$mailOk?1:0,$leadId]);
    }
    $_SESSION['od_diag_contact']=['name'=>$name,'email'=>$email,'phone'=>$phone];
    $checkout='/rdc/?page=checkout&'.http_build_query(['nome'=>$name,'email'=>$email,'tel'=>$phone,'utm_source'=>'diagnostico','utm_medium'=>'resultado']);
    od_diag_json(['ok'=>true,'lead_event'=>$firstLead?$eventId:null,'mail'=>$mailOk||$recentMail,'result'=>[
        'score'=>$r['score'],'band'=>$r['band'],'label'=>od_diag_band_label($r['band'])[0],'desc'=>od_diag_band_label($r['band'])[1],
        'pending'=>array_map(static fn($p)=>array_diff_key($p,['weight'=>1,'answer_key'=>1,'id'=>1]),$r['pending']),
        'checkout'=>$checkout]]);
}

function od_diag_page():never{
    od_diag_capture_utm();
    // Esta página usa a fonte Sora (Google Fonts): CSP própria, igual à geral mais os domínios de fonte.
    header('Content-Security-Policy: default-src \'self\'; style-src \'self\' \'unsafe-inline\' https://fonts.googleapis.com; font-src \'self\' https://fonts.gstatic.com; script-src \'self\' \'unsafe-inline\' https://connect.facebook.net; img-src \'self\' data: https://www.facebook.com; connect-src \'self\' https://www.facebook.com https://connect.facebook.net; base-uri \'self\'; form-action \'self\'');
    header('Cache-Control: private, no-store');
    $cfg=['profile'=>od_diag_profile(),'questions'=>array_map(static fn($q)=>['id'=>$q['id'],'q'=>$q['q'],'q2'=>$q['q2']??null,'w'=>$q['w'],'when'=>$q['when']??null],od_diag_questions()),
          'answers'=>od_diag_answers(),'csrf'=>csrf(),'labels'=>['bom'=>od_diag_band_label('bom'),'atencao'=>od_diag_band_label('atencao'),'alto'=>od_diag_band_label('alto')]];
    $json=json_encode($cfg,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT);
    $pixel=od_meta_pixel_head('diagnostico-gratis');
    ?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Diagnóstico grátis de adequação à RDC 1.002/2025 | Odonto em Dia</title>
<meta name="description" content="Responda 15 perguntas rápidas e descubra a nota de adequação do seu consultório à RDC Anvisa 1.002/2025, com a lista de pendências e os artigos da norma. Grátis.">
<meta name="theme-color" content="#064E3B">
<meta property="og:title" content="Seu consultório está pronto para a RDC 1.002/2025?">
<meta property="og:description" content="Diagnóstico grátis em 3 minutos: nota de 0 a 100 e lista de pendências com os artigos da norma.">
<link rel="icon" type="image/svg+xml" href="/rdc/assets/favicon.svg?v=9">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/rdc/assets/diagnostico.css?v=1">
<?=$pixel?>
</head>
<body>
<header class="dg-top"><a class="dg-brand" href="/rdc/?utm_source=diagnostico&amp;utm_medium=topo"><img src="/rdc/assets/favicon.svg?v=9" width="30" height="30" alt=""><span>odonto<b>emdia</b></span></a><span class="dg-top-tag">Diagnóstico gratuito</span></header>
<main class="dg">
  <section class="dg-screen dg-intro is-active" data-screen="intro">
    <span class="dg-pill">RDC Anvisa 1.002/2025</span>
    <h1>Seu consultório está pronto para a <span>nova RDC</span> da odontologia?</h1>
    <p class="dg-lead">Responda até 15 perguntas rápidas e receba uma nota de 0 a 100, com a lista do que ainda falta e o artigo da norma de cada pendência.</p>
    <ul class="dg-points">
      <li>Leva cerca de 3 minutos</li>
      <li>Perguntas baseadas no texto publicado da RDC</li>
      <li>Resultado completo também no seu e-mail</li>
    </ul>
    <button class="dg-btn" type="button" data-start>Começar o diagnóstico grátis</button>
    <p class="dg-fine">Autoavaliação orientativa. Não é inspeção, parecer ou certificação e não tem vínculo com a Anvisa.</p>
  </section>

  <section class="dg-screen dg-quiz" data-screen="quiz" aria-live="polite">
    <div class="dg-progress"><div class="dg-progress-bar"><span data-bar></span></div><small data-count></small></div>
    <div class="dg-card">
      <small class="dg-kicker" data-kicker></small>
      <h2 data-question></h2>
      <div class="dg-options" data-options role="radiogroup"></div>
    </div>
    <button class="dg-back" type="button" data-back>Voltar</button>
  </section>

  <section class="dg-screen dg-gate" data-screen="gate">
    <div class="dg-score-card">
      <div class="dg-gauge" data-gauge><svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="52" class="dg-g-bg"/><circle cx="60" cy="60" r="52" class="dg-g-fg" data-arc/></svg><div><strong data-score>0</strong><small>de 100</small></div></div>
      <div><span class="dg-band" data-band></span><h2>Sua nota de adequação está pronta</h2><p data-pendsum></p></div>
    </div>
    <div class="dg-locked" aria-hidden="true"><div></div><div></div><div></div></div>
    <form class="dg-form" data-form novalidate>
      <h3>Veja a lista completa de pendências</h3>
      <p>Mostramos agora na tela e enviamos uma cópia para o seu e-mail, com o artigo da RDC de cada item.</p>
      <label>Seu nome<input name="name" autocomplete="name" required maxlength="120" placeholder="Nome e sobrenome"></label>
      <label>E-mail<input name="email" type="email" inputmode="email" autocomplete="email" autocapitalize="off" required maxlength="180" placeholder="voce@consultorio.com.br"></label>
      <label>WhatsApp com DDD<input name="phone" type="tel" inputmode="tel" autocomplete="tel-national" required maxlength="19" placeholder="(21) 99999-9999"></label>
      <input class="dg-hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
      <p class="dg-error" data-error role="alert"></p>
      <button class="dg-btn" type="submit" data-submit>Ver meu resultado completo</button>
      <p class="dg-fine">Ao continuar, você concorda em receber o resultado e conteúdos sobre a RDC por e-mail. Você pode cancelar quando quiser. <a href="/rdc/?page=politica-privacidade" target="_blank" rel="noopener">Política de privacidade</a>.</p>
    </form>
  </section>

  <section class="dg-screen dg-result" data-screen="result">
    <div class="dg-score-card">
      <div class="dg-gauge" data-gauge2><svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="52" class="dg-g-bg"/><circle cx="60" cy="60" r="52" class="dg-g-fg" data-arc2/></svg><div><strong data-score2>0</strong><small>de 100</small></div></div>
      <div><span class="dg-band" data-band2></span><h2 data-title2></h2><p data-desc2></p><p class="dg-mailnote" data-mailnote></p></div>
    </div>
    <h3 class="dg-list-title" data-listtitle></h3>
    <ol class="dg-list" data-list></ol>
    <aside class="dg-offer">
      <span class="dg-pill">Para resolver a parte documental</span>
      <h3>Não comece do zero</h3>
      <p>O kit Odonto em Dia traz <strong>30 modelos editáveis</strong> (POPs, planos e formulários) organizados pela RDC 1.002/2025, com editor online, videoaulas e pasta A4 com a identidade da sua clínica.</p>
      <ul class="dg-points"><li>Pagamento único de R$ 67, sem mensalidade</li><li>Acesso imediato por e-mail</li><li>7 dias para desistência</li></ul>
      <a class="dg-btn" href="/rdc/?utm_source=diagnostico&amp;utm_medium=resultado" data-offer>Conhecer o kit completo</a>
      <a class="dg-link" href="/rdc/?page=checkout" data-checkout>Ir direto para o pagamento</a>
    </aside>
    <p class="dg-fine">Este diagnóstico é uma autoavaliação orientativa feita a partir das suas respostas. Não é inspeção, parecer técnico ou certificação, e não tem vínculo com a Anvisa. A aplicação de cada requisito depende do serviço e deve ser confirmada com o responsável técnico e a vigilância sanitária local. Base: RDC Anvisa 1.002/2025, publicada no DOU de 16/12/2025.</p>
  </section>
</main>
<footer class="dg-foot">Odonto em Dia · <a href="/rdc/?page=termos">Termos de uso</a> · <a href="/rdc/?page=politica-privacidade">Privacidade</a></footer>
<script>window.odDiag=<?=$json?>;</script>
<script src="/rdc/assets/diagnostico.js?v=1" defer></script>
</body>
</html>
<?php exit;
}

/** Lista de leads para o proprietário (usuário 1, piloto), com exportação CSV. */
function od_diag_admin_page():never{
    if((int)user()!==1||!od_is_pilot((int)user())){http_response_code(403);exit('Acesso restrito.');}
    $rows=od_diag_db()->query('SELECT id,created_at,name,email,phone,score,band,pending_count,utm,mail_ok FROM od_diag_leads ORDER BY id DESC LIMIT 2000')->fetchAll();
    if(($_GET['csv']??'')==='1'){
        header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="leads-diagnostico.csv"');
        $out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");fputcsv($out,['data_utc','nome','email','whatsapp','nota','faixa','pendencias','utm','email_enviado']);
        foreach($rows as $r)fputcsv($out,[gmdate('Y-m-d H:i',(int)$r['created_at']),$r['name'],$r['email'],$r['phone'],$r['score'],$r['band'],$r['pending_count'],$r['utm'],$r['mail_ok']]);
        exit;
    }
    h('Leads do diagnóstico');
    echo '<p class="lead">'.count($rows).' envios (mais recentes primeiro). <a href="?page=leads-diagnostico&amp;csv=1">Baixar CSV</a></p><div style="overflow:auto"><table style="width:100%;border-collapse:collapse;font-size:14px"><thead><tr><th style="text-align:left">Data (UTC)</th><th style="text-align:left">Nome</th><th style="text-align:left">E-mail</th><th style="text-align:left">WhatsApp</th><th>Nota</th><th>Pend.</th><th>E-mail</th></tr></thead><tbody>';
    foreach($rows as $r)echo '<tr style="border-top:1px solid #e3ece8"><td>'.esc(gmdate('d/m H:i',(int)$r['created_at'])).'</td><td>'.esc($r['name']).'</td><td>'.esc($r['email']).'</td><td><a href="https://wa.me/55'.esc($r['phone']).'" target="_blank" rel="noopener">'.esc($r['phone']).'</a></td><td style="text-align:center">'.(int)$r['score'].'</td><td style="text-align:center">'.(int)$r['pending_count'].'</td><td style="text-align:center">'.($r['mail_ok']?'ok':'não').'</td></tr>';
    echo '</tbody></table></div>';foot();exit;
}
