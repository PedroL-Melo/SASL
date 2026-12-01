<?php

namespace Database\Seeders;

use App\Models\Laboratorio;
use App\Models\Maquina;
use Illuminate\Database\Seeder;

class LaboratorioSeeder extends Seeder
{
    public function run(): void
    {
        $laboratoriosPadrao = [
            [
                'nome' => 'Laboratório 1',
                'capacidade' => 25,
                'bloco' => 'B',
                'piso' => 0,
                'status_laboratorio' => 'disponivel',
                'especificacoes_padrao' => Laboratorio::ESPECIFICACOES_PADRAO,
            ],
        ];

        foreach ($laboratoriosPadrao as $dados) {
            $laboratorio = Laboratorio::firstOrCreate(
                ['nome' => $dados['nome']],
                $dados
            );

            if ($laboratorio->especificacoes_padrao !== Laboratorio::ESPECIFICACOES_PADRAO) {
                $laboratorio->update(['especificacoes_padrao' => Laboratorio::ESPECIFICACOES_PADRAO]);
            }

            for ($i = 1; $i <= $laboratorio->capacidade; $i++) {
                $identificacao = sprintf('PC-%02d', $i);

                Maquina::firstOrCreate(
                    [
                        'laboratorio_id' => $laboratorio->id,
                        'identificacao' => $identificacao,
                    ],
                    [
                        'processador' => 'Intel Core i5',
                        'placa_video' => 'NVIDIA RTX 3050',
                        'memoria_ram' => '16GB',
                        'status' => Maquina::STATUS_DISPONIVEL,
                        'observacoes' => null,
                    ]
                );
            }
        }
    }
}
