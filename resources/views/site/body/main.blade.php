<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SMKTY — Seu Parceiro de Crescimento</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400&display=swap" rel="stylesheet">
<style>
:root {
  --bg:#0B0F1A; --bg2:#111827; --bg3:#161D2E; --bg4:#1C2438;
  --ink:#F0F4FF; --ink2:#CBD5E1; --ink3:#7C8FAB;
  --accent:#6EE7B7; --accent2:#34D399; --accent-dark:#059669;
  --accent-pale:rgba(110,231,183,0.08); --accent-light:rgba(110,231,183,0.22);
  --gold:#FCD34D; --gold-pale:rgba(252,211,77,0.09);
  --border:rgba(255,255,255,0.07); --border2:rgba(110,231,183,0.25);
  --shadow:0 4px 24px rgba(0,0,0,0.4); --shadow-lg:0 16px 56px rgba(0,0,0,0.5);
  --r:14px; --rs:9px;
}
*{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--ink);overflow-x:hidden;}
h1,h2,h3{font-family:'Fraunces',serif;font-weight:600;line-height:1.1;color:var(--ink);}
h1{font-size:clamp(42px,5.2vw,74px);}
h2{font-size:clamp(30px,3.6vw,50px);}
h3{font-size:20px;}
p{color:var(--ink2);line-height:1.8;}
em{font-style:italic;color:var(--accent);}
strong{color:var(--ink);}
section{padding:96px 60px;}
.container{max-width:1140px;margin:0 auto;}
.label{display:inline-flex;align-items:center;gap:8px;font-family:'DM Mono',monospace;font-size:10px;letter-spacing:3.5px;text-transform:uppercase;color:var(--accent);margin-bottom:16px;}
.label::before{content:'';display:block;width:16px;height:1px;background:var(--accent);}
.btn{display:inline-flex;align-items:center;gap:8px;padding:13px 28px;border-radius:var(--rs);font-size:14px;font-weight:700;cursor:pointer;transition:all .2s;text-decoration:none;border:none;font-family:'DM Sans',sans-serif;}
.btn-primary{background:var(--accent);color:#0B0F1A;}
.btn-primary:hover{background:var(--accent2);transform:translateY(-2px);box-shadow:0 8px 28px rgba(110,231,183,.3);}
.btn-outline{background:transparent;color:var(--accent);border:1.5px solid var(--border2);}
.btn-outline:hover{background:var(--accent-pale);border-color:var(--accent);}
.reveal{opacity:0;transform:translateY(20px);transition:opacity .65s ease,transform .65s ease;}
.reveal.on{opacity:1;transform:translateY(0);}

/* ── NAV ── */
nav{position:fixed;top:0;left:0;right:0;z-index:200;background:rgba(11,15,26,.94);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);padding:0 60px;height:66px;display:flex;align-items:center;justify-content:space-between;}
.logo{font-family:'Fraunces',serif;font-size:21px;font-weight:700;color:var(--accent);letter-spacing:3px;}
.nav-links{display:flex;gap:28px;list-style:none;align-items:center;}
.nav-links a{font-size:13px;color:var(--ink3);text-decoration:none;font-weight:500;transition:color .2s;}
.nav-links a:hover{color:var(--accent);}
.nav-cta{padding:9px 20px;background:var(--accent);color:#0B0F1A;border-radius:var(--rs);font-size:13px;font-weight:700;text-decoration:none;transition:all .2s;}
.nav-cta:hover{background:var(--accent2);transform:translateY(-1px);}

/* ══════════════════════════════════
   1. HERO
══════════════════════════════════ */
#hero{min-height:100vh;display:flex;align-items:center;padding-top:66px;position:relative;overflow:hidden;
  background:radial-gradient(ellipse 70% 55% at 65% 45%,rgba(110,231,183,.06) 0%,transparent 70%),
             radial-gradient(ellipse 40% 35% at 5% 80%,rgba(167,139,250,.04) 0%,transparent 70%),var(--bg);}
.hero-grid{display:grid;grid-template-columns:1fr 1fr;gap:72px;align-items:center;}
.hero-eyebrow{display:inline-flex;align-items:center;gap:9px;background:var(--accent-pale);border:1px solid var(--border2);padding:7px 15px;border-radius:40px;margin-bottom:28px;font-size:12px;color:var(--accent);font-weight:600;letter-spacing:.4px;}
.pulse{width:6px;height:6px;background:var(--accent);border-radius:50%;animation:pulse 2s infinite;}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(1.6)}}
.hero-h1{margin-bottom:22px;animation:fadeUp .8s .2s both;}
.hero-sub{font-size:17px;color:var(--ink2);max-width:500px;line-height:1.85;margin-bottom:36px;animation:fadeUp .8s .4s both;}
.hero-actions{display:flex;gap:12px;flex-wrap:wrap;animation:fadeUp .8s .6s both;}
/* proof bar */
.hero-proof{display:flex;gap:0;margin-top:52px;padding-top:36px;border-top:1px solid var(--border);animation:fadeUp .8s .8s both;}
.proof-item{flex:1;padding-right:20px;border-right:1px solid var(--border);}
.proof-item:last-child{border-right:none;padding-right:0;padding-left:20px;}
.proof-item:nth-child(2){padding-left:20px;}
.proof-num{font-family:'Fraunces',serif;font-size:36px;font-weight:700;color:var(--accent);line-height:1;}
.proof-label{font-size:11px;color:var(--ink3);margin-top:4px;line-height:1.5;}
/* dashboard card */
.hero-visual{background:var(--bg3);border:1px solid var(--border);border-radius:18px;padding:28px;animation:fadeUp .8s .5s both;}
.hv-title{font-size:10px;color:var(--ink3);font-family:'DM Mono',monospace;letter-spacing:2px;text-transform:uppercase;margin-bottom:20px;}
.hv-metric{display:flex;align-items:center;justify-content:space-between;padding:12px 14px;background:var(--bg4);border-radius:var(--rs);margin-bottom:8px;border:1px solid var(--border);}
.hv-metric:last-of-type{margin-bottom:0;}
.hv-metric-label{font-size:12px;color:var(--ink3);}
.hv-metric-val{font-family:'Fraunces',serif;font-size:20px;font-weight:700;color:var(--accent);}
.hv-bar-wrap{margin-top:18px;padding-top:18px;border-top:1px solid var(--border);}
.hv-bar-label{display:flex;justify-content:space-between;font-size:11px;color:var(--ink3);margin-bottom:7px;}
.hv-bar-track{height:5px;background:var(--bg);border-radius:10px;overflow:hidden;}
.hv-bar-fill{height:100%;border-radius:10px;background:linear-gradient(90deg,var(--accent-dark),var(--accent));}
.hv-tag{display:inline-flex;align-items:center;gap:6px;margin-top:14px;background:var(--accent-pale);border:1px solid var(--border2);border-radius:20px;padding:5px 12px;font-size:11px;color:var(--accent);font-weight:600;}

/* ══════════════════════════════════
   2. PROBLEMA (ESPELHO DO CLIENTE)
══════════════════════════════════ */
#problema{background:var(--bg2);border-top:1px solid var(--border);border-bottom:1px solid var(--border);}
.problema-grid{display:grid;grid-template-columns:1fr 1fr;gap:72px;align-items:center;}
.dor-list{display:flex;flex-direction:column;gap:14px;margin-top:8px;}
.dor-item{display:flex;align-items:flex-start;gap:14px;padding:18px 20px;background:var(--bg3);border:1px solid var(--border);border-radius:var(--r);transition:all .2s;}
.dor-item:hover{border-color:rgba(248,113,113,.3);}
.dor-icon{font-size:20px;flex-shrink:0;margin-top:1px;}
.dor-item h4{font-size:14px;font-weight:700;color:var(--ink);margin-bottom:3px;font-family:'DM Sans',sans-serif;}
.dor-item p{font-size:12px;line-height:1.6;color:var(--ink3);}
.problema-cta-box{margin-top:32px;padding:24px;background:var(--accent-pale);border:1px solid var(--border2);border-radius:var(--r);}
.problema-cta-box p{font-size:15px;color:var(--ink);font-weight:500;margin-bottom:16px;}

/* ══════════════════════════════════
   3. COMO RESOLVEMOS (ANTES/DEPOIS)
══════════════════════════════════ */
#solucao{background:var(--bg);}
.solucao-intro{text-align:center;max-width:620px;margin:0 auto 60px;}
.antes-depois{display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:56px;}
.ad-col{border-radius:var(--r);padding:32px 28px;}
.ad-col.antes{background:var(--bg3);border:1px solid var(--border);}
.ad-col.depois{background:linear-gradient(135deg,rgba(6,78,59,.35),rgba(5,150,105,.15));border:1px solid var(--border2);}
.ad-label{font-family:'DM Mono',monospace;font-size:10px;letter-spacing:3px;text-transform:uppercase;margin-bottom:16px;font-weight:700;}
.ad-col.antes .ad-label{color:rgba(248,113,113,.8);}
.ad-col.depois .ad-label{color:var(--accent);}
.ad-col h3{font-size:19px;margin-bottom:20px;}
.ad-col.antes h3{color:var(--ink3);}
.ad-col.depois h3{color:var(--ink);}
.ad-item{display:flex;align-items:flex-start;gap:10px;padding:9px 0;border-bottom:1px solid var(--border);}
.ad-item:last-child{border-bottom:none;padding-bottom:0;}
.ad-ico{font-size:15px;flex-shrink:0;margin-top:2px;}
.ad-text{font-size:13px;line-height:1.6;}
.ad-col.antes .ad-text{color:var(--ink3);}
.ad-col.depois .ad-text{color:var(--ink2);}

/* metodologia steps */
.met-steps{display:grid;grid-template-columns:repeat(5,1fr);gap:0;position:relative;margin-bottom:48px;}
.met-steps::before{content:'';position:absolute;top:27px;left:10%;right:10%;height:1px;background:linear-gradient(90deg,transparent,var(--border2),transparent);z-index:0;}
.met-step{text-align:center;position:relative;z-index:1;padding:0 6px;}
.met-num{width:54px;height:54px;background:var(--bg3);border:2px solid var(--border2);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-family:'Fraunces',serif;font-size:18px;font-weight:700;color:var(--accent);transition:all .3s;}
.met-step:hover .met-num{background:var(--accent);color:#0B0F1A;border-color:var(--accent);}
.met-step h4{font-size:13px;font-weight:700;color:var(--ink);margin-bottom:6px;font-family:'DM Sans',sans-serif;}
.met-step p{font-size:11px;color:var(--ink3);line-height:1.6;}

/* kpi row */
.kpi-row{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;}
.kpi-card{padding:20px 18px;background:var(--bg3);border:1px solid var(--border);border-radius:var(--r);transition:all .2s;}
.kpi-card:hover{border-color:var(--border2);transform:translateY(-3px);}
.kpi-card-icon{font-size:22px;margin-bottom:10px;}
.kpi-card-name{font-size:11px;color:var(--accent);font-family:'DM Mono',monospace;letter-spacing:1px;margin-bottom:4px;}
.kpi-card-desc{font-size:12px;color:var(--ink3);line-height:1.6;}

/* ══════════════════════════════════
   4. SERVIÇOS (TABS COMPACTAS)
══════════════════════════════════ */
#servicos{background:var(--bg2);border-top:1px solid var(--border);border-bottom:1px solid var(--border);}
.servicos-intro{text-align:center;max-width:600px;margin:0 auto 48px;}
.servicos-tabs{display:flex;gap:8px;flex-wrap:wrap;justify-content:center;margin-bottom:40px;}
.stab{padding:9px 20px;background:var(--bg3);border:1px solid var(--border);border-radius:40px;font-size:12px;font-weight:600;color:var(--ink3);cursor:pointer;transition:all .2s;}
.stab:hover{border-color:var(--border2);color:var(--ink);}
.stab.active{background:var(--accent);color:#0B0F1A;border-color:var(--accent);}
.servico-detail{display:none;}
.servico-detail.active{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start;animation:fadeUp .35s ease;}
.sd-num{font-family:'DM Mono',monospace;font-size:9px;letter-spacing:3px;color:var(--accent);margin-bottom:10px;text-transform:uppercase;}
.sd-title{font-family:'Fraunces',serif;font-size:32px;font-weight:700;color:var(--ink);margin-bottom:14px;line-height:1.15;}
.sd-sub{font-size:15px;color:var(--ink2);margin-bottom:22px;line-height:1.8;}
.sd-body{font-size:14px;color:var(--ink2);line-height:1.9;margin-bottom:22px;}
.sd-resultado{display:flex;align-items:flex-start;gap:12px;padding:18px 20px;background:var(--accent-pale);border:1px solid var(--border2);border-radius:var(--rs);}
.sd-resultado-icon{font-size:24px;flex-shrink:0;}
.sd-resultado-label{font-size:10px;font-weight:700;color:var(--accent);text-transform:uppercase;letter-spacing:2px;margin-bottom:3px;}
.sd-resultado-text{font-size:13px;color:var(--ink2);line-height:1.6;}
.sd-kpis{background:var(--bg4);border:1px solid var(--border);border-radius:var(--r);padding:24px;margin-bottom:16px;}
.sd-kpis-title{font-size:10px;color:var(--accent);font-family:'DM Mono',monospace;letter-spacing:2px;text-transform:uppercase;margin-bottom:16px;}
.kpi-item{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);}
.kpi-item:last-child{border-bottom:none;}
.kpi-name{font-size:12px;color:var(--ink3);}
.kpi-val{font-family:'Fraunces',serif;font-size:17px;font-weight:700;color:var(--accent);}
.kpi-dir{font-size:10px;color:var(--accent);font-weight:700;}
.sd-entregas{background:var(--bg4);border:1px solid var(--border);border-radius:var(--r);padding:24px;}
.sd-entregas-title{font-size:10px;color:var(--ink3);font-family:'DM Mono',monospace;letter-spacing:2px;text-transform:uppercase;margin-bottom:14px;}
.entrega-item{display:flex;align-items:flex-start;gap:10px;padding:9px 0;border-bottom:1px solid var(--border);}
.entrega-item:last-child{border-bottom:none;padding-bottom:0;}
.entrega-check{width:18px;height:18px;background:var(--accent-pale);border:1px solid var(--border2);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;}
.entrega-check svg{width:9px;height:9px;stroke:var(--accent);fill:none;stroke-width:2.5;}
.entrega-text{font-size:12px;color:var(--ink2);line-height:1.6;}

/* ══════════════════════════════════
   5. RESULTADO / PROVA SOCIAL
══════════════════════════════════ */
#resultado{background:var(--bg);}
.resultado-intro{text-align:center;max-width:580px;margin:0 auto 56px;}
.resultado-numbers{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:48px;}
.rn-card{text-align:center;padding:32px 20px;background:var(--bg3);border:1px solid var(--border);border-radius:var(--r);transition:all .2s;}
.rn-card:hover{border-color:var(--border2);transform:translateY(-4px);}
.rn-num{font-family:'Fraunces',serif;font-size:48px;font-weight:700;color:var(--accent);line-height:1;margin-bottom:8px;}
.rn-label{font-size:13px;color:var(--ink2);margin-bottom:4px;font-weight:600;}
.rn-sub{font-size:11px;color:var(--ink3);line-height:1.5;}
/* comparativo */
.compare-table{width:100%;border-collapse:collapse;background:var(--bg3);border-radius:var(--r);overflow:hidden;border:1px solid var(--border);}
.compare-table thead th{padding:15px 16px;font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--ink3);text-align:center;background:var(--bg4);border-bottom:1px solid var(--border);}
.compare-table thead th:first-child{text-align:left;}
.compare-table thead th.col-smkty{background:var(--accent);color:#0B0F1A;}
.compare-table tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
.compare-table tbody tr:hover{background:var(--bg4);}
.compare-table td{padding:12px 16px;font-size:12px;color:var(--ink3);text-align:center;vertical-align:middle;}
.compare-table td:first-child{text-align:left;font-weight:500;color:var(--ink2);}
.td-yes{color:var(--accent);font-size:15px;}
.td-no{color:rgba(255,255,255,.15);font-size:15px;}
.td-partial{color:var(--gold);font-size:11px;font-weight:700;}
.td-smkty{background:rgba(110,231,183,.04);}
.compare-cat td{padding:8px 16px;background:rgba(110,231,183,.06);font-size:9px;font-weight:800;letter-spacing:3px;text-transform:uppercase;color:var(--accent);border-bottom:1px solid var(--border);}

/* ══════════════════════════════════
   6. PACOTES (HERO DA OFERTA)
══════════════════════════════════ */
#pacotes{background:var(--bg2);border-top:1px solid var(--border);}
.pacotes-intro{text-align:center;max-width:600px;margin:0 auto 60px;}
.pacotes-intro h2{margin-bottom:14px;}
.pacotes-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;align-items:stretch;margin-bottom:48px;}
.pacote-card{border:1px solid var(--border);border-radius:var(--r);padding:28px 24px;display:flex;flex-direction:column;background:var(--bg3);transition:all .25s;position:relative;}
.pacote-card:hover{border-color:var(--border2);box-shadow:0 12px 48px rgba(0,0,0,.4);transform:translateY(-4px);}
.pacote-card.destaque{background:linear-gradient(155deg,#0D2235 0%,#0F2B45 100%);border-color:var(--border2);transform:scale(1.03);}
.pacote-card.destaque:hover{transform:scale(1.03) translateY(-4px);}
.pacote-badge{position:absolute;top:-13px;left:50%;transform:translateX(-50%);background:var(--accent);color:#0B0F1A;font-size:10px;font-weight:800;letter-spacing:2px;text-transform:uppercase;padding:5px 16px;border-radius:20px;white-space:nowrap;}
.pacote-tier{font-family:'DM Mono',monospace;font-size:9px;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:7px;}
.pacote-nome{font-family:'Fraunces',serif;font-size:30px;font-weight:700;color:var(--ink);margin-bottom:5px;line-height:1;}
.pacote-desc{font-size:12px;color:var(--ink3);margin-bottom:14px;line-height:1.6;}
.pacote-preco{font-family:'Fraunces',serif;font-size:26px;font-weight:700;color:var(--accent);line-height:1;}
.pacote-preco-obs{font-size:10px;color:var(--ink3);margin-bottom:6px;}
.pacote-midia{font-size:10px;background:var(--accent-pale);color:var(--accent);border:1px solid var(--border2);border-radius:20px;padding:3px 11px;display:inline-block;margin-bottom:16px;font-weight:600;}
.pacote-divider{border:none;border-top:1px solid var(--border);margin-bottom:14px;}
.pacote-ideal{font-size:11px;color:var(--ink3);padding:9px 11px;background:rgba(255,255,255,.03);border-radius:var(--rs);border-left:3px solid var(--border2);margin-bottom:14px;line-height:1.6;}
.pacote-features{list-style:none;flex:1;margin-bottom:20px;}
.pacote-features li{font-size:12px;color:var(--ink2);padding:7px 0;border-bottom:1px solid var(--border);display:flex;gap:9px;align-items:flex-start;line-height:1.5;}
.pacote-features li:last-child{border-bottom:none;}
.fi-check{color:var(--accent);flex-shrink:0;margin-top:1px;}
.fi-x{color:rgba(255,255,255,.15);flex-shrink:0;margin-top:1px;}
.fi-x~span{opacity:.3;}
.pacote-btn{width:100%;padding:12px;text-align:center;font-size:12px;font-weight:800;letter-spacing:.4px;cursor:pointer;transition:all .2s;border:none;font-family:'DM Sans',sans-serif;border-radius:var(--rs);}
.pbtn-green{background:var(--accent);color:#0B0F1A;}
.pbtn-green:hover{background:var(--accent2);}
.pbtn-outline{background:transparent;color:var(--accent);border:1.5px solid var(--border2);}
.pbtn-outline:hover{background:var(--accent-pale);}

/* ADDONS */
.addons-section{padding:32px;background:var(--bg4);border-radius:var(--r);border:1px solid var(--border);}
.addons-title{font-size:16px;font-weight:700;margin-bottom:5px;font-family:'Fraunces',serif;}
.addons-sub{font-size:12px;color:var(--ink3);margin-bottom:20px;}
.addons-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;}
.addon-pill{padding:14px 16px;background:var(--bg3);border:1px solid var(--border);border-radius:var(--rs);transition:all .2s;}
.addon-pill:hover{border-color:var(--border2);transform:translateY(-2px);}
.addon-emoji{font-size:20px;margin-bottom:6px;}
.addon-name{font-size:12px;font-weight:600;color:var(--ink);margin-bottom:2px;}
.addon-preco{font-size:11px;color:var(--accent);font-weight:700;font-family:'DM Mono',monospace;}

/* ══════════════════════════════════
   7. QUIZ / DIAGNÓSTICO
══════════════════════════════════ */
#maturidade{background:var(--bg);}
.maturidade-intro{text-align:center;max-width:580px;margin:0 auto 52px;}
.quiz-wrapper{max-width:740px;margin:0 auto;background:var(--bg3);border:1px solid var(--border);border-radius:16px;overflow:hidden;}
.quiz-progress{padding:26px 34px 0;}
.progress-info{display:flex;justify-content:space-between;font-size:11px;color:var(--ink3);margin-bottom:9px;}
.progress-bar{height:4px;background:var(--border);border-radius:10px;}
.progress-fill{height:100%;background:linear-gradient(90deg,var(--accent-dark),var(--accent));border-radius:10px;transition:width .4s ease;}
.quiz-step{display:none;padding:30px 34px 34px;animation:fadeUp .3s ease;}
.quiz-step.active{display:block;}
.quiz-q-num{font-family:'DM Mono',monospace;font-size:10px;letter-spacing:2px;color:var(--accent);margin-bottom:9px;text-transform:uppercase;}
.quiz-question{font-family:'Fraunces',serif;font-size:22px;font-weight:600;color:var(--ink);margin-bottom:5px;line-height:1.3;}
.quiz-hint{font-size:12px;color:var(--ink3);margin-bottom:22px;}
.quiz-options{display:flex;flex-direction:column;gap:9px;}
.quiz-option{display:flex;align-items:flex-start;gap:13px;padding:14px 18px;background:var(--bg4);border:1.5px solid var(--border);border-radius:var(--r);cursor:pointer;transition:all .2s;}
.quiz-option:hover{border-color:var(--border2);}
.quiz-option.selected{border-color:var(--accent);background:var(--accent-pale);}
.quiz-option-letter{width:24px;height:24px;background:var(--bg3);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:var(--ink3);flex-shrink:0;transition:all .2s;}
.quiz-option.selected .quiz-option-letter{background:var(--accent);color:#0B0F1A;}
.quiz-option-title{font-size:13px;font-weight:600;color:var(--ink);margin-bottom:1px;}
.quiz-option-desc{font-size:11px;color:var(--ink3);line-height:1.5;}
.quiz-nav{display:flex;justify-content:space-between;align-items:center;padding:20px 34px;border-top:1px solid var(--border);background:var(--bg4);}
.quiz-nav-back{background:none;border:none;font-size:12px;color:var(--ink3);cursor:pointer;padding:9px 16px;border-radius:var(--rs);transition:all .2s;font-family:'DM Sans',sans-serif;font-weight:500;}
.quiz-nav-back:hover{background:var(--bg3);color:var(--ink);}
.quiz-nav-next{padding:11px 26px;background:var(--accent);color:#0B0F1A;border:none;border-radius:var(--rs);font-size:12px;font-weight:800;cursor:pointer;transition:all .2s;font-family:'DM Sans',sans-serif;}
.quiz-nav-next:hover{background:var(--accent2);}
.quiz-nav-next:disabled{opacity:.3;cursor:not-allowed;}
#quiz-result{display:none;padding:40px 34px;text-align:center;}
#quiz-result.show{display:block;animation:fadeUp .5s ease;}
.result-icon{font-size:48px;margin-bottom:14px;}
.result-score-label{font-family:'DM Mono',monospace;font-size:9px;letter-spacing:3px;color:var(--accent);text-transform:uppercase;margin-bottom:9px;}
.result-nivel{display:inline-block;background:var(--accent-pale);border:1px solid var(--border2);color:var(--accent);font-size:10px;font-weight:700;letter-spacing:1.5px;padding:4px 14px;border-radius:20px;margin-bottom:12px;}
.result-titulo{font-family:'Fraunces',serif;font-size:28px;font-weight:700;color:var(--ink);margin-bottom:9px;}
.result-desc{font-size:14px;color:var(--ink2);max-width:480px;margin:0 auto 24px;line-height:1.8;}
.result-pacote-box{background:var(--accent);border-radius:var(--r);padding:22px 32px;max-width:440px;margin:0 auto 24px;display:flex;align-items:center;gap:16px;text-align:left;}
.result-pacote-label{font-size:9px;color:rgba(11,15,26,.6);text-transform:uppercase;letter-spacing:2px;font-weight:700;margin-bottom:2px;}
.result-pacote-nome{font-family:'Fraunces',serif;font-size:28px;font-weight:700;color:#0B0F1A;margin-bottom:2px;}
.result-pacote-desc{font-size:12px;color:rgba(11,15,26,.7);line-height:1.5;}
.result-pacote-icon{font-size:36px;flex-shrink:0;}
.result-insights{background:var(--bg4);border:1px solid var(--border);border-radius:var(--r);padding:20px 24px;max-width:520px;margin:0 auto 24px;text-align:left;}
.result-insights h4{font-size:13px;font-weight:700;color:var(--ink);margin-bottom:10px;}
.insight-item{display:flex;align-items:flex-start;gap:9px;margin-bottom:9px;}
.insight-item:last-child{margin-bottom:0;}
.insight-dot{width:5px;height:5px;background:var(--accent);border-radius:50%;margin-top:7px;flex-shrink:0;}
.insight-text{font-size:12px;color:var(--ink2);line-height:1.7;}
.result-actions{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;}
.quiz-restart{background:none;border:none;font-size:11px;color:var(--ink3);cursor:pointer;text-decoration:underline;margin-top:12px;font-family:'DM Sans',sans-serif;display:block;width:100%;}

/* ══════════════════════════════════
   8. EQUITY (SEPARADO E EXCLUSIVO)
══════════════════════════════════ */
#equity{
  background:linear-gradient(150deg,#07111F 0%,#0C1A30 50%,#07111F 100%);
  position:relative;overflow:hidden;
  border-top:2px solid rgba(252,211,77,.2);
}
.equity-glow{position:absolute;top:-100px;left:50%;transform:translateX(-50%);width:900px;height:400px;background:radial-gradient(ellipse,rgba(252,211,77,.05) 0%,transparent 70%);pointer-events:none;}
.equity-glow2{position:absolute;bottom:-150px;right:-200px;width:500px;height:500px;background:radial-gradient(ellipse,rgba(167,139,250,.04) 0%,transparent 70%);pointer-events:none;}
/* separador visual */
.equity-separator{text-align:center;padding:0 60px;position:relative;z-index:1;}
.equity-separator-inner{display:inline-flex;align-items:center;gap:16px;background:rgba(252,211,77,.08);border:1px solid rgba(252,211,77,.2);border-radius:40px;padding:10px 24px;margin-bottom:64px;}
.equity-separator-dot{width:8px;height:8px;background:var(--gold);border-radius:50%;animation:pulse2 2s infinite;}
@keyframes pulse2{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(1.5)}}
.equity-separator-text{font-size:12px;color:var(--gold);font-weight:700;letter-spacing:2px;text-transform:uppercase;}
/* layout */
.equity-header{text-align:center;max-width:720px;margin:0 auto 64px;position:relative;z-index:1;}
.equity-badge{display:inline-flex;align-items:center;gap:8px;background:rgba(252,211,77,.1);border:1px solid rgba(252,211,77,.3);padding:7px 16px;border-radius:40px;margin-bottom:24px;font-size:11px;color:var(--gold);font-weight:700;letter-spacing:1px;text-transform:uppercase;}
.equity-header h2{color:var(--ink);margin-bottom:18px;}
.equity-header p{font-size:16px;color:var(--ink2);line-height:1.85;max-width:620px;margin:0 auto;}
/* cards grid */
.equity-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;position:relative;z-index:1;margin-bottom:48px;}
.equity-card{border-radius:var(--r);padding:32px 28px;border:1px solid rgba(252,211,77,.15);background:rgba(252,211,77,.04);transition:all .25s;}
.equity-card:hover{border-color:rgba(252,211,77,.3);transform:translateY(-4px);}
.equity-card.destaque-equity{background:rgba(252,211,77,.08);border-color:rgba(252,211,77,.3);}
.equity-card-icon{font-size:32px;margin-bottom:16px;}
.equity-card h3{font-size:18px;color:var(--ink);margin-bottom:10px;}
.equity-card p{font-size:13px;color:var(--ink2);line-height:1.75;}
/* processo */
.equity-processo{background:rgba(252,211,77,.05);border:1px solid rgba(252,211,77,.15);border-radius:var(--r);padding:40px;position:relative;z-index:1;margin-bottom:48px;}
.equity-processo-title{font-size:11px;color:var(--gold);font-family:'DM Mono',monospace;letter-spacing:2.5px;text-transform:uppercase;margin-bottom:32px;text-align:center;}
.equity-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;position:relative;}
.equity-steps::before{content:'';position:absolute;top:24px;left:12%;right:12%;height:1px;background:linear-gradient(90deg,transparent,rgba(252,211,77,.3),transparent);}
.equity-step{text-align:center;position:relative;z-index:1;}
.equity-step-num{width:48px;height:48px;background:rgba(252,211,77,.1);border:1px solid rgba(252,211,77,.3);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-family:'Fraunces',serif;font-size:18px;font-weight:700;color:var(--gold);transition:all .3s;}
.equity-step:hover .equity-step-num{background:var(--gold);color:#07111F;}
.equity-step h4{font-size:13px;font-weight:700;color:var(--ink);margin-bottom:6px;font-family:'DM Sans',sans-serif;}
.equity-step p{font-size:11px;color:var(--ink3);line-height:1.6;}
/* criterios */
.equity-criterios{display:grid;grid-template-columns:1fr 1fr;gap:24px;position:relative;z-index:1;margin-bottom:40px;}
.eq-crit-box{background:rgba(252,211,77,.04);border:1px solid rgba(252,211,77,.15);border-radius:var(--r);padding:28px;}
.eq-crit-title{font-size:11px;color:var(--gold);font-family:'DM Mono',monospace;letter-spacing:2px;text-transform:uppercase;margin-bottom:16px;}
.eq-crit-item{display:flex;align-items:flex-start;gap:10px;margin-bottom:12px;}
.eq-crit-item:last-child{margin-bottom:0;}
.eq-crit-icon{font-size:15px;flex-shrink:0;margin-top:1px;}
.eq-crit-text{font-size:13px;color:var(--ink2);line-height:1.6;}
.eq-crit-text strong{color:var(--ink);}
/* cta equity */
.equity-cta{text-align:center;position:relative;z-index:1;}
.equity-cta-box{display:inline-flex;flex-direction:column;align-items:center;gap:16px;background:rgba(252,211,77,.06);border:1px solid rgba(252,211,77,.2);border-radius:var(--r);padding:36px 48px;}
.equity-cta h3{font-size:24px;color:var(--ink);margin-bottom:6px;}
.equity-cta p{font-size:14px;color:var(--ink3);margin-bottom:4px;}
.btn-gold{background:var(--gold);color:#07111F;border:none;font-weight:800;}
.btn-gold:hover{background:#FBBF24;transform:translateY(-2px);box-shadow:0 8px 28px rgba(252,211,77,.25);}
.equity-disclaimer{font-size:11px;color:var(--ink3);margin-top:12px;max-width:480px;text-align:center;line-height:1.7;padding:12px 16px;background:rgba(0,0,0,.2);border-radius:var(--rs);border-top:1px solid rgba(252,211,77,.1);}

/* ══════════════════════════════════
   9. CONTATO
══════════════════════════════════ */
#contato{background:var(--bg3);border-top:1px solid var(--border);}
.contato-inner{display:grid;grid-template-columns:1fr 1.15fr;gap:64px;align-items:start;}
.contato-left h2{margin-bottom:16px;}
.contato-left p{margin-bottom:24px;font-size:15px;}
.contato-pontos{list-style:none;display:flex;flex-direction:column;gap:11px;}
.contato-pontos li{display:flex;align-items:center;gap:11px;font-size:13px;color:var(--ink2);}
.contato-pontos li::before{content:'✓';width:20px;height:20px;background:var(--accent-pale);border:1px solid var(--border2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;color:var(--accent);flex-shrink:0;font-weight:800;}
.form-card{background:var(--bg4);border:1px solid var(--border);border-radius:var(--r);padding:36px 32px;}
.form-title{font-family:'Fraunces',serif;font-size:22px;color:var(--ink);margin-bottom:4px;}
.form-sub{font-size:12px;color:var(--ink3);margin-bottom:24px;}
.form-group{margin-bottom:16px;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
label{display:block;font-size:11px;font-weight:600;color:var(--ink2);margin-bottom:5px;letter-spacing:.3px;}
label span{color:#F87171;}
input,select,textarea{width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:var(--rs);font-size:13px;color:var(--ink);font-family:'DM Sans',sans-serif;transition:border-color .2s,box-shadow .2s;background:var(--bg3);outline:none;appearance:none;}
input:focus,select:focus,textarea:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(110,231,183,.1);}
input::placeholder,textarea::placeholder{color:var(--ink3);}
textarea{resize:vertical;min-height:80px;}
select{cursor:pointer;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath fill='%237C8FAB' d='M5 6L0 0h10z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 11px center;padding-right:30px;}
option{background:var(--bg3);}
.form-submit{width:100%;padding:14px;background:var(--accent);color:#0B0F1A;border:none;border-radius:var(--rs);font-size:14px;font-weight:800;cursor:pointer;transition:all .2s;font-family:'DM Sans',sans-serif;margin-top:6px;}
.form-submit:hover{background:var(--accent2);transform:translateY(-1px);box-shadow:0 8px 24px rgba(110,231,183,.25);}
.form-privacy{font-size:10px;color:var(--ink3);text-align:center;margin-top:9px;}
.form-success{display:none;text-align:center;padding:40px 20px;}
.form-success.show{display:block;animation:fadeUp .4s ease;}
.form-success h3{font-family:'Fraunces',serif;font-size:24px;color:var(--accent);margin:14px 0 7px;}
.form-success p{font-size:13px;color:var(--ink2);}

footer{background:#060A14;padding:40px 60px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:18px;border-top:1px solid var(--border);}
.footer-logo{font-family:'Fraunces',serif;font-size:19px;font-weight:700;color:var(--accent);letter-spacing:3px;}
.footer-tagline{font-size:11px;color:var(--ink3);margin-top:3px;}
.footer-links{display:flex;gap:22px;}
.footer-links a{font-size:11px;color:var(--ink3);text-decoration:none;transition:color .2s;}
.footer-links a:hover{color:var(--accent);}
.footer-copy{font-size:10px;color:rgba(255,255,255,.2);}

/* DIVISOR SECTION */
.section-divider{height:1px;background:linear-gradient(90deg,transparent,var(--border2),transparent);margin:0 60px;}

@keyframes fadeUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}

@media(max-width:1200px){
  .pacotes-grid,.equity-grid,.resultado-numbers{grid-template-columns:1fr 1fr;}
  .pacote-card.destaque{transform:none;}
  .kpi-row{grid-template-columns:1fr 1fr;}
}
@media(max-width:1024px){
  section{padding:68px 22px;}
  nav{padding:0 22px;}
  .nav-links{display:none;}
  .hero-grid,.problema-grid,.antes-depois,.servico-detail.active,.equity-criterios,.contato-inner{grid-template-columns:1fr;}
  .met-steps,.equity-steps{grid-template-columns:1fr 1fr;gap:20px;}
  .met-steps::before,.equity-steps::before{display:none;}
  .pacotes-grid{grid-template-columns:1fr 1fr;}
  .addons-grid{grid-template-columns:1fr 1fr;}
  .form-row{grid-template-columns:1fr;}
  footer{padding:32px 22px;flex-direction:column;align-items:flex-start;}
}
</style>
</head>

<body>
    
    @include('site.body.navbar')
    
    @yield('container')
    @include('site.body.contact')
    
    @include('site.body.footer')
 
<script>
const obs=new IntersectionObserver(entries=>{entries.forEach((e,i)=>{if(e.isIntersecting)setTimeout(()=>e.target.classList.add('on'),i*70);});},{threshold:.07});
document.querySelectorAll('.reveal').forEach(el=>obs.observe(el));

function showServico(idx,tab){
  document.querySelectorAll('.stab').forEach(t=>t.classList.remove('active'));
  document.querySelectorAll('.servico-detail').forEach(d=>d.classList.remove('active'));
  tab.classList.add('active');
  document.querySelectorAll('.servico-detail')[idx].classList.add('active');
}

let cur=1,tot=6,ans={};
function updateProgress(){
  const p=Math.round(((cur-1)/tot)*100);
  document.getElementById('progress-fill').style.width=p+'%';
  document.getElementById('q-label').textContent=`Diagnóstico — etapa ${cur} de ${tot}`;
  document.getElementById('q-pct').textContent=p+'% concluído';
  document.getElementById('btn-back').style.visibility=cur>1?'visible':'hidden';
}
function selectOption(el){
  el.closest('.quiz-step').querySelectorAll('.quiz-option').forEach(o=>o.classList.remove('selected'));
  el.classList.add('selected');
  ans[cur]=parseInt(el.dataset.val);
  document.getElementById('btn-next').disabled=false;
}
function quizNext(){
  if(!ans[cur])return;
  if(cur===tot){showResult();return;}
  document.querySelector(`.quiz-step[data-step="${cur}"]`).classList.remove('active');
  cur++;
  document.querySelector(`.quiz-step[data-step="${cur}"]`).classList.add('active');
  document.getElementById('btn-next').disabled=!ans[cur];
  document.getElementById('btn-next').textContent=cur===tot?'Ver meu diagnóstico →':'Próxima →';
  updateProgress();
  document.querySelector('.quiz-wrapper').scrollIntoView({behavior:'smooth',block:'start'});
}
function quizBack(){
  if(cur<=1)return;
  document.querySelector(`.quiz-step[data-step="${cur}"]`).classList.remove('active');
  cur--;
  document.querySelector(`.quiz-step[data-step="${cur}"]`).classList.add('active');
  document.getElementById('btn-next').disabled=false;
  document.getElementById('btn-next').textContent=cur===tot?'Ver meu diagnóstico →':'Próxima →';
  updateProgress();
}
function showResult(){
  let s=0;for(let i=1;i<=tot;i++)s+=(ans[i]||1);const avg=s/tot;
  document.querySelectorAll('.quiz-step').forEach(q=>q.style.display='none');
  document.getElementById('quiz-nav').style.display='none';
  document.getElementById('progress-fill').style.width='100%';
  document.getElementById('q-label').textContent='Diagnóstico concluído';
  document.getElementById('q-pct').textContent='100% concluído';
  const r=document.getElementById('quiz-result');r.classList.add('show');
  let d;
  if(avg<=1.5)d={icon:'🌱',nivel:'Nível 1 — Digital Iniciante',titulo:'Vamos construir sua presença digital do zero — do jeito certo.',desc:'Seu negócio ainda não tem estrutura de marketing digital. O Launch foi feito para isso: gerar os primeiros leads com setup rápido e resultado em dias.',pIcon:'🚀',pNome:'Launch',pDesc:'Meta Ads + LP de captação + leads no WhatsApp. Rápido e direto.',insights:['Criar sua presença em mídia paga com o mínimo de setup necessário','Gerar leads diretamente no WhatsApp sem precisar de site complexo','Entender qual público responde melhor à sua oferta antes de escalar']};
  else if(avg<=2.2)d={icon:'📱',nivel:'Nível 2 — Digital em Estruturação',titulo:'Hora de sair do improviso e ter uma base que escala.',desc:'Você já tentou algumas ações, mas falta consistência. O Starter vai organizar sua presença, definir o cliente ideal e criar uma operação que gera resultado previsível todo mês.',pIcon:'⚡',pNome:'Starter',pDesc:'Diagnóstico + 1 canal + LP inclusa + rastreamento + reunião mensal.',insights:['Definir com precisão quem é seu cliente ideal e como falar com ele','Montar sua primeira campanha com estrutura real de funil','Saber quanto custa cada lead e qual canal funciona melhor para você']};
  else if(avg<=3.0)d={icon:'📈',nivel:'Nível 3 — Digital Ativo',titulo:'Você já roda. Agora vamos escalar com dados e eficiência.',desc:'Você tem campanhas rodando, mas poderia extrair muito mais. O Growth integra todos os canais, estrutura CRM e cria um ciclo de crescimento com análise real de CAC, LTV e ROAS mês a mês.',pIcon:'🔥',pNome:'Growth',pDesc:'3 canais + CRM + automação + BI + análise de CAC/LTV + LP trimestral.',insights:['Integrar dados de mídia, CRM e vendas em um único dashboard executivo','Escalar investimento com segurança sabendo o retorno real de cada canal','Criar projeções confiáveis para decisões estratégicas de crescimento']};
  else d={icon:'🏆',nivel:'Nível 4 — Digital Maduro',titulo:'Você está pronto para escala máxima. Vamos ser sócios.',desc:'Sua operação tem maturidade. O Scale traz a SMKTY como CMO externo com pele no jogo — automação avançada, todos os canais e modelo de parceria com possibilidade de Equity Media.',pIcon:'🚀',pNome:'Scale',pDesc:'Time completo + CMO externo + automação avançada + possibilidade de Equity Media.',insights:['Automação que escala sem aumentar custo proporcionalmente','Modelagem de crescimento para decisões de expansão com segurança','Modelo Equity Media disponível para avaliação — crescemos juntos, literalmente']};
  document.getElementById('r-icon').textContent=d.icon;
  document.getElementById('r-nivel').textContent=d.nivel;
  document.getElementById('r-titulo').textContent=d.titulo;
  document.getElementById('r-desc').textContent=d.desc;
  document.getElementById('r-pacote-icon').textContent=d.pIcon;
  document.getElementById('r-pacote-nome').textContent=d.pNome;
  document.getElementById('r-pacote-desc').textContent=d.pDesc;
  document.getElementById('r-insights').innerHTML=d.insights.map(i=>`<div class="insight-item"><div class="insight-dot"></div><div class="insight-text">${i}</div></div>`).join('');
  r.scrollIntoView({behavior:'smooth',block:'center'});
}
function restartQuiz(){
  cur=1;for(let k in ans)delete ans[k];
  document.getElementById('quiz-result').classList.remove('show');
  document.querySelectorAll('.quiz-step').forEach(s=>{s.style.display='';s.classList.remove('active');s.querySelectorAll('.quiz-option').forEach(o=>o.classList.remove('selected'));});
  document.getElementById('quiz-nav').style.display='';
  document.querySelector('.quiz-step[data-step="1"]').classList.add('active');
  document.getElementById('btn-next').disabled=true;
  document.getElementById('btn-next').textContent='Próxima →';
  updateProgress();
  document.querySelector('.quiz-wrapper').scrollIntoView({behavior:'smooth',block:'start'});
}
function submitForm(){
  document.getElementById('form-body').style.display='none';
  document.getElementById('form-success').classList.add('show');
}
</script>
</body>
</html>
