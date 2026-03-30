<?php

namespace App\Enums\Beneficiary;

enum GenderEnum: string
{
    case MALE   = 'male';
    case FEMALE = 'female';

    public function label(): string
    {
        return match ($this) {
            self::MALE   => 'ذكر',
            self::FEMALE => 'أنثى',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
