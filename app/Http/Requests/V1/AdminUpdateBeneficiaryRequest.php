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

class AdminUpdateBeneficiaryRequest extends FormRequest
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
        $id = $this->route('beneficiary')?->id;

        return [

            'full_name' => ['sometimes', 'required', 'string', 'max:255'],
           'national_id' => ['sometimes', 'digits:10'],
            'nationality' => ['sometimes', 'required', 'string'],
            'birth_date' => ['sometimes', 'nullable', 'date'],
            'age' => ['sometimes', 'nullable', 'integer', 'min:0'],

            'identity_type' => ['sometimes', 'required', Rule::in(IdentityTypeEnum::values())],
            'gender' => ['sometimes', 'required', Rule::in(GenderEnum::values())],

            'marital_status' => ['sometimes', Rule::in(MaritalStatusEnum::values())],

            'job' => ['sometimes', 'nullable', Rule::in(JobEnum::values())],

            'phone' => ['sometimes', 'required', 'regex:/^9665\d{8}$/'],
            'city' => ['sometimes', 'required', 'string'],
            'national_address' => ['sometimes', 'required', 'string'],

            'salary' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'social_security' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'retirement' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'citizen_account' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'dependents_income' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'other_income' => ['sometimes', 'nullable', 'numeric', 'min:0'],

            'request_type' => ['sometimes', 'required', Rule::in(RequestTypeEnum::values())],
            'health_status' => ['sometimes', 'required', Rule::in(HealthStatusEnum::values())],
            'housing_type' => ['sometimes', 'required', Rule::in(HousingTypeEnum::values())],

            'rent_amount' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'family_members' => ['sometimes', 'required', 'integer', 'min:1'],
            'wives_count' => ['sometimes', 'nullable', 'integer', 'min:0'],

            'attachments' => ['sometimes', 'nullable', 'array'],
            'attachments.*.*' => ['file', 'mimes:pdf,jpeg,jpg,png', 'max:2048'],
        ];
    }

    public function messages()
    {
        return [
            'full_name.required' => 'الاسم الرباعي مطلوب',
            'full_name.max' => 'الاسم طويل جدًا',

            'national_id.digits' => 'رقم الهوية يجب أن يكون 10 أرقام',

            'nationality.required' => 'الجنسية مطلوبة',

            'birth_date.date' => 'تاريخ الميلاد غير صحيح',

            'age.integer' => 'العمر يجب أن يكون رقمًا',
            'age.min' => 'العمر لا يمكن أن يكون سالبًا',

            'identity_type.required' => 'نوع الهوية مطلوب',
            'identity_type.in' => 'نوع الهوية غير صحيح',

            'gender.required' => 'الجنس مطلوب',
            'gender.in' => 'قيمة الجنس غير صحيحة',

            'marital_status.in' => 'الحالة الاجتماعية غير صحيحة',

            'job.in' => 'المهنة غير صحيحة',

            'phone.required' => 'رقم الجوال مطلوب',
            'phone.regex' => 'رقم الجوال يجب أن يكون 8 أرقام',

            'city.required' => 'الحي / المدينة مطلوبة',

            'national_address.required' => 'العنوان الوطني مطلوب',

            'salary.numeric' => 'الراتب يجب أن يكون رقمًا',
            'salary.min' => 'الراتب لا يمكن أن يكون سالبًا',

            'social_security.numeric' => 'الضمان الاجتماعي يجب أن يكون رقمًا',
            'social_security.min' => 'الضمان الاجتماعي لا يمكن أن يكون سالبًا',

            'retirement.numeric' => 'التقاعد يجب أن يكون رقمًا',
            'retirement.min' => 'التقاعد لا يمكن أن يكون سالبًا',

            'citizen_account.numeric' => 'حساب المواطن يجب أن يكون رقمًا',
            'citizen_account.min' => 'حساب المواطن لا يمكن أن يكون سالبًا',

            'dependents_income.numeric' => 'دخل التابعين يجب أن يكون رقمًا',
            'dependents_income.min' => 'دخل التابعين لا يمكن أن يكون سالبًا',

            'other_income.numeric' => 'الدخل الآخر يجب أن يكون رقمًا',
            'other_income.min' => 'الدخل الآخر لا يمكن أن يكون سالبًا',

            'request_type.required' => 'نوع الطلب مطلوب',
            'request_type.in' => 'نوع الطلب غير صحيح',

            'health_status.required' => 'الحالة الصحية مطلوبة',
            'health_status.in' => 'الحالة الصحية غير صحيحة',

            'housing_type.required' => 'نوع السكن مطلوب',
            'housing_type.in' => 'نوع السكن غير صحيح',

            'rent_amount.numeric' => 'قيمة الإيجار يجب أن تكون رقمًا',
            'rent_amount.min' => 'قيمة الإيجار يجب أن تكون أكبر من صفر',

            'family_members.required' => 'عدد أفراد الأسرة مطلوب',
            'family_members.integer' => 'عدد أفراد الأسرة يجب أن يكون رقمًا',
            'family_members.min' => 'عدد أفراد الأسرة يجب أن يكون 1 على الأقل',

            'wives_count.integer' => 'عدد الزوجات يجب أن يكون رقمًا',
            'wives_count.min' => 'عدد الزوجات لا يمكن أن يكون أقل من صفر',

            'attachments.*.*.mimes' => 'المرفق يجب أن يكون PDF أو صورة',
            'attachments.*.*.max' => 'حجم المرفق يجب ألا يتجاوز 2 ميجا بايت',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'phone' => $this->phone ? '9665' . $this->phone : null,
            'secondary_phone' => $this->secondary_phone ? '9665' . $this->secondary_phone : null,
        ]);
    }
}
