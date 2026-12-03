<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'perfil', 'cliente_id'];
    protected $attributes = ['perfil' => 'cliente'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    protected $hidden = ['password', 'remember_token'];
}
