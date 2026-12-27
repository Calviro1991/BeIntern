<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    // ==================================================
    // PERFIS INSTITUCIONAIS
    // ==================================================

    public const SUPER_ADMIN = 'super-admin';
    public const ADMIN = 'admin';
    public const COLLABORATOR = 'collaborator';

    /**
     * Atributos permitidos para preenchimento em massa.
     */
    protected $fillable = [
        'name',
        'guard_name',
        'display_name',
        'description',
    ];

    // ==================================================
    // SCOPES
    // ==================================================

    /**
     * Filtrar perfis pela designação técnica.
     */
    public function scopeByName(
        Builder $query,
        string $name
    ): Builder {
        return $query->where('name', $name);
    }

    /**
     * Filtrar perfis pelo guard de autenticação.
     */
    public function scopeByGuard(
        Builder $query,
        string $guard = 'web'
    ): Builder {
        return $query->where('guard_name', $guard);
    }

    /**
     * Ordenar perfis pela designação de apresentação.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_name');
    }

    // ==================================================
    // MÉTODOS AUXILIARES
    // ==================================================

    public function isSuperAdmin(): bool
    {
        return $this->name === self::SUPER_ADMIN;
    }

    public function isAdmin(): bool
    {
        return $this->name === self::ADMIN;
    }

    public function isCollaborator(): bool
    {
        return $this->name === self::COLLABORATOR;
    }

    /**
     * Verificar se corresponde a um perfil institucional.
     */
    public function isSystemRole(): bool
    {
        return array_key_exists(
            $this->name,
            config('beintern_access.roles', [])
        );
    }
}
