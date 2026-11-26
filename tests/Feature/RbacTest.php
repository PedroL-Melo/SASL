<?php

use App\Models\Agendamento;
use App\Models\Laboratorio;
use App\Models\Sala;
use App\Models\User;

function criarSalaDisponivel(): Sala
{
    return Sala::create([
        'nome' => 'Sala Teste 101',
        'capacidade' => 30,
        'bloco' => 'A',
        'piso' => 1,
        'status_sala' => 'disponivel',
    ]);
}

function criarLaboratorioDisponivel(): Laboratorio
{
    return Laboratorio::create([
        'nome' => 'Lab Teste 01',
        'capacidade' => 20,
        'bloco' => 'B',
        'piso' => 0,
        'status_laboratorio' => 'disponivel',
    ]);
}

function criarAgendamentoPendente(User $aluno, Sala $sala): Agendamento
{
    return Agendamento::create([
        'user_id' => $aluno->id,
        'sala_id' => $sala->id,
        'laboratorio_id' => null,
        'data_hora_inicio' => now()->addDay()->setTime(9, 0),
        'data_hora_fim' => now()->addDay()->setTime(11, 0),
        'status_agendamento' => 'pendente',
    ]);
}

test('usuario recem cadastrado recebe cargo pendente e ve tela de aguardando liberacao', function () {
    $response = $this->post('/register', [
        'name' => 'Novo Usuario',
        'email' => 'novo@sasl.local',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect(route('conta.pendente', absolute: false));

    $user = User::where('email', 'novo@sasl.local')->first();
    expect($user)->not->toBeNull()
        ->and($user->role)->toBe(User::ROLE_PENDENTE);

    $this->actingAs($user)
        ->get('/conta-pendente')
        ->assertOk()
        ->assertSee('Conta Aguardando Liberação');
});

test('usuario pendente e bloqueado no dashboard, salas, laboratorios, agendamentos, aprovacoes e gestao de usuarios', function () {
    $pendente = User::factory()->pendente()->create();
    $aluno = User::factory()->aluno()->create();
    $sala = criarSalaDisponivel();
    $agendamento = criarAgendamentoPendente($aluno, $sala);

    $this->actingAs($pendente)->get('/dashboard')->assertRedirect(route('conta.pendente'));
    $this->actingAs($pendente)->get('/salas')->assertForbidden();
    $this->actingAs($pendente)->get('/salas/create')->assertForbidden();
    $this->actingAs($pendente)->get('/laboratorios')->assertForbidden();
    $this->actingAs($pendente)->get('/agendamentos')->assertForbidden();
    $this->actingAs($pendente)->get('/agendamentos/create')->assertForbidden();
    $this->actingAs($pendente)->patch(route('agendamentos.aprovar', $agendamento))->assertForbidden();
    $this->actingAs($pendente)->get('/admin/usuarios')->assertForbidden();
});

test('apenas admin pode acessar gestao de usuarios e alterar cargos', function () {
    $admin = User::factory()->admin()->create();
    $alvo = User::factory()->pendente()->create();
    $gestor = User::factory()->gestorEspacos()->create();
    $aprovador = User::factory()->aprovador()->create();
    $aluno = User::factory()->aluno()->create();

    foreach ([$gestor, $aprovador, $aluno] as $naoAdmin) {
        $this->actingAs($naoAdmin)->get('/admin/usuarios')->assertForbidden();
        $this->actingAs($naoAdmin)
            ->patch(route('admin.users.update-role', $alvo), ['role' => User::ROLE_ALUNO])
            ->assertForbidden();
    }

    $this->actingAs($admin)->get('/admin/usuarios')->assertOk();

    $this->actingAs($admin)
        ->patch(route('admin.users.update-role', $alvo), ['role' => User::ROLE_GESTOR_ESPACOS])
        ->assertRedirect(route('admin.users.index'));

    expect($alvo->fresh()->role)->toBe(User::ROLE_GESTOR_ESPACOS);
});

test('apenas gestor_espacos pode criar e editar salas e laboratorios', function () {
    $gestor = User::factory()->gestorEspacos()->create();
    $admin = User::factory()->admin()->create();
    $aprovador = User::factory()->aprovador()->create();
    $aluno = User::factory()->aluno()->create();
    $sala = criarSalaDisponivel();
    $lab = criarLaboratorioDisponivel();

    foreach ([$admin, $aprovador, $aluno] as $naoGestor) {
        $this->actingAs($naoGestor)->get('/salas/create')->assertForbidden();
        $this->actingAs($naoGestor)->post('/salas', [
            'nome' => 'Sala Bloqueada',
            'capacidade' => 20,
            'bloco' => 'C',
            'piso' => 1,
            'status_sala' => 'disponivel',
        ])->assertForbidden();
        $this->actingAs($naoGestor)->get("/salas/{$sala->id}/edit")->assertForbidden();
        $this->actingAs($naoGestor)->get('/laboratorios/create')->assertForbidden();
        $this->actingAs($naoGestor)->get("/laboratorios/{$lab->id}/edit")->assertForbidden();
    }

    $this->actingAs($gestor)
        ->post('/salas', [
            'nome' => 'Sala 202',
            'capacidade' => 40,
            'bloco' => 'B',
            'piso' => 2,
            'status_sala' => 'disponivel',
        ])
        ->assertRedirect(route('salas.index'));

    $this->actingAs($gestor)
        ->post('/laboratorios', [
            'nome' => 'Lab Redes',
            'capacidade' => 25,
            'bloco' => 'C',
            'piso' => 1,
            'status_laboratorio' => 'disponivel',
        ])
        ->assertRedirect(route('laboratorios.index'));

    expect(Sala::where('nome', 'Sala 202')->exists())->toBeTrue()
        ->and(Laboratorio::where('nome', 'Lab Redes')->exists())->toBeTrue();
});

test('apenas aprovador pode aprovar ou rejeitar agendamentos', function () {
    $aprovador = User::factory()->aprovador()->create();
    $admin = User::factory()->admin()->create();
    $gestor = User::factory()->gestorEspacos()->create();
    $aluno = User::factory()->aluno()->create();
    $sala = criarSalaDisponivel();

    $agendamento1 = criarAgendamentoPendente($aluno, $sala);
    $agendamento2 = Agendamento::create([
        'user_id' => $aluno->id,
        'sala_id' => $sala->id,
        'data_hora_inicio' => now()->addDays(2)->setTime(14, 0),
        'data_hora_fim' => now()->addDays(2)->setTime(16, 0),
        'status_agendamento' => 'pendente',
    ]);

    foreach ([$admin, $gestor, $aluno] as $naoAprovador) {
        $this->actingAs($naoAprovador)
            ->patch(route('agendamentos.aprovar', $agendamento1))
            ->assertForbidden();
        $this->actingAs($naoAprovador)
            ->patch(route('agendamentos.rejeitar', $agendamento2))
            ->assertForbidden();
    }

    $this->actingAs($aprovador)
        ->patch(route('agendamentos.aprovar', $agendamento1))
        ->assertRedirect(route('agendamentos.index'));

    $this->actingAs($aprovador)
        ->patch(route('agendamentos.rejeitar', $agendamento2))
        ->assertRedirect(route('agendamentos.index'));

    expect($agendamento1->fresh()->status_agendamento)->toBe('aprovado')
        ->and($agendamento2->fresh()->status_agendamento)->toBe('rejeitado');
});

test('aluno consegue solicitar agendamento mas recebe 403 ao tentar aprovar ou criar salas', function () {
    $aluno = User::factory()->aluno()->create();
    $sala = criarSalaDisponivel();

    $this->actingAs($aluno)
        ->post('/agendamentos', [
            'sala_id' => $sala->id,
            'data_hora_inicio' => now()->addDays(3)->setTime(8, 0)->format('Y-m-d H:i:s'),
            'data_hora_fim' => now()->addDays(3)->setTime(10, 0)->format('Y-m-d H:i:s'),
        ])
        ->assertRedirect(route('agendamentos.index'));

    $agendamento = Agendamento::where('user_id', $aluno->id)->first();
    expect($agendamento)->not->toBeNull()
        ->and($agendamento->status_agendamento)->toBe('pendente');

    $this->actingAs($aluno)
        ->patch(route('agendamentos.aprovar', $agendamento))
        ->assertForbidden();

    $this->actingAs($aluno)
        ->put(route('agendamentos.update', $agendamento), [
            'sala_id' => $sala->id,
            'data_hora_inicio' => $agendamento->data_hora_inicio,
            'data_hora_fim' => $agendamento->data_hora_fim,
            'status_agendamento' => 'aprovado',
        ])
        ->assertForbidden();

    $this->actingAs($aluno)
        ->post('/salas', [
            'nome' => 'Sala Aluno',
            'capacidade' => 15,
            'bloco' => 'A',
            'piso' => 0,
            'status_sala' => 'disponivel',
        ])
        ->assertForbidden();
});
