<?php

namespace App\Models;

use App\Enums\AuditSeverity;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'event',
        'module',
        'auditable_type',
        'auditable_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'url',
        'method',
        'request_id',
        'severity',
    ];

    protected $attributes = [
        'severity' => 'info',
    ];

    /**
     * Conversão dos atributos.
     */
    protected function casts(): array
    {
        return [
            'severity' => AuditSeverity::class,
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeByUser(
        Builder $query,
        int $userId
    ): Builder {
        return $query->where('user_id', $userId);
    }

    public function scopeByModule(
        Builder $query,
        string $module
    ): Builder {
        return $query->where('module', $module);
    }

    public function scopeByEvent(
        Builder $query,
        string $event
    ): Builder {
        return $query->where('event', $event);
    }

    public function scopeBySeverity(
        Builder $query,
        AuditSeverity $severity
    ): Builder {
        return $query->where('severity', $severity->value);
    }

    public function scopeByIp(
        Builder $query,
        string $ipAddress
    ): Builder {
        return $query->where('ip_address', $ipAddress);
    }

    public function scopeByRequest(
        Builder $query,
        string $requestId
    ): Builder {
        return $query->where('request_id', $requestId);
    }

    public function scopeForAuditable(
        Builder $query,
        Model $model
    ): Builder {
        return $query
            ->where('auditable_type', $model->getMorphClass())
            ->where('auditable_id', $model->getKey());
    }

    public function scopeBetweenDates(
        Builder $query,
        CarbonInterface $startAt,
        CarbonInterface $endAt
    ): Builder {
        return $query
            ->where('created_at', '>=', $startAt)
            ->where('created_at', '<', $endAt);
    }

    public function scopeWithoutUser(Builder $query): Builder
    {
        return $query->whereNull('user_id');
    }

    public function scopeInfo(Builder $query): Builder
    {
        return $query->bySeverity(AuditSeverity::INFO);
    }

    public function scopeWarning(Builder $query): Builder
    {
        return $query->bySeverity(AuditSeverity::WARNING);
    }

    public function scopeError(Builder $query): Builder
    {
        return $query->bySeverity(AuditSeverity::ERROR);
    }

    public function scopeCritical(Builder $query): Builder
    {
        return $query->bySeverity(AuditSeverity::CRITICAL);
    }

    public function scopeRequiresAttention(
        Builder $query
    ): Builder {
        $severities = array_filter(
            AuditSeverity::cases(),
            fn(AuditSeverity $severity): bool =>
            $severity->requiresAttention()
        );

        return $query->whereIn(
            'severity',
            array_column($severities, 'value')
        );
    }

    public function scopeChronological(
        Builder $query
    ): Builder {
        return $query
            ->orderBy('created_at')
            ->orderBy('id');
    }

    /*
    |--------------------------------------------------------------------------
    | Métodos auxiliares
    |--------------------------------------------------------------------------
    */

    public function isInfo(): bool
    {
        return $this->severity === AuditSeverity::INFO;
    }

    public function isWarning(): bool
    {
        return $this->severity === AuditSeverity::WARNING;
    }

    public function isError(): bool
    {
        return $this->severity === AuditSeverity::ERROR;
    }

    public function isCritical(): bool
    {
        return $this->severity === AuditSeverity::CRITICAL;
    }

    public function requiresAttention(): bool
    {
        return $this->severity->requiresAttention();
    }

    public function hasOldValues(): bool
    {
        return !empty($this->old_values);
    }

    public function hasNewValues(): bool
    {
        return !empty($this->new_values);
    }

    public function isSystemEvent(): bool
    {
        return $this->user_id === null;
    }
}
