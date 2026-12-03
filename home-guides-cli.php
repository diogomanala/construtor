<?php
// CLI only. Generate static, crawlable cards from the public guide listing.
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
$root='/home/u783725167/domains/cortarimagenscarrossel.online/public_html';
$private=dirname($root).'/cic-home-guides-20261203';
$install=in_array('--install',$argv,true);
if(!is_dir($root)||!is_file($root.'/index.html')){exit(1);}
if(!is_dir($private)&&!mkdir($private,0700,true)){exit(1);}
$lock=fopen($private.'/lock','c');
if(!$lock||!flock($lock,LOCK_EX|LOCK_NB)){exit(1);}
if($install&&is_file($private.'/installed')){echo "ALREADY_INSTALLED\n";exit;}
function esc($v){return htmlspecialchars($v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function latestCards(){
  $ch=curl_init('https://cortarimagenscarrossel.online/guias/');
  $html='';
  curl_setopt_array($ch,[CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>15,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_USERAGENT=>'CIC editorial cache refresh',CURLOPT_WRITEFUNCTION=>function($c,$chunk)use(&$html){if(strlen($html)+strlen($chunk)>1000000)return 0;$html.=$chunk;return strlen($chunk);}]);
  $ok=curl_exec($ch);$status=curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
  if(!$ok||$status!==200)throw new Exception('Guide listing unavailable');
  $doc=new DOMDocument();$prev=libxml_use_internal_errors(true);
  $parsed=$doc->loadHTML('<?xml encoding="UTF-8">'.$html,LIBXML_NONET);libxml_clear_errors();libxml_use_internal_errors($prev);
  if(!$parsed)throw new Exception('Guide listing parse');
  $xp=new DOMXPath($doc);
  $nodes=$xp->query('//article[contains(concat(" ",normalize-space(@class)," ")," guide-card ")]');
  if(!$nodes||$nodes->length<6)throw new Exception('Fewer than six public guides');
  $out=[];$seen=[];
  foreach($nodes as $n){
    $a=$xp->query('.//h2/a',$n)->item(0);$p=$xp->query('.//p',$n)->item(0);$t=$xp->query('.//time',$n)->item(0);
    if(!$a||!$p||!$t)throw new Exception('Unexpected guide markup');
    $href=$a->getAttribute('href');$title=trim($a->textContent);$desc=trim($p->textContent);$date=substr($t->getAttribute('datetime'),0,10);
    if(!preg_match('~^/guias/[a-z0-9-]+/$~D',$href)||isset($seen[$href])||$title===''||$desc===''||!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date))throw new Exception('Invalid guide data');
    $seen[$href]=true;$out[]=['href'=>$href,'title'=>$title,'desc'=>$desc,'date'=>$date];
    if(count($out)===6)break;
  }
  return $out;
}
try{
  $items=latestCards();
  $images=[
    'como-fazer-carrossel-no-edits-instagram'=>'/imagens/esquema-cortes-4-slides.png',
    'carrossel-splitter-como-dividir-uma-arte-em-slides-automaticamente'=>'/carrossel-infinito.svg',
    'como-cortar-banner-para-instagram-em-partes'=>'/medidas-carrossel.svg',
    'como-dividir-uma-imagem-em-partes-iguais-online'=>'/corte-em-partes.svg',
    'como-cortar-carrossel-no-canva'=>'/carrossel-canva.svg',
    'como-evitar-perda-de-qualidade-no-carrossel-instagram'=>'/qualidade-carrossel.svg'
  ];
  $start='<!-- CIC_LATEST_GUIDES_START_20261203 -->';$end='<!-- CIC_LATEST_GUIDES_END_20261203 -->';
  $block=$start."\n".'<style>#cic-recent-guides{margin:22px 0;text-align:left}#cic-recent-guides .cic-recent-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,230px),1fr));gap:16px}#cic-recent-guides article{min-width:0;border:1px solid #e0e6ef;border-radius:12px;background:#fff;overflow:hidden}#cic-recent-guides img{display:block;width:100%;aspect-ratio:1200/630;object-fit:contain;background:#f4f7fb}#cic-recent-guides .cic-recent-body{padding:15px}#cic-recent-guides h3{font-size:1.04rem;line-height:1.35;margin:0 0 8px;text-align:left}#cic-recent-guides h3 a{color:#1948a5;text-decoration:none}#cic-recent-guides h3 a:hover{text-decoration:underline}#cic-recent-guides p{font-size:.9rem;line-height:1.55;margin:0 0 10px;text-align:left;overflow-wrap:anywhere}#cic-recent-guides time{display:block;color:#536174;font-size:.78rem}#cic-recent-guides .cic-recent-label{font-size:1.05rem;font-weight:700;margin:0 0 14px}</style>'."\n";
  $block.='<div id="cic-recent-guides"><p class="cic-recent-label">Últimos guias publicados</p><div class="cic-recent-grid">';
  foreach($items as $item){
    $slug=trim(substr($item['href'],7),'/');$img=$images[$slug]??'';
    $block.='<article>';
    if($img&&is_file($root.$img))$block.='<img src="'.esc($img).'" alt="" width="1200" height="630" loading="lazy" decoding="async">';
    $block.='<div class="cic-recent-body"><h3><a href="'.esc($item['href']).'">'.esc($item['title']).'</a></h3><p>'.esc($item['desc']).'</p><time datetime="'.esc($item['date']).'">'.esc(date('d/m/Y',strtotime($item['date']))).'</time></div></article>';
  }
  $block.="</div></div>\n".$end;
  $path=$root.'/index.html';if(is_link($path))throw new Exception('Symlink');
  $src=file_get_contents($path);if(!is_string($src)||!str_contains($src,'id="imageForm"')||!str_contains($src,'action="process.php"'))throw new Exception('Home form guard');
  $pattern='~<section\b[^>]*\bid=["\x27]guias-carrossel["\x27][^>]*>[\s\S]*?</section>~i';
  if(preg_match_all($pattern,$src,$all)!==1)throw new Exception('Guide section anchor');
  $oldSection=$all[0][0];$section=$oldSection;
  $markerPattern='~'.preg_quote($start,'~').'[\s\S]*?'.preg_quote($end,'~').'~';
  if(str_contains($section,$start)||str_contains($section,$end)){
    if(preg_match_all($markerPattern,$section)!==1)throw new Exception('Marker guard');
    $section=preg_replace_callback($markerPattern,fn()=> $block,$section,1);
  }else{
    $section=preg_replace_callback('~</section>$~i',fn()=>"\n".$block."\n</section>",$section,1);
  }
  $new=str_replace($oldSection,$section,$src,$count);
  if($count!==1||str_replace($section,$oldSection,$new)!==$src)throw new Exception('Non-additive edit');
  if($new!==$src){
    $backup=$private.'/index.before-first.html';
    if(!is_file($backup)){if(file_put_contents($backup,$src,LOCK_EX)!==strlen($src))throw new Exception('Backup');chmod($backup,0600);}
    $prev=$private.'/index.before-last.html';
    if(file_put_contents($prev,$src,LOCK_EX)!==strlen($src))throw new Exception('Previous backup');chmod($prev,0600);
    if(file_get_contents($path)!==$src)throw new Exception('Concurrent edit');
    $tmp=tempnam($root,'.cicguides-');
    if($tmp===false||file_put_contents($tmp,$new,LOCK_EX)!==strlen($new)||!chmod($tmp,fileperms($path)&0777)||!rename($tmp,$path)){if($tmp)@unlink($tmp);throw new Exception('Write');}
    echo "HOME_UPDATED 6 old_sha256=".hash('sha256',$src)." new_sha256=".hash('sha256',$new)."\n";
  }else{echo "NO_CHANGE 6\n";}
  if($install){
    $dest=$private.'/refresh.php';
    if(!copy(__FILE__,$dest)||!chmod($dest,0600)||file_put_contents($private.'/installed',date(DATE_ATOM),LOCK_EX)===false)throw new Exception('Install private refresher');
    echo "PRIVATE_REFRESHER_READY\n";
  }
}catch(Throwable $e){echo "STOP ".$e->getMessage()."\n";exit(1);}
