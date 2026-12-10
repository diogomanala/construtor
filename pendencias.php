<?php
/**
 * Odonto em Dia | Pendências: reúne todos os trechos [CONFIRMAR: ...] dos documentos
 * num lugar só. Perguntas iguais em vários documentos são respondidas uma única vez.
 * A resposta substitui só o trecho marcado. O campo volta a exigir "Conferi" no editor
 * e a revisão do RT continua obrigatória. Nada é enviado a terceiros.
 */
declare(strict_types=1);

const OD_PEND_MAX = 300;

/** Lista as pendências da clínica agrupadas pela pergunta. */
function od_pend_collect(int $clinicId): array {
    $catalog=[];foreach(template_catalog() as $d)$catalog[(int)$d['id']]=$d;
    $q=odx_schema()->prepare('SELECT template_id,fields_json FROM od_document_details WHERE clinic_id=?');
    $q->execute([$clinicId]);
    $groups=[];
    foreach($q->fetchAll(PDO::FETCH_ASSOC) as $row){
        $id=(int)$row['template_id'];if(!isset($catalog[$id]))continue;
        $data=json_decode((string)$row['fields_json'],true);if(!is_array($data))continue;
        $labels=[];foreach(odx_fields($id) as $f)$labels[$f['key']]=(string)$f['label'];
        foreach($data as $key=>$text){
            if(!is_string($key)||str_starts_with($key,'_')||!is_string($text)||!isset($labels[$key]))continue;
            if(!preg_match_all('~\[CONFIRMAR:\s*([^\]]+)\]~u',$text,$m))continue;
            foreach($m[1] as $ask){
                $ask=trim($ask);$gk=md5(mb_strtolower($ask));
                $groups[$gk]??=['key'=>$gk,'ask'=>$ask,'rt'=>(bool)preg_match('~\bRT\b|periodicidade|indicadores|parâmetros|ciclos|cenários|desinfecção~iu',$ask),'items'=>[]];
                $groups[$gk]['items'][]=['doc'=>$id,'title'=>(string)$catalog[$id]['title'],'number'=>(string)odx_spec($id,(string)$catalog[$id]['category'])['number'],'field'=>$key,'label'=>$labels[$key],'text'=>$text];
            }
        }
    }
    $groups=array_values($groups);
    // Primeiro o que a clínica sabe responder; depois o que pede definição do RT.
    usort($groups,static fn($a,$b)=>[$a['rt'],count($b['items']),$a['items'][0]['doc']]<=>[$b['rt'],count($a['items']),$b['items'][0]['doc']]);
    return $groups;
}

function od_pend_count(int $clinicId): int {
    $n=0;foreach(od_pend_collect($clinicId) as $g)$n+=count($g['items']);return $n;
}

/** Trecho curto do campo com a pendência destacada. */
function od_pend_snippet(string $text, string $ask): string {
    $tag='[CONFIRMAR: '.$ask.']';$pos=mb_strpos($text,$tag);
    if($pos===false)return od_gl_mark(esc(mb_substr($text,0,180)));
    $start=max(0,$pos-110);$before=mb_substr($text,$start,$pos-$start);
    $after=mb_substr($text,$pos+mb_strlen($tag),80);
    return ($start>0?'… ':'').esc($before).'<mark class="od-gl-confirm">'.esc($tag).'</mark>'.esc($after).(mb_strlen($text)>$pos+mb_strlen($tag)+80?' …':'');
}

function od_pend_page(): never {
    $c=clinic();if(!$c){http_response_code(403);exit('Acesso necessário');}
    $groups=od_pend_collect((int)$c['id']);
    $total=0;$docs=[];foreach($groups as $g){$total+=count($g['items']);foreach($g['items'] as $it)$docs[$it['doc']]=1;}
    h('Pendências',false);
    echo '<div class="od-gl-page od-pend">';
    echo '<header class="od-pend-head"><span class="od-gl-kicker">PENDÊNCIAS DOS DOCUMENTOS</span>';
    if(!$groups){
        echo '<h1>Nenhuma pendência em aberto</h1><p>Não há trechos [CONFIRMAR] nos seus documentos. Confira cada documento e leve ao RT para a revisão final.</p><div class="od-pend-empty-actions"><a class="od-gl-go" href="?page=documentos">Ver documentos</a><a class="od-gl-ghost" href="?page=gerar-documentos">Gerar documentos</a></div></header></div>';
        foot();exit;
    }
    echo '<h1>'.$total.' '.($total===1?'informação':'informações').' para completar</h1>';
    echo '<p>São dados que só a clínica tem. Responda aqui e o texto entra direto nos documentos. Quando a mesma pergunta aparece em mais de um documento, uma resposta vale para todos.</p>';
    $nRt=count(array_filter($groups,static fn($g)=>$g['rt']));$nYou=count($groups)-$nRt;
    echo '<div class="od-pend-stats"><div><strong>'.$nYou.'</strong><span>dados da clínica</span></div><div><strong>'.$nRt.'</strong><span>definições do RT</span></div><div><strong>'.count($docs).'</strong><span>documentos</span></div></div>';
    echo '<ul class="od-pend-rules"><li>Responda só o que você sabe. O que ficar em branco continua pendente.</li><li>Não escreva dados de pacientes.</li></ul></header>';
    echo '<form method="post" class="od-pend-form">'.token().'<input type="hidden" name="act" value="pend_save">';
    $section=null;$num=0;
    foreach($groups as $i=>$g){
        $n=count($g['items']);$rt=$g['rt'];
        if($section!==$rt){
            if($section!==null)echo '</ol>';
            echo $rt?'<h2 class="od-pend-sec">Definições do RT <small>Leve estes itens ao responsável técnico. Ele define e você registra aqui.</small></h2>':'<h2 class="od-pend-sec">Dados da clínica <small>Nomes, locais, listas e contatos que a equipe consegue informar.</small></h2>';
            echo '<ol class="od-pend-list" start="'.($num+1).'">';$section=$rt;
        }
        $num++;
        $id='pend-'.$i;
        echo '<li class="od-pend-item"><div class="od-pend-q"><label for="'.$id.'"><span class="od-pend-n">'.$num.'</span>'.esc(od_gl_ucfirst($g['ask'])).'</label>';
        echo '<div class="od-pend-tags">'.($n>1?'<span class="od-pend-tag od-pend-tag-multi">Vale para '.$n.' documentos</span>':'').'</div></div>';
        $first=$g['items'][0];
        echo '<p class="od-pend-in">Em: <b>'.esc($first['number']).'</b> '.esc($first['title']).($n>1?' e mais '.($n-1):'').'</p>';
        echo '<details class="od-pend-where"><summary>Ver o trecho no documento</summary><ul>';
        foreach($g['items'] as $it){
            echo '<li><a href="?page=editar&id='.(int)$it['doc'].'"><b>'.esc($it['number']).'</b> '.esc($it['title']).'</a><small>'.esc($it['label']).'</small><p>'.od_pend_snippet($it['text'],$g['ask']).'</p></li>';
        }
        echo '</ul></details>';
        echo '<textarea id="'.$id.'" name="pend['.esc($g['key']).']" rows="2" maxlength="'.OD_PEND_MAX.'" placeholder="Sua resposta"></textarea></li>';
    }
    echo '</ol><div class="od-gl-submit od-pend-submit"><button type="submit" class="od-gl-go">Salvar respostas nos documentos</button><small>Cada campo alterado volta a pedir “Conferi” no editor. A revisão do RT continua necessária.</small></div></form></div>';
    foot();exit;
}

function od_pend_post(): never {
    $c=clinic();if(!$c||!user()){http_response_code(403);exit('Faça login.');}
    $answers=$_POST['pend']??[];if(!is_array($answers))$answers=[];
    $clean=[];
    foreach($answers as $k=>$v){
        if(!is_string($k)||!preg_match('~^[a-f0-9]{32}$~',$k)||!is_string($v))continue;
        $v=strip_tags($v);$v=str_replace(['[',']',"\u{2014}","\u{2013}"],['','',',','-'],$v);
        $v=trim(preg_replace('~\s+~u',' ',$v)??'');$v=rtrim($v,' ;,');
        if($v!=='')$clean[$k]=mb_substr($v,0,OD_PEND_MAX);
    }
    if(!$clean){flash('Nenhuma resposta preenchida. Nada foi alterado.');redirect('?page=pendencias');}
    $groups=od_pend_collect((int)$c['id']);
    $byDoc=[];
    foreach($groups as $g){
        if(!isset($clean[$g['key']]))continue;
        foreach($g['items'] as $it)$byDoc[$it['doc']][$it['field']][]=['ask'=>$g['ask'],'answer'=>$clean[$g['key']]];
    }
    $db=odx_schema();$fieldsDone=0;$skipped=0;
    try{
        $db->beginTransaction();
        foreach($byDoc as $docId=>$fields){
            $data=odx_get_fields((int)$c['id'],(int)$docId);$changed=false;
            foreach($fields as $key=>$reps){
                $text=(string)($data[$key]??'');$new=$text;
                foreach($reps as $r){
                    $new=preg_replace('~\[CONFIRMAR:\s*'.preg_quote($r['ask'],'~').'\s*\]~u',str_replace(['\\','$'],['\\\\','\\$'],$r['answer']),$new,1)??$new;
                }
                $new=trim(preg_replace('~ {2,}~u',' ',$new)??$new);
                $new=preg_replace('~\.\.~u','.',$new)??$new;
                if($new===$text)continue;
                if(mb_strlen($new)>1500){$skipped++;continue;}
                $data[$key]=$new;$changed=true;$fieldsDone++;
                if(isset($data['_reviewed'][$key]))unset($data['_reviewed'][$key]);
            }
            if($changed){
                $db->prepare('INSERT INTO od_document_details(clinic_id,template_id,fields_json,updated_at) VALUES(?,?,?,CURRENT_TIMESTAMP) ON CONFLICT(clinic_id,template_id) DO UPDATE SET fields_json=excluded.fields_json,updated_at=CURRENT_TIMESTAMP')
                   ->execute([(int)$c['id'],(int)$docId,json_encode($data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
            }
        }
        $db->commit();
    }catch(Throwable $e){
        if($db->inTransaction())$db->rollBack();
        error_log('[Odonto] Falha ao salvar pendências');
        flash('Não foi possível salvar agora. Nada foi alterado.');redirect('?page=pendencias');
    }
    flash($fieldsDone.' '.($fieldsDone===1?'campo atualizado':'campos atualizados').' nos documentos.'.($skipped?' '.$skipped.' ficaram de fora por passar de 1500 caracteres; complete no editor.':'').' Confira e marque “Conferi” em cada um.');
    redirect('?page=pendencias');
}

/** Atalho para o painel, a biblioteca e o resultado da geração. */
function od_pend_callout(int $clinicId): string {
    $n=od_pend_count($clinicId);if($n<1)return '';
    return '<a href="?page=pendencias" class="od-pend-callout"><strong>'.$n.' '.($n===1?'informação':'informações').' para completar</strong><span>Responda num lugar só e o texto entra nos documentos.</span><b aria-hidden="true">→</b></a>';
}
