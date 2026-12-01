<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laboratorio extends Model
{
    public const ESPECIFICACOES_PADRAO = 'Intel Core i5 | RTX 3050 | 16GB RAM';

    protected $table = 'laboratorios';
    protected $fillable = [
        'nome',
        'capacidade',
        'bloco',
        'piso',
        'status_laboratorio',
        'especificacoes_padrao',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function agendamentos()
    {
        return $this->hasMany(Agendamento::class);
    }

    public function maquinas()
    {
        return $this->hasMany(Maquina::class)->orderBy('identificacao');
    }
}
