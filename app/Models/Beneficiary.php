<?php
namespace App\Models;

use App\Enums\Beneficiary\JobEnum;
use App\Enums\Beneficiary\GenderEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\Beneficiary\HousingTypeEnum;
use App\Enums\Beneficiary\RequestTypeEnum;
use App\Enums\Beneficiary\HealthStatusEnum;
use App\Enums\Beneficiary\IdentityTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Beneficiary extends Model
{
    use HasFactory;
    protected $table = 'beneficiaries';

    protected $fillable = [
        'link_id',
        'full_name',
        'national_id',
        'nationality',
        'birth_date',
        'age',
        'identity_type',
        'gender',
        'marital_status',
        'job',
        'phone',
        'city',
        'national_address',
        'salary',
        'social_security',
        'retirement',
        'citizen_account',
        'dependents_income',
        'other_income',
        'request_type',
        'health_status',
        'housing_type',
        'rent_amount',
        'family_members',
        'wives_count',
        'attachment',
        'status',
        'secondary_phone'
    ];

    public function link()
    {
        return $this->belongsTo(Link::class);
    }


        public function attachments()
    {
        return $this->hasMany(BeneficiaryAttachment::class);
    }

        public function scopeFilter(Builder $query, $request): Builder
    {
        return $query
            ->when($request->status, fn ($q, $v) =>
                $q->where('status', $v)
            )

            ->when($request->request_type, fn ($q, $v) =>
                $q->where('request_type', $v)
            )

            ->when($request->job, fn ($q, $v) =>
                $q->where('job', $v)
            )

            ->when($request->gender, fn ($q, $v) =>
                $q->where('gender', $v)
            )

->when($request->from && $request->to, fn ($q) =>
    $q->whereBetween('created_at', [
        $request->from.' 00:00:00',
        $request->to.' 23:59:59'
    ])
)


            ->when($request->search, fn ($q, $v) =>
                $q->where(function ($qq) use ($v) {
                    $qq->where('full_name', 'like', "%{$v}%")
                       ->orWhere('national_id', 'like', "%{$v}%")
                       ->orWhere('phone', 'like', "%{$v}%");
                })
            );
    }

    protected $casts = [

    'gender'          => GenderEnum::class,
    'health_status'   => HealthStatusEnum::class,
    'housing_type'    => HousingTypeEnum::class,
    'identity_type'   => IdentityTypeEnum::class,
    'job'             => JobEnum::class,
    'request_type'    => RequestTypeEnum::class,
];


}
