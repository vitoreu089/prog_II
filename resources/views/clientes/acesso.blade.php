@extends('layouts.app')
@section('titulo', 'Acesso do cliente')
@section('conteudo')
<h1 class="h3 mb-1">{{ $usuario ? 'Gerenciar acesso' : 'Criar acesso' }}</h1>
<p class="text-secondary">{{ $cliente->nome }} - {{ $cliente->documentoFormatado() }}</p>
<section class="painel" style="max-width: 650px">
    @include('partials.erros')
    <form method="POST" action="{{ route('clientes.acesso.update', $cliente) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label" for="email">E-mail de login</label>
            <input class="form-control" type="email" id="email" name="email" maxlength="150" value="{{ old('email', $usuario?->email ?? $cliente->email) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">{{ $usuario ? 'Nova senha' : 'Senha inicial' }}</label>
            <input class="form-control" type="password" name="password" id="password" autocomplete="new-password" minlength="8" maxlength="72" @if(!$usuario) required @endif>
            <div class="form-text">Mínimo de 8 caracteres. {{ $usuario ? 'Deixe em branco para manter a senha atual.' : '' }}</div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password_confirmation">Confirmar senha</label>
            <input class="form-control" type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" maxlength="72" @if(!$usuario) required @endif>
        </div>
        <button class="btn btn-real">Salvar acesso</button>
        <a class="btn btn-outline-secondary" href="{{ route('clientes.index') }}">Voltar</a>
    </form>
    @if($usuario)
    <hr>
    <form method="POST" action="{{ route('clientes.acesso.destroy', $cliente) }}" class="excluir" data-confirmacao="Remover o acesso deste cliente? O cadastro e as solicitações serão mantidos.">
        @csrf
        @method('DELETE')
        <button class="btn btn-outline-danger btn-sm">Remover acesso</button>
    </form>
    @endif
</section>
@endsection
