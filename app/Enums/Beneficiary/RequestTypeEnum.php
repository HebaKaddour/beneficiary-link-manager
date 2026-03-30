<?php

namespace App\Enums\Beneficiary;

enum RequestTypeEnum: string
{
    case FOOD_BASKET_RAMADAN = 'food_basket_ramadan';
    case TRANSIENT           = 'transient';
    case MEDICAL             = 'medical';
    case FURNITURE           = 'furniture';
    case RENT                = 'rent';
    case CAR_REPAIR          = 'car_repair';
    case HOUSE_RENOVATION    = 'house_renovation';
    case FIRE_DAMAGE         = 'fire_damage';
    case WATER_PROJECT       = 'water_project';
    case WATER_FILTERS       = 'water_filters';
    case WATER_COOLERS       = 'water_coolers';
    case MARRIAGE            = 'marriage';
    case FOOD_BASKET         = 'food_basket';
    case BILLS               = 'bills';
    case WINTER_CLOTHES      = 'winter_clothes';
    case STUDENT             = 'student';
    case SCHOOL_UNIFORM      = 'school_uniform';
    case MAINTENANCE         = 'maintenance';
    case APPLIANCES          = 'appliances';

    public function label(): string
    {
        return match ($this) {
            self::FOOD_BASKET_RAMADAN => 'مساعدة سلة رمضانية',
            self::TRANSIENT           => 'مساعدة عابر سبيل',
            self::MEDICAL             => 'مساعدة تأمين مستلزمات طبية',
            self::FURNITURE           => 'مساعدة تأمين أثاث',
            self::RENT                => 'مساعدة دفع إيجار',
            self::CAR_REPAIR          => 'مساعدة إصلاح سيارة',
            self::HOUSE_RENOVATION    => 'مساعدة ترميم منزل',
            self::FIRE_DAMAGE         => 'مساعدة تعويض تلفيات حريق',
            self::WATER_PROJECT       => 'مشروع سقيا الماء',
            self::WATER_FILTERS       => 'مشروع سقيا الماء (أجهزة تحلية)',
            self::WATER_COOLERS       => 'مشروع سقيا الماء (برادات)',
            self::MARRIAGE            => 'مساعدة زواج',
            self::FOOD_BASKET         => 'مساعدة سلة غذائية',
            self::BILLS               => 'مساعدة سداد فواتير الخدمات',
            self::WINTER_CLOTHES      => 'مساعدة كسوة الشتاء',
            self::STUDENT             => 'مساعدة طالب',
            self::SCHOOL_UNIFORM      => 'مساعدة طالب (مريول مدرسي)',
            self::MAINTENANCE         => 'مشروع صيانة المنازل (كهرباء وسباكة)',
            self::APPLIANCES          => 'مشروع صيانة المنازل (الأجهزة الكهربائية)',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
