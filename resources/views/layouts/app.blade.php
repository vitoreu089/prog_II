<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Real Contabilidade') - Real Contabilidade</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/estilo.css') }}">
</head>
<body>
<header class="cabecalho">
    <div class="container d-flex align-items-center justify-content-between py-3">
        <img class="logo" src="{{ asset('assets/logo.webp') }}" alt="Real Contabilidade">
        @auth
        <div class="d-flex align-items-center gap-3">
            <span class="text-secondary small">{{ auth()->user()->name }} - {{ auth()->user()->perfil === 'admin' ? 'Administrador' : 'Cliente' }}</span>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button class="btn btn-outline-secondary btn-sm">Sair</button>
            </form>
        </div>
        @endauth
    </div>
</header>
@auth
<nav class="menu"><div class="container">
    @if(auth()->user()->perfil === 'admin')
        <a href="{{ route('clientes.index') }}" @if(request()->routeIs('clientes.*')) aria-current="page" @endif>Clientes</a>
        <a href="{{ route('solicitacoes.index') }}" @if(request()->routeIs('solicitacoes.*')) aria-current="page" @endif>Solicitações</a>
    @else
        <a href="{{ route('portal.index') }}" aria-current="page">Minha área</a>
    @endif
</div></nav>
@endauth
<main class="container py-4">
    @if(session('sucesso'))
        <div class="alert alert-success" role="status">{{ session('sucesso') }}</div>
    @endif
    @yield('conteudo')
</main>
<footer class="container text-secondary small py-3 border-top mt-3">Real Contabilidade &middot; Sistema de cadastro de clientes</footer>
<script src="{{ asset('assets/sistema.js') }}"></script>
</body>
</html>
