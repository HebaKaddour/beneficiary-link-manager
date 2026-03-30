<?php
namespace App\Http\Controllers\V1\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use App\Services\V1\AdminAuthService;
use App\Http\Requests\V1\Admin\LoginRequest;

class AuthController extends Controller
{
    public function __construct(
        private readonly AdminAuthService $authService
    ) {}

    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(LoginRequest $request)
    {
       $this->authService->login($request->email,$request->password);

        return redirect()->route('admin.dashboard');
    }

    public function showChangePasswordForm()
    {
        return view('admin.auth.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'], // تأكد من كلمة المرور الحالية
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $admin = auth()->user();

        $admin->password = Hash::make($request->password);
        $admin->save();

        return redirect()->route('admin.dashboard')
                         ->with('success', 'تم تغيير كلمة المرور بنجاح!');
    }

    public function logout()
    {
        $this->authService->logout();

        return redirect()->route('admin.login');
    }
}
