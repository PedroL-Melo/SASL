<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Maquina extends Model
{
    public const STATUS_DISPONIVEL = 'disponivel';
    public const STATUS_EM_MANUTENCAO = 'em_manutencao';
    public const STATUS_INDISPONIVEL = 'indisponivel';

    public const STATUSES = [
        self::STATUS_DISPONIVEL,
        self::STATUS_EM_MANUTENCAO,
        self::STATUS_INDISPONIVEL,
    ];

    protected $table = 'maquinas';

    protected $fillable = [
        'laboratorio_id',
        'identificacao',
        'processador',
        'placa_video',
        'memoria_ram',
        'status',
        'observacoes',
    ];

    public function laboratorio(): BelongsTo
    {
        return $this->belongsTo(Laboratorio::class);
    }

    public function manutencoes(): HasMany
    {
        return $this->hasMany(Manutencao::class)->latest();
    }

    public function manutencaoAtiva(): HasOne
    {
        return $this->hasOne(Manutencao::class)
            ->whereIn('status', Manutencao::ACTIVE_STATUSES)
            ->latestOfMany();
    }
}
