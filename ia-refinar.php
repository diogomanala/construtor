<?php
/**
 * Odonto em Dia | Refinar com IA (módulo pago à parte, R$ 27, pagamento único).
 * - Reescreve UM campo por vez, a pedido do usuário, com o modelo gpt-6-luna da OpenAI.
 * - Antes do envio, remove nome, CNPJ/CPF, RT, endereço, contatos e padrões de documentos.
 *   Só segue o perfil operacional (consultórios, processamento, radiologia, sedação, respostas da geração em lote).
 * - A resposta é bloqueada se trouxer termos de aprovação/conformidade ou números que não estavam no texto.
 * - Nada é salvo automaticamente: o usuário aplica, confere e salva. O campo volta a exigir "Conferi".
 * - Compras ficam em od_upsell_orders, separadas do pedido do kit (não liberam kit nem disparam Purchase).
 * Chave: OPENAI_API_TOKEN (ou OD_OPENAI_KEY) em domains/odontonegocios.com/odonto-env.php. Desligar: OD_AI_REFINE_ENABLED='0'.
 */
declare(strict_types=1);

const OD_AI_MODEL='gpt-6-luna';
const OD_AI_PRICE_CENTS=2700;
const OD_AI_DAILY_LIMIT=40;

function od_ai_setting(string $name): string {
    if(function_exists('od_mp_config'))od_mp_config(); // carrega odonto-env.php, se existir
    if(defined($name))return (string)constant($name);
    $v=getenv($name);return is_string($v)?$v:'';
}
function od_ai_key(): string {
    foreach(['OPENAI_API_TOKEN','OD_OPENAI_KEY','OPENAI_API_KEY'] as $name){$k=trim(od_ai_setting($name));if($k!=='')return $k;}
    return '';
}
function od_ai_ready(): bool {return strlen(od_ai_key())>20 && od_ai_setting('OD_AI_REFINE_ENABLED')!=='0' && function_exists('curl_init');}

function od_ai_schema(): PDO {
    $db=db();
    $db->exec("CREATE TABLE IF NOT EXISTS od_upsell_orders (id TEXT PRIMARY KEY, public_code TEXT UNIQUE NOT NULL, product TEXT NOT NULL, user_id INTEGER NOT NULL, amount_cents INTEGER NOT NULL, provider_order_id TEXT UNIQUE, status TEXT NOT NULL DEFAULT 'pending', created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)");
    $db->exec("CREATE TABLE IF NOT EXISTS od_ai_usage (clinic_id INTEGER NOT NULL, day TEXT NOT NULL, calls INTEGER NOT NULL DEFAULT 0, last_at INTEGER NOT NULL DEFAULT 0, PRIMARY KEY(clinic_id,day))");
    return $db;
}
function od_ai_allowed(): bool {
    if(!user())return false;
    if(od_is_pilot((int)user()))return true; // conta de teste do proprietário
    $q=od_ai_schema()->prepare("SELECT 1 FROM od_upsell_orders WHERE user_id=? AND product='ia_refinar' AND status='paid' LIMIT 1");
    $q->execute([(int)user()]);if($q->fetchColumn()!==false)return true;
    // Comprado como order bump no checkout do kit (od_orders.addon_ia).
    try{
        $e=od_orders_db()->prepare("SELECT 1 FROM od_entitlements e JOIN od_orders o ON o.id=e.order_id WHERE e.user_id=? AND e.status='active' AND (e.expires_at IS NULL OR e.expires_at>=CURRENT_TIMESTAMP) AND o.status='paid' AND o.addon_ia=1 LIMIT 1");
        $e->execute([(int)user()]);return $e->fetchColumn()!==false;
    }catch(Throwable $ex){return false;}
}
function od_ai_price_label(): string {return 'R$ '.number_format(OD_AI_PRICE_CENTS/100,2,',','.');}

/* ---------- Compra ---------- */
function od_ai_order_sync(array $order): array {
    if(!$order['provider_order_id'])return $order;
    $r=od_mp_api('GET','/v1/orders/'.rawurlencode((string)$order['provider_order_id']));if(!$r['ok'])return $order;
    $d=$r['data'];
    if((string)($d['id']??'')!==$order['provider_order_id']||(string)($d['external_reference']??'')!==$order['id']||od_decimal_cents((string)($d['total_amount']??''))!==(int)$order['amount_cents'])return $order;
    $state=(string)($d['status']??'');$paid=od_decimal_cents((string)($d['total_paid_amount']??'0'));
    $status=($state==='processed'&&$paid>=(int)$order['amount_cents'])?'paid':(in_array($state,['cancelled','canceled','refunded','charged_back','failed','expired'],true)?'canceled':'pending');
    if($status!==$order['status']){od_ai_schema()->prepare('UPDATE od_upsell_orders SET status=?,updated_at=CURRENT_TIMESTAMP WHERE id=?')->execute([$status,$order['id']]);$order['status']=$status;}
    return $order;
}
function od_ai_order_by_mp(string $providerId): ?array {
    $q=od_ai_schema()->prepare('SELECT * FROM od_upsell_orders WHERE provider_order_id=?');$q->execute([$providerId]);return $q->fetch()?:null;
}
function od_ai_buy(): never {
    if(!user()){http_response_code(401);exit('Faça login.');}
    if(od_ai_allowed()){redirect('?page=ia-refinar');}
    if(!od_mp_ready()){flash('O pagamento ainda está em configuração. Nenhuma cobrança foi iniciada.');redirect('?page=ia-refinar');}
    if(!empty($_SESSION['od_ai_last_buy'])&&time()-(int)$_SESSION['od_ai_last_buy']<20){flash('Aguarde alguns segundos antes de tentar novamente.');redirect('?page=ia-refinar');}
    $_SESSION['od_ai_last_buy']=time();
    $id='ia'.bin2hex(random_bytes(14));$code=bin2hex(random_bytes(24));
    $uuid=sprintf('%s-%s-%s-%s-%s',bin2hex(random_bytes(4)),bin2hex(random_bytes(2)),bin2hex(random_bytes(2)),bin2hex(random_bytes(2)),bin2hex(random_bytes(6)));
    $db=od_ai_schema();
    $db->prepare("INSERT INTO od_upsell_orders(id,public_code,product,user_id,amount_cents) VALUES(?,?,'ia_refinar',?,?)")->execute([$id,$code,(int)user(),OD_AI_PRICE_CENTS]);
    $return='https://odontonegocios.com/rdc/?page=ia-refinar&pedido='.$code;
    $price=number_format(OD_AI_PRICE_CENTS/100,2,'.','');
    $payload=['type'=>'online','processing_mode'=>'manual','capture_mode'=>'automatic_async','total_amount'=>$price,'external_reference'=>$id,'description'=>'Odonto em Dia - Refinar com IA',
        'items'=>[['title'=>'Odonto em Dia - Refinar com IA','unit_price'=>$price,'quantity'=>1]],
        'config'=>['online'=>['success_url'=>$return,'failure_url'=>$return,'pending_url'=>$return,'auto_return'=>'approved']]];
    $u=db()->prepare('SELECT email FROM users WHERE id=?');$u->execute([(int)user()]);$email=(string)($u->fetchColumn()?:'');
    if(filter_var($email,FILTER_VALIDATE_EMAIL))$payload['payer']=['email'=>$email];
    $result=od_mp_api('POST','/v1/orders',$payload,$uuid);
    $d=$result['data']??[];$url=(string)($d['checkout_url']??'');$host=strtolower((string)parse_url($url,PHP_URL_HOST));
    if(!$result['ok']||!in_array($host,['www.mercadopago.com.br','www.mercadopago.com'],true)||parse_url($url,PHP_URL_SCHEME)!=='https'||empty($d['id'])){
        error_log('[Odonto IA] Checkout indisponível HTTP '.($result['status']??0));flash('Não foi possível abrir o Mercado Pago agora. Nenhuma cobrança foi concluída.');redirect('?page=ia-refinar');
    }
    $db->prepare('UPDATE od_upsell_orders SET provider_order_id=?,updated_at=CURRENT_TIMESTAMP WHERE id=?')->execute([(string)$d['id'],$id]);
    header('Location: '.$url,true,303);exit;
}

/* ---------- Página do módulo ---------- */
function od_ai_page(): never {
    $c=clinic();if(!$c){http_response_code(403);exit('Acesso necessário');}
    $code=(string)($_GET['pedido']??'');
    if(preg_match('/^[a-f0-9]{48}$/',$code)){
        $q=od_ai_schema()->prepare('SELECT * FROM od_upsell_orders WHERE public_code=? AND user_id=?');$q->execute([$code,(int)user()]);
        if($o=$q->fetch()){$o=od_ai_order_sync($o);flash($o['status']==='paid'?'Pagamento aprovado. O Refinar com IA já está liberado nos seus documentos.':($o['status']==='canceled'?'O pagamento não foi concluído. Nenhuma função foi liberada.':'Pagamento em processamento. Assim que for aprovado, a função é liberada. Você pode recarregar esta página.'));}
        redirect('?page=ia-refinar');
    }
    $allowed=od_ai_allowed();
    h('Refinar com IA',false);
    echo '<div class="od-gl-page od-ai-page"><header class="od-gl-hero">'.od_gl_badge('od-gl-badge-lg').'<h1>Refinar com IA</h1><p>Dentro de cada documento, um clique reescreve o campo que você escolher: mais claro, mais completo ou mais próximo da rotina da sua clínica. Você vê a sugestão antes, decide se aplica e confere antes de salvar.</p></header>';
    echo '<div class="od-ai-steps"><div><b>1</b><strong>Escolha um campo</strong><span>Em qualquer documento, clique em “Refinar com IA”.</span></div><div><b>2</b><strong>Diga o que quer</strong><span>Mais claro, mais completo ou adaptado à sua rotina.</span></div><div><b>3</b><strong>Compare e aplique</strong><span>A sugestão aparece ao lado do seu texto. Nada muda sem o seu clique.</span></div></div>';
    echo '<ul class="od-ai-rules"><li>A IA recebe só o perfil de funcionamento da clínica. Nome, CNPJ, CPF, responsável técnico, endereço e contatos são retirados antes do envio.</li><li>Ela não inventa marcas, produtos, números ou prazos: esses pontos voltam como [CONFIRMAR].</li><li>Os textos continuam sendo minutas. A revisão do RT segue obrigatória e nenhum texto representa aprovação sanitária.</li></ul>';
    if($allowed){
        echo '<div class="od-ai-cta is-on"><div><span class="od-gl-kicker">LIBERADO NA SUA CONTA</span><h2>Pronto para usar</h2><p>Abra um documento e use o botão “Refinar com IA” ao lado de cada campo. Limite de '.OD_AI_DAILY_LIMIT.' refinamentos por dia por clínica.</p></div><a class="od-gl-go" href="?page=documentos">Abrir meus documentos</a></div>';
    } else {
        echo '<form method="post" class="od-ai-cta">'.token().'<input type="hidden" name="act" value="ai_buy"><div><span class="od-gl-kicker">PAGAMENTO ÚNICO</span><h2>'.esc(od_ai_price_label()).' <small>sem mensalidade</small></h2><p>Liberação automática após a aprovação do pagamento pelo Mercado Pago, com Pix ou cartão.</p></div><button class="od-gl-go" type="submit">Liberar Refinar com IA</button></form>';
    }
    echo '</div>';foot();exit;
}

/* ---------- Status da chave (somente conta do proprietário) ---------- */
function od_ai_status_page(): never {
    if((int)(user()??0)!==1||!od_is_pilot(1)){http_response_code(403);exit('Acesso restrito.');}
    $k=od_ai_key();
    h('Status da IA',false);
    echo '<div class="od-gl-page"><h1>Status do Refinar com IA</h1><div class="card"><p><b>Chave encontrada:</b> '.($k!==''?'sim ('.strlen($k).' caracteres, valor oculto)':'não').'</p><p><b>Função ligada:</b> '.(od_ai_setting('OD_AI_REFINE_ENABLED')==='0'?'não (OD_AI_REFINE_ENABLED = 0)':'sim').'</p><p><b>Modelo:</b> '.esc(OD_AI_MODEL).'</p>';
    if(isset($_SESSION['od_ai_test'])){echo '<p><b>Último teste:</b> '.esc((string)$_SESSION['od_ai_test']).'</p>';unset($_SESSION['od_ai_test']);}
    echo '<form method="post">'.token().'<input type="hidden" name="act" value="ai_test"><button class="btn" type="submit"'.($k===''?' disabled':'').'>Testar conexão com a OpenAI</button></form><p class="muted">O teste envia só a frase “Responda apenas OK”. Nenhum dado de clínica é enviado.</p></div></div>';
    foot();exit;
}
function od_ai_test(): never {
    if((int)(user()??0)!==1||!od_is_pilot(1)){http_response_code(403);exit('Acesso restrito.');}
    $r=od_ai_call('Responda apenas OK.','OK?',30);
    $_SESSION['od_ai_test']=$r['ok']?'conexão funcionando (HTTP '.$r['status'].')':'falhou (HTTP '.$r['status'].($r['error']?', '.$r['error']:'').')';
    redirect('?page=ia-status');
}

/* ---------- Chamada à OpenAI ---------- */
function od_ai_call(string $system, string $user, int $maxTokens=900): array {
    $key=od_ai_key();if($key===''||!function_exists('curl_init'))return ['ok'=>false,'status'=>0,'error'=>'sem chave','text'=>''];
    $body=['model'=>OD_AI_MODEL,'store'=>false,'reasoning'=>['effort'=>'low'],'max_output_tokens'=>$maxTokens,
        'input'=>[['role'=>'system','content'=>$system],['role'=>'user','content'=>$user]],
        'text'=>['format'=>['type'=>'json_schema','name'=>'refino','strict'=>true,'schema'=>['type'=>'object','additionalProperties'=>false,'required'=>['texto'],'properties'=>['texto'=>['type'=>'string']]]]]];
    $endpoint='https://api.openai.com/v1/responses';
    if(PHP_SAPI==='cli-server' && ($t=getenv('OD_AI_TEST_ENDPOINT')))$endpoint=$t; // só no servidor local de testes
    $ch=curl_init($endpoint);
    curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>8,CURLOPT_TIMEOUT=>45,CURLOPT_SSL_VERIFYPEER=>true,
        CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$key,'Content-Type: application/json'],CURLOPT_POSTFIELDS=>json_encode($body,JSON_UNESCAPED_UNICODE)]);
    $raw=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
    $d=is_string($raw)?json_decode($raw,true):null;
    if($status<200||$status>=300||!is_array($d)){$err=is_array($d)?(string)($d['error']['code']??$d['error']['type']??''):'';return ['ok'=>false,'status'=>$status,'error'=>preg_replace('/[^a-z_]/','',$err),'text'=>''];}
    $text='';
    foreach((array)($d['output']??[]) as $item){if(($item['type']??'')!=='message')continue;foreach((array)($item['content']??[]) as $part)if(($part['type']??'')==='output_text')$text.=(string)$part['text'];}
    $j=json_decode($text,true);
    return ['ok'=>is_array($j)&&isset($j['texto']),'status'=>$status,'error'=>'','text'=>is_array($j)?trim((string)($j['texto']??'')):''];
}

/** Retira identificadores antes de qualquer envio. */
function od_ai_strip(string $text, array $c, array $profile): string {
    foreach(['name','cnpj','rt_name','rt_cro','city'] as $k){$v=trim((string)($c[$k]??''));if(mb_strlen($v)>=3)$text=str_ireplace($v,'[dado da clínica]',$text);}
    foreach(['razao_social','cpf','endereco','contato_institucional','licenca_numero','responsavel_legal','rt_substituto'] as $k){$v=trim((string)($profile[$k]??''));if(mb_strlen($v)>=3)$text=str_ireplace($v,'[dado da clínica]',$text);}
    $text=preg_replace('~[\w.+-]+@[\w-]+\.[\w.]+~u','[contato]',$text)??$text;
    $text=preg_replace('~\b\d{2}\.?\d{3}\.?\d{3}/?\d{4}-?\d{2}\b|\b\d{3}\.?\d{3}\.?\d{3}-?\d{2}\b~','[documento]',$text)??$text;
    $text=preg_replace('~\(?\b\d{2}\)?\s?9?\d{4}[-\s]?\d{4}\b~','[telefone]',$text)??$text;
    $text=preg_replace('~\bCRO[-\s]?[A-Z]{2}\s*\d+~iu','[CRO]',$text)??$text;
    return $text;
}

function od_ai_refine(): never {
    header('Content-Type: application/json; charset=UTF-8');
    $fail=static function(string $msg,int $code=400):never{http_response_code($code);echo json_encode(['ok'=>false,'error'=>$msg],JSON_UNESCAPED_UNICODE);exit;};
    $c=clinic();if(!$c||!user())$fail('Faça login novamente.',401);
    if(!od_ai_allowed())$fail('Função não liberada na sua conta.',402);
    if(!od_ai_ready())$fail('A função está temporariamente indisponível. Seu texto não foi alterado.',503);
    $id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);$doc=$id?template_by_id((int)$id):null;if(!$doc)$fail('Documento inválido.');
    $key=(string)($_POST['field']??'');$field=null;foreach(odx_fields((int)$id) as $f)if($f['key']===$key)$field=$f;
    if(!$field)$fail('Campo inválido.');
    $mode=(string)($_POST['mode']??'claro');$modes=['claro'=>'Deixe o texto mais claro e objetivo, sem perder informação.','completo'=>'Deixe o texto mais completo: inclua etapas e responsáveis que costumam fazer parte desta rotina, marcando como [CONFIRMAR: ...] tudo que depender da clínica.','rotina'=>'Adapte o texto ao perfil de funcionamento informado abaixo.'];
    if(!isset($modes[$mode]))$mode='claro';
    $current=trim((string)($_POST['text']??''));if(mb_strlen($current)>1500)$fail('Texto muito longo.');
    // Limite diário e intervalo mínimo
    $db=od_ai_schema();$day=gmdate('Y-m-d');
    $q=$db->prepare('SELECT calls,last_at FROM od_ai_usage WHERE clinic_id=? AND day=?');$q->execute([(int)$c['id'],$day]);$u=$q->fetch()?:['calls'=>0,'last_at'=>0];
    if((int)$u['calls']>=OD_AI_DAILY_LIMIT)$fail('Limite diário de refinamentos atingido. Tente amanhã.',429);
    if(time()-(int)$u['last_at']<4)$fail('Aguarde alguns segundos entre um refinamento e outro.',429);
    $db->prepare('INSERT INTO od_ai_usage(clinic_id,day,calls,last_at) VALUES(?,?,1,?) ON CONFLICT(clinic_id,day) DO UPDATE SET calls=calls+1,last_at=excluded.last_at')->execute([(int)$c['id'],$day,time()]);
    $profile=od_profile_current($c);
    $answers=function_exists('od_gl_saved_answers')?od_gl_saved_answers((int)$c['id']):[];
    $perfil=['Consultórios: '.(int)$c['chairs'],'Processamento de materiais: '.(['interna'=>'na própria clínica','terceirizada'=>'empresa contratada','mista'=>'parte na clínica, parte terceirizado'][$c['sterilization']]??'não informado'),
        'Radiologia: '.(!empty($c['has_xray'])?'sim':'não'),'Sedação: '.(!empty($c['has_sedation'])?'sim':'não')];
    $labels=['coordenacao'=>['rt'=>'rotinas coordenadas pelo RT','gestor'=>'rotinas coordenadas pela gerência','apoio'=>'rotinas coordenadas por ASB/TSB designado'],'limpeza'=>['propria'=>'limpeza pela equipe da clínica','terceirizada'=>'limpeza por empresa contratada'],'residuos'=>['empresa'=>'coleta de resíduos por empresa contratada','publica'=>'coleta de resíduos pela prefeitura','definir'=>'coleta de resíduos não definida'],'manutencao'=>['empresa'=>'manutenção por empresa contratada','autonomo'=>'manutenção por técnico sob demanda','definir'=>'manutenção não definida'],'registros'=>['fisica'=>'registros em pasta física','digital'=>'registros digitais','ambos'=>'registros físicos e digitais']];
    foreach($labels as $k=>$map)if(isset($answers[$k],$map[$answers[$k]]))$perfil[]=$map[$answers[$k]];
    $servicos=trim((string)($profile['servicos']??''));if($servicos!=='')$perfil[]='Serviços: '.od_ai_strip(mb_substr($servicos,0,300),$c,$profile);
    $system="Você ajuda clínicas odontológicas brasileiras a redigir minutas de documentos internos (POPs e planos) que serão revisadas pelo responsável técnico (RT).\n"
        ."Regras obrigatórias:\n"
        ."1. Escreva em português do Brasil, em frases curtas, no tom de documento interno. Responda só com o texto do campo, sem título e sem listas numeradas longas.\n"
        ."2. Nunca invente nomes de empresas, marcas, produtos, números, quantidades, datas, prazos, temperaturas, tempos, concentrações ou diluições. Quando algo assim for necessário, escreva [CONFIRMAR: o que a clínica precisa informar].\n"
        ."3. Mantenha todos os [CONFIRMAR: ...] e os marcadores entre colchetes que já existirem.\n"
        ."4. Não cite artigos, normas ou resoluções. Não diga que a clínica está em conformidade, aprovada, regular ou certificada, nem garanta resultado.\n"
        ."5. Não prescreva conduta clínica. Quando a decisão técnica for do RT, diga que a definição é do RT ou segue as instruções do fabricante.\n"
        ."6. Use no máximo 900 caracteres. Não use travessão.";
    // Nomes de prestadores, equipamento e serviço de referência informados pela clínica
    // não vão para a IA: viram marcadores e são devolvidos ao texto na resposta.
    $ph=[];$currentAi=$current;
    try{$ex=(array)(od_gl_saved_answers((int)$c['id'])['extra']??[]);}catch(Throwable $e){$ex=[];}
    $ex=array_values(array_filter(array_map(static fn($v)=>trim((string)$v),$ex),static fn($v)=>mb_strlen($v)>=3));
    usort($ex,static fn($a,$b)=>mb_strlen($b)<=>mb_strlen($a));
    foreach($ex as $v){if(mb_stripos($currentAi,$v)===false)continue;$tok='[DADO '.chr(65+count($ph)).']';$currentAi=str_ireplace($v,$tok,$currentAi);$ph[$tok]=$v;}
    $userMsg='Documento: '.$doc['title']."\nCampo: ".$field['label']."\nOrientação do campo: ".$field['hint']."\nPerfil de funcionamento (sem dados de identificação): ".implode('; ',$perfil)."\nPedido: ".$modes[$mode]."\nTexto atual do campo:\n".($current!==''?od_ai_strip($currentAi,$c,$profile):'(vazio, escreva uma primeira versão)');
    $r=od_ai_call($system,$userMsg);
    if(!$r['ok']||$r['text']===''){error_log('[Odonto IA] falha HTTP '.$r['status'].' '.$r['error']);$fail('A IA não respondeu agora. Seu texto não foi alterado. Tente de novo em instantes.',502);}
    $text=str_replace(["\u{2014}","\u{2013}"],[',','-'],$r['text']);
    if($ph)$text=str_replace(array_keys($ph),array_values($ph),$text);
    $text=mb_substr($text,0,1500);
    if(preg_match('~(conformidade|aprovad|certificad|garant|homologad|\bart\.|artigo|resolução|\bRDC\b|\bNR-?\d)~iu',$text))$fail('A sugestão trouxe termos que a plataforma não permite (como aprovação ou citação de norma). Tente de novo ou ajuste o pedido.',422);
    preg_match_all('~\d+~',$text,$nums);preg_match_all('~\d+~',$current.' '.(int)$c['chairs'],$allowedNums);
    foreach($nums[0] as $n)if(!in_array($n,$allowedNums[0],true))$fail('A sugestão trouxe um número que só a sua clínica pode definir. Tente de novo.',422);
    echo json_encode(['ok'=>true,'text'=>$text,'remaining'=>max(0,OD_AI_DAILY_LIMIT-(int)$u['calls']-1)],JSON_UNESCAPED_UNICODE);exit;
}

/** Botão ao lado de cada campo de texto do editor. */
function od_ai_field_button(string $key, bool $allowed): string {
    if(!$allowed)return '<a class="od-ai-btn is-locked" href="?page=ia-refinar" title="Função paga à parte">'.od_ai_spark().'Refinar com IA <span class="od-ai-lock">'.esc(od_ai_price_label()).'</span></a>';
    return '<button type="button" class="od-ai-btn" data-od-ai="'.esc($key).'">'.od_ai_spark().'Refinar com IA</button>';
}
function od_ai_spark(): string {return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.2 6.3L20.5 10l-6.3 2.2L12 18.5l-2.2-6.3L3.5 10l6.3-1.7z"/></svg>';}
