<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Manutencao extends Model
{
    public const STATUS_ABERTA = 'aberta';
    public const STATUS_EM_ANDAMENTO = 'em_andamento';
    public const STATUS_CONCLUIDA = 'concluida';
    public const STATUS_CANCELADA = 'cancelada';

    public const STATUSES = [
        self::STATUS_ABERTA,
        self::STATUS_EM_ANDAMENTO,
        self::STATUS_CONCLUIDA,
        self::STATUS_CANCELADA,
    ];

    public const ACTIVE_STATUSES = [
        self::STATUS_ABERTA,
        self::STATUS_EM_ANDAMENTO,
    ];

    protected $table = 'manutencoes';

    protected $fillable = [
        'maquina_id',
        'user_id',
        'descricao_problema',
        'status',
        'observacao_gestor',
        'resolvido_em',
    ];

    protected function casts(): array
    {
        return [
            'resolvido_em' => 'datetime',
        ];
    }

    public function maquina(): BelongsTo
    {
        return $this->belongsTo(Maquina::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
