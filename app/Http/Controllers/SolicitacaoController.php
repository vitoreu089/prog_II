<?php
namespace App\Http\Controllers;
use App\Models\Solicitacao;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class SolicitacaoController
{
    public function index()
    {
        $solicitacoes = Solicitacao::with('cliente')->latest('id')->paginate(15);
        return view('solicitacoes.index', ['solicitacoes' => $solicitacoes, 'status' => Solicitacao::STATUS]);
    }
    public function update(Request $request, Solicitacao $solicitacao)
    {
        $dados = $request->validate(['status' => ['required', Rule::in(Solicitacao::STATUS)]]);
        $solicitacao->update($dados);
        return redirect()->route('solicitacoes.index')->with('sucesso', 'Situação atualizada.');
    }
}
