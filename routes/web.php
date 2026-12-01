<?php

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\LaboratorioController;
use App\Http\Controllers\ManutencaoController;
use App\Http\Controllers\MaquinaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/conta-pendente', function () {
    if (!auth()->user()->isPendente()) {
        return redirect()->route('dashboard');
    }

    return view('auth.pendente');
})->middleware('auth')->name('conta.pendente');

Route::get('/dashboard', function () {
    $salas = App\Models\Sala::all();
    $laboratorios = App\Models\Laboratorio::all();
    return view('dashboard', compact('salas', 'laboratorios'));
})->middleware(['auth', 'verified', 'activeRole'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Gestão de usuários (exclusivo Admin Principal)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/usuarios', [UserManagementController::class, 'index'])->name('users.index');
        Route::patch('/usuarios/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.update-role');
    });

    // Gestão de salas e laboratórios (exclusivo Gestor de Espaços)
    Route::middleware('role:gestor_espacos')->group(function () {
        Route::resource('salas', SalaController::class);
        Route::resource('laboratorios', LaboratorioController::class);
        Route::get('/manutencoes', [ManutencaoController::class, 'index'])->name('manutencoes.index');
        Route::patch('/manutencoes/{manutencao}', [ManutencaoController::class, 'update'])->name('manutencoes.update');
    });

    // Abertura e acompanhamento de chamados de manutenção (usuários ativos, bloqueia pendente)
    Route::middleware('role:aluno,aprovador,gestor_espacos,admin')->group(function () {
        Route::get('/meus-chamados', [ManutencaoController::class, 'minhas'])->name('manutencoes.minhas');
        Route::post('/maquinas/{maquina}/manutencoes', [ManutencaoController::class, 'store'])->name('manutencoes.store');
    });

    // Gestão de inventário de máquinas dos laboratórios (Gestor de Espaços e Admin)
    Route::middleware('role:gestor_espacos,admin')->group(function () {
        Route::get('/laboratorios/{laboratorio}/maquinas', [MaquinaController::class, 'index'])->name('laboratorios.maquinas.index');
        Route::post('/laboratorios/{laboratorio}/maquinas', [MaquinaController::class, 'store'])->name('laboratorios.maquinas.store');
        Route::patch('/laboratorios/{laboratorio}/maquinas/{maquina}', [MaquinaController::class, 'update'])->name('laboratorios.maquinas.update');
        Route::delete('/laboratorios/{laboratorio}/maquinas/{maquina}', [MaquinaController::class, 'destroy'])->name('laboratorios.maquinas.destroy');
    });

    // Solicitação de agendamentos (exclusivo Aluno)
    Route::middleware('role:aluno')->group(function () {
        Route::get('/agendamentos/create', [AgendamentoController::class, 'create'])->name('agendamentos.create');
        Route::post('/agendamentos', [AgendamentoController::class, 'store'])->name('agendamentos.store');
    });

    // Aprovação e rejeição de agendamentos (exclusivo Aprovador)
    Route::middleware('role:aprovador')->group(function () {
        Route::patch('/agendamentos/{agendamento}/aprovar', [AgendamentoController::class, 'aprovar'])->name('agendamentos.aprovar');
        Route::patch('/agendamentos/{agendamento}/rejeitar', [AgendamentoController::class, 'rejeitar'])->name('agendamentos.rejeitar');
    });

    // Listagem, disponibilidade, edição e cancelamento de agendamentos (Aluno e Aprovador)
    Route::middleware('role:aluno,aprovador')->group(function () {
        Route::get('/agendamentos/disponibilidade', [AgendamentoController::class, 'disponibilidade'])->name('agendamentos.disponibilidade');
        Route::get('/agendamentos', [AgendamentoController::class, 'index'])->name('agendamentos.index');
        Route::get('/agendamentos/{agendamento}', [AgendamentoController::class, 'show'])->name('agendamentos.show');
        Route::get('/agendamentos/{agendamento}/edit', [AgendamentoController::class, 'edit'])->name('agendamentos.edit');
        Route::put('/agendamentos/{agendamento}', [AgendamentoController::class, 'update'])->name('agendamentos.update');
        Route::patch('/agendamentos/{agendamento}', [AgendamentoController::class, 'update']);
        Route::delete('/agendamentos/{agendamento}', [AgendamentoController::class, 'destroy'])->name('agendamentos.destroy');
    });
});

require __DIR__.'/auth.php';
