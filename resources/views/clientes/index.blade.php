@extends('layouts.app')
@section('titulo', 'Clientes')
@section('conteudo')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div><h1 class="h3 mb-1">Clientes</h1><p class="text-secondary mb-0">Cadastro de pessoas físicas e jurídicas.</p></div>
    <a href="{{ route('clientes.create') }}" class="btn btn-real">+ Novo cliente</a>
</div>
<section class="painel">
    <form method="GET" action="{{ route('clientes.index') }}" class="row g-2 mb-3 align-items-end">
        <div class="col-sm-8 col-lg-6">
            <label for="busca" class="form-label">Pesquisar por nome ou documento</label>
            <input class="form-control" id="busca" name="busca" value="{{ $busca }}" placeholder="Digite o nome ou CPF/CNPJ">
        </div>
        <div class="col-auto"><button class="btn btn-real">Pesquisar</button> <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Limpar</a></div>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Nome / razão social</th><th>CPF / CNPJ</th><th>Tipo</th><th>Cidade / UF</th><th>Telefone</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
                @forelse($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->nome }}<div class="small text-secondary">{{ $cliente->email }}</div></td>
                    <td class="text-nowrap">{{ $cliente->documentoFormatado() }}</td>
                    <td>{{ $cliente->tipo }}</td>
                    <td>{{ $cliente->cidade }}{{ $cliente->uf ? ' / '.$cliente->uf : '' }}</td>
                    <td class="text-nowrap">{{ $cliente->telefone }}</td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('clientes.edit', $cliente) }}">Editar</a>
                        <a class="btn btn-sm btn-outline-success" href="{{ route('clientes.acesso', $cliente) }}">{{ $cliente->usuario ? 'Gerenciar acesso' : 'Criar acesso' }}</a>
                        <form method="POST" action="{{ route('clientes.destroy', $cliente) }}" class="d-inline excluir" data-confirmacao="Excluir o cliente, sua conta de acesso e suas solicitações?">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Excluir</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Nenhum cliente encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="small text-secondary mt-3 mb-2">{{ $clientes->total() }} registro(s) encontrado(s).</p>
    {{ $clientes->links() }}
</section>
@endsection
