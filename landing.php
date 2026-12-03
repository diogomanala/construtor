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
<header class="site-nav"><div class="wrap nav-inner"><a href="?page=inicio" class="logo" aria-label="Odonto em Dia, início"><img class="brand-mark" src="assets/favicon.svg?v=9" width="30" height="30" alt=""><span>odonto<span class="logo-accent">emdia</span><small>GESTÃO DOCUMENTAL</small></span></a><nav aria-label="Navegação principal"><a href="#metodo">Como funciona</a><a href="#entrega">O que recebo</a><a href="#duvidas">Perguntas</a></nav><div class="nav-actions"><a href="?page=entrar" class="text-login">Entrar</a><a href="?page=checkout" class="btn btn-small">Acessar a plataforma <?=si('arrow')?></a></div></div></header>
<main>
<section class="hero od-hero-static"><div class="wrap hero-layout">
<div class="hero-copy">
 <div class="pill-label"><?=si('shield')?> PLATAFORMA ODONTOLÓGICA · RDC 1.002/2025</div>
 <h1>Prepare seu consultório para as exigências da Anvisa <span>com muito menos trabalho.</span></h1>
 <p>Em vez de receber dezenas de arquivos Word e links do Canva, tenha uma plataforma que personaliza seus documentos, identifica possíveis pendências automaticamente com base nas referências da RDC 1.002 e organiza sua pasta sanitária.</p>
 <div class="hero-footline od-rdc-benefits"><span><?=si('check')?> 30 modelos com preenchimento inteligente</span><span><?=si('check')?> Análise automática integrada às referências normativas</span><span><?=si('check')?> Pasta sanitária personalizada para revisão e impressão</span></div>
 <div class="hero-buttons"><a class="btn btn-large od-hero-primary" href="?page=checkout">QUERO ADEQUAR MEU CONSULTÓRIO <?=si('arrow')?></a></div>
 <div class="od-hero-price">Toda a plataforma por <strong>R$ 67</strong>. Sem mensalidade.</div>
 <p class="tiny">Modelos de referência para adaptar e revisar com o responsável técnico. A plataforma não certifica conformidade sanitária.</p>
</div>
<div class="hero-media<?=is_file(__DIR__ . '/assets/odonto-motion-provisorio.gif')?' od-hero-gif-active':''?>">
<?php if (is_file(__DIR__ . '/assets/odonto-motion-provisorio.gif')): ?>
<figure class="od-hero-gif">
 <div class="od-hero-gif-stage"><img src="assets/odonto-motion-provisorio.gif?v=1" width="543" height="457" alt="Ilustração animada: documentos no sistema, conferência de preenchimento e montagem da pasta sanitária." decoding="async" fetchpriority="high"><canvas width="543" height="457" hidden aria-hidden="true"></canvas></div>
 <figcaption>Simulação visual ilustrativa. Consulte as referências normativas na plataforma e revise com o responsável técnico. <button type="button" class="od-gif-toggle" aria-pressed="false">Pausar animação</button></figcaption>
</figure>
<?php endif; ?>
<figure class="od-hero-product" aria-label="Ilustração do editor documental, da conferência de preenchimento, das referências normativas da Anvisa e da organização da pasta A4">
 <div class="od-product-scene">
  <div class="od-product-halo"></div><div class="od-stage-floor" aria-hidden="true"></div>
  <div class="od-product-device" aria-hidden="true">
   <div class="od-product-screen">
    <div class="od-product-browser"><i></i><i></i><i></i><span><?=si('lock')?> odontonegocios.com/rdc</span></div>
    <div class="od-product-app">
     <div class="od-product-side"><div class="od-product-brand"><img src="assets/favicon.svg?v=9" alt="" width="24" height="24"><b>odonto<span>emdia</span></b></div><small>GESTÃO DOCUMENTAL</small><div><?=si('monitor')?> Visão geral</div><div class="od-product-selected"><?=si('book')?> Biblioteca documental</div><div><?=si('file')?> Meus documentos</div><div><?=si('clipboard')?> Pasta documental</div><div><?=si('user')?> Minha clínica</div></div>
     <div class="od-product-main"><div class="od-product-kicker">BIBLIOTECA / EDITOR</div><h3>POP de esterilização</h3><div class="od-product-meta"><span>Minuta em elaboração</span><span>Versão 1</span></div>
      <div class="od-product-workspace">
       <div class="od-product-paper"><div class="od-product-paperhead"><span>ODONTO EM DIA</span><b>POP</b></div><strong>Processamento de produtos para saúde</strong><small>Procedimento operacional padrão</small><div class="od-product-line"></div><div class="od-product-line"></div><div class="od-product-line short"></div><div class="od-scan-field od-scan-field-ok"><h4>Dados da clínica <span class="od-scan-tick"><?=si('check')?></span></h4><div class="od-product-line"></div><div class="od-product-line short"></div></div><div class="od-scan-field od-scan-field-pending"><h4>Responsável técnico</h4><div class="od-scan-empty"><span>CRO não preenchido</span><b>!</b></div></div><div class="od-product-scan"><i></i></div></div>
       <div class="od-product-review"><div class="od-product-review-title"><?=si('search')?> Conferência de preenchimento</div><div class="od-scan-status"><span class="od-scan-status-run"><i></i> Analisando preenchimento</span><span class="od-scan-status-done"><?=si('check')?> Conferência concluída</span></div><div class="od-scan-progress"><i></i></div><div class="od-product-alert"><?=si('clipboard')?> <span>1 pendência de exemplo<br><small>Informe nome e CRO do responsável técnico.</small></span></div><div class="od-product-ref"><?=si('book')?> <span>Referências oficiais<br><b>RDC 1.002/2025</b><small>Consulte as normas relacionadas</small></span></div><div class="od-product-review-note">Revisão técnica necessária</div></div>
      </div>
     </div>
    </div>
   </div><div class="od-laptop-hinge"></div><div class="od-laptop-keydeck"><div class="od-laptop-keys"></div><div class="od-laptop-trackpad"></div></div><div class="od-product-base"></div>
  </div>
  <div class="od-transform-sheets" aria-hidden="true">
   <div class="od-fly-sheet od-fly-sheet-a"><small>ODONTO EM DIA · POP</small><strong>Processamento de produtos para saúde</strong><i></i><i></i><i></i><em>Minuta para revisão</em></div>
   <div class="od-fly-sheet od-fly-sheet-b"><small>ODONTO EM DIA · PLANO</small><strong>Gerenciamento de resíduos</strong><i></i><i></i><i></i><em>Minuta para revisão</em></div>
   <div class="od-fly-sheet od-fly-sheet-c"><small>ODONTO EM DIA · SDBPF</small><strong>Documentação da clínica</strong><i></i><i></i><i></i><em>Minuta para revisão</em></div>
  </div>
  <div class="od-binder-stage" aria-hidden="true">
   <div class="od-binder-shadow"></div>
   <div class="od-binder">
    <div class="od-binder-back"></div>
    <div class="od-binder-spine"><b>ODONTO EM DIA</b><span>RDC 1.002/2025</span><i></i></div>
    <div class="od-binder-pages">
     <div class="od-binder-index"><small>GESTÃO DOCUMENTAL</small><strong>Índice</strong><span><b>01</b> POPs</span><span><b>02</b> Planos</span><span><b>03</b> SDBPF</span><span><b>04</b> Formulários</span><em>Revisão pelo responsável técnico</em></div>
     <div class="od-binder-tab od-tab-a">POPs</div><div class="od-binder-tab od-tab-b">Planos</div><div class="od-binder-tab od-tab-c">SDBPF</div><div class="od-binder-tab od-tab-d">Registros</div>
     <i class="od-binder-ring od-ring-a"></i><i class="od-binder-ring od-ring-b"></i><i class="od-binder-ring od-ring-c"></i>
    </div>
    <div class="od-binder-cover"><div class="od-binder-foil"></div><div class="od-binder-brand"><img src="assets/favicon.svg?v=9" width="32" height="32" alt=""><span>odonto<b>emdia</b><small>GESTÃO DOCUMENTAL</small></span></div><div class="od-binder-cover-title"><span>RDC ANVISA 1.002/2025</span><strong>Pasta<br>documental</strong><small>Documentos da sua clínica</small></div><div class="od-binder-cover-foot"><span>POPs · Planos · SDBPF</span><b>A4</b></div></div>
   </div>
  </div>
  <div class="od-motion-phase" aria-hidden="true"><span class="od-phase-one">01 · Análise automática</span><span class="od-phase-two">02 · Pendências e referências</span><span class="od-phase-three">03 · Sua pasta para revisão e impressão</span></div>
  <div class="od-product-card od-product-card-one"><?=si('file')?><div><strong>Sem arquivos soltos</strong><small>Word e Canva não são necessários</small></div></div>
  <div class="od-product-card od-product-card-two"><?=si('search')?><div><strong>Análise automática</strong><small>Referências normativas da Anvisa</small></div></div>
  <div class="od-product-card od-product-card-three"><?=si('clipboard')?><div><strong>Pasta sanitária personalizada</strong><small>Organize, revise e imprima</small></div></div>
 </div>
 <figcaption class="od-motion-caption">Demonstração ilustrativa. Pasta digital para revisão e impressão pelo usuário. <button type="button" class="od-scan-toggle" aria-pressed="false" aria-label="Pausar animação da demonstração">Pausar animação</button></figcaption>
</figure>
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
<?php if (is_file(dirname(__DIR__) . '/assets/rdc-hero.mp4')): ?>
<section class="space" id="demonstracao" aria-labelledby="od-demo-title"><div class="wrap">
 <div class="section-heading centered"><span class="sec-label">DEMONSTRAÇÃO DA PLATAFORMA</span><h2 id="od-demo-title">Veja como funciona <em>na prática.</em></h2><p>Conheça a biblioteca, a organização dos documentos e os recursos da plataforma. Aperte o play para assistir.</p></div>
 <div class="od-demo-video"><video id="rdcHeroVideo" controls playsinline preload="none" width="960" height="540" aria-label="Demonstração do Odonto em Dia" <?php if (is_file(__DIR__ . '/assets/rdc-hero-poster.webp')): ?>poster="assets/rdc-hero-poster.webp"<?php else: ?>poster="assets/materiais-plataforma.webp"<?php endif; ?>><source src="/assets/rdc-hero.mp4" type="video/mp4"></video></div>
</div></section>
<?php endif; ?>
</main>
<footer class="site-footer"><div class="wrap footer-flex"><div><a href="?page=inicio" class="footer-brand"><img class="footer-mark" src="assets/favicon.svg?v=9" width="26" height="26" alt=""> odonto<span>emdia</span></a><p>Ferramenta auxiliar de organização documental odontológica.<br>Sem vínculo, endosso ou certificação da Anvisa, CRO ou órgãos fiscalizadores.</p><p>Já é cliente? O suporte está disponível na sua área de membros.</p></div><div class="footer-links"><a href="#entrega">Ver materiais</a><a href="?page=entrar">Entrar</a><a href="mailto:contato@odontonegocios.com">Contato: contato@odontonegocios.com</a><a href="#base-legal">Base normativa</a><a href="?page=termos">Termos de uso</a><a href="?page=politica-privacidade">Privacidade</a><span>© 2026 Odonto em Dia</span></div></div></footer>
<div class="mobile-sticky"><span><small>Pagamento único</small><b>R$ 67</b></span><a href="?page=checkout" class="btn">QUERO ACESSAR A PLATAFORMA <?=si('arrow')?></a></div>
<script>(function(){var s=document.getElementById('comparativo-rdc');if(!s||!('IntersectionObserver' in window))return;var o=new IntersectionObserver(function(entries){if(entries.some(function(e){return e.isIntersecting})){s.classList.add('od-compare-active');o.disconnect()}},{threshold:0.12});o.observe(s)})();</script>
<script>(function(){var figure=document.querySelector('.od-hero-product');if(!figure)return;var button=figure.querySelector('.od-scan-toggle');if(!button)return;var paused=false,visible=true;function sync(){figure.classList.toggle('od-motion-paused',paused||!visible||document.hidden)}button.addEventListener('click',function(){paused=!paused;button.setAttribute('aria-pressed',String(paused));button.textContent=paused?'Retomar animação':'Pausar animação';button.setAttribute('aria-label',paused?'Retomar animação da demonstração':'Pausar animação da demonstração');sync()});if('IntersectionObserver' in window){new IntersectionObserver(function(entries){visible=entries[0].isIntersecting;sync()},{threshold:0.05}).observe(figure)}document.addEventListener('visibilitychange',sync);sync()})();</script>
<script>(function(){var f=document.querySelector('.od-hero-gif');if(!f)return;var i=f.querySelector('img'),c=f.querySelector('canvas'),b=f.querySelector('button'),src=i.getAttribute('src'),paused=false;b.addEventListener('click',function(){if(!paused){if(!i.complete||!i.naturalWidth)return;try{c.getContext('2d').drawImage(i,0,0,c.width,c.height)}catch(e){return}c.hidden=false;i.hidden=true;i.removeAttribute('src')}else{i.setAttribute('src',src);i.hidden=false;c.hidden=true}paused=!paused;b.setAttribute('aria-pressed',String(paused));b.textContent=paused?'Retomar animação':'Pausar animação'});i.addEventListener('error',function(){if(paused||!i.getAttribute('src'))return;var p=f.closest('.hero-media');p.classList.remove('od-hero-gif-active');f.hidden=true;f.style.display='none'})})();</script>
</body>
</html>