<?php

use App\Models\Agendamento;
use App\Models\Laboratorio;
use App\Models\Sala;
use App\Models\User;

test('endpoint de disponibilidade retorna horarios livres, pendentes e aprovados corretamente', function () {
    $aluno = User::factory()->aluno()->create();
    $data = now()->addDays(2)->format('Y-m-d');

    $sala = Sala::create([
        'nome' => 'Sala 301',
        'capacidade' => 35,
        'bloco' => 'A',
        'piso' => 3,
        'status_sala' => 'disponivel',
    ]);

    // 07:30-08:20 aprovado
    Agendamento::create([
        'user_id' => $aluno->id,
        'sala_id' => $sala->id,
        'data_hora_inicio' => "{$data} 07:30:00",
        'data_hora_fim' => "{$data} 08:20:00",
        'status_agendamento' => 'aprovado',
    ]);

    // 08:20-09:10 pendente
    Agendamento::create([
        'user_id' => $aluno->id,
        'sala_id' => $sala->id,
        'data_hora_inicio' => "{$data} 08:20:00",
        'data_hora_fim' => "{$data} 09:10:00",
        'status_agendamento' => 'pendente',
    ]);

    $response = $this->actingAs($aluno)->getJson(route('agendamentos.disponibilidade', [
        'tipo' => 'sala',
        'espaco_id' => $sala->id,
        'data' => $data,
    ]));

    $response->assertOk()
        ->assertJsonPath('espaco.nome', 'Sala 301')
        ->assertJsonPath('espaco.capacidade', 35)
        ->assertJsonPath('data', $data);

    $manha = collect($response->json('turnos'))->firstWhere('nome', 'Manhã');
    $horarios = collect($manha['horarios'])->keyBy('valor');

    expect($horarios['07:30-08:20']['status'])->toBe('aprovado')
        ->and($horarios['08:20-09:10']['status'])->toBe('pendente')
        ->and($horarios['09:30-10:20']['status'])->toBe('disponivel');
});

test('criar agendamento em horario livre funciona e muda status na disponibilidade', function () {
    $aluno = User::factory()->aluno()->create();
    $data = now()->addDays(3)->format('Y-m-d');

    $lab = Laboratorio::create([
        'nome' => 'Lab Informática 02',
        'capacidade' => 24,
        'bloco' => 'B',
        'piso' => 1,
        'status_laboratorio' => 'disponivel',
    ]);

    $this->actingAs($aluno)
        ->post(route('agendamentos.store'), [
            'laboratorio_id' => $lab->id,
            'data' => $data,
            'horarios' => ['13:30-14:20', '14:20-15:10'],
        ])
        ->assertRedirect(route('agendamentos.index'));

    expect(Agendamento::where('laboratorio_id', $lab->id)->count())->toBe(2);

    $response = $this->actingAs($aluno)->getJson(route('agendamentos.disponibilidade', [
        'tipo' => 'laboratorio',
        'espaco_id' => $lab->id,
        'data' => $data,
    ]));

    $tarde = collect($response->json('turnos'))->firstWhere('nome', 'Tarde');
    $horarios = collect($tarde['horarios'])->keyBy('valor');

    expect($horarios['13:30-14:20']['status'])->toBe('pendente')
        ->and($horarios['14:20-15:10']['status'])->toBe('pendente')
        ->and($horarios['15:30-16:20']['status'])->toBe('disponivel');
});

test('tentar agendar horario ja ocupado retorna erro de validacao e nao salva no banco', function () {
    $aluno1 = User::factory()->aluno()->create();
    $aluno2 = User::factory()->aluno()->create();
    $data = now()->addDays(4)->format('Y-m-d');

    $sala = Sala::create([
        'nome' => 'Sala Conflito',
        'capacidade' => 30,
        'bloco' => 'A',
        'piso' => 1,
        'status_sala' => 'disponivel',
    ]);

    Agendamento::create([
        'user_id' => $aluno1->id,
        'sala_id' => $sala->id,
        'data_hora_inicio' => "{$data} 09:30:00",
        'data_hora_fim' => "{$data} 10:20:00",
        'status_agendamento' => 'aprovado',
    ]);

    $response = $this->actingAs($aluno2)
        ->post(route('agendamentos.store'), [
            'sala_id' => $sala->id,
            'data' => $data,
            'horarios' => ['09:30-10:20'],
        ]);

    $response->assertSessionHasErrors('horarios');

    // Continua existindo apenas a reserva original
    expect(Agendamento::where('sala_id', $sala->id)->count())->toBe(1);
});

test('capacidade de alunos e salva e exibida corretamente para salas e laboratorios', function () {
    $gestor = User::factory()->gestorEspacos()->create();
    $aluno = User::factory()->aluno()->create();

    $this->actingAs($gestor)
        ->post(route('salas.store'), [
            'nome' => 'Sala Capacidade 45',
            'capacidade' => 45,
            'bloco' => 'D',
            'piso' => 2,
            'status_sala' => 'disponivel',
        ])
        ->assertRedirect(route('salas.index'));

    $this->actingAs($gestor)
        ->post(route('laboratorios.store'), [
            'nome' => 'Lab Capacidade 28',
            'capacidade' => 28,
            'bloco' => 'E',
            'piso' => 0,
            'status_laboratorio' => 'disponivel',
        ])
        ->assertRedirect(route('laboratorios.index'));

    $this->actingAs($aluno)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Capacidade: 45 alunos')
        ->assertSee('Capacidade: 28 alunos');

    $this->actingAs($aluno)
        ->get(route('agendamentos.create'))
        ->assertOk()
        ->assertSee('Sala Capacidade 45')
        ->assertSee('Lab Capacidade 28');
});
