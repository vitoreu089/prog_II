<?php
namespace App\Http\Controllers;
use App\Support\Documento;
use Illuminate\Http\Request;

class DocumentoController
{
    public function validar(Request $request)
    {
        $dados = $request->validate(['tipo' => 'required|in:PF,PJ', 'documento' => 'required|string|max:30']);
        $valido = Documento::valido($dados['tipo'], $dados['documento']);
        return response()->json([
            'valido' => $valido,
            'mensagem' => $valido ? 'Dígitos verificadores válidos.' : 'CPF ou CNPJ inválido. Confira o documento.',
        ]);
    }
}
