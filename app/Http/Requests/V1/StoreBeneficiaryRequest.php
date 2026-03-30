<?php

namespace App\Http\Requests\V1;

use Illuminate\Validation\Rule;
use App\Enums\Beneficiary\JobEnum;
use App\Enums\Beneficiary\GenderEnum;
use App\Enums\Beneficiary\HousingTypeEnum;
use App\Enums\Beneficiary\RequestTypeEnum;
use App\Enums\Beneficiary\HealthStatusEnum;
use App\Enums\Beneficiary\IdentityTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\Beneficiary\MaritalStatusEnum;

class StoreBeneficiaryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
   public function rules(): array
{
    return [

        'full_name' => ['required', 'string', 'max:255'],
        'national_id' => ['required','unique:beneficiaries,national_id', 'digits:10'],
        'nationality' => ['required', 'string'],
        'birth_date' => ['required', 'date'],
        'age' => ['nullable', 'integer', 'min:0'],

        'identity_type' => ['required', Rule::in(IdentityTypeEnum::values())],
        'gender' => ['required', Rule::in(GenderEnum::values())],

         'marital_status' => ['required', Rule::in(MaritalStatusEnum::values())],


        'job' => ['nullable', Rule::in(JobEnum::values())],

       'phone' => ['required', 'regex:/^9665\d{8}$/'],
        'secondary_phone' => ['nullable', 'regex:/^9665\d{8}$/'],
        'city' => ['required', 'string'],
        'national_address' => ['required', 'string'],

        'salary' => ['nullable', 'numeric', 'min:0'],
        'social_security' => ['nullable', 'numeric', 'min:0'],
        'retirement' => ['nullable', 'numeric', 'min:0'],
        'citizen_account' => ['nullable', 'numeric', 'min:0'],
        'dependents_income' => ['nullable', 'numeric', 'min:0'],
        'other_income' => ['nullable', 'numeric', 'min:0'],

        'request_type' => ['required', Rule::in(RequestTypeEnum::values())],
        'health_status' => ['required', Rule::in(HealthStatusEnum::values())],
        'housing_type' => ['required', Rule::in(HousingTypeEnum::values())],

        'rent_amount' => [
    Rule::requiredIf(fn () => in_array($this->housing_type, ['rental', 'إيجار'])),
    'nullable',
    'numeric',
    'gt:0'
],

        'family_members' => ['required', 'integer', 'min:1'],
        'wives_count' => ['nullable', 'integer', 'min:1', 'max:4'],


        // ======================
        // المرفقات
        // ======================

      'attachments' => ['nullable', 'array'],
        'attachments.*' => ['nullable', 'array'],
        'attachments.*.*' => ['file', 'mimes:pdf,jpeg,jpg,png', 'max:500'],

        // مرفقات أساسية
        'attachments.IdentityCard' => ['required', 'array', 'min:1'],
        'attachments.FamilyCard'   => ['required', 'array', 'min:1'],
        'attachments.NationalAddress' => ['required', 'array', 'min:1'],

        // مرفق السكن
       // عقد الإيجار (عند اختيار إيجار)
'attachments.RentContract' => [
    Rule::requiredIf(
        fn () => $this->housing_type === HousingTypeEnum::RENTAL->value
    ),
    'array'
],

// صك الملكية (عند اختيار يملك)
'attachments.OwnershipDeed' => [
    Rule::requiredIf(
        fn () => $this->housing_type === HousingTypeEnum::OWNED->value
    ),
    'array'
],

        // مرفقات الوظيفة والدخل
'attachments.EmploymentCertificate' => [
    Rule::requiredIf(
        fn () => in_array(
            $this->job,
            [
                JobEnum::EMPLOYEE->value,
                JobEnum::PRIVATE_EMPLOYEE->value
            ]
        )
    ),
    'array'
],

'attachments.PensionCertificate' => [
    Rule::requiredIf(
        fn () => $this->job === JobEnum::RETIRED->value
    ),
    'array'
],

'attachments.SocialSecurity' => [
    Rule::requiredIf(
        fn () => (float) $this->social_security > 0
    ),
    'array'
],

'attachments.DivorceDocs' => [
    Rule::requiredIf(
        fn () => $this->marital_status === MaritalStatusEnum::DIVORCED->value
    ),
    'array'
],

'attachments.SupportDeed' => [
    Rule::requiredIf(
        fn () =>
            $this->marital_status === MaritalStatusEnum::DIVORCED->value
            && $this->gender === 'female'
    ),
    'array'
],


'attachments.WidowDocs' => [
    Rule::requiredIf(
        fn () => $this->marital_status === MaritalStatusEnum::WIDOWED->value
    ),
    'array'
],
'attachments.AbandonmentDocs' => [
    Rule::requiredIf(
        fn () => $this->marital_status === MaritalStatusEnum::ABANDONED->value
    ),
    'array'
],

'attachments.NoIncome' => [
    Rule::requiredIf(
        fn () => (float) $this->social_security == 0
    ),
    'array'
],

'attachments.PrisonerFamilyDocs' => [
    Rule::requiredIf(
        fn () => $this->marital_status === MaritalStatusEnum::PRISONER_FAMILY->value
    ),
    'array'
],

'attachments.DisabledFamilyDocs' => [
    Rule::requiredIf(
        fn () => $this->marital_status === MaritalStatusEnum::DISABLED_FAMILY->value
    ),
    'array'
],

'attachments.SiblingsDocs' => [
    Rule::requiredIf(
        fn () => $this->marital_status === MaritalStatusEnum::SIBLINGS_COMBINED->value
    ),
    'array'
],


'attachments.InheritanceDocs' => [
    Rule::requiredIf(
        fn () => $this->marital_status === MaritalStatusEnum::WIDOWED->value
    ),
    'array'
],
    ];
}

    public function messages(): array
{
    return [
        'full_name.required' => 'الاسم الرباعي مطلوب',
        'full_name.max' => 'الاسم طويل جدًا',

        'national_id.required' => 'رقم الهوية مطلوب',
        'national_id.digits' => 'رقم الهوية يجب أن يكون 10 أرقام',
        'national_id.unique' => ' السجل المدني مستخدم بالفعل',

        'nationality.required' => 'الجنسية مطلوبة',

        'birth_date.date' => 'تاريخ الميلاد غير صحيح',
        'birth_date.required' => 'تاريخ الميلاد مطلوب',

        'age.integer' => 'العمر يجب أن يكون رقمًا',
        'age.min' => 'العمر لا يمكن أن يكون سالبًا',

        'identity_type.required' => 'نوع الهوية مطلوب',
        'identity_type.enum' => 'نوع الهوية غير صحيح',

        'rent_amount.required' => 'قيمة الإيجار مطلوبة عند اختيار سكن إيجار',
        'rent_amount.numeric' => 'قيمة الإيجار يجب أن تكون رقمًا',
        'rent_amount.min' => 'قيمة الإيجار يجب أن تكون أكبر من صفر',

        'gender.required' => 'الجنس مطلوب',
        'gender.enum' => 'قيمة الجنس غير صحيحة',

        'marital_status.required' => 'الحالة الاجتماعية مطلوبة',
        'marital_status.enum' => 'الحالة الاجتماعية غير صحيحة',

        'job.enum' => 'المهنة غير صحيحة',

        'phone.required' => 'رقم الجوال مطلوب',
        'phone.digits' => 'رقم الجوال يجب أن يكون 10 أرقام',

        'city.required' => 'الحي / المدينة مطلوبة',

        'national_address.required' => 'العنوان الوطني مطلوب',

        'salary.numeric' => 'الراتب يجب أن يكون رقمًا',
        'salary.min' => 'الراتب لا يمكن أن يكون سالبًا',

        'request_type.required' => 'نوع الطلب مطلوب',
        'request_type.enum' => 'نوع الطلب غير صحيح',

        'housing_type.required' => 'نوع السكن مطلوب',
        'housing_type.enum' => 'نوع السكن غير صحيح',

        'rent_amount.required' => 'قيمة الإيجار مطلوبة عند اختيار سكن إيجار',
        'rent_amount.numeric' => 'قيمة الإيجار يجب أن تكون رقمًا',
        'rent_amount.min' => 'قيمة الإيجار يجب أن تكون أكبر من صفر',

        'attachments.RentContract.required' => 'عقد الإيجار مطلوب عند اختيار السكن إيجار',
        'attachments.OwnershipDeed.required' => 'صك الملكية مطلوب عند اختيار السكن ملك',



        'family_members.required' => 'عدد أفراد الأسرة مطلوب',
        'family_members.integer' => 'عدد أفراد الأسرة يجب أن يكون رقمًا',
        'family_members.min' => 'عدد أفراد الأسرة يجب أن يكون 1 على الأقل',

        'wives_count.integer' => 'عدد الزوجات يجب أن يكون رقمًا',
        'wives_count.min' => 'عدد الزوجات لا يمكن أن يكون أقل من صفر',

        'attachment.mimes' => 'المرفق يجب أن يكون PDF أو صورة',
        'attachment.max' => 'حجم المرفق يجب ألا يتجاوز 500 كيلو بايت',
    ];
}

protected function prepareForValidation()
{
    $value = $this->input('social_security');

    if ($value === null || trim($value) === '') {
        $this->merge([
            'social_security' => null
        ]);
    }
}

}
