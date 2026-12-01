<?php

use App\Models\Laboratorio;
use App\Models\Manutencao;
use App\Models\Maquina;
use App\Models\User;

function criarLaboratorioComMaquina(): array
{
    $lab = Laboratorio::create([
        'nome' => 'Lab Manutenção',
        'capacidade' => 10,
        'bloco' => 'B',
        'piso' => 1,
        'status_laboratorio' => 'disponivel',
    ]);

    $maquina = $lab->maquinas()->create([
        'identificacao' => 'PC-01',
        'processador' => 'Intel Core i5',
        'placa_video' => 'NVIDIA RTX 3050',
        'memoria_ram' => '16GB',
        'status' => Maquina::STATUS_DISPONIVEL,
    ]);

    return [$lab, $maquina];
}

test('aluno consegue abrir chamado de manutencao para uma maquina existente', function () {
    $aluno = User::factory()->aluno()->create();
    [, $maquina] = criarLaboratorioComMaquina();

    $this->actingAs($aluno)
        ->post(route('manutencoes.store', $maquina), [
            'descricao_problema' => 'Monitor não liga ao pressionar o botão.',
        ])
        ->assertRedirect(route('manutencoes.minhas'));

    $chamado = Manutencao::where('maquina_id', $maquina->id)->first();
    expect($chamado)->not->toBeNull()
        ->and($chamado->user_id)->toBe($aluno->id)
        ->and($chamado->status)->toBe(Manutencao::STATUS_ABERTA);

    $this->actingAs($aluno)
        ->get(route('manutencoes.minhas'))
        ->assertOk()
        ->assertSee('PC-01')
        ->assertSee('Monitor não liga ao pressionar o botão.');
});

test('usuario pendente recebe 403 ao tentar abrir chamado de manutencao', function () {
    $pendente = User::factory()->pendente()->create();
    [, $maquina] = criarLaboratorioComMaquina();

    $this->actingAs($pendente)
        ->post(route('manutencoes.store', $maquina), [
            'descricao_problema' => 'Teclado sem algumas teclas.',
        ])
        ->assertForbidden();

    expect(Manutencao::count())->toBe(0);
});

test('nao e possivel abrir chamado duplicado para maquina com manutencao ativa', function () {
    $aluno1 = User::factory()->aluno()->create();
    $aluno2 = User::factory()->aluno()->create();
    [, $maquina] = criarLaboratorioComMaquina();

    Manutencao::create([
        'maquina_id' => $maquina->id,
        'user_id' => $aluno1->id,
        'descricao_problema' => 'Travando na inicialização.',
        'status' => Manutencao::STATUS_ABERTA,
    ]);

    $this->actingAs($aluno2)
        ->post(route('manutencoes.store', $maquina), [
            'descricao_problema' => 'Outro relato na mesma máquina.',
        ])
        ->assertSessionHasErrors('descricao_problema');

    expect(Manutencao::where('maquina_id', $maquina->id)->count())->toBe(1);
});

test('apenas gestor_espacos consegue acessar painel de manutencoes e alterar status', function () {
    $gestor = User::factory()->gestorEspacos()->create();
    $aluno = User::factory()->aluno()->create();
    $aprovador = User::factory()->aprovador()->create();
    $admin = User::factory()->admin()->create();
    [, $maquina] = criarLaboratorioComMaquina();

    $chamado = Manutencao::create([
        'maquina_id' => $maquina->id,
        'user_id' => $aluno->id,
        'descricao_problema' => 'Mouse não funciona.',
        'status' => Manutencao::STATUS_ABERTA,
    ]);

    foreach ([$aluno, $aprovador, $admin] as $naoGestor) {
        $this->actingAs($naoGestor)->get(route('manutencoes.index'))->assertForbidden();
        $this->actingAs($naoGestor)->patch(route('manutencoes.update', $chamado), [
            'status' => Manutencao::STATUS_EM_ANDAMENTO,
        ])->assertForbidden();
    }

    $this->actingAs($gestor)
        ->get(route('manutencoes.index'))
        ->assertOk()
        ->assertSee('Mouse não funciona.');
});

test('sincronizacao automatica marca maquina como em_manutencao e devolve para disponivel ao concluir', function () {
    $gestor = User::factory()->gestorEspacos()->create();
    $aluno = User::factory()->aluno()->create();
    [, $maquina] = criarLaboratorioComMaquina();

    $chamado = Manutencao::create([
        'maquina_id' => $maquina->id,
        'user_id' => $aluno->id,
        'descricao_problema' => 'Sem sinal de vídeo.',
        'status' => Manutencao::STATUS_ABERTA,
    ]);

    // Colocar em andamento -> máquina passa para em_manutencao
    $this->actingAs($gestor)
        ->patch(route('manutencoes.update', $chamado), [
            'status' => Manutencao::STATUS_EM_ANDAMENTO,
            'observacao_gestor' => 'Cabo HDMI em verificação.',
        ])
        ->assertRedirect(route('manutencoes.index'));

    expect($chamado->fresh()->status)->toBe(Manutencao::STATUS_EM_ANDAMENTO)
        ->and($chamado->fresh()->resolvido_em)->toBeNull()
        ->and($maquina->fresh()->status)->toBe(Maquina::STATUS_EM_MANUTENCAO);

    // Concluir chamado -> máquina volta para disponivel e resolvido_em preenchido
    $this->actingAs($gestor)
        ->patch(route('manutencoes.update', $chamado), [
            'status' => Manutencao::STATUS_CONCLUIDA,
            'observacao_gestor' => 'Cabo HDMI substituído.',
        ])
        ->assertRedirect(route('manutencoes.index'));

    expect($chamado->fresh()->status)->toBe(Manutencao::STATUS_CONCLUIDA)
        ->and($chamado->fresh()->resolvido_em)->not->toBeNull()
        ->and($maquina->fresh()->status)->toBe(Maquina::STATUS_DISPONIVEL);
});
