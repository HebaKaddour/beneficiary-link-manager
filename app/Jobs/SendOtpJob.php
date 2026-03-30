<?php

namespace App\Jobs;

use Log;
use Illuminate\Bus\Queueable;
use App\Services\V1\OtpService;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendOtpJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
        public int $tries = 3;


    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $phone
    ) {}

public function handle(OtpService $otpService): void
{
    $otpService->send($this->phone);
}
}
