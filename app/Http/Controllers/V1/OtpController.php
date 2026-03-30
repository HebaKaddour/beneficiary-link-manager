<?php
namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\Link;
use App\Services\V1\BeneficiaryLinkService;
use App\Services\V1\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OtpController extends Controller{

public function __construct(private OtpService $otpService,
private BeneficiaryLinkService $linkService) {}

  public function storeOld(Request $request)
    {
       // $request->validate([
         //   'phone' => ['required', 'regex:/^9665\d{8}$/'],
        //]);
$phone = session('otp_phone');

if (!$phone) {
    abort(403, 'لا يوجد رقم مرتبط بالرابط.');
}

    if (Beneficiary::where('phone', $request->phone)->exists()) {
        return back()->withErrors([
            'phone' => 'هذا الرقم قام بإرسال النموذج مسبقاً ولا يمكن التسجيل مرة أخرى.'
        ]);
    }
        // حفظ رقم المستفيد في الجلسة
        session([
            'otp_phone' => $request->phone,
            'otp_verified' => false,
            'otp_redirect_to' => 'generate_link',
        ]);

        $this->otpService->send($request->phone);

        return redirect()->route('otp.verify.form')
                         ->with('success', 'تم إرسال رمز التحقق إلى رقمك');
    }
public function storeold2(Request $request)
{
    $request->validate([
        'phone' => ['required', 'regex:/^9665\d{8}$/'],
    ]);

    $token = session('current_link_token');

    if (!$token) {
        return back()->withErrors([
            'phone' => 'الرابط غير صالح.'
        ]);
    }

    $link = Link::where('token', $token)->first();

    if (!$link) {
        return back()->withErrors([
            'phone' => ' غير مصرح لك باستخدام هذا الرابط.'
        ]);
    }

    if ($request->phone !== $link->phone) {
        return back()->withErrors([
            'phone' => 'هذا الرقم غير مصرح له باستخدام هذا الرابط.'
        ]);
    }

    if (Beneficiary::where('phone', $request->phone)->exists()) {
        return back()->withErrors([
            'phone' => 'هذا الرقم قام بإرسال النموذج مسبقاً.'
        ]);
    }

    session([
        'otp_phone' => $request->phone,
        'otp_verified' => false,
        'otp_redirect_to' => route('beneficiary.form', $token),
    ]);

    $this->otpService->send($request->phone);

    return redirect()->route('otp.verify.form')
                     ->with('success', 'تم إرسال رمز التحقق إلى رقمك');
}

public function store3(Request $request)
{
    $request->validate([
        'phone' => ['required', 'regex:/^9665\d{8}$/'],
    ]);

    $token = session('current_link_token');

    if (!$token) {
        $link = Link::where('phone', $request->phone)->first();
        if (!$link) {
            return back()->withErrors([
                'phone' => 'الرابط غير صالح أو لم يتم العثور على رقم مرتبط.'
            ]);
        }
        session([
            'current_link_token' => $link->token,
        ]);
        $token = $link->token;
    }

    $link = Link::where('token', $token)->firstOrFail();

    if ($request->phone !== $link->phone) {
        return back()->withErrors([
            'phone' => 'هذا الرقم غير مصرح له باستخدام هذا الرابط.'
        ]);
    }

    // إعادة تهيئة session قبل إرسال OTP
    session([
        'otp_phone' => $request->phone,
        'otp_verified' => false,
        'otp_redirect_to' => route('beneficiary.form', $token)
    ]);

    $this->otpService->send($request->phone);

    return redirect()->route('otp.verify.form')
                     ->with('success', 'تم إرسال رمز التحقق إلى رقمك');
}
public function show()
    {
        return view('otp.form');
    }

    // إرسال OTP
public function store(Request $request)
{
    $request->validate([
        'phone' => ['required','regex:/^9665\d{8}$/'],
    ]);

    $phone = preg_replace('/\D/', '', $request->phone);

    /*
    |--------------------------------------------------------------------------
    | هل يوجد token محفوظ مسبقاً؟
    |--------------------------------------------------------------------------
    */
    $token = session('current_link_token');

    if ($token) {

        // جلب الرابط الحالي
        $link = Link::where('token', $token)->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        |  منع تغيير الرقم لنفس الرابط
        |--------------------------------------------------------------------------
        */
        if ($link->phone !== $phone) {
            return back()->withErrors([
                'phone' => 'هذا الرابط مرتبط برقم آخر.'
            ]);
        }

    } else {

        $link = $this->linkService->createAndSendLink($phone);

        session([
            'current_link_token' => $link->token,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | منع إعادة استخدام الرابط
    |--------------------------------------------------------------------------
    */
    if ($link->is_used) {
        return back()->withErrors([
            'phone' => 'تم استخدام الرابط مسبقاً.'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | حفظ بيانات OTP
    |--------------------------------------------------------------------------
    */
    session([
        'otp_phone' => $phone,
        'otp_verified' => false,
        'otp_redirect_to' => route('beneficiary.form', $link->token)
    ]);

    $this->otpService->send($phone);

    return redirect()->route('otp.verify.form')
        ->with('success', 'تم إرسال رمز التحقق إلى رقمك');
}
    // عرض صفحة التحقق من OTP
    public function verifyForm()
    {
        return view('otp.verify');
    }

}
