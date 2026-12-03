<?php
namespace App\Http\Controllers;
use App\Models\Anexo;
use App\Models\Solicitacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnexoController
{
    private function autorizar(Request $request, Solicitacao $solicitacao): void
    {
        $usuario = $request->user();
        abort_unless($usuario->perfil === 'admin' || ($usuario->perfil === 'cliente' && (int) $usuario->cliente_id === (int) $solicitacao->cliente_id), 403);
    }

    public function index(Request $request, Solicitacao $solicitacao)
    {
        $this->autorizar($request, $solicitacao);
        $solicitacao->load('cliente', 'anexos');
        return view('solicitacoes.documentos', compact('solicitacao'));
    }

    public function store(Request $request, Solicitacao $solicitacao)
    {
        $this->autorizar($request, $solicitacao);
        $request->validate(['foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120'], [
            'foto.required' => 'Selecione ou capture uma imagem.',
            'foto.image' => 'O arquivo deve ser uma imagem.',
            'foto.mimes' => 'Use uma foto JPG, PNG ou WEBP.',
            'foto.max' => 'O limite é de 5 MB por imagem.',
        ]);
        $foto = $request->file('foto');
        $caminho = $foto->store('solicitacoes/'.$solicitacao->id, 'documentos');
        abort_unless($caminho, 500, 'Não foi possível salvar o arquivo.');
        try {
            $solicitacao->anexos()->create([
                'user_id' => $request->user()->id, 'autor' => $request->user()->name,
                'perfil' => $request->user()->perfil, 'nome' => Str::limit($foto->getClientOriginalName(), 195, ''),
                'caminho' => $caminho, 'mime' => $foto->getMimeType(),
            ]);
        } catch (\Throwable $erro) {
            Storage::disk('documentos')->delete($caminho);
            throw $erro;
        }
        return redirect()->route('anexos.index', $solicitacao)->with('sucesso', 'Documento anexado.');
    }

    public function show(Request $request, Solicitacao $solicitacao, Anexo $anexo)
    {
        $this->autorizar($request, $solicitacao);
        abort_unless((int) $anexo->solicitacao_id === (int) $solicitacao->id, 404);
        $disco = Storage::disk('documentos');
        abort_unless($disco->exists($anexo->caminho), 404);
        return response()->file($disco->path($anexo->caminho), ['Content-Type' => $anexo->mime, 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store']);
    }

    public function destroy(Request $request, Solicitacao $solicitacao, Anexo $anexo)
    {
        $this->autorizar($request, $solicitacao);
        abort_unless((int) $anexo->solicitacao_id === (int) $solicitacao->id, 404);
        abort_unless($request->user()->perfil === 'admin' || (int) $anexo->user_id === (int) $request->user()->id, 403);
        $caminho = $anexo->caminho;
        $anexo->delete();
        Storage::disk('documentos')->delete($caminho);
        return redirect()->route('anexos.index', $solicitacao)->with('sucesso', 'Documento removido.');
    }
}
