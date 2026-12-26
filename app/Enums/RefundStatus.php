<?php

namespace App\Enums;

enum RefundStatus: string
{
    case Pending = 'pending';
    case Completed = 'completed';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'En proceso',
            self::Completed => 'Completada',
            self::Failed => 'Fallida',
        };
    }
}
