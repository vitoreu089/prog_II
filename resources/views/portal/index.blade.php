@extends('layouts.app')
@section('titulo', 'Área do cliente')
@section('conteudo')
<h1 class="h3 mb-1">Área do cliente</h1>
<p class="text-secondary">Consulte seu cadastro e acompanhe os serviços solicitados.</p>
<section class="painel mb-3">
    <h2 class="h5 secao mb-3">Meus dados</h2>
    <div class="row g-3">
        <div class="col-md-6"><strong>Nome / razão social</strong><div>{{ $cliente->nome }}</div></div>
        <div class="col-md-6"><strong>CPF / CNPJ</strong><div>{{ $cliente->documentoFormatado() }}</div></div>
        <div class="col-md-6"><strong>E-mail cadastral</strong><div>{{ $cliente->email ?: 'Não informado' }}</div></div>
        <div class="col-md-6"><strong>Telefone</strong><div>{{ $cliente->telefone ?: 'Não informado' }}</div></div>
        <div class="col-12"><strong>Endereço</strong><div>{{ implode(' - ', array_filter([$cliente->logradouro, $cliente->numero, $cliente->complemento, $cliente->bairro, $cliente->cidade, $cliente->uf, $cliente->cep], fn($valor) => $valor !== null && $valor !== '')) ?: 'Não informado' }}</div></div>
    </div>
    <p class="small text-secondary mt-3 mb-0">Para atualizar os dados, solicite uma alteração ao escritório.</p>
</section>
<section class="painel mb-3">
    <h2 class="h5 secao mb-3">Nova solicitação</h2>
    @include('partials.erros')
    <form method="POST" action="{{ route('portal.solicitacoes.store') }}">
        @csrf
        <div class="mb-3"><label class="form-label" for="assunto">Assunto</label><input class="form-control" id="assunto" name="assunto" maxlength="100" value="{{ old('assunto') }}" placeholder="Ex.: Emissão de declaração" required></div>
        <div class="mb-3"><label class="form-label" for="descricao">Descrição</label><textarea class="form-control" name="descricao" id="descricao" rows="3" maxlength="2000" required>{{ old('descricao') }}</textarea></div>
        <button class="btn btn-real">Enviar solicitação</button>
    </form>
</section>
<section class="painel">
    <h2 class="h5 secao mb-3">Minhas solicitações</h2>
    <div class="table-responsive"><table class="table align-middle">
        <thead class="table-light"><tr><th>Protocolo</th><th>Assunto / descrição</th><th>Data</th><th>Situação</th></tr></thead>
        <tbody>
            @forelse($solicitacoes as $solicitacao)
            <tr><td>#{{ $solicitacao->id }}</td><td>{{ $solicitacao->assunto }}<div><a class="btn btn-sm btn-outline-success my-1" href="{{ route('anexos.index', $solicitacao) }}">Documentos</a></div><div class="small text-secondary text-break" style="white-space: pre-wrap">{{ $solicitacao->descricao }}</div></td><td class="text-nowrap">{{ $solicitacao->created_at->format('d/m/Y') }}</td><td>{{ $solicitacao->status }}</td></tr>
            @empty
            <tr><td colspan="4" class="text-center text-secondary">Nenhuma solicitação registrada.</td></tr>
            @endforelse
        </tbody>
    </table></div>
    {{ $solicitacoes->links() }}
</section>
@endsection
