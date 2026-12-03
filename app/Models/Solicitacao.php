<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Solicitacao extends Model
{
    protected $table = 'solicitacoes';
    protected $fillable = ['assunto', 'descricao', 'status'];
    public const STATUS = ['Pendente', 'Em andamento', 'Concluída', 'Cancelada'];

    public function anexos()
    {
        return $this->hasMany(Anexo::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
