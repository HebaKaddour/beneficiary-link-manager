<?php
namespace App\Http\Controllers\V1\Dashboard;

use App\Exports\BeneficiariesExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\AdminStoreBeneficiaryRequest;
use App\Http\Requests\V1\AdminUpdateBeneficiaryRequest;
use App\Models\Beneficiary;
use App\Models\BeneficiaryAttachment;
use App\Models\Link;
use App\Services\V1\BeneficiaryService;
use App\Services\V1\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class BeneficiaryController extends Controller
{
    protected $service;
    protected $fileUpload;

    public function __construct(
        BeneficiaryService $service,
        FileUploadService $fileUpload
    ) {
        $this->service = $service;
        $this->fileUpload = $fileUpload;
    }
public function index(Request $request)
{
    $query = Beneficiary::query();

    $field = $request->get('filter_field');
    $value = $request->get('filter_value');

if ($field && $value !== null && $value !== '') {

    switch ($field) {

        case 'full_name':
            $query->where('full_name', 'like', "%{$value}%");
            break;

        case 'national_id':
            $query->where('national_id', 'like', "%{$value}%");
            break;

        case 'gender':
            $query->where('gender', $value);
            break;

        case 'created_at':
            $query->whereDate('created_at', $value);
            break;
    }
}


    $beneficiaries = $query->orderByDesc('created_at')->paginate(20);

    if ($request->ajax()) {
        return view('dashboard.beneficiaries.partials.table', compact('beneficiaries'))->render();
    }

    return view('dashboard.beneficiaries.index', compact('beneficiaries'));
}

public function fieldsValues(Request $request)
{
    $field = $request->get('field');
    $values = [];

    switch($field){

        case 'gender':
            $values = \App\Enums\Beneficiary\GenderEnum::cases();
            $values = array_map(fn($v) => [
                'value'=>$v->value,
                'label'=>$v->label()
            ], $values);
            break;

        case 'created_at':
            $dates = Beneficiary::selectRaw('DATE(created_at) as date')
                ->distinct()
                ->orderByDesc('date')
                ->pluck('date');

            $values = $dates->map(fn($d) => [
                'value'=>$d,
                'label'=>$d
            ])->toArray();
            break;
    }

    return response()->json($values);
}


    public function show(Beneficiary $beneficiary)
    {
        $beneficiary->load('attachments');
        return view('dashboard.beneficiaries.show', compact('beneficiary'));
    }

    public function create()
    {
        return view('dashboard.beneficiaries.create');
    }

public function store(AdminStoreBeneficiaryRequest $request)
{
    $data = $request->validated();

    foreach ([
        'identity_type',
        'gender',
        'job',
        'request_type',
        'housing_type',
        'health_status',
        'marital_status'
    ] as $field) {
        if (isset($data[$field]) && is_object($data[$field])) {
            $data[$field] = $data[$field]->value;
        }
    }

    DB::beginTransaction();

    try {

        $link = Link::create([
            'token' => Str::uuid(),
            'phone' => $data['phone'],
            'is_used' => false,
        ]);

        $data['link_id'] = $link->id;

        //create beneficiary
        $beneficiary = $this->service->create($data);
        $allFiles = $request->allFiles()['attachments'] ?? [];

        foreach ($allFiles as $type => $files) {

            $filesArray = is_array($files) ? $files : [$files];

            $paths = $this->fileUpload->uploadMultiple(
                $filesArray,
                $type,
                'beneficiaries'
            );

            foreach ($paths as $path) {
                $beneficiary->attachments()->create([
                    'path' => $path,
                    'type' => $type,
                ]);
            }
        }

        DB::commit();

    } catch (\Throwable $e) {

        DB::rollBack();
        throw $e;
    }

    return redirect()
        ->route('admin.beneficiaries.index')
        ->with('success', 'تم إضافة المستفيد بنجاح.');
}
 public function edit(Beneficiary $beneficiary)
{
    if (is_string($beneficiary->marital_status)) {
        $beneficiary->marital_status = json_decode($beneficiary->marital_status, true);
    }
    if (!is_array($beneficiary->marital_status)) {
        $beneficiary->marital_status = [];
    }

    return view('dashboard.beneficiaries.edit', compact('beneficiary'));
}


public function update(AdminUpdateBeneficiaryRequest $request, Beneficiary $beneficiary)
{
    DB::beginTransaction();

    try {

      //update beneficiary data
        $this->service->update($beneficiary, $request->validated());

        //handle attachments
        $allFiles = $request->allFiles()['attachments'] ?? [];

        foreach ($allFiles as $type => $files) {

            $filesArray = is_array($files) ? $files : [$files];

            //delete old attachments of this type
            $oldAttachments = $beneficiary->attachments()->where('type', $type)->get();

            foreach ($oldAttachments as $old) {
                if (file_exists($old->path)) {
                    unlink($old->path);
                }
                $old->delete();
            }


            //upload new files
            $paths = $this->fileUpload->uploadMultiple(
                $filesArray,
                $type,
                'beneficiaries'
            );

            foreach ($paths as $path) {
                $beneficiary->attachments()->create([
                    'path' => $path,
                    'type' => $type,
                ]);
            }
        }

        DB::commit();

    } catch (\Throwable $e) {
        DB::rollBack();
        throw $e;
    }

    return redirect()
        ->route('admin.beneficiaries.index')
        ->with('success', 'تم تحديث بيانات ومرفقات المستفيد بنجاح.');
}


    public function destroy(Beneficiary $beneficiary)
    {
        $this->service->delete($beneficiary);
        return redirect()->route('admin.beneficiaries.index')->with('success', 'تم حذف المستفيد.');
    }

    public function deleteAttachment(BeneficiaryAttachment $attachment)
{
    if (file_exists($attachment->path)) {
        unlink($attachment->path);
    }

    $attachment->delete();

    return back()->with('success', 'تم حذف المرفق بنجاح.');
}

public function replaceAttachment(Request $request, BeneficiaryAttachment $attachment)
{
    $request->validate([
        'file' => 'required|file'
    ]);

    DB::beginTransaction();

    try {

        // delete old file
        if ($attachment->path && file_exists(public_path($attachment->path))) {
            unlink(public_path($attachment->path));
        }

        // upload new file
        $paths = $this->fileUpload->uploadMultiple(
            $request->file('file'),
            $attachment->type,
            'beneficiaries'
        );

        $attachment->update([
            'path' => $paths[0]
        ]);

        DB::commit();

    } catch (\Throwable $e) {
        DB::rollBack();
        throw $e;
    }

    return back()->with('success', 'تم استبدال المرفق بنجاح.');
}

//export filtered data based on date
public function export(Request $request)
{
    $date = $request->date;

   return Excel::download(
    new BeneficiariesExport($date),
    'beneficiaries_'.$date.'.xlsx'
);

}

//export all data without filter
public function exportAll()
{
    return Excel::download(new BeneficiariesExport(null), 'all_beneficiaries.xlsx');
}

}
