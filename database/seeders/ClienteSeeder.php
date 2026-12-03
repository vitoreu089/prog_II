<?php
namespace Database\Seeders;
use App\Models\Cliente;
use Illuminate\Database\Seeder;
class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = [
            ['nome' => 'Comercial Horizonte (exemplo)', 'tipo' => 'PJ', 'documento' => '00000000000101', 'email' => 'comercial@example.com', 'telefone' => '(38) 0000-0001', 'cidade' => 'Montes Claros', 'uf' => 'MG'],
            ['nome' => 'Marina Alves (exemplo)', 'tipo' => 'PF', 'documento' => '00000000002', 'email' => 'marina@example.com', 'telefone' => '(38) 0000-0002', 'cidade' => 'Montes Claros', 'uf' => 'MG'],
            ['nome' => 'Oficina Central (exemplo)', 'tipo' => 'PJ', 'documento' => '00000000000103', 'email' => 'oficina@example.com', 'telefone' => '(38) 0000-0003', 'cidade' => 'Bocaiuva', 'uf' => 'MG'],
        ];
        foreach ($clientes as $cliente) Cliente::firstOrCreate(['documento' => $cliente['documento']], $cliente);
    }
}
