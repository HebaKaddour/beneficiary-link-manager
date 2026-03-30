<?php
namespace App\Imports;
namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PhonesImport implements ToCollection, WithHeadingRow
{
    public array $phones = [];

 public function collection(Collection $rows)
{
    foreach ($rows as $row) {

        $phone = $row['rkm_algoal'] ?? null;

        if (!$phone) {
            continue;
        }

        $phone = preg_replace('/\D/', '', (string)$phone);

        // إذا كان 05xxxxxxxx
        if (str_starts_with($phone, '05')) {
            $phone = '966' . substr($phone, 1);
        }

        // إذا كان 5xxxxxxxx
        elseif (str_starts_with($phone, '5') && strlen($phone) === 9) {
            $phone = '966' . $phone;
        }

        if (strlen($phone) > 12 && str_starts_with($phone, '966')) {
            $phone = substr($phone, 0, 12);
        }

        if (preg_match('/^9665\d{8}$/', $phone)) {
            $this->phones[] = $phone;
        }
    }
}
}
