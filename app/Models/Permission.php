<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    /**
     * Atributos permitidos para preenchimento em massa.
     */
    protected $fillable = [
        'name',
        'guard_name',
        'display_name',
        'description',
        'module',
    ];

    // ==================================================
    // SCOPES
    // ==================================================

    /**
     * Filtrar permissões pela designação técnica.
     */
    public function scopeByName(
        Builder $query,
        string $name
    ): Builder {
        return $query->where('name', $name);
    }

    /**
     * Filtrar permissões por módulo.
     */
    public function scopeByModule(
        Builder $query,
        string $module
    ): Builder {
        return $query->where('module', $module);
    }

    /**
     * Filtrar permissões pelo guard de autenticação.
     */
    public function scopeByGuard(
        Builder $query,
        string $guard = 'web'
    ): Builder {
        return $query->where('guard_name', $guard);
    }

    /**
     * Ordenar permissões por módulo e designação.
     */
    public function scopeOrdered(
        Builder $query
    ): Builder {
        return $query
            ->orderBy('module')
            ->orderBy('display_name');
    }

    // ==================================================
    // MÉTODOS AUXILIARES
    // ==================================================

    /**
     * Verificar se a permissão pertence a um módulo.
     */
    public function belongsToModule(string $module): bool
    {
        return $this->module === $module;
    }

    /**
     * Obter a acção associada à permissão.
     */
    public function getAction(): string
    {
        return str_contains($this->name, '.')
            ? substr($this->name, strpos($this->name, '.') + 1)
            : $this->name;
    }
}
