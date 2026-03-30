<?php

namespace App\Enums\Beneficiary;

enum JobEnum: string
{
    case EMPLOYEE = 'employee';
    case PRIVATE_EMPLOYEE = 'private_employee';
    case UNEMPLOYED = 'unemployed';
    case RETIRED = 'retired';

    public function label(): string
    {
        return match ($this) {
            self::EMPLOYEE   => 'موظف حكومي',
            self::PRIVATE_EMPLOYEE => 'قطاع خاص',
            self::UNEMPLOYED => 'عاطل',
            self::RETIRED    => 'متقاعد',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
