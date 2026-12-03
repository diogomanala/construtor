<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
$root=realpath(__DIR__.'/..');
if($root!==realpath('/home/u783725167/domains/cortarimagenscarrossel.online/public_html'))exit(1);
$priv=dirname($root).'/cic-adsense-20261203';
if(!is_dir($priv)&&!mkdir($priv,0700,true))exit(1);
$lock=fopen($priv.'/lock','c');if(!$lock||!flock($lock,LOCK_EX|LOCK_NB))exit(1);
if(is_file($priv.'/phase1.done')){echo "ALREADY_DONE\n";exit;}
try{
$path=$root.'/politica-privacidade.html';
$s=file_get_contents($path);
if(!is_string($s)||is_link($path)||substr_count($s,'</body>')!==1)throw new Exception('Privacy guard');
$block=<<<'HTML'
<section id="cic-privacidade-publicidade-20261203" class="info-section" style="max-width:850px;margin:24px auto;padding:20px;box-sizing:border-box;text-align:left;line-height:1.65">
<h2>Publicidade do Google e escolhas de privacidade</h2>
<p>O site utiliza código do Google AdSense e poderá exibir anúncios de terceiros quando estiver apto a veiculá-los. Google e outros fornecedores de publicidade podem gravar e ler cookies, utilizar armazenamento local, web beacons, endereços IP e outros identificadores para coletar informações durante a exibição de anúncios, medir resultados, prevenir fraude e, quando permitido, personalizar publicidade. Esses dados podem ser compartilhados com fornecedores envolvidos na prestação do serviço.</p>
<p>Para entender como o Google trata informações de sites parceiros, consulte <a href="https://policies.google.com/technologies/partner-sites?hl=pt-BR">Como o Google usa informações de sites ou apps que utilizam seus serviços</a>. Você pode gerenciar a personalização em <a href="https://myadcenter.google.com/">Minha central de anúncios</a> e consultar a <a href="https://policies.google.com/privacy?hl=pt-BR">Política de Privacidade do Google</a>.</p>
<p>O uso da ferramenta não constitui, por si só, consentimento para publicidade personalizada. Quando a legislação aplicável exigir consentimento, ele deverá ser solicitado por uma interface apropriada, com opções para recusar ou revisar escolhas. As configurações do navegador também permitem gerenciar cookies, mas não substituem os mecanismos de consentimento exigidos.</p>
<h2>Processamento local e arquivos enviados</h2>
<p>O <a href="/verificador/">verificador de carrossel</a> compara os arquivos selecionados no próprio navegador. Não é necessário enviar imagens ao servidor para essa comparação. No cortador principal, o envio ao servidor é necessário para gerar os recortes e os downloads temporários. Evite enviar arquivos confidenciais ou dados de terceiros sem autorização.</p>
<h2>Seus direitos e contato</h2>
<p>Você pode solicitar informações sobre o tratamento dos seus dados pessoais e, quando aplicável, acesso, correção, eliminação, oposição ou revisão de escolhas de consentimento. Envie sua solicitação para <a href="mailto:contato@cortarimagenscarrossel.online">contato@cortarimagenscarrossel.online</a>. Podemos solicitar informações necessárias para confirmar sua identidade e atender ao pedido com segurança.</p>
<p>Complemento desta política publicado em 3 de dezembro de 2026.</p>
</section>
HTML;
if(!str_contains($s,'id="cic-privacidade-publicidade-20261203"')){
  $new=str_replace('</body>',$block."\n</body>",$s);
  $new=str_replace('Ao utilizar o site, você concorda com os termos descritos nesta página.','Esta página informa como os dados são tratados durante o uso do site.',$new);
  $backup=$priv.'/politica-privacidade.before.html';
  if(!is_file($backup)){if(file_put_contents($backup,$s,LOCK_EX)!==strlen($s))throw new Exception('Backup');chmod($backup,0600);}
  if(file_get_contents($path)!==$s)throw new Exception('Concurrent edit');
  $tmp=tempnam($root,'.cicprivacy-');if(!$tmp||file_put_contents($tmp,$new,LOCK_EX)!==strlen($new)||!chmod($tmp,fileperms($path)&0777)||!rename($tmp,$path))throw new Exception('Write');
  echo "PRIVACY_UPDATED\n";
}
$guide=file_get_contents($root.'/guia.php');
echo "GUIDE_RENDER_LINES\n";
foreach(explode("\n",$guide) as $i=>$line){
  if(preg_match('/(?:SELECT |\\$post\\[|\\$cover|og:image|<img|canonical|image_url|image_path|featured|thumbnail)/i',$line)&&!preg_match('/password|secret|api.key|private.key|token/i',$line))echo ($i+1).': '.substr(trim($line),0,450)."\n";
}
echo "CLEANUP_LINES\n";
$clean=file_get_contents($root.'/limpar_output.php');
foreach(explode("\n",$clean) as $i=>$line)if(preg_match('/filemtime|time\\(|unlink|rmdir|glob|scandir|3600|86400|output|idade|tempo|ttl/i',$line)&&!preg_match('/password|secret|api.key|private.key|token/i',$line))echo ($i+1).': '.substr(trim($line),0,300)."\n";
$counts=['total'=>0,'under_1h'=>0,'1h_to_24h'=>0,'1d_to_7d'=>0,'over_7d'=>0];$now=time();
foreach(new DirectoryIterator($root.'/output') as $f){if($f->isDot()||!$f->isDir()||$f->isLink())continue;$counts['total']++;$age=$now-$f->getMTime();$counts[$age<3600?'under_1h':($age<86400?'1h_to_24h':($age<604800?'1d_to_7d':'over_7d'))]++;}
echo "OUTPUT_AGE ".json_encode($counts)."\n";
echo "ROOT_PUBLIC_ARTIFACT_COUNTS ";
$counts=['zip'=>0,'backup_named'=>0,'test_named'=>0];foreach(new DirectoryIterator($root) as $f){if($f->isDot())continue;$n=$f->getFilename();if(preg_match('/\\.zip$/i',$n))$counts['zip']++;if(preg_match('/backup|maintenance/i',$n))$counts['backup_named']++;if(preg_match('/^test|^teste/i',$n))$counts['test_named']++;}echo json_encode($counts)."\n";
file_put_contents($priv.'/phase1.done',date(DATE_ATOM));echo "PHASE1_COMPLETE\n";
}catch(Throwable $e){echo "STOP ".get_class($e)." ".substr($e->getMessage(),0,200)."\n";exit(1);}
