<?php
namespace Database\Seeders;
use App\Models\Cliente;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class AcessoDemoSeeder extends Seeder
{
    public function run(): void
    {
        $cliente = Cliente::firstOrCreate(['documento' => '00000000099'], [
            'nome' => 'Cliente Demonstração', 'tipo' => 'PF', 'email' => 'cliente@real.local', 'cidade' => 'Montes Claros', 'uf' => 'MG',
        ]);
        if ($cliente->nome !== 'Cliente Demonstração' || $cliente->usuario || User::where('email', 'cliente@real.local')->exists()) {
            $this->command->warn('Conta de demonstração já existe ou há conflito de cadastro. Nenhum acesso foi alterado.');
            return;
        }
        $cliente->usuario()->create([
            'name' => $cliente->nome, 'email' => 'cliente@real.local', 'password' => Hash::make('Cliente@123'), 'perfil' => 'cliente',
        ]);
        $cliente->solicitacoes()->create(['assunto' => 'Declaração de rendimentos', 'descricao' => 'Gostaria de solicitar uma declaração de rendimentos.', 'status' => 'Pendente']);
    }
}
