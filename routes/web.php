<?php

use App\Http\Controllers\AltoNivel\AgendaController;
use App\Http\Controllers\AltoNivel\OrdemCmController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\ControleInterno\ControleInternoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Integridade\IntegridadeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Autenticação e Acesso
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/2fa', [TwoFactorController::class, 'show2faForm']);
Route::post('/2fa', [TwoFactorController::class, 'verify2fa']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Painel Principal (Dashboard)
|--------------------------------------------------------------------------
*/
Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Módulo: Assuntos de Alto Nível - Agenda & Deliberações
|--------------------------------------------------------------------------
*/
Route::prefix('alto-nivel/agenda')->group(function () {
    Route::get('/', [AgendaController::class, 'index'])->name('alto-nivel.agenda');
    Route::post('/salvar', [AgendaController::class, 'storeAgenda']);
    Route::post('/evento/salvar', [AgendaController::class, 'storeEvento']);
    Route::post('/evento/atualizar', [AgendaController::class, 'atualizarEvento']);
    Route::get('/evento/historico', [AgendaController::class, 'obterHistorico']);
});
Route::get('/assuntos-alto-nivel', [AgendaController::class, 'index']);
Route::get('/alto-nivel/deliberacoes', [AgendaController::class, 'index'])->name('alto-nivel.deliberacoes');

/*
|--------------------------------------------------------------------------
| Módulo: Assuntos de Alto Nível - Ordens do CM
|--------------------------------------------------------------------------
*/
Route::prefix('alto-nivel/ordens-cm')->group(function () {
    // 1. Listagem Principal
    Route::get('/', [OrdemCmController::class, 'index'])->name('alto-nivel.ordens-cm');

    // 2. Cadastro de Nova Ordem
    Route::post('/salvar', [OrdemCmController::class, 'store'])->name('alto-nivel.ordens-cm.store');

    // 3. Atualização de Ordem
    Route::post('/atualizar/{id}', [OrdemCmController::class, 'update'])->name('alto-nivel.ordens-cm.update');

    // 4. Sub-rotas Específicas por ID (Subsídios e Histórico)
    Route::get('/{id}/subsidios', [OrdemCmController::class, 'getSubsidios'])->name('alto-nivel.ordens-cm.subsidios');
    Route::post('/{id}/subsidios', [OrdemCmController::class, 'storeSubsidio'])->name('alto-nivel.ordens-cm.subsidios.store');
    Route::get('/{id}/historico', [OrdemCmController::class, 'getHistorico'])->name('alto-nivel.ordens-cm.historico');

    // 5. Exibição de Detalhes da Ordem (Deve ficar por ÚLTIMO para não interceptar as sub-rotas acima)
    Route::get('/{id}', [OrdemCmController::class, 'show'])->name('alto-nivel.ordens-cm.show');
});

/*
|--------------------------------------------------------------------------
| Módulo: Controle Interno
|--------------------------------------------------------------------------
*/
Route::prefix('controle-interno')->group(function () {
    Route::get('/', [ControleInternoController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| Módulo: Integridade
|--------------------------------------------------------------------------
*/
Route::prefix('integridade')->group(function () {
    Route::get('/', [IntegridadeController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| Módulo: Administrativo (Gestão de Usuários)
|--------------------------------------------------------------------------
*/
Route::prefix('usuarios')->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::get('/novo', [UserController::class, 'create']);
    Route::post('/salvar', [UserController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| Relatórios
|--------------------------------------------------------------------------
*/
Route::get('/relatorios/gestao', function () {
    return view('relatorios.gestao');
})->name('relatorios.gestao');