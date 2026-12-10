<?php
/**
 * Odonto em Dia | Geração em lote dos documentos (Nova função).
 * A clínica responde uma entrevista curta e a plataforma preenche os campos vazios
 * dos 30 modelos com textos por cenário (geracao-lote-textos.php). Sem IA e sem envio
 * de dados a terceiros. Nada é aprovado: cada campo gerado fica pendente de conferência
 * e a revisão do RT continua obrigatória.
 */
declare(strict_types=1);
require_once __DIR__.'/geracao-lote-textos.php';

function od_gl_questions(): array {
    return [
        'chairs'=>['n'=>1,'q'=>'Quantos consultórios a clínica tem?','type'=>'number'],
        'sterilization'=>['n'=>2,'q'=>'Onde os instrumentais são esterilizados?','type'=>'radio','opts'=>['interna'=>'Na própria clínica','terceirizada'=>'Empresa contratada','mista'=>'Parte na clínica, parte fora']],
        'servicos_extra'=>['n'=>3,'q'=>'Quais atividades a clínica realiza?','type'=>'checks','opts'=>['has_xray'=>'Radiologia odontológica','has_sedation'=>'Procedimentos com sedação']],
        'servicos'=>['n'=>4,'q'=>'Quais serviços a clínica oferece?','type'=>'multi','opts'=>['geral'=>'Clínica geral','prevencao'=>'Prevenção','orto'=>'Ortodontia','endo'=>'Endodontia','perio'=>'Periodontia','implante'=>'Implantes','protese'=>'Prótese','estetica'=>'Estética','odontoped'=>'Odontopediatria','cirurgia'=>'Cirurgia oral']],
        'equipe'=>['n'=>5,'q'=>'Quem faz parte da equipe?','type'=>'multi','opts'=>['dentistas'=>'Cirurgiões-dentistas','asb'=>'ASB','tsb'=>'TSB','recepcao'=>'Recepção','limpeza'=>'Limpeza']],
        'coordenacao'=>['n'=>6,'q'=>'Quem coordena as rotinas no dia a dia?','type'=>'radio','opts'=>['rt'=>'O próprio RT','gestor'=>'Gerente ou coordenação','apoio'=>'ASB ou TSB designado']],
        'limpeza'=>['n'=>7,'q'=>'Quem faz a limpeza dos ambientes?','type'=>'radio','opts'=>['propria'=>'Equipe da clínica','terceirizada'=>'Empresa contratada']],
        'residuos'=>['n'=>8,'q'=>'Quem recolhe os resíduos de saúde?','type'=>'radio','opts'=>['empresa'=>'Empresa contratada','publica'=>'Coleta da prefeitura','definir'=>'Ainda não definido']],
        'manutencao'=>['n'=>9,'q'=>'Quem faz a manutenção dos equipamentos?','type'=>'radio','opts'=>['empresa'=>'Empresa contratada','autonomo'=>'Técnico sob demanda','definir'=>'Ainda não definido']],
        'agua'=>['n'=>10,'q'=>'A água dos equipos é analisada?','type'=>'radio','opts'=>['laboratorio'=>'Sim, por laboratório','definir'=>'Ainda não definido']],
        'registros'=>['n'=>11,'q'=>'Onde ficam os registros da clínica?','type'=>'radio','opts'=>['fisica'=>'Pasta física','digital'=>'Digital ou nuvem','ambos'=>'Os dois']],
        'revisao'=>['n'=>12,'q'=>'Com que frequência os documentos são revisados?','type'=>'radio','opts'=>['anual'=>'Uma vez por ano','semestral'=>'A cada seis meses','mudanca'=>'Quando algo muda']],
    ];
}

/** Etapa opcional: dados que só a clínica sabe. Texto curto, guardado só na plataforma. */
function od_gl_extra_fields(): array {
    return [
        'emp_residuos'=>['label'=>'Empresa que recolhe os resíduos de saúde','ph'=>'Ex.: Ambiental Saúde, coleta quinzenal','hint'=>'Nome da empresa e, se souber, a frequência da coleta.'],
        'emp_manutencao'=>['label'=>'Empresa ou técnico da manutenção dos equipamentos','ph'=>'Ex.: TecDental Manutenção, contrato anual'],
        'autoclave'=>['label'=>'Autoclave da clínica','ph'=>'Ex.: marca, modelo e número de série','hint'=>'Está na etiqueta do equipamento.'],
        'lab_agua'=>['label'=>'Laboratório que analisa a água dos equipos','ph'=>'Ex.: Laboratório Analisa, semestral'],
        'emp_limpeza'=>['label'=>'Empresa de limpeza contratada','ph'=>'Ex.: Limpa Bem Serviços','hint'=>'Deixe em branco se a limpeza é feita pela equipe da clínica.'],
        'emergencia'=>['label'=>'Serviço de referência para emergências e telefone','ph'=>'Ex.: Hospital Central, (11) 0000-0000','hint'=>'Para onde a equipe encaminha em caso de urgência ou acidente com material biológico.'],
    ];
}

/** Limpa um texto livre curto: sem HTML, sem colchetes, sem travessão, até 120 caracteres. */
function od_gl_clean_text(mixed $v): string {
    if(!is_string($v))return '';
    $v=strip_tags($v);
    $v=str_replace(['[',']','{','}','<','>',"\u{2014}","\u{2013}"],['','','','','','',',','-'],$v);
    $v=trim(preg_replace('~\s+~u',' ',$v)??'');
    $v=rtrim($v,' .;,');
    return mb_substr($v,0,120);
}

function od_gl_schema(): PDO {
    $db=db();
    $db->exec("CREATE TABLE IF NOT EXISTS od_autogen_runs (clinic_id INTEGER PRIMARY KEY, answers_json TEXT NOT NULL DEFAULT '{}', result_json TEXT NOT NULL DEFAULT '[]', created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)");
    return $db;
}

function od_gl_saved_answers(int $clinicId): array {
    $q=od_gl_schema()->prepare('SELECT answers_json FROM od_autogen_runs WHERE clinic_id=?');$q->execute([$clinicId]);
    $j=$q->fetchColumn();$a=is_string($j)?json_decode($j,true):null;return is_array($a)?$a:[];
}

/** Lê e valida as respostas; nunca confia no que veio do navegador. */
function od_gl_read_answers(array $src, array $fallback): array {
    $qs=od_gl_questions();$a=[];
    foreach($qs as $key=>$q){
        if($q['type']==='radio'){$v=$src[$key]??($fallback[$key]??'');$a[$key]=is_string($v)&&isset($q['opts'][$v])?$v:array_key_first($q['opts']);}
        elseif($q['type']==='multi'){$v=$src[$key]??($fallback[$key]??[]);$a[$key]=array_values(array_intersect(array_keys($q['opts']),is_array($v)?$v:[]));if(!$a[$key]&&$key==='equipe')$a[$key]=['dentistas'];}
    }
    $chairs=filter_var($src['chairs']??($fallback['chairs']??1),FILTER_VALIDATE_INT);
    $a['chairs']=($chairs===false||$chairs<1||$chairs>200)?1:$chairs;
    $a['has_xray']=!empty($src['has_xray'])?1:0;
    $a['has_sedation']=!empty($src['has_sedation'])?1:0;
    $extra=[];$srcExtra=is_array($src['extra']??null)?$src['extra']:(is_array($fallback['extra']??null)&&!isset($src['chairs'])?$fallback['extra']:[]);
    foreach(array_keys(od_gl_extra_fields()) as $k){$t=od_gl_clean_text($srcExtra[$k]??'');if($t!=='')$extra[$k]=$t;}
    $a['extra']=$extra;
    return $a;
}

function od_gl_default_answers(array $c): array {
    return ['chairs'=>(int)($c['chairs']??1),'sterilization'=>(string)($c['sterilization']??'interna'),'has_xray'=>(int)($c['has_xray']??0),'has_sedation'=>(int)($c['has_sedation']??0),
        'servicos'=>['geral','prevencao'],'equipe'=>['dentistas','asb','recepcao'],'coordenacao'=>'rt','limpeza'=>'propria','residuos'=>'empresa','manutencao'=>'empresa','agua'=>'definir','registros'=>'ambos','revisao'=>'anual'];
}

function od_gl_demo_clinic(): array {
    return ['id'=>0,'name'=>'Clínica Exemplo (demonstração)','city'=>'Cidade Exemplo','state'=>'SP','cnpj'=>'','rt_name'=>'Dra. Exemplo','rt_cro'=>'CRO-SP 00000','chairs'=>3,'sterilization'=>'interna','has_xray'=>1,'has_sedation'=>0];
}

function od_gl_mark(string $escaped): string {
    return preg_replace('~\[CONFIRMAR:[^\]]*\]~u','<mark class="od-gl-confirm">$0</mark>',$escaped)??$escaped;
}

/**
 * Monta os textos dos 30 documentos. Com $persist, grava somente campos vazios,
 * campos com a sugestão padrão não conferida ou textos gerados antes e não alterados.
 */
function od_gl_generate(array $clinic, array $profile, array $answers, bool $persist): array {
    $clinic=array_merge($clinic,['chairs'=>$answers['chairs'],'sterilization'=>$answers['sterilization'],'has_xray'=>$answers['has_xray'],'has_sedation'=>$answers['has_sedation']]);
    $bank=od_gl_bank(od_gl_context($answers,$clinic,$profile));
    $out=[];$db=$persist?odx_schema():null;
    foreach(template_catalog() as $doc){
        $id=(int)$doc['id'];$texts=$bank[$id]??[];if(!$texts)continue;
        $keys=array_column(odx_fields($id),'key');
        $data=$persist?odx_get_fields((int)$clinic['id'],$id):[];
        $auto=is_array($data['_auto']??null)?$data['_auto']:[];
        $defaults=odx_suggested_values($id);
        $filled=[];$kept=0;
        foreach($texts as $key=>$text){
            if(!in_array($key,$keys,true))continue;
            $cur=trim((string)($data[$key]??''));
            $reviewed=odx_suggestion_reviewed($data,$key);
            $replaceable=$cur===''
                || (!$reviewed && isset($auto[$key]) && hash_equals((string)$auto[$key],md5($cur)))
                || (!$reviewed && isset($defaults[$key]) && $cur===$defaults[$key]);
            if(!$replaceable){$kept++;continue;}
            $data[$key]=$text;$auto[$key]=md5($text);
            if(isset($data['_reviewed'][$key]))unset($data['_reviewed'][$key]);
            $filled[$key]=$text;
        }
        if($persist && $filled){
            $data['_auto']=$auto;
            $db->prepare('INSERT INTO od_document_details(clinic_id,template_id,fields_json,updated_at) VALUES(?,?,?,CURRENT_TIMESTAMP) ON CONFLICT(clinic_id,template_id) DO UPDATE SET fields_json=excluded.fields_json,updated_at=CURRENT_TIMESTAMP')
               ->execute([(int)$clinic['id'],$id,json_encode($data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
        }
        $sampleKey=null;foreach(array_keys($filled) as $k){if(!in_array($k,['setor','executor','frequencia'],true)){$sampleKey=$k;break;}}
        $sampleKey??=array_key_first($filled);
        $label='';foreach(odx_fields($id) as $f)if($f['key']===$sampleKey)$label=(string)$f['label'];
        $confirm=0;foreach($filled as $t)$confirm+=substr_count($t,'[CONFIRMAR');
        $meta=odx_spec($id,(string)$doc['category']);
        $out[]=['id'=>$id,'title'=>(string)$doc['title'],'category'=>(string)$doc['category'],'number'=>(string)$meta['number'],'filled'=>count($filled),'kept'=>$kept,'confirm'=>$confirm,'sample_label'=>$label,'sample'=>$sampleKey?$filled[$sampleKey]:''];
    }
    return $out;
}

function od_gl_badge(string $extra=''): string {
    return '<span class="od-gl-badge'.($extra?' '.$extra:'').'"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.2 6.3L20.5 10l-6.3 2.2L12 18.5l-2.2-6.3L3.5 10l6.3-1.7z"/></svg>Nova função</span>';
}

function od_gl_head(): string {
    return ''; // a folha de estilo é carregada em index.php::h()
}

/** Chamada de destaque para o painel e a biblioteca. */
function od_gl_callout(): string {
    return '<a href="?page=gerar-documentos" class="od-gl-callout">'.od_gl_badge().'<span class="od-gl-callout-text"><strong>Gere os 30 documentos com os dados da sua clínica</strong><span>Responda 12 perguntas rápidas e a plataforma escreve os campos de cada POP e plano. Você confere e o RT revisa.</span></span><span class="od-gl-callout-go">Gerar agora <b aria-hidden="true">→</b></span></a>';
}

function od_gl_interview(array $c, array $answers, string $action, bool $demo): void {
    $qs=od_gl_questions();
    echo od_gl_head().'<div class="od-gl-page"><header class="od-gl-hero">'.od_gl_badge('od-gl-badge-lg').'<h1>Gere seus documentos a partir das respostas da clínica</h1><p>Responda as perguntas abaixo. A plataforma escreve os campos dos 30 documentos usando os dados de <strong>'.esc($c['name']).'</strong>. O que ela não pode saber aparece marcado para você confirmar.</p><ul class="od-gl-promises"><li>Só preenche campos vazios. O que você já escreveu fica intacto.</li><li>Nenhum dado sai da plataforma.</li><li>Cada texto fica marcado para conferência e revisão do RT.</li></ul></header>';
    if($demo)echo '<div class="od-gl-demo-note">Demonstração com clínica fictícia. Nada é salvo.</div>';
    echo $action;
    echo '<div class="od-gl-questions">';
    foreach($qs as $key=>$q){
        echo '<fieldset class="od-gl-q"><legend><em>'.str_pad((string)$q['n'],2,'0',STR_PAD_LEFT).'</em>'.esc($q['q']).'</legend><div class="od-gl-opts">';
        if($q['type']==='number'){
            echo '<label class="od-gl-number"><button type="button" data-gl-step="-1" aria-label="Menos um">−</button><input type="number" name="chairs" min="1" max="200" required value="'.(int)$answers['chairs'].'" inputmode="numeric"><button type="button" data-gl-step="1" aria-label="Mais um">+</button></label>';
        } elseif($q['type']==='checks'){
            foreach($q['opts'] as $k=>$label)echo '<label class="od-gl-chip"><input type="checkbox" name="'.esc($k).'" value="1"'.(!empty($answers[$k])?' checked':'').'><span>'.esc($label).'</span></label>';
        } elseif($q['type']==='multi'){
            foreach($q['opts'] as $k=>$label)echo '<label class="od-gl-chip"><input type="checkbox" name="'.esc($key).'[]" value="'.esc($k).'"'.(in_array($k,(array)$answers[$key],true)?' checked':'').'><span>'.esc($label).'</span></label>';
        } else {
            foreach($q['opts'] as $k=>$label)echo '<label class="od-gl-chip"><input type="radio" name="'.esc($key).'" value="'.esc($k).'"'.(($answers[$key]??'')===$k?' checked':'').' required><span>'.esc($label).'</span></label>';
        }
        echo '</div></fieldset>';
    }
    $ex=(array)($answers['extra']??[]);$filledEx=count($ex);
    echo '<fieldset class="od-gl-q od-gl-extra"><legend><em>13</em>Dados que só você sabe <span class="od-gl-optional">Opcional</span></legend>';
    echo '<p class="od-gl-extra-intro">Cada resposta preenche vários documentos de uma vez e tira trechos [CONFIRMAR] da revisão. Pode deixar em branco e completar depois na tela de Pendências.</p><div class="od-gl-extra-grid">';
    foreach(od_gl_extra_fields() as $k=>$f){
        echo '<label class="od-gl-field"><span>'.esc($f['label']).'</span><input type="text" name="extra['.esc($k).']" maxlength="120" autocomplete="off" placeholder="'.esc($f['ph']).'" value="'.esc((string)($ex[$k]??'')).'">'.(!empty($f['hint'])?'<small>'.esc($f['hint']).'</small>':'').'</label>';
    }
    echo '</div><p class="od-gl-extra-privacy">Esses dados ficam só na sua conta. Não são enviados ao Refinar com IA. Não escreva dados de pacientes aqui.</p></fieldset>';
    echo '</div><div class="od-gl-submit"><button type="submit" class="od-gl-go"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.2 6.3L20.5 10l-6.3 2.2L12 18.5l-2.2-6.3L3.5 10l6.3-1.7z"/></svg>Gerar meus 30 documentos</button><small>Os textos são sugestões administrativas. Não representam aprovação sanitária.</small></div></form></div>';
    echo '<script src="assets/geracao-lote.js?v=1" defer></script>';
}

function od_gl_result(array $c, array $run, bool $animate, bool $demo, string $againUrl): void {
    $docs=count($run);$fields=array_sum(array_column($run,'filled'));$confirm=array_sum(array_column($run,'confirm'));$kept=array_sum(array_column($run,'kept'));
    $first=3;foreach($run as $r)if($r['filled']>0&&$r['id']>=3){$first=(int)$r['id'];break;}
    echo od_gl_head().'<div class="od-gl-page od-gl-result"'.($animate?' data-gl-animate="1"':'').'>';
    echo '<header class="od-gl-run-head">'.od_gl_badge('od-gl-badge-lg').'<h1 data-gl-title data-done="Documentos personalizados para '.esc($c['name']).'">Documentos personalizados para '.esc($c['name']).'</h1><p data-gl-sub>Os campos foram escritos com base nas suas respostas. Confira cada documento e leve ao RT.</p>';
    echo '<div class="od-gl-stats"><div><strong data-gl-count="'.$docs.'">'.$docs.'</strong><span>documentos</span></div><div><strong data-gl-count="'.$fields.'">'.$fields.'</strong><span>campos preenchidos</span></div><div class="od-gl-stat-warn"><strong data-gl-count="'.$confirm.'">'.$confirm.'</strong><span>pontos para você confirmar</span></div></div>';
    echo '<div class="od-gl-bar" role="progressbar" aria-label="Progresso da geração" aria-valuemin="0" aria-valuemax="'.$docs.'" aria-valuenow="'.$docs.'"><i data-gl-bar style="width:100%"></i></div>';
    if($animate)echo '<button type="button" class="od-gl-skip" data-gl-skip>Pular animação</button>';
    echo '</header><div class="od-gl-grid">';
    foreach($run as $i=>$r){
        $href=$demo?'':'?page=editar&id='.(int)$r['id'];
        $tag=$href?'a href="'.esc($href).'"':'div';$end=$href?'a':'div';
        echo '<'.$tag.' class="od-gl-card is-done" data-gl-card data-gl-sample="'.esc($r['sample']).'" style="--i:'.$i.'"><div class="od-gl-card-top"><span>'.esc($r['number']).'</span><b class="od-gl-state" data-gl-state>'.($r['filled']?'Pronto para revisar':'Já preenchido por você').'</b></div><strong>'.esc($r['title']).'</strong>';
        echo '<div class="od-gl-paper"><small>'.esc($r['sample_label']).'</small><p data-gl-text>'.od_gl_mark(esc($r['sample'])).'</p><i></i><i></i></div>';
        echo '<div class="od-gl-card-foot"><span>'.(int)$r['filled'].' campos</span>'.($r['confirm']?'<span class="od-gl-pill-warn">'.(int)$r['confirm'].' a confirmar</span>':'').($r['kept']?'<span class="od-gl-pill-kept">'.(int)$r['kept'].' mantidos</span>':'').'</div></'.$end.'>';
    }
    echo '</div><section class="od-gl-next" data-gl-next><div><span class="od-gl-kicker">PRÓXIMO PASSO</span><h2>Agora é com você e com o RT</h2><ul><li>Os trechos em <mark class="od-gl-confirm">[CONFIRMAR: ...]</mark> pedem um dado que só a clínica tem, como nomes de empresas, produtos e datas.'.($demo?'':' Responda todos de uma vez na tela de Pendências.').'</li><li>Em cada documento, confira os campos e marque “Conferi e confirmei esta informação”.</li>'.($kept?'<li>'.(int)$kept.' campos que você já tinha escrito foram mantidos como estavam.</li>':'').'<li>Os textos são minutas. Nenhum deles representa aprovação sanitária.</li></ul></div><div class="od-gl-next-actions">';
    if($demo)echo '<a class="od-gl-go" href="?page=inicio#oferta">Quero isso na minha clínica</a><a class="od-gl-ghost" href="'.esc($againUrl).'">Refazer a demonstração</a>';
    else echo ($confirm?'<a class="od-gl-go" href="?page=pendencias">Completar pendências agora</a><a class="od-gl-ghost" href="?page=editar&id='.(int)($first??3).'">Revisar o primeiro documento</a>':'<a class="od-gl-go" href="?page=editar&id='.(int)($first??3).'">Revisar o primeiro documento</a>').'<a class="od-gl-ghost" href="'.esc($againUrl).'">Alterar respostas e gerar de novo</a>';
    echo '</div></section></div><script src="assets/geracao-lote.js?v=1" defer></script>';
}

function od_gl_page(): never {
    $c=clinic();if(!$c){http_response_code(403);exit('Acesso necessário');}
    if(($_GET['etapa']??'')==='resultado'){
        $q=od_gl_schema()->prepare('SELECT result_json FROM od_autogen_runs WHERE clinic_id=?');$q->execute([(int)$c['id']]);
        $j=$q->fetchColumn();$run=is_string($j)?json_decode($j,true):null;
        if(is_array($run)&&$run){h('Documentos gerados',false);od_gl_result($c,$run,($_GET['anim']??'')==='1',false,'?page=gerar-documentos');foot();exit;}
    }
    $answers=od_gl_read_answers([],array_merge(od_gl_default_answers($c),od_gl_saved_answers((int)$c['id'])));
    $answers=array_merge($answers,['chairs'=>(int)$c['chairs'],'sterilization'=>(string)$c['sterilization'],'has_xray'=>(int)$c['has_xray'],'has_sedation'=>(int)$c['has_sedation']]);
    h('Gerar documentos',false);
    od_gl_interview($c,$answers,'<form method="post" class="od-gl-form">'.token().'<input type="hidden" name="act" value="autogen_run">',false);
    foot();exit;
}

function od_gl_post(): never {
    $c=clinic();if(!$c||!user()){http_response_code(403);exit('Faça login.');}
    $answers=od_gl_read_answers($_POST,[]);
    $db=db();
    try{
        $db->beginTransaction();
        $db->prepare('UPDATE clinics SET chairs=?,sterilization=?,has_xray=?,has_sedation=? WHERE id=? AND user_id=?')
           ->execute([$answers['chairs'],$answers['sterilization'],$answers['has_xray'],$answers['has_sedation'],(int)$c['id'],(int)user()]);
        $run=od_gl_generate($c,od_profile_current($c),$answers,true);
        od_gl_schema()->prepare('INSERT INTO od_autogen_runs(clinic_id,answers_json,result_json,created_at) VALUES(?,?,?,CURRENT_TIMESTAMP) ON CONFLICT(clinic_id) DO UPDATE SET answers_json=excluded.answers_json,result_json=excluded.result_json,created_at=CURRENT_TIMESTAMP')
           ->execute([(int)$c['id'],json_encode($answers,JSON_UNESCAPED_UNICODE),json_encode($run,JSON_UNESCAPED_UNICODE)]);
        $db->commit();
    }catch(Throwable $e){
        if($db->inTransaction())$db->rollBack();
        error_log('[Odonto] Falha na geração em lote');
        flash('Não foi possível gerar os documentos agora. Nada foi alterado.');redirect('?page=gerar-documentos');
    }
    redirect('?page=gerar-documentos&etapa=resultado&anim=1');
}

/** Demonstração pública com clínica fictícia. Não grava nada. */
function od_gl_demo_page(): never {
    $c=od_gl_demo_clinic();
    h('Demonstração da geração de documentos',false);
    if(($_GET['etapa']??'')==='resultado'){
        $answers=od_gl_read_answers($_GET,od_gl_default_answers($c));
        $run=od_gl_generate($c,[],$answers,false);
        od_gl_result(array_merge($c,['chairs'=>$answers['chairs']]),$run,true,true,'?page=demo-geracao');
    } else {
        od_gl_interview($c,od_gl_default_answers($c),'<form method="get" class="od-gl-form"><input type="hidden" name="page" value="demo-geracao"><input type="hidden" name="etapa" value="resultado">',true);
    }
    foot();exit;
}
