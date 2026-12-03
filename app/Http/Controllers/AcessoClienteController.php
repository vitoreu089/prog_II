<?php
namespace App\Http\Controllers;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
class AcessoClienteController
{
    public function edit(Cliente $cliente)
    {
        return view('clientes.acesso', ['cliente' => $cliente, 'usuario' => $cliente->usuario]);
    }
    public function update(Request $request, Cliente $cliente)
    {
        $usuario = $cliente->usuario;
        $email = Rule::unique('users', 'email');
        if ($usuario) $email->ignore($usuario->id);
        $dados = $request->validate([
            'email' => ['required', 'email', 'max:150', $email],
            'password' => [$usuario ? 'nullable' : 'required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], ['email.unique' => 'Este e-mail já está em uso.', 'password.confirmed' => 'As senhas não conferem.', 'password.min' => 'A senha deve ter pelo menos 8 caracteres.']);
        $atributos = ['name' => \Illuminate\Support\Str::limit($cliente->nome, 100, ''), 'email' => $dados['email'], 'perfil' => 'cliente'];
        if (!empty($dados['password'])) {
            $atributos['password'] = Hash::make($dados['password']);
        }
        $cliente->usuario()->updateOrCreate(['cliente_id' => $cliente->id], $atributos);
        return redirect()->route('clientes.index')->with('sucesso', 'Acesso do cliente salvo.');
    }
    public function destroy(Cliente $cliente)
    {
        $cliente->usuario()->delete();
        return redirect()->route('clientes.index')->with('sucesso', 'Acesso removido. O cadastro foi mantido.');
    }
}
