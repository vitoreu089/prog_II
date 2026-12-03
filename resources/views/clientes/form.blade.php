@extends('layouts.app')
@section('titulo', $cliente->exists ? 'Editar cliente' : 'Novo cliente')
@section('conteudo')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $cliente->exists ? 'Editar cliente' : 'Novo cliente' }}</h1>
    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary btn-sm">Voltar</a>
</div>
@include('partials.erros')
<form method="POST" action="{{ $cliente->exists ? route('clientes.update', $cliente) : route('clientes.store') }}" class="painel" id="form-cliente" data-validacao="{{ route('documentos.validar') }}">
    @csrf
    @if($cliente->exists)
        @method('PUT')
    @endif
    <h2 class="h6 secao">Dados do cliente</h2>
    <div class="row g-3 mb-4">
        <div class="col-md-7"><label for="nome" class="form-label">Nome / razão social *</label><input class="form-control" name="nome" id="nome" maxlength="150" required value="{{ old('nome', $cliente->nome) }}"></div>
        <div class="col-md-2"><label for="tipo" class="form-label">Tipo *</label><select class="form-select" name="tipo" id="tipo"><option value="PJ" @selected(old('tipo', $cliente->tipo) === 'PJ')>Pessoa jurídica</option><option value="PF" @selected(old('tipo', $cliente->tipo) === 'PF')>Pessoa física</option></select></div>
        <div class="col-md-3"><label for="documento" class="form-label">CPF / CNPJ *</label><input class="form-control" name="documento" id="documento" maxlength="18" required value="{{ old('documento', $cliente->documento) }}"><div id="retorno-documento" class="form-text" role="status">Validação dos dígitos, sem consulta cadastral.</div></div>
        <div class="col-md-7"><label for="email" class="form-label">E-mail</label><input class="form-control" name="email" id="email" type="email" maxlength="150" value="{{ old('email', $cliente->email) }}"></div>
        <div class="col-md-5">
    <label for="telefone" class="form-label">Telefone *</label>
    <input class="form-control" name="telefone" id="telefone" type="tel" maxlength="25" required value="{{ old('telefone', $cliente->telefone) }}"></div>
    </div>
    <h2 class="h6 secao">Endereço</h2>
    <div class="row g-3">
        <div class="col-md-5"><label for="cep" class="form-label">CEP</label><div class="input-group"><input class="form-control" name="cep" id="cep" maxlength="9" inputmode="numeric" value="{{ old('cep', $cliente->cep) }}"><button type="button" class="btn btn-outline-success" id="buscar-cep">Buscar CEP</button></div><div id="retorno-cep" class="form-text" role="status">Consulta de endereço pelo ViaCEP.</div></div>
        <div class="col-md-7"><label for="logradouro" class="form-label">Logradouro</label><input class="form-control" name="logradouro" id="logradouro" maxlength="150" value="{{ old('logradouro', $cliente->logradouro) }}"></div>
        <div class="col-md-2"><label for="numero" class="form-label">Número</label><input class="form-control" name="numero" id="numero" maxlength="20" value="{{ old('numero', $cliente->numero) }}"></div>
        <div class="col-md-5"><label for="complemento" class="form-label">Complemento</label><input class="form-control" name="complemento" id="complemento" maxlength="100" value="{{ old('complemento', $cliente->complemento) }}"></div>
        <div class="col-md-5"><label for="bairro" class="form-label">Bairro</label><input class="form-control" name="bairro" id="bairro" maxlength="100" value="{{ old('bairro', $cliente->bairro) }}"></div>
        <div class="col-md-4"><label for="uf" class="form-label">Estado</label><select class="form-select" name="uf" id="uf"><option value="">Selecione</option>
            @foreach(['AC'=>'Acre','AL'=>'Alagoas','AP'=>'Amapá','AM'=>'Amazonas','BA'=>'Bahia','CE'=>'Ceará','DF'=>'Distrito Federal','ES'=>'Espírito Santo','GO'=>'Goiás','MA'=>'Maranhão','MT'=>'Mato Grosso','MS'=>'Mato Grosso do Sul','MG'=>'Minas Gerais','PA'=>'Pará','PB'=>'Paraíba','PR'=>'Paraná','PE'=>'Pernambuco','PI'=>'Piauí','RJ'=>'Rio de Janeiro','RN'=>'Rio Grande do Norte','RS'=>'Rio Grande do Sul','RO'=>'Rondônia','RR'=>'Roraima','SC'=>'Santa Catarina','SP'=>'São Paulo','SE'=>'Sergipe','TO'=>'Tocantins'] as $sigla => $estado)
                <option value="{{ $sigla }}" @selected(old('uf', $cliente->uf) === $sigla)>{{ $estado }} ({{ $sigla }})</option>
            @endforeach
        </select></div>
        <div class="col-md-8"><label for="cidade" class="form-label">Cidade</label><select class="form-select" name="cidade" id="cidade"><option value="">Selecione</option>@if(old('cidade', $cliente->cidade))<option selected value="{{ old('cidade', $cliente->cidade) }}">{{ old('cidade', $cliente->cidade) }}</option>@endif</select>
            <input class="form-control mt-1" id="cidade-manual" maxlength="100" placeholder="Digite a cidade" hidden disabled>
            <div id="retorno-cidades" class="form-text" role="status">Municípios consultados na API do IBGE.</div>
        </div>
    </div>
    <div class="d-flex gap-2 align-items-center mt-4 pt-3 border-top"><button class="btn btn-real">Salvar</button><a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a><small class="text-secondary ms-auto">* Campos obrigatórios</small></div>
</form>
@endsection
