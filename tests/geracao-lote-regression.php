<?php
/** Teste CLI sem banco: banco de textos da geração em lote em todos os cenários. */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root=dirname(__DIR__);
require $root.'/document-plan-config.php';
require $root.'/geracao-lote-textos.php';
$src=(string)file_get_contents($root.'/document-engine.php');
preg_match('/function odx_fields\(.*?\n}\n/s',$src,$m);
eval($m[0]);
$fails=0;$checked=0;
function gl_fail(string $msg): void {global $fails;$fails++;fwrite(STDERR,'FAIL: '.$msg.PHP_EOL);}
$forbidden='~(conformidade|conforme a rdc|aprovad|certific|garant|homolog|autoriza|\x{2014}|\bart\.|artigo|°c|\bminutos?\b|\bhoras?\b|\bppm\b|%|\bml\b)~iu';
$sets=[
  'coordenacao'=>['rt','gestor','apoio'],'limpeza'=>['propria','terceirizada'],'residuos'=>['empresa','publica','definir'],
  'manutencao'=>['empresa','autonomo','definir'],'agua'=>['laboratorio','definir'],'registros'=>['fisica','digital','ambos'],'revisao'=>['anual','semestral','mudanca'],
];
$clinics=[];
foreach(['interna','terceirizada','mista'] as $ster)foreach([0,1] as $x)foreach([0,1] as $sed)foreach([1,4] as $ch)$clinics[]=['chairs'=>$ch,'sterilization'=>$ster,'has_xray'=>$x,'has_sedation'=>$sed];
$equipes=[['dentistas'],['dentistas','asb','recepcao'],['dentistas','tsb','limpeza'],['dentistas','asb','tsb','recepcao','limpeza']];
$i=0;
foreach($clinics as $clinic){
  foreach($equipes as $eq){
    $a=['equipe'=>$eq];
    foreach($sets as $k=>$opts)$a[$k]=$opts[$i % count($opts)];
    $i++;
    foreach([[],['servicos'=>'Clínica geral']] as $profile){
      $bank=od_gl_bank(od_gl_context($a,$clinic,$profile));
      if(count($bank)!==30)gl_fail('banco deve cobrir os 30 documentos');
      foreach($bank as $id=>$texts){
        $keys=array_column(odx_fields($id),'key');
        foreach($texts as $key=>$text){
          $checked++;
          if(!in_array($key,$keys,true))gl_fail("doc $id: campo $key não existe no editor");
          if(trim($text)==='' || mb_strlen($text)>1500)gl_fail("doc $id/$key: texto vazio ou acima de 1500");
          if(preg_match($forbidden,$text,$mm))gl_fail("doc $id/$key: termo proibido '{$mm[0]}'");
          $digits=preg_replace('~\b'.(int)$clinic['chairs'].' consultórios?\b~u','',$text);
          if(preg_match('~\d~',(string)$digits))gl_fail("doc $id/$key: número fora da quantidade de consultórios");
          if(substr_count($text,'[CONFIRMAR')!==substr_count($text,']'))gl_fail("doc $id/$key: colchete de [CONFIRMAR] sem fechamento");
          if(preg_match('~\s\.|\.\.|,,|\s{2,}~u',$text))gl_fail("doc $id/$key: pontuação ou espaço duplicado");
        }
      }
    }
  }
}
if($fails){fwrite(STDERR,"$fails falhas em $checked textos verificados".PHP_EOL);exit(1);}
echo "PASS: $checked textos verificados em todos os cenários, sem termos de aprovação, sem parâmetros técnicos e só em campos existentes.".PHP_EOL;
