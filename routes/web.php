<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidatoController;
use App\Http\Controllers\InscricaoController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentosController;
use App\Http\Controllers\PagamentosController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    return view('auth.login');
});

// Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', function () {
    return view('auth.register');
})->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');


Route::middleware(['auth'])->group(function () {
    Route::get('/candidato/dashboard', [CandidatoController::class, 'showDashboard'])->name('candidato.dashboard');

        Route::get('/user/dashboard', [DashboardController::class, 'userDashboard'])->name('dashboard.dashboard');

 
    Route::get('/inscricao', [InscricaoController::class, 'showForm'])->name('inscricao.form');
    Route::post('/inscricao', [InscricaoController::class, 'processForm'])->name('inscricao.store');
    Route::get('/inscricao/debug', [InscricaoController::class, 'debugDatabase']);
	Route::get('/inscricao/actualizar', [InscricaoController::class, 'showUpdateForm'])->name('inscricao.actualizar');
	Route::post('/inscricao/actualizar', [InscricaoController::class, 'update'])->name('inscricao.actualizar.post');

   
    Route::get('/candidato/documentos', [DocumentosController::class, 'showDocumentos']);
    Route::post('/candidato/documentos', [DocumentosController::class, 'uploadDocumento']);
    Route::get('/candidato/documentos/{id}/download', [DocumentosController::class, 'downloadDocumento']);


    Route::get('/candidato/pagamentos', [PagamentosController::class, 'showPagamentos']);
    Route::post('/candidato/pagamentos', [PagamentosController::class, 'processarPagamento']);
    Route::get('/candidato/pagamentos/{id}/comprovativo', [PagamentosController::class, 'downloadComprovativo']);

   
    Route::get('/candidato/resultados', function () {
        return view('candidato.resultados');
    });


    Route::get('/candidato/configuracoes', function () {
        return view('configuracoes.perfil');
    });

    // Se quiser um dashboard mais genérico:
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/candidato/progresso', [DashboardController::class, 'progresso']);
});


Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'showDashboard']);
    
});