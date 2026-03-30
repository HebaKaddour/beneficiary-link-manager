<?php
namespace App\Services\V1;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
class SmsService
{
    public function send(array|string $numbers, string $message): bool
    {
        $numbers = is_string($numbers) ? [$numbers] : $numbers;

        if (app()->environment('local')) {
            Log::info('SMS SIMULATION (local env)', [
                'numbers' => $numbers,
                'message' => $message,
            ]);

            dump("SMS to: " . implode(', ', $numbers) . " | message: {$message}");

            return true;
        }

        // البيئة الحقيقية
        try {
            $response = Http::timeout(15)
                ->retry(3, 500)
                ->withToken(config('services.taqnyat.token'))
                ->acceptJson()
                ->post(config('services.taqnyat.base_url') . '/v1/messages', [
                    'sender'     => config('services.taqnyat.sender'),
                    'recipients' => $numbers,
                    'body'       => $message,
                ]);

            if (!$response->successful()) {
                Log::channel('sms')->error('SMS API ERROR', [
                    'numbers' => $numbers,
                    'response' => $response->body(),
                ]);
                return false;
            }

            return true;

        } catch (\Throwable $e) {
            Log::channel('sms')->critical('SMS SYSTEM FAILURE', [
                'numbers' => $numbers,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
