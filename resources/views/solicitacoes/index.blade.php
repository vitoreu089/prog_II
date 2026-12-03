@extends('layouts.app')
@section('titulo', 'Solicitações')
@section('conteudo')
<h1 class="h3 mb-1">Solicitações dos clientes</h1>
<p class="text-secondary">Acompanhe os pedidos de serviço e atualize a situação de cada um.</p>
<section class="painel">
    @include('partials.erros')
    <div class="table-responsive"><table class="table align-middle">
        <thead class="table-light"><tr><th>Protocolo</th><th>Cliente</th><th>Assunto / descrição</th><th>Data</th><th>Situação</th></tr></thead>
        <tbody>
            @forelse($solicitacoes as $solicitacao)
            <tr>
                <td>#{{ $solicitacao->id }}</td><td>{{ $solicitacao->cliente->nome }}</td>
                <td>{{ $solicitacao->assunto }}<div><a class="btn btn-sm btn-outline-success my-1" href="{{ route('anexos.index', $solicitacao) }}">Documentos</a></div><div class="small text-secondary text-break" style="white-space: pre-wrap">{{ $solicitacao->descricao }}</div></td>
                <td class="text-nowrap">{{ $solicitacao->created_at->format('d/m/Y') }}</td>
                <td><form class="d-flex gap-2" method="POST" action="{{ route('solicitacoes.update', $solicitacao) }}">
                    @csrf
                    @method('PATCH')
                    <select class="form-select form-select-sm" name="status" aria-label="Situação da solicitação {{ $solicitacao->id }}" style="min-width: 135px">
                        @foreach($status as $opcao)
                        <option value="{{ $opcao }}" @selected($solicitacao->status === $opcao)>{{ $opcao }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-real">Salvar</button>
                </form></td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-secondary">Nenhuma solicitação registrada.</td></tr>
            @endforelse
        </tbody>
    </table></div>
    {{ $solicitacoes->links() }}
</section>
@endsection
