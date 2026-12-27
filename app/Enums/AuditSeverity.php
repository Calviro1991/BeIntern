<?php

namespace App\Enums;

enum AuditSeverity: string
{
    case INFO = 'info';
    case WARNING = 'warning';
    case ERROR = 'error';
    case CRITICAL = 'critical';

    /**
     * Designação do nível de severidade em português.
     */
    public function label(): string
    {
        return match ($this) {
            self::INFO => 'Informativo',
            self::WARNING => 'Advertência',
            self::ERROR => 'Erro',
            self::CRITICAL => 'Crítico',
        };
    }

    /**
     * Obter o nível de prioridade.
     */
    public function priority(): int
    {
        return match ($this) {
            self::INFO => 1,
            self::WARNING => 2,
            self::ERROR => 3,
            self::CRITICAL => 4,
        };
    }

    /**
     * Verificar se corresponde a um evento crítico.
     */
    public function isCritical(): bool
    {
        return $this === self::CRITICAL;
    }

    /**
     * Verificar se o evento merece atenção especial.
     */
    public function requiresAttention(): bool
    {
        return match ($this) {
            self::ERROR,
            self::CRITICAL => true,
            default => false,
        };
    }

    /**
     * Obter todos os valores do Enum.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Obter opções para formulários e filtros.
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $severity) {
            $options[$severity->value] = $severity->label();
        }

        return $options;
    }
}
