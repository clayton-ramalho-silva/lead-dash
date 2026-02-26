<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>SMKTY — Seu Parceiro de Crescimento</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400&display=swap" rel="stylesheet">

    <!-- CSS -->
    @include('site.global.styles')    
</head>

<body>
    <!-- Topo -->
    @include('site.body.navbar')
    
    <!-- Conteúdo -->
    @yield('container')

    <!-- Contato -->
    @include('site.body.contact')
    
    <!-- Rodapé -->
    @include('site.body.footer')
    
    <!-- Scripts -->
    @include('site.global.scripts')

    @stack('scripts')
</body>
</html>
