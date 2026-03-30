<?php

namespace App\Services\V1;

use Carbon\Carbon;
use App\Models\Link;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class BeneficiaryLinkService
{
    public function __construct(
        private SmsService $smsService,

    ) {}

    /**
     * إنشاء رابط فردي للمستفيد وإرساله عبر SMS
     *
     * @param string $phone رقم المستفيد
     * @param int $expiresHours مدة صلاحية الرابط بالساعات
     * @return Link
     */
public function createAndSendLink(string $phone): Link
{
    $endOfRamadan = Carbon::create(2026, 4, 20, 23, 59, 59);

    $link = DB::transaction(function () use ($phone, $endOfRamadan) {
        return Link::create([
            'token'      => (string) Str::uuid(),
            'phone'      => $phone,
            'is_used'    => false,
            'expires_at' => $endOfRamadan,
        ]);
    });

    $url = config('app.url') . "/beneficiary/{$link->token}";
    $message = "نأمل تعبئة الرابط بالبيانات المطلوبة وارفاق الملفات: {$url}";

    $this->smsService->send([$phone], $message);

    return $link;
}


    /**
     * إرسال روابط متعددة للمستفيدين دفعة واحدة
     *
     * @param array $phones مصفوفة أرقام المستفيدين
     * @param int $expiresHours مدة صلاحية الروابط
     * @return array<Link>
     */
public function sendLinksBatch(array $phones, int $expiresHours = 24): void
{
    foreach ($phones as $phone) {
        try {
            $this->createAndSendLink($phone, $expiresHours);
        } catch (\Throwable $e) {
            \Log::error("فشل إرسال الرابط للمستفيد: {$phone}", [
                'error' => $e->getMessage(),
            ]);
        }
    }
}


    /**
     * تحقق من صلاحية الرابط قبل عرضه
     *
     * @param Link $link
     * @return bool
     */
    public function isLinkValid(Link $link): bool
    {
        return !$link->is_used && $link->expires_at && $link->expires_at->isFuture();
    }

    /**
     * تعليم الرابط على أنه مستخدم بعد الـ submit
     *
     * @param Link $link
     */
   public function markLinkUsed(Link $link): void

{
    Link::where('id', $link->id)
        ->where('is_used', false)
        ->update([
            'is_used' => true,
            'used_at' => now(),
        ]);

    Cache::forget("link_{$link->token}");
}

}
