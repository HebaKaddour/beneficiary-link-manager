<?php
namespace App\Enums\Beneficiary;
enum MaritalStatusEnum: string
{
    case SINGLE        = 'single';
    case MARRIED       = 'married';
    case DIVORCED      = 'divorced';
    case WIDOWED       = 'widowed';
    case ABANDONED = 'abandoned';

    case HEAD_OF_FAMILY     = 'head_of_family';
    case PRISONER_FAMILY    = 'prisoner_family';
    case DISABLED_FAMILY    = 'disabled_family';
    case ABSENT_FAMILY      = 'absent_family';
    case SIBLINGS_COMBINED  = 'siblings_combined';

    public function label(): string
    {
        return match ($this) {
            self::SINGLE            => 'أعزب',
            self::MARRIED           => 'متزوج',
            self::DIVORCED          => 'مطلق',
            self::WIDOWED           => 'أرمل',

            self::HEAD_OF_FAMILY    => 'رب أسرة',
            self::PRISONER_FAMILY   => 'أسرة سجين',
            self::DISABLED_FAMILY   => 'أسرة معاق',
            self::ABSENT_FAMILY     => 'أسرة متغيب',
            self::ABANDONED         => 'مهجورة / معلقة',
            self::SIBLINGS_COMBINED => 'جمع الإخوة',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
