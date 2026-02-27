@extends('dashboard.body.main')

@section('container')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Lead Details</h4>
                        </div>
                        <div>
                            <a href="{{ route('leads.edit', $lead->id) }}" class="btn btn-primary font-size-14">Edit
                                Lead</a>
                            <a href="{{ route('leads.index') }}" class="btn btn-secondary font-size-14">Back</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Section: Left Profile (Image & Contact) -->
                            <div class="col-lg-4 col-md-12 mb-4 mb-lg-0 pr-lg-4 border-lg-right">
                                <div class="d-flex align-items-center mb-4 justify-content-center justify-content-lg-start">
                                    
                                    <div class="ml-3">
                                        <h4 class="mb-1">{{ $lead->nome }}</h4>
                                        <p class="mb-2 text-muted">Lead ID: #{{ $lead->id }}</p>
                                    </div>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <div class="d-flex align-items-center">
                                            <x-heroicon-o-envelope class="w-6 h-6 mr-3 text-primary" />
                                            <span class="mb-0">{{ $lead->email }}</span>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <div class="d-flex align-items-center">
                                            <x-heroicon-o-phone class="w-6 h-6 mr-3 text-primary" />
                                            <span class="mb-0">{{ $lead->whatsapp }}</span>
                                        </div>
                                    </li>                                    
                                </ul>
                            </div>

                            <!-- Section: Right Detailed Info -->
                            <div class="col-lg-8 col-md-12 pl-lg-4">
                                <h5 class="mb-3">Informação</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <h6 class="text-muted">Empresa</h6>
                                        <p class="font-weight-bold">{{ $lead->empresa }}</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <h6 class="text-muted">Cargo</h6>
                                        <p class="font-weight-bold">{{ $lead->cargo }}</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <h6 class="text-muted">Segmento</h6>
                                        <p class="font-weight-bold">{{ $lead->segmento }}</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <h6 class="text-muted">Faturamento mensal</h6>
                                        <p class="font-weight-bold">{{ $lead->faturamento }}</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <h6 class="text-muted">Interesse Principal</h6>
                                        <p class="font-weight-bold text-success">${{ $lead->interesse }}
                                        </p>
                                    </div>                                    
                                    <div class="col-md-12 mb-3">
                                        <h6 class="text-muted">Qual é o principal objetivo hoje?</h6>
                                        <p class="font-weight-bold">{{ $lead->objetivo }}</p>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <h6 class="text-muted">Entrada</h6>
                                        <p class="font-weight-bold">{{ $lead->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
