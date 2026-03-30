@extends('dashboard.layout')

@section('dashboard-content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">المستفيدين</h2>
            <p class="text-muted mb-0">
                إدارة وعرض جميع بيانات المستفيدين
            </p>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

{{-- Add Beneficiary Card --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body" style="text-align: right; direction: rtl;">

        <h5 class="fw-bold mb-2">
            إضافة مستفيد جديد
        </h5>

        <p class="text-muted mb-3">
            إنشاء سجل جديد لمستفيد في النظام
        </p>

        <a href="{{ route('admin.beneficiaries.create') }}"
           class="btn btn-success px-4 py-2">
            <i class="fas fa-plus ms-1"></i>
            إضافة مستفيد
        </a>

    </div>
</div>



{{-- Export Card --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">

        {{-- تصدير حسب تاريخ --}}
        <form action="{{ route('admin.beneficiaries.export') }}" method="GET" class="mb-3">
            <div class="row align-items-end g-3">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        تصدير حسب تاريخ الإضافة
                    </label>
<input type="text"
       id="exportDatePicker"
       name="date"
       class="form-control ltr-input"
       placeholder="اختر التاريخ"
       required>
                </div>

                <div class="col-md-auto">
                    <button type="submit" class="btn btn-outline-success px-4">
                        <i class="fas fa-file-excel me-1"></i>
                        تصدير حسب التاريخ
                    </button>
                </div>

            </div>
        </form>

        {{--  تصدير جميع البيانات --}}
        <div class="mt-2">
            <a href="{{ route('admin.beneficiaries.exportAll') }}"
               class="btn btn-success px-4">
                <i class="fas fa-file-excel me-1"></i>
                تصدير جميع بيانات المستفيدين
            </a>
        </div>

    </div>
</div>



{{-- Filter Card --}}
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-header bg-light fw-bold">
            فلترة البيانات
        </div>

        <div class="card-body">
            <form id="filterForm">
                <div class="row g-3 align-items-end">

                    {{-- اختيار الحقل --}}
                    <div class="col-md-3">
                        <label class="form-label">اختر الحقل</label>
                        <select name="filter_field" id="filterField" class="form-select">
                            <option value="">اختر حقل</option>
                            <option value="full_name">الاسم الكامل</option>
                            <option value="national_id">السجل المدني/رقم الإقامة</option>
                            <option value="gender">الجنس</option>
                            <option value="created_at">تاريخ الإضافة</option>
                        </select>
                    </div>

                    {{-- القيمة --}}
                    <div class="col-md-3">
                        <label class="form-label">القيمة</label>
                        <div id="filterValueContainer">
                            <select class="form-select" disabled>
                                <option>اختر الحقل أولًا</option>
                            </select>
                        </div>
                    </div>

                    {{-- أزرار --}}
                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-filter me-1"></i>
                            فلترة
                        </button>
                    </div>

                    <div class="col-md-auto">
                        <a href="{{ route('admin.beneficiaries.index') }}"
                           class="btn btn-secondary px-4">
                            إعادة تعيين
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div id="beneficiariesTableContainer">
                @include('dashboard.beneficiaries.partials.table',
                    ['beneficiaries' => $beneficiaries])
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')

<script>
document.addEventListener('DOMContentLoaded', function() {

    // ===============================
    // دالة موحدة لتشغيل flatpickr
    // ===============================
    function initDatePicker(selector) {
        flatpickr(selector, {
            dateFormat: "Y-m-d",
            locale: "ar",
            allowInput: true
        });
    }

    // تشغيله لحقل التصدير
    initDatePicker("#exportDatePicker");

    const filterField = document.getElementById('filterField');
    const filterValueContainer = document.getElementById('filterValueContainer');
    const filterForm = document.getElementById('filterForm');

    // ===============================
    // تغيير الحقل في الفلترة
    // ===============================
    filterField.addEventListener('change', function() {

        const field = this.value;
        filterValueContainer.innerHTML = '';

        if (!field) {
            filterValueContainer.innerHTML =
                `<select class="form-select" disabled>
                    <option>اختر الحقل أولًا</option>
                </select>`;
            return;
        }

        // الاسم أو السجل المدني
        if (field === 'full_name' || field === 'national_id') {

            filterValueContainer.innerHTML =
                `<input type="text"
                        name="filter_value"
                        class="form-control"
                        placeholder="أدخل القيمة">`;
            return;
        }

        // التاريخ
        if (field === 'created_at') {

            filterValueContainer.innerHTML =
                `<input type="text"
                        id="createdAtPicker"
                        name="filter_value"
                        class="form-control ltr-input"
                        placeholder="اختر التاريخ">`;

            initDatePicker("#createdAtPicker");
            return;
        }

        // الجنس
        if (field === 'gender') {

            fetch(`/admin/beneficiaries/fields_values?field=${field}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {

                let select = `<select name="filter_value" class="form-select">
                                <option value="">اختر قيمة</option>`;

                data.forEach(item => {
                    select += `<option value="${item.value}">
                                ${item.label}
                               </option>`;
                });

                select += `</select>`;
                filterValueContainer.innerHTML = select;
            });
        }

    });

    // ===============================
    // إرسال الفلترة
    // ===============================
    filterForm.addEventListener('submit', function(e){

        e.preventDefault();

        const field = filterField.value;
        const value = document.querySelector('[name="filter_value"]')?.value;

        if(!field || !value){
            alert('يرجى اختيار الحقل وإدخال القيمة.');
            return;
        }

        const params = new URLSearchParams();
        params.append('filter_field', field);
        params.append('filter_value', value);

        fetch("{{ route('admin.beneficiaries.index') }}?" + params.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('beneficiariesTableContainer').innerHTML = html;
        });

    });

});
</script>

@endsection
