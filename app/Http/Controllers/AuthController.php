<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController
{
    public function form()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $dados = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (!Auth::attempt($dados)) {
            return back()->withErrors(['email' => 'E-mail ou senha incorretos.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        return redirect()->route($request->user()->perfil === 'admin' ? 'clientes.index' : 'portal.index');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
