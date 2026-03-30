<?php
namespace App\Http\Controllers\V1;

use App\Services\V1\SmsService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\V1\SendSmsRequest;

class SmsController extends Controller{
 public function __construct(
        private readonly SmsService $smsService
    ) {}

    public function send(SendSmsRequest $request): RedirectResponse
    {
        $sent = $this->smsService->send(
            $request->phone,
            $request->message
        );

        if (! $sent) {
            return back()->withErrors([
                'sms' => 'فشل إرسال الرسالة، حاول لاحقًا',
            ]);
        }

        return back()->with('success', 'تم إرسال الرسالة بنجاح');
    }
}
