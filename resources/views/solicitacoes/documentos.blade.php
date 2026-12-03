@extends('layouts.app')
@section('titulo', 'Documentos da solicitação')
@section('conteudo')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Documentos - #{{ $solicitacao->id }}</h1>
    <a class="btn btn-outline-secondary btn-sm" href="{{ route(auth()->user()->perfil === 'admin' ? 'solicitacoes.index' : 'portal.index') }}">Voltar</a>
</div>
<section class="painel mb-3">
    <h2 class="h5 secao">{{ $solicitacao->assunto }}</h2>
    <p class="mb-1"><strong>Cliente:</strong> {{ $solicitacao->cliente->nome }}</p>
    <p class="mb-1"><strong>Situação:</strong> {{ $solicitacao->status }}</p>
    <p class="mb-0 text-break" style="white-space: pre-wrap">{{ $solicitacao->descricao }}</p>
</section>
<section class="painel mb-3">
    <h2 class="h5 secao">Anexar documento</h2>
    @include('partials.erros')
    <form id="form-foto" method="POST" enctype="multipart/form-data" action="{{ route('anexos.store', $solicitacao) }}">
        @csrf
        <label for="foto" class="form-label">Selecione uma foto do documento</label>
        <input class="form-control" type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp" required>
        <div class="form-text">JPG, PNG ou WEBP, até 5 MB por imagem.</div>
        <div class="d-flex flex-wrap gap-2 mt-3">
            <button type="button" id="abrir-camera" class="btn btn-outline-success">Abrir câmera</button>
            <button type="button" id="capturar-foto" class="btn btn-outline-success" hidden>Capturar foto</button>
            <button type="button" id="fechar-camera" class="btn btn-outline-secondary" hidden>Fechar câmera</button>
            <button class="btn btn-real">Enviar foto</button>
        </div>
        <div id="retorno-camera" class="form-text mt-2" role="status"></div>
        <video id="camera" class="mt-3 documento-preview" autoplay playsinline muted hidden></video>
        <img id="preview-foto" class="mt-3 documento-preview" alt="Prévia da foto selecionada" hidden>
    </form>
</section>
<section class="painel">
    <h2 class="h5 secao">Fotos anexadas</h2>
    <div class="row g-3">
        @forelse($solicitacao->anexos as $anexo)
            <div class="col-sm-6 col-md-4">
                <div class="border rounded p-3 h-100">
                    <a href="{{ route('anexos.show', [$solicitacao, $anexo]) }}" target="_blank" rel="noopener"><img class="anexo-miniatura mb-2" loading="lazy" src="{{ route('anexos.show', [$solicitacao, $anexo]) }}" alt="{{ $anexo->nome }}"></a>
                    <div class="text-break">{{ $anexo->nome }}</div>
                    <div class="small text-secondary">{{ $anexo->autor }} ({{ $anexo->perfil === 'admin' ? 'Administrador' : 'Cliente' }}) - {{ $anexo->created_at->format('d/m/Y H:i') }}</div>
                    @if(auth()->user()->perfil === 'admin' || auth()->id() == $anexo->user_id)
                        <form class="excluir mt-2" method="POST" action="{{ route('anexos.destroy', [$solicitacao, $anexo]) }}" data-confirmacao="Remover esta foto?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Remover</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-secondary mb-0">Nenhum documento anexado.</p>
        @endforelse
    </div>
</section>
@endsection
