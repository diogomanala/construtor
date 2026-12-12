<?php
declare(strict_types=1);
ini_set('display_errors','0');
error_reporting(E_ALL);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');
header('Content-Security-Policy: default-src \'self\'; style-src \'self\' \'unsafe-inline\'; script-src \'self\' \'unsafe-inline\' https://connect.facebook.net; img-src \'self\' data: blob: https://images.unsplash.com https://www.facebook.com; connect-src \'self\' https://www.facebook.com https://connect.facebook.net; frame-src https://www.youtube-nocookie.com; base-uri \'self\'; form-action \'self\' https://www.mercadopago.com.br https://www.mercadopago.com');
$secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['httponly'=>true,'secure'=>$secure,'samesite'=>'Lax','path'=>'/rdc']);
session_start();
function esc($v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function db():PDO {static $p=null;if($p)return $p; $dir=__DIR__.'/data';if(!is_dir($dir))mkdir($dir,0700,true); $p=new PDO('sqlite:'.$dir.'/odonto_em_dia.sqlite',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$p->exec('PRAGMA busy_timeout=5000');$p->exec('CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY,email TEXT UNIQUE NOT NULL,password TEXT NOT NULL,created_at TEXT DEFAULT CURRENT_TIMESTAMP)');$p->exec('CREATE TABLE IF NOT EXISTS clinics(id INTEGER PRIMARY KEY,user_id INTEGER NOT NULL,name TEXT NOT NULL,cnpj TEXT DEFAULT \'\',city TEXT DEFAULT \'\',state TEXT DEFAULT \'\',rt_name TEXT DEFAULT \'\',rt_cro TEXT DEFAULT \'\',chairs INTEGER DEFAULT 1,has_xray INTEGER DEFAULT 0,has_sedation INTEGER DEFAULT 0,sterilization TEXT DEFAULT \'interna\',created_at TEXT DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id))');$p->exec('CREATE TABLE IF NOT EXISTS tasks(id INTEGER PRIMARY KEY,clinic_id INTEGER NOT NULL,group_no INTEGER NOT NULL,status TEXT DEFAULT \'pendente\',responsible TEXT DEFAULT \'\',due_date TEXT DEFAULT \'\',notes TEXT DEFAULT \'\',updated_at TEXT DEFAULT CURRENT_TIMESTAMP,UNIQUE(clinic_id,group_no))');$p->exec('CREATE TABLE IF NOT EXISTS checks(id INTEGER PRIMARY KEY,clinic_id INTEGER NOT NULL,code TEXT NOT NULL,status TEXT DEFAULT \'nao_avaliado\',notes TEXT DEFAULT \'\',UNIQUE(clinic_id,code))');return $p;}
function groups():array{return [1=>'Licenciamento e regularização',2=>'Responsabilidades técnicas e equipe',3=>'Estrutura física e instalações',4=>'Equipamentos e manutenção',5=>'Água e condições ambientais',6=>'Higienização e limpeza',7=>'Biossegurança e EPIs',8=>'Processamento de produtos para saúde',9=>'Resíduos de serviços de saúde',10=>'Segurança do paciente',11=>'Medicamentos e insumos',12=>'Controle de infecções',13=>'Prontuários e registros',14=>'Radiologia (quando aplicável)',15=>'Sedação e urgências (quando aplicável)',16=>'Capacitação e treinamento',17=>'Monitoramento e melhoria contínua'];}
// Os grupos acima são categorias de trabalho para organização da plataforma; não são transcrição literal do artigo 113.
function checks():array{return ['A01'=>'Licença sanitária e documentos de regularização','A02'=>'Responsável técnico identificado e documentado','A03'=>'Rotinas de higienização registradas','A04'=>'Controle de esterilização documentado','A05'=>'Rastreabilidade dos materiais processados','A06'=>'PGRSS avaliado e atualizado','A07'=>'Registros de capacitação da equipe','A08'=>'Manutenção dos equipamentos documentada','A09'=>'Registros de incidentes e ações corretivas','A10'=>'Protocolos de atendimento de urgência revisados','A11'=>'Condições de armazenamento verificadas','A12'=>'Registros de controle de qualidade disponíveis','A13'=>'Rotina de avaliação de riscos registrada','A14'=>'Prontuários organizados e protegidos','A15'=>'Documentação de radiologia verificada, se aplicável'];}
function csrf():string {$scope=(string)($_SESSION['uid']??0).':'.(string)($_SESSION['od_unit_id']??0);if(empty($_SESSION['csrf'])||($_SESSION['od_csrf_scope']??'')!==$scope){$_SESSION['csrf']=bin2hex(random_bytes(24));$_SESSION['od_csrf_scope']=$scope;}return $_SESSION['csrf'];}
function token():string{return '<input type="hidden" name="csrf" value="'.esc(csrf()).'">';}
function redirect(string $url='?'):never{header('Location: '.$url, true,303);exit;}
function user():?int{return isset($_SESSION['uid'])?(int)$_SESSION['uid']:null;}
function clinic():?array{if(!user())return null;$c=od_units_resolve(db(),(int)user(),(int)($_SESSION['od_unit_id']??0));if(!$c)return null;$extra=od_profile_current($c);$c['cpf']=$extra['cpf']??'';return $c;}
function flash(string $s):void{$_SESSION['flash']=$s;}
require_once __DIR__.'/meta-pixel.php';
require_once __DIR__.'/order-attribution.php';
if(($_GET['page']??'')==='meta-measurement'){require_once __DIR__.'/payments.php';od_funnel_endpoint();}
od_attr_capture_landing();
od_capi_capture_landing();
function h(string $page,bool $showHeading=true):void {
 $active=(string)($_GET['page']??'painel');
 $authenticated=user()!==null;
 $primary=['painel'=>'Início','trilha'=>'Trilha','meus-documentos'=>'Meus documentos','rotinas'=>'Rotinas'];
 // Menu na ordem da trilha (12/12/2026). Rotas antigas continuam funcionando, só saíram do menu as duplicadas.
 $menu=[
  'TRILHA, NA ORDEM'=>['dados-compartilhados'=>'1. Dados da clínica','gerar-documentos'=>'2. Gerar os 30 documentos','pendencias'=>'3. Completar informações','meus-documentos'=>'4. Revisar com o RT','pasta-documental'=>'5. Imprimir a pasta','rotinas'=>'6. Rotinas do dia a dia'],
  'DOCUMENTOS'=>['documentos'=>'Biblioteca dos 30 modelos','ia-refinar'=>'Refinar com IA','acervo-visual'=>'Materiais ilustrados','atlas'=>'Atlas Visual (bônus, PDF)'],
  'AVALIAR A CLÍNICA'=>['inspecao'=>'Autoavaliação','auto360'=>'Autoinspeção 360','acompanhamento'=>'Acompanhamento por tema'],
  'MINHA CLÍNICA'=>['clinica'=>'Visão geral','identidade'=>'Logo e cores','perfil-operacional'=>'Atividades da clínica','unidades'=>'Outras unidades','minisite'=>'Mini site (bônus)'],
  'AJUDA E CONTA'=>['treinamento'=>'Aula de uso em vídeo','suporte'=>'Suporte','minha-senha'=>'Criar ou trocar senha','sair'=>'Sair']
 ];
 if((int)(user()??0)===1 && od_is_pilot((int)user()))$menu['GESTÃO']=['auditoria-comercial'=>'Auditoria comercial','leads-diagnostico'=>'Leads do diagnóstico'];
 echo '<!doctype html><html lang="pt-BR"><head><link rel="icon" type="image/svg+xml" href="assets/favicon.svg?v=9"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.esc($page).' | Odonto em Dia</title><link rel="stylesheet" href="style.css?v=doc1"><link rel="stylesheet" href="document-engine.css?v=11"><link rel="stylesheet" href="member-shell.css?v=2"><link rel="stylesheet" href="member-training.css?v=1"><link rel="stylesheet" href="clinic-branding.css?v=2"><link rel="stylesheet" href="guided-ux.css?v=5"><link rel="stylesheet" href="legal-review.css?v=1"><link rel="stylesheet" href="steril-inline.css?v=5"><link rel="stylesheet" href="pasta-documental.css?v=1"><link rel="stylesheet" href="reference-gallery.css?v=1"><link rel="stylesheet" href="assets/auto360-premium.css?v=1"><link rel="stylesheet" href="assets/app-tour.css?v=1"><link rel="stylesheet" href="assets/geracao-lote.css?v=2"><meta name="od-tour-user-id" content="'.(int)(user() ?? 0).'">'.od_meta_pixel_head($active).'</head><body>'.($active==='checkout'?'<div class="od-deadline-strip" role="note" style="background:#0c705f;color:#fff;text-align:center;font:600 13px/1.35 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;padding:8px 14px;letter-spacing:.01em">Prazo de adequação à RDC 1.002 termina em dezembro de 2026</div>':'');
 echo '<header class="top member-header"><div class="member-header-inner"><a class="brand member-brand" href="?page='.($authenticated?'painel':'inicio').'" aria-label="Odonto em Dia, '.($authenticated?'painel':'início').'"><img class="member-brand-mark" src="assets/favicon.svg?v=9" width="38" height="38" alt=""><span class="member-brand-word">odonto<span>emdia</span><small>GESTÃO DOCUMENTAL</small></span></a>';
 if($authenticated){
  echo '<div class="member-header-actions"><nav class="member-primary" aria-label="Acesso rápido">';
  foreach($primary as $route=>$label)echo '<a href="?page='.esc($route).'"'.($active===$route?' aria-current="page"':'').'>'.esc($label).'</a>';
  echo '</nav><a href="?page=suporte" class="member-support-link"'.($active==='suporte'?' aria-current="page"':'').'>Suporte</a><button type="button" class="od-help-trigger" data-od-help-open title="Como usar esta tela" aria-label="Como usar esta tela"><span class="od-help-icon" aria-hidden="true">?</span><span class="od-help-label">Como usar</span></button><details class="member-menu"><summary>Menu</summary><div class="member-menu-panel"><nav aria-label="Todas as áreas">';
  foreach($menu as $section=>$items){
   echo '<span class="member-menu-heading">'.esc($section).'</span>';
   foreach($items as $route=>$label){if($route==='acervo-visual'&&!od_reference_gallery_available())continue;echo '<a href="?page='.esc($route).'"'.($active===$route?' aria-current="page"':'').($route==='sair'?' class="member-logout"':'').'>'.esc($label).'</a>'; }
  }
  echo '</nav></div></details></div>';
 }
 echo '</div></header><main>';
 if($authenticated && ($currentUnit=clinic()) && count(od_units_list(db(),(int)user()))>1)echo '<div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:10px 14px;margin:0 0 16px;border:1px solid #dce8e3;border-radius:12px;background:#f4f8f5"><span style="font-size:13px">Unidade atual: <strong>'.esc($currentUnit['name']).'</strong></span><a href="?page=unidades" style="font-weight:700;font-size:13px">Meus consultórios / trocar unidade</a></div>';
 if(!empty($_SESSION['flash'])){echo '<div class="notice" role="status">'.esc($_SESSION['flash']).'</div>';unset($_SESSION['flash']);}
 if($showHeading)echo '<h1>'.esc($page).'</h1>';
}
function foot():void {echo '<footer>Odonto em Dia · Modelos auxiliares. A avaliação de aplicabilidade, elaboração, revisão e implementação cabem ao responsável técnico. A plataforma não emite certificados da Anvisa nem garante aprovação em inspeções.<div style="margin-top:10px"><a href="?page=termos" style="color:inherit;margin-right:14px">Termos de uso</a><a href="?page=politica-privacidade" style="color:inherit">Privacidade</a></div></footer></main><script src="document-engine.js?v=7" defer></script><script src="clinic-branding.js?v=2" defer></script><script src="guided-ux.js?v=1" defer></script><script src="legal-review.js?v=2" defer></script><script src="steril-inline.js?v=3" defer></script><script src="illustrated-guides.js?v=1" defer></script><script src="pasta-documental.js?v=1" defer></script><script src="assets/auto360-premium.js?v=1" defer></script><script src="assets/app-tour.js?v=1" defer></script><script src="assets/member-training.js?v=1" defer></script><script src="assets/ia-refinar.js?v=1" defer></script></body></html>';}
require_once __DIR__.'/payments.php';
require_once __DIR__.'/checkout-transparent.php';
require_once __DIR__.'/access-delivery.php';
require_once __DIR__.'/recovery.php';
require_once __DIR__.'/diagnostico-gratis.php';
require_once __DIR__.'/support.php';
require_once __DIR__.'/clinic-profile.php';
require_once __DIR__.'/clinic-units.php';
require_once __DIR__.'/site-legal.php';
require_once __DIR__.'/commercial-audit.php';
require_once __DIR__.'/editor.php';
require_once __DIR__.'/clinic-branding.php';
require_once __DIR__.'/visual-library.php';
require_once __DIR__.'/material-library.php';
 require_once __DIR__.'/kit-bancadas.php';
require_once __DIR__.'/guided-ux.php';
require_once __DIR__.'/member-training.php';
require_once __DIR__.'/legal-review.php';
require_once __DIR__.'/document-engine.php';
require_once __DIR__.'/geracao-lote.php';
require_once __DIR__.'/ia-refinar.php';
require_once __DIR__.'/pendencias.php';
require_once __DIR__.'/admin-pedidos.php';
require_once __DIR__.'/steril-visual.php';
require_once __DIR__.'/steril-inline.php';
require_once __DIR__.'/illustrated-guides.php';
require_once __DIR__.'/reference-gallery.php';
require_once __DIR__.'/pasta-documental.php';
require_once __DIR__.'/operational-records.php';
require_once __DIR__.'/auto360.php';
require_once __DIR__.'/auto360-premium.php';
require_once __DIR__.'/downloads.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals(csrf(),(string)($_POST['csrf']??''))){http_response_code(403);exit('Sessão expirada. Recarregue a página.');}
 $act=(string)($_POST['act']??'');
 if($act==='transparent_submit')od_transparent_submit();
 if($act==='checkout_start')od_mp_start();
 if($act==='diag_lead')od_diag_submit();
  if($act==='order_activate')od_mp_activate();
  if($act==='order_email')od_mp_order_email();
  if($act==='access_activate')od_access_activate();
  if($act==='access_login')od_access_login();
  if($act==='access_resend')od_access_resend();
  if($act==='access_change_password')od_access_change_password();
  if($act==='register'){
  $invite=$_POST['invite']??null;
  if(!is_string($invite)||!hash_equals('c3a6589f57181a1c5f74395272b1a7eb150cddbd20f8cff4d254baef4084003a',hash('sha256',trim($invite)))){
    flash('Código de ativação inválido. O acesso piloto é restrito.');redirect('?page=entrar');
  }
  $inputEmail=$_POST['email']??null;
  $inputPassword=$_POST['password']??null;
  if(!is_string($inputEmail)||!is_string($inputPassword)){
    flash('Informe um e-mail e uma senha válidos.');redirect('?page=entrar');
  }
  $email=strtolower(trim($inputEmail));$pw=$inputPassword;
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>180||strlen($pw)<12||strlen($pw)>256){
    flash('Use um e-mail válido e senha entre 12 e 256 caracteres.');redirect('?page=entrar');
  }
  $pdo=db();
  try{
    $pdo->beginTransaction();
    if((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()!==0){
      $pdo->rollBack();flash('A conta do proprietário já existe. Entre com as credenciais cadastradas.');redirect('?page=entrar');
    }
    $q=$pdo->prepare('INSERT INTO users(email,password) VALUES(?,?)');
    $q->execute([$email,password_hash($pw,PASSWORD_DEFAULT)]);
    $uid=(int)$pdo->lastInsertId();
    if($uid!==1)throw new RuntimeException('Identificador do proprietário inesperado');
    // Dados exclusivamente fictícios para que o proprietário teste a plataforma sem um onboarding longo.
    $q=$pdo->prepare('INSERT INTO clinics(user_id,name,chairs,has_xray,has_sedation,sterilization) VALUES(?,?,?,?,?,?)');
    $q->execute([$uid,'Clínica Demonstração Odonto em Dia',1,0,0,'interna']);
    $pdo->commit();
    session_regenerate_id(true);
    $_SESSION['uid']=$uid;
    flash('Conta proprietária de teste ativada. Você já está conectado. A clínica fictícia pode ser editada em Perfil.');
    redirect('?page=documentos');
  }catch(Throwable $e){
    if($pdo->inTransaction())$pdo->rollBack();
    error_log('[Odonto] Falha no cadastro inicial do proprietário');
    flash('Não foi possível ativar a conta. Verifique se já existe um cadastro ou tente novamente.');
    redirect('?page=entrar');
  }
 }
 if($act==='login'){$q=db()->prepare('SELECT * FROM users WHERE email=?');$q->execute([strtolower(trim((string)($_POST['email']??'')))]);$u=$q->fetch();if($u && password_verify((string)($_POST['password']??''),$u['password'])){session_regenerate_id(true);$_SESSION['uid']=(int)$u['id'];if(od_access_has_temp_password((int)$u['id']))flash('Você está usando a senha provisória. Crie sua própria senha no aviso amarelo logo abaixo.');redirect('?page=painel');}flash('E-mail ou senha incorretos.');redirect('?page=entrar');}
 if(!user()){http_response_code(401);exit('Faça login.');}
 if(!od_is_pilot((int)user()) && !od_mp_entitlement((int)user())){http_response_code(403);exit('Seu acesso está inativo ou expirado. Verifique a situação da compra.');}
  if($act==='unit_switch')od_units_switch();
  if($act==='unit_create')od_units_create();
  if($act==='support_create')od_support_post();
  if($act==='profile_shared_save')od_profile_post();
  if($act==='profile_operational_save')od_profile_operational_post();
  if($act==='brand_save')od_brand_save();
  if($act==='material_selection_save'){flash('As imagens estão em revisão de qualidade e não podem ser aplicadas agora.');redirect('?page=documentos');}
  if($act==='kit_visual_save'){flash('As bancadas ilustradas estão temporariamente indisponíveis.');redirect('?page=documentos');}
  if($act==='steril_visual_save'){flash('O quadro antigo foi substituído por um guia visual dentro do POP 08.');redirect('?page=editar&id=11#odx-esteril-visual');}
   if($act==='premium_save')odx_post();
  if($act==='autogen_run')od_gl_post();
  if($act==='pend_save')od_pend_post();
  if($act==='ai_refine')od_ai_refine();
  if($act==='ai_buy')od_ai_buy();
  if($act==='ai_test')od_ai_test();
  if($act==='steril_record')odx_steril_post();
  if($act==='cleaning_record')odx_cleaning_post();
  if($act==='op_record')odx_ops_post();
  if($act==='editor_save')od_editor_post();
  if($act==='auto360_save'||$act==='auto360_premium_save')od360_save();
 if($act==='clinic'){$name=mb_substr(trim((string)($_POST['name']??'')),0,180);if(!$name){flash('Informe o nome da clínica.');redirect('?page=diagnostico');} $cpf=trim((string)($_POST['cpf']??''));$postedCnpj=trim((string)($_POST['cnpj']??''));$cpf=od_units_norm_cpf($cpf);if(!od_units_valid_cpf($cpf)){flash('O CPF informado não é válido. Confira os 11 números ou deixe em branco.');redirect('?page=diagnostico');} $vals=[$name,mb_substr(trim((string)($_POST['cnpj']??'')),0,18),mb_substr(trim((string)($_POST['city']??'')),0,120),mb_substr(trim((string)($_POST['state']??'')),0,2),mb_substr(trim((string)($_POST['rt_name']??'')),0,150),mb_substr(trim((string)($_POST['rt_cro']??'')),0,45),max(1,min(200,(int)($_POST['chairs']??1))),isset($_POST['has_xray'])?1:0,isset($_POST['has_sedation'])?1:0,in_array(($_POST['sterilization']??''),['interna','terceirizada','mista'],true)?$_POST['sterilization']:'interna'];$c=clinic();if($c){flash('Esta unidade já está cadastrada. Atualize os dados no cadastro.');redirect('?page=dados-compartilhados');}{$db=od_profile_schema();$db->beginTransaction();try{$s=$db->prepare('INSERT INTO clinics(name,cnpj,city,state,rt_name,rt_cro,chairs,has_xray,has_sedation,sterilization,user_id) VALUES(?,?,?,?,?,?,?,?,?,?,?)');$s->execute([...$vals,user()]);$id=(int)$db->lastInsertId();$db->prepare('INSERT INTO od_clinic_shared_profile(clinic_id,fields_json) VALUES(?,?)')->execute([$id,json_encode(['cpf'=>$cpf],JSON_THROW_ON_ERROR)]);$db->commit();od_units_set_active($id);}catch(Throwable $e){if($db->inTransaction())$db->rollBack();flash('Não foi possível cadastrar. Tente novamente.');redirect('?page=diagnostico');}}flash('Dados salvos. Revise os requisitos com o responsável técnico.');redirect('?page=boas-vindas');}
 $c=clinic();if(!$c){redirect('?page=diagnostico');}
 if($act==='task'){$n=(int)($_POST['number']??0);$status=(string)($_POST['status']??'pendente');if(!isset(groups()[$n])||!in_array($status,['pendente','em_andamento','revisao_rt','concluido'],true))exit('Dados inválidos');$s=db()->prepare('INSERT INTO tasks(clinic_id,group_no,status,responsible,due_date,notes) VALUES(?,?,?,?,?,?) ON CONFLICT(clinic_id,group_no) DO UPDATE SET status=excluded.status,responsible=excluded.responsible,due_date=excluded.due_date,notes=excluded.notes,updated_at=CURRENT_TIMESTAMP');$due=(string)($_POST['due_date']??'');if($due&&!preg_match('/^\d{4}-\d{2}-\d{2}$/',$due))$due='';$s->execute([$c['id'],$n,$status,mb_substr(trim((string)($_POST['responsible']??'')),0,120),$due,mb_substr(trim((string)($_POST['notes']??'')),0,1000)]);flash('Acompanhamento atualizado.');redirect('?page=painel');}
 if($act==='check'){$code=(string)($_POST['code']??'');$status=(string)($_POST['status']??'nao_avaliado');if(!isset(checks()[$code])||!in_array($status,['nao_avaliado','pendente','em_andamento','verificado','nao_aplicavel'],true))exit('Dados inválidos');$s=db()->prepare('INSERT INTO checks(clinic_id,code,status,notes) VALUES(?,?,?,?) ON CONFLICT(clinic_id,code) DO UPDATE SET status=excluded.status,notes=excluded.notes');$s->execute([$c['id'],$code,$status,mb_substr(trim((string)($_POST['notes']??'')),0,1000)]);flash('Verificação atualizada.');redirect('?page=inspecao');}
}
$page=(string)($_GET['page']??'inicio');
if(in_array($page,['termos','privacidade','politica-privacidade'],true))od_public_legal_page($page);
if($page==='checkout' && isset($_GET['odtc_status']))od_transparent_status();
if($page==='checkout' && ($_GET['legacy']??'')==='1')od_mp_checkout_page();
if($page==='checkout')od_transparent_page();
if($page==='pedido')od_mp_order_page();
if($page==='retomar')od_recovery_resume_page();
if($page==='diagnostico-gratis')od_diag_page();
if($page==='parar-lembretes')od_recovery_stop_page();
if($page==='ativar-acesso')od_access_page();
if($page==='recuperar-acesso')od_access_recovery_page();
if($page==='inicio'){require __DIR__.'/landing.php';exit;}
if($page==='demo'){require __DIR__.'/demo.php';exit;}
if($page==='demo-geracao')od_gl_demo_page();
if($page==='amostra'){require __DIR__.'/amostra.php';exit;}
if($page==='sair'){$_SESSION=[];session_destroy();redirect('?page=entrar');}
if(!user()){$page='entrar';h('Sua clínica mais organizada');echo '<p class="lead">Acompanhe documentos, responsabilidades e pendências sanitárias em um único lugar.</p><div class="two" style="max-width:540px;display:block;margin:20px auto"><section class="card"><h2>Entrar</h2><form method="post">'.token().'<input type="hidden" name="act" value="login"><label>E-mail<input name="email" type="email" required autocomplete="email"></label><label>Senha<input name="password" type="password" required autocomplete="current-password"></label><button>Entrar no painel</button></form><p style="margin-top:14px"><a href="?page=recuperar-acesso">Esqueci minha senha ou não recebi meu acesso</a></p></section></div>';foot();exit;}
if(!od_is_pilot((int)user())&&!od_mp_entitlement((int)user())){h('Acesso não ativo');echo '<p class="lead">Este acesso está inativo ou expirado. Se concluiu uma compra, use o link de confirmação do pedido.</p><a class="btn" href="?page=checkout">Conhecer as opções</a>';foot();exit;}
if($page==='baixar-atlas')od_download_package('atlas');
$c=clinic();if($page==='unidades')od_units_page();if(!$c&&!in_array($page,['diagnostico','treinamento'],true))redirect('?page=diagnostico');
if($page==='treinamento')od_training_page();
if($page==='minha-senha')od_access_password_page();
if($page==='suporte')od_support_page();
if($page==='atlas')od_guided_atlas_page();
if($page==='minisite'){header('Location: /login?next=%2Fmeu-site',true,302);exit;}
if($page==='dados-compartilhados')od_profile_page();
if($page==='perfil-operacional')od_profile_operational_page();
if($page==='logo-clinica')od_brand_logo();
 if($page==='identidade')od_brand_page();
 if($page==='painel')od_guided_dashboard_page();
if($page==='auditoria-comercial')od_commercial_audit_page();
if($page==='leads-diagnostico')od_diag_admin_page();
if($page==='pedidos')od_adm_orders_page();
if($page==='chamados')od_support_admin_page();
 if($page==='trilha')od_guided_trail_page();
 if($page==='acervo-visual')od_reference_gallery_page();
  if($page==='kits-bancada'){flash('As bancadas ilustradas estão em revisão de qualidade visual.');redirect('?page=documentos');}
  if($page==='documentos')od_guided_library_page();
 if($page==='rotinas')od_guided_rotinas_page();
 if($page==='clinica')od_guided_clinic_page();
 if($page==='acompanhamento')od_guided_groups_page();
 if($page==='pasta-documental')od_pasta_page();
 if($page==='pasta-impressao')od_pasta_print();
 if($page==='editar')odx_page();
 if($page==='gerar-documentos')od_gl_page();
 if($page==='pendencias')od_pend_page();
 if($page==='ia-refinar')od_ai_page();
 if($page==='ia-status')od_ai_status_page();
if($page==='documentos')odx_library();
if($page==='ilustracao-esterilizacao')redirect('?page=editar&id=11#odx-esteril-visual');
 if($page==='registros-esterilizacao')odx_steril_page();
if($page==='registros-limpeza')odx_cleaning_page();
if($page==='registros-manutencao')odx_ops_page('maintenance');
if($page==='registros-epi')odx_ops_page('epi');
if($page==='meus-documentos')odx_saved();
if(in_array($page,['baixar-docx','imprimir'],true)){redirect('?page=editar&id='.(int)($_GET['id']??0));}
if(in_array($page,['modelo','exportar'],true)){redirect('?page=documentos');}
if($page==='auto360')od360_premium_page();
if($page==='auto360-relatorio')od360_premium_report();
if($page==='baixar-kit')redirect('?page=documentos');
if($page==='baixar-auto360')redirect('?page=auto360');
if($page==='diagnostico'){if($c)redirect('?page=perfil-operacional');require __DIR__.'/onboarding.php';exit;}
if($page==='boas-vindas'){
 h('Seu mapa inicial está pronto');echo '<p class="lead">'.esc($c['name']).' · Estas indicações são pontos para discussão com o responsável técnico, não um diagnóstico sanitário automatizado.</p><div class="onboarding-done"><div class="onboard-done-mark">✓</div><div><span class="eyebrow">PERFIL CADASTRADO</span><h2>Agora você já tem um ponto de partida.</h2><p>Registre primeiro o que sua clínica já possui. Para cada item pendente, defina quem vai cuidar e quando revisar.</p></div></div>';
 $alerts=[];
 if((int)$c['chairs']>=2)$alerts[]=['Segurança do paciente','O art. 117 prevê NSP quando há dois ou mais consultórios individuais. Confirme o enquadramento do estabelecimento com o RT.'];
 if((int)$c['has_xray']===1)$alerts[]=['Radiologia informada','Revise os requisitos específicos de radiologia, equipamentos e registros aplicáveis ao serviço.'];
 if((int)$c['has_sedation']===1)$alerts[]=['Sedação informada','Confira com o RT as exigências específicas de estrutura, equipe e atendimento de intercorrências.'];
 if($c['sterilization']==='terceirizada'||$c['sterilization']==='mista')$alerts[]=['Processamento terceirizado','Revise contratos, documentação do prestador e rastreabilidade dos materiais.'];
 else $alerts[]=['Processamento na clínica','Priorize a revisão dos POPs de limpeza, preparo, esterilização e controles de processamento.'];
 if(trim($c['rt_name'])==='')$alerts[]=['Responsável técnico','Preencha os dados do RT e defina quem revisará e aprovará os modelos.'];
 echo '<div class="hint-section"><h2>Pontos de atenção conforme os dados informados</h2><div class="hint-grid">';foreach($alerts as $a)echo '<div class="hint-card"><span>↗</span><div><b>'.esc($a[0]).'</b><p>'.esc($a[1]).'</p></div></div>';echo '</div></div>';
 echo '<div class="next-box"><h2>Por onde começar agora?</h2><div class="next-grid"><a href="?page=painel"><span>01</span><b>Organizar pendências</b><small>Registre responsáveis e prazos nas 17 frentes</small><em>Ir ao painel →</em></a><a href="?page=documentos"><span>02</span><b>Abrir biblioteca</b><small>Consulte as 30 referências e minutas disponíveis</small><em>Ver os documentos →</em></a><a href="?page=inspecao"><span>03</span><b>Fazer a autoavaliação</b><small>Comece pelas 15 verificações iniciais</small><em>Iniciar verificações →</em></a></div></div>';
 foot();exit;
}
if($page==='painel'){$s=db()->prepare('SELECT * FROM tasks WHERE clinic_id=?');$s->execute([$c['id']]);$taskRows=[];foreach($s as $t)$taskRows[$t['group_no']]=$t;$done=count(array_filter($taskRows,fn($v)=>$v['status']==='concluido'));h('Painel de adequação');echo '<p class="lead">'.esc($c['name']).' · Acompanhamento de categorias documentais</p><div class="stats"><div class="stat"><strong>'.count(groups()).'</strong><span>Categorias</span></div><div class="stat"><strong>'.$done.'</strong><span>Marcadas concluídas</span></div><div class="stat"><strong>'.(count(groups())-$done).'</strong><span>Acompanhar</span></div></div><div class="warn">Concluído significa marcação interna, não conformidade sanitária comprovada. Verifique os requisitos aplicáveis com o RT.</div><div class="stack">';foreach(groups() as $n=>$name){$t=$taskRows[$n]??[];echo '<section class="card task"><div class="tasktop"><div><small>GRUPO '.str_pad((string)$n,2,'0',STR_PAD_LEFT).'</small><h3>'.esc($name).'</h3></div><span class="pill">'.esc(str_replace('_',' ',$t['status']??'pendente')).'</span></div><form method="post">'.token().'<input type="hidden" name="act" value="task"><input type="hidden" name="number" value="'.$n.'"><div class="three"><label>Situação<select name="status">';foreach(['pendente'=>'Pendente','em_andamento'=>'Em andamento','revisao_rt'=>'Em revisão pelo RT','concluido'=>'Concluído internamente'] as $k=>$v)echo '<option value="'.$k.'" '.(($t['status']??'pendente')===$k?'selected':'').'>'.$v.'</option>';echo '</select></label><label>Responsável<input name="responsible" value="'.esc($t['responsible']??'').'"></label><label>Prazo<input type="date" name="due_date" value="'.esc($t['due_date']??'').'"></label></div><label>Observações<input name="notes" maxlength="1000" value="'.esc($t['notes']??'').'"></label><button class="small">Salvar</button></form></section>';}echo '</div>';foot();exit;}
function template_catalog():array{static $docs=null;if($docs!==null)return $docs;$raw=@file_get_contents(__DIR__.'/data/templates.json');$docs=is_string($raw)?json_decode($raw,true):[];return is_array($docs)?$docs:[];}
function template_by_id(int $id):?array{foreach(template_catalog() as $d){if((int)$d['id']===$id)return $d;}return null;}
function template_html(array $d,array $clinic,bool $export=false):string{$title=esc($d['title']);$meta='<p><b>Estabelecimento:</b> '.esc($clinic['name']).' · <b>CPF ou CNPJ:</b> '.esc($clinic['cnpj']?:($clinic['cpf']??'')).' · <b>RT:</b> '.esc($clinic['rt_name']).' / '.esc($clinic['rt_cro']).'</p>';
$alert='<aside class="draft-warning"><b>MINUTA PARA PERSONALIZAÇÃO.</b> Este material é uma referência para adaptação pelo responsável técnico. Não é documento validado, laudo, certificado ou prova de conformidade sanitária.</aside>';
return '<article class="template-document"><div class="template-draft">MODELO DE TRABALHO · RDC 1.002/2025</div><h2>'.$title.'</h2>'.$meta.$alert.$d['html'].'<hr><p><b>Aprovação técnica:</b> ____________________ &nbsp; <b>Data:</b> ____/____/______</p></article>';}
if($page==='documentos'){
 $all=template_catalog();h('Biblioteca de modelos');echo '<p class="lead">30 materiais de referência para a organização documental: 18 POPs, 7 planos, 2 documentos de SDBPF, 2 formulários e 1 guia de implantação.</p><div class="warn">Os documentos são minutas para completar e revisar com o responsável técnico. Apenas baixar ou imprimir não comprova adequação sanitária.</div><p><a class="btn" href="?page=baixar-kit">↓ Baixar os 30 materiais originais em ZIP (Word e controles)</a></p><div class="library-summary"><div><strong>30</strong><span>arquivos convertidos para consulta online</span></div><div><strong>18</strong><span>minutas de POPs</span></div><div><strong>7</strong><span>planos estruturados</span></div><div><strong>5</strong><span>guias, SDBPF e formulários</span></div></div>';
 foreach(['Guia de uso','SDBPF','POPs','Planos','Formulários'] as $group){echo '<section class="doc-category"><div class="doc-category-title"><h2>'.esc($group).'</h2><span>'.count(array_filter($all,fn($d)=>$d['category']===$group)).' itens</span></div><div class="doc-grid">';foreach($all as $d){if($d['category']!==$group)continue;echo '<a class="doc-link" href="?page=editar&id='.(int)$d['id'].'"><span class="doc-icon">▤</span><span><b>'.esc($d['title']).'</b><small>Visualizar, personalizar e exportar</small></span><span class="doc-arrow">↗</span></a>';}echo '</div></section>';}
 foot();exit;
}
if($page==='modelo'||$page==='exportar'){
 $id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT);$d=$id===false?null:template_by_id((int)$id);if(!$d){http_response_code(404);exit('Modelo não encontrado.');}
 $body=template_html($d,$c,$page==='exportar');if($page==='exportar'){
  $name='odonto-em-dia-modelo-'.str_pad((string)$d['id'],2,'0',STR_PAD_LEFT).'.html';
  header('Content-Type: text/html; charset=UTF-8');header('Content-Disposition: attachment; filename="'.$name.'"');
  echo '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><title>'.esc($d['title']).'</title><style>body{font:15px/1.65 Arial,sans-serif;max-width:850px;margin:42px auto;color:#163338;padding:0 25px}.template-draft{font-size:10px;letter-spacing:2px;color:#20756c}h2{font-size:29px}h3{font-size:18px;margin-top:30px}table{border-collapse:collapse;width:100%;font-size:12px}td{border:1px solid #dce8e3;padding:9px}.draft-warning{background:#fff8ee;border-left:4px solid #be8848;padding:16px;margin:24px 0}</style></head><body>'.$body.'</body></html>';exit;
 }
 h($d['title']);echo '<p class="lead">'.esc($d['category']).' · Minuta editável de referência</p><div class="template-actions"><a class="btn" href="?page=exportar&id='.(int)$d['id'].'">Baixar este modelo em HTML</a><a class="btn btn-light" href="?page=documentos">Voltar à biblioteca</a></div><p class="muted">O arquivo HTML pode ser aberto no Word ou LibreOffice para editar e salvar. Também é possível imprimir a página em PDF pelo navegador.</p>'.$body;foot();exit;
}
if($page==='inspecao'){$s=db()->prepare('SELECT * FROM checks WHERE clinic_id=?');$s->execute([$c['id']]);$rows=[];foreach($s as $r)$rows[$r['code']]=$r;h('Autoavaliação básica');echo '<p class="lead">Verificações iniciais para mapear evidências e pendências. Amostra operacional, não reprodução integral do roteiro oficial de inspeção da Anvisa.</p><div class="stack">';foreach(checks() as $code=>$name){$r=$rows[$code]??[];echo '<section class="card task"><div class="tasktop"><div><small>'.esc($code).'</small><h3>'.esc($name).'</h3></div></div><form method="post">'.token().'<input type="hidden" name="act" value="check"><input type="hidden" name="code" value="'.esc($code).'"><div class="two"><label>Avaliação<select name="status">';foreach(['nao_avaliado'=>'Não avaliado','pendente'=>'Pendente','em_andamento'=>'Em andamento','verificado'=>'Verificado internamente','nao_aplicavel'=>'Não aplicável (justificar)'] as $k=>$v)echo '<option value="'.$k.'" '.(($r['status']??'nao_avaliado')===$k?'selected':'').'>'.$v.'</option>';echo '</select></label><label>Registro / evidência / justificativa<input name="notes" value="'.esc($r['notes']??'').'"></label></div><button class="small">Salvar verificação</button></form></section>';}echo '</div>';foot();exit;}
redirect('?page=painel');