<?php
namespace App\Http\Controllers\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\Link;
use App\Services\V1\BeneficiaryLinkService;
use App\Services\V1\BeneficiaryService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PhonesImport;

class DashboardController extends Controller
{
    public function __construct(
        private BeneficiaryService $beneficiaryService ,
        private BeneficiaryLinkService $linkService
    ) {}

    public function index()
    {
        $stats = $this->beneficiaryService->statistics();
  $beneficiaries = Beneficiary::query()->paginate(0);
    return view('dashboard.index', compact('stats', 'beneficiaries'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'phone' => ['required','regex:/^9665\d{8}$/'],
        ]);

        $phone = preg_replace('/\D/', '', $request->phone);

        // منع إرسال رابط جديد إذا يوجد رابط فعال غير مستخدم
        $existing = Link::where('phone', $phone)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->first();

        if ($existing) {
            return back()->withErrors([
                'phone' => 'يوجد رابط فعال تم إرساله مسبقاً لهذا الرقم.'
            ]);
        }

        $this->linkService->createAndSendLink($phone);

        return back()->with('success', 'تم إرسال الرابط بنجاح.');
    }

    public function sendBatch(Request $request)
{
    $request->validate([
        'file' => ['required','mimes:xlsx,xls,csv']
    ]);

    $import = new PhonesImport();

    Excel::import($import, $request->file('file'));
  //dd($import->phones);

    $phones = array_unique($import->phones);

    if (empty($phones)) {
        return back()->withErrors([
            'file' => 'لم يتم العثور على أرقام صحيحة في الملف.'
        ]);
    }

    foreach ($phones as $phone) {

        $existing = Link::where('phone', $phone)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->exists();

        if (!$existing) {
            $this->linkService->createAndSendLink($phone);
        }
    }

    return back()->with('success', 'تم إرسال الروابط بنجاح.');
}
}
