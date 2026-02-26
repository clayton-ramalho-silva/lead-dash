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
          <form action="{{ route('site.leadStore') }}" method="post" id="form-contact">
            @csrf
            <div class="form-title">Vamos conversar?</div>
            <div class="form-sub">Quanto mais contexto você der, mais precisa será nossa proposta.</div>
            <div class="form-row">
              <div class="form-group">
                <label for="nome">Nome completo <span>*</span></label>
                <input name="nome" id="nome" type="text" placeholder="Seu nome" value="{{ old('nome') }}" required>
                @error('nome') <div class="alert alert-danger">{{ $message }}</div> @enderror
              </div>
              <div class="form-group">
                <label for="cargo">Cargo / Função <span>*</span></label>
                <input name="cargo" id="cargo" type="text" placeholder="CEO, Diretor, Gerente..." value="{{ old('cargo') }}" required>
                @error('cargo') <div class="alert alert-danger">{{ $message }}</div> @enderror
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="email">E-mail profissional <span>*</span></label>
                <input name="email" id="email" type="email" placeholder="seu@empresa.com.br" value="{{ old('email') }}" required>
                @error('email') <div class="alert alert-danger">{{ $message }}</div> @enderror
              </div>
              <div class="form-group">
                <label for="whatsapp">WhatsApp <span>*</span></label>
                <input name="whatsapp" id="whatsapp" type="tel" placeholder="(11) 99999-9999" value="{{ old('whatsapp') }}" required>
                @error('whatsapp') <div class="alert alert-danger">{{ $message }}</div> @enderror
              </div>
            </div>
            <div class="form-group">
              <label for="empresa">Nome da empresa <span>*</span></label>
              <input name="empresa" id="empresa" type="text" placeholder="Nome da sua empresa" value="{{ old('empresa')}}" required>
              @error('empresa') <div class="alert alert-danger">{{ $message }}</div> @enderror
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="segmento">Segmento <span>*</span></label>
                <select name="segmento" id="segmento" required>
                  <option value="" disabled selected>Selecione</option>
                  <option value="Saúde e Medicina" {{ old('segmento' == 'Saúde e Medicina' ? 'selected' : '')}}>Saúde e Medicina</option>
                  <option value="Tecnologia / SaaS" {{ old('segmento' == 'Tecnologia / SaaS' ? 'selected' : '')}} >Tecnologia / SaaS</option>
                  <option value="Educação" {{ old('segmento' == 'Educação' ? 'selected' : '')}}>Educação</option>
                  <option value="Serviços B2B" {{ old('segmento' == 'Serviços B2B' ? 'selected' : '')}}>Serviços B2B</option>
                  <option value="E-commerce" {{ old('segmento' == 'E-commerce' ? 'selected' : '')}}>E-commerce</option>
                  <option value="Imóveis" {{ old('segmento' == 'Imóveis' ? 'selected' : '')}}>Imóveis</option>
                  <option value="Indústria" {{ old('segmento' == 'Indústria' ? 'selected' : '')}}>Indústria</option>
                  <option value="Outro" {{ old('segmento' == 'Outro' ? 'selected' : '')}}>Outro</option>
                </select>
                @error('segmento') <div class="alert alert-danger">{{ $message }}</div> @enderror
              </div>
              <div class="form-group">
                <label for="faturamento">Faturamento mensal <span>*</span></label>
                <select name="faturamento" id="faturamento" required>
                  <option value="" disabled selected>Selecione</option>
                  <option value="Saúde e Medicina" {{ old('faturamento' == 'Até R$50k' ? 'selected' : '')}}>Até R$50k</option>
                  <option value="R$50k – R$200k" {{ old('faturamento' == 'R$50k – R$200k' ? 'selected' : '')}}>R$50k – R$200k</option>
                  <option value="R$200k – R$500k" {{ old('faturamento' == 'R$200k – R$500k' ? 'selected' : '')}}>R$200k – R$500k</option>
                  <option value="R$500k – R$1M" {{ old('faturamento' == 'R$500k – R$1M' ? 'selected' : '')}}>R$500k – R$1M</option>
                  <option value="Acima de R$1M" {{ old('faturamento' == 'Até R$50k' ? 'selected' : '')}}>Acima de R$1M</option>
                </select>
                @error('faturamento') <div class="alert alert-danger">{{ $message }}</div> @enderror
              </div>
            </div>
            <div class="form-group">
              <label for="interesse">Interesse principal <span>*</span></label>
              <select name="interesse" id="interesse"required>
                <option value="" disabled selected>Selecione</option>
                <option value="Plano Launch" {{ old('interesse' == 'Plano Launch' ? 'selected' : '')}}>Plano Launch</option>
                <option value="Plano Starter" {{ old('interesse' == 'Plano Starter' ? 'selected' : '')}}>Plano Starter</option>
                <option value="Plano Growth" {{ old('interesse' == 'Plano Growth' ? 'selected' : '')}}>Plano Growth</option>
                <option value="Plano Scale" {{ old('interesse' == 'Plano Scale' ? 'selected' : '')}}>Plano Scale</option>
                <option value="Equity Media" {{ old('interesse' == 'Equity Media' ? 'selected' : '')}}>Equity Media</option>
                <option value="Ainda não sei — quero uma recomendação" {{ old('interesse' == 'Ainda não sei — quero uma recomendação' ? 'selected' : '')}}>Ainda não sei — quero uma recomendação</option>
              </select>
              @error('interesse') <div class="alert alert-danger">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
              <label>Qual é o principal objetivo hoje?</label>
              <textarea name="objetivo" placeholder="Ex.: Gerar mais leads qualificados, escalar campanhas, estruturar CRM, explorar Equity Media...">{{ old('objetivo') }}</textarea>
              @error('objetivo') <div class="alert alert-danger">{{ $message }}</div> @enderror
            </div>
            <button class="form-submit">Quero minha proposta personalizada →</button>
            {{-- <button class="form-submit" onclick="submitForm()">Quero minha proposta personalizada →</button> --}}
            <div class="form-privacy">🔒 Seus dados estão seguros. Não compartilhamos com terceiros.</div>
          </form>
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

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script src="{{ asset('js/jquery.validate.min.js') }}"></script>
<script src="{{ asset('js/jquery.mask.js') }}"></script>
<script>
     var SPMaskBehavior = function (val) {
    return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00000';
      },
      spOptions = {
          onKeyPress: function(val, e, field, options) {
              field.mask(SPMaskBehavior.apply({}, arguments), options);
          }
      };
      $('#whatsapp').mask(SPMaskBehavior, spOptions);

 $("#form-contact").validate({
    ignore: [],
    rules:{
        nome:"required",
        cargo:"required",
        email:"required",
        whatsapp:"required",
        empresa:"required",
        segmento:"required",
        faturamento:"required",
        interresse:"required",        
    }
});


/// Ajax envio do formulário
document.getElementById('form-contact').addEventListener('submit', async function (e) {
    e.preventDefault();

    const form    = this;
    const btn     = form.querySelector('.form-submit');
    const formData = new FormData(form);

    // Limpa erros anteriores
    form.querySelectorAll('.alert-danger').forEach(el => el.remove());

    btn.disabled    = true;
    btn.textContent = 'Enviando...';

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json', // faz o Laravel retornar erros como JSON
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: formData,
        });

        const data = await response.json();

        if (response.ok) {
            // Sucesso: oculta form, exibe mensagem
            document.getElementById('form-body').style.display    = 'none';
            document.getElementById('form-success').style.display = 'block';
        } else if (response.status === 422) {
            // Erros de validação
            displayValidationErrors(data.errors);
        } else {
            alert('Ocorreu um erro inesperado. Tente novamente.');
        }

    } catch (err) {
        alert('Falha na conexão. Verifique sua internet e tente novamente.');
    } finally {
        btn.disabled    = false;
        btn.textContent = 'Quero minha proposta personalizada →';
    }
});

function displayValidationErrors(errors) {
    Object.entries(errors).forEach(([field, messages]) => {
        const input = document.querySelector(`[name="${field}"]`);
        if (!input) return;

        const errorDiv = document.createElement('div');
        errorDiv.className   = 'alert alert-danger';
        errorDiv.textContent = messages[0]; // exibe só o primeiro erro de cada campo
        input.insertAdjacentElement('afterend', errorDiv);
    });
}
</script>
@endpush