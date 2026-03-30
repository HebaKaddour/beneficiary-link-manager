<?php

namespace App\Enums\Beneficiary;

enum HousingTypeEnum: string
{
    case RENTAL = 'rental';
    case OWNED  = 'owned';

    public function label(): string
    {
        return match ($this) {
            self::RENTAL => 'إيجار',
            self::OWNED  => 'ملك',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
