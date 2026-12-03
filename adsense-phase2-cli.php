<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
$root=realpath(__DIR__.'/..');
if($root!==realpath('/home/u783725167/domains/cortarimagenscarrossel.online/public_html'))exit(1);
$priv=dirname($root).'/cic-adsense-20261203';
$lock=fopen($priv.'/phase2.lock','c');if(!$lock||!flock($lock,LOCK_EX|LOCK_NB))exit(1);
if(is_file($priv.'/phase2.done')){echo "ALREADY_DONE\n";exit;}
try{
$path=$root.'/guia.php';$s=file_get_contents($path);
$anchor='$imagePath=$images[$post[\'slug\']]??\'/dashboard/logo512.png\';';
$map=[
'como-fazer-carrossel-no-edits-instagram'=>'edits',
'carrossel-splitter-como-dividir-uma-arte-em-slides-automaticamente'=>'splitter',
'como-cortar-banner-para-instagram-em-partes'=>'banner',
'como-dividir-uma-imagem-em-partes-iguais-online'=>'partes',
'como-cortar-carrossel-no-canva'=>'canva',
'como-evitar-perda-de-qualidade-no-carrossel-instagram'=>'qualidade'];
foreach($map as $n){$img=$root.'/imagens/capas-editoriais-20261203/'.$n.'.webp';$d=getimagesize($img);if(!$d||$d[0]!==1200||$d[1]!==630||$d['mime']!=='image/webp')throw new Exception('Invalid cover');}
if(!str_contains($s,'CIC_APPROVED_COVERS_20261203')){
if(substr_count($s,$anchor)!==1||is_link($path))throw new Exception('Guide anchor');
$addition="\n// CIC_APPROVED_COVERS_20261203\n".'$cicApprovedCovers='.var_export($map,true).";\n".'$cicCoverName=$cicApprovedCovers[$post[\'slug\']]??$cicApprovedCovers[$publicSlug]??null;'."\n".'if($cicCoverName!==null){$imagePath=\'/imagens/capas-editoriais-20261203/\'.$cicCoverName.\'.webp\';}'."\n";
$new=str_replace($anchor,$anchor.$addition,$s);token_get_all($new,TOKEN_PARSE);
$bak=$priv.'/guia.before-covers.php';if(!is_file($bak)){if(file_put_contents($bak,$s,LOCK_EX)!==strlen($s))throw new Exception('backup');chmod($bak,0600);}
$tmp=tempnam($root,'.cicguide-');if(!$tmp||file_put_contents($tmp,$new,LOCK_EX)!==strlen($new)||!chmod($tmp,fileperms($path)&0777))throw new Exception('temp');
$lint=[];$rc=0;exec('/opt/alt/php82/usr/bin/php -l '.escapeshellarg($tmp).' 2>&1',$lint,$rc);if($rc!==0){unlink($tmp);throw new Exception('PHP lint');}
if(file_get_contents($path)!==$s||!rename($tmp,$path)){@unlink($tmp);throw new Exception('concurrent edit');}echo "ARTICLE_COVERS_UPDATED 6\n";
}
function probe($url){$c=curl_init($url);curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_NOBODY=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_TIMEOUT=>10,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2]);curl_exec($c);$r=['status'=>curl_getinfo($c,CURLINFO_HTTP_CODE),'redirect'=>curl_getinfo($c,CURLINFO_REDIRECT_URL),'type'=>curl_getinfo($c,CURLINFO_CONTENT_TYPE)];curl_close($c);return $r;}
$base='https://cortarimagenscarrossel.online';
foreach(['/guia.php?slug=ferramenta-online-para-cortar-imagens-de-carrossel-no-instagram','/guias/ferramenta-online-para-cortar-imagens-de-carrossel-no-instagram/','/index.html','/sitemap.xml','/verificador/sitemap.xml','/ads.txt','/output/'] as $url)echo "HTTP ".$url." ".json_encode(probe($base.$url))."\n";
foreach(new DirectoryIterator($root) as $f){if($f->isDot())continue;$n=$f->getFilename();if(preg_match('/\\.zip$|backup|maintenance|^test|^teste/i',$n)&&preg_match('/^[a-zA-Z0-9_.-]+$/D',$n)){echo "ARTIFACT ".$n." ".json_encode(probe($base.'/'.rawurlencode($n).($f->isDir()?'/':'')))."\n";}}
// Check only the synthetic local sample; no user uploads accessed.
if(extension_loaded('gd')){
$im=imagecreatetruecolor(300,100);for($i=0;$i<3;$i++){$color=imagecolorallocate($im,$i===0?230:15,$i===1?230:15,$i===2?230:15);imagefilledrectangle($im,$i*100,0,$i*100+99,99,$color);}
$sample=$priv.'/synthetic-300x100.png';imagepng($im,$sample);imagedestroy($im);
$c=curl_init($base.'/process.php');curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>['image'=>new CURLFile($sample,'image/png','cic-synthetic-test.png'),'rows'=>'1','cols'=>'3'],CURLOPT_FOLLOWLOCATION=>false,CURLOPT_TIMEOUT=>20,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2]);
$body=curl_exec($c);$status=curl_getinfo($c,CURLINFO_HTTP_CODE);$type=curl_getinfo($c,CURLINFO_CONTENT_TYPE);curl_close($c);@unlink($sample);
echo "SYNTHETIC_UPLOAD ".json_encode(['status'=>$status,'type'=>$type,'bytes'=>is_string($body)?strlen($body):0,'has_output_reference'=>is_string($body)&&str_contains($body,'output/'),'mentions_error'=>is_string($body)&&preg_match('/erro ao|falha ao|fatal error/i',$body)===1])."\n";
}
file_put_contents($priv.'/phase2.done',date(DATE_ATOM));echo "PHASE2_COMPLETE\n";
}catch(Throwable $e){echo "STOP ".get_class($e)." ".substr($e->getMessage(),0,180)."\n";exit(1);}
