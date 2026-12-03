<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\AnexoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AcessoClienteController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\SolicitacaoController;
use App\Http\Middleware\VerificarPerfil;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (!auth()->check()) return redirect()->route('login');
    return redirect()->route(auth()->user()->perfil === 'admin' ? 'clientes.index' : 'portal.index');
})->name('inicio');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.entrar');
});
Route::middleware('auth')->group(function () {
    Route::get('/solicitacoes/{solicitacao}/documentos', [AnexoController::class, 'index'])->name('anexos.index');
    Route::post('/solicitacoes/{solicitacao}/documentos', [AnexoController::class, 'store'])->name('anexos.store');
    Route::get('/solicitacoes/{solicitacao}/documentos/{anexo}', [AnexoController::class, 'show'])->name('anexos.show');
    Route::delete('/solicitacoes/{solicitacao}/documentos/{anexo}', [AnexoController::class, 'destroy'])->name('anexos.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::middleware(VerificarPerfil::class.':admin')->group(function () {
        Route::post('/api/documentos/validar', [DocumentoController::class, 'validar'])->middleware('throttle:60,1')->name('documentos.validar');
        Route::resource('clientes', ClienteController::class)->except('show')->parameters(['clientes' => 'cliente']);
        Route::get('/clientes/{cliente}/acesso', [AcessoClienteController::class, 'edit'])->name('clientes.acesso');
        Route::put('/clientes/{cliente}/acesso', [AcessoClienteController::class, 'update'])->name('clientes.acesso.update');
        Route::delete('/clientes/{cliente}/acesso', [AcessoClienteController::class, 'destroy'])->name('clientes.acesso.destroy');
        Route::get('/solicitacoes', [SolicitacaoController::class, 'index'])->name('solicitacoes.index');
        Route::patch('/solicitacoes/{solicitacao}', [SolicitacaoController::class, 'update'])->name('solicitacoes.update');
    });
    Route::middleware(VerificarPerfil::class.':cliente')->group(function () {
        Route::get('/portal', [PortalController::class, 'index'])->name('portal.index');
        Route::post('/portal/solicitacoes', [PortalController::class, 'store'])->name('portal.solicitacoes.store');
    });
});
