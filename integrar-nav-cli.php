<?php
// One-time CLI maintenance, limited to the current carousel website.
if(PHP_SAPI !== 'cli'){http_response_code(404);exit;}
$root=realpath(__DIR__.'/..');
$expected='/home/u783725167/domains/cortarimagenscarrossel.online/public_html';
if($root!==realpath($expected)||!is_file($root.'/verificador/index.html')){fwrite(STDERR,"WRONG_ROOT\n");exit(1);}
$backup=dirname($root).'/cic-backup-verificador-20261203';
if(!is_dir($backup)&&!mkdir($backup,0700,true)){exit(1);}
$lock=fopen($backup.'/run.lock','c');
if(!$lock||!flock($lock,LOCK_EX|LOCK_NB)){exit(1);}
if(is_file($backup.'/done')){echo "ALREADY_APPLIED\n";exit;}
if(is_file($backup.'/attempted')){echo "STOP_AFTER_ATTEMPT\n";exit(1);}
file_put_contents($backup.'/attempted',date(DATE_ATOM),LOCK_EX);
$names=['index.html','exemplos-de-corte.html','calculadora-carrossel.html','guias.php','guia.php','dividir-imagem.html','cortar-banner-instagram.html','sobre.html','politica-privacidade.html','termos-de-uso.html','contato.html','robots.txt'];
$plan=[];$old=[];
try{
foreach($names as $name){
  $path=$root.'/'.$name;
  if(!is_file($path)||is_link($path))throw new Exception('Unexpected path '.$name);
  $src=file_get_contents($path);
  if(!is_string($src)||$src==='')throw new Exception('Read '.$name);
  $new=$src;
  if($name==='robots.txt'){
    if(!str_contains($src,'https://cortarimagenscarrossel.online/sitemap.xml'))throw new Exception('Missing existing sitemap');
    $line='Sitemap: https://cortarimagenscarrossel.online/verificador/sitemap.xml';
    if(!str_contains($src,$line))$new=rtrim($src)."\n".$line."\n";
  } else {
    $new=preg_replace_callback('~<nav\b[^>]*\bclass=["\x27]cic-nav["\x27][^>]*>[\s\S]*?</nav>~i',function($m)use($name){
      if(str_contains($m[0],'/verificador/'))return $m[0];
      $n=preg_replace('~<a\b[^>]*href=["\x27]/guias/["\x27][^>]*>[\s\S]*?</a>~i','<a href="/verificador/">Verificador</a>$0',$m[0],1,$count);
      if($count!==1)throw new Exception('Guide anchor '.$name);
      return $n;
    },$src,-1,$count);
    if($count!==1||!is_string($new))throw new Exception('Navigation anchor '.$name);
    if(str_ends_with($name,'.php'))token_get_all($new,TOKEN_PARSE);
  }
  if($new!==$src){$old[$name]=$src;$plan[$name]=$new;}
}
foreach($old as $name=>$src){
  $dest=$backup.'/'.$name;
  if(is_file($dest)||file_put_contents($dest,$src,LOCK_EX)!==strlen($src))throw new Exception('Backup '.$name);
  chmod($dest,0600);
}
$written=[];
try{
foreach($plan as $name=>$data){
  $path=$root.'/'.$name;
  if(file_get_contents($path)!==$old[$name])throw new Exception('Concurrent change '.$name);
  $tmp=tempnam($root,'.cicpatch-');
  if($tmp===false)throw new Exception('Temp');
  if(file_put_contents($tmp,$data,LOCK_EX)!==strlen($data)||!chmod($tmp,fileperms($path)&0777)||!rename($tmp,$path)){@unlink($tmp);throw new Exception('Write '.$name);}
  $written[]=$name;
}
if(file_put_contents($backup.'/done',date(DATE_ATOM),LOCK_EX)===false)throw new Exception('Completion marker');
}catch(Throwable $e){
foreach(array_reverse($written) as $name){
  $path=$root.'/'.$name;
  if(file_get_contents($path)!==$plan[$name])continue;
  $tmp=tempnam($root,'.cicrollback-');
  if($tmp!==false&&file_put_contents($tmp,$old[$name],LOCK_EX)===strlen($old[$name])){chmod($tmp,fileperms($path)&0777);rename($tmp,$path);}else{echo "ROLLBACK_ERROR ".$name."\n";}
}
throw $e;
}
echo "CIC_VERIFICADOR_COMPLETE ".count($written)."\n".implode("\n",$written)."\n";
}catch(Throwable $e){fwrite(STDERR,"STOP ".$e->getMessage()."\n");exit(1);}
