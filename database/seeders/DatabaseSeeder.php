<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sala;
use App\Models\Laboratorio;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criação do Admin Principal (configurável via .env)
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@sasl.local')],
            [
                'name' => env('ADMIN_NAME', 'Administrador Principal'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'admin123')),
                'role' => User::ROLE_ADMIN,
                'status_usuario' => 'ativo',
                'email_verified_at' => now(),
            ]
        );

        // Criação do Gestor de Espaços
        User::firstOrCreate(
            ['email' => 'gestor@ifac.edu.br'],
            [
                'name' => 'Gestor de Espaços',
                'password' => Hash::make('password'),
                'role' => User::ROLE_GESTOR_ESPACOS,
                'status_usuario' => 'ativo',
                'email_verified_at' => now(),
            ]
        );

        // Criação do Aprovador
        User::firstOrCreate(
            ['email' => 'aprovador@ifac.edu.br'],
            [
                'name' => 'Aprovador',
                'password' => Hash::make('password'),
                'role' => User::ROLE_APROVADOR,
                'status_usuario' => 'ativo',
                'email_verified_at' => now(),
            ]
        );

        // Criação do Aluno
        User::firstOrCreate(
            ['email' => 'aluno@ifac.edu.br'],
            [
                'name' => 'Aluno',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ALUNO,
                'status_usuario' => 'ativo',
                'email_verified_at' => now(),
            ]
        );

        // Criação de uma Sala
        Sala::firstOrCreate(
            ['nome' => 'Sala 101'],
            [
                'capacidade' => 30,
                'bloco' => 'A',
                'piso' => 1,
                'status_sala' => 'disponivel',
            ]
        );

        // Criação de um Laboratório
        Laboratorio::firstOrCreate(
            ['nome' => 'Laboratório 1'],
            [
                'capacidade' => 25,
                'bloco' => 'B',
                'piso' => 0,
                'status_laboratorio' => 'disponivel',
            ]
        );
    }
}
