<?php declare(strict_types=1); if(!function_exists('od_mp_ready')){header('Location: /rdc/',true,302);exit;} ?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Odonto em Dia: Trilha Documental Guiada para clínicas odontológicas, com autoavaliação inicial, 30 modelos, editor interativo, versões salvas e acompanhamento. Acesso por R$ 67.">
<meta name="theme-color" content="#0c2e35">
<link rel="icon" type="image/svg+xml" href="assets/favicon.svg?v=9">
<title>Odonto em Dia | RDC 1.002/2025 | Kit e painel online por R$ 67</title>
<link rel="stylesheet" href="sales.css?v=od-pasta-fixed-copy-20261112">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/hero-motion-v1.css?v=20261109-ray1">
<link rel="stylesheet" href="assets/hero-mobile-v2.css?v=20261108b">
<style>
.hero .od-rdc-benefits{display:grid;grid-template-columns:1fr;gap:9px;margin-top:20px;justify-content:start}
.hero .od-rdc-benefits span{font-size:13px;line-height:1.45;align-items:flex-start;text-align:left}
.hero .od-rdc-benefits .icon{width:16px;height:16px;margin-top:1px;flex:none}
.od-compare-v1{background:#f7faf8}
.od-compare-v1 .section-heading{max-width:760px;margin-inline:auto}
.od-compare-shell{max-width:900px;margin:auto;border:1px solid #dce8e3;background:#fff;border-radius:20px;overflow:hidden}
.od-compare-table{width:100%;border-collapse:collapse;table-layout:fixed;font-size:15px}
.od-compare-table th,.od-compare-table td{padding:15px 16px;border-bottom:1px solid #e5eeea;vertical-align:middle}
.od-compare-table th:first-child{width:48%;text-align:left}
.od-compare-table th:not(:first-child),.od-compare-table td{text-align:center}
.od-compare-table thead th{font-weight:750;color:#425f5a;background:#f4f7f5}
.od-compare-table th:last-child,.od-compare-table td:last-child{background:#eaf6ef;color:#146b50}
.od-compare-table tbody th{font-weight:600;color:#25453f;line-height:1.4}
.od-compare-table tbody tr:last-child>*{border-bottom:0}
.od-compare-check{display:inline-grid;place-items:center;width:28px;height:28px;border-radius:50%;background:#d3eddf;color:#117c55}
.od-compare-check .icon{width:17px;height:17px;stroke-width:2.6}
.od-compare-no,.od-compare-neutral,.od-compare-varies{color:#647b75;font-weight:600}
.od-compare-note{font-size:12px;color:#647b75;max-width:900px;margin:12px auto 0;text-align:center}
.od-compare-ray{max-width:900px;margin:26px auto 0;padding:clamp(20px,4vw,34px);display:flex;gap:18px;align-items:flex-start;border:1px solid #d4e8dd;border-radius:20px;background:#fff}
.od-ray-symbol{width:46px;height:46px;display:grid;place-items:center;flex:none;border-radius:14px;background:#e4f3e9;color:#117c55}
.od-ray-symbol .icon{width:25px;height:25px}
.od-compare-ray h3{font-size:clamp(22px,3vw,29px);margin:8px 0 12px;color:#183e34}
.od-compare-ray p{margin:0 0 8px;color:#43665e}
.od-compare-ray small{color:#647b75;line-height:1.5}
.od-compare-cta{text-align:center;margin-top:25px}
.od-compare-v1.od-compare-active .od-compare-check{animation:od-compare-pop .5s cubic-bezier(.2,.75,.3,1) both;animation-delay:var(--od-delay)}
@keyframes od-compare-pop{0%{opacity:.35;transform:translateY(4px) scale(.82)}100%{opacity:1;transform:translateY(0) scale(1)}}
@media(max-width:640px){.hero .od-rdc-benefits{gap:7px;margin-top:16px;justify-content:start}.hero .od-rdc-benefits span{font-size:12px}.od-compare-table{font-size:12px}.od-compare-table th,.od-compare-table td{padding:12px 6px;overflow-wrap:anywhere}.od-compare-table th:first-child{width:47%}.od-compare-check{width:24px;height:24px}.od-compare-check .icon{width:15px;height:15px}.od-compare-ray{gap:11px}.od-ray-symbol{width:34px;height:34px}.od-ray-symbol .icon{width:20px;height:20px}.od-compare-cta .btn{width:100%;white-space:normal}}
@media(prefers-reduced-motion:reduce){.od-compare-v1.od-compare-active .od-compare-check{animation:none}}
</style>
<?=od_meta_pixel_head('inicio')?>
</head>
<body class="sales">
<svg style="position:absolute;width:0;height:0;overflow:hidden" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
<symbol id="ic-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></symbol>
<symbol id="ic-arrow" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></symbol>
<symbol id="ic-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></symbol>
<symbol id="ic-file" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></symbol>
<symbol id="ic-steth" viewBox="0 0 24 24"><path d="M6 3v7a6 6 0 0 0 12 0V3M6 3H4v4h2m12-4h2v4h-2M12 16v2a4 4 0 0 0 8 0v-2"/><circle cx="20" cy="14" r="2"/></symbol>
<symbol id="ic-clipboard" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="18" rx="2"/><path d="M9 2h6v4H9zM8 12l2 2 4-4M8 18h8"/></symbol>
<symbol id="ic-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 22v-2a8 8 0 0 1 16 0v2"/></symbol>
<symbol id="ic-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m16 16 5 5"/></symbol>
<symbol id="ic-progress" viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 10 10H12Z"/><path d="M12 2v10h10A10 10 0 0 0 12 2Z"/></symbol>
<symbol id="ic-download" viewBox="0 0 24 24"><path d="M12 3v13m-5-5 5 5 5-5M4 17v4h16v-4"/></symbol>
<symbol id="ic-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l4 2"/></symbol>
<symbol id="ic-spark" viewBox="0 0 24 24"><path d="m12 2 2.6 7.4L22 12l-7.4 2.6L12 22l-2.6-7.4L2 12l7.4-2.6Z"/></symbol>
<symbol id="ic-lock" viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="12" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></symbol>
<symbol id="ic-close" viewBox="0 0 24 24"><path d="M6 6 18 18M18 6 6 18"/></symbol>
<symbol id="ic-book" viewBox="0 0 24 24"><path d="M4 5a2 2 0 0 1 2-2h13v17H6a2 2 0 0 0-2 2Zm0 0v17M8 8h7M8 12h8"/></symbol>
<symbol id="ic-monitor" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="15" rx="2"/><path d="M8 22h8m-4-4v4"/></symbol>
<symbol id="ic-list" viewBox="0 0 24 24"><path d="m3 6 1 1 2-2m3 1h12M3 12l1 1 2-2m3 1h12M3 18l1 1 2-2m3 1h12"/></symbol>
</svg>
<?php function si(string $id,string $class='icon'):string {return '<svg class="'.htmlspecialchars($class,ENT_QUOTES).'" aria-hidden="true"><use href="#ic-'.htmlspecialchars($id,ENT_QUOTES).'"></use></svg>';} ?>
<div class="reg-bar"><div class="wrap"><span class="reg-status"></span><strong>RDC ANVISA 1.002/2025 em vigor.</strong><span>Prazo de adequação dos serviços existentes previsto para dezembro de 2026.</span> <a href="#base-legal">Confira a base normativa <?=si('arrow')?></a></div></div>
<header class="site-nav"><div class="wrap nav-inner"><a href="?page=inicio" class="logo" aria-label="Odonto em Dia, início"><img class="brand-mark" src="assets/favicon.svg?v=9" width="30" height="30" alt=""><span>odonto<span class="logo-accent">emdia</span><small>GESTÃO DOCUMENTAL</small></span></a><nav aria-label="Navegação principal"><a href="#metodo">Como funciona</a><a href="#entrega">O que recebo</a><a href="#duvidas">Perguntas</a></nav><div class="nav-actions"><a href="?page=entrar" class="text-login">Entrar</a><a href="#entrega" class="btn btn-small">Conhecer a plataforma <?=si('arrow')?></a></div></div></header>
<main>
<section class="hero"><div class="wrap hero-layout">
<div class="hero-copy">
 <div class="pill-label"><?=si('shield')?> ODONTO EM DIA · RDC 1.002/2025</div>
 <h1>Toda a documentação do seu consultório <span>em uma única plataforma.</span></h1>
 <p>Sem depender de links do Canva ou editar dezenas de arquivos separadamente. Personalize seus documentos, identifique pendências com o <strong>Raio-X de análise automática integrado às referências da RDC 1.002</strong> e monte sua pasta sanitária para impressão.</p>
 <div class="hero-buttons"><a class="btn btn-large" href="?page=checkout">QUERO ORGANIZAR MEU CONSULTÓRIO <?=si('arrow')?></a><a class="btn btn-outline btn-large" href="#entrega">Ver tudo que está incluído <?=si('book')?></a></div>
 <div class="hero-footline od-rdc-benefits"><span><?=si('check')?> 30 materiais editáveis: POPs, planos e formulários</span><span><?=si('check')?> Preenchimento guiado com dados da clínica</span><span><?=si('check')?> Raio-X: análise automática com referências normativas integradas</span><span><?=si('check')?> Trilha guiada de implementação</span><span><?=si('check')?> Pasta A4 personalizada para impressão</span><span><?=si('check')?> Videoaula passo a passo</span></div>
 <p class="tiny">Modelos de referência para adaptar e revisar com o responsável técnico. A plataforma não certifica conformidade sanitária.</p>
</div>
<div class="hero-media">
<?php if (is_file(dirname(__DIR__) . '/assets/rdc-hero.mp4')): ?>
<div class="rdc-hero-video" style="position:relative;width:100%;aspect-ratio:16/9;border-radius:16px;overflow:hidden;background:#eef3ef">
<video id="rdcHeroVideo" autoplay muted loop playsinline preload="metadata" width="960" height="540" style="display:block;width:100%;height:100%;object-fit:contain" aria-label="Demonstração do Odonto em Dia" <?php if (is_file(__DIR__ . '/assets/rdc-hero-poster.webp')): ?>poster="assets/rdc-hero-poster.webp"<?php endif; ?>>
<source src="/assets/rdc-hero.mp4" type="video/mp4">
</video>
<button type="button" aria-label="Pausar vídeo" aria-pressed="false" style="position:absolute;right:10px;bottom:10px;display:grid;place-items:center;width:34px;height:34px;border:0;border-radius:50%;background:#fff;color:#164434;box-shadow:0 2px 8px #0002;cursor:pointer" onclick="var v=document.getElementById('rdcHeroVideo');if(v.paused){v.play().catch(function(){});this.textContent='❚❚';this.setAttribute('aria-label','Pausar vídeo');this.setAttribute('aria-pressed','false')}else{v.pause();this.textContent='▶';this.setAttribute('aria-label','Reproduzir vídeo');this.setAttribute('aria-pressed','true')}">❚❚</button>
</div>
<?php else: ?>
<div class="od-visual od-motion" data-od-motion>
<div aria-label="Prévia ilustrativa da plataforma Odonto em Dia: biblioteca de documentos, editor personalizado, salvamento, conferência orientativa de preenchimento e referências normativas relacionadas, com revisão técnica pelo responsável técnico." class="od-stage" id="odStage" role="group">
<div aria-hidden="true" class="od-s">
<div class="od-glow"></div>
<div class="od-rings"></div>
<div class="od-floor"></div>
<div class="od-scene">
<!-- Folha PGRSS (fundo) -->
<div class="od-obj od-sheet od-sheet-b">
<div class="od-shh"><span class="od-shl"><b>CA</b></span><span class="od-shn">Clínica Aurora</span><span class="od-shc">PGRSS</span></div>
<p class="od-shk">PLANO</p>
<p class="od-sht">Resíduos</p>
<span class="od-l od-w95"></span><span class="od-l od-w88"></span><span class="od-l od-w70"></span>
<div class="od-shbox"></div>
</div>
<!-- Folha POP (frente) -->
<div class="od-obj od-sheet od-sheet-a">
<div class="od-shh"><span class="od-shl"><b>CA</b></span><span class="od-shn">Clínica Aurora</span><span class="od-shc">POP</span></div>
<p class="od-shk">PROCEDIMENTO OPERACIONAL PADRÃO</p>
<p class="od-sht">Esterilização</p>
<span class="od-l od-w95"></span><span class="od-l od-w80"></span><span class="od-l od-w88"></span><span class="od-l od-w60"></span>
<div class="od-shbox"></div>
</div>
<!-- Pasta documental -->
<div class="od-obj od-pasta">
<div class="od-pasta-tabs"><span>POPs</span><span>Planos</span><span>Formulários</span></div>
<div class="od-pasta-paper"></div>
<div class="od-pasta-cover">
<span class="od-rivet" style="top:22%"></span><span class="od-rivet" style="top:74%"></span>
<div class="od-pasta-txt">
<p class="od-pk">PASTA<br/>DOCUMENTAL</p>
<p class="od-pn">Clínica<br/>Aurora</p>
<p class="od-ps">Odontologia</p>
<span class="od-pr"></span>
<p class="od-pi">POPs · Planos<br/>Formulários · Guia</p>
</div>
<p class="od-pf">GESTÃO DOCUMENTAL</p>
<span class="od-sheen"></span>
</div>
</div>
<!-- Tablet com a plataforma -->
<div class="od-obj od-tablet">
<div class="od-screen">
<aside class="od-side">
<div class="od-sbrand"><i></i><span>odontoemdia</span></div>
<div class="od-snav">
<span class="od-sn"><i></i>Painel</span>
<span class="od-sn is-on"><i></i>Biblioteca</span>
<span class="od-sn"><i></i>Pendências</span>
<span class="od-sn"><i></i>Autoavaliação</span>
</div>
<div class="od-sfoot"><b>CA</b><span></span></div>
</aside>
<div class="od-main">
<!-- Tela 1: Biblioteca -->
<section class="od-scr od-scr-lib">
<div class="od-head">
<div><p class="od-kick">Biblioteca</p><p class="od-h3">Materiais de referência</p></div>
<span class="od-chip">30 materiais</span>
</div>
<div class="od-cats">
<span class="od-cat is-on">Todos</span>
<span class="od-cat">POPs<b>18</b></span>
<span class="od-cat">Planos<b>7</b></span>
<span class="od-cat">SDBPF<b>2</b></span>
<span class="od-cat">Formulários<b>2</b></span>
<span class="od-cat">Guia<b>1</b></span>
</div>
<div class="od-grid">
<div class="od-doc od-doc-t"><span class="od-dic"></span><b>POP · Esterilização</b><span class="od-tag">POP</span><span class="od-tap od-tap-1"></span></div>
<div class="od-doc"><span class="od-dic"></span><b>PGRSS</b><span class="od-tag">PLANO</span></div>
<div class="od-doc"><span class="od-dic"></span><b>POP · Higienização</b><span class="od-tag">POP</span></div>
<div class="od-doc"><span class="od-dic"></span><b>Plano de manutenção</b><span class="od-tag">PLANO</span></div>
<div class="od-doc"><span class="od-dic"></span><b>Manual-mestre</b><span class="od-tag">SDBPF</span></div>
<div class="od-doc"><span class="od-dic"></span><b>Termo de ciência da equipe</b><span class="od-tag">FORMULÁRIO</span></div>
</div>
</section>
<!-- Tela 2: Editor -->
<section class="od-scr od-scr-ed">
<div class="od-edbar">
<span class="od-back"><svg fill="none" viewbox="0 0 16 16"><path d="M10 3.5 5.5 8l4.5 4.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg></span>
<div class="od-edt"><p class="od-kick">Editor</p><p class="od-h3">POP · Esterilização</p></div>
<div class="od-edact">
<span class="od-chip od-ver"><span class="od-v3">Versão 3</span><span class="od-v4">Versão 4</span></span>
<span class="od-chip od-chip-o">DOCX</span>
<span class="od-chip od-chip-o">PDF</span>
</div>
</div>
<div class="od-edbody">
<div class="od-fields">
<div class="od-fld od-fld-t">
<span class="od-fl">Nome da clínica</span>
<span class="od-in od-in-t"><span class="od-typed">Clínica Aurora</span><span class="od-caret"><i></i></span><span class="od-tap od-tap-2"></span></span>
</div>
<div class="od-fld"><span class="od-flb"></span><span class="od-in"><span class="od-ph"></span></span></div>
<div class="od-fld"><span class="od-flb"></span><span class="od-in"><span class="od-ph" style="width:42%"></span></span></div>
<div class="od-note"><i></i><div style="flex:1"><span style="width:90%"></span><span style="width:60%;margin-top:.4em"></span></div></div>
</div>
<div class="od-page">
<div class="od-pgh">
<span class="od-pglogo"><span class="od-a"></span><span class="od-b"><b>CA</b></span></span>
<span class="od-pgn"><span class="od-pgph"></span><span class="od-pgreal">Clínica Aurora</span></span>
</div>
<p class="od-pgk">PROCEDIMENTO OPERACIONAL PADRÃO</p>
<p class="od-pgt">Esterilização</p>
<span class="od-l od-w95"></span><span class="od-l od-w88"></span><span class="od-l od-w70"></span>
<span class="od-l od-w95"></span><span class="od-l od-w45"></span>
<div class="od-pgtab"></div>
<!-- Efeito Raio-X ilustrativo aplicado à minuta, sem avaliação jurídica automática -->
<div class="od-ray-sweep" aria-hidden="true"></div>
</div>
</div>
</section>
<div class="od-toast"><i></i>Versão salva</div>
<!-- Etapa: botão real do editor e confirmação ilustrativa de clique -->
<div class="od-ray-trigger" aria-hidden="true"><span class="od-ray-trigger-icon">⌕</span><span>Conferir minha minuta</span><span class="od-ray-trigger-arrow">›</span><i class="od-ray-touch"></i></div>
<div class="od-ray-scanning" aria-hidden="true"><span class="od-ray-scanning-dot"></span> Conferindo estrutura e campos...</div>
<!-- Resultado inspirado no módulo real de conferência local; RT continua responsável -->
<div class="od-ray-result" aria-hidden="true">
  <div class="od-ray-top"><span class="od-ray-mark">⌕</span><div><span class="od-ray-kicker">RAIO-X DOCUMENTAL</span><strong>Conferência da minuta</strong></div></div>
  <div class="od-ray-result-line"><span class="od-ray-symbol">≡</span><div><strong>Campos e estrutura</strong><small>Pontos a conferir na minuta</small></div></div>
  <div class="od-ray-result-line"><span class="od-ray-symbol">↗</span><div><strong>Referências normativas</strong><small>RDC Anvisa nº 1.002/2025</small></div></div>
  <div class="od-ray-result-line"><span class="od-ray-symbol od-ray-warn">!</span><div><strong>Revisão pelo RT</strong><small>Necessária antes do uso</small></div></div>
  <p class="od-ray-disclaimer">Conferência orientativa · sem certificação sanitária</p>
</div>
</div>
</div>
</div>
<!-- Card de acompanhamento -->
<div class="od-obj od-pend">
<div class="od-pend-in">
<div class="od-ph-row">
<span class="od-pend-k">ACOMPANHAMENTO</span>
<span class="od-pend-c"><span class="od-num"><span class="od-n11">11</span><span class="od-n12">12</span></span> de 17 frentes</span>
</div>
<div class="od-bar"><span class="od-fill"></span></div>
<ul class="od-pl">
<li class="od-done"><span class="od-ck"></span><span class="od-lb">PGRSS</span><span class="od-who"><b>AL</b></span></li>
<li class="od-it"><span class="od-ck"></span><span class="od-lb">POP de esterilização</span><span class="od-who"><b>MR</b></span></li>
<li><span class="od-ck"></span><span class="od-lb">Revisão pelo RT</span><span class="od-due">PENDENTE</span></li>
</ul>
</div>
</div>
</div>
</div>
</div>
<button aria-label="Pausar animação" aria-pressed="false" class="od-toggle" id="odToggle" type="button">
<svg aria-hidden="true" class="od-ic-pause" viewbox="0 0 12 12"><rect fill="currentColor" height="9" rx=".8" width="2.6" x="2" y="1.5"></rect><rect fill="currentColor" height="9" rx=".8" width="2.6" x="7.4" y="1.5"></rect></svg>
<svg aria-hidden="true" class="od-ic-play" viewbox="0 0 12 12"><path d="M3 1.8v8.4c0 .5.5.8.9.5l6.4-4.2a.6.6 0 0 0 0-1L3.9 1.3c-.4-.3-.9 0-.9.5Z" fill="currentColor"></path></svg>
</button>
<p class="od-motion-caption">Prévia ilustrativa do produto</p>
</div>
<?php endif; ?>
</div>
</div></section>
<section class="od-pasta-banner" aria-labelledby="od-pasta-banner-title">
  <div class="od-pasta-banner-content">
    <span class="od-pasta-banner-eyebrow">30 MODELOS + EDITOR ONLINE</span>
    <h2 id="od-pasta-banner-title">A pasta documental da sua clínica <em>não precisa começar do zero.</em></h2>
    <p>Personalize os documentos, revise com o responsável técnico e organize sua pasta A4 para imprimir.</p>
  </div>
</section>
<section class="space od-compare-v1" id="comparativo-rdc" aria-labelledby="od-compare-title"><div class="wrap">
<div class="section-heading centered"><span class="sec-label">COMPARE A ENTREGA</span><h2 id="od-compare-title">Antes de comprar seu kit RDC, <em>entenda a diferença.</em></h2><p>Receber modelos separados exige que você cuide da edição e da organização. No Odonto em Dia, essas etapas ficam reunidas na mesma plataforma.</p></div>
<div class="od-compare-shell"><table class="od-compare-table"><thead><tr><th scope="col">O que você recebe</th><th scope="col">Kits de arquivos avulsos</th><th scope="col">Odonto em Dia</th></tr></thead><tbody>
<tr><th scope="row">Documentos editáveis</th><td><span class="od-compare-neutral" aria-label="Sim">✓</span></td><td><span class="od-compare-check" style="--od-delay:0ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Editor em uma plataforma integrada</th><td><span class="od-compare-no" aria-label="Não incluído">−</span></td><td><span class="od-compare-check" style="--od-delay:85ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Preenchimento guiado com dados da clínica</th><td><span class="od-compare-no" aria-label="Não incluído">−</span></td><td><span class="od-compare-check" style="--od-delay:170ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Histórico de versões</th><td><span class="od-compare-no" aria-label="Não incluído">−</span></td><td><span class="od-compare-check" style="--od-delay:255ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Trilha de implementação</th><td><span class="od-compare-no" aria-label="Não incluído">−</span></td><td><span class="od-compare-check" style="--od-delay:340ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Raio-X com análise automática e referências normativas</th><td><span class="od-compare-no" aria-label="Não incluído">−</span></td><td><span class="od-compare-check" style="--od-delay:425ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Montagem integrada da pasta A4</th><td><span class="od-compare-no" aria-label="Não incluído">−</span></td><td><span class="od-compare-check" style="--od-delay:510ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Videoaula passo a passo</th><td><span class="od-compare-varies">Varia</span></td><td><span class="od-compare-check" style="--od-delay:595ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
</tbody></table></div><p class="od-compare-note">Comparação com kits que entregam apenas arquivos avulsos. As funcionalidades de outras soluções podem variar.</p>
<div class="od-compare-ray"><span class="od-ray-symbol"><?=si('search')?></span><div><span class="sec-label">RAIO-X DOCUMENTAL INTEGRADO</span><h3>Saiba o que precisa revisar antes de imprimir.</h3><p>O Raio-X realiza uma checagem automática do preenchimento e dos dados declarados, identifica possíveis pendências e apresenta as referências normativas relacionadas à RDC 1.002. Tudo dentro da plataforma, para orientar a revisão do responsável técnico.</p><small>Não substitui a revisão técnica nem certifica a conformidade sanitária.</small></div></div>
<div class="od-compare-cta"><a class="btn btn-large" href="?page=checkout">QUERO ORGANIZAR MEU CONSULTÓRIO <?=si('arrow')?></a></div>
</div></section>
<section class="kit-clarity" aria-label="Entenda exatamente o produto"><div class="wrap"><div class="kit-clarity-head"><span class="sec-label">Trilha Documental Guiada</span><h2>Saiba por onde começar. <em>Prepare e acompanhe cada etapa.</em></h2><p>Uma sequência de uso com autoavaliação, modelos editáveis e acompanhamento. Prepare os documentos na plataforma, consulte as referências oficiais e reúna uma pasta A4 organizada para imprimir após a revisão do responsável técnico.</p></div><div class="kit-clarity-grid">
<article class="kit-clarity-card"><div class="kit-clarity-icon"><?=si('book')?></div><div><h3>1. Veja por onde começar</h3><p>Faça a <strong>autoavaliação inicial de 15 pontos</strong> e siga a trilha de primeiros passos para organizar a documentação da clínica.</p></div></article>
<article class="kit-clarity-card"><div class="kit-clarity-icon"><?=si('file')?></div><div><h3>2. Edite dentro da plataforma</h3><p>Escolha entre <strong>30 materiais de referência</strong>, preencha os dados guiados e salve versões para revisão técnica.</p></div></article>
<article class="kit-clarity-card"><div class="kit-clarity-icon"><?=si('progress')?></div><div><h3>3. Revise e prepare para imprimir</h3><p>Acompanhe pendências, consulte fontes oficiais e monte uma <strong>pasta A4 com capa, índice e divisórias</strong>. A aprovação técnica é feita pelo RT.</p></div></article>
</div><p class="kit-clarity-note">Os modelos e versões ficam organizados no ambiente da clínica.</p></div></section>
<section class="facts"><div class="wrap facts-grid"><div><b>30</b><span>materiais na biblioteca</span></div><div><b>18</b><span>minutas de POPs</span></div><div><b>17</b><span>frentes de acompanhamento</span></div><div><b>15</b><span>verificações iniciais</span></div></div></section>

<section class="space deliver" id="entrega"><div class="wrap"><div class="section-heading centered"><span class="sec-label">O que você recebe</span><h2>Edite, salve e prepare para imprimir. <em>Tudo na plataforma.</em></h2><p>A biblioteca guarda os materiais e o editor registra suas versões. Você pode voltar ao trabalho quando quiser e acompanhar as pendências. Os modelos precisam de adaptação e revisão pelo responsável técnico.</p></div><div class="deliver-grid"><article class="deliver-highlight"><span class="mini-label"><?=si('monitor')?> INCLUÍDO NO KIT DE R$ 67</span><h3>Seu editor e sua pasta documental A4</h3><p>Prepare minutas no editor, salve versões e reúna documentos em uma pasta com capa personalizada, índice e divisórias, pronta para a etapa de revisão e impressão.</p><div class="deliver-highlight-list"><span><?=si('check')?> Onboarding guiado em três etapas</span><span><?=si('check')?> 17 frentes de acompanhamento</span><span><?=si('check')?> Responsáveis, prazos e observações</span><span><?=si('check')?> Autoavaliação inicial com 15 verificações</span><span><?=si('check')?> Pasta A4 para impressão, com capa, índice e divisórias</span></div><a href="?page=amostra" class="inline-link">Ver uma amostra real de minuta <?=si('arrow')?></a></article><div class="deliver-side"><article><span class="small-icon"><?=si('file')?></span><div><strong>18 POPs</strong><p>Minutas de rotinas operacionais, incluindo higienização, processamento de produtos, resíduos e segurança.</p></div></article><article><span class="small-icon"><?=si('clipboard')?></span><div><strong>7 planos estruturados</strong><p>Modelos para organizar PSP, PP-IRAS, PGRSS, PGTS, água, educação permanente e manutenção.</p></div></article><article><span class="small-icon"><?=si('book')?></span><div><strong>2 materiais de SDBPF</strong><p>Mapa dos itens do artigo 113 e estrutura de manual-mestre para preenchimento.</p></div></article><article><span class="small-icon"><?=si('list')?></span><div><strong>2 materiais de formulários e 1 guia</strong><p>Controles, termo de ciência da equipe e roteiro inicial de implantação.</p></div></article></div></div><p class="disclosure">Os materiais podem ser consultados e personalizados na plataforma, com versões salvas, exportação para Word (DOCX) e opção de impressão em PDF. A revisão e aprovação pelo responsável técnico não estão incluídas.</p></div></section>
<section class="space pack-gallery" aria-label="O que o kit entrega na plataforma">
  <div class="wrap">
    <div class="section-heading centered">
      <span class="sec-label">Materiais organizados em um só lugar</span>
      <h2>Veja como funciona e <em>o que você recebe.</em></h2>
      <p>Uma visão prática do sistema e dos materiais disponíveis no seu acesso.</p>
    </div>
    <div class="pack-gallery-layout">
      <figure class="pack-gallery-card">
        <img src="assets/como-funciona.webp" width="980" height="980" loading="lazy" decoding="async" alt="Fluxo ilustrado: cadastro, personalização dos documentos e acompanhamento">
        <figcaption><strong>Passo a passo guiado</strong><span>Cadastre o consultório, personalize modelos e acompanhe pendências.</span></figcaption>
      </figure>
      <figure class="pack-gallery-card">
        <img src="assets/materiais-plataforma.webp" width="980" height="980" loading="lazy" decoding="async" alt="Pastas e materiais digitais organizados na biblioteca Odonto em Dia">
        <figcaption><strong>Biblioteca de 30 materiais</strong><span>POPs, planos, formulários, SDBPF e guia em uma biblioteca online.</span></figcaption>
      </figure>
    </div>
    <p class="pack-gallery-note">Mockups ilustrativos. Documentos são minutas para adaptação e revisão do responsável técnico.</p>
  </div>
</section>
<section class="space normative" id="base-legal"><div class="wrap"><div class="section-heading split"><div><span class="sec-label">Legislação sanitária odontológica</span><h2>RDC 1.002/2025: <em>consulte a norma e organize suas rotinas.</em></h2></div><p>A plataforma usa documentos de referência para apoiar a organização. Não é um produto da Anvisa nem possui certificação ou chancela de órgãos públicos.</p></div><div class="norm-grid"><a href="https://anvisalegis.datalegis.net/action/ActionDatalegis.php?acao=abrirTextoAto&amp;cod_menu=8499&amp;cod_modulo=293&amp;link=S&amp;numeroAto=00001002&amp;orgao=RDC%2FDC%2FANVISA%2FMS&amp;seqAto=000&amp;tipo=RDC&amp;valorAno=2025" target="_blank" rel="noopener noreferrer" class="norm-card"><span class="icon-box"><?=si('file')?></span><strong>RDC Anvisa 1.002/2025</strong><small>Boas práticas de funcionamento dos serviços odontológicos</small><span class="norm-foot">Consultar texto da norma <?=si('arrow')?></span></a><a href="https://www.gov.br/anvisa/pt-br/assuntos/servicosdesaude/projeto-de-melhoria-do-processo-de-inspecao-sanitaria-em-servicos-de-saude-e-de-interesse-para-a-saude/harmonizacao-de-roteiros-objetivos-de-inspecao-roi/confira-os-materiais-disponibilizados-roi-planilhas-sintese-e-links-de-limesurvey" target="_blank" rel="noopener noreferrer" class="norm-card"><span class="icon-box"><?=si('clipboard')?></span><strong>Roteiro de Inspeção Odontológica</strong><small>Referência pública da Anvisa, versão 1.2, agosto/2026</small><span class="norm-foot">Consultar material oficial <?=si('arrow')?></span></a><div class="norm-note"><?=si('shield')?><span><b>Importante:</b> “Alinhado à norma” não significa “certificado pela Anvisa”. A implementação e a avaliação da conformidade são atividades distintas da entrega de modelos.</span></div></div></div></section>
<section class="space od-rdc-editorial" id="orientacao-rdc" aria-labelledby="od-rdc-title">
  <div class="wrap">
    <div class="od-rdc-heading">
      <div class="od-rdc-heading-copy">
        <span class="sec-label">RDC Anvisa nº 1.002/2025 · Organização documental</span>
        <h2 id="od-rdc-title">Se pedirem os documentos da clínica hoje, <em>o que você já consegue apresentar?</em></h2>
        <p>POPs, registros, planos e responsabilidades precisam refletir a rotina real do consultório. A trilha do Odonto em Dia ajuda a localizar modelos, preparar minutas e acompanhar pontos que ainda precisam de atenção.</p>
      </div>
      <div class="od-rdc-heading-aside">
        <span class="od-rdc-aside-icon"><?=si('list')?></span>
        <strong>Comece pelo que precisa conferir.</strong>
        <p>Organize os materiais antes da revisão do responsável técnico.</p>
      </div>
    </div>
    <p class="od-rdc-mobile-hint">Deslize para conhecer os 5 assuntos <?=si('arrow')?></p>
    <div class="od-rdc-card-grid" aria-label="Assuntos para conferir na documentação">
      <article class="od-rdc-card">
        <div class="od-rdc-card-icon"><?=si('file')?></div>
        <span class="od-rdc-card-number">01</span>
        <h3>Documentos do estabelecimento</h3>
        <p>Confira dados cadastrais, documentação do serviço e situação da licença sanitária, conforme o caso.</p>
      </article>
      <article class="od-rdc-card">
        <div class="od-rdc-card-icon"><?=si('clipboard')?></div>
        <span class="od-rdc-card-number">02</span>
        <h3>POPs e biossegurança</h3>
        <p>Prepare procedimentos escritos coerentes com as rotinas e os riscos da sua equipe.</p>
      </article>
      <article class="od-rdc-card">
        <div class="od-rdc-card-icon"><?=si('list')?></div>
        <span class="od-rdc-card-number">03</span>
        <h3>Registros das rotinas</h3>
        <p>Organize evidências de esterilização, limpeza e manutenção das atividades realizadas.</p>
      </article>
      <article class="od-rdc-card">
        <div class="od-rdc-card-icon"><?=si('shield')?></div>
        <span class="od-rdc-card-number">04</span>
        <h3>Resíduos e PGRSS</h3>
        <p>Reúna o plano e os registros relacionados ao gerenciamento de resíduos do serviço.</p>
      </article>
      <article class="od-rdc-card">
        <div class="od-rdc-card-icon"><?=si('user')?></div>
        <span class="od-rdc-card-number">05</span>
        <h3>Revisão do responsável técnico</h3>
        <p>Identifique minutas ainda pendentes de conferência, validação profissional e formalização.</p>
      </article>
    </div>
    <div class="od-rdc-checklist">
      <div class="od-rdc-checklist-title">
        <span class="od-rdc-checklist-icon"><?=si('clipboard')?></span>
        <div>
          <span class="sec-label">Roteiro inicial</span>
          <h3>Por onde começar a organização?</h3>
          <p>Exemplos de frentes documentais a avaliar. A aplicabilidade depende dos serviços prestados e das normas pertinentes.</p>
        </div>
      </div>
      <ul class="od-rdc-checklist-items" aria-label="Exemplos de frentes a conferir">
        <li><?=si('check')?> Dados e licença do estabelecimento</li>
        <li><?=si('check')?> POPs utilizados pela equipe</li>
        <li><?=si('check')?> Registros de esterilização</li>
        <li><?=si('check')?> PGRSS e resíduos</li>
        <li><?=si('check')?> Limpeza e manutenção</li>
        <li><?=si('check')?> Revisão técnica das minutas</li>
      </ul>
      <div class="od-rdc-checklist-action">
        <a class="btn btn-large" href="#oferta">Conhecer a trilha guiada <?=si('arrow')?></a>
        <span>Na plataforma, você acompanha documentos e pendências no mesmo acesso.</span>
      </div>
    </div>
    <p class="od-rdc-technical-note"><?=si('shield')?> A plataforma organiza modelos e permite conferência de preenchimento. Não emite licença, certificado ou parecer de conformidade. A aplicação das normas e a revisão dos documentos dependem do responsável técnico e da realidade da clínica.</p>
  </div>
</section>

<section class="od-showcase space" aria-labelledby="od-showcase-heading">
  <div class="wrap">
    <div class="od-showcase-heading">
      <span class="sec-label">Do editor online à pasta impressa</span>
      <h2 id="od-showcase-heading">Sua documentação organizada para <em>sair da tela e fazer parte da rotina.</em></h2>
      <p>Uma plataforma para preparar os documentos da clínica, acompanhar o que falta e reunir as versões para revisão técnica e impressão.</p>
    </div>
    <div class="od-showcase-layout">
      <figure class="od-showcase-media">
        <div class="od-showcase-photo">
          <img src="assets/odonto-clinica-plataforma-pasta-editorial.webp?v=1" width="1672" height="941" loading="lazy" decoding="async" alt="Cena ilustrativa: dentista satisfeito em consultório moderno, tablet com biblioteca documental e pasta A4 impressa em verde institucional.">
          <span class="od-showcase-photo-tag"><?=si('check')?> Plataforma + pasta A4</span>
        </div>
        <figcaption>Composição publicitária ilustrativa, não uma captura real da tela. Produto 100% digital: a impressão é feita pelo usuário. Os documentos requerem revisão do RT.</figcaption>
      </figure>
      <div class="od-showcase-story">
        <article class="od-showcase-step">
          <span class="od-showcase-step-label"><b>01</b> Prepare no editor</span>
          <h3>Personalize sem começar tudo do zero.</h3>
          <p>Escolha entre 30 materiais de referência, preencha os dados da clínica e adapte as minutas às rotinas que realmente são executadas.</p>
          <span class="od-showcase-step-foot"><?=si('file')?> Biblioteca e versões salvas</span>
        </article>
        <article class="od-showcase-step">
          <span class="od-showcase-step-label"><b>02</b> Confira o que falta</span>
          <h3>Tenha clareza antes da revisão técnica.</h3>
          <p>Acompanhe pendências, consulte referências normativas relacionadas e use a conferência de preenchimento para localizar pontos que precisam de atenção.</p>
          <span class="od-showcase-step-foot"><?=si('clipboard')?> Trilha guiada e acompanhamento</span>
        </article>
        <article class="od-showcase-step">
          <span class="od-showcase-step-label"><b>03</b> Monte a pasta A4</span>
          <h3>Prepare a versão para impressão.</h3>
          <p>Reúna os modelos selecionados com capa, índice e divisórias. Depois da revisão e formalização pertinentes, imprima ou salve o conjunto em PDF.</p>
          <span class="od-showcase-step-foot"><?=si('book')?> Pasta digital pronta para montar</span>
        </article>
        <div class="od-showcase-end">
          <strong>Tudo isso dentro da plataforma Odonto em Dia.</strong>
          <p>Sem envio de pasta física. A revisão e a aplicação das normas são de responsabilidade da clínica e de seu RT.</p>
          <a class="btn btn-large" href="#oferta">Conhecer a plataforma por R$ 67 <?=si('arrow')?></a>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="space" id="bonus-minisite" aria-labelledby="bonus-minisite-title"><div class="wrap"><div class="deliver-grid" style="align-items:center;background:#f4f9f6;border:1px solid #d8e8df;border-radius:24px;padding:clamp(20px,4vw,48px);gap:clamp(22px,4vw,48px)"><div><span class="sec-label">BÔNUS DO KIT RDC</span><h2 id="bonus-minisite-title" style="margin:12px 0 16px">Ganhe também um mini site <em>para sua clínica.</em></h2><p style="color:#54736b;line-height:1.7;max-width:490px">Apresente seus tratamentos, especialidades e informações de atendimento em uma página profissional, com localização e botão de contato pelo WhatsApp.</p><ul style="list-style:none;padding:0;margin:22px 0;display:grid;gap:10px;color:#214d43;font-weight:700"><li>✓ Visual profissional adaptado ao celular</li><li>✓ Identidade visual e galeria personalizáveis</li><li>✓ Contato direto com novos pacientes</li></ul><p style="font-size:13px;color:#54736b;line-height:1.6">Acesse o editor de mini sites do Odonto Negócios pela área de membros do Kit RDC.</p><a href="?page=checkout" class="btn btn-large" style="margin-top:16px">QUERO O KIT COM O BÔNUS <?=si('arrow')?></a></div><figure style="margin:0;min-width:0"><img src="/assets/minisite-preview.webp" alt="Prévia ilustrativa do modelo de mini site odontológico do Odonto Negócios" loading="lazy" decoding="async" style="display:block;width:100%;height:auto;border-radius:14px"><figcaption style="text-align:center;font-size:11px;color:#54736b;margin-top:10px">Modelo ilustrativo. Personalize com os dados da sua clínica.</figcaption></figure></div></div></section>
<section class="offer-section" id="oferta"><div class="wrap"><div class="offer-layout"><div class="offer-copy"><span class="sec-label light-label">Sua área de trabalho documental</span><h2>Organize os documentos do seu consultório por R$ 67.</h2><p>Tenha seus documentos organizados em uma plataforma própria. Personalize os modelos, acompanhe as pendências e prepare sua pasta documental para impressão.</p>
<div class="od-preparation-seal" role="note" aria-label="Preparação documental orientada pela RDC Anvisa 1.002 de 2025">
  <img src="assets/selo-preparacao-documental.svg?v=1" width="106" height="125" alt="Distintivo Odonto em Dia: Preparação documental, referência RDC 1.002/2025" loading="lazy" decoding="async">
  <div class="od-preparation-seal-copy">
    <span>REFERÊNCIA NORMATIVA</span>
    <strong>Prepare os documentos da clínica com uma trilha guiada.</strong>
    <p>Modelos e conferência de preenchimento com referências à RDC Anvisa nº 1.002/2025. A revisão e a implementação cabem ao responsável técnico.</p>
    <small>Distintivo da plataforma, não é certificado de regularidade sanitária.</small>
  </div>
</div><ul><li><?=si('check')?> 30 materiais de referência</li><li><?=si('check')?> Editor online e videoaulas passo a passo</li><li><?=si('check')?> Pasta A4 premium com sua identidade visual, pronta para imprimir após revisão</li><li><?=si('check')?> Bônus: mini site profissional para sua clínica</li><li><?=si('check')?> Pagamento único, sem mensalidade</li></ul></div><div class="pricing"><div class="pricing-top"><span>ODONTO EM DIA</span><span class="price-label">KIT PRINCIPAL</span></div><div class="price-main"><small>R$</small> 67<sup>,00</sup></div><p>Pagamento único · sem mensalidade.</p><a class="btn btn-large btn-block" href="?page=checkout">QUERO ORGANIZAR MEU CONSULTÓRIO <?=si('arrow')?></a><div class="pricing-note"><?=si('lock')?> Pagamento seguro pelo Mercado Pago. Acesso após confirmação.</div></div></div></div></section>
<section class="space faq" id="duvidas"><div class="wrap"><div class="section-heading centered"><span class="sec-label">Perguntas frequentes</span><h2>O que saber antes de usar.</h2></div><div class="faq-list"><details><summary>O kit deixa minha clínica regularizada automaticamente?</summary><p>Não. Ele auxilia na organização documental. O responsável técnico deve adaptar, aprovar e implementar os documentos aplicáveis, e a situação do estabelecimento depende da realidade do serviço e das autoridades competentes.</p></details><details><summary>Os documentos já vêm assinados ou certificados?</summary><p>Não. São minutas de referência, não documentos homologados ou certificados oficiais. Não emitimos alvarás, certificações nem laudos.</p></details><details><summary>Os documentos ficam prontos para impressão?</summary><p>Sim. Na plataforma, você seleciona os modelos e monta uma pasta A4 com capa personalizada, índice, divisórias e espaços para assinatura. A prévia abre no navegador, onde você pode imprimir ou salvar como PDF. Os modelos precisam ser adaptados, conferidos e aprovados pelo responsável técnico antes do uso oficial. A plataforma não faz essa aprovação automaticamente.</p></details><details><summary>Quantos materiais estão incluídos?</summary><p>30 materiais na biblioteca: 18 minutas de POPs, 7 roteiros de planos, 2 documentos de SDBPF, 2 materiais de formulários e 1 guia inicial. Também há 17 frentes de acompanhamento no painel e 15 verificações iniciais.</p></details><details><summary>É só uma área de membros com arquivos para baixar?</summary><p>Não. Você acessa uma biblioteca organizada, preenche campos guiados e trabalha nas minutas dentro da plataforma. O sistema registra versões e permite acompanhar pendências. Os documentos continuam sendo modelos de referência que exigem revisão técnica.</p></details><details><summary>Preciso instalar algum programa?</summary><p>Não. O kit fica organizado numa plataforma online que abre no navegador, inclusive no celular. Você abre os modelos, preenche informações guiadas, ajusta o texto quando necessário e salva novas versões. A biblioteca e o acompanhamento ficam no mesmo ambiente.</p></details><details><summary>O valor de R$ 67 inclui a Autoinspeção 360 completa?</summary><p>Não. O kit inclui a autoavaliação inicial com 15 pontos. A Autoinspeção 360 ampliada é um módulo complementar opcional, com 45 verificações e relatório de acompanhamento interno. Não é uma inspeção sanitária oficial.</p></details><details><summary>Já posso pagar e receber meu acesso?</summary><p><?=od_mp_ready()?'Sim. Você confere o valor do kit e do adicional opcional antes de seguir para o Mercado Pago. O acesso é liberado após a confirmação do pagamento.':'A etapa de pagamento está em configuração no momento. O checkout mostrará quando estiver disponível, sem realizar cobranças enquanto estiver inativo.'?></p></details></div></div></section>
</main>
<footer class="site-footer"><div class="wrap footer-flex"><div><a href="?page=inicio" class="footer-brand"><img class="footer-mark" src="assets/favicon.svg?v=9" width="26" height="26" alt=""> odonto<span>emdia</span></a><p>Ferramenta auxiliar de organização documental odontológica.<br>Sem vínculo, endosso ou certificação da Anvisa, CRO ou órgãos fiscalizadores.</p><p>Já é cliente? O suporte está disponível na sua área de membros.</p></div><div class="footer-links"><a href="#entrega">Ver materiais</a><a href="?page=entrar">Entrar</a><a href="mailto:contato@odontonegocios.com">Contato: contato@odontonegocios.com</a><a href="#base-legal">Base normativa</a><a href="?page=termos">Termos de uso</a><a href="?page=politica-privacidade">Privacidade</a><span>© 2026 Odonto em Dia</span></div></div></footer>
<div class="mobile-sticky"><span><small>Pagamento único</small><b>R$ 67</b></span><a href="?page=checkout" class="btn">QUERO ACESSAR A PLATAFORMA <?=si('arrow')?></a></div>
<script src="assets/hero-motion-v1.js?v=20261109-ray1" defer></script>
<script>(function(){var s=document.getElementById('comparativo-rdc');if(!s||!('IntersectionObserver' in window))return;var o=new IntersectionObserver(function(entries){if(entries.some(function(e){return e.isIntersecting})){s.classList.add('od-compare-active');o.disconnect()}},{threshold:0.12});o.observe(s)})();</script>
</body>
</html>