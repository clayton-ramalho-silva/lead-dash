@extends('dashboard.body.main')

@section('container')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Editar Lead</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('leads.update', $lead->id) }}" method="POST">
                            @csrf
                            @method('put')
                            <!-- Section: Personal Information -->
                            <div class="row align-items-center">
                                <div class="form-group col-md-6">
                                    <label for="nome">Nome completo <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nome') is-invalid @enderror" id="nome"
                                        name="nome" value="{{ old('nome', $lead->nome) }}" placeholder="Entre com nome completo" required>
                                    @error('nome')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="cargo">Cargo / Função <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('cargo') is-invalid @enderror" id="cargo"
                                        name="cargo" value="{{ old('cargo', $lead->cargo) }}" placeholder="CEO, Diretor, Gerente..." required>
                                    @error('cargo')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="email">E-mail profissional <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                        name="email" value="{{ old('email', $lead->email) }}" placeholder="seu@empresa.com.br" required>
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="whatsapp">Whatsapp <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('whatsapp') is-invalid @enderror" id="whatsapp"
                                        name="whatsapp" value="{{ old('whatsapp', $lead->whatsapp) }}" placeholder="(11) 99999-9999" required>
                                    @error('whatsapp')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="empresa">Nome da empresa <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('empresa') is-invalid @enderror" id="empresa"
                                        name="empresa" value="{{ old('empresa', $lead->empresa) }}" placeholder="Nome da empresa" required>
                                    @error('empresa')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="segmento">Segmento</label>
                                    <select class="form-control @error('segmento') is-invalid @enderror" name="segmento"
                                        id="segmento">
                                        <option value="" disabled selected>Selecione</option>
                                        <option value="Saúde e Medicina" {{ old('segmento', $lead->segmento) == 'Saúde e Medicina' ? 'selected' : ''}}>Saúde e Medicina</option>
                                        <option value="Tecnologia / SaaS" {{ old('segmento', $lead->segmento) == 'Tecnologia / SaaS' ? 'selected' : ''}} >Tecnologia / SaaS</option>
                                        <option value="Educação" {{ old('segmento', $lead->segmento) == 'Educação' ? 'selected' : ''}}>Educação</option>
                                        <option value="Serviços B2B" {{ old('segmento', $lead->segmento) == 'Serviços B2B' ? 'selected' : ''}}>Serviços B2B</option>
                                        <option value="E-commerce" {{ old('segmento', $lead->segmento) == 'E-commerce' ? 'selected' : ''}}>E-commerce</option>
                                        <option value="Imóveis" {{ old('segmento', $lead->segmento) == 'Imóveis' ? 'selected' : ''}}>Imóveis</option>
                                        <option value="Indústria" {{ old('segmento', $lead->segmento) == 'Indústria' ? 'selected' : ''}}>Indústria</option>
                                        <option value="Outro" {{ old('segmento', $lead->segmento) == 'Outro' ? 'selected' : ''}}>Outro</option>
                                    </select>
                                    @error('segmento')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="faturamento">Faturamento mensal</label>
                                    <select class="form-control @error('faturamento') is-invalid @enderror" name="faturamento"
                                        id="faturamento">                                        
                                        <option value="" disabled selected>Selecione</option>
                                        <option value="Saúde e Medicina" {{ old('faturamento', $lead->faturamento) == 'Até R$50k' ? 'selected' : ''}}>Até R$50k</option>
                                        <option value="R$50k – R$200k" {{ old('faturamento', $lead->faturamento) == 'R$50k – R$200k' ? 'selected' : ''}}>R$50k – R$200k</option>
                                        <option value="R$200k – R$500k" {{ old('faturamento', $lead->faturamento) == 'R$200k – R$500k' ? 'selected' : ''}}>R$200k – R$500k</option>
                                        <option value="R$500k – R$1M" {{ old('faturamento', $lead->faturamento) == 'R$500k – R$1M' ? 'selected' : ''}}>R$500k – R$1M</option>
                                        <option value="Acima de R$1M" {{ old('faturamento', $lead->faturamento) == 'Até R$50k' ? 'selected' : ''}}>Acima de R$1M</option>
                                    </select>
                                    @error('faturamento')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="interesse">interesse<span class="text-danger">*</span></label>
                                    <select class="form-control @error('interesse') is-invalid @enderror" name="interesse"
                                        id="interesse">
                                        <option value="" disabled selected>Selecione</option>
                                        <option value="Plano Launch" {{ old('interesse', $lead->interesse)  == 'Plano Launch' ? 'selected' : ''}}>Plano Launch</option>
                                        <option value="Plano Starter" {{ old('interesse', $lead->interesse) == 'Plano Starter' ? 'selected' : ''}}>Plano Starter</option>
                                        <option value="Plano Growth" {{ old('interesse', $lead->interesse) == 'Plano Growth' ? 'selected' : ''}}>Plano Growth</option>
                                        <option value="Plano Scale" {{ old('interesse', $lead->interesse) == 'Plano Scale' ? 'selected' : ''}}>Plano Scale</option>
                                        <option value="Equity Media" {{ old('interesse', $lead->interesse) == 'Equity Media' ? 'selected' : ''}}>Equity Media</option>
                                        <option value="Ainda não sei — quero uma recomendação" {{ old('interesse', $lead->interesse) == 'Ainda não sei — quero uma recomendação' ? 'selected' : ''}}>Ainda não sei — quero uma recomendação</option>
                                    </select>
                                    @error('interesse')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="objetivo">Qual é o principal objetivo hoje? </label>
                                    <textarea class="form-control @error('objetivo') is-invalid @enderror" id="objetivo" name="objetivo" rows="3"
                                        placeholder="Ex.: Gerar mais leads qualificados, escalar campanhas, estruturar CRM, explorar Equity Media..." required>{{ old('objetivo', $lead->objetivo) }}</textarea>
                                    @error('objetivo')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                            </div>

                            <!-- Section: Form Actions -->
                            <div class="mt-2">
                                <button type="submit" class="btn btn-primary mr-2">Atualizar Lead</button>
                                <a class="btn btn-secondary" href="{{ route('employees.index') }}">Cancel</a>
                            </div>
                            </form>
                            </div>
                            </div>
                            </div>
                            </div>
                            </div>

    
@endsection

@section('specificpagescripts')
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

</script>
@endsection
