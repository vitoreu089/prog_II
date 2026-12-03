<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Cliente extends Model
{
    protected $table = 'clientes';
    protected $fillable = ['nome', 'tipo', 'documento', 'email', 'telefone', 'cep', 'logradouro', 'numero', 'complemento', 'bairro', 'cidade', 'uf'];

    public function usuario()
    {
        return $this->hasOne(User::class);
    }

    public function solicitacoes()
    {
        return $this->hasMany(Solicitacao::class);
    }

    public function documentoFormatado(): string
    {
        if ($this->tipo === 'PF') {
            return preg_replace('/^(\d{3})(\d{3})(\d{3})(\d{2})$/', '$1.$2.$3-$4', $this->documento);
        }
        return preg_replace('/^([A-Z0-9]{2})([A-Z0-9]{3})([A-Z0-9]{3})([A-Z0-9]{4})(\d{2})$/', '$1.$2.$3/$4-$5', $this->documento);
    }
}
