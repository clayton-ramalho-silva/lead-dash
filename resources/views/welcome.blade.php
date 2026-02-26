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

<!-- ── NAV ── -->
<nav>
  <div class="logo">SMKTY</div>
  <ul class="nav-links">
    <li><a href="#problema">Por quê</a></li>
    <li><a href="#servicos">Serviços</a></li>
    <li><a href="#pacotes">Planos</a></li>
    <li><a href="#maturidade">Diagnóstico</a></li>
    <li><a href="#equity" style="color:var(--gold)">Equity Media ★</a></li>
    <li><a href="#contato" class="nav-cta">Falar com especialista</a></li>
  </ul>
</nav>

<!-- ══ 1. HERO ══ -->
<section id="hero">
<div class="container">
  <div class="hero-grid">
    <div>
      <div class="hero-eyebrow"><div class="pulse"></div>Parceiro estratégico de crescimento</div>
      <h1 class="hero-h1">Não somos uma agência.<br>Somos seu <em>sócio</em><br>de marketing.</h1>
      <p class="hero-sub">A SMKTY entra no seu negócio com metodologia, KPIs definidos juntos e execução full-stack — do planejamento estratégico até a automação. Seu crescimento é o nosso compromisso.</p>
      <div class="hero-actions">
        <a href="#maturidade" class="btn btn-primary">Fazer meu diagnóstico gratuito →</a>
        <a href="#pacotes" class="btn btn-outline">Ver planos</a>
      </div>
      <div class="hero-proof">
        <div class="proof-item"><div class="proof-num">3×</div><div class="proof-label">Mais resultado com estratégia integrada</div></div>
        <div class="proof-item"><div class="proof-num">KPIs</div><div class="proof-label">Definidos com você antes de qualquer investimento</div></div>
        <div class="proof-item"><div class="proof-num">Full</div><div class="proof-label">Stack: estratégia, mídia, dados e automação</div></div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hv-title">Dashboard parceiro SMKTY — ao vivo</div>
      <div class="hv-metric"><span class="hv-metric-label">CAC (custo de aquisição)</span><span class="hv-metric-val">↓ 38%</span></div>
      <div class="hv-metric"><span class="hv-metric-label">ROAS médio</span><span class="hv-metric-val">4.7×</span></div>
      <div class="hv-metric"><span class="hv-metric-label">Leads qualificados / mês</span><span class="hv-metric-val">+210%</span></div>
      <div class="hv-bar-wrap">
        <div class="hv-bar-label"><span>Leads → Oportunidades</span><span style="color:var(--accent)">68%</span></div>
        <div class="hv-bar-track"><div class="hv-bar-fill" style="width:68%"></div></div>
      </div>
      <div class="hv-bar-wrap">
        <div class="hv-bar-label"><span>Meta de receita atingida</span><span style="color:var(--accent)">112%</span></div>
        <div class="hv-bar-track"><div class="hv-bar-fill" style="width:100%"></div></div>
      </div>
      <div class="hv-tag">✓ Visibilidade total em tempo real para o parceiro</div>
    </div>
  </div>
</div>
</section>

<!-- ══ 2. PROBLEMA ══ -->
<section id="problema">
<div class="container">
  <div class="problema-grid">
    <div class="reveal">
      <div class="label">Por que isso acontece</div>
      <h2 style="margin-bottom:18px">Você investe em marketing,<br>mas o retorno ainda não<br>é previsível?</h2>
      <p style="margin-bottom:14px">O problema quase nunca é o valor investido. É que <strong>estratégia, mídia, dados e vendas estão desconectados</strong> — cada parte funcionando isolada desperdiça budget e esconde oportunidades.</p>
      <p>A SMKTY resolve isso de dentro para fora: entra como seu time de marketing completo, integra cada frente e faz o crescimento deixar de ser acidente para virar processo.</p>
      <div class="problema-cta-box">
        <p>Quer saber exatamente o que está freando o seu crescimento?</p>
        <a href="#maturidade" class="btn btn-primary">Fazer diagnóstico gratuito →</a>
      </div>
    </div>
    <div class="reveal" style="transition-delay:.12s">
      <div class="dor-list">
        <div class="dor-item"><div class="dor-icon">📉</div><div><h4>Investe em mídia, mas não gera leads qualificados</h4><p>Sem estrutura de funil e segmentação correta, o dinheiro vai embora sem retorno mensurável.</p></div></div>
        <div class="dor-item"><div class="dor-icon">🔍</div><div><h4>Não sabe de onde vem cada cliente</h4><p>Sem rastreamento e BI, é impossível saber o que funciona e onde cortar ou ampliar investimento.</p></div></div>
        <div class="dor-item"><div class="dor-icon">⏱️</div><div><h4>Time sobrecarregado, sem especialização</h4><p>Marketing de performance exige domínio técnico em múltiplas disciplinas — difícil de ter dentro de casa.</p></div></div>
        <div class="dor-item"><div class="dor-icon">📊</div><div><h4>Crescimento sem previsibilidade</h4><p>Sem CAC, LTV e projeções estruturados, não dá pra escalar com segurança nem tomar decisões rápidas.</p></div></div>
      </div>
    </div>
  </div>
</div>
</section>

<!-- ══ 3. SOLUÇÃO — ANTES/DEPOIS + METODOLOGIA ══ -->
<section id="solucao">
<div class="container">
  <div class="solucao-intro reveal">
    <div class="label" style="justify-content:center">Como resolvemos</div>
    <h2>Da incerteza à<br><em>previsibilidade de crescimento</em></h2>
    <p style="margin-top:12px">Não é sobre executar campanhas. É sobre construir um sistema que transforma cada real investido em crescimento mensurável — mês após mês.</p>
  </div>
  <div class="antes-depois reveal">
    <div class="ad-col antes">
      <div class="ad-label">Antes da SMKTY</div>
      <h3>O que a maioria vive hoje</h3>
      <div class="ad-item"><div class="ad-ico">❌</div><div class="ad-text">Campanhas rodando sem estratégia de funil definida</div></div>
      <div class="ad-item"><div class="ad-ico">❌</div><div class="ad-text">Relatório de clicks e impressões que não conecta com receita</div></div>
      <div class="ad-item"><div class="ad-ico">❌</div><div class="ad-text">Leads chegando sem qualificação — time comercial desperdiça tempo</div></div>
      <div class="ad-item"><div class="ad-ico">❌</div><div class="ad-text">Cada ferramenta funciona isolada: CRM, mídia e analytics não se falam</div></div>
      <div class="ad-item"><div class="ad-ico">❌</div><div class="ad-text">Não sabe quanto custa adquirir cada cliente nem quanto ele vale</div></div>
      <div class="ad-item"><div class="ad-ico">❌</div><div class="ad-text">Escalar o investimento é um risco, não uma decisão estratégica</div></div>
    </div>
    <div class="ad-col depois">
      <div class="ad-label">Com a SMKTY</div>
      <h3>O que você passa a ter</h3>
      <div class="ad-item"><div class="ad-ico">✅</div><div class="ad-text">Funil completo — atração, nutrição e conversão funcionando juntos</div></div>
      <div class="ad-item"><div class="ad-ico">✅</div><div class="ad-text">Dashboard com CAC, ROAS e receita gerada por canal em tempo real</div></div>
      <div class="ad-item"><div class="ad-ico">✅</div><div class="ad-text">Leads qualificados chegando para o comercial com contexto e intenção</div></div>
      <div class="ad-item"><div class="ad-ico">✅</div><div class="ad-text">CRM, mídia, analytics e automações integrados como um sistema único</div></div>
      <div class="ad-item"><div class="ad-ico">✅</div><div class="ad-text">CAC e LTV calculados por segmento — você sabe exatamente o retorno</div></div>
      <div class="ad-item"><div class="ad-ico">✅</div><div class="ad-text">Crescimento do investimento baseado em dados, não em esperança</div></div>
    </div>
  </div>

  <!-- METODOLOGIA -->
  <div class="reveal">
    <div style="text-align:center;margin-bottom:36px;">
      <div class="label" style="justify-content:center">Nossa metodologia</div>
      <h3 style="font-family:'Fraunces',serif;font-size:26px;color:var(--ink)">5 etapas que transformam investimento em resultado previsível</h3>
    </div>
    <div class="met-steps">
      <div class="met-step"><div class="met-num">1</div><h4>Diagnóstico</h4><p>Entendemos negócio, mercado e situação atual antes de qualquer investimento.</p></div>
      <div class="met-step"><div class="met-num">2</div><h4>Planejamento</h4><p>KPIs, canais, orçamento e estrutura de funil definidos com você.</p></div>
      <div class="met-step"><div class="met-num">3</div><h4>Estruturação</h4><p>Rastreamento, CRM e automações construídos antes de qualquer escala.</p></div>
      <div class="met-step"><div class="met-num">4</div><h4>Execução</h4><p>Campanhas com testes ativos e dados sendo coletados sem queimar budget.</p></div>
      <div class="met-step"><div class="met-num">5</div><h4>Iteração</h4><p>Análise mensal, aprendizado e otimização contínua — crescimento como processo.</p></div>
    </div>
  </div>

  <!-- KPIs -->
  <div class="reveal" style="margin-top:48px">
    <div style="text-align:center;margin-bottom:24px">
      <div class="label" style="justify-content:center">Métricas que importam</div>
      <h3 style="font-family:'Fraunces',serif;font-size:22px;color:var(--ink)">Os KPIs que nos cobram — e que você pode cobrar de nós</h3>
    </div>
    <div class="kpi-row">
      <div class="kpi-card"><div class="kpi-card-icon">💰</div><div class="kpi-card-name">CAC</div><div class="kpi-card-desc">Custo real para adquirir cada cliente — por canal, campanha e período.</div></div>
      <div class="kpi-card"><div class="kpi-card-icon">📈</div><div class="kpi-card-name">ROAS</div><div class="kpi-card-desc">Retorno calculado com dados reais de receita, não estimativas das plataformas.</div></div>
      <div class="kpi-card"><div class="kpi-card-icon">🔄</div><div class="kpi-card-name">LTV:CAC</div><div class="kpi-card-desc">Relação entre o valor do cliente e custo de aquisição. Meta: acima de 3×.</div></div>
      <div class="kpi-card"><div class="kpi-card-icon">⚡</div><div class="kpi-card-name">CPL</div><div class="kpi-card-desc">Custo por lead com perfil real de comprador — não qualquer lead.</div></div>
      <div class="kpi-card"><div class="kpi-card-icon">🎯</div><div class="kpi-card-name">Conversão</div><div class="kpi-card-desc">Taxa em cada etapa: visitante → lead → oportunidade → cliente.</div></div>
      <div class="kpi-card"><div class="kpi-card-icon">📅</div><div class="kpi-card-name">MoM Growth</div><div class="kpi-card-desc">Crescimento mês a mês em leads, oportunidades e receita.</div></div>
      <div class="kpi-card"><div class="kpi-card-icon">🔁</div><div class="kpi-card-name">Payback</div><div class="kpi-card-desc">Em quantos meses o investimento em aquisição se paga.</div></div>
      <div class="kpi-card"><div class="kpi-card-icon">🌐</div><div class="kpi-card-name">Share of Voice</div><div class="kpi-card-desc">Participação da sua marca nas buscas e conversas do mercado.</div></div>
    </div>
  </div>
</div>
</section>

<!-- ══ 4. SERVIÇOS ══ -->
<section id="servicos">
<div class="container">
  <div class="servicos-intro reveal">
    <div class="label" style="justify-content:center">O que entregamos</div>
    <h2>Cada serviço resolve<br>um problema real do seu negócio</h2>
    <p style="margin-top:12px">Clique em qualquer área para ver em detalhe o que fazemos, como fazemos e quais resultados você pode esperar.</p>
  </div>
  <div class="servicos-tabs reveal">
    <div class="stab active" onclick="showServico(0,this)">🧭 Estratégia</div>
    <div class="stab" onclick="showServico(1,this)">📡 Mídia Paga</div>
    <div class="stab" onclick="showServico(2,this)">🔧 Dados & BI</div>
    <div class="stab" onclick="showServico(3,this)">📈 Growth</div>
    <div class="stab" onclick="showServico(4,this)">⚙️ Automação</div>
  </div>

  <!-- S1 -->
  <div class="servico-detail active reveal">
    <div class="sd-left">
      <div class="sd-num">Serviço 01 — Planejamento Estratégico</div>
      <div class="sd-title">A base que nenhum investimento pode ignorar</div>
      <div class="sd-sub">Antes de investir um real em mídia, construímos juntos o mapa completo do seu crescimento.</div>
      <div class="sd-body">Começamos com diagnóstico profundo: negócio, mercado e concorrência. Mapeamos o cliente ideal com nível cirúrgico — não só dados demográficos, mas comportamentos, objeções e gatilhos de decisão de compra.<br><br>Entregamos o Plano de Crescimento: posicionamento, mensagem por segmento, estrutura de funil, sazonalidade, orçamento recomendado e metas claras por etapa. Um documento vivo, revisado trimestralmente — não um PDF que vai para a gaveta.</div>
      <div class="sd-resultado"><div class="sd-resultado-icon">🎯</div><div><div class="sd-resultado-label">Resultado</div><div class="sd-resultado-text">Clareza total sobre onde investir, com quem falar e como medir. Você para de desperdiçar budget em canal errado para cliente errado.</div></div></div>
    </div>
    <div class="sd-right">
      <div class="sd-kpis"><div class="sd-kpis-title">KPIs definidos juntos</div>
        <div class="kpi-item"><span class="kpi-name">Taxa de conversão por etapa do funil</span><div><span class="kpi-val">▲</span><span class="kpi-dir"> meta</span></div></div>
        <div class="kpi-item"><span class="kpi-name">CAC (Custo de Aquisição)</span><div><span class="kpi-val">▼</span><span class="kpi-dir"> meta</span></div></div>
        <div class="kpi-item"><span class="kpi-name">Volume de leads qualificados / mês</span><div><span class="kpi-val">N</span><span class="kpi-dir"> meta</span></div></div>
        <div class="kpi-item"><span class="kpi-name">Share of voice no segmento</span><div><span class="kpi-val">▲</span><span class="kpi-dir"> alvo</span></div></div>
      </div>
      <div class="sd-entregas"><div class="sd-entregas-title">Entregas</div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Diagnóstico de marketing, mercado e concorrência</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Mapa de ICP com 8+ atributos comportamentais</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Plano anual com metas por trimestre</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Jornada do cliente por etapa e canal</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Playbook de mensagem por persona</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Revisão trimestral com ajuste de rota</div></div>
      </div>
    </div>
  </div>

  <!-- S2 -->
  <div class="servico-detail reveal">
    <div class="sd-left">
      <div class="sd-num">Serviço 02 — Gestão de Mídia Paga</div>
      <div class="sd-title">Cada real investido precisa ter retorno rastreável</div>
      <div class="sd-sub">Gerenciamos seu investimento em mídia como se fosse nosso — com foco em resultado real: leads, oportunidades e receita.</div>
      <div class="sd-body">Operamos em múltiplos canais — Meta, Google, LinkedIn e TikTok — com estratégia full funnel: atraímos audiência fria no topo, nutrimos quem demonstrou interesse no meio e convertemos no fundo. Cada canal tem objetivo, orçamento e KPI próprios.<br><br>Testes A/B contínuos em criativos, copies, audiências e landing pages. Nenhuma campanha roda "no piloto automático". Cada semana tem ação, ajuste e aprendizado — e tudo é explicado para você de forma simples nas reuniões de alinhamento.</div>
      <div class="sd-resultado"><div class="sd-resultado-icon">📡</div><div><div class="sd-resultado-label">Resultado</div><div class="sd-resultado-text">ROAS consistente, CAC sob controle mesmo ao escalar e previsibilidade de volume de leads mês a mês.</div></div></div>
    </div>
    <div class="sd-right">
      <div class="sd-kpis"><div class="sd-kpis-title">KPIs monitorados diariamente</div>
        <div class="kpi-item"><span class="kpi-name">ROAS por canal</span><div><span class="kpi-val">▲</span><span class="kpi-dir"> meta</span></div></div>
        <div class="kpi-item"><span class="kpi-name">CPL (Custo por lead qualificado)</span><div><span class="kpi-val">▼</span><span class="kpi-dir"> meta</span></div></div>
        <div class="kpi-item"><span class="kpi-name">Taxa lead → oportunidade</span><div><span class="kpi-val">%</span><span class="kpi-dir"> por canal</span></div></div>
        <div class="kpi-item"><span class="kpi-name">CTR e Quality Score</span><div><span class="kpi-val">▲</span><span class="kpi-dir"> benchmark</span></div></div>
      </div>
      <div class="sd-entregas"><div class="sd-entregas-title">Entregas</div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Estratégia full funnel (TOFU → MOFU → BOFU)</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Setup e gestão de Meta, Google, LinkedIn e/ou TikTok</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Testes A/B semanais em criativos e audiências</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Relatório semanal + reunião mensal de performance</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Otimização ativa de lances, orçamentos e segmentações</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Criativos estáticos de performance (conforme plano)</div></div>
      </div>
    </div>
  </div>

  <!-- S3 -->
  <div class="servico-detail reveal">
    <div class="sd-left">
      <div class="sd-num">Serviço 03 — Infraestrutura de Dados & BI</div>
      <div class="sd-title">Sem dados confiáveis, você está voando no escuro</div>
      <div class="sd-sub">Construímos a base técnica que faz tudo funcionar com precisão. Rastreamento correto é a diferença entre otimizar com certeza e desperdiçar com esperança.</div>
      <div class="sd-body">GTM estruturado, GA4 com eventos customizados, Pixel e API de Conversão server-side (contornando iOS 14+ e bloqueadores), integração com o CRM para fechar o loop de marketing até a venda real.<br><br>Dashboards executivos em tempo real com visão de funil completo, performance por canal, campanha, público e criativo. Os dados chegam em formato que qualquer decisor entende — não só analista.</div>
      <div class="sd-resultado"><div class="sd-resultado-icon">🔧</div><div><div class="sd-resultado-label">Resultado</div><div class="sd-resultado-text">Você sabe exatamente de onde vem cada lead, quanto custou e qual canal converte mais — em tempo real, sem planilha manual.</div></div></div>
    </div>
    <div class="sd-right">
      <div class="sd-kpis"><div class="sd-kpis-title">KPIs de qualidade de dados</div>
        <div class="kpi-item"><span class="kpi-name">Taxa de match de conversões (API)</span><div><span class="kpi-val">&gt;85%</span></div></div>
        <div class="kpi-item"><span class="kpi-name">Cobertura de eventos rastreados</span><div><span class="kpi-val">100%</span><span class="kpi-dir"> funil</span></div></div>
        <div class="kpi-item"><span class="kpi-name">Atribuição de receita por canal</span><div><span class="kpi-val">✓</span></div></div>
        <div class="kpi-item"><span class="kpi-name">Atualização do dashboard</span><div><span class="kpi-val">Tempo real</span></div></div>
      </div>
      <div class="sd-entregas"><div class="sd-entregas-title">Entregas</div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">GTM com data layer estruturado</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">GA4 com eventos customizados por etapa do funil</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Meta Pixel + API de Conversão server-side</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Integração CRM com plataformas de mídia</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Dashboard executivo de funil completo em tempo real</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Auditoria mensal de qualidade dos dados</div></div>
      </div>
    </div>
  </div>

  <!-- S4 -->
  <div class="servico-detail reveal">
    <div class="sd-left">
      <div class="sd-num">Serviço 04 — Growth & Inteligência de Negócio</div>
      <div class="sd-title">Dados por si só não crescem negócio — decisões rápidas, sim</div>
      <div class="sd-sub">Transformamos dados em ação. Toda análise tem uma recomendação concreta. Crescimento vira processo, não sorte.</div>
      <div class="sd-body">Análise evolutiva completa todo mês (MoM e YoY): o que cresceu, o que caiu, por quê e o que faremos a respeito. CAC por canal, LTV por segmento e ROI real cruzado com CRM e financeiro — não o ROI estimado da plataforma.<br><br>Projeções baseadas em dados reais: você sabe o que acontece com a receita se aumentar 20% o budget de Google Ads, abrir um novo canal ou mudar a oferta de entrada.</div>
      <div class="sd-resultado"><div class="sd-resultado-icon">📈</div><div><div class="sd-resultado-label">Resultado</div><div class="sd-resultado-text">Decisões tomadas com confiança, crescimento mês a mês previsível e capacidade de identificar oportunidades antes que virem urgências.</div></div></div>
    </div>
    <div class="sd-right">
      <div class="sd-kpis"><div class="sd-kpis-title">KPIs de crescimento</div>
        <div class="kpi-item"><span class="kpi-name">CAC por canal e campanha</span><div><span class="kpi-val">▼</span><span class="kpi-dir"> MoM</span></div></div>
        <div class="kpi-item"><span class="kpi-name">LTV médio por segmento</span><div><span class="kpi-val">▲</span><span class="kpi-dir"> meta</span></div></div>
        <div class="kpi-item"><span class="kpi-name">Relação LTV:CAC</span><div><span class="kpi-val">&gt;3×</span></div></div>
        <div class="kpi-item"><span class="kpi-name">Taxa de crescimento MoM</span><div><span class="kpi-val">%</span><span class="kpi-dir"> real vs projetado</span></div></div>
      </div>
      <div class="sd-entregas"><div class="sd-entregas-title">Entregas</div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Análise mensal MoM com causas e plano de ação</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Modelagem de CAC e LTV por canal e segmento</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Projeção trimestral baseada em dados reais</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Identificação de gargalos com recomendações táticas</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Benchmark de performance vs. mercado</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Alertas automáticos de anomalia de performance</div></div>
      </div>
    </div>
  </div>

  <!-- S5 -->
  <div class="servico-detail reveal">
    <div class="sd-left">
      <div class="sd-num">Serviço 05 — Automação de Marketing & Tecnologia</div>
      <div class="sd-title">Seu marketing trabalhando enquanto você escala</div>
      <div class="sd-sub">Automação é a diferença entre um time que dá conta e um que está sempre apagando incêndio. Estruturamos fluxos que captam, nutrem e convertem sem processo manual.</div>
      <div class="sd-body">Mapeamos todos os pontos de contato e implementamos: fluxos de nutrição segmentados por comportamento no CRM, sequências de e-mail por estágio do funil, automações de follow-up comercial e integrações entre todas as plataformas via n8n, Make ou Zapier.<br><br>Implementamos IA como assistente operacional — de chatbots de qualificação até automação de relatórios. O objetivo: fazer mais com o mesmo time, sem perder qualidade.</div>
      <div class="sd-resultado"><div class="sd-resultado-icon">⚙️</div><div><div class="sd-resultado-label">Resultado</div><div class="sd-resultado-text">Menos trabalho manual, leads nutridos automaticamente por comportamento real e tempo de resposta comercial reduzido.</div></div></div>
    </div>
    <div class="sd-right">
      <div class="sd-kpis"><div class="sd-kpis-title">KPIs de eficiência</div>
        <div class="kpi-item"><span class="kpi-name">Tempo de resposta a leads</span><div><span class="kpi-val">▼</span><span class="kpi-dir"> meta min</span></div></div>
        <div class="kpi-item"><span class="kpi-name">Taxa de abertura de e-mails auto</span><div><span class="kpi-val">▲</span><span class="kpi-dir"> benchmark</span></div></div>
        <div class="kpi-item"><span class="kpi-name">Leads nutridos vs. frios no CRM</span><div><span class="kpi-val">%</span><span class="kpi-dir"> ativados</span></div></div>
        <div class="kpi-item"><span class="kpi-name">Horas de processo manual eliminadas</span><div><span class="kpi-val">▼</span><span class="kpi-dir"> /mês</span></div></div>
      </div>
      <div class="sd-entregas"><div class="sd-entregas-title">Entregas</div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Mapeamento e redesenho do funil de automação</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Fluxos de nutrição segmentados por comportamento</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Automações de follow-up para o comercial</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Integrações via n8n, Make ou Zapier</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">IA como assistente operacional de processos</div></div>
        <div class="entrega-item"><div class="entrega-check"><svg viewBox="0 0 12 10"><polyline points="1,5 4,9 11,1"/></svg></div><div class="entrega-text">Documentação e treinamento do time</div></div>
      </div>
    </div>
  </div>
</div>
</section>

<!-- ══ 5. RESULTADO / COMPARATIVO ══ -->
<section id="resultado">
<div class="container">
  <div class="resultado-intro reveal">
    <div class="label" style="justify-content:center">Diferença na prática</div>
    <h2>O que muda quando você<br>tem um parceiro de verdade</h2>
    <p style="margin-top:12px">Compara-se com o que existe hoje no mercado — e com o custo de montar isso internamente.</p>
  </div>
  <div class="resultado-numbers reveal">
    <div class="rn-card"><div class="rn-num">3×</div><div class="rn-label">Mais resultado</div><div class="rn-sub">Com estratégia integrada vs. ações isoladas</div></div>
    <div class="rn-card"><div class="rn-num">5–10×</div><div class="rn-label">Mais barato</div><div class="rn-sub">Que montar um time interno com a mesma capacidade</div></div>
    <div class="rn-card"><div class="rn-num">30 dias</div><div class="rn-label">Para rodar</div><div class="rn-sub">Da contratação até as primeiras campanhas no ar</div></div>
    <div class="rn-card"><div class="rn-num">100%</div><div class="rn-label">Visibilidade</div><div class="rn-sub">Você tem acesso total a dados, campanhas e decisões</div></div>
  </div>
  <div class="reveal">
    <table class="compare-table">
      <thead>
        <tr>
          <th style="text-align:left;width:32%">Capacidade</th>
          <th class="col-smkty">SMKTY</th>
          <th>Agência Tráfego</th>
          <th>Freelancer</th>
          <th>Time Interno</th>
        </tr>
      </thead>
      <tbody>
        <tr class="compare-cat"><td colspan="5">Estratégia e Planejamento</td></tr>
        <tr><td>Diagnóstico e planejamento estratégico</td><td class="td-yes td-smkty">✓</td><td class="td-no">✗</td><td class="td-partial">Parcial</td><td class="td-yes">✓</td></tr>
        <tr><td>KPIs definidos antes do investimento</td><td class="td-yes td-smkty">✓</td><td class="td-no">✗</td><td class="td-no">✗</td><td class="td-partial">Parcial</td></tr>
        <tr class="compare-cat"><td colspan="5">Execução e Dados</td></tr>
        <tr><td>Gestão de múltiplos canais de mídia</td><td class="td-yes td-smkty">✓</td><td class="td-partial">Parcial</td><td class="td-partial">Parcial</td><td class="td-partial">Parcial</td></tr>
        <tr><td>Full funnel completo (TOFU→BOFU)</td><td class="td-yes td-smkty">✓</td><td class="td-partial">Parcial</td><td class="td-no">✗</td><td class="td-yes">✓</td></tr>
        <tr><td>BI e dashboards executivos em tempo real</td><td class="td-yes td-smkty">✓</td><td class="td-no">✗</td><td class="td-no">✗</td><td class="td-partial">Parcial</td></tr>
        <tr><td>Análise real de CAC, LTV e ROI</td><td class="td-yes td-smkty">✓</td><td class="td-no">✗</td><td class="td-no">✗</td><td class="td-partial">Parcial</td></tr>
        <tr class="compare-cat"><td colspan="5">Tecnologia e Parceria</td></tr>
        <tr><td>Automação completa de marketing</td><td class="td-yes td-smkty">✓</td><td class="td-no">✗</td><td class="td-no">✗</td><td class="td-partial">Parcial</td></tr>
        <tr><td>Modelo Equity Media disponível</td><td class="td-yes td-smkty">✓</td><td class="td-no">✗</td><td class="td-no">✗</td><td class="td-no">✗</td></tr>
        <tr><td>Custo vs. time interno completo</td><td class="td-smkty" style="color:var(--accent);font-weight:700;font-size:11px">5–10× menor</td><td style="color:var(--ink3);font-size:11px">3–5× menor</td><td style="color:var(--ink3);font-size:11px">2–3× menor</td><td style="color:var(--ink3);font-size:11px">Base 100%</td></tr>
      </tbody>
    </table>
  </div>
</div>
</section>

<!-- ══ 6. PACOTES ══ -->
<section id="pacotes">
<div class="container">
  <div class="pacotes-intro reveal">
    <div class="label" style="justify-content:center">Planos e preços</div>
    <h2>Escolha o plano certo<br>para o seu momento de crescimento</h2>
    <p style="margin-top:12px">Cada plano foi construído para uma fase específica. Não sabe qual é o seu? <a href="#maturidade" style="color:var(--accent);font-weight:700;text-decoration:underline">Faça o diagnóstico gratuito →</a></p>
  </div>
  <div class="pacotes-grid reveal">
    <!-- LAUNCH -->
    <div class="pacote-card">
      <div class="pacote-tier">Plano XS — Início</div>
      <div class="pacote-nome">Launch</div>
      <div class="pacote-desc">Primeiros leads com mídia paga. Rápido, direto e sem complicação.</div>
      <div class="pacote-preco">R$ 1.500</div>
      <div class="pacote-preco-obs">/mês + % sobre investimento em mídia</div>
      <div class="pacote-midia">Mídia mínima: R$ 2.000/mês</div>
      <hr class="pacote-divider">
      <div class="pacote-ideal">💡 <strong>Ideal para:</strong> Negócios locais e profissionais liberais que precisam de leads chegando hoje.</div>
      <ul class="pacote-features">
        <li><span class="fi-check">✓</span><span>Meta Ads (1 canal)</span></li>
        <li><span class="fi-check">✓</span><span>Landing page de captação inclusa</span></li>
        <li><span class="fi-check">✓</span><span>Pixel + rastreamento básico</span></li>
        <li><span class="fi-check">✓</span><span>Leads direto para WhatsApp ou formulário</span></li>
        <li><span class="fi-check">✓</span><span>Relatório quinzenal comentado</span></li>
        <li><span class="fi-x">✗</span><span>Google / LinkedIn / TikTok Ads</span></li>
        <li><span class="fi-x">✗</span><span>CRM e automações</span></li>
        <li><span class="fi-x">✗</span><span>Dashboard e BI avançado</span></li>
      </ul>
      <button class="pacote-btn pbtn-outline" onclick="document.getElementById('contato').scrollIntoView({behavior:'smooth'})">Começar com o Launch →</button>
    </div>
    <!-- STARTER -->
    <div class="pacote-card">
      <div class="pacote-tier">Plano P — Pequeno</div>
      <div class="pacote-nome">Starter</div>
      <div class="pacote-desc">Base estratégica sólida para crescer com consistência e previsibilidade.</div>
      <div class="pacote-preco">R$ 3.500</div>
      <div class="pacote-preco-obs">/mês + % sobre investimento em mídia</div>
      <div class="pacote-midia">Mídia mínima: R$ 5.000/mês</div>
      <hr class="pacote-divider">
      <div class="pacote-ideal">💡 <strong>Ideal para:</strong> Clínicas, consultórios e B2B com R$30k–R$200k/mês querendo sair do improviso.</div>
      <ul class="pacote-features">
        <li><span class="fi-check">✓</span><span>Diagnóstico + ICP + personas</span></li>
        <li><span class="fi-check">✓</span><span>1 canal de mídia (Meta ou Google)</span></li>
        <li><span class="fi-check">✓</span><span>LP de captação + rastreamento completo</span></li>
        <li><span class="fi-check">✓</span><span>Funil básico atração → conversão</span></li>
        <li><span class="fi-check">✓</span><span>Dashboard básico de performance</span></li>
        <li><span class="fi-check">✓</span><span>Reunião mensal de alinhamento</span></li>
        <li><span class="fi-x">✗</span><span>LinkedIn / TikTok Ads</span></li>
        <li><span class="fi-x">✗</span><span>CRM avançado e automações</span></li>
      </ul>
      <button class="pacote-btn pbtn-outline" onclick="document.getElementById('contato').scrollIntoView({behavior:'smooth'})">Começar com o Starter →</button>
    </div>
    <!-- GROWTH (destaque) -->
    <div class="pacote-card destaque">
      <div class="pacote-badge">Mais popular</div>
      <div class="pacote-tier">Plano M — Médio</div>
      <div class="pacote-nome">Growth</div>
      <div class="pacote-desc">Estrutura completa, dados precisos e escala controlada mês a mês.</div>
      <div class="pacote-preco">R$ 8.500</div>
      <div class="pacote-preco-obs">/mês + % sobre investimento em mídia</div>
      <div class="pacote-midia">Mídia mínima: R$ 15.000/mês</div>
      <hr class="pacote-divider">
      <div class="pacote-ideal">💡 <strong>Ideal para:</strong> Startups e empresas de saúde/tech com R$200k–R$1M/mês querendo escalar com previsibilidade.</div>
      <ul class="pacote-features">
        <li><span class="fi-check">✓</span><span>Planejamento estratégico anual</span></li>
        <li><span class="fi-check">✓</span><span>3 canais de mídia (Meta + Google + LinkedIn/TikTok)</span></li>
        <li><span class="fi-check">✓</span><span>Full funnel — TOFU, MOFU e BOFU</span></li>
        <li><span class="fi-check">✓</span><span>API de conversão server-side + GA4</span></li>
        <li><span class="fi-check">✓</span><span>CRM + automação de nutrição de leads</span></li>
        <li><span class="fi-check">✓</span><span>Dashboard executivo em tempo real</span></li>
        <li><span class="fi-check">✓</span><span>Análise mensal CAC, LTV e ROI por canal</span></li>
        <li><span class="fi-check">✓</span><span>1 Landing Page por trimestre inclusa</span></li>
      </ul>
      <button class="pacote-btn pbtn-green" onclick="document.getElementById('contato').scrollIntoView({behavior:'smooth'})">Crescer com o Growth →</button>
    </div>
    <!-- SCALE -->
    <div class="pacote-card">
      <div class="pacote-tier">Plano G — Grande</div>
      <div class="pacote-nome">Scale</div>
      <div class="pacote-desc">SMKTY como CMO externo: estratégia, execução e dados sob um teto.</div>
      <div class="pacote-preco">Sob consulta</div>
      <div class="pacote-preco-obs">Fee + % mídia</div>
      <div class="pacote-midia">Mídia mínima: R$ 50.000/mês</div>
      <hr class="pacote-divider">
      <div class="pacote-ideal">💡 <strong>Ideal para:</strong> Scale-ups acima de R$1M/mês com crescimento como prioridade estratégica do negócio.</div>
      <ul class="pacote-features">
        <li><span class="fi-check">✓</span><span>Tudo do Growth, sem limite de canais</span></li>
        <li><span class="fi-check">✓</span><span>CMO externo dedicado</span></li>
        <li><span class="fi-check">✓</span><span>Automação avançada (n8n, Make, Zapier)</span></li>
        <li><span class="fi-check">✓</span><span>Modelagem de crescimento e previsão de receita</span></li>
        <li><span class="fi-check">✓</span><span>E-mail marketing + fluxos avançados</span></li>
        <li><span class="fi-check">✓</span><span>Reuniões semanais + acesso à liderança</span></li>
        <li><span class="fi-check">✓</span><span>Auditoria trimestral de estratégia e tecnologia</span></li>
        <li><span class="fi-check">✓</span><span>Elegível para avaliação Equity Media ★</span></li>
      </ul>
      <button class="pacote-btn pbtn-outline" onclick="document.getElementById('contato').scrollIntoView({behavior:'smooth'})">Escalar com o Scale →</button>
    </div>
  </div>

  <!-- ADDONS -->
  <div class="addons-section reveal">
    <div class="addons-title">Módulos complementares</div>
    <div class="addons-sub">Adicione a qualquer plano conforme a necessidade.</div>
    <div class="addons-grid">
      <div class="addon-pill"><div class="addon-emoji">🔍</div><div class="addon-name">Diagnóstico de Marketing</div><div class="addon-preco">R$ 1.500 / projeto</div></div>
      <div class="addon-pill"><div class="addon-emoji">🎨</div><div class="addon-name">Criativos de Performance</div><div class="addon-preco">R$ 2.500 / mês</div></div>
      <div class="addon-pill"><div class="addon-emoji">🏗️</div><div class="addon-name">Landing Page Otimizada</div><div class="addon-preco">R$ 3.500 / unidade</div></div>
      <div class="addon-pill"><div class="addon-emoji">📧</div><div class="addon-name">Email Marketing</div><div class="addon-preco">R$ 2.000 / mês</div></div>
      <div class="addon-pill"><div class="addon-emoji">⚙️</div><div class="addon-name">Setup de Automação</div><div class="addon-preco">R$ 3.500 / projeto</div></div>
      <div class="addon-pill"><div class="addon-emoji">🔗</div><div class="addon-name">Integração de CRM</div><div class="addon-preco">R$ 2.500 / projeto</div></div>
      <div class="addon-pill"><div class="addon-emoji">📚</div><div class="addon-name">Workshop Estratégico</div><div class="addon-preco">R$ 4.000 / sessão</div></div>
      <div class="addon-pill"><div class="addon-emoji">📈</div><div class="addon-name">SEO Técnico</div><div class="addon-preco">R$ 2.000 / mês</div></div>
    </div>
  </div>
</div>
</section>

<!-- ══ 7. DIAGNÓSTICO ══ -->
<section id="maturidade">
<div class="container">
  <div class="maturidade-intro reveal">
    <div class="label" style="justify-content:center">Diagnóstico gratuito</div>
    <h2>Descubra seu Nível Digital<br>e o plano ideal para você</h2>
    <p style="margin-top:12px">6 perguntas rápidas. Resultado imediato com o plano recomendado para o seu momento.</p>
  </div>
  <div class="quiz-wrapper reveal">
    <div class="quiz-progress">
      <div class="progress-info"><span id="q-label">Diagnóstico — etapa 1 de 6</span><span id="q-pct">0% concluído</span></div>
      <div class="progress-bar"><div class="progress-fill" id="progress-fill" style="width:0%"></div></div>
    </div>
    <div class="quiz-step active" data-step="1">
      <div class="quiz-q-num">Etapa 1 de 6</div>
      <div class="quiz-question">Como está o marketing do seu negócio hoje?</div>
      <div class="quiz-hint">Escolha a opção que mais reflete a situação atual.</div>
      <div class="quiz-options">
        <div class="quiz-option" data-val="1" onclick="selectOption(this)"><div class="quiz-option-letter">A</div><div class="quiz-option-text"><div class="quiz-option-title">Sem marketing estruturado</div><div class="quiz-option-desc">Ações pontuais, sem estratégia ou investimento consistente.</div></div></div>
        <div class="quiz-option" data-val="2" onclick="selectOption(this)"><div class="quiz-option-letter">B</div><div class="quiz-option-text"><div class="quiz-option-title">Algumas ações, sem consistência</div><div class="quiz-option-desc">Já investimos em mídia, mas os resultados são imprevisíveis.</div></div></div>
        <div class="quiz-option" data-val="3" onclick="selectOption(this)"><div class="quiz-option-letter">C</div><div class="quiz-option-text"><div class="quiz-option-title">Operação rodando, queremos escalar</div><div class="quiz-option-desc">Campanhas ativas, resultados razoáveis, mas falta eficiência.</div></div></div>
        <div class="quiz-option" data-val="4" onclick="selectOption(this)"><div class="quiz-option-letter">D</div><div class="quiz-option-text"><div class="quiz-option-title">Marketing maduro, buscamos otimização</div><div class="quiz-option-desc">Boa visibilidade de dados, queremos crescer mais.</div></div></div>
      </div>
    </div>
    <div class="quiz-step" data-step="2">
      <div class="quiz-q-num">Etapa 2 de 6</div>
      <div class="quiz-question">Investimento mensal atual em mídia paga?</div>
      <div class="quiz-hint">Some todos os canais: Meta Ads, Google Ads, etc.</div>
      <div class="quiz-options">
        <div class="quiz-option" data-val="1" onclick="selectOption(this)"><div class="quiz-option-letter">A</div><div class="quiz-option-text"><div class="quiz-option-title">Não investimos ainda</div><div class="quiz-option-desc">Zero ou investimentos esporádicos.</div></div></div>
        <div class="quiz-option" data-val="2" onclick="selectOption(this)"><div class="quiz-option-letter">B</div><div class="quiz-option-text"><div class="quiz-option-title">R$ 1.000 – R$ 5.000/mês</div><div class="quiz-option-desc">Primeiros investimentos, resultado sendo testado.</div></div></div>
        <div class="quiz-option" data-val="3" onclick="selectOption(this)"><div class="quiz-option-letter">C</div><div class="quiz-option-text"><div class="quiz-option-title">R$ 5.000 – R$ 30.000/mês</div><div class="quiz-option-desc">Investimento consistente, queremos melhorar o retorno.</div></div></div>
        <div class="quiz-option" data-val="4" onclick="selectOption(this)"><div class="quiz-option-letter">D</div><div class="quiz-option-text"><div class="quiz-option-title">Acima de R$ 30.000/mês</div><div class="quiz-option-desc">Operação robusta, foco em escalar com eficiência.</div></div></div>
      </div>
    </div>
    <div class="quiz-step" data-step="3">
      <div class="quiz-q-num">Etapa 3 de 6</div>
      <div class="quiz-question">Como você acompanha os resultados do marketing?</div>
      <div class="quiz-hint">Seja honesto — isso nos ajuda a entender onde agregar mais valor.</div>
      <div class="quiz-options">
        <div class="quiz-option" data-val="1" onclick="selectOption(this)"><div class="quiz-option-letter">A</div><div class="quiz-option-text"><div class="quiz-option-title">Não acompanhamos de forma estruturada</div><div class="quiz-option-desc">Resultado é percebido de forma subjetiva.</div></div></div>
        <div class="quiz-option" data-val="2" onclick="selectOption(this)"><div class="quiz-option-letter">B</div><div class="quiz-option-text"><div class="quiz-option-title">Painel das plataformas (Meta, Google)</div><div class="quiz-option-desc">Vemos cliques e leads, sem visão integrada.</div></div></div>
        <div class="quiz-option" data-val="3" onclick="selectOption(this)"><div class="quiz-option-letter">C</div><div class="quiz-option-text"><div class="quiz-option-title">Relatórios mensais com métricas de performance</div><div class="quiz-option-desc">Conhecemos CPA e ROAS, mas falta integração com vendas.</div></div></div>
        <div class="quiz-option" data-val="4" onclick="selectOption(this)"><div class="quiz-option-letter">D</div><div class="quiz-option-text"><div class="quiz-option-title">BI completo com CAC, LTV e ROI</div><div class="quiz-option-desc">Dados integrados entre marketing, vendas e financeiro.</div></div></div>
      </div>
    </div>
    <div class="quiz-step" data-step="4">
      <div class="quiz-q-num">Etapa 4 de 6</div>
      <div class="quiz-question">Qual é o principal desafio hoje?</div>
      <div class="quiz-hint">Escolha o que mais impacta o crescimento.</div>
      <div class="quiz-options">
        <div class="quiz-option" data-val="1" onclick="selectOption(this)"><div class="quiz-option-letter">A</div><div class="quiz-option-text"><div class="quiz-option-title">Não sei por onde começar</div><div class="quiz-option-desc">Falta clareza de estratégia — para quem, como, onde.</div></div></div>
        <div class="quiz-option" data-val="2" onclick="selectOption(this)"><div class="quiz-option-letter">B</div><div class="quiz-option-text"><div class="quiz-option-title">Gero leads, mas a qualidade é baixa</div><div class="quiz-option-desc">Leads que não viram clientes — segmentação e funil.</div></div></div>
        <div class="quiz-option" data-val="3" onclick="selectOption(this)"><div class="quiz-option-letter">C</div><div class="quiz-option-text"><div class="quiz-option-title">Quero escalar, mas os custos crescem junto</div><div class="quiz-option-desc">Cada real a mais não traz retorno proporcional.</div></div></div>
        <div class="quiz-option" data-val="4" onclick="selectOption(this)"><div class="quiz-option-letter">D</div><div class="quiz-option-text"><div class="quiz-option-title">Falta previsibilidade de crescimento</div><div class="quiz-option-desc">Resultados inconsistentes, difícil planejar com segurança.</div></div></div>
      </div>
    </div>
    <div class="quiz-step" data-step="5">
      <div class="quiz-q-num">Etapa 5 de 6</div>
      <div class="quiz-question">Como está a automação de marketing?</div>
      <div class="quiz-hint">Pense em fluxos automáticos de leads, CRM e integrações.</div>
      <div class="quiz-options">
        <div class="quiz-option" data-val="1" onclick="selectOption(this)"><div class="quiz-option-letter">A</div><div class="quiz-option-text"><div class="quiz-option-title">Sem nenhuma automação</div><div class="quiz-option-desc">Tudo feito manualmente.</div></div></div>
        <div class="quiz-option" data-val="2" onclick="selectOption(this)"><div class="quiz-option-letter">B</div><div class="quiz-option-text"><div class="quiz-option-title">Automações básicas de e-mail</div><div class="quiz-option-desc">Disparos simples de boas-vindas ou lembretes.</div></div></div>
        <div class="quiz-option" data-val="3" onclick="selectOption(this)"><div class="quiz-option-letter">C</div><div class="quiz-option-text"><div class="quiz-option-title">CRM integrado com alguma automação</div><div class="quiz-option-desc">Leads entram automaticamente e passam por fluxos básicos.</div></div></div>
        <div class="quiz-option" data-val="4" onclick="selectOption(this)"><div class="quiz-option-letter">D</div><div class="quiz-option-text"><div class="quiz-option-title">Automação avançada com integrações</div><div class="quiz-option-desc">Fluxos complexos e processos automatizados via API.</div></div></div>
      </div>
    </div>
    <div class="quiz-step" data-step="6">
      <div class="quiz-q-num">Etapa 6 de 6</div>
      <div class="quiz-question">Qual é o faturamento mensal aproximado?</div>
      <div class="quiz-hint">Isso nos ajuda a dimensionar a estrutura ideal para você.</div>
      <div class="quiz-options">
        <div class="quiz-option" data-val="1" onclick="selectOption(this)"><div class="quiz-option-letter">A</div><div class="quiz-option-text"><div class="quiz-option-title">Até R$ 50.000/mês</div><div class="quiz-option-desc">Fase inicial ou crescimento orgânico.</div></div></div>
        <div class="quiz-option" data-val="2" onclick="selectOption(this)"><div class="quiz-option-letter">B</div><div class="quiz-option-text"><div class="quiz-option-title">R$ 50.000 – R$ 200.000/mês</div><div class="quiz-option-desc">Negócio estabelecido, querendo estruturar crescimento.</div></div></div>
        <div class="quiz-option" data-val="3" onclick="selectOption(this)"><div class="quiz-option-letter">C</div><div class="quiz-option-text"><div class="quiz-option-title">R$ 200.000 – R$ 1.000.000/mês</div><div class="quiz-option-desc">Empresa em aceleração com marketing como prioridade.</div></div></div>
        <div class="quiz-option" data-val="4" onclick="selectOption(this)"><div class="quiz-option-letter">D</div><div class="quiz-option-text"><div class="quiz-option-title">Acima de R$ 1.000.000/mês</div><div class="quiz-option-desc">Operação madura buscando escala e eficiência máxima.</div></div></div>
      </div>
    </div>
    <div id="quiz-result">
      <div class="result-icon" id="r-icon">🚀</div>
      <div class="result-score-label">Diagnóstico concluído — seu Nível Digital</div>
      <div class="result-nivel" id="r-nivel">Nível 1</div>
      <div class="result-titulo" id="r-titulo"></div>
      <div class="result-desc" id="r-desc"></div>
      <div class="result-pacote-box"><div class="result-pacote-icon" id="r-pacote-icon">📦</div><div><div class="result-pacote-label">Plano recomendado</div><div class="result-pacote-nome" id="r-pacote-nome">Growth</div><div class="result-pacote-desc" id="r-pacote-desc"></div></div></div>
      <div class="result-insights"><h4>O que a SMKTY vai desbloquear para você:</h4><div id="r-insights"></div></div>
      <div class="result-actions">
        <button class="btn btn-primary" onclick="document.getElementById('contato').scrollIntoView({behavior:'smooth'})">Quero esse plano — falar com especialista →</button>
        <a href="#pacotes" class="btn btn-outline">Ver detalhes do plano</a>
      </div>
      <button class="quiz-restart" onclick="restartQuiz()">← Refazer o diagnóstico</button>
    </div>
    <div class="quiz-nav" id="quiz-nav">
      <button class="quiz-nav-back" id="btn-back" onclick="quizBack()" style="visibility:hidden">← Voltar</button>
      <button class="quiz-nav-next" id="btn-next" onclick="quizNext()" disabled>Próxima →</button>
    </div>
  </div>
</div>
</section>

<!-- ══════════════════════════════════════════
     8. EQUITY MEDIA — SEPARADO, DIFERENTE
══════════════════════════════════════════ -->
<section id="equity">
  <div class="equity-glow"></div>
  <div class="equity-glow2"></div>
  <div class="container">

    <!-- separador visual de contexto -->
    <div class="equity-separator reveal">
      <div class="equity-separator-inner">
        <div class="equity-separator-dot"></div>
        <span class="equity-separator-text">Para negócios com alto potencial de escala</span>
        <div class="equity-separator-dot"></div>
      </div>
    </div>

    <div class="equity-header reveal">
      <div class="equity-badge">⭐ Programa exclusivo e seletivo</div>
      <h2>Equity Media:<br>quando acreditamos no seu negócio,<br>entramos como sócios.</h2>
      <p style="margin-top:18px">Para um grupo selecionado de empresas com potencial real de escala, a SMKTY aceita participação societária em troca de uma parte do fee mensal. Não é desconto. É alinhamento genuíno de incentivos — só faz sentido para os dois lados quando crescemos juntos.</p>
    </div>

    <!-- 3 cards conceito -->
    <div class="equity-grid reveal">
      <div class="equity-card">
        <div class="equity-card-icon">🤝</div>
        <h3>Parceiro, não fornecedor</h3>
        <p>No modelo Equity Media, deixamos de ser prestadores de serviço e passamos a ser sócios estratégicos. Cada decisão de marketing passa a importar tanto para nós quanto para você.</p>
      </div>
      <div class="equity-card destaque-equity">
        <div class="equity-card-icon">💡</div>
        <h3>Incentivos 100% alinhados</h3>
        <p>Quando temos equity no seu negócio, cada lead gerado, cada real economizado no CAC e cada ponto de ROAS melhorado impacta diretamente nosso retorno. Não tem como não se comprometer.</p>
      </div>
      <div class="equity-card">
        <div class="equity-card-icon">📐</div>
        <h3>Decisão baseada em análise</h3>
        <p>Não oferecemos equity para qualquer empresa. O time SMKTY avalia modelo de negócio, mercado, tração atual e potencial de escala antes de qualquer proposta. É um processo rigoroso — de propósito.</p>
      </div>
    </div>

    <!-- processo -->
    <div class="equity-processo reveal">
      <div class="equity-processo-title">Como funciona o processo</div>
      <div class="equity-steps">
        <div class="equity-step"><div class="equity-step-num">1</div><h4>Aplicação</h4><p>Você entra em contato e preenche o formulário indicando interesse no modelo Equity Media.</p></div>
        <div class="equity-step"><div class="equity-step-num">2</div><h4>Análise do time</h4><p>O time SMKTY avalia seu negócio em profundidade: produto, mercado, tração, fundadores e potencial de escala.</p></div>
        <div class="equity-step"><div class="equity-step-num">3</div><h4>Proposta</h4><p>Caso haja fit real, apresentamos os termos: fee reduzido, participação proposta e metas de crescimento do acordo.</p></div>
        <div class="equity-step"><div class="equity-step-num">4</div><h4>Parceria ativa</h4><p>Operamos como sócios: acesso à estratégia, reuniões semanais e responsabilidade compartilhada pelos resultados.</p></div>
      </div>
    </div>

    <!-- critérios -->
    <div class="equity-criterios reveal">
      <div class="eq-crit-box">
        <div class="eq-crit-title">Negócios que se qualificam</div>
        <div class="eq-crit-item"><div class="eq-crit-icon">★</div><div class="eq-crit-text"><strong>Produto ou serviço validado</strong> com clientes pagantes e evidências de product-market fit.</div></div>
        <div class="eq-crit-item"><div class="eq-crit-icon">★</div><div class="eq-crit-text"><strong>Mercado com potencial de escala</strong> — TAM relevante e demanda identificável.</div></div>
        <div class="eq-crit-item"><div class="eq-crit-icon">★</div><div class="eq-crit-text"><strong>Fundadores comprometidos</strong> com crescimento do negócio, não só do produto.</div></div>
        <div class="eq-crit-item"><div class="eq-crit-icon">★</div><div class="eq-crit-text"><strong>Abertura para parceria estratégica</strong> real — não só execução de campanha.</div></div>
        <div class="eq-crit-item"><div class="eq-crit-icon">★</div><div class="eq-crit-text"><strong>Faturamento mínimo de R$ 100k/mês</strong> ou projeção clara para esse patamar.</div></div>
      </div>
      <div class="eq-crit-box">
        <div class="eq-crit-title">O que você ganha neste modelo</div>
        <div class="eq-crit-item"><div class="eq-crit-icon">✓</div><div class="eq-crit-text"><strong>Fee mensal significativamente reduzido</strong> — liberando caixa para reinvestir no crescimento.</div></div>
        <div class="eq-crit-item"><div class="eq-crit-icon">✓</div><div class="eq-crit-text"><strong>CMO externo com skin in the game</strong> — 100% comprometido com o resultado.</div></div>
        <div class="eq-crit-item"><div class="eq-crit-icon">✓</div><div class="eq-crit-text"><strong>Acesso completo à metodologia SMKTY</strong> — todos os serviços e tools disponíveis.</div></div>
        <div class="eq-crit-item"><div class="eq-crit-icon">✓</div><div class="eq-crit-text"><strong>Participação em decisões estratégicas</strong> de produto, pricing e expansão de mercado.</div></div>
        <div class="eq-crit-item"><div class="eq-crit-icon">✓</div><div class="eq-crit-text"><strong>Visão de longo prazo estruturada</strong> — metas de 1, 2 e 5 anos com plano de execução.</div></div>
      </div>
    </div>

    <!-- CTA equity -->
    <div class="equity-cta reveal">
      <div class="equity-cta-box">
        <h3>Seu negócio tem potencial para o Equity Media?</h3>
        <p>Preencha o formulário indicando interesse. Nossa equipe analisa e entra em contato em até 48h.</p>
        <button class="btn btn-gold" onclick="document.getElementById('contato').scrollIntoView({behavior:'smooth'})">Quero ser avaliado para Equity Media →</button>
        <div class="equity-disclaimer">⚠️ O programa é avaliado caso a caso. A SMKTY reserva-se o direito de aceitar ou recusar qualquer proposta. Não garantimos equity para todos os interessados — a seletividade é o que garante a qualidade da parceria.</div>
      </div>
    </div>

  </div>
</section>

<!-- ══ 9. CONTATO ══ -->
<section id="contato">
<div class="container">
  <div class="contato-inner">
    <div class="reveal">
      <div class="label">Fale com a gente</div>
      <h2 style="margin-bottom:14px">Pronto para ter um parceiro<br>que cresce com você?</h2>
      <p>Preencha o formulário. Um especialista da SMKTY vai analisar seu negócio e trazer uma proposta personalizada em até <strong>48 horas</strong>.</p>
      <ul class="contato-pontos" style="margin-top:24px">
        <li>Diagnóstico gratuito do seu marketing atual</li>
        <li>Proposta alinhada ao momento do seu negócio</li>
        <li>Conversa direta com quem vai cuidar do seu caso</li>
        <li>Sem enrolação, sem pitch de vendedor</li>
        <li>Resposta em até 48 horas úteis</li>
      </ul>
    </div>
    <div class="reveal" style="transition-delay:.12s">
      <div class="form-card">
        <div id="form-body">
          <div class="form-title">Vamos conversar?</div>
          <div class="form-sub">Quanto mais contexto você der, mais precisa será nossa proposta.</div>
          <div class="form-row">
            <div class="form-group"><label>Nome completo <span>*</span></label><input type="text" placeholder="Seu nome"></div>
            <div class="form-group"><label>Cargo / Função <span>*</span></label><input type="text" placeholder="CEO, Diretor, Gerente..."></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>E-mail profissional <span>*</span></label><input type="email" placeholder="seu@empresa.com.br"></div>
            <div class="form-group"><label>WhatsApp <span>*</span></label><input type="tel" placeholder="(11) 99999-9999"></div>
          </div>
          <div class="form-group"><label>Nome da empresa <span>*</span></label><input type="text" placeholder="Nome da sua empresa"></div>
          <div class="form-row">
            <div class="form-group"><label>Segmento <span>*</span></label>
              <select><option value="" disabled selected>Selecione</option><option>Saúde e Medicina</option><option>Tecnologia / SaaS</option><option>Educação</option><option>Serviços B2B</option><option>E-commerce</option><option>Imóveis</option><option>Indústria</option><option>Outro</option></select>
            </div>
            <div class="form-group"><label>Faturamento mensal <span>*</span></label>
              <select><option value="" disabled selected>Selecione</option><option>Até R$50k</option><option>R$50k – R$200k</option><option>R$200k – R$500k</option><option>R$500k – R$1M</option><option>Acima de R$1M</option></select>
            </div>
          </div>
          <div class="form-group"><label>Interesse principal <span>*</span></label>
            <select><option value="" disabled selected>Selecione</option><option>Plano Launch</option><option>Plano Starter</option><option>Plano Growth</option><option>Plano Scale</option><option>Equity Media</option><option>Ainda não sei — quero uma recomendação</option></select>
          </div>
          <div class="form-group"><label>Qual é o principal objetivo hoje?</label>
            <textarea placeholder="Ex.: Gerar mais leads qualificados, escalar campanhas, estruturar CRM, explorar Equity Media..."></textarea>
          </div>
          <button class="form-submit" onclick="submitForm()">Quero minha proposta personalizada →</button>
          <div class="form-privacy">🔒 Seus dados estão seguros. Não compartilhamos com terceiros.</div>
        </div>
        <div class="form-success" id="form-success">
          <div style="font-size:50px">✅</div>
          <h3>Mensagem recebida!</h3>
          <p>Um especialista da SMKTY vai analisar suas respostas e entrar em contato em até <strong>48 horas</strong> com uma proposta personalizada.</p>
        </div>
      </div>
    </div>
  </div>
</div>
</section>

<footer>
  <div>
    <div class="footer-logo">SMKTY</div>
    <div class="footer-tagline">Seu parceiro estratégico de crescimento</div>
  </div>
  <div class="footer-links">
    <a href="#servicos">Serviços</a>
    <a href="#pacotes">Planos</a>
    <a href="#maturidade">Diagnóstico</a>
    <a href="#equity" style="color:var(--gold)">Equity Media ★</a>
    <a href="#contato">Falar com especialista</a>
  </div>
  <div class="footer-copy">© 2025 SMKTY — Todos os direitos reservados</div>
</footer>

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
