@extends('layouts.app')
@section('titulo', 'Login')
@section('conteudo')
<section class="painel login mx-auto">
    <h1 class="h4 mb-1">Acesso ao sistema</h1>
    <p class="text-secondary mb-4">Informe seu e-mail e senha para acessar o sistema.</p>
    @include('partials.erros')
    <form method="POST" action="{{ route('login.entrar') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
        </div>
        <div class="mb-4">
            <label for="password" class="form-label">Senha</label>
            <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button class="btn btn-real w-100">Entrar</button>
    </form>
</section>
@endsection
