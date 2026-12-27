<?php

namespace App\Services;

use App\Enums\AuditSeverity;
use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    /**
     * Registar uma operação no trilho de auditoria.
     */
    public function log(
        string $event,
        string $module,
        string $description,
        ?Model $auditable = null,
        array $oldValues = [],
        array $newValues = [],
        AuditSeverity $severity = AuditSeverity::INFO
    ): AuditLog {
        $request = app()->bound('request')
            ? request()
            : null;

        return AuditLog::create([
            'user_id' => Auth::id(),
            'event' => $event,
            'module' => $module,
            'auditable_type' => $auditable?->getMorphClass(),
            'auditable_id' => $auditable?->getKey(),
            'description' => $description,
            'old_values' => $oldValues ?: null,
            'new_values' => $newValues ?: null,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'url' => $request?->fullUrl(),
            'method' => $request?->method(),
            'request_id' => $request?->headers->get('X-Request-ID'),
            'severity' => $severity,
        ]);
    }
}
