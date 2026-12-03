<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class VerificarPerfil
{
    public function handle(Request $request, Closure $next, string $perfil)
    {
        $usuario = $request->user();
        abort_unless($usuario && $usuario->perfil === $perfil, 403);
        if ($perfil === 'cliente') {
            abort_unless($usuario->cliente()->exists(), 403);
        }
        return $next($request);
    }
}
