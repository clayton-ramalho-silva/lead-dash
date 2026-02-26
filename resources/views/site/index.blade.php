@extends('site.body.main')

@section('container')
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
@endsection

@section('specificpagescripts')
    <!-- ApexCharts -->
    <script>
            document.addEventListener("DOMContentLoaded", function () {
            if (typeof ApexCharts !== 'undefined') {
                var options = {
                    series: [{
                        name: 'Sales',
                        data: {!! $chart_data !!}
                    }],
                    chart: {
                        height: 350,
                        type: 'area',
                        toolbar: {
                            show: false
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        curve: 'smooth'
                    },
                    xaxis: {
                        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov',
                            'Dec'
                        ],
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return "$ " + val
                            }
                        }
                    },
                    colors: ['#4788ff'],
                    fill: {
                        type: "gradient",
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.7,
                            opacityTo: 0.9,
                            stops: [0, 90, 100]
                        }
                    }
                };

                var chart = new ApexCharts(document.querySelector("#monthly-sales-chart"), options);
                chart.render();
            } else {
                console.warn('ApexCharts library not found. Sales chart cannot be rendered.');
            }
        });
    </script>
@endsection
