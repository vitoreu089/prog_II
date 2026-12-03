<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Anexo extends Model
{
    protected $table = 'anexos';
    protected $fillable = ['user_id', 'autor', 'perfil', 'nome', 'caminho', 'mime'];
}
