<?php

namespace App\Http\Requests\V1\Admin;

use App\Service\V1\AdminAuthService;
use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ];
    }

    public function handle(AdminAuthService $authService): void
    {
        $authService->changePassword(
            $this->user(),
            $this->current_password,
            $this->password
        );
    }
}
