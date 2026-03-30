<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Services\V1\SmsService;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;
    public int $tries = 3;


    public function __construct(
        public array $numbers,
        public string $message
    ) {
          $this->onQueue('sms');
    }

    public function handle(SmsService $sms): void
    {
        $result = $sms->send($this->numbers, $this->message);

        if (! $result) {
            throw new \RuntimeException('فشل إرسال الرسالة النصية.');
        }
    }

    /**
     * يتم استدعاؤها إذا فشل الـ Job بعد كل المحاولات
     */
    public function failed(\Throwable $exception): void
    {
        \Log::critical('SendSmsJob permanently failed', [
            'numbers' => $this->numbers,
            'error'   => $exception->getMessage(),
        ]);
    }
}
