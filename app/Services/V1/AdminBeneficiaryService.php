<?php
namespace App\Services\V1;
use App\Models\Beneficiary;

class AdminBeneficiaryService
{
 public function create(array $data): Beneficiary
    {
        return Beneficiary::create($data);
    }

    public function update(Beneficiary $beneficiary, array $data): Beneficiary
    {
        if (isset($data['marital_status'])) {
            $data['marital_status'] = json_encode($data['marital_status']);
        }

        $beneficiary->update($data);

        return $beneficiary;
    }

    public function delete(Beneficiary $beneficiary): void
    {
        $beneficiary->delete();
    }
}
