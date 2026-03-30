<?php
namespace App\Services\V1;

use App\Enums\Beneficiary\GenderEnum;
use App\Enums\Beneficiary\HealthStatusEnum;
use App\Enums\Beneficiary\RequestTypeEnum;
use App\Models\Beneficiary;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BeneficiaryService
{
    public function create(array $data): Beneficiary
    {
        return Beneficiary::create($data);
    }

    public function update(Beneficiary $beneficiary, array $data): bool
    {
        return $beneficiary->update($data);
    }

public function delete(Beneficiary $beneficiary): void
    {
        DB::transaction(function () use ($beneficiary) {

            DB::table('otp_codes')
                ->where('phone', $beneficiary->phone)
                ->delete();
        // حذف الملفات الفعلية من public
        foreach ($beneficiary->attachments as $attachment) {

            $fullPath = public_path($attachment->path);

            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
            // 3️⃣ حذف المستفيد (المرفقات المرتبطة تُحذف تلقائياً عبر cascadeOnDelete)
            $beneficiary->delete();

            // 4️⃣ حذف الرابط المرتبط (إذا لم يتم حذفها تلقائياً)
            if ($beneficiary->link) {
                $beneficiary->link->delete();
            }
        });
    }

public function statistics(): array
{
    return Cache::remember('dashboard.statistics', 600, function () {

        return [
            'total' => Beneficiary::count(),

            // التوزيع حسب الجنس
            'gender' => collect(GenderEnum::cases())
                ->map(fn($enum) => [
                    'label' => $enum->label(),
                    'count' => Beneficiary::where('gender', $enum->value)->count(),
                ]),

            // التوزيع حسب نوع المساعدة
            'request_types' => collect(RequestTypeEnum::cases())
                ->map(fn($enum) => [
                    'label' => $enum->label(),
                    'count' => Beneficiary::where('request_type', $enum->value)->count(),
                ]),

            // التوزيع حسب الحالة الصحية
            'health_status' => collect(HealthStatusEnum::cases())
                ->map(fn($enum) => [
                    'label' => $enum->label(),
                    'count' => Beneficiary::where('health_status', $enum->value)->count(),
                ]),

            // التوزيع حسب الحالة الاجتماعية
            //'marital_status' => collect(MaritalStatusEnum::cases())
              //  ->map(fn($enum) => [
                //    'label' => $enum->label(),
                  //  'count' => Beneficiary::where('marital_status', $enum->value)->count(),
               // ]),
        ];
    });
}


}
