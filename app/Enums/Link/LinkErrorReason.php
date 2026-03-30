<?php

namespace App\Enums\Link;

enum LinkErrorReason: string
{
    case USED = 'used';
    case EXPIRED = 'expired';
    case INVALID = 'invalid';

    public function message(): string
    {
        return match ($this) {
            self::USED    => 'تم استخدام الرابط مسبقًا',
            self::EXPIRED => 'انتهت صلاحية الرابط',
            self::INVALID => 'الرابط غير صالح',
        };
    }
}
