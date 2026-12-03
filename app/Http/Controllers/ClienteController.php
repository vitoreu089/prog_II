<?php
namespace App\Http\Controllers;
use App\Models\Cliente;
use App\Support\Documento;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class ClienteController
{
    public function index(Request $request)
    {
        $entrada = $request->query('busca', '');
        $busca = is_string($entrada) ? trim($entrada) : '';
        $clientes = Cliente::query()->with('usuario')->when($busca !== '', function ($query) use ($busca) {
            $query->where(function ($q) use ($busca) {
                $q->where('nome', 'like', "%{$busca}%")->orWhere('documento', 'like', "%{$busca}%");
                if (preg_match('/^[A-Za-z0-9.\/\- ]+$/', $busca) && preg_match('/[0-9]/', $busca)) {
                    $doc = Documento::normalizar($busca);
                    $q->orWhere('documento', 'like', "%{$doc}%");
                }
            });
        })->orderBy('nome')->paginate(15)->withQueryString();
        return view('clientes.index', compact('clientes', 'busca'));
    }
    public function create()
    {
        return view('clientes.form', ['cliente' => new Cliente(['tipo' => 'PJ'])]);
    }
    public function store(Request $request)
    {
        Cliente::create($this->validar($request));
        return redirect()->route('clientes.index')->with('sucesso', 'Cliente cadastrado com sucesso.');
    }
    public function edit(Cliente $cliente)
    {
        return view('clientes.form', compact('cliente'));
    }
    public function update(Request $request, Cliente $cliente)
    {
        $cliente->update($this->validar($request, $cliente));
        return redirect()->route('clientes.index')->with('sucesso', 'Cliente atualizado com sucesso.');
    }
    public function destroy(Cliente $cliente)
    {
        $arquivos = $cliente->solicitacoes()->with('anexos')->get()->flatMap(fn ($pedido) => $pedido->anexos->pluck('caminho'))->all();
        $cliente->delete();
        Storage::disk('documentos')->delete($arquivos);
        return redirect()->route('clientes.index')->with('sucesso', 'Cliente excluído com sucesso.');
    }
    private function validar(Request $request, ?Cliente $cliente = null): array
    {
        foreach (['documento', 'cep'] as $campo) {
            if (is_string($request->input($campo))) {
                $digitos = $campo === 'documento' ? Documento::normalizar($request->input($campo)) : preg_replace('/\D/', '', $request->input($campo));
                $request->merge([$campo => $digitos === '' ? null : $digitos]);
            }
        }
        if (is_string($request->input('uf'))) {
            $request->merge(['uf' => strtoupper($request->input('uf'))]);
        }
        $documento = Rule::unique('clientes', 'documento');
        if ($cliente) $documento->ignore($cliente->id);
        return $request->validate([
            'nome' => 'required|string|max:150',
            'tipo' => 'required|in:PF,PJ',
            'documento' => ['bail', 'required', 'string', 'max:14', $documento, function ($atributo, $valor, $falha) use ($request, $cliente) {
                // Os documentos antigos podem ser mantidos, mas novos valores precisam ser válidos.
                if ($cliente && $cliente->documento === $valor && $cliente->tipo === $request->input('tipo')) return;
                if (!Documento::valido((string) $request->input('tipo'), $valor)) $falha('CPF ou CNPJ inválido. Confira os dígitos verificadores.');
            }],
            'email' => 'nullable|email|max:150',
            'telefone' => 'required|string|max:25',
            'cep' => 'nullable|digits:8',
            'logradouro' => 'nullable|string|max:150',
            'numero' => 'nullable|string|max:20',
            'complemento' => 'nullable|string|max:100',
            'bairro' => 'nullable|string|max:100',
            'cidade' => 'nullable|string|max:100',
            'uf' => 'nullable|in:AC,AL,AP,AM,BA,CE,DF,ES,GO,MA,MT,MS,MG,PA,PB,PR,PE,PI,RJ,RN,RS,RO,RR,SC,SP,SE,TO',
        ], [
            'required' => 'O campo :attribute é obrigatório.',
            'documento.unique' => 'Já existe um cliente com esse documento.',
            'cep.digits' => 'O CEP deve ter 8 dígitos.',
            'email.email' => 'Informe um e-mail válido.',
            'in' => 'O campo :attribute possui valor inválido.',
            'max.string' => 'O campo :attribute deve ter no máximo :max caracteres.',
        ]);
    }
}
