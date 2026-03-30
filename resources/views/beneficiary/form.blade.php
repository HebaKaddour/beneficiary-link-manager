<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل مستفيد | جمعية البر الخيرية</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<style>
:root {
    --primary: #3fa27d;
    --primary-light: #eaf5f1;
    --secondary: #d4af37;
    --secondary-hover: #c19b2e;
    --text-dark: #2d3436;
    --text-muted: #636e72;
    --white: #ffffff;
    --shadow: 0 10px 30px rgba(0,0,0,0.08);
    --input-focus-shadow: rgba(63, 162, 125, 0.18);
}

    * { box-sizing: border-box; font-family: 'Tajawal', sans-serif; }
    body { margin: 0; background: #f8fafc; color: var(--text-dark); line-height: 1.6; }

header {
    position: sticky;
    top: 0;
    z-index: 1000;
    padding: 1.3rem 5%;
    display: flex;
    justify-content: center;
    background: linear-gradient(135deg, #3fa27d, #1f4f3c);
    box-shadow: 0 6px 20px rgba(0,0,0,0.18);
    overflow: hidden;
}

label.required::after {
    content: "*";
    color: red;
    margin-left: 4px;
}


/* stars */
header .star {
    position: absolute;
    color: #d4af37;
    opacity: 0.6;
    pointer-events: none;
    animation: blink 3s infinite;
}

@keyframes blink {
    0%, 100% { opacity: 0.6; transform: scale(1); }
    50% { opacity: 0.3; transform: scale(0.8); }
}

.header-divider {
    position: absolute;
    bottom: 0;
    left: 10%;
    right: 10%;
    height: 1px;
    z-index: 2;
    background: linear-gradient(to right, transparent, #d4af37, transparent);
}

header > * {
    position: relative;
    z-index: 3;
}

@keyframes moveStars {
    0% { background-position: top right, 40% 20%, 60% 30%; }
    50% { background-position: top right 20px, 42% 22%, 62% 32%; }
    100% { background-position: top right, 40% 20%, 60% 30%; }
}



    .logo-section img { height: 50px; max-width: 100%; object-fit: contain; }

    .container {
        max-width: 900px;
        margin: 20px auto;
        background: var(--white);
        padding: 30px;
        border-radius: 20px;
        box-shadow: var(--shadow);
    }

    input, select {
        width: 100%;
        padding: 12px 15px;
        border: 1.5px solid #e1e8ed;
        border-radius: 12px;
        font-size: 14px;
        outline: none;
        transition: all 0.3s ease-in-out;
        background-color: #fff;
    }

    input:focus, select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px var(--input-focus-shadow);
        background-color: #fcfdfd;
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-hover) 100%);
        color: white;
        flex-grow: 2;
        border: none;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
        filter: brightness(1.1);
    }

    .steps-container { display: flex; justify-content: space-between; margin-bottom: 30px; position: relative; }
    .step-item { flex: 1; text-align: center; z-index: 2; }
    .step-circle {
        width: 35px; height: 35px; background: #eee; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 8px; font-weight: bold; font-size: 14px;
        transition: 0.3s;
    }
    .step-item.active .step-circle { background: var(--secondary); color: white; }
    .step-label { font-size: 11px; color: var(--text-muted); font-weight: bold; }

    h2 { text-align: center; color: var(--primary); font-weight: 800; margin-bottom: 25px; font-size: 1.5rem; }

    .section { display: none; animation: fadeIn 0.4s ease; }
    .section.active { display: block; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    .section-title {
        font-size: 1rem; color: var(--primary); margin-bottom: 20px;
        display: flex; align-items: center; gap: 10px;
        border-bottom: 2px solid var(--primary-light); padding-bottom: 8px;
    }

    .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }

    @media (max-width: 768px) {
        .grid { grid-template-columns: 1fr; }
        .container { margin: 10px; padding: 20px; }
    }

    .input-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px; color: #444; }

    input[readonly] { background-color: #f9f9f9; color: var(--primary); font-weight: bold; border-style: dashed; }

    .file-upload-wrapper {
        background: #fcfcfc; border: 1.5px dashed #ccc;
        padding: 15px; border-radius: 10px; text-align: center;
        position: relative; transition: 0.3s; height: 100%;
    }
    .file-upload-wrapper:hover { border-color: var(--primary); background: var(--primary-light); }

    .actions { display: flex; justify-content: space-between; gap: 10px; margin-top: 30px; }
    button { padding: 12px 25px; border-radius: 12px; font-weight: 700; cursor: pointer; border: none; transition: 0.3s; font-size: 14px; }

    .btn-next { background: var(--primary); color: white; flex-grow: 2; }
    .btn-prev { background: #eee; color: #666; flex-grow: 1; }

    .conditional-field, .conditional-file { display: none; }

.error-message {
    color: #e74c3c;
    font-size: 11px;
    margin-top: 5px;
    display: none;
    font-weight: bold;
}

input.invalid, select.invalid {
    border-color: #e74c3c !important;
    background-color: #fff9f9;
}

input.invalid:focus {
    box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.1) !important;
}
.logo-section img {
    height: 50px;
    max-width: 100%;
    object-fit: contain;
    animation: logoHeaderIn 1.4s ease-out forwards;
    opacity: 0;
}

@keyframes logoHeaderIn {
    0% {
        opacity: 0;
        transform: translateY(-15px) scale(0.96);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
.file-error {
    display: none;
    color: #e74c3c;
    font-size: 12px;
    margin-top: 6px;
    font-weight: bold;
}

.file-upload-wrapper.invalid {
    border: 1.5px solid #e74c3c;
    background: #fff9f9;
}

.file-upload-wrapper.invalid i {
    color: #e74c3c;
}

.file-upload-wrapper.invalid .file-error {
    display: block;
}



</style>
</head>
<body>

<header>
    <div class="logo-section">
        <img src="{{ asset('assets/images/widelogow.png') }}" alt="شعار الجمعية">
    </div>
     <div class="header-divider"></div>
</header>

<div class="container">
<h2>نموذج تقديم مستفيد</h2>
    <div class="steps-container">
        <div class="step-item active" id="s1"><div class="step-circle">1</div><div class="step-label">الشخصية</div></div>
        <div class="step-item" id="s2"><div class="step-circle">2</div><div class="step-label">الدخل</div></div>
        <div class="step-item" id="s3"><div class="step-circle">3</div><div class="step-label">المرفقات</div></div>
    </div>
@if ($errors->any())
    <div style="background:red;color:white;padding:10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('beneficiary.store', $link->token) }}" enctype="multipart/form-data" novalidate>
    @csrf

    <div class="section active" id="step-1">
        <div class="section-title"><i class="fas fa-user"></i> البيانات الشخصية</div>
        <div class="grid">
            <div class="input-group">
                <label class="required">الاسم الرباعي</label>
                <input name="full_name" id="full_name" required placeholder="أدخل الاسم الرباعي">
                <span class="error-message" id="error-full_name">الرجاء إدخال الاسم الرباعي كما في الهوية</span>
            </div>


<div class="input-group">
    <label class="required">الجنس</label>
    <select name="gender" id="gender" required>
        @foreach(App\Enums\Beneficiary\GenderEnum::cases() as $case)
            <option value="{{ $case->value }}">{{ $case->label() }}</option>
        @endforeach
    </select>
    <span class="error-message" id="error-gender">يرجى اختيار الجنس</span>
</div>

            <div class="input-group">
                <label class="required">نوع الهوية</label>
                <select name="identity_type" id="identity_type" required>
                    @foreach(App\Enums\Beneficiary\IdentityTypeEnum::cases() as $case)
                        <option value="{{ $case->value }}">{{ $case->label() }}</option>
                    @endforeach
                </select>
                <span class="error-message" id="error-identity_type">يرجى تحديد نوع الهوية</span>
            </div>

            <div class="input-group">
                <label class="required">السجل المدني/رقم الإقامة</label>
                <input name="national_id" id="national_id" maxlength="10" required placeholder="xxxxxxxxx">
                <span class="error-message" id="error-national_id">يجب أن يتكون رقم الهوية من 10 أرقام </span>
            </div>

<div class="input-group">
    <label class="required">الجنسية</label>
    <select name="nationality" id="nationality" required>
        <option value="">اختر الجنسية</option>
    </select>
    <span class="error-message" id="error-nationality">يرجى اختيار الجنسية</span>
</div>

            <div class="input-group">
                <label class="required">الحالة الصحية</label>
                <select name="health_status" id="health_status" onchange="toggleConditionalFiles()" required>
                    @foreach(App\Enums\Beneficiary\HealthStatusEnum::cases() as $case)
                        <option value="{{ $case->value }}">{{ $case->label() }}</option>
                    @endforeach
                </select>
                <span class="error-message" id="error-health_status">يرجى اختيار الحالة الصحية</span>
            </div>

<div class="input-group">
    <label class="required">الحالة الاجتماعية</label>
    <select name="marital_status" id="marital_status" required>
        <option value="">اختر الحالة الاجتماعية</option>
    </select>
    <span class="error-message" id="error-marital_status">يرجى اختيار الحالة الاجتماعية</span>
</div>


<div class="input-group conditional-field" id="wives_count_group">
    <label class="required">عدد الزوجات</label>
    <select name="wives_count" id="wives_count">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
    </select>
    <span class="error-message" id="error-wives_count">يرجى اختيار عدد الزوجات</span>
</div>
<input type="hidden" name="birth_date" id="birth_date" required>

<div class="input-group">
    <label class="required">نوع التقويم</label>
    <select id="calendar_type">
        <option value="gregorian">ميلادي</option>
        <option value="hijri">هجري</option>
    </select>
    <span class="error-message" id="error-calendar_type">يرجى اختيار نوع التقويم</span>
</div>

<div class="input-group">
    <label class="required">اليوم</label>
    <select id="birth_day"></select>
    <span class="error-message" id="error-birth_day">يرجى اختيار يوم الميلاد</span>
</div>

<div class="input-group">
    <label class="required">الشهر</label>
    <select id="birth_month"></select>
    <span class="error-message" id="error-birth_month">يرجى اختيار شهر الميلاد</span>
</div>

<div class="input-group">
    <label class="required">السنة</label>
    <select id="birth_year"></select>
    <span class="error-message" id="error-birth_year">يرجى اختيار سنة الميلاد</span>
</div>

<div class="input-group">
    <label>العمر</label>
    <input type="number" id="age_field" name="age" readonly placeholder="--">
</div>


        </div>
        <div class="actions">
            <button type="button" class="btn-next" onclick="nextStep(2)">التالي</button>
        </div>
    </div>


    <div class="section" id="step-2">
        <div class="section-title"><i class="fas fa-wallet"></i> بيانات التواصل والدخل</div>
        <div class="grid">

<div class="input-group">
    <label>رقم الجوال </label>
    <div style="display:flex; align-items:center;">
        <span style="padding:10px; background:#f3f3f3; border:1px solid #ccc; border-right:none;">
            +9665
        </span>
        <input
            type="text"
            id="phone_visible"
            placeholder="XXXXXXXX"
            maxlength="8"
            style="flex:1; border:1px solid #ccc; padding:10px;"
            readonly
        >
    </div>
    <input type="hidden" name="phone" id="phone">
    <span class="error-message" id="error-phone">
        أدخل 8 أرقام بعد 05
    </span>
</div>

<div class="input-group">
    <label class="required">رقم جوال إضافي</label>
    <div style="display:flex; align-items:center;">
        <span style="padding:10px; background:#f3f3f3; border:1px solid #ccc; border-right:none;">
            +9665
        </span>
<input
    type="text"
    id="secondary_phone_visible"
    placeholder="XXXXXXXX"
    maxlength="8"
    style="flex:1; border:1px solid #ccc; padding:10px;"
>
    </div>
    <input type="hidden" name="secondary_phone" id="secondary_phone">
    <span class="error-message" id="error-secondary_phone">
        أدخل 8 أرقام بعد 05 أو اتركها فارغة
    </span>
</div>



<div class="input-group">
    <label class="required">عدد أفراد الأسرة</label>
    <select name="family_members" id="family_members" required>
        <option value="">اختر عدد الأفراد</option>
        @for($i = 1; $i <= 30; $i++)
            <option value="{{ $i }}">{{ $i }}</option>
        @endfor
    </select>
    <span class="error-message" id="error-family_members">يرجى اختيار عدد أفراد الأسرة</span>
</div>

<div class="input-group">
    <label class="required">الحي</label>
    <select name="city" id="city" required>
        <option value="">اختر الحي</option>
        <option>أبو موسى الأشعري</option>
        <option>الصناعية</option>
        <option>الربيع</option>
        <option>الفيحاء</option>
        <option>الباطن</option>
        <option>فليج</option>
        <option>الروضة</option>
        <option>البلدية</option>
        <option>العزيزية</option>
        <option>المصيف</option>
        <option>المروج</option>
        <option>الصفاء</option>
        <option>المحمدية</option>
        <option>الحزام الذهبي</option>
        <option>الواحة</option>
        <option>الخالدية</option>
        <option>الفيصلية</option>
        <option>الربوة</option>
        <option>السليمانية</option>
        <option>النزهة</option>
        <option>التلال</option>
        <option>النهضة</option>
        <option>الرابية</option>
        <option>النايفية</option>
        <option>الرائد</option>
        <option>النخيل</option>
        <option>الوادي</option>
        <option>الريان</option>
        <option>الإسكان</option>
        <option>المنار</option>
        <option>قرطبة</option>
        <option>الورود</option>
        <option>اليرموك</option>
        <option>غرناطة</option>
        <option>الجامعة</option>
        <option>الشفاء</option>
    </select>
    <span class="error-message" id="error-city">يرجى اختيار الحي</span>
</div>


<div class="input-group">
    <label class="required">نوع السكن</label>
    <select name="housing_type" id="housing_type" required onchange="toggleHousingRent()">
        <option value="">اختر نوع السكن</option>
        @foreach(App\Enums\Beneficiary\HousingTypeEnum::cases() as $case)
            <option value="{{ $case->value }}">{{ $case->label() }}</option>
        @endforeach
    </select>
    <span class="error-message" id="error-housing_type">يرجى اختيار نوع السكن</span>
</div>

<div class="input-group" id="rent_amount_group" style="display:none;">
    <label class="required">قيمة الإيجار الشهري</label>
    <input
        name="rent_amount"
        id="rent_amount"
        type="number"
        min="1"
        step="0.01"
        placeholder="0.00"
    >
    <span class="error-message" id="error-rent_amount">
        يجب إدخال قيمة إيجار أكبر من صفر
    </span>
</div>


            <div class="input-group">
                <label class="required">العنوان الوطني</label>
                <input name="national_address" id="national_address" required placeholder="RNXXXXXXX">
                <span class="error-message" id="error-national_address">يرجى إدخال العنوان الوطني الصحيح</span>
            </div>

                 <div class="input-group">
                <label class="required">المهنة</label>
                <select name="job" id="job">
                    @foreach(App\Enums\Beneficiary\JobEnum::cases() as $case)
                        <option value="{{ $case->value }}">{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>


            <div class="input-group">
                <label class="required">إجمالي الدخل الشهري</label>
                <input name="salary" id="salary" type="number" step="0.01" placeholder="0.00" required>
                <span class="error-message" id="error-salary">يرجى تحديد الدخل الشهري (أدخل 0 إذا لم يوجد)</span>
            </div>

            <div class="input-group">
    <label class="required">الضمان الاجتماعي</label>
    <input name="social_security" id="social_security" type="number" step="0.01" placeholder="00" value="">
    <span class="error-message" id="error-social_security">يرجى إدخال المبلغ (0 إذا لا يوجد)</span>
</div>

<div class="input-group">
    <label>حساب المواطن</label>
    <input name="citizen_account" id="citizen_account" type="number" step="0.01" placeholder="00" value="0">
    <span class="error-message" id="error-citizen_account">أدخل مبلغ صحيح</span>
</div>

<div class="input-group">
    <label>إجمالي دخل التابعين</label>
    <input name="dependents_income" id="dependents_income" type="number" step="0.01" placeholder="00" value="0">
    <span class="error-message" id="error-dependents_income">أدخل مبلغ صحيح</span>
</div>


<div class="input-group">
    <label>نوع المساعدة</label>
    <input type="text" value="مساعدة سلة رمضانية" readonly class="form-control">
    <input type="hidden" name="request_type" value="{{ App\Enums\Beneficiary\RequestTypeEnum::FOOD_BASKET_RAMADAN->value }}">
</div>


        </div>

        <div class="actions">
            <button type="button" class="btn-prev" onclick="nextStep(1)">السابق</button>
            <button type="button" class="btn-next" onclick="nextStep(3)">التالي</button>
        </div>
    </div>

    <div class="section" id="step-3">
        <div class="section-title"><i class="fas fa-paperclip"></i> المرفقات المطلوبة</div>
        <div class="grid" id="file-grid">

            <div class="file-upload-wrapper">
                <i class="fas fa-id-card"></i><p>بطاقة الهوية/الإقامة</p>
                <input type="file" name="attachments[IdentityCard][]">
                <span class="file-error">هذا المرفق مطلوب</span>
            </div>
            <div class="file-upload-wrapper">
                <i class="fas fa-users"></i><p>كرت العائلة</p>
                <input type="file" name="attachments[FamilyCard][]">
                <span class="file-error">هذا المرفق مطلوب</span>
            </div>

                        <div class="file-upload-wrapper">
                <i class="fas fa-users"></i><p>مشهد التأمين</p>
                <input type="file" name="attachments[InsurancesCard][]">
                <span class="file-error">هذا المرفق مطلوب</span>
            </div>

<div class="file-upload-wrapper conditional-file" id="file_employment" style="display:none;">
        <i class="fas fa-briefcase"></i><p>تعريف بالراتب</p>
        <input type="file" name="attachments[EmploymentCertificate][]">
        <span class="file-error">هذا المرفق مطلوب</span>
    </div>



            <div class="file-upload-wrapper">
                <i class="fas fa-map-marked-alt"></i><p>العنوان الوطني</p>
                <input type="file" name="attachments[NationalAddress][]">
                <span class="file-error">هذا المرفق مطلوب</span>
            </div>

            <div class="file-upload-wrapper conditional-file" id="file_rent">
                <i class="fas fa-file-contract"></i><p>عقد الإيجار</p>
                <input type="file" name="attachments[RentContract][]">
                <span class="file-error">هذا المرفق مطلوب</span>
            </div>

            <div class="file-upload-wrapper conditional-file" id="file_ownership" style="display:none;">
    <i class="fas fa-file-signature"></i>
    <p>صك ملكية المنزل</p>
    <input type="file" name="attachments[OwnershipDeed][]">
    <span class="file-error">هذا المرفق مطلوب</span>
</div>


<div class="file-upload-wrapper conditional-file" id="file_social" style="display:none;">
        <i class="fas fa-hand-holding-heart"></i><p>مشهد الضمان</p>
        <input type="file" name="attachments[SocialSecurity][]">
        <span class="file-error">هذا المرفق مطلوب</span>
    </div>


<div class="file-upload-wrapper conditional-file" id="file_no_income" style="display:none;">
    <i class="fas fa-file-alt"></i>
    <p>إثبات عدم وجود ضمان</p>
    <input type="file" name="attachments[NoIncome][]">
    <span class="file-error">هذا المرفق مطلوب</span>
</div>


    <div class="file-upload-wrapper conditional-file" id="file_pension" style="display:none;">
        <i class="fas fa-user-clock"></i><p>مشهد التقاعد</p>
        <input type="file" name="attachments[PensionCertificate][]">
        <span class="file-error">هذا المرفق مطلوب</span>
    </div>

<div class="file-upload-wrapper conditional-file" id="file_divorce" style="display:none;">
        <i class="fas fa-file-signature"></i><p>صك الطلاق</p>
        <input type="file" name="attachments[DivorceDocs][]">
        <span class="file-error">هذا المرفق مطلوب</span>
    </div>

 <div class="file-upload-wrapper conditional-file" id="file_support" style="display:none;">
    <i class="fas fa-file-alt"></i><p>صك إعالة</p>
    <input type="file" name="attachments[SupportDeed][]">
    <span class="file-error">هذا المرفق مطلوب</span>
</div>


<div class="file-upload-wrapper conditional-file" id="file_widow" style="display:none;">
        <i class="fas fa-monument"></i><p>صك الترمل / الوفاة</p>
        <input type="file" name="attachments[WidowDocs][]">
        <span class="file-error">هذا المرفق مطلوب</span>
    </div>

    <div class="file-upload-wrapper conditional-file" id="file_inheritance" style="display:none;">
    <i class="fas fa-file-alt"></i>
    <p>صك حصر الورثة</p>
    <input type="file" name="attachments[InheritanceDocs][]">
    <span class="file-error">هذا المرفق مطلوب</span>
</div>


    <div class="file-upload-wrapper conditional-file" id="file_abandoned" style="display:none;">
        <i class="fas fa-door-closed"></i><p>صك الهجر</p>
        <input type="file" name="attachments[AbandonmentDocs][]">
        <span class="file-error">هذا المرفق مطلوب</span>
    </div>

            <div class="file-upload-wrapper conditional-file" id="file_prisoner" style="display:none;">
            <i class="fas fa-gavel"></i><p>إثبات أسرة السجين</p>
            <input type="file" name="attachments[PrisonerFamilyDocs][]">
            <span class="file-error">هذا المرفق مطلوب</span>
        </div>

        <div class="file-upload-wrapper conditional-file" id="file_disabled" style="display:none;">
            <i class="fas fa-wheelchair"></i><p>إثبات الإعاقة</p>
            <input type="file" name="attachments[DisabledFamilyDocs][]">
            <span class="file-error">هذا المرفق مطلوب</span>
        </div>

                <div class="file-upload-wrapper conditional-file" id="file_siblings" style="display:none;">
            <i class="fas fa-users"></i><p>إثبات جمع الإخوة</p>
            <input type="file" name="attachments[SiblingsDocs][]">
            <span class="file-error">هذا المرفق مطلوب</span>
        </div>

        <div class="actions">
            <button type="button" class="btn-prev" onclick="nextStep(2)">السابق</button>
            <button type="submit" class="btn-submit">إرسال الطلب</button>
        </div>
    </div>
</form>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment-hijri@2.1.2/moment-hijri.js"></script>
<script>
    function nextStep(step) {
        document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
        document.querySelectorAll('.step-item').forEach(s => s.classList.remove('active'));

        document.getElementById('step-' + step).classList.add('active');
        for(let i=1; i<=step; i++) {
            document.getElementById('s' + i).classList.add('active');
        }
        window.scrollTo({top: 0, behavior: 'smooth'});
    }

    // وظيفة التحكم في حقل الإيجار
function toggleHousingRent() {

    const housingType = document.getElementById('housing_type').value;
    const rentField = document.getElementById('rent_amount_group');
    const rentInput = document.getElementById('rent_amount');
    const rentFile = document.getElementById('file_rent');
    const ownershipFile = document.getElementById('file_ownership');

    // إعادة ضبط
    rentField.style.display = 'none';
    rentFile.style.display = 'none';
    ownershipFile.style.display = 'none';

    rentInput.removeAttribute('required');
    rentInput.value = '';

    // إذا إيجار
    if (housingType === 'rental') {

        rentField.style.display = 'block';
        rentFile.style.display = 'block';

        rentInput.setAttribute('required', true);
        rentInput.setAttribute('min', '1');
    }

    // إذا يملك
    if (housingType === 'owned') {
        ownershipFile.style.display = 'block';
    }
}


document.addEventListener('DOMContentLoaded', function () {

function updateMaritalStatusOptions() {

    const gender = document.getElementById('gender').value;
    const maritalSelect = document.getElementById('marital_status');

    maritalSelect.innerHTML = '<option value="">اختر الحالة الاجتماعية</option>';

    let options = [];

    if (gender === 'male') {

        options = [
            {value:'single', text:'أعزب'},
            {value:'married', text:'زوج مواطنة'},
            {value:'divorced', text:'مطلق'},
            {value:'head_of_family', text:'رب أسرة'}
        ];

    } else {

        options = [
            {value:'divorced', text:'مطلقة'},
            {value:'widowed', text:'أرملة'},
            {value:'married', text:'زوجة أجنبي'},
            {value:'prisoner_family', text:'أسرة سجين'},
            {value:'absent_family', text:'أسرة متغيب'},
            {value:'abandoned', text:'مهجورة / معلقة'},
            {value:'disabled_family', text:'أسرة معاق'},
            {value:'siblings_combined', text:'جمع الإخوة'}
        ];
    }

    options.forEach(opt => {
        const option = document.createElement('option');
        option.value = opt.value;
        option.textContent = opt.text;
        maritalSelect.appendChild(option);
    });

    // تشغيل حدث التغيير يدوياً
    maritalSelect.dispatchEvent(new Event('change'));
}


    document.getElementById('gender').addEventListener('change', function() {
        updateMaritalStatusOptions();
        toggleConditionalFiles();
    });

    updateMaritalStatusOptions();

document.getElementById('marital_status')
    .addEventListener('change', toggleConditionalFiles);

});



function toggleConditionalFiles() {
    const maritalStatus = document.getElementById('marital_status').value;
    const job = document.getElementById('job').value;
     const gender = document.getElementById('gender').value;
    const socialSecurityAmount = parseFloat(document.getElementById('social_security').value) || 0;

    // 1. إخفاء كل الحقول الشرطية وإزالة required
    [
        'file_divorce',
        'file_support',
        'file_widow',
        'file_inheritance',
        'file_abandoned',
        'file_prisoner',
        'file_disabled',
        'file_siblings',
        'file_no_income',
        'file_employment',
        'file_pension',
        'file_social'
    ].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.style.display = 'none';
            const input = el.querySelector('input');
            if (input)
             input.removeAttribute('required');
             input.value = '';
        }
    });

    // 2. إظهار المرفق المناسب حسب الحالة الجديدة وجعلها required
    switch (maritalStatus) {
        case 'divorced':
            const fileDivorce = document.getElementById('file_divorce');
            const fileSupport = document.getElementById('file_support');

            fileDivorce.style.display = 'block';
            fileDivorce.querySelector('input').setAttribute('required', true);

            if (gender === 'female') {
                fileSupport.style.display = 'block';
                fileSupport.querySelector('input').setAttribute('required', true);
            }
            break;


        case 'widowed':
            const fileWidow = document.getElementById('file_widow');
            const fileInheritance = document.getElementById('file_inheritance');

            fileWidow.style.display = 'block';
            fileInheritance.style.display = 'block';

            fileWidow.querySelector('input').setAttribute('required', true);
            fileInheritance.querySelector('input').setAttribute('required', true);
            break;

        case 'prisoner_family':
            const filePrisoner = document.getElementById('file_prisoner');
            filePrisoner.style.display = 'block';
            filePrisoner.querySelector('input').setAttribute('required', true);
            break;

        case 'disabled_family':
            const fileDisabled = document.getElementById('file_disabled');
            fileDisabled.style.display = 'block';
            fileDisabled.querySelector('input').setAttribute('required', true);
            break;

        case 'siblings_combined':
            const fileSiblings = document.getElementById('file_siblings');
            fileSiblings.style.display = 'block';
            fileSiblings.querySelector('input').setAttribute('required', true);
            break;

        case 'abandoned':
            const fileAbandoned = document.getElementById('file_abandoned');
            fileAbandoned.style.display = 'block';
            fileAbandoned.querySelector('input').setAttribute('required', true);
            break;
    }

const birthdayDay = document.getElementById('birth_day');
const birthdayMonth = document.getElementById('birth_month');
const birthdayYear = document.getElementById('birth_year');

if (birthdayDay) birthdayDay.setAttribute('required', true);
if (birthdayMonth) birthdayMonth.setAttribute('required', true);
if (birthdayYear) birthdayYear.setAttribute('required', true);


    // 3. التحكم بمرفقات المهنة
    const fileEmployment = document.getElementById('file_employment');
    const filePension = document.getElementById('file_pension');

    if (job === 'employee' || job === 'private_employee') {
        fileEmployment.style.display = 'block';
        fileEmployment.querySelector('input').setAttribute('required', true);
    }

    if (job === 'retired') {
        filePension.style.display = 'block';
        filePension.querySelector('input').setAttribute('required', true);
    }

    // 4. التحكم بمرفق الضمان وإثبات عدم وجود دخل
    const fileSocial = document.getElementById('file_social');
    const fileNoIncome = document.getElementById('file_no_income');

    if (socialSecurityAmount > 0) {
        fileSocial.style.display = 'block';
        fileSocial.querySelector('input').setAttribute('required', true);
        fileNoIncome.style.display = 'none';
        fileNoIncome.querySelector('input').removeAttribute('required');
    } else {
        fileSocial.style.display = 'none';
        fileSocial.querySelector('input').removeAttribute('required');
        fileNoIncome.style.display = 'block';
        fileNoIncome.querySelector('input').setAttribute('required', true);
    }

    // 5. التحكم في حقل عدد الزوجات
    const wivesGroup = document.getElementById('wives_count_group');
    const wivesInput = document.getElementById('wives_count');

    if (wivesGroup) {
        const gender = document.getElementById('gender').value;
        if (gender === 'male' && (maritalStatus === 'married' || maritalStatus === 'head_of_family')) {
            wivesGroup.style.display = 'block';
            if (wivesInput) wivesInput.setAttribute('required', true);
        } else {
            wivesGroup.style.display = 'none';
            if (wivesInput) wivesInput.removeAttribute('required');
        }
    }
}



    document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('job').addEventListener('change', toggleConditionalFiles);
    document.getElementById('social_security').addEventListener('input', toggleConditionalFiles);
    document.getElementById('marital_status').addEventListener('change', toggleConditionalFiles);

    // تشغيلها مرة عند تحميل الصفحة
    toggleConditionalFiles();
});

    window.onload = function() {
        toggleHousingRent();
        toggleConditionalFiles();

    };

    document.addEventListener('DOMContentLoaded', function() {
    const validators = {
        national_id: {
           regex: /^\d{10}$/,
            errorId: 'error-national_id'
        },
        phone: {
           regex: /^\d{10}$/,
            errorId: 'error-phone'
        },
        full_name: {
            regex: /^[\u0600-\u06FF\s]{10,}$/,
            errorId: 'error-full_name'
        }
    };

    // وظيفة التحقق
    function validateField(input, config) {
        const errorMessage = document.getElementById(config.errorId);
        if (!config.regex.test(input.value)) {
            input.classList.add('invalid');
            if (errorMessage) errorMessage.style.display = 'block';
            return false;
        } else {
            input.classList.remove('invalid');
            if (errorMessage) errorMessage.style.display = 'none';
            return true;
        }
    }

    // ربط الحقول بالأحداث
    Object.keys(validators).forEach(fieldName => {
        const input = document.getElementsByName(fieldName)[0];
        if (input) {
            input.addEventListener('input', function() {
                validateField(this, validators[fieldName]);
            });
        }
    });

const originalNextStep = window.nextStep;

window.nextStep = function(step) {

    const currentSection = document.querySelector('.section.active');
    const requiredFields = currentSection.querySelectorAll('[required]');
    let isValid = true;
    let firstInvalidField = null;

    requiredFields.forEach(field => {

        let value = field.value.trim();
        let errorElement = document.getElementById('error-' + field.name.replace('[]',''));

        if (!value) {
            field.classList.add('invalid');
            if (errorElement) errorElement.style.display = 'block';
            isValid = false;

            if (!firstInvalidField) firstInvalidField = field;
            return;
        }

        if (field.name === 'rent_amount') {

    if (parseFloat(value) <= 0) {

        field.classList.add('invalid');
        document.getElementById('error-rent_amount').style.display = 'block';
        isValid = false;

        if (!firstInvalidField) firstInvalidField = field;
        return;
    }
}


        if (field.name === 'national_id' && !/^\d{10}$/.test(value)) {
            field.classList.add('invalid');
            errorElement.style.display = 'block';
            isValid = false;
            if (!firstInvalidField) firstInvalidField = field;
            return;
        }

        if (field.name === 'phone' && !/^9665\d{8}$/.test(value)) {
            document.getElementById('phone_visible').classList.add('invalid');
            errorElement.style.display = 'block';
            isValid = false;
            if (!firstInvalidField) firstInvalidField = document.getElementById('phone_visible');
            return;
        }

        // إذا
        field.classList.remove('invalid');
        if (errorElement) errorElement.style.display = 'none';
    });

    if (!isValid) {

        firstInvalidField.scrollIntoView({behavior:'smooth', block:'center'});
        firstInvalidField.focus();

        return;
    }

    originalNextStep(step);
};

});

document.addEventListener('DOMContentLoaded', function() {

    const otpPhone = "{{ session('otp_phone', '') }}";

    if(otpPhone) {
        // إزالة بادئة 9665 للعرض فقط
        const visible = otpPhone.slice(4);
        document.getElementById('phone_visible').value = visible;
        document.getElementById('phone').value = otpPhone;
    }

    // التحقق من الرقم الثانوي
const secondaryHidden = document.getElementById('secondary_phone');
const secondaryVisible = document.getElementById('secondary_phone_visible');
let secValue = secondaryVisible.value.replace(/\D/g, '').substring(0, 8);
secondaryVisible.value = secValue;
secondaryHidden.value = secValue.length === 8 ? '9665' + secValue : '';


secondaryVisible.addEventListener('input', function() {
    let secValue = this.value.replace(/\D/g, '').substring(0, 8);
    this.value = secValue;
    secondaryHidden.value = secValue ? '9665' + secValue : '';
});


if(secValue && !/^9665\d{8}$/.test(secondaryHidden.value)) {
    secondaryVisible.classList.add('invalid');
    document.getElementById('error-secondary_phone').style.display = 'block';
    isValid = false;
    if(!firstInvalid) firstInvalid = secondaryVisible;
} else {
    secondaryVisible.classList.remove('invalid');
    document.getElementById('error-secondary_phone').style.display = 'none';
}


});

document.addEventListener('DOMContentLoaded', function () {

    const daySelect = document.getElementById('birth_day');
    const monthSelect = document.getElementById('birth_month');
    const yearSelect = document.getElementById('birth_year');
    const calendarType = document.getElementById('calendar_type');
    const birthDateInput = document.getElementById('birth_date');
    const ageField = document.getElementById('age_field');

    const gregorianMonths = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];
    const hijriMonths = ['محرم','صفر','ربيع الأول','ربيع الثاني','جمادى الأولى','جمادى الآخرة','رجب','شعبان','رمضان','شوال','ذو القعدة','ذو الحجة'];

    function populateSelect(select, optionsArray, placeholder) {
        select.innerHTML = `<option value="">${placeholder}</option>`;
        optionsArray.forEach((text, i) => {
            const opt = document.createElement('option');
            opt.value = i + 1;
            opt.textContent = text;
            select.appendChild(opt);
        });
    }

    function populateDays() {
        daySelect.innerHTML = '<option value="">اختر اليوم</option>';
        for (let d = 1; d <= 31; d++) {
            const opt = document.createElement('option');
            opt.value = d;
            opt.textContent = d;
            daySelect.appendChild(opt);
        }
    }

    function populateMonths() {
        const months = calendarType.value === 'hijri' ? hijriMonths : gregorianMonths;
        populateSelect(monthSelect, months, 'اختر الشهر');
    }

    function populateYears() {
        const currentYear = calendarType.value === 'hijri' ? moment().iYear() : moment().year();
        yearSelect.innerHTML = '<option value="">اختر السنة</option>';
        for (let y = currentYear; y >= currentYear - 120; y--) {
            const opt = document.createElement('option');
            opt.value = y;
            opt.textContent = y;
            yearSelect.appendChild(opt);
        }
    }

    function updateBirthDateAndAge() {
const day = parseInt(daySelect.value);
    const month = parseInt(monthSelect.value);
    const year = parseInt(yearSelect.value);

    const errorDay = document.getElementById('error-birth_day');
    const errorMonth = document.getElementById('error-birth_month');
    const errorYear = document.getElementById('error-birth_year');
    const errorCalendar = document.getElementById('error-calendar_type');

    let valid = true;

    if (!day) {
        daySelect.classList.add('invalid');
        errorDay.style.display = 'block';
        valid = false;
    } else {
        daySelect.classList.remove('invalid');
        errorDay.style.display = 'none';
    }

    if (!month) {
        monthSelect.classList.add('invalid');
        errorMonth.style.display = 'block';
        valid = false;
    } else {
        monthSelect.classList.remove('invalid');
        errorMonth.style.display = 'none';
    }

    if (!year) {
        yearSelect.classList.add('invalid');
        errorYear.style.display = 'block';
        valid = false;
    } else {
        yearSelect.classList.remove('invalid');
        errorYear.style.display = 'none';
    }

    if (!calendarType.value) {
        calendarType.classList.add('invalid');
        errorCalendar.style.display = 'block';
        valid = false;
    } else {
        calendarType.classList.remove('invalid');
        errorCalendar.style.display = 'none';
    }

    if (!valid) {
        birthDateInput.value = '';
        ageField.value = '';
        return false;
    }

    // تحويل التاريخ لل hidden
    let birthDateFormatted;
    if (calendarType.value === 'hijri') {
        birthDateFormatted = moment(`${year}-${month}-${day}`, "iYYYY-iM-iD").format('YYYY-MM-DD');
    } else {
        birthDateFormatted = moment(`${year}-${month}-${day}`, "YYYY-M-D").format('YYYY-MM-DD');
    }
    birthDateInput.value = birthDateFormatted;

    // حساب العمر إذا ميلادي
let birthMoment;

if (calendarType.value === 'hijri') {
    birthMoment = moment(`${year}-${month}-${day}`, "iYYYY-iM-iD").format('YYYY-MM-DD');
    birthMoment = moment(birthMoment, 'YYYY-MM-DD');
} else {
    birthMoment = moment(`${year}-${month}-${day}`, "YYYY-M-D");
}

const age = moment().diff(birthMoment, 'years');
ageField.value = age >= 0 ? age : '';


    return true;
    }

    function updateAll() {
        populateDays();
        populateMonths();
        populateYears();
        daySelect.value = '';
        monthSelect.value = '';
        yearSelect.value = '';
        birthDateInput.value = '';
        ageField.value = '';
    }

    updateAll();

    calendarType.addEventListener('change', updateAll);
    [daySelect, monthSelect, yearSelect].forEach(el => el.addEventListener('change', updateBirthDateAndAge));


});
document.addEventListener('DOMContentLoaded', function () {

    const form = document.querySelector('form');
    if (!form) return;

form.addEventListener('submit', function(e) {

    let isValid = true;
    let firstInvalid = null;

    // التحقق من الرقم الأساسي
    const phoneHidden = document.getElementById('phone');
    if(!/^9665\d{8}$/.test(phoneHidden.value)) {
        document.getElementById('phone_visible').classList.add('invalid');
        document.getElementById('error-phone').style.display = 'block';
        isValid = false;
        firstInvalid = document.getElementById('phone_visible');
    } else {
        document.getElementById('phone_visible').classList.remove('invalid');
        document.getElementById('error-phone').style.display = 'none';
    }

    // التحقق من الرقم الإضافي (اختياري)
    const secondaryHidden = document.getElementById('secondary_phone');
    const secondaryVisible = document.getElementById('secondary_phone_visible');
    if(secondaryHidden.value && !/^9665\d{8}$/.test(secondaryHidden.value)) {
        secondaryVisible.classList.add('invalid');
        document.getElementById('error-secondary_phone').style.display = 'block';
        isValid = false;
        if(!firstInvalid) firstInvalid = secondaryVisible;
    } else {
        secondaryVisible.classList.remove('invalid');
        document.getElementById('error-secondary_phone').style.display = 'none';
    }

    // باقي التحقق من المرفقات (كما لديك الآن)
    const alwaysRequired = ['IdentityCard', 'FamilyCard', 'NationalAddress','InsurancesCard'];
    alwaysRequired.forEach(name => {
        const input = document.querySelector(`input[name="attachments[${name}][]"]`);
        const wrapper = input.closest('.file-upload-wrapper');
        const error = wrapper.querySelector('.file-error');

        if(!input.files.length){
            wrapper.classList.add('invalid');
            error.style.display = 'block';
            isValid = false;
            if(!firstInvalid) firstInvalid = wrapper;
        } else {
            wrapper.classList.remove('invalid');
            error.style.display = 'none';
        }
    });

    document.querySelectorAll('.conditional-file').forEach(wrapper => {
        if(wrapper.style.display !== 'none'){
            const input = wrapper.querySelector('input[type="file"]');
            const error = wrapper.querySelector('.file-error');

            if(!input.files.length){
                wrapper.classList.add('invalid');
                error.style.display = 'block';
                isValid = false;
                if(!firstInvalid) firstInvalid = wrapper;
            } else {
                wrapper.classList.remove('invalid');
                error.style.display = 'none';
            }
        }
    });

    // التحقق من السكن: عقد الإيجار أو صك الملكية
const housingType = document.getElementById('housing_type').value;

if(housingType === 'rental' || housingType === 'إيجار'){
    const rentInput = document.querySelector('input[name="attachments[RentContract][]"]');
    if(!rentInput.files.length){
        const wrapper = document.getElementById('file_rent');
        wrapper.classList.add('invalid');
        wrapper.querySelector('.file-error').style.display = 'block';
        isValid = false;
        if(!firstInvalid) firstInvalid = wrapper;
    }
}

if(housingType === 'owned' || housingType === 'يملك'){
    const ownInput = document.querySelector('input[name="attachments[OwnershipDeed][]"]');
    if(!ownInput.files.length){
        const wrapper = document.getElementById('file_ownership');
        wrapper.classList.add('invalid');
        wrapper.querySelector('.file-error').style.display = 'block';
        isValid = false;
        if(!firstInvalid) firstInvalid = wrapper;
    }
}


    if(!isValid){
        e.preventDefault();
        if(firstInvalid.scrollIntoView) firstInvalid.scrollIntoView({behavior:'smooth', block:'center'});
    }
});

});

</script>

<script>
window.addEventListener('scroll', function () {
    const header = document.querySelector('header');
    if (window.scrollY > 60) {
        header.classList.add('shrink');
    } else {
        header.classList.remove('shrink');
    }
});

const starsCount = 15;

const header = document.querySelector('header');

for (let i = 0; i < starsCount; i++) {
    const star = document.createElement('span');
    star.classList.add('star');
    star.textContent = '✦';

    const size = Math.floor(Math.random() * 9) + 8;
    star.style.fontSize = size + 'px';

    star.style.top = Math.floor(Math.random() * 70) + 5 + '%';
    star.style.left = Math.floor(Math.random() * 90) + 5 + '%';

    const delay = Math.random() * 3;
    star.style.animationDelay = delay + 's';

    header.appendChild(star);
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const visibleInput = document.getElementById('phone_visible');
    const hiddenInput = document.getElementById('phone');

    visibleInput.addEventListener('input', function () {

        let value = this.value.replace(/\D/g, '');

        if (value.startsWith('0')) {
            value = value.substring(1);
        }

        value = value.substring(0, 8);
        this.value = value;

        hiddenInput.value = '9665' + value;
    });

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const nationalities = [
        "أفغانستان","ألبانيا","الجزائر","أندورا","أنغولا",
        "الأرجنتين","أرمينيا","أستراليا","النمسا","أذربيجان",
        "البحرين","بنغلاديش","بلجيكا","البرازيل","بلغاريا",
        "كندا","الصين","كولومبيا","كرواتيا","قبائل نازحة","قبرص",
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

    const select = document.getElementById("nationality");

    nationalities.sort().forEach(function (country) {
        let option = document.createElement("option");
        option.value = country;
        option.textContent = country;
        select.appendChild(option);
    });

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const allowedTypes = [
        'application/pdf',
        'image/jpeg',
        'image/jpg',
        'image/png'
    ];

    const maxSize = 500 * 1024; // 500KB

    document.querySelectorAll('input[type="file"]').forEach(input => {

        input.addEventListener('change', function () {

            const file = this.files[0];
            const wrapper = this.closest('.file-upload-wrapper');
            const errorSpan = wrapper.querySelector('.file-error');

            // تنظيف الحالة السابقة
            wrapper.classList.remove('invalid');
            errorSpan.style.display = 'none';

            if (!file) return;

            if (!allowedTypes.includes(file.type)) {

                wrapper.classList.add('invalid');
                this.value = '';

                errorSpan.innerHTML =
                    '<i class="fas fa-exclamation-circle"></i> نوع الملف غير مسموح.<br>ارفق صورة أو ملف pdf';

                errorSpan.style.display = 'block';
                return;
            }
            if (file.size > maxSize) {

                wrapper.classList.add('invalid');
                this.value = '';

                errorSpan.innerHTML =
                    '<i class="fas fa-exclamation-circle"></i> حجم الملف كبير جداً.<br>الحد الأقصى 500KB';

                errorSpan.style.display = 'block';
                return;
            }

        });

    });

});
</script>
</body>
</html>
