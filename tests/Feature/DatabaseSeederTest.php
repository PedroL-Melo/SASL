<?php

use App\Models\Laboratorio;
use App\Models\Sala;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;

test('seeder cria o admin principal com credenciais e perfil corretos', function () {
    $this->seed(DatabaseSeeder::class);

    $adminEmail = env('ADMIN_EMAIL', 'admin@sasl.local');
    $adminName = env('ADMIN_NAME', 'Administrador Principal');
    $adminPassword = env('ADMIN_PASSWORD', 'admin123');

    $admin = User::where('email', $adminEmail)->first();

    expect($admin)->not->toBeNull()
        ->and($admin->name)->toBe($adminName)
        ->and($admin->role)->toBe(User::ROLE_ADMIN)
        ->and($admin->email_verified_at)->not->toBeNull()
        ->and(Hash::check($adminPassword, $admin->password))->toBeTrue();
});

test('seeder e idempotente e nao duplica o admin principal nem registros iniciais', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    $adminEmail = env('ADMIN_EMAIL', 'admin@sasl.local');

    expect(User::where('email', $adminEmail)->count())->toBe(1)
        ->and(User::count())->toBe(4)
        ->and(Sala::count())->toBe(1)
        ->and(Laboratorio::count())->toBe(1);
});

test('admin principal criado pelo seeder consegue autenticar e acessar areas protegidas', function () {
    $this->seed(DatabaseSeeder::class);

    $adminEmail = env('ADMIN_EMAIL', 'admin@sasl.local');
    $adminPassword = env('ADMIN_PASSWORD', 'admin123');

    $response = $this->post('/login', [
        'email' => $adminEmail,
        'password' => $adminPassword,
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));

    $this->get('/dashboard')->assertOk();
    $this->get('/admin/usuarios')->assertOk();
});
