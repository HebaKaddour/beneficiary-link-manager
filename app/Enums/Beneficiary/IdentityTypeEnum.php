<?php

namespace App\Enums\Beneficiary;

enum IdentityTypeEnum: string
{
    case NATIONAL_ID = 'national_id';
    case RESIDENCE   = 'residence';
    case HUSBAN_OF_FEMALE_CITIZEN = 'Husband_of_a_female_citizen';
    case DISPLACED_TRIBES_CARD = 'displaced_tribes_card';
    case RESIDENCE_FAMILY   = 'residence_family';

    public function label(): string
    {
        return match ($this) {
            self::NATIONAL_ID => 'هوية وطنية',
            self::RESIDENCE   => 'إقامة عمل',
            self::HUSBAN_OF_FEMALE_CITIZEN => 'زوج مواطنة',
             self::DISPLACED_TRIBES_CARD => 'بطاقة قبائل نازحة(حصر)',
             self::RESIDENCE_FAMILY   => 'تأشيرة زيارة',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
