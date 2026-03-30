<?php
namespace App\Enums\Beneficiary;

enum HealthStatusEnum: string
{
    case HEALTHY = 'sahih';         // سليم
    case CHRONIC = 'muraqib';       // مريض
    case DISABLED = 'mu3aq';        // معاق
    case OTHER = 'akhar';           // أخرى

    public function label(): string
    {
        return match($this) {
            self::HEALTHY => 'سليم',
            self::CHRONIC => 'مريض',
            self::DISABLED => 'معاق',
            self::OTHER => 'أخرى',
        };
    }

    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}
