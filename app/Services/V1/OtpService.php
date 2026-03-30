<?php
namespace App\Services\V1;

use App\Services\V1\SmsService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class OtpService
{
    public function __construct(private SmsService $sms) {}

    public function send(string $phone): void
    {
        $rateKey = "otp_rate_{$phone}";

        if (Cache::has($rateKey)) {
            throw ValidationException::withMessages([
                'phone' => 'يرجى الانتظار قبل طلب رمز جديد'
            ]);
        }

        $code = random_int(100000, 999999);

        // تخزين الرمز بشكل مشفر مع عد المحاولات
        Cache::put("otp_{$phone}", [
            'code' => bcrypt($code),
            'attempts' => 0
        ], now()->addMinutes(5));

        Cache::put($rateKey, true, now()->addMinute());

        $message = "رمز التحقق: {$code}";

        // إذا البيئة محلية، نسجل الرمز في الـ log
        if (app()->environment('local')) {
            Log::info("OTP generated for {$phone}: {$code}");
            dump("OTP for {$phone}: {$code}");
        }

        // إرسال الرسالة (سواء كانت محلية أو حقيقية)
        $this->sms->send($phone, $message);
    }

    public function verify(string $phone, string $code): void
    {
        $data = Cache::get("otp_{$phone}");

        if (!$data) {
            throw ValidationException::withMessages([
                'code' => 'انتهت صلاحية الرمز'
            ]);
        }

        if ($data['attempts'] >= 5) {
            Cache::forget("otp_{$phone}");
            throw ValidationException::withMessages([
                'code' => 'تم تجاوز عدد المحاولات'
            ]);
        }

        if (!password_verify($code, $data['code'])) {
            $data['attempts']++;
            Cache::put("otp_{$phone}", $data, now()->addMinutes(5));

            throw ValidationException::withMessages([
                'code' => 'رمز غير صحيح'
            ]);
        }

        // إذا تم التحقق بنجاح، إزالة OTP من التخزين المؤقت
        Cache::forget("otp_{$phone}");
    }
}
