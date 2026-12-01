<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_PENDENTE = 'pendente';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_GESTOR_ESPACOS = 'gestor_espacos';
    public const ROLE_APROVADOR = 'aprovador';
    public const ROLE_ALUNO = 'aluno';

    public const ROLES = [
        self::ROLE_PENDENTE,
        self::ROLE_ADMIN,
        self::ROLE_GESTOR_ESPACOS,
        self::ROLE_APROVADOR,
        self::ROLE_ALUNO,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $table = 'users';
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status_usuario',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'created_at',
        'updated_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function agendamentos()
    {
        return $this->hasMany(Agendamento::class);
    }

    public function manutencoes()
    {
        return $this->hasMany(Manutencao::class);
    }

    public function isPendente(): bool
    {
        return $this->role === self::ROLE_PENDENTE;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isGestorEspacos(): bool
    {
        return $this->role === self::ROLE_GESTOR_ESPACOS;
    }

    public function isAprovador(): bool
    {
        return $this->role === self::ROLE_APROVADOR;
    }

    public function isAluno(): bool
    {
        return $this->role === self::ROLE_ALUNO;
    }

    public function hasRole(string|array $roles): bool
    {
        $allowed = is_array($roles) ? $roles : [$roles];

        return in_array($this->role, $allowed, true);
    }
}
