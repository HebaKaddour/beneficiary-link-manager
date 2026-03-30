<div class="card mb-4 shadow-sm">
    <div class="card-header bg-success text-white">
        البيانات المالية
    </div>

    <div class="card-body row">
        <div class="col-md-4"><strong>المهنة:</strong> {{ $beneficiary->job?->label() }}</div>
        <div class="col-md-4"><strong>الراتب:</strong> {{ $beneficiary->salary }}</div>
        <div class="col-md-4"><strong>دخل آخر:</strong> {{ $beneficiary->other_income }}</div>

        <div class="col-md-4 mt-2"><strong>الضمان:</strong> {{ $beneficiary->social_security }}</div>
        <div class="col-md-4 mt-2"><strong>حساب المواطن:</strong> {{ $beneficiary->citizen_account }}</div>
         <div class="col-md-4 mt-2"><strong>دخل التابعين:</strong> {{ $beneficiary->dependents_income }}</div>

        <div class="col-md-4 mt-2"><strong>نوع السكن:</strong> {{ $beneficiary->housing_type?->label() }}</div>
        @php
            $isRental = $beneficiary->housing_type?->value === 'rental' || $beneficiary->housing_type === 'إيجار';
        @endphp
        @if($isRental)
            <div class="col-md-4 mt-2"><strong>قيمة الإيجار:</strong> {{ $beneficiary->rent_amount }}</div>
        @endif
    </div>
</div>
