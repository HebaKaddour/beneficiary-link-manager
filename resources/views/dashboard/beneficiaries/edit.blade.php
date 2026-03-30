@extends('dashboard.layout')

@section('dashboard-content')
<h1>تعديل بيانات المستفيد</h1>

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.beneficiaries.update', $beneficiary) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- البيانات الشخصية --}}
    <div class="card mb-3">
        <div class="card-header bg-success text-white">البيانات الشخصية</div>
        <div class="card-body row">
            <div class="col-md-4 mb-2">
                <label>الاسم الرباعي</label>
                <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $beneficiary->full_name) }}" required>
            </div>

            <div class="col-md-4 mb-2">
                <label>الجنس</label>
                <select name="gender" id="gender" class="form-control" required>
                    <option value="">اختر الجنس</option>
                    @foreach(\App\Enums\Beneficiary\GenderEnum::cases() as $gender)
                        <option value="{{ $gender->value }}" @selected(old('gender', $beneficiary->gender?->value) == $gender->value)>{{ $gender->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-2">
                <label>نوع الهوية</label>
                <select name="identity_type" id="identity_type" class="form-control" required>
                    @foreach(\App\Enums\Beneficiary\IdentityTypeEnum::cases() as $case)
                        <option value="{{ $case->value }}" @selected(old('identity_type', $beneficiary->identity_type) == $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-2">
                <label>السجل المدني</label>
                <input type="text" name="national_id" class="form-control" value="{{ old('national_id', $beneficiary->national_id) }}" required>
            </div>

            <div class="col-md-4 mb-2">
                <label>الجنسية</label>
                <select name="nationality" id="nationality" class="form-control" required>
                    <option value="">اختر الجنسية</option>
                </select>
            </div>

            <div class="col-md-4 mb-2">
                <label>الحالة الصحية</label>
                <select name="health_status" id="health_status" class="form-control" required>
                    @foreach(\App\Enums\Beneficiary\HealthStatusEnum::cases() as $case)
                        <option value="{{ $case->value }}" @selected(old('health_status', $beneficiary->health_status) == $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-2">
                <label>الحالة الاجتماعية</label>
                <select name="marital_status" id="marital_status" class="form-control" required>
                    @foreach(\App\Enums\Beneficiary\MaritalStatusEnum::cases() as $case)
                        <option value="{{ $case->value }}" @selected(old('marital_status', $beneficiary->marital_status) == $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-2" id="wives_count_div" style="display:none;">
                <label>عدد الزوجات</label>
                <select name="wives_count" class="form-control">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                </select>
            </div>

            <div class="col-md-4 mb-2">
                <label>تاريخ الميلاد</label>
                <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $beneficiary->birth_date) }}">
            </div>

            <div class="col-md-4 mb-2">
                <label>العمر</label>
                <input type="number" name="age" class="form-control" value="{{ old('age', $beneficiary->age) }}" readonly>
            </div>
        </div>
    </div>

    {{-- بيانات التواصل والدخل --}}
    <div class="card mb-3">
        <div class="card-header bg-success text-white">بيانات التواصل والدخل</div>
        <div class="card-body row">
            <div class="col-md-4 mb-2">
                <label>رقم الجوال</label>
                <div style="display:flex; align-items:center;">
                    <span style="padding:10px; background:#f3f3f3; border:1px solid #ccc; border-right:none;">
                        +9665
                    </span>
                    <input type="text" name="phone" id="phone" class="form-control" placeholder="XXXXXXXX" maxlength="8" value="{{ old('phone', substr($beneficiary->phone ?? '', -8)) }}" required>
                </div>
            </div>

            <div class="col-md-4 mb-2">
                <label>رقم جوال إضافي</label>
                <div style="display:flex; align-items:center;">
                    <span style="padding:10px; background:#f3f3f3; border:1px solid #ccc; border-right:none;">
                        +9665
                    </span>
                    <input type="text" name="secondary_phone" id="secondary_phone" class="form-control" placeholder="XXXXXXXX" maxlength="8" value="{{ old('secondary_phone', substr($beneficiary->secondary_phone ?? '', -8)) }}">
                </div>
            </div>

            <div class="col-md-4 mb-2">
                <label>عدد أفراد الأسرة</label>
                <input type="number" name="family_members" class="form-control" value="{{ old('family_members', $beneficiary->family_members) }}" required>
            </div>

            <div class="col-md-4 mb-2">
                <label>الحي</label>
                <select name="city" class="form-control" required>
                    <option value="">اختر الحي</option>
                    @php
                        $cities = ["أبو موسى الأشعري","الصناعية","الربيع","الفيحاء","الباطن","فليج","الروضة","البلدية","العزيزية","المصيف","المروج","الصفاء","المحمدية","الحزام الذهبي","الواحة","الخالدية","الفيصلية","الربوة","السليمانية","النزهة","التلال","النهضة","الرابية","النايفية","الرائد","النخيل","الوادي","الريان","الإسكان","المنار","قرطبة","الورود","اليرموك","غرناطة","الجامعة","الشفاء"];
                    @endphp
                    @foreach($cities as $city)
                        <option value="{{ $city }}" @selected(old('city', $beneficiary->city) == $city)>{{ $city }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-2">
                <label>نوع السكن</label>
                <select name="housing_type" id="housing_type" class="form-control" onchange="toggleHousingRent()">
                    @foreach(\App\Enums\Beneficiary\HousingTypeEnum::cases() as $case)
                        <option value="{{ $case->value }}" @selected(old('housing_type', $beneficiary->housing_type) == $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-2" id="rent_amount_div" style="display:none;">
                <label>قيمة الإيجار الشهري</label>
                <input type="number" step="0.01" name="rent_amount" class="form-control" value="{{ old('rent_amount', $beneficiary->rent_amount) }}">
            </div>

            <div class="col-md-4 mb-2">
                <label>العنوان الوطني</label>
                <input type="text" name="national_address" class="form-control" value="{{ old('national_address', $beneficiary->national_address) }}" required>
            </div>

            <div class="col-md-4 mb-2">
                <label>المهنة</label>
                <select name="job" class="form-control">
                    @foreach(\App\Enums\Beneficiary\JobEnum::cases() as $job)
                        <option value="{{ $job->value }}" @selected(old('job', $beneficiary->job) == $job->value)>{{ $job->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-2">
                <label>إجمالي الدخل الشهري</label>
                <input type="number" step="0.01" name="salary" class="form-control" value="{{ old('salary', $beneficiary->salary) }}" required>
            </div>

            <div class="col-md-4 mb-2">
                <label>الضمان الاجتماعي</label>
                <input type="number" step="0.01" name="social_security" class="form-control" value="{{ old('social_security', $beneficiary->social_security) }}">
            </div>

            <div class="col-md-4 mb-2">
                <label>حساب المواطن</label>
                <input type="number" step="0.01" name="citizen_account" class="form-control" value="{{ old('citizen_account', $beneficiary->citizen_account) }}">
            </div>

            <div class="col-md-4 mb-2">
                <label>إجمالي دخل التابعين</label>
                <input type="number" step="0.01" name="dependents_income" class="form-control" value="{{ old('dependents_income', $beneficiary->dependents_income) }}">
            </div>

            <div class="col-md-4 mb-2">
                <label>نوع المساعدة</label>
                <input type="text" value="مساعدة سلة رمضانية" readonly class="form-control">
                <input type="hidden" name="request_type" value="{{ old('request_type', $beneficiary->request_type) }}">
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">تحديث</button>
    <a href="{{ route('admin.beneficiaries.index') }}" class="btn btn-secondary">إلغاء</a>
    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#editAttachmentsModal">تعديل المرفقات</button>
</form>

{{-- Modal تعديل المرفقات --}}
<div class="modal fade" id="editAttachmentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">تعديل المرفقات</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                @if($beneficiary->attachments->isEmpty())
                    <div class="alert alert-warning text-center">
                        لا يوجد مرفقات
                    </div>
                @else

                <div class="row">
                    @foreach($beneficiary->attachments as $file)

                        @php
                          $url = asset($file->path);
                            $ext = strtolower(pathinfo($file->path, PATHINFO_EXTENSION));
                            $label = $attachmentLabels[$file->type] ?? $file->type;
                            $icon = $attachmentIcons[$file->type] ?? 'fa-file';
                        @endphp

                        <div class="col-md-4 mb-4">
                            <div class="card p-3 text-center shadow-sm h-100 d-flex flex-column justify-content-between">

                                <!-- الاسم مع الأيقونة -->
                                <div>
                                    <i class="fas {{ $icon }} fa-2x mb-2 text-primary"></i>
                                    <div><strong>{{ $label }}</strong></div>
                                </div>

                                <!-- الصورة أو أيقونة الملف -->
                                <div class="my-3">
                                    @if(in_array($ext, ['jpg','jpeg','png','gif']))
                                        <a href="{{ $url }}" target="_blank">
                                            <img src="{{ $url }}"
                                                 class="img-fluid rounded"
                                                 style="height:150px; object-fit:cover;">
                                        </a>
                                    @else
                                        <a href="{{ $url }}" target="_blank">
                                            <i class="fa fa-file-pdf fa-4x text-danger"></i>
                                        </a>
                                    @endif
                                </div>

                                <!-- الأزرار -->
                                <div>

                                    <a href="{{ $url }}" target="_blank"
                                       class="btn btn-sm btn-primary mb-2 w-100">
                                        عرض
                                    </a>

                                    {{-- حذف --}}
                                    <form action="{{ route('admin.attachments.delete', $file->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-danger mb-2 w-100"
                                                onclick="return confirm('هل أنت متأكد من حذف المرفق؟')">
                                            حذف
                                        </button>
                                    </form>

                                    {{-- استبدال --}}
                                    <form action="{{ route('admin.attachments.replace', $file->id) }}"
                                          method="POST"
                                          enctype="multipart/form-data">
                                        @csrf

                                        <input type="file"
                                               name="file"
                                               class="form-control form-control-sm mb-2"
                                               required>

                                        <button type="submit"
                                                class="btn btn-warning btn-sm w-100">
                                            استبدال
                                        </button>
                                    </form>

                                </div>

                            </div>
                        </div>

                    @endforeach
                </div>

                @endif

            </div>

        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment-hijri@2.1.2/moment-hijri.js"></script>
<script>
function toggleHousingRent() {
    const housingType = document.getElementById('housing_type').value;
    const rentDiv = document.getElementById('rent_amount_div');
    rentDiv.style.display = (housingType === 'rental' || housingType === 'إيجار') ? 'block' : 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    const genderSelect = document.getElementById('gender');
    const maritalSelect = document.getElementById('marital_status');
    const wivesDiv = document.getElementById('wives_count_div');

    const maritalOptions = {
        male: [
            {value:'single', text:'أعزب'},
            {value:'married', text:'زوج مواطنة'},
            {value:'divorced', text:'مطلق'},
            {value:'head_of_family', text:'رب أسرة'}
        ],
        female: [
            {value:'divorced', text:'مطلقة'},
            {value:'widowed', text:'أرملة'},
            {value:'married', text:'زوجة أجنبي'},
            {value:'prisoner_family', text:'أسرة سجين'},
            {value:'absent_family', text:'أسرة متغيب'},
            {value:'abandoned', text:'مهجورة / معلقة'},
            {value:'disabled_family', text:'أسرة معاق'},
            {value:'siblings_combined', text:'جمع الإخوة'}
        ]
    };

    const oldGender = @json(old('gender', $beneficiary->gender?->value));
    const oldMarital = @json(old('marital_status', is_array($beneficiary->marital_status) ? $beneficiary->marital_status : (is_string($beneficiary->marital_status) ? json_decode($beneficiary->marital_status, true) : [])));

    function updateMaritalStatusOptions(selectedGender) {
        maritalSelect.innerHTML = '';
        if(!selectedGender) return;

        maritalOptions[selectedGender].forEach(opt => {
            const option = document.createElement('option');
            option.value = opt.value;
            option.textContent = opt.text;
            if(Array.isArray(oldMarital) && oldMarital.includes(opt.value)) {
                option.selected = true;
            }
            maritalSelect.appendChild(option);
        });

        // Show wives count if married or head of family
        if(selectedGender === 'male' && (maritalSelect.value === 'married' || maritalSelect.value === 'head_of_family')) {
            wivesDiv.style.display = 'block';
        } else {
            wivesDiv.style.display = 'none';
        }
    }

    genderSelect.addEventListener('change', function() {
        updateMaritalStatusOptions(this.value);
    });

    // Handle marital status change - clear wives_count when marital status changes from head_of_family/married to divorced/single
    maritalSelect.addEventListener('change', function() {
        const selectedStatus = this.value;
        const wivesCountSelect = document.querySelector('select[name="wives_count"]');

        // If marital status is divorced or single, clear and hide wives_count
        if(selectedStatus === 'divorced' || selectedStatus === 'single') {
            wivesCountSelect.value = '1';
            wivesDiv.style.display = 'none';
        }
        // If marital status is married or head_of_family and gender is male, show wives_count
        else if(selectedStatus === 'married' || selectedStatus === 'head_of_family') {
            if(genderSelect.value === 'male') {
                wivesDiv.style.display = 'block';
            }
        } else {
            wivesDiv.style.display = 'none';
        }
    });

    if(oldGender) {
        genderSelect.value = oldGender;
        updateMaritalStatusOptions(oldGender);
        maritalSelect.dispatchEvent(new Event('change'));
    }

    // Phone formatting
    const phoneInput = document.getElementById('phone');
    if(phoneInput) {
        phoneInput.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '').substring(0, 8);
            this.value = value;
        });
    }

    const secondaryInput = document.getElementById('secondary_phone');
    if(secondaryInput) {
        secondaryInput.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '').substring(0, 8);
            this.value = value;
        });
    }

    // Populate nationalities
    const nationalities = [
        "أفغانستان","ألبانيا","الجزائر","أندورا","أنغولا",
        "الأرجنتين","أرمينيا","أستراليا","النمسا","أذربيجان",
        "البحرين","بنغلاديش","بلجيكا","البرازيل","بلغاريا",
        "كندا","الصين","كولومبيا","كرواتيا","قبرص",
        "الدنمارك","مصر","إثيوبيا","فنلندا","فرنسا",
        "ألمانيا","غانا","اليونان","الهند","إندونيسيا",
        "العراق","إيرلندا","إيطاليا","اليابان","الأردن",
        "الكويت","لبنان","ليبيا","ماليزيا","المغرب",
        "هولندا","نيوزيلندا","نيجيريا","النرويج","عُمان",
        "باكستان","فلسطين","الفلبين","بولندا","البرتغال",
        "قطر","رومانيا","روسيا","السعودية","السنغال",
        "صربيا","سنغافورة","جنوب أفريقيا","إسبانيا","السودان",
        "السويد","سويسرا","سوريا","تايلند","تونس",
        "تركيا","أوكرانيا","الإمارات","المملكة المتحدة","الولايات المتحدة",
        "اليمن"
    ];

    const nationalitySelect = document.getElementById('nationality');
    const oldNationality = @json(old('nationality', $beneficiary->nationality));

    nationalities.sort().forEach(country => {
        const option = document.createElement('option');
        option.value = country;
        option.textContent = country;
        if(oldNationality === country) option.selected = true;
        nationalitySelect.appendChild(option);
    });

    // Toggle housing rent display
    toggleHousingRent();
});
</script>

@endsection
