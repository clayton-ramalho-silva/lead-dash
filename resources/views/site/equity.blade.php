@extends('site.body.main')

@section('container')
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
