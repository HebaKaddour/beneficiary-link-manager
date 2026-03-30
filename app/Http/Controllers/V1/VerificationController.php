<?php
namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Models\Link;
use App\Services\V1\BeneficiaryLinkService;
use App\Services\V1\OtpService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class VerificationController extends Controller
{
    public function __construct(
        private OtpService $otpService ,
         private BeneficiaryLinkService $linkService
    ) {}

public function verifyOld(Request $request)
{
    $request->validate(['code' => 'required|digits:6']);
    $phone = session('otp_phone');

    if (!$phone) {
        abort(403, 'لا توجد بيانات OTP صالحة.');
    }

    try {
        $this->otpService->verify($phone, $request->code);
    } catch (ValidationException $e) {
        return back()->withErrors(['code' => $e->errors()['code'][0]]);
    }

    session(['otp_verified' => true]);

    // بعد التحقق، إنشاء رابط فردي لكل مستفيد
    $redirectTo = session('otp_redirect_to', '/');

    if ($redirectTo === 'generate_link') {
        $link = $this->linkService->createAndSendLink($phone);
        $redirectTo = route('beneficiary.form', $link->token);
    }

    session()->forget('otp_redirect_to');

    return redirect($redirectTo);
}
public function verifyold2(Request $request)
{
    $request->validate(['code' => 'required|digits:6']);

    $phone = session('otp_phone');
    $token = session('current_link_token');

    if (!$phone || !$token) {
        abort(403, 'جلسة غير صالحة.');
    }

    $link = Link::where('token', $token)->firstOrFail();

    if ($link->phone !== $phone) {
        session()->forget(['otp_phone', 'otp_verified']);
        abort(403, 'هذا الرقم غير مرتبط بالرابط.');
    }

    $this->otpService->verify($phone, $request->code);

    session(['otp_verified' => true]);

    return redirect()->route('beneficiary.form', $token);
}

public function verify3(Request $request)
{
    $request->validate(['code' => 'required|digits:6']);

    $phone = session('otp_phone');
    $token = session('current_link_token');

    if (!$phone || !$token) {
        abort(403, 'جلسة غير صالحة.');
    }

    $link = Link::where('token', $token)->firstOrFail();

    if ($link->phone !== $phone) {
        session()->forget(['otp_phone', 'otp_verified']);
        abort(403, 'هذا الرقم غير مرتبط بالرابط.');
    }

    // تحقق من OTP
    $this->otpService->verify($phone, $request->code);

    // ضبط session بعد التحقق
    session(['otp_verified' => true]);

    // استخدم otp_redirect_to إذا موجود، وإلا route الافتراضي للفورم
    $redirectTo = session()->pull('otp_redirect_to', route('beneficiary.form', $token));

    return redirect($redirectTo);
}

public function verify(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $phone = session('otp_phone');
        $token = session('current_link_token');

        if (!$phone || !$token) {
            abort(403, 'جلسة غير صالحة.');
        }

        $link = Link::where('token', $token)->firstOrFail();

        if ($link->phone !== $phone) {
            session()->forget(['otp_phone', 'otp_verified']);
            abort(403, 'هذا الرقم غير مرتبط بالرابط.');
        }

        $this->otpService->verify($phone, $request->code);

        // ضبط session بعد التحقق
        session(['otp_verified' => true]);

        $redirectTo = session()->pull('otp_redirect_to', route('beneficiary.form', $token));

        return redirect($redirectTo);
    }

}
