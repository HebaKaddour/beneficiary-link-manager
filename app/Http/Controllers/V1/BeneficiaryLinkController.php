<?php
namespace App\Http\Controllers\V1;

use App\Enums\Link\LinkErrorReason;
use App\Exceptions\InvalidLinkException;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreBeneficiaryRequest;
use App\Models\Beneficiary;
use App\Models\Link;
use App\Services\V1\BeneficiaryLinkService;
use App\Services\V1\FileUploadService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BeneficiaryLinkController extends Controller
{
    public function __construct(
        private BeneficiaryLinkService $linkService,
        private FileUploadService $fileUpload
    ) {}

//open form
public function openFormOld(string $token)
    {
        $link = Link::where('token', $token)->firstOrFail();

        // check if link is used or expired
        if ($link->is_used || ($link->expires_at && now()->gt($link->expires_at))) {
            abort(403, 'الرابط غير صالح.');
        }

        session(['otp_redirect_to' => route('beneficiary.form', $token)]);

        if (!session('otp_verified')) {
            return redirect()->route('otp.form');
        }

        $districts = ['حي النزهة','حي السلام','حي الورود','حي الربيع'];

        return view('beneficiary.form', [
            'link' => $link,
            'districts' => $districts,
        ]);
    }
public function openFormold2(string $token)
{
    $link = Link::where('token', $token)->firstOrFail();

    if ($link->is_used || ($link->expires_at && now()->gt($link->expires_at))) {
        abort(403, 'الرابط غير صالح.');
    }

    session([
        'current_link_token' => $token,
        'otp_redirect_to' => route('beneficiary.form', $token)
    ]);

    if (!session('otp_verified')) {
        return redirect()->route('otp.form');
    }

    if (session('otp_phone') !== $link->phone) {
        session()->forget(['otp_verified', 'otp_phone']);
        return redirect()->route('otp.form')
            ->withErrors(['phone' => 'يجب التحقق من الرقم المرتبط بالرابط.']);
    }

    $districts = ['حي النزهة','حي السلام','حي الورود','حي الربيع'];

    return view('beneficiary.form', compact('link', 'districts'));
}

public function openForm3(string $token)
{
    $link = Link::where('token', $token)->firstOrFail();

if ($link->is_used) {
    abort(403, 'تم استخدام الرابط مسبقاً.');
}

if ($link->expires_at && now()->gt($link->expires_at)) {
    abort(403, 'انتهت صلاحية الرابط.');
}


    if (!session()->has('current_link_token') || session('current_link_token') !== $token) {
        session([
            'current_link_token' => $token,
            'otp_phone' => $link->phone,
            'otp_verified' => false,
            'otp_redirect_to' => route('beneficiary.form', $token),
        ]);
    }

    if (!session('otp_verified')) {
        return redirect()->route('otp.form');
    }

    if (session('otp_phone') !== $link->phone) {
        session()->forget(['otp_verified', 'otp_phone']);
        return redirect()->route('otp.form')
            ->withErrors(['phone' => 'يجب التحقق من الرقم المرتبط بالرابط.']);
    }

    $districts = ['حي النزهة','حي السلام','حي الورود','حي الربيع'];

    return view('beneficiary.form', compact('link', 'districts'));
}
public function openForm(string $token)
    {
        $link = Link::where('token', $token)->firstOrFail();

        if ($link->is_used) abort(403, 'تم استخدام الرابط مسبقاً.');
        if ($link->expires_at && now()->gt($link->expires_at)) abort(403, 'انتهت صلاحية الرابط.');

        // check if OTP session exists and matches the link's phone
        if (!session('otp_verified') || session('otp_phone') !== $link->phone) {
            session()->forget(['otp_verified', 'otp_phone']);
            return redirect()->route('otp.form')
                ->withErrors(['phone' => 'يجب التحقق من الرقم المرتبط بالرابط.']);
        }

        $districts = ['حي النزهة','حي السلام','حي الورود','حي الربيع'];

        return view('beneficiary.form', compact('link', 'districts'));
    }

//store form data
public function storeForm(StoreBeneficiaryRequest $request, string $token)
{
    Log::info('تم الوصول إلى storeForm', [
        'otp_verified' => session('otp_verified'),
        'otp_phone' => session('otp_phone'),
    ]);

    $link = Link::where('token', $token)->firstOrFail();

    if (!$this->linkService->isLinkValid($link)) {
        throw new InvalidLinkException(LinkErrorReason::USED);
    }

    $data = $request->validated();

    $data['phone'] = $link->phone ?? session('otp_phone');
    $data['link_id'] = $link->id;

    foreach (['identity_type', 'gender', 'job', 'request_type', 'housing_type', 'health_status'] as $field) {
        if (isset($data[$field])) {
            $data[$field] = is_object($data[$field]) ? $data[$field]->value : $data[$field];
        }
    }

    $numericFields = ['salary', 'social_security', 'rent_amount', 'family_members', 'wives_count'];
    foreach ($numericFields as $field) {
        $data[$field] = (isset($data[$field]) && $data[$field] !== '') ? $data[$field] : 0;
    }

    Log::info('بيانات الطلب بعد التحقق:', $data);

    DB::beginTransaction();

    try {

// create beneficiary
        $beneficiary = Beneficiary::create($data);

//upload files
        $allFiles = $request->allFiles()['attachments'] ?? [];

        foreach ($allFiles as $type => $files) {

            $filesArray = is_array($files) ? $files : [$files];

            $paths = $this->fileUpload->uploadMultiple($filesArray, $type, 'beneficiaries');

            foreach ($paths as $path) {
                $beneficiary->attachments()->create([
                    'path' => $path,
                    'type' => $type,
                ]);
            }
        }

        // mark link as used
        $this->linkService->markLinkUsed($link);

        // clear OTP session
        session()->forget(['otp_verified', 'otp_phone']);

        DB::commit();

        return view('beneficiary.success');

    } catch (\Throwable $e) {

        DB::rollBack();

        Log::error("فشل إنشاء المستفيد", [
            'error' => $e->getMessage(),
        ]);

        return back()
            ->withInput()
            ->withErrors([
                'general' => 'حدث خطأ أثناء حفظ البيانات، يرجى المحاولة مرة أخرى.'
            ]);
    }

}
}
