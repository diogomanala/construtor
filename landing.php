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
<link rel="stylesheet" href="assets/hero-mobile-v2.css?v=20261108b">
<link rel="stylesheet" href="assets/faixa-novidades.css?v=1">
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

/* Hero estático: benefícios antes do CTA, sem mídia em reprodução automática. */
.hero.od-hero-static .hero-layout{gap:clamp(24px,4vw,55px)}
.hero.od-hero-static .hero-copy>p:not(.tiny){margin-bottom:0}
.hero.od-hero-static .od-rdc-benefits{margin:18px 0 22px;gap:9px}
.hero.od-hero-static .od-rdc-benefits span{font-size:14px;color:#254c43;font-weight:650}
.hero.od-hero-static .hero-buttons{margin:0}
.hero.od-hero-static .od-hero-primary{min-height:54px;text-align:center}
.od-hero-price{font-size:13px;color:#536c6b;margin-top:10px;line-height:1.5}
.od-hero-price strong{color:#0c705f}
.od-hero-preview{margin:0;background:#fff;border:1px solid #d8e8df;border-radius:18px;overflow:hidden;box-shadow:0 18px 45px -35px #16443499}
.od-hero-preview img{display:block;width:100%;height:auto}
.od-hero-watch{display:flex;align-items:center;justify-content:center;gap:10px;padding:14px 12px;color:#0c705f;text-decoration:none;font-size:14px;font-weight:750;border-top:1px solid #e0ebe6}
.od-hero-watch .icon{width:16px;height:16px}
.od-hero-play{display:grid;place-items:center;width:30px;height:30px;border-radius:50%;background:#e4f3e9;font-size:12px}
.od-hero-preview figcaption{font-size:11px;color:#647b75;text-align:center;padding:0 12px 12px}
.od-demo-video{width:100%;max-width:860px;margin:auto;border-radius:18px;overflow:hidden;background:#eef3ef;border:1px solid #d8e8df;aspect-ratio:16/9}
.od-demo-video video{display:block;width:100%;height:100%;object-fit:contain}
#demonstracao{scroll-margin-top:85px}
@media(max-width:820px){
 .hero.od-hero-static{padding:26px 0 34px}
 .hero.od-hero-static .hero-layout{gap:0}
 .hero.od-hero-static .hero-copy h1{font-size:clamp(30px,7.5vw,39px);margin-bottom:12px;line-height:1.1}
 .hero.od-hero-static .hero-copy>p:not(.tiny){font-size:14px;line-height:1.5;margin:0}
 .hero.od-hero-static .od-rdc-benefits{order:4;margin:15px 0 18px;gap:7px}
 .hero.od-hero-static .od-rdc-benefits span{font-size:12px}
 .hero.od-hero-static .hero-buttons>.od-hero-primary{order:5;width:100%;min-height:54px;padding:13px 12px;font-size:14px}
 .hero.od-hero-static .od-hero-price{order:6;text-align:center;margin:9px 0 0}
 .hero.od-hero-static .hero-media{order:7;margin:18px auto 0}
 .hero.od-hero-static .hero-copy>p.tiny{order:8;margin:12px 0 0}
}

/* Hero: interface ilustrativa fiel ao fluxo documental, sem vídeo ou links. */
.od-hero-product{margin:0;container-type:inline-size;width:100%}
.od-product-scene{position:relative;isolation:isolate;aspect-ratio:1.16;overflow:hidden;border-radius:24px;background:radial-gradient(ellipse at 70% 30%,#f9fffc 0,#e6f2ed 48%,#c5ddd4 100%);border:1px solid #d5e5de;box-shadow:0 22px 48px -30px #16443455}
.od-product-halo{position:absolute;inset:10% 8% 7%;background:radial-gradient(ellipse,#88c6b43b,transparent 66%);filter:blur(8px);pointer-events:none}
.od-product-device{position:absolute;left:4%;top:13%;width:89%;filter:drop-shadow(0 15px 12px #163c3740);transform:perspective(850px) rotateY(-5deg) rotateX(2deg)}
.od-product-screen{padding:1.7%;border:1px solid #879a96;border-radius:3% 3% 1.3% 1.3%;background:linear-gradient(130deg,#6d7d7c,#132728 28%,#223b3b 80%,#8b9c99);overflow:hidden}
.od-product-browser{display:flex;align-items:center;gap:1cqw;height:4.1cqw;padding:0 2cqw;background:#f0f4f2;border-radius:5px 5px 0 0}
.od-product-browser i{width:.8cqw;height:.8cqw;border-radius:50%;background:#b8c8c2}
.od-product-browser span{display:flex;align-items:center;justify-content:center;gap:1cqw;flex:1;font-size:1.25cqw;color:#6f817b}
.od-product-browser .icon{width:1.5cqw;height:1.5cqw}
.od-product-app{display:grid;grid-template-columns:27% 73%;background:#f8fbf9;min-height:48cqw;color:#234740;text-align:left}
.od-product-side{background:#edf4ef;border-right:1px solid #dfeae3;padding:2.2cqw 1.25cqw}
.od-product-brand{display:flex;align-items:center;gap:.65cqw;margin-bottom:1cqw;white-space:nowrap}
.od-product-brand img{width:3.4cqw;height:3.4cqw;flex:none}
.od-product-brand b{font-size:2.15cqw;letter-spacing:-.1cqw;color:#132e31}
.od-product-brand b span{color:#11786d}
.od-product-side>small{display:block;font-size:1.2cqw;letter-spacing:.06cqw;color:#6b8078;margin:0 0 2.6cqw}
.od-product-side>div:not(.od-product-brand){display:flex;align-items:center;gap:.9cqw;padding:1.5cqw .7cqw;font-size:1.65cqw;font-weight:600;line-height:1.25;color:#4c6a61}
.od-product-side .icon{width:2cqw;height:2cqw;flex:none}
.od-product-side>.od-product-selected{background:#d7eee3;border-radius:5px;color:#0b705c!important}
.od-product-main{padding:2.3cqw 2cqw;min-width:0}
.od-product-kicker{font-size:1.25cqw;letter-spacing:.08cqw;font-weight:750;color:#739187}
.od-product-main h3{font-family:inherit;font-size:3.3cqw;letter-spacing:-.12cqw;line-height:1.2;color:#163c35;margin:1cqw 0}
.od-product-meta{display:flex;gap:1cqw;align-items:center;margin:0 0 2cqw}
.od-product-meta span{font-size:1.35cqw;background:#e5f0e9;color:#3e7666;border-radius:20px;padding:.55cqw 1cqw}
.od-product-workspace{display:grid;grid-template-columns:1.08fr .92fr;gap:1.2cqw}
.od-product-paper{position:relative;overflow:hidden;background:#fff;border:1px solid #dbe5e0;border-radius:4px;min-height:31cqw;padding:2cqw 1.7cqw;box-shadow:0 3px 8px #153a3510}
.od-product-paperhead{display:flex;justify-content:space-between;gap:1cqw;font-size:1.25cqw;color:#147b64;border-bottom:1px solid #e2ebe6;padding-bottom:1cqw;margin-bottom:1.4cqw}
.od-product-paper>strong{display:block;font-size:2cqw;line-height:1.2;color:#183c35;margin-bottom:.8cqw}
.od-product-paper>small{display:block;font-size:1.2cqw;color:#6a857a;margin-bottom:2cqw}
.od-product-paper h4{margin:1.5cqw 0 .8cqw;font-size:1.55cqw;line-height:1.2;color:#315b4d;font-family:inherit}
.od-product-line{height:.65cqw;border-radius:2px;background:#d9e6e0;margin:.95cqw 0;width:100%}
.od-product-line.short{width:70%}
.od-product-scan{position:absolute;left:0;right:0;top:45%;height:25%;background:linear-gradient(180deg,transparent,#41dbad30 80%,#27cda055);border-bottom:1px solid #43d6ac;box-shadow:0 7px 19px -9px #23b98c;pointer-events:none}
.od-product-review{background:#f0f8f3;border:1px solid #dbece1;border-radius:6px;padding:1.3cqw;min-width:0}
.od-product-review-title{display:flex;align-items:center;gap:.6cqw;font-size:1.75cqw;font-weight:800;color:#14644e;line-height:1.2}
.od-product-review-title .icon{width:2.3cqw;height:2.3cqw;flex:none}
.od-product-review p{font-size:1.45cqw;line-height:1.3;color:#5a766c;margin:1.1cqw 0 1.5cqw}
.od-product-alert,.od-product-ref{display:flex;align-items:flex-start;gap:.7cqw;border:1px solid #deebe2;background:#fff;padding:1cqw;border-radius:5px;margin:1.2cqw 0;font-weight:700;font-size:1.5cqw;line-height:1.25;color:#346458}
.od-product-alert{color:#896b30;background:#fff9ed;border-color:#f0e4c9}
.od-product-alert .icon,.od-product-ref .icon{width:2cqw;height:2cqw;flex:none}
.od-product-ref b,.od-product-ref small,.od-product-alert small{display:block;margin-top:.6cqw;font-size:1.2cqw;font-weight:500;line-height:1.3}
.od-product-ref b{color:#13765f;font-weight:750;font-size:1.45cqw}
.od-product-review-note{font-size:1.25cqw;color:#547468;padding-top:.4cqw}
.od-product-base{height:3.1cqw;margin:0 -4%;border-radius:0 0 50% 50%;background:linear-gradient(#dbe2e2 0,#aab7b9 22%,#7d9292 70%,#b1c3c1 100%);border-top:1px solid #f0f4f2}
.od-product-card{position:absolute;z-index:2;display:flex;align-items:center;gap:2cqw;padding:2.1cqw 2.5cqw;background:#fff;border:1px solid #e1ebe5;border-radius:2.8cqw;box-shadow:0 9px 23px #183d3723,0 2px 4px #183d370d;max-width:62%;line-height:1.2;animation:od-product-float 5.5s ease-in-out infinite;will-change:transform}
.od-product-card>.icon{width:5cqw;height:5cqw;flex:none;color:#11786d;stroke-width:1.7}
.od-product-card strong{display:block;font-size:2.8cqw;letter-spacing:-.06cqw;color:#153d34;font-weight:800}
.od-product-card small{display:block;font-size:2.1cqw;color:#567168;margin-top:.6cqw;line-height:1.25}
.od-product-card-one{top:3.5%;right:3%;animation-delay:-1.1s}
.od-product-card-two{top:45%;right:2%;animation-delay:-2.8s}
.od-product-card-three{bottom:3.7%;left:5%;animation-delay:-4.1s}
.od-hero-product figcaption{font-size:10px;line-height:1.4;color:#647b75;text-align:center;margin:9px 0 0}
@keyframes od-product-float{0%,100%{transform:translateY(0)}50%{transform:translateY(-7px)}}
@media(prefers-reduced-motion:reduce){.od-product-card{animation:none;will-change:auto}}
@media(max-width:760px){.od-product-scene{border-radius:18px}.od-product-card{box-shadow:0 5px 16px #183d3726}.od-hero-product figcaption{font-size:10px}}

/* Sequência demonstrativa: leitura de cima para baixo, resultado e referência normativa. */
.od-hero-product{--od-scan-duration:9s}
.od-product-scan{top:-25%;height:25%;z-index:3;opacity:0;background:linear-gradient(180deg,transparent 0%,#57e4bd12 30%,#34d7aa42 86%,#82f6d9a6 98%);border-bottom:1px solid #6cf5d7;box-shadow:0 2px 11px #32dab5a6,0 11px 24px -10px #00b98a77;animation:od-scan-pass var(--od-scan-duration) linear infinite}
.od-product-scan:before{content:"";position:absolute;inset:0;background:repeating-linear-gradient(90deg,transparent 0 9px,#b5fae321 9px 10px),repeating-linear-gradient(0deg,transparent 0 6px,#b5fae321 6px 7px);mask-image:linear-gradient(transparent,#000);pointer-events:none}
.od-product-scan i{position:absolute;bottom:0;left:0;right:0;height:1px;background:#c5ffed;box-shadow:0 0 6px 1px #49e6c2}
.od-scan-field{position:relative;border-radius:4px;padding:.5cqw .6cqw;margin:0 -.6cqw}
.od-scan-field h4{display:flex;justify-content:space-between;align-items:center;gap:.35cqw}
.od-scan-tick{display:inline-flex;color:#148269;animation:od-scan-ok var(--od-scan-duration) ease infinite}
.od-scan-tick .icon{width:1.9cqw;height:1.9cqw}
.od-scan-field-ok{animation:od-scan-green var(--od-scan-duration) ease infinite}
.od-scan-field-pending{animation:od-scan-amber var(--od-scan-duration) ease infinite}
.od-scan-empty{display:flex;align-items:center;justify-content:space-between;gap:.3cqw;border:1px dashed #b4c9bf;background:#f5f8f6;padding:.55cqw;border-radius:3px;color:#788c83;font-size:1.2cqw;line-height:1.25;animation:od-scan-empty var(--od-scan-duration) ease infinite}
.od-scan-empty b{font-size:1.5cqw;opacity:0;animation:od-scan-pending-icon var(--od-scan-duration) ease infinite}
.od-scan-status{position:relative;display:grid;min-height:2.8cqw;align-items:center;margin:1cqw 0 .5cqw;font-size:1.35cqw;font-weight:700;color:#13765f}
.od-scan-status>span{grid-area:1/1;display:flex;align-items:center;gap:.6cqw}
.od-scan-status-run{animation:od-scan-running var(--od-scan-duration) linear infinite}
.od-scan-status-run i{width:1cqw;height:1cqw;border-radius:50%;background:#1a9a78;box-shadow:0 0 5px #36b893;animation:od-scan-pulse .9s ease-in-out infinite}
.od-scan-status-done{animation:od-scan-done var(--od-scan-duration) linear infinite}
.od-scan-status-done .icon{width:1.6cqw;height:1.6cqw}
.od-scan-progress{height:.65cqw;background:#dcebe3;overflow:hidden;border-radius:10px}
.od-scan-progress i{display:block;height:100%;border-radius:10px;background:linear-gradient(90deg,#14866e,#65d5b0);transform-origin:left;animation:od-scan-progress var(--od-scan-duration) linear infinite}
.od-product-alert{animation:od-scan-result var(--od-scan-duration) ease infinite}
.od-product-ref{animation:od-scan-reference var(--od-scan-duration) ease infinite}
.od-product-review-note{animation:od-scan-note var(--od-scan-duration) ease infinite}
.od-product-card-two{top:7%;right:2%;animation-delay:-2.8s}
.od-product-card-one{top:4%;left:2%;right:auto}
.od-product-card-three{bottom:3.7%;left:auto;right:3%}
.od-motion-caption .od-scan-toggle{display:inline-block;margin-left:3px;border:0;background:none;color:#547468;font:inherit;text-decoration:underline;text-underline-offset:2px;cursor:pointer;padding:3px 5px}
.od-hero-product.od-motion-paused *{animation-play-state:paused!important}
@keyframes od-scan-pass{0%,5%{top:-25%;opacity:0}7%{top:-23%;opacity:1}49%{top:100%;opacity:1}52%,100%{top:100%;opacity:0}}
@keyframes od-scan-ok{0%,28%{opacity:0;transform:scale(.7)}32%,98%{opacity:1;transform:scale(1)}100%{opacity:0;transform:scale(.7)}}
@keyframes od-scan-green{0%,28%,100%{background:transparent}33%,98%{background:#e3f5eb}}
@keyframes od-scan-amber{0%,42%,100%{background:transparent}47%,98%{background:#fff1d5}}
@keyframes od-scan-empty{0%,42%,100%{background:#f5f8f6;color:#788c83;border-color:#b4c9bf}47%,98%{background:#fff9ec;color:#8a621a;border-color:#d8a84e}}
@keyframes od-scan-pending-icon{0%,42%,100%{opacity:0}47%,98%{opacity:1}}
@keyframes od-scan-running{0%,51%{opacity:1}54%,98%{opacity:0}100%{opacity:1}}
@keyframes od-scan-done{0%,51%,100%{opacity:0}55%,98%{opacity:1}}
@keyframes od-scan-pulse{0%,100%{opacity:.45}50%{opacity:1}}
@keyframes od-scan-progress{0%,5%{transform:scaleX(0)}50%,98%{transform:scaleX(1)}100%{transform:scaleX(0)}}
@keyframes od-scan-result{0%,52%,100%{opacity:0;transform:translateY(5px)}58%,98%{opacity:1;transform:translateY(0)}}
@keyframes od-scan-reference{0%,58%,100%{opacity:0;transform:translateY(5px)}65%,98%{opacity:1;transform:translateY(0)}}
@keyframes od-scan-note{0%,63%,100%{opacity:0}69%,98%{opacity:1}}
@media(prefers-reduced-motion:reduce){.od-hero-product *{animation:none!important;transform:none!important}.od-product-scan,.od-scan-status-run,.od-scan-toggle{display:none!important}.od-scan-field-ok{background:#e3f5eb}.od-scan-field-pending{background:#fff1d5}.od-scan-empty{background:#fff9ec;color:#8a621a;border-color:#d8a84e}.od-scan-empty b{opacity:1}.od-scan-progress i{transform:scaleX(1)!important}}

/* Cena tridimensional documental. Todas as etapas compartilham o mesmo relógio. */
.od-hero-product{--od-scan-duration:14s}
.od-product-scene{perspective:1100px;aspect-ratio:1.12;background:radial-gradient(ellipse at 42% 23%,#fafffd 0,#edf5f0 43%,#d2e5db 75%,#c1d9cd 100%)}
.od-stage-floor{position:absolute;inset:56% -12% -20%;background:linear-gradient(180deg,#d7e9df00,#f8fcfa55);transform:rotateX(48deg);pointer-events:none}
.od-product-device{z-index:1;top:15%;left:6%;width:88%;transform-origin:50% 62%;animation:od-device-transform var(--od-scan-duration) cubic-bezier(.4,0,.2,1) infinite;filter:drop-shadow(0 15px 10px #163c3740)}
.od-product-screen{position:relative;border-radius:1.8cqw 1.8cqw .65cqw .65cqw;padding:1.7%;background:linear-gradient(145deg,#606c6b 0,#182828 7%,#0b1d1c 89%,#80908e 100%);border:1px solid #91a39e;box-shadow:inset 0 0 0 1px #b0c4bd44}
.od-product-screen:after{content:"";position:absolute;inset:0;pointer-events:none;background:linear-gradient(115deg,#ffffff0e 2%,transparent 38%,#ffffff07 60%,transparent 80%)}
.od-laptop-hinge{height:.8cqw;background:linear-gradient(#566765,#a2b3ad)}
.od-laptop-keydeck{position:relative;height:9cqw;margin:0 -3.8%;background:linear-gradient(140deg,#ecf1f0,#a8b9b6 70%,#d8e2df);clip-path:polygon(3.6% 0,96.4% 0,100% 100%,0 100%);border-radius:0 0 1.3cqw 1.3cqw;box-shadow:inset 0 1px 2px #fff}
.od-laptop-keys{position:absolute;left:15%;right:15%;top:11%;height:43%;border-radius:.4cqw;background:repeating-linear-gradient(90deg,transparent 0 3.6cqw,#b0bfbc 3.6cqw 4.05cqw),repeating-linear-gradient(0deg,#233b39 0 1cqw,#a5b9b3 1cqw 1.3cqw)}
.od-laptop-trackpad{position:absolute;top:59%;left:39%;right:39%;height:35%;border:1px solid #879d98;border-radius:.5cqw;background:#d1ded9}
.od-product-base{height:1.8cqw;margin:0 -3.8%;border-radius:0 0 2.3cqw 2.3cqw;background:linear-gradient(#e4ece9,#9cafa9 25%,#71857e 70%,#a8b9b3);border-top:1px solid #fff}
.od-product-card{z-index:8;max-width:49%;padding:1.8cqw 2cqw;gap:1.4cqw;animation:od-product-float 5.5s ease-in-out infinite}
.od-product-card strong{font-size:2.6cqw}.od-product-card small{font-size:1.9cqw}.od-product-card>.icon{width:4.4cqw;height:4.4cqw}
.od-product-card-one{top:3%;left:2%;right:auto}
.od-product-card-two{top:4.5%;right:2%;left:auto}
.od-product-card-three{bottom:3%;right:3%;left:auto}
.od-transform-sheets{position:absolute;inset:0;pointer-events:none;z-index:4;perspective:800px}
.od-fly-sheet{position:absolute;left:42%;top:38%;width:25%;height:40%;padding:2.2cqw 1.6cqw;background:linear-gradient(140deg,#fff,#eef4f0);border:1px solid #d0ded5;box-shadow:4px 7px 14px #1d443a33;opacity:0;border-radius:.4cqw;color:#34584b;transform-origin:50% 60%;animation:od-fly-a var(--od-scan-duration) cubic-bezier(.3,.05,.2,1) infinite}
.od-fly-sheet small{display:block;font-size:1.1cqw;font-weight:800;color:#18795f;border-bottom:1px solid #c9ddd1;padding-bottom:1cqw}
.od-fly-sheet strong{display:block;font-size:1.9cqw;line-height:1.25;margin:1.2cqw 0}
.od-fly-sheet i{display:block;height:.65cqw;background:#d7e5dc;margin:1.15cqw 0;width:100%;border-radius:2px}
.od-fly-sheet i:nth-of-type(3){width:70%}
.od-fly-sheet em{display:block;font-size:1.1cqw;margin-top:2cqw;font-style:normal}
.od-fly-sheet-b{animation-name:od-fly-b}.od-fly-sheet-c{animation-name:od-fly-c}
.od-binder-stage{position:absolute;inset:14% 8% 15%;z-index:3;perspective:900px;pointer-events:none;opacity:0;animation:od-binder-reveal var(--od-scan-duration) ease infinite}
.od-binder-shadow{position:absolute;bottom:3%;left:15%;right:10%;height:17%;border-radius:50%;background:radial-gradient(ellipse,#133c2c50 0,transparent 71%);filter:blur(5px)}
.od-binder{position:absolute;top:6%;left:25%;width:49%;height:82%;transform-style:preserve-3d;transform:rotateX(10deg) rotateY(-14deg) rotateZ(-5deg);animation:od-binder-pose var(--od-scan-duration) ease-in-out infinite}
.od-binder-back,.od-binder-cover,.od-binder-pages{position:absolute;inset:0;border-radius:.9cqw 1.4cqw 1.4cqw .7cqw}
.od-binder-back{background:linear-gradient(140deg,#185c47,#0a3428);transform:translateZ(-2.2cqw) translate(1.7cqw,1.6cqw);box-shadow:7px 12px 20px #163c3740;border:1px solid #265d49}
.od-binder-spine{position:absolute;top:0;bottom:0;left:0;width:4.5cqw;background:linear-gradient(90deg,#062c22,#22795d 45%,#0b4e3a);transform-origin:left;transform:rotateY(-75deg);border-radius:.9cqw 0 0 .9cqw;display:flex;align-items:center;justify-content:space-around;flex-direction:column;color:#cde9dc;writing-mode:vertical-rl;font-size:1cqw}
.od-binder-spine i{width:2.1cqw;height:2.1cqw;border-radius:50%;background:radial-gradient(circle,#133329 40%,#c1c9be 48%,#71827b 68%,#18382f 74%)}
.od-binder-pages{inset:1.5% -2% 1% 5%;transform:translateZ(-.75cqw);background:repeating-linear-gradient(0deg,#fbfcf9 0 1px,#d5dfd6 1px 2px);box-shadow:2px 4px 0 #bacfc0,3px 7px 0 #8fac9c}
.od-binder-index{position:absolute;inset:1% 2.5% 2% 2.5%;padding:3.6cqw 2.6cqw 2.2cqw 4cqw;background:#fffffc;border-radius:.35cqw;border-left:1px solid #d8e4da;color:#245344}
.od-binder-index small{font-size:1.2cqw;font-weight:800;color:#188064;letter-spacing:.13cqw}
.od-binder-index strong{display:block;font-size:4.3cqw;margin:1.9cqw 0 1.2cqw;letter-spacing:-.15cqw}
.od-binder-index span{display:block;font-size:1.8cqw;padding:1.1cqw 0;border-bottom:1px solid #d9e6de}
.od-binder-index span b{margin-right:1.1cqw;color:#16856a;font-size:1.5cqw}
.od-binder-index em{display:block;font-size:1.2cqw;font-style:normal;margin-top:2cqw}
.od-binder-tab{position:absolute;right:-4.5cqw;width:5.4cqw;height:4.2cqw;border-radius:0 .7cqw .7cqw 0;padding:.5cqw .3cqw;text-align:center;font-weight:750;font-size:1.2cqw;display:grid;place-items:center;background:#81bd9f;color:#123b2d;box-shadow:2px 2px 4px #153d3425}
.od-tab-a{top:13%}.od-tab-b{top:29%;background:#c0d8ad}.od-tab-c{top:45%;background:#b2cfbb}.od-tab-d{top:61%;background:#deca9c}
.od-binder-ring{position:absolute;left:0;display:block;width:3.2cqw;height:2.6cqw;border:.55cqw solid #bdc9c5;border-top-color:#fafdfb;border-bottom-color:#687d74;border-radius:50%;box-shadow:1px 2px 3px #24483d44}
.od-ring-a{top:16%}.od-ring-b{top:47%}.od-ring-c{top:78%}
.od-binder-cover{transform-origin:left center;transform-style:preserve-3d;transform:translateZ(1.2cqw);background:linear-gradient(125deg,#226b53 0,#104c3a 45%,#0b362b 100%);color:#f3faf5;overflow:hidden;box-shadow:inset 0 0 0 1px #a2ccae33,3px 2px 0 #0c3428,5px 6px 12px #1b433b44;animation:od-binder-close var(--od-scan-duration) cubic-bezier(.4,0,.2,1) infinite}
.od-binder-foil{position:absolute;inset:0;pointer-events:none;background:repeating-linear-gradient(97deg,transparent 0 2px,#ffffff04 2px 3px),linear-gradient(127deg,#ffffff21 0,transparent 32%,#ffffff06 60%,transparent 90%);border:1px solid #eef9e433;border-radius:inherit}
.od-binder-brand{position:absolute;top:9%;left:12%;display:flex;align-items:center;gap:1.2cqw}
.od-binder-brand img{width:4.1cqw;height:4.1cqw;border-radius:1.2cqw;background:#effaf0;padding:.4cqw}
.od-binder-brand>span{font-size:2.6cqw;font-weight:600;letter-spacing:-.13cqw;line-height:1.1}
.od-binder-brand>span b{color:#b5e2c3}
.od-binder-brand small{display:block;letter-spacing:.12cqw;font-size:.9cqw;margin-top:.5cqw}
.od-binder-cover-title{position:absolute;left:12%;right:8%;top:35%;border-top:1px solid #b2ddc499;padding-top:2.5cqw}
.od-binder-cover-title>span{font-size:1.3cqw;letter-spacing:.1cqw;color:#c8e8d3;font-weight:650}
.od-binder-cover-title>strong{display:block;font-size:5.5cqw;letter-spacing:-.2cqw;line-height:1.02;margin:1.5cqw 0 1.8cqw;font-weight:700}
.od-binder-cover-title>small{display:block;font-size:1.6cqw;color:#d3e9dc}
.od-binder-cover-foot{position:absolute;bottom:10%;left:12%;right:10%;display:flex;align-items:center;justify-content:space-between;gap:1cqw;border-top:1px solid #b2ddc455;padding-top:1.5cqw;font-size:1.2cqw;color:#c5e3ce}
.od-binder-cover-foot b{font-size:2.5cqw;color:#e4f1e6}
.od-motion-phase{position:absolute;z-index:7;left:5%;bottom:6%;width:47%;display:grid;align-items:center;min-height:3cqw;font-size:1.8cqw;color:#235a45;font-weight:750;line-height:1.3}
.od-motion-phase span{grid-area:1/1;animation:od-phase-one var(--od-scan-duration) linear infinite}
.od-motion-phase .od-phase-two{animation-name:od-phase-two}.od-motion-phase .od-phase-three{animation-name:od-phase-three}
/* Resultado permanece legível antes da montagem da pasta. */
@keyframes od-scan-pass{0%,3%{top:-25%;opacity:0}5%{top:-23%;opacity:1}29%{top:100%;opacity:1}31%,100%{top:100%;opacity:0}}
@keyframes od-scan-ok{0%,16%{opacity:0;transform:scale(.7)}19%,98%{opacity:1;transform:scale(1)}100%{opacity:0}}
@keyframes od-scan-green{0%,16%,100%{background:transparent}19%,98%{background:#e3f5eb}}
@keyframes od-scan-amber{0%,25%,100%{background:transparent}28%,98%{background:#fff1d5}}
@keyframes od-scan-empty{0%,25%,100%{background:#f5f8f6;color:#788c83;border-color:#b4c9bf}28%,98%{background:#fff9ec;color:#8a621a;border-color:#d8a84e}}
@keyframes od-scan-pending-icon{0%,25%,100%{opacity:0}28%,98%{opacity:1}}
@keyframes od-scan-running{0%,30%{opacity:1}32%,98%{opacity:0}100%{opacity:1}}
@keyframes od-scan-done{0%,30%,100%{opacity:0}33%,98%{opacity:1}}
@keyframes od-scan-progress{0%,3%{transform:scaleX(0)}29%,98%{transform:scaleX(1)}100%{transform:scaleX(0)}}
@keyframes od-scan-result{0%,31%,100%{opacity:0;transform:translateY(5px)}35%,98%{opacity:1;transform:translateY(0)}}
@keyframes od-scan-reference{0%,35%,100%{opacity:0;transform:translateY(5px)}39%,98%{opacity:1;transform:translateY(0)}}
@keyframes od-scan-note{0%,39%,100%{opacity:0}42%,98%{opacity:1}}
@keyframes od-device-transform{0%,48%,100%{opacity:1;transform:perspective(900px) rotateY(-6deg) rotateX(3deg)}58%{opacity:0;transform:perspective(900px) rotateY(-15deg) rotateX(9deg) scale(.76) translate(-12%,7%)}59%,93%{opacity:0;transform:perspective(900px) rotateY(-15deg) rotateX(9deg) scale(.76) translate(-12%,7%)}}
@keyframes od-fly-a{0%,48%{opacity:0;transform:translate(-28%,-5%) scale(.64) rotateY(-8deg)}51%{opacity:1;transform:translate(-25%,-12%) scale(.82) rotateZ(-8deg)}57%{opacity:1;transform:translate(-86%,-55%) rotateZ(-13deg) scale(1.07)}64%{opacity:1;transform:translate(-6%,2%) rotateZ(-5deg) scale(.86)}67%,100%{opacity:0;transform:translate(-6%,2%) rotateZ(-5deg) scale(.86)}}
@keyframes od-fly-b{0%,50%{opacity:0;transform:translate(0,-10%) scale(.64)}53%{opacity:1;transform:translate(0,-20%) scale(.9)}59%{opacity:1;transform:translate(67%,-65%) rotateZ(12deg) scale(1.03)}66%{opacity:1;transform:translate(-6%,2%) rotateZ(-5deg) scale(.86)}69%,100%{opacity:0;transform:translate(-6%,2%) rotateZ(-5deg) scale(.86)}}
@keyframes od-fly-c{0%,52%{opacity:0;transform:translate(12%,5%) scale(.65)}55%{opacity:1;transform:translate(36%,0) rotateZ(4deg) scale(.95)}61%{opacity:1;transform:translate(30%,-36%) rotateZ(18deg) scale(1.05)}68%{opacity:1;transform:translate(-6%,2%) rotateZ(-5deg) scale(.86)}71%,100%{opacity:0;transform:translate(-6%,2%) rotateZ(-5deg) scale(.86)}}
@keyframes od-binder-reveal{0%,54%,100%{opacity:0;transform:translateY(5%) scale(.9)}62%,90%{opacity:1;transform:translateY(0) scale(1)}96%{opacity:0;transform:translateY(3%) scale(.95)}}
@keyframes od-binder-close{0%,64%{transform:translateZ(1.2cqw) rotateY(-112deg)}74%,91%{transform:translateZ(1.2cqw) rotateY(0)}100%{transform:translateZ(1.2cqw) rotateY(-112deg)}}
@keyframes od-binder-pose{0%,60%{transform:rotateX(12deg) rotateY(-13deg) rotateZ(-7deg)}76%,87%{transform:rotateX(8deg) rotateY(-21deg) rotateZ(-4deg)}94%,100%{transform:rotateX(12deg) rotateY(-13deg) rotateZ(-7deg)}}
@keyframes od-phase-one{0%,30%{opacity:1}33%,96%{opacity:0}100%{opacity:1}}
@keyframes od-phase-two{0%,31%,52%,100%{opacity:0}34%,48%{opacity:1}}
@keyframes od-phase-three{0%,53%,100%{opacity:0}59%,94%{opacity:1}}
@media(prefers-reduced-motion:reduce){.od-transform-sheets,.od-binder-stage,.od-motion-phase{display:none!important}.od-product-device{opacity:1!important}}

/* Prévia provisória aprovada; preserva a versão anterior como alternativa. */
.od-hero-gif{margin:0;width:100%}
.od-hero-gif-stage{aspect-ratio:543/457;border-radius:18px;overflow:hidden;background:#eef6f1;border:1px solid #d7e5dc;box-shadow:0 16px 34px -24px #214a3b66}
.od-hero-gif-stage img,.od-hero-gif-stage canvas{display:block;width:100%;height:100%;object-fit:contain}
.od-hero-gif-stage [hidden]{display:none!important}
.od-hero-gif figcaption{font-size:10px;line-height:1.4;color:#647b75;text-align:center;margin:9px 0 0}
.od-gif-toggle{border:0;background:transparent;color:#547468;font:inherit;text-decoration:underline;text-underline-offset:2px;cursor:pointer;padding:3px 5px}
.od-hero-gif-active .od-hero-product{display:none}
@media(prefers-reduced-motion:reduce){.od-hero-gif-active .od-hero-gif{display:none}.od-hero-gif-active .od-hero-product{display:block}}
.od-showcase-demo{min-width:0;align-self:start}.od-showcase-demo .od-demo-video{margin:0;width:100%;background:#eef3ef;border-radius:18px}.od-showcase-demo figcaption{margin-top:10px;text-align:center}

/* Tablet frontal: tela íntegra, sem teclado ou distorção de perspectiva. */
.od-product-device.od-product-tablet{left:5%;width:90%;top:15%;padding:1.5cqw;box-sizing:border-box;border-radius:3.6cqw;background:linear-gradient(145deg,#d0d8d7 0%,#788d88 8%,#b9c8c4 17%,#586b66 49%,#a8b9b4 83%,#e8efec 100%);border:1px solid #a9bbb5;box-shadow:0 .8cqw 0 #748b83,0 1cqw 0 #a4b8af,0 2.5cqw 5cqw #173b3052,inset 0 1px 1px #f8fffc;filter:none;transform-origin:50% 50%}
.od-product-tablet .od-product-screen{padding:1.65cqw 1.6cqw 2cqw;border-radius:2.4cqw;border:1px solid #121d1b;background:#101b19;box-shadow:inset 0 0 0 1px #35443f;overflow:hidden}
.od-product-tablet .od-product-screen:after{background:linear-gradient(120deg,#ffffff08,transparent 32%,transparent 71%,#ffffff06);border-radius:inherit}
.od-product-tablet .od-product-browser{border-radius:1.1cqw 1.1cqw 0 0;height:3.7cqw;background:#edf3ef}
.od-tablet-statusbar span{margin:0}
.od-product-tablet .od-product-app{min-height:49cqw;border-radius:0 0 1cqw 1cqw;overflow:hidden}
.od-tablet-camera{position:absolute;left:50%;top:1.95cqw;width:.7cqw;height:.7cqw;transform:translateX(-50%);border-radius:50%;background:radial-gradient(circle at 40% 35%,#4f8494 0,#203a48 22%,#070c0e 60%,#35423e 100%);box-shadow:0 0 0 .16cqw #151e1b}
.od-tablet-button{position:absolute;top:18%;right:-.38cqw;width:.36cqw;height:6cqw;border-radius:0 .2cqw .2cqw 0;background:linear-gradient(90deg,#71847d,#d7e1dc);box-shadow:1px 0 1px #51655c}
.od-tablet-volume{top:30%;height:9cqw}
.od-tablet-home{position:absolute;bottom:2.05cqw;left:44%;right:44%;height:.4cqw;border-radius:1cqw;background:#7d9189}
@keyframes od-device-transform{0%,48%,100%{opacity:1;transform:translateY(0) scale(1)}58%,93%{opacity:0;transform:translateY(2.5cqw) scale(.86)}}
@media(prefers-reduced-motion:reduce){.od-product-device.od-product-tablet{transform:none!important}.od-tablet-camera{transform:translateX(-50%)!important}}


/* Frente e verso reais da capa; apenas uma face visível em cada ângulo. */
.od-binder-cover{overflow:visible;background:none;box-shadow:none;transform-style:preserve-3d;border-radius:inherit}
.od-binder-cover-front,.od-binder-cover-inner{position:absolute;inset:0;border-radius:.9cqw 1.4cqw 1.4cqw .7cqw;overflow:hidden;backface-visibility:hidden;-webkit-backface-visibility:hidden}
.od-binder-cover-front{background:linear-gradient(125deg,#226b53 0,#104c3a 45%,#0b362b 100%);box-shadow:inset 0 0 0 1px #a2ccae33,3px 2px 0 #0c3428,5px 6px 12px #1b433b44;transform:translateZ(.13cqw)}
.od-binder-cover-inner{transform:rotateY(180deg) translateZ(.13cqw);background:linear-gradient(135deg,#477961,#244f3e 55%,#315e49);box-shadow:inset 0 0 0 .45cqw #173e30,inset 0 0 1.4cqw #102e2566,0 2px 4px #143b3033;color:#d5e7db}
.od-binder-cover-inner:before{content:"";position:absolute;inset:0;opacity:.4;background:repeating-linear-gradient(98deg,transparent 0 2px,#ffffff0d 2px 3px);pointer-events:none}
.od-inner-stitch{position:absolute;inset:1.1cqw;border:1px dashed #a7c7af66;border-radius:.7cqw}
.od-inner-sheet{position:absolute;left:15%;right:13%;bottom:24%;height:42%;padding:2cqw 1.7cqw;background:linear-gradient(135deg,#fff,#f1f6f0);border-radius:.4cqw;box-shadow:0 4px 8px #092c2440;transform:rotate(-3deg);color:#315b4d}
.od-inner-sheet small{display:block;color:#28745b;font-weight:750;font-size:1.05cqw;letter-spacing:.12cqw}
.od-inner-sheet strong{display:block;font-size:1.65cqw;margin:1.1cqw 0}
.od-inner-sheet i{display:block;height:.55cqw;border-radius:1cqw;margin:.9cqw 0;background:#d0dfd5}
.od-inner-pocket{position:absolute;left:7%;right:7%;bottom:6%;height:30%;clip-path:polygon(0 20%,100% 0,100% 100%,0 100%);background:linear-gradient(145deg,#225a44,#153f30);box-shadow:inset 0 0 0 1px #66917b88;display:flex;align-items:flex-end;padding:2.5cqw 2cqw;color:#bdd6c4}
.od-inner-pocket span{font-size:1.05cqw;letter-spacing:.12cqw;font-weight:600}


.od-hero-product{position:relative}
.od-motion-sr{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
.od-hero-product .od-motion-icon-toggle{position:absolute;z-index:12;top:4px;left:50%;transform:translateX(-50%);display:grid;place-items:center;width:25px;height:25px;padding:0;border:1px solid #d3e3da;border-radius:50%;background:#ffffffb8;color:#557c6e;cursor:pointer;box-shadow:0 1px 4px #214d4010}
.od-motion-icon-toggle span{width:8px;height:10px;border-left:2px solid currentColor;border-right:2px solid currentColor;box-sizing:border-box}
.od-motion-icon-toggle[aria-pressed="true"] span{width:0;height:0;border:0;border-top:5px solid transparent;border-bottom:5px solid transparent;border-left:8px solid currentColor;margin-left:2px}
.od-motion-icon-toggle:focus-visible{outline:2px solid #168269;outline-offset:2px}
@media(prefers-reduced-motion:reduce){.od-hero-product .od-motion-icon-toggle{display:none!important}}


/* Oferta final: um único cartão, preço legível e uma ação de compra. */
.offer-section.od-offer-final{position:relative;isolation:isolate;overflow:hidden;padding:clamp(48px,6.4vw,82px) 0;background:radial-gradient(ellipse at 50% -8%,#245b55 0,#163d3d 37%,#102f35 76%);border-top:1px solid #ffffff15}
.od-offer-final .od-offer-wrap{display:flex;flex-direction:column;align-items:center;gap:26px}
.od-offer-heading{text-align:center;max-width:760px;margin:0 auto}
.od-offer-heading h2{margin:0;color:#fff;font-size:clamp(30px,3.8vw,45px);font-weight:760;line-height:1.12;letter-spacing:-.045em;text-wrap:balance}
.od-offer-heading p{font-size:clamp(14px,1.3vw,16px);color:#c6ddd4;margin:12px 0 0;line-height:1.55}
.od-offer-final .od-final-price-card{width:100%;max-width:560px;margin:0 auto;background:#fff;color:#153536;text-align:center;border:1px solid #c8e1d7;border-radius:25px;padding:clamp(24px,4.1vw,38px);box-shadow:0 22px 64px #061c2050,0 0 0 5px #c2efdb0c}
.od-offer-brand{display:inline-flex;align-items:center;gap:8px;font-size:22px;font-weight:750;letter-spacing:-1.2px;line-height:1;margin-bottom:14px;color:#193d35}
.od-offer-brand img{display:block;width:30px;height:30px;object-fit:contain}
.od-offer-brand b{color:#117c70}
.od-final-price-card h3{font-size:17px;color:#49665c;font-weight:650;letter-spacing:-.02em;margin:0 0 9px}
.od-final-price{display:flex;align-items:baseline;justify-content:center;gap:4px;color:#103c35;line-height:1.05;font-variant-numeric:tabular-nums}
.od-final-price strong{font-size:clamp(76px,9vw,98px);font-weight:810;letter-spacing:-.085em}
.od-final-price .od-currency{font-size:24px;font-weight:700;margin-right:5px}
.od-final-price .od-cents{font-size:28px;font-weight:750;margin-left:3px}
.od-offer-final .od-final-price-card .od-offer-billing{font-size:14px;font-weight:600;color:#486960;margin:4px 0 20px}
.od-offer-included{border-top:1px solid #e1ebe5;padding:20px 0 0;margin-top:0;text-align:left}
.od-offer-included ul{list-style:none;padding:0;margin:0;display:grid;gap:13px}
.od-offer-included li{display:flex;align-items:flex-start;gap:11px;color:#28483f;font-size:14px;line-height:1.4;font-weight:550}
.od-offer-included li .icon{color:#158272;width:19px;height:19px;flex:none;margin-top:1px;stroke-width:2.3}
.od-offer-included li.od-offer-bonus{color:#215a4a}
.od-offer-final .od-final-price-card .od-final-buy{display:flex;align-items:center;justify-content:center;gap:9px;min-height:58px;width:100%;margin:24px 0 16px;padding:15px 12px;background:#087b69;color:#fff;box-shadow:0 5px 12px #087b6929;border-radius:11px;font-size:15px;font-weight:800;letter-spacing:.01em;text-align:center}
.od-offer-final .od-final-buy:hover{background:#08695a}
.od-offer-final .od-final-buy:focus-visible{outline:3px solid #60c9ac;outline-offset:3px}
.od-final-trust{display:flex;align-items:center;justify-content:center;gap:9px;text-align:center;font-size:12px;line-height:1.5;color:#486960}
.od-final-trust .icon{width:17px;height:17px;color:#137b69}
.od-offer-final .od-final-price-card .od-final-optional{font-size:11px;color:#546d63;line-height:1.4;margin:16px 0 0}
@media(max-width:600px){.od-offer-final .od-offer-wrap{gap:20px;width:calc(100% - 32px)}.od-offer-final .od-final-price-card{padding:24px 20px;border-radius:21px}.od-offer-heading h2{font-size:30px}.od-offer-break{display:none}.od-offer-included li{font-size:13.5px}.od-offer-final .od-final-price-card .od-final-buy{font-size:14px}.od-offer-heading p{max-width:340px;margin:10px auto 0}}


/* Faixa de benefícios com fluxo contínuo e controle de movimento. */
.od-benefit-ribbon{position:relative;overflow:hidden;background:#f1f7f3;border-block:1px solid #dbe9e1;padding:16px 42px 16px 0;color:#25584c}
.od-benefit-viewport{overflow:hidden;mask-image:linear-gradient(90deg,transparent,#000 4%,#000 96%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 4%,#000 96%,transparent)}
.od-benefit-track{display:flex;width:max-content;align-items:center;animation:od-benefit-scroll 32s linear infinite;will-change:transform}
.od-benefit-group{display:flex;align-items:center;flex:none}
.od-benefit-item{display:flex;align-items:center;gap:9px;white-space:nowrap;font-size:13px;font-weight:700;letter-spacing:.01em}
.od-benefit-item .icon{width:19px;height:19px;color:#11806c;stroke-width:1.65}
.od-benefit-item i{width:4px;height:4px;margin:0 30px;border-radius:50%;background:#9bc5b3;flex:none}
@keyframes od-benefit-scroll{from{transform:translateX(0)}to{transform:translateX(-50%)}}
.od-benefit-ribbon:hover .od-benefit-track,.od-benefit-ribbon.od-benefits-paused .od-benefit-track{animation-play-state:paused}
.od-benefit-pause{position:absolute;right:9px;top:50%;transform:translateY(-50%);width:30px;height:30px;display:grid;place-items:center;border:1px solid #d1e4d8;border-radius:50%;background:#fff;color:#527c6d;cursor:pointer}
.od-benefit-pause span{width:8px;height:10px;border-left:2px solid currentColor;border-right:2px solid currentColor}
.od-benefit-pause[aria-pressed="true"] span{width:0;height:0;border:0;border-top:5px solid transparent;border-bottom:5px solid transparent;border-left:8px solid currentColor}
.od-benefit-pause:focus-visible{outline:2px solid #117c70;outline-offset:2px}
@media(prefers-reduced-motion:reduce){.od-benefit-ribbon{padding:16px}.od-benefit-track{animation:none;width:100%}.od-benefit-viewport{mask-image:none;-webkit-mask-image:none}.od-benefit-group{flex-wrap:wrap;justify-content:center;gap:12px;width:100%}.od-benefit-group[aria-hidden],.od-benefit-pause,.od-benefit-item i{display:none}}
/* Bônus: composição editorial, sem novo card de preço ou CTA concorrente. */
.od-minisite-bonus{background:#f4f8f5;border-top:1px solid #e2ebe5;padding:clamp(38px,5.4vw,70px) 0}
.od-atlas-bonus{background:#fff}
@media(min-width:761px){.od-bonus-reverse{grid-template-columns:minmax(0,.92fr) minmax(0,1.08fr)}.od-bonus-reverse .od-bonus-visual{order:2}}
.od-bonus-layout{display:grid;grid-template-columns:minmax(0,1.08fr) minmax(0,.92fr);gap:clamp(28px,5vw,68px);align-items:center}
.od-bonus-visual{margin:0;min-width:0}
.od-bonus-visual img{display:block;width:100%;height:auto;border-radius:18px;border:1px solid #d7e7df;box-shadow:0 20px 44px -28px #174c3c65}
.od-bonus-visual figcaption{text-align:center;font-size:11px;color:#637d72;margin:10px 0 0}
.od-bonus-kicker{display:inline-flex;align-items:center;gap:8px;font-size:11px;font-weight:800;color:#117c70;letter-spacing:.075em}
.od-bonus-kicker .icon{width:17px;height:17px}
.od-bonus-copy h2{font-size:clamp(29px,3.25vw,43px);line-height:1.13;margin:13px 0 16px;letter-spacing:-.045em}
.od-bonus-copy>p{color:#486960;font-size:15px;line-height:1.6;margin:0 0 18px}
.od-bonus-copy ul{margin:0 0 20px;padding:0;list-style:none;display:grid;gap:10px}
.od-bonus-copy li{display:flex;gap:9px;align-items:flex-start;color:#214c42;font-size:14px;font-weight:600;line-height:1.45}
.od-bonus-copy li .icon{color:#13806b;width:18px;height:18px;flex:none;margin-top:1px}
.od-bonus-copy .od-bonus-included{font-size:13px;color:#316655;border-top:1px solid #d5e5db;padding-top:14px;margin-bottom:0}
@media(max-width:760px){.od-bonus-layout{grid-template-columns:1fr;gap:20px}.od-bonus-copy{grid-row:1}.od-bonus-visual{grid-row:2}.od-benefit-ribbon{padding-block:12px}.od-benefit-item{font-size:12px}.od-benefit-item i{margin-inline:20px}}


/* Prova social editorial: depoimento original, sem inventar uma avaliação numérica. */
.od-testimonial-section{padding:clamp(42px,5.5vw,74px) 0;background:#fff;border-top:1px solid #e5ede8}
.od-testimonial-heading{text-align:center;max-width:700px;margin:0 auto 25px}
.od-testimonial-heading h2{font-size:clamp(29px,3.45vw,43px);line-height:1.15;margin:10px 0 0;letter-spacing:-.045em}
.od-testimonial-card{position:relative;max-width:780px;margin:0 auto;padding:clamp(24px,4vw,40px);border:1px solid #d5e6dc;border-radius:24px;background:linear-gradient(145deg,#fff 0,#fbfdfb 100%);box-shadow:0 20px 50px -34px #234d3f5c;overflow:hidden}
.od-testimonial-top{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:22px}
.od-testimonial-stars{display:flex;align-items:center;gap:4px;color:#d6a043}
.od-testimonial-origin{display:flex;align-items:center;gap:6px;color:#60776c;font-size:11px;font-weight:600}
.od-testimonial-quote-mark{position:absolute;right:22px;top:49px;font-family:Georgia,serif;font-size:110px;line-height:1;color:#e3eee6;pointer-events:none}
.od-testimonial-card blockquote{position:relative;margin:0 0 24px;font-size:clamp(17px,1.9vw,22px);line-height:1.6;letter-spacing:-.018em;color:#304b42;font-weight:450}
.od-testimonial-card blockquote strong{font-weight:750;color:#154e40}
.od-testimonial-author{display:flex;align-items:center;gap:13px;padding-top:18px;border-top:1px solid #e2ebe5}
.od-testimonial-author img{width:64px;height:64px;display:block;object-fit:cover;border-radius:50%;border:3px solid #e6f2ea;flex:none}
.od-testimonial-author div{display:grid;gap:4px}
.od-testimonial-author strong{font-size:15px;color:#173d34}
.od-testimonial-author span{font-size:12px;color:#60776c}
@media(max-width:600px){.od-testimonial-section .wrap{width:calc(100% - 32px)}.od-testimonial-card{border-radius:20px;padding:22px}.od-testimonial-top{gap:10px;margin-bottom:17px}.od-testimonial-origin{font-size:10px}.od-testimonial-stars svg{width:16px;height:16px}.od-testimonial-card blockquote{font-size:17px;line-height:1.58;margin-bottom:19px}.od-testimonial-quote-mark{font-size:80px;right:13px;top:52px}.od-testimonial-author img{width:56px;height:56px}}


/* Prova social: card editorial e recorte autentico da mensagem. */
.od-testimonial-layout{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:24px;align-items:center;max-width:1080px;margin:0 auto}
.od-testimonial-layout .od-testimonial-card{width:100%;max-width:none;margin:0;min-width:0;padding:clamp(24px,3.1vw,36px)}
.od-testimonial-proof{margin:0;min-width:0;padding:12px;border:1px solid #d6e5dd;border-radius:21px;background:#f5f9f6;box-shadow:0 16px 42px -30px #254b3f70}
.od-testimonial-proof-head{display:flex;gap:8px;align-items:center;padding:5px 5px 13px;color:#34594e;font-weight:650;font-size:12px}
.od-testimonial-proof-head svg{color:#117c70;flex:none}
.od-testimonial-print-crop{width:100%;overflow:hidden;border-radius:13px;background:#000}
.od-testimonial-print-crop img{position:static;display:block;width:100%;max-width:100%;height:auto;border-radius:0;margin:0}
@media(max-width:850px){.od-testimonial-layout{grid-template-columns:1fr;gap:16px;max-width:630px}.od-testimonial-proof{width:100%;max-width:490px;margin-inline:auto}}
@media(max-width:600px){.od-testimonial-layout .od-testimonial-card{padding:22px}.od-testimonial-proof{padding:9px;border-radius:17px}.od-testimonial-proof-head{font-size:11px;padding-bottom:10px}.od-testimonial-print-crop{border-radius:10px}}


/* Depoimento original em moldura única, sem transcrição duplicada. */
.od-testimonial-section .od-testimonial-heading{margin-bottom:20px}
.od-testimonial-section .od-testimonial-heading h2{margin:0;font-size:clamp(26px,3vw,36px)}
.od-testimonial-section .od-testimonial-natural{width:100%;max-width:602px;margin:0 auto;padding:15px;border-radius:22px;background:#fff;border:1px solid #d6e5dd;box-shadow:0 18px 44px -30px #254b3f55}
.od-testimonial-natural .od-testimonial-stars{justify-content:center;gap:5px;margin:0 0 13px;color:#d6a043}
.od-testimonial-natural .od-testimonial-print-crop{border-radius:13px}
@media(max-width:600px){.od-testimonial-section .od-testimonial-natural{padding:10px;border-radius:18px}.od-testimonial-natural .od-testimonial-stars{margin-bottom:10px}.od-testimonial-natural .od-testimonial-stars svg{width:18px;height:18px}.od-testimonial-natural .od-testimonial-print-crop{border-radius:10px}}

.sales a.btn-large[href="?page=checkout"]{min-height:62px;padding:19px 28px;font-size:16px;font-weight:800;letter-spacing:.02em;box-shadow:0 12px 26px -12px #12776ecc}.hero.od-hero-static .hero-buttons>.od-hero-primary{min-height:62px;font-size:16px;padding:18px 16px}.od-hero-image{margin:0;width:100%}.od-hero-image img{display:block;width:100%;height:auto;border-radius:18px;box-shadow:0 16px 34px -24px #214a3b66}/* Hero em tela cheia: foto de fundo e texto branco sobre a parede verde. */.hero.od-hero-full{position:relative;isolation:isolate;background:#123c2e;color:#fff;min-height:clamp(600px,52vw,860px);display:flex;align-items:center;padding:56px 0 64px}.hero.od-hero-full>.hero-layout{position:static;grid-template-columns:minmax(0,520px) 1fr}.hero.od-hero-full .hero-media{position:static}.hero.od-hero-full .od-hero-image{position:absolute;top:0;bottom:0;right:0;left:12%;z-index:-2;margin:0;width:auto}.hero.od-hero-full .od-hero-image picture,.hero.od-hero-full .od-hero-image img{display:block;width:100%;height:100%}.hero.od-hero-full .od-hero-image img{object-fit:cover;object-position:right 40%;filter:saturate(.88) brightness(.93) contrast(1.03);border-radius:0;box-shadow:none}.hero.od-hero-full::before{content:"";position:absolute;inset:0;z-index:-1;pointer-events:none;background:linear-gradient(90deg,#0d3326 0%,#0d3326 13%,#0e3428eb 26%,#103a2cb8 40%,#103a2c66 54%,#103a2c2e 70%,#103a2c38 100%),linear-gradient(180deg,#0a2a1f59 0%,#0a2a1f00 22%,#0a2a1f00 68%,#0a2a1f8c 100%),radial-gradient(ellipse 75% 85% at 72% 48%,#0a2a1f00 55%,#0a2a1f8c 100%)}.hero.od-hero-full .hero-copy{padding:0;max-width:520px}.hero.od-hero-full .pill-label{background:#ffffff14;border-color:#ffffff38;color:#dff5ea}.hero.od-hero-full .pill-label .icon{color:#7ee2b0}.hero.od-hero-full h1{color:#fff;font-size:clamp(36px,3.5vw,52px);margin:20px 0 16px;text-shadow:0 2px 18px #0003}.hero.od-hero-full h1 span{color:#7ee2b0}.hero.od-hero-full .hero-copy>p:not(.tiny){color:#e4f1eb;font-size:17px;line-height:1.55}.hero.od-hero-full .od-rdc-benefits span{color:#fff}.hero.od-hero-full .od-rdc-benefits .icon{color:#7ee2b0}.hero.od-hero-full .hero-buttons>.od-hero-primary{background:#1f9d5c;color:#fff;box-shadow:0 14px 30px -12px #000a}.hero.od-hero-full .hero-buttons>.od-hero-primary:hover{background:#23ad66}.hero.od-hero-full .od-hero-price{color:#e4f1eb}.hero.od-hero-full .od-hero-price strong{color:#fff}.hero.od-hero-full .hero-copy>p.tiny{color:#c3d9cf}@media(max-width:820px){.hero.od-hero-full{display:block;min-height:0;padding:26px 0 0;background:#123c2e}.hero.od-hero-full::before{display:none}.hero.od-hero-full>.hero-layout{grid-template-columns:1fr}.hero.od-hero-full .hero-media{position:relative;order:7;margin:22px -17px 0;width:auto;max-width:none}.hero.od-hero-full .od-hero-image{position:relative;inset:auto;left:auto;z-index:0}.hero.od-hero-full .od-hero-image img{height:auto;object-fit:initial}.hero.od-hero-full .od-hero-image::after{content:"";position:absolute;inset:0;background:linear-gradient(#123c2e 0%,#123c2e00 30%,#123c2e00 72%,#0a2a1f73 100%),radial-gradient(ellipse 80% 75% at 60% 55%,#0a2a1f00 55%,#0a2a1f73 100%);pointer-events:none}.hero.od-hero-full .hero-copy>p.tiny{order:6;margin:12px 0 0}}.od-deliver-visual{margin:0 auto 34px;max-width:880px}.od-deliver-visual img{display:block;width:100%;height:auto;border-radius:18px;box-shadow:0 16px 34px -24px #214a3b66}@media(max-width:820px){.od-deliver-visual{margin-bottom:22px}}
</style>
<?=od_meta_pixel_head('inicio')?>
<!-- Start of Clickmax SDK Code -->
<script>
(()=>{let e="diogo-project-32188320",c="/d9kV8_kTPVQCLA3ps5ysL",t=window;if(!t.cxs){function s(e,...c){t._cx?t._cx.callMethod.apply(t._cx,[e,...c]):t.cxs.queue.push([e,...c])}s.queue=[],t.cxs=s;{let t=encodeURIComponent,s=document,n=`https://api.clickmax.io/sdk/script.js?ps=${t(e)}&pg=${t(c)}`,p="script",i=s.createElement(p);i.async=!0,i.src=n;let a=s.getElementsByTagName(p)[0];a.parentNode.insertBefore(i,a)}}cxs("init",e,c)})();

cxs('track', 'page_view');
</script>
</head>
<body class="sales">
<noscript><img height="1" width="1" style="display: none" src="https://api.clickmax.io/tr/diogo-project-32188320?ty=page_view&pg=%2Fd9kV8_kTPVQCLA3ps5ysL&pl=%7B%22noscript%22%3A1%7D"/></noscript>
<!-- End of Clickmax SDK Code -->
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
<header class="site-nav"><div class="wrap nav-inner"><a href="?page=inicio" class="logo" aria-label="Odonto em Dia, início"><img class="brand-mark" src="assets/favicon.svg?v=9" width="30" height="30" alt=""><span>odonto<span class="logo-accent">emdia</span><small>GESTÃO DOCUMENTAL</small></span></a><nav aria-label="Navegação principal"><a href="#metodo">Como funciona</a><a href="#entrega">O que recebo</a><a href="#duvidas">Perguntas</a></nav><div class="nav-actions"><a href="?page=entrar" class="text-login">Entrar</a><a href="?page=checkout" class="btn btn-small">Acessar a plataforma <?=si('arrow')?></a></div></div></header>
<main>
<section class="hero od-hero-static od-hero-full"><div class="wrap hero-layout">
<div class="hero-copy">
 <div class="pill-label"><?=si('shield')?> PLATAFORMA ODONTOLÓGICA · RDC 1.002/2025</div>
 <h1>Prepare seu consultório para as exigências da Anvisa, <span>sem complicação.</span></h1>
 <p>Esqueça os arquivos soltos de Word e Canva. Tenha uma plataforma que orienta cada etapa, automatiza o preenchimento e analisa possíveis pendências com base nas normas da Anvisa.</p>
 <div class="hero-footline od-rdc-benefits"><span><?=si('check')?> Direcionamento do início à impressão</span><span><?=si('check')?> Preenchimento inteligente, sem retrabalho</span><span><?=si('check')?> Pasta sanitária personalizada e organizada</span></div>
 <div class="hero-buttons"><a class="btn btn-large od-hero-primary" href="?page=checkout">QUERO MEU ACESSO <?=si('arrow')?></a></div>
 <div class="od-hero-price">Apenas <strong>R$ 67</strong>. Sem mensalidade.</div>
 <p class="tiny">Modelos de referência para adaptar e revisar com o responsável técnico.</p>
</div>
<div class="hero-media">
<figure class="od-hero-image">
 <picture><source media="(max-width: 820px)" type="image/avif" srcset="assets/hero-full-m-720.avif?v=1 720w, assets/hero-full-m-1050.avif?v=1 1050w" sizes="100vw" width="1050" height="882"><source media="(max-width: 820px)" type="image/webp" srcset="assets/hero-full-m-720.webp?v=1 720w, assets/hero-full-m-1050.webp?v=1 1050w" sizes="100vw" width="1050" height="882"><source media="(max-width: 820px)" srcset="assets/hero-full-m-720.jpg?v=1 720w, assets/hero-full-m-1050.jpg?v=1 1050w" sizes="100vw" width="1050" height="882"><source type="image/avif" srcset="assets/hero-full-960.avif?v=1 960w, assets/hero-full-1440.avif?v=1 1440w, assets/hero-full-1670.avif?v=1 1670w" sizes="100vw"><source type="image/webp" srcset="assets/hero-full-960.webp?v=1 960w, assets/hero-full-1440.webp?v=1 1440w, assets/hero-full-1670.webp?v=1 1670w" sizes="100vw"><img src="assets/hero-full-1440.jpg?v=1" srcset="assets/hero-full-960.jpg?v=1 960w, assets/hero-full-1440.jpg?v=1 1440w, assets/hero-full-1670.jpg?v=1 1670w" sizes="100vw" width="1670" height="942" alt="Dentista com a pasta documental Odonto em Dia aberta no POP de esterilização e o notebook mostrando o painel de gestão da conformidade sanitária RDC 1.002/2025" fetchpriority="high" decoding="async"></picture>
</figure>
</div>
</div></section>
<section class="od-benefit-ribbon" aria-label="Recursos incluídos no kit"><div class="od-benefit-viewport"><div class="od-benefit-track"><div class="od-benefit-group"><span class="od-benefit-item"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m10 9 5 3-5 3z"/></svg><span>Videoaulas passo a passo</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('monitor')?><span>Até 2 consultórios</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('file')?><span>30 modelos editáveis</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('search')?><span>Análise documental</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('clipboard')?><span>Pasta A4 personalizada</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('download')?><span>Atlas Visual de bônus</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('spark')?><span>Mini site de bônus</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('book')?><span>Trilha guiada</span><i aria-hidden="true"></i></span></div><div class="od-benefit-group" aria-hidden="true"><span class="od-benefit-item"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m10 9 5 3-5 3z"/></svg><span>Videoaulas passo a passo</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('monitor')?><span>Até 2 consultórios</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('file')?><span>30 modelos editáveis</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('search')?><span>Análise documental</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('clipboard')?><span>Pasta A4 personalizada</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('download')?><span>Atlas Visual de bônus</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('spark')?><span>Mini site de bônus</span><i aria-hidden="true"></i></span><span class="od-benefit-item"><?=si('book')?><span>Trilha guiada</span><i aria-hidden="true"></i></span></div></div></div><button class="od-benefit-pause" type="button" aria-label="Pausar faixa de benefícios" aria-pressed="false" title="Pausar faixa"><span aria-hidden="true"></span></button></section>
<section class="space od-compare-v1" id="comparativo-rdc" aria-labelledby="od-compare-title"><div class="wrap">
<div class="section-heading centered"><span class="sec-label">COMPARE A ENTREGA</span><h2 id="od-compare-title">Antes de comprar seu kit RDC, <em>entenda a diferença.</em></h2><p>Receber modelos separados exige que você cuide da edição e da organização. No Odonto em Dia, essas etapas ficam reunidas na mesma plataforma.</p></div>
<div class="od-compare-shell"><table class="od-compare-table"><thead><tr><th scope="col">O que você recebe</th><th scope="col">Kits de arquivos avulsos</th><th scope="col">Odonto em Dia</th></tr></thead><tbody>
<tr><th scope="row">Documentos editáveis</th><td><span class="od-compare-neutral" aria-label="Sim">✓</span></td><td><span class="od-compare-check" style="--od-delay:0ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Editor em uma plataforma integrada</th><td><span class="od-compare-no" aria-label="Não incluído">−</span></td><td><span class="od-compare-check" style="--od-delay:85ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Preenchimento guiado com dados da clínica</th><td><span class="od-compare-no" aria-label="Não incluído">−</span></td><td><span class="od-compare-check" style="--od-delay:170ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Histórico de versões</th><td><span class="od-compare-no" aria-label="Não incluído">−</span></td><td><span class="od-compare-check" style="--od-delay:255ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Trilha de implementação</th><td><span class="od-compare-no" aria-label="Não incluído">−</span></td><td><span class="od-compare-check" style="--od-delay:340ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Análise automática com referências normativas da Anvisa</th><td><span class="od-compare-no" aria-label="Não incluído">−</span></td><td><span class="od-compare-check" style="--od-delay:425ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Montagem integrada da pasta A4</th><td><span class="od-compare-no" aria-label="Não incluído">−</span></td><td><span class="od-compare-check" style="--od-delay:510ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
<tr><th scope="row">Videoaula passo a passo</th><td><span class="od-compare-varies">Varia</span></td><td><span class="od-compare-check" style="--od-delay:595ms" aria-label="Incluído"><?=si('check')?></span></td></tr>
</tbody></table></div><p class="od-compare-note">Comparação com kits que entregam apenas arquivos avulsos. As funcionalidades de outras soluções podem variar.</p>
<div class="od-compare-ray"><span class="od-ray-symbol"><?=si('search')?></span><div><span class="sec-label">ANÁLISE AUTOMÁTICA INTEGRADA</span><h3>Saiba o que precisa revisar antes de imprimir.</h3><p>O sistema confere o preenchimento dos documentos, aponta possíveis pendências e apresenta as referências da RDC 1.002 relacionadas ao modelo. Você sabe o que revisar antes de imprimir.</p></div></div>
<div class="od-compare-cta"><a class="btn btn-large" href="?page=checkout">QUERO ADEQUAR MEU CONSULTÓRIO <?=si('arrow')?></a></div>
</div></section>
<section class="od-showcase space" id="metodo" aria-labelledby="od-showcase-heading">
  <div class="wrap">
    <div class="od-showcase-heading">
      <span class="sec-label">Do editor online à pasta impressa</span>
      <h2 id="od-showcase-heading">Do documento à pasta sanitária <em>em três etapas.</em></h2>
      
    </div>
    <div class="od-showcase-layout">
      <?php if (is_file(dirname(__DIR__) . '/assets/rdc-hero.mp4')): ?>
      <figure class="od-showcase-media od-showcase-demo" id="demonstracao">
        <div class="od-demo-video"><video id="rdcHeroVideo" controls muted loop playsinline preload="none" width="960" height="540" aria-label="Demonstração do Odonto em Dia" <?php if (is_file(__DIR__ . '/assets/rdc-hero-poster.webp')): ?>poster="assets/rdc-hero-poster.webp"<?php else: ?>poster="assets/materiais-plataforma.webp"<?php endif; ?>><source src="/assets/rdc-hero.mp4" type="video/mp4"></video></div>
        <figcaption>Demonstração da plataforma. Reprodução automática sem som; use os controles para ouvir ou pausar.</figcaption>
      </figure>
      <?php else: ?>
      <figure class="od-showcase-media">
        <div class="od-showcase-photo">
          <img src="assets/odonto-clinica-plataforma-pasta-editorial.webp?v=1" width="1672" height="941" loading="lazy" decoding="async" alt="Cena ilustrativa: dentista satisfeito em consultório moderno, tablet com biblioteca documental e pasta A4 impressa em verde institucional.">
          <span class="od-showcase-photo-tag"><?=si('check')?> Plataforma + pasta A4</span>
        </div>
        <figcaption>Imagem ilustrativa. Produto digital; a impressão é feita pelo usuário.</figcaption>
      </figure>
      <?php endif; ?>
      <div class="od-showcase-story">
        <article class="od-showcase-step">
          <span class="od-showcase-step-label"><b>01</b> Prepare no editor</span>
          <h3>Personalize sem começar tudo do zero.</h3>
          <p>Comece pela autoavaliação de 15 pontos. Escolha um dos 30 modelos, preencha os dados da clínica e personalize o documento.</p>
          <span class="od-showcase-step-foot"><?=si('file')?> Biblioteca e versões salvas</span>
        </article>
        <article class="od-showcase-step">
          <span class="od-showcase-step-label"><b>02</b> Confira o que falta</span>
          <h3>Tenha clareza antes da revisão técnica.</h3>
          <p>Use a análise de preenchimento, acompanhe pendências e consulte as referências normativas relacionadas.</p>
          <span class="od-showcase-step-foot"><?=si('clipboard')?> Trilha guiada e acompanhamento</span>
        </article>
        <article class="od-showcase-step">
          <span class="od-showcase-step-label"><b>03</b> Monte a pasta A4</span>
          <h3>Prepare a versão para impressão.</h3>
          <p>Reúna os documentos com capa, índice e divisórias. Após revisão técnica, imprima ou salve em PDF.</p>
          <span class="od-showcase-step-foot"><?=si('book')?> Pasta digital pronta para montar</span>
        </article>
        <div class="od-showcase-end">
          <strong>Tudo isso dentro da plataforma Odonto em Dia.</strong>
          
          <a class="btn btn-large" href="?page=checkout">Acessar a plataforma por R$ 67 <?=si('arrow')?></a>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="space deliver" id="entrega"><div class="wrap">
<div class="section-heading centered"><span class="sec-label">O QUE VOCÊ RECEBE</span><h2>30 materiais editáveis <em>em um só acesso.</em></h2></div>
<figure class="od-deliver-visual"><picture><source type="image/avif" srcset="assets/conformidade-hero-800.avif?v=1 800w, assets/conformidade-hero-1200.avif?v=1 1200w, assets/conformidade-hero-1672.avif?v=1 1672w" sizes="(max-width: 940px) 92vw, 880px"><source type="image/webp" srcset="assets/conformidade-hero-800.webp?v=1 800w, assets/conformidade-hero-1200.webp?v=1 1200w, assets/conformidade-hero-1672.webp?v=1 1672w" sizes="(max-width: 940px) 92vw, 880px"><img src="assets/conformidade-hero-1200.jpg?v=1" srcset="assets/conformidade-hero-800.jpg?v=1 800w, assets/conformidade-hero-1200.jpg?v=1 1200w, assets/conformidade-hero-1672.jpg?v=1 1672w" sizes="(max-width: 940px) 92vw, 880px" width="1672" height="941" loading="lazy" decoding="async" alt="Plataforma Odonto em Dia: painel de conformidade, plano de prevenção e controle de infecção e pasta documental RDC 1.002/2025"></picture></figure>
<div class="deliver-grid"><article class="deliver-highlight"><span class="mini-label"><?=si('monitor')?> INCLUÍDO NOS R$ 67</span><h3>Seu ambiente de trabalho documental</h3><div class="deliver-highlight-list"><span><?=si('check')?> Editor online com preenchimento guiado</span><span><?=si('check')?> Histórico de versões e análise de preenchimento</span><span><?=si('check')?> 17 frentes de acompanhamento, com responsáveis e prazos</span><span><?=si('check')?> Autoavaliação inicial de 15 pontos e videoaulas</span><span><?=si('check')?> Exportação para Word e impressão em PDF</span></div><a href="?page=amostra" class="inline-link">Ver uma amostra real de documento <?=si('arrow')?></a></article>
<div class="deliver-side"><article><span class="small-icon"><?=si('file')?></span><div><strong>18 POPs</strong><p>Higienização, esterilização, processamento de produtos, resíduos e segurança.</p></div></article><article><span class="small-icon"><?=si('clipboard')?></span><div><strong>7 planos estruturados</strong><p>PSP, PP-IRAS, PGRSS, PGTS, água, educação permanente e manutenção.</p></div></article><article><span class="small-icon"><?=si('book')?></span><div><strong>2 materiais de SDBPF</strong><p>Mapa de requisitos do artigo 113 e modelo de manual-mestre.</p></div></article><article><span class="small-icon"><?=si('list')?></span><div><strong>2 materiais de formulários e 1 guia</strong><p>Controles, termo de ciência e roteiro de implantação.</p></div></article></div></div>
</div></section>
<section class="od-novidades" id="novidades" aria-labelledby="od-nov-title"><div class="wrap">
 <div class="od-nov-head"><span class="od-nov-seal"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 2.6 7.4L22 12l-7.4 2.6L12 22l-2.6-7.4L2 12l7.4-2.6Z"/></svg>Novidade na plataforma</span><h2 id="od-nov-title">Seus documentos escritos <em>a partir das respostas da sua clínica.</em></h2><p>Você responde perguntas rápidas e a plataforma escreve os campos de cada documento. Depois é só conferir e levar ao RT.</p></div>
 <div class="od-nov-grid">
  <article class="od-nov-card"><span class="od-nov-tag">Nova função · incluída nos R$ 67</span><h3>Geração dos 30 documentos</h3><p>Perguntas com botões, sem digitar. Os POPs e planos saem personalizados, com os pontos que só a clínica sabe marcados para você completar.</p>
   <div class="od-nov-mock" aria-hidden="true"><div class="od-nov-mock-top"><span>ESCREVENDO SEUS DOCUMENTOS</span><span>30/30</span></div><div class="od-nov-bar"><i></i></div><div class="od-nov-docs"><span>PGRSS</span><span>POP Esterilização</span><span>Manual SDBPF</span><span>POP Limpeza</span><span>PSP</span><span>POP EPI</span></div></div></article>
  <article class="od-nov-card is-ia"><span class="od-nov-tag">Opcional · R$ 27 à parte</span><h3>Refinar com IA</h3><p>Um clique reescreve qualquer campo: mais claro, mais completo ou adaptado à sua rotina. Você compara e só aplica se quiser.</p>
   <div class="od-nov-mock od-nov-compare" aria-hidden="true"><div class="before"><b>Seu texto</b>Lixo separado nas salas e recolhido pela empresa.</div><div class="after"><b>Sugestão da IA</b>Os resíduos são separados no momento da geração, em coletores identificados em cada consultório, e entregues à empresa de coleta contratada.</div></div></article>
 </div>
 <div class="od-nov-foot"><a href="?page=demo-geracao">Ver a geração funcionando <?=si('arrow')?></a><small>O Refinar com IA é um adicional opcional: pode ser incluído no checkout ou contratado depois, dentro da plataforma. Os textos gerados são minutas e continuam exigindo a revisão do responsável técnico.</small></div>
</div></section>
<section class="od-minisite-bonus od-atlas-bonus space" id="bonus-atlas" aria-labelledby="bonus-atlas-title">
 <div class="wrap od-bonus-layout od-bonus-reverse">
  <figure class="od-bonus-visual"><img src="assets/atlas-visual-mapas-1200.webp" srcset="assets/atlas-visual-mapas-800.webp 800w, assets/atlas-visual-mapas-1200.webp 1200w, assets/atlas-visual-mapas-1672.webp 1672w" sizes="(max-width:760px) 92vw, 600px" width="1672" height="941" alt="Capa do Atlas Visual da RDC 1.002/2025 com exemplos de páginas dos guias 11 e 26" loading="lazy" decoding="async"><figcaption>Imagem ilustrativa do material digital em PDF.</figcaption></figure>
  <div class="od-bonus-copy"><span class="od-bonus-kicker"><?=si('book')?> BÔNUS INCLUÍDO SEM CUSTO EXTRA</span><h2 id="bonus-atlas-title">Leve também o <em>Atlas Visual da RDC 1.002/2025.</em></h2><p>40 guias visuais em PDF que resumem os temas da norma, da estrutura do consultório ao processamento dos materiais, para consultar no dia a dia e treinar a equipe.</p><ul><li><?=si('check')?> Cada guia indica os artigos da RDC de referência</li><li><?=si('check')?> Quadros “Na prática” e “Ponto de atenção” em todos os guias</li><li><?=si('check')?> Índice clicável, para imprimir ou consultar no celular</li></ul><p class="od-bonus-included">Incluído no Kit RDC, com download na área de membros. Material educativo: a aplicação deve ser validada com o responsável técnico.</p></div>
 </div>
</section>
<section class="od-minisite-bonus space" id="bonus-minisite" aria-labelledby="bonus-minisite-title">
 <div class="wrap od-bonus-layout">
  <figure class="od-bonus-visual"><img src="/assets/minisite-preview.webp" alt="Prévia do modelo de mini site odontológico para personalizar com os dados da clínica" loading="lazy" decoding="async"><figcaption>Modelo ilustrativo, personalizável no editor.</figcaption></figure>
  <div class="od-bonus-copy"><span class="od-bonus-kicker"><?=si('spark')?> BÔNUS INCLUÍDO SEM CUSTO EXTRA</span><h2 id="bonus-minisite-title">Seu consultório também ganha <em>um mini site profissional.</em></h2><p>Divulgue seus tratamentos e facilite o contato de novos pacientes com uma página própria, personalizável na área de membros.</p><ul><li><?=si('check')?> Visual adaptado ao celular</li><li><?=si('check')?> Sua identidade visual, tratamentos e galeria</li><li><?=si('check')?> Localização e contato pelo WhatsApp</li></ul><p class="od-bonus-included">Incluído no Kit RDC. Não precisa comprar o editor de mini sites separadamente.</p></div>
 </div>
</section>
<section class="od-testimonial-section space" id="depoimento-amanda" aria-labelledby="od-testimonial-title"><div class="wrap">
 <div class="od-testimonial-heading"><h2 id="od-testimonial-title">Depoimento de cliente</h2></div>
 <figure class="od-testimonial-proof od-testimonial-natural">
   <div class="od-testimonial-stars" aria-hidden="true"><svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true"><path fill="currentColor" d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg><svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true"><path fill="currentColor" d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg><svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true"><path fill="currentColor" d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg><svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true"><path fill="currentColor" d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg><svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true"><path fill="currentColor" d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></div>
   <div class="od-testimonial-print-crop"><img src="assets/cliente-depoimento-print.webp?v=2" width="572" height="344" alt="Mensagem de depoimento da cliente no Instagram, com foto de perfil." loading="lazy" decoding="async"></div>
 </figure>
</div></section>
<section class="offer-section od-offer-final" id="oferta" aria-labelledby="od-offer-title">
 <div class="wrap od-offer-wrap">
  <header class="od-offer-heading">
   <h2 id="od-offer-title">Comece a organizar<br class="od-offer-break"> a documentação da sua clínica.</h2>
   <p>Economize o trabalho de criar e organizar cada documento do zero.</p>
  </header>
  <div class="pricing od-final-price-card">
   <div class="od-offer-brand"><img src="assets/favicon.svg?v=9" width="30" height="30" alt=""><span>odonto<b>emdia</b></span></div>
   <h3>Kit RDC 1.002</h3>
   <div class="od-final-price" aria-label="67 reais"><span class="od-currency">R$</span><strong>67</strong><span class="od-cents">,00</span></div>
   <p class="od-offer-billing">Pagamento único. Sem mensalidade ou renovação automática.</p>
   <div class="od-offer-included">
    <ul>
     <li><?=si('check')?> <span>30 modelos com editor online</span></li>
     <li><?=si('check')?> <span>Análise automática de preenchimento e referências normativas</span></li>
     <li><?=si('check')?> <span>Pasta A4 personalizada para revisão e impressão</span></li>
     <li><?=si('check')?> <span>Trilha guiada e videoaulas</span></li>
     <li><?=si('check')?> <span>1 ano de atualizações</span></li>
     <li class="od-offer-bonus"><?=si('check')?> <span><b>Bônus:</b> Atlas Visual da RDC, 40 guias em PDF</span></li>
     <li class="od-offer-bonus"><?=si('check')?> <span><b>Bônus:</b> mini site profissional da clínica</span></li>
    </ul>
   </div>
   <a class="btn btn-large btn-block od-final-buy" href="?page=checkout">QUERO MEU ACESSO <?=si('arrow')?></a>
   <div class="od-final-trust"><?=si('lock')?> <span>Pagamento seguro pelo Mercado Pago<br>Acesso após a confirmação do pagamento</span></div>
   <p class="od-final-optional">Autoinspeção 360 ampliada: adicional opcional.</p>
  </div>
 </div>
</section>
<section class="space faq" id="duvidas"><div class="wrap"><div class="section-heading centered"><span class="sec-label">PERGUNTAS FREQUENTES</span><h2>O que saber antes de comprar.</h2></div><div class="faq-list">
<details><summary>Tenho duas clínicas. Preciso comprar duas vezes?</summary><p>Não. Uma única compra permite cadastrar até dois consultórios na mesma conta. Em “Meus consultórios”, você alterna entre as unidades, cada uma com seus próprios dados, documentos, registros e identidade visual.</p></details>
<details><summary>Preciso pagar mensalidade? Por quanto tempo tenho acesso?</summary><p>O pagamento de R$ 67 é único e dá acesso à plataforma por 12 meses. Não há mensalidade nem renovação automática.</p></details>
<details><summary>Como recebo meu acesso após a compra?</summary><p>Use um e-mail válido no checkout. <?=od_mp_ready()?'Após a confirmação do pagamento pelo Mercado Pago, você recebe as instruções de acesso nesse e-mail. Se não encontrar a mensagem, confira o spam ou use a opção de recuperação na página de entrada.':'A etapa de pagamento está em configuração; o checkout informa a disponibilidade.'?></p></details>
<details><summary>Preciso saber mexer no Word ou no Canva?</summary><p>Não. O editor funciona no navegador, com preenchimento guiado e versões salvas. Você pode acessar pelo computador ou celular, sem instalar programas. A plataforma também conta com videoaulas e uma trilha para orientar os primeiros passos.</p></details>
<details><summary>Posso personalizar os documentos com os dados da minha clínica?</summary><p>Sim. Você pode adaptar os modelos às rotinas do consultório, preencher os dados cadastrais e usar a identidade visual da clínica na pasta documental. As versões ficam salvas para continuar o trabalho depois.</p></details>
<details><summary>Consigo imprimir os documentos ou salvar em PDF?</summary><p>Sim. Monte a pasta A4 com capa, índice e divisórias, personalize os documentos e, após a revisão técnica, imprima ou salve em PDF. Também é possível exportar os documentos em Word (DOCX). O kit é digital; não há envio de pasta física.</p></details>
<details><summary>Já tenho alguns POPs. O kit ainda vale a pena?</summary><p>Você pode usar a biblioteca de 30 modelos como referência, consultar as normas relacionadas e organizar os documentos que precisa adaptar. A trilha e a conferência de preenchimento ajudam a identificar pontos que merecem atenção, sem precisar recomeçar toda a organização.</p></details>
<details><summary>O sistema deixa minha clínica regularizada automaticamente?</summary><p>A análise automática aponta possíveis pendências de preenchimento e apresenta referências normativas relacionadas ao modelo. Os documentos precisam ser adaptados, revisados e aprovados pelo responsável técnico.</p></details>
<details><summary>Preciso comprar a Autoinspeção 360 para usar o kit?</summary><p>Não. O kit principal de R$ 67 já inclui a autoavaliação inicial de 15 pontos, a biblioteca, o editor e a montagem da pasta. A Autoinspeção 360 ampliada, com 45 verificações e relatório interno, é opcional e não equivale a uma inspeção sanitária oficial.</p></details>
<details><summary>E se eu tiver dúvidas depois de comprar?</summary><p>Você encontra a central de suporte na área de membros, onde pode enviar dúvidas sobre o acesso, a plataforma e os materiais. A equipe poderá responder pelo e-mail cadastrado.</p></details>
<details><summary>Posso solicitar o cancelamento da compra?</summary><p>Sim. Os termos de uso preveem o direito de arrependimento de 7 dias para compras online. Para solicitar, utilize o canal de atendimento informado no comprovante da contratação. <a href="?page=termos">Consulte os termos de uso.</a></p></details>
<details id="base-legal"><summary>Quais são as referências normativas da plataforma?</summary><p>O Odonto em Dia utiliza referências públicas da Anvisa, sem vínculo, endosso ou certificação de órgãos públicos. Consulte as fontes oficiais e a aplicabilidade das normas com o responsável técnico.</p><p><a href="https://anvisalegis.datalegis.net/action/ActionDatalegis.php?acao=abrirTextoAto&amp;cod_menu=8499&amp;cod_modulo=293&amp;link=S&amp;numeroAto=00001002&amp;orgao=RDC%2FDC%2FANVISA%2FMS&amp;seqAto=000&amp;tipo=RDC&amp;valorAno=2025" target="_blank" rel="noopener noreferrer">Consultar RDC Anvisa 1.002/2025</a></p><p><a href="https://www.gov.br/anvisa/pt-br/assuntos/servicosdesaude/projeto-de-melhoria-do-processo-de-inspecao-sanitaria-em-servicos-de-saude-e-de-interesse-para-a-saude/harmonizacao-de-roteiros-objetivos-de-inspecao-roi/confira-os-materiais-disponibilizados-roi-planilhas-sintese-e-links-de-limesurvey" target="_blank" rel="noopener noreferrer">Consultar roteiro oficial de inspeção odontológica</a></p></details>
</div></div></section>
</main>
<footer class="site-footer"><div class="wrap footer-flex"><div><a href="?page=inicio" class="footer-brand"><img class="footer-mark" src="assets/favicon.svg?v=9" width="26" height="26" alt=""> odonto<span>emdia</span></a><p>Ferramenta auxiliar de organização documental odontológica.<br>Sem vínculo, endosso ou certificação da Anvisa, CRO ou órgãos fiscalizadores.</p><p>Já é cliente? O suporte está disponível na sua área de membros.</p></div><div class="footer-links"><a href="#entrega">Ver materiais</a><a href="?page=entrar">Entrar</a><a href="mailto:contato@odontonegocios.com">Contato: contato@odontonegocios.com</a><a href="#base-legal">Base normativa</a><a href="?page=termos">Termos de uso</a><a href="?page=politica-privacidade">Privacidade</a><span>© 2026 Odonto em Dia</span></div></div></footer>
<div class="mobile-sticky"><span><small>Pagamento único</small><b>R$ 67</b></span><a href="?page=checkout" class="btn">QUERO ACESSAR A PLATAFORMA <?=si('arrow')?></a></div>
<script>(function(){var s=document.getElementById('comparativo-rdc');if(!s||!('IntersectionObserver' in window))return;var o=new IntersectionObserver(function(entries){if(entries.some(function(e){return e.isIntersecting})){s.classList.add('od-compare-active');o.disconnect()}},{threshold:0.12});o.observe(s)})();</script>
<script>(function(){var figure=document.querySelector('.od-hero-product');if(!figure)return;var button=figure.querySelector('.od-scan-toggle');if(!button)return;var paused=false,visible=true;function sync(){figure.classList.toggle('od-motion-paused',paused||!visible||document.hidden)}button.addEventListener('click',function(){paused=!paused;button.setAttribute('aria-pressed',String(paused));button.title=paused?'Retomar animação':'Pausar animação';button.setAttribute('aria-label',paused?'Retomar animação da demonstração':'Pausar animação da demonstração');sync()});if('IntersectionObserver' in window){new IntersectionObserver(function(entries){visible=entries[0].isIntersecting;sync()},{threshold:0.05}).observe(figure)}document.addEventListener('visibilitychange',sync);sync()})();</script>

<script>(function(){var d=document.getElementById('base-legal');if(!d)return;function openLegal(){if(location.hash==='#base-legal')d.open=true}document.querySelectorAll('a[href="#base-legal"]').forEach(function(a){a.addEventListener('click',function(){d.open=true})});window.addEventListener('hashchange',openLegal);openLegal()})();</script>
<script>(function(){
 var v=document.getElementById('rdcHeroVideo');if(!v)return;
 var motion=window.matchMedia('(prefers-reduced-motion: reduce)');
 var visible=false,userPaused=false,observerPause=false,autoPending=false;
 v.muted=true;
 function sync(){
  if(!visible||document.hidden){if(!v.paused||autoPending){observerPause=true;v.pause();}return;}
  if(motion.matches||userPaused||!v.paused||autoPending)return;
  observerPause=false;autoPending=true;
  var p=v.play();
  if(p&&typeof p.then==='function'){p.then(function(){autoPending=false;if(!visible||document.hidden){observerPause=true;v.pause();}}).catch(function(){autoPending=false;});}else{autoPending=false;}
 }
 v.addEventListener('pause',function(){if(observerPause){observerPause=false;return;}if(visible&&!document.hidden&&!autoPending&&!v.ended)userPaused=true;});
 v.addEventListener('play',function(){userPaused=false;observerPause=false;});
 if('IntersectionObserver' in window){new IntersectionObserver(function(entries){var e=entries[0];if(e.intersectionRatio>=.35)visible=true;else if(e.intersectionRatio<.1)visible=false;sync();},{threshold:[0,.1,.35]}).observe(v);}
 else{function measure(){var r=v.getBoundingClientRect(),h=window.innerHeight||document.documentElement.clientHeight;var ratio=Math.max(0,Math.min(r.bottom,h)-Math.max(r.top,0))/Math.max(1,r.height);if(ratio>=.35)visible=true;else if(ratio<.1)visible=false;sync();}window.addEventListener('scroll',measure,{passive:true});window.addEventListener('resize',measure);measure();}
 document.addEventListener('visibilitychange',sync);
 if(motion.addEventListener)motion.addEventListener('change',function(){if(motion.matches&&!v.paused){observerPause=true;v.pause();}else sync();});
})();</script>
<script>(function(){var r=document.querySelector('.od-benefit-ribbon');if(!r)return;var b=r.querySelector('.od-benefit-pause'),t=r.querySelector('.od-benefit-track');if(!b||!t)return;var paused=false,visible=true;function sync(){t.style.animationPlayState=paused||!visible||document.hidden?'paused':''}b.addEventListener('click',function(){paused=!paused;b.setAttribute('aria-pressed',String(paused));b.setAttribute('aria-label',paused?'Retomar faixa de benefícios':'Pausar faixa de benefícios');b.title=paused?'Retomar faixa':'Pausar faixa';r.classList.toggle('od-benefits-paused',paused);sync()});if('IntersectionObserver' in window)new IntersectionObserver(function(e){visible=e[0].isIntersecting;sync()},{threshold:0}).observe(r);document.addEventListener('visibilitychange',sync);sync()})();</script>
</body>
</html>