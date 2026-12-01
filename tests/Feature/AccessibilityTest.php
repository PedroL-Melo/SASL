<?php

use App\Models\User;

test('paginas principais possuem lang pt-BR, main conteudo-principal, skip link e barra de acessibilidade', function () {
    $admin = User::factory()->admin()->create();
    $gestor = User::factory()->gestorEspacos()->create();
    $aluno = User::factory()->aluno()->create();

    // Login (guest layout)
    $this->get('/login')
        ->assertOk()
        ->assertSee('lang="pt-BR"', false)
        ->assertSee('id="conteudo-principal"', false)
        ->assertSee('Pular para o conteúdo principal');

    // Dashboard e Admin
    foreach ([
        [$admin, '/dashboard'],
        [$admin, '/admin/usuarios'],
        [$gestor, '/salas'],
        [$gestor, '/laboratorios'],
        [$gestor, '/manutencoes'],
        [$aluno, '/agendamentos'],
        [$aluno, '/agendamentos/create'],
    ] as [$user, $url]) {
        $this->actingAs($user)
            ->get($url)
            ->assertOk()
            ->assertSee('lang="pt-BR"', false)
            ->assertSee('id="conteudo-principal"', false)
            ->assertSee('Pular para o conteúdo principal')
            ->assertSee('aria-label="Navegação principal"', false)
            ->assertSee('aria-label="Alternar alto contraste"', false)
            ->assertSee('vlibras.gov.br/app', false);
    }
});

test('calendario de agendamento e modais possuem atributos ARIA adequados', function () {
    $aluno = User::factory()->aluno()->create();

    $this->actingAs($aluno)
        ->get('/agendamentos/create')
        ->assertOk()
        ->assertSee('aria-pressed', false)
        ->assertSee('aria-label', false)
        ->assertSee('role="dialog"', false)
        ->assertSee('aria-modal="true"', false);

    $this->actingAs($aluno)
        ->get('/agendamentos')
        ->assertOk()
        ->assertSee('role="dialog"', false)
        ->assertSee('aria-modal="true"', false);
});

test('erros de validacao no login renderizam aria-invalid e role alert', function () {
    $user = User::factory()->aluno()->create();

    $response = $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'senha-errada',
    ]);

    $response->assertRedirect('/login');

    $this->get('/login')
        ->assertOk()
        ->assertSee('aria-invalid="true"', false)
        ->assertSee('role="alert"', false);
});
