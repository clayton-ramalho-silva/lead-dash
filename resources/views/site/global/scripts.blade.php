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
// function submitForm(){
//   document.getElementById('form-body').style.display='none';
//   document.getElementById('form-success').classList.add('show');
// }
</script>