<?php

namespace App\Exports;

use App\Models\Beneficiary;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;

class BeneficiariesExport implements FromCollection, WithHeadings, WithEvents
{
        protected $date;

    public function __construct($date = null)
    {
        $this->date = $date;
    }

    public function collection()
    {
        $query = Beneficiary::with('attachments');


        if ($this->date) {
            $query->whereDate('created_at', $this->date);
        }

        return $query->get()->map(function($b) {

            $gender = $b->gender?->value ?? 'male';

            $mappedMaritalStatuses = collect((array)$b->marital_status)
                ->map(function($status) use ($gender) {

                    $cleanStatus = trim($status, '"');

                    $enum = \App\Enums\Beneficiary\MaritalStatusEnum::tryFrom($cleanStatus);
                    $label = $enum?->label() ?? $cleanStatus;

                    if ($gender === 'female') {
                        return match($cleanStatus) {
                            'married'        => 'زوجة أجنبي',
                            'divorced'       => 'مطلقة',
                            'widowed'        => 'أرملة',
                            'head_of_family' => 'مهجورة / معلقة',
                            default          => $label,
                        };
                    } else {
                        return match($cleanStatus) {
                            'married'        => 'زوج مواطنة',
                            'divorced'       => 'مطلق',
                            'head_of_family' => 'رب أسرة',
                            default          => $label,
                        };
                    }
                });
            return [
                'ID' => $b->id,
                'الاسم الكامل' => $b->full_name,
                'رقم الهوية' => $b->national_id,
                'الجنسية' => $b->nationality,
                'تاريخ الميلاد' => $b->birth_date,
                'العمر' => $b->age,
                'نوع الهوية' => $b->identity_type?->label(),
                'الجنس' => $b->gender?->label(),
                'الحالة الاجتماعية' => $mappedMaritalStatuses->implode('، '),
                'الوظيفة' => $b->job?->label(),
                'الراتب' => $b->salary,
                'الضمان الاجتماعي' => $b->social_security,
                'التقاعد' => $b->retirement,
                'حساب المواطن' => $b->citizen_account,
                'دخل التابعين' => $b->dependents_income,
                'دخل آخر' => $b->other_income,
                'نوع الطلب' => $b->request_type?->label(),
                'الحالة الصحية' => $b->health_status?->label(),
                'نوع السكن' => $b->housing_type?->label(),
                'إيجار السكن' => $b->rent_amount,
                'عدد أفراد الأسرة' => $b->family_members,
                'عدد الزوجات' => $b->wives_count,
                'الجوال' => $b->phone,
                'تاريح الطلب' => $b->created_at->format('Y-m-d'),
                'الجوال الثاني' => $b->secondary_phone,
                'المرفقات' => $b->attachments->pluck('path')->implode(', '),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'الاسم الكامل',
            'رقم الهوية',
            'الجنسية',
            'تاريخ الميلاد',
            'العمر',
            'نوع الهوية',
            'الجنس',
            'الحالة الاجتماعية',
            'الوظيفة',
            'الراتب',
            'الضمان الاجتماعي',
            'التقاعد',
            'حساب المواطن',
            'دخل التابعين',
            'دخل آخر',
            'نوع الطلب',
            'الحالة الصحية',
            'نوع السكن',
            'إيجار السكن',
            'عدد أفراد الأسرة',
            'عدد الزوجات',
            'الجوال',
            'الجوال الثاني',
            'المرفقات',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()->setRightToLeft(true);

                $event->sheet->getStyle('A1:Z1')->getFont()->setBold(true);
            },
        ];
    }
}
