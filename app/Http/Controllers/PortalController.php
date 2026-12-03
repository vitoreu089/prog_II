<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class PortalController
{
    public function index(Request $request)
    {
        $cliente = $request->user()->cliente;
        $solicitacoes = $cliente->solicitacoes()->latest('id')->paginate(10);
        return view('portal.index', compact('cliente', 'solicitacoes'));
    }
    public function store(Request $request)
    {
        $dados = $request->validate([
            'assunto' => 'required|string|max:100',
            'descricao' => 'required|string|max:2000',
        ]);
        $request->user()->cliente->solicitacoes()->create($dados + ['status' => 'Pendente']);
        return redirect()->route('portal.index')->with('sucesso', 'Solicitação enviada.');
    }
}
