<div class="card mb-4">
    <div class="card-header bg-success text-white">
        البيانات الشخصية
    </div>

    <div class="card-body row g-3">
        <div class="col-md-4"><strong>الاسم:</strong> {{ $beneficiary->full_name }}</div>
        <div class="col-md-4"><strong>السجل المدني:</strong> {{ $beneficiary->national_id }}</div>
        <div class="col-md-4"><strong>العمر:</strong> {{ $beneficiary->age }}</div>

        <div class="col-md-4"><strong>الجنسية:</strong> {{ $beneficiary->nationality }}</div>
        <div class="col-md-4"><strong>الحي:</strong> {{ $beneficiary->city }}</div>
<div class="col-md-4">
    <strong>الجوال:</strong>
    @if($beneficiary->phone)
        <span style="direction:ltr; display:inline-block;">
            +9665-{{ substr($beneficiary->phone, -8) }}
        </span>
    @endif
</div>

<div class="col-md-4">
    <strong>الجوال الثاني:</strong>
    @if($beneficiary->secondary_phone)
        <span style="direction:ltr; display:inline-block;">
            +9665-{{ substr($beneficiary->secondary_phone, -8) }}
        </span>
    @endif
</div>

        <div class="col-md-4"><strong>عدد أفراد الأسرة:</strong> {{ $beneficiary->family_members }}</div>
        @php
            $maritalStatuses = (array)$beneficiary->marital_status;
            $shouldShowWives = $beneficiary->gender?->value === 'male' &&
                               (in_array('married', $maritalStatuses) || in_array('head_of_family', $maritalStatuses));
        @endphp
        @if($shouldShowWives)
            <div class="col-md-4"><strong>عدد الزوجات:</strong> {{ $beneficiary->wives_count }}</div>
        @endif
        <div class="col-md-4"><strong>الجنس:</strong> {{ $beneficiary->gender?->label() }}</div>

        <div class="col-md-4"><strong>الحالة الصحية:</strong> {{ $beneficiary->health_status?->label() }}</div>

        <div class="col-md-4">
            <strong>الحالة الاجتماعية:</strong>
            @php
                $maritalStatuses = (array)$beneficiary->marital_status;
                $gender = $beneficiary->gender?->value ?? 'male';
                $mappedStatuses = collect($maritalStatuses)->map(function($status) use ($gender) {
                    $label = \App\Enums\Beneficiary\MaritalStatusEnum::from($status)->label();

                    // تعديل التسمية حسب الجنس
                    if ($gender === 'female') {
                        return match($status) {
                            'married'        => 'زوجة أجنبي',
                            'divorced'       => 'مطلقة',
                            'widowed'        => 'أرملة',
                            'head_of_family' => 'مهجورة / معلقة',
                            'prisoner_family'=> 'أسرة سجين',
                            'absent_family'  => 'أسرة متغيب',
                            default          => $label,
                        };
                    } else { // ذكر
                        return match($status) {
                            'married'        => 'زوج مواطنة',
                            'divorced'       => 'مطلق',
                            'head_of_family' => 'رب أسرة',
                            default          => $label,
                        };
                    }
                });
            @endphp
            {{ $mappedStatuses->implode('، ') }}
        </div>

        <div class="col-md-4"><strong>نوع الهوية:</strong> {{ $beneficiary->identity_type?->label() }}</div>
    </div>
</div>
