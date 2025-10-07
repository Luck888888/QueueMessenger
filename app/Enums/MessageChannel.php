<?php

namespace App\Enums;

enum MessageChannel: string
{
    case EMAIL = 'email';
    case TELEGRAM = 'telegram';

    public function label(): string
    {
        return match($this) {
            self::EMAIL => 'Email',
            self::TELEGRAM => 'Telegram',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
