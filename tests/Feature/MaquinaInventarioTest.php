<?php

use App\Models\Laboratorio;
use App\Models\Maquina;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('seeder cria laboratorios padrao com Core i5 RTX 3050 16GB e maquinas sem duplicar', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    $lab = Laboratorio::where('nome', 'Laboratório 1')->first();

    expect($lab)->not->toBeNull()
        ->and($lab->especificacoes_padrao)->toBe('Intel Core i5 | RTX 3050 | 16GB RAM')
        ->and($lab->maquinas()->count())->toBe($lab->capacidade);

    $pc01 = $lab->maquinas()->where('identificacao', 'PC-01')->first();
    expect($pc01)->not->toBeNull()
        ->and($pc01->processador)->toBe('Intel Core i5')
        ->and($pc01->placa_video)->toBe('NVIDIA RTX 3050')
        ->and($pc01->memoria_ram)->toBe('16GB')
        ->and($pc01->status)->toBe(Maquina::STATUS_DISPONIVEL);
});

test('gestor_espacos consegue criar, editar, mudar status e excluir maquinas', function () {
    $gestor = User::factory()->gestorEspacos()->create();
    $lab = Laboratorio::create([
        'nome' => 'Lab Testes',
        'capacidade' => 10,
        'bloco' => 'C',
        'piso' => 1,
        'status_laboratorio' => 'disponivel',
    ]);

    $this->actingAs($gestor)
        ->post(route('laboratorios.maquinas.store', $lab), [
            'identificacao' => 'PC-01',
            'processador' => 'Intel Core i5',
            'placa_video' => 'NVIDIA RTX 3050',
            'memoria_ram' => '16GB',
            'status' => Maquina::STATUS_DISPONIVEL,
        ])
        ->assertRedirect(route('laboratorios.maquinas.index', $lab));

    $maquina = Maquina::where('laboratorio_id', $lab->id)->where('identificacao', 'PC-01')->first();
    expect($maquina)->not->toBeNull();

    $this->actingAs($gestor)
        ->patch(route('laboratorios.maquinas.update', [$lab, $maquina]), [
            'status' => Maquina::STATUS_EM_MANUTENCAO,
            'observacoes' => 'Fonte em troca',
        ])
        ->assertRedirect(route('laboratorios.maquinas.index', $lab));

    expect($maquina->fresh()->status)->toBe(Maquina::STATUS_EM_MANUTENCAO)
        ->and($maquina->fresh()->observacoes)->toBe('Fonte em troca');

    $this->actingAs($gestor)
        ->delete(route('laboratorios.maquinas.destroy', [$lab, $maquina]))
        ->assertRedirect(route('laboratorios.maquinas.index', $lab));

    expect(Maquina::find($maquina->id))->toBeNull();
});

test('aluno, aprovador e pendente recebem 403 ao tentar gerenciar maquinas', function () {
    $aluno = User::factory()->aluno()->create();
    $aprovador = User::factory()->aprovador()->create();
    $pendente = User::factory()->pendente()->create();

    $lab = Laboratorio::create([
        'nome' => 'Lab Restrito',
        'capacidade' => 10,
        'bloco' => 'A',
        'piso' => 0,
        'status_laboratorio' => 'disponivel',
    ]);

    $maquina = $lab->maquinas()->create([
        'identificacao' => 'PC-01',
        'processador' => 'Intel Core i5',
        'placa_video' => 'NVIDIA RTX 3050',
        'memoria_ram' => '16GB',
        'status' => Maquina::STATUS_DISPONIVEL,
    ]);

    foreach ([$aluno, $aprovador, $pendente] as $usuario) {
        $this->actingAs($usuario)->get(route('laboratorios.maquinas.index', $lab))->assertForbidden();
        $this->actingAs($usuario)->post(route('laboratorios.maquinas.store', $lab), [
            'identificacao' => 'PC-02',
            'processador' => 'Intel Core i5',
            'placa_video' => 'NVIDIA RTX 3050',
            'memoria_ram' => '16GB',
            'status' => Maquina::STATUS_DISPONIVEL,
        ])->assertForbidden();
        $this->actingAs($usuario)->patch(route('laboratorios.maquinas.update', [$lab, $maquina]), [
            'status' => Maquina::STATUS_INDISPONIVEL,
        ])->assertForbidden();
        $this->actingAs($usuario)->delete(route('laboratorios.maquinas.destroy', [$lab, $maquina]))->assertForbidden();
    }
});

test('tela de reserva exibe especificacoes e maquinas do laboratorio para o aluno', function () {
    $aluno = User::factory()->aluno()->create();
    $lab = Laboratorio::create([
        'nome' => 'Lab Desenvolvimento',
        'capacidade' => 2,
        'bloco' => 'B',
        'piso' => 1,
        'status_laboratorio' => 'disponivel',
        'especificacoes_padrao' => 'Intel Core i5 | RTX 3050 | 16GB RAM',
    ]);

    $lab->maquinas()->create([
        'identificacao' => 'PC-01',
        'status' => Maquina::STATUS_DISPONIVEL,
    ]);
    $lab->maquinas()->create([
        'identificacao' => 'PC-02',
        'status' => Maquina::STATUS_EM_MANUTENCAO,
    ]);

    $this->actingAs($aluno)
        ->get(route('agendamentos.create'))
        ->assertOk()
        ->assertSee('Lab Desenvolvimento')
        ->assertSee('Intel Core i5 | RTX 3050 | 16GB RAM')
        ->assertSee('PC-01')
        ->assertSee('PC-02');
});
