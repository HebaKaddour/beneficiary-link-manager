<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\V1\OtpController;
use App\Services\V1\BeneficiaryLinkService;
use App\Http\Controllers\V1\Admin\AuthController;
use App\Http\Controllers\V1\VerificationController;
use App\Http\Controllers\V1\BeneficiaryLinkController;
use App\Http\Controllers\V1\Dashboard\DashboardController;
use App\Http\Controllers\V1\Dashboard\BeneficiaryController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('admin.login');
});

Route::get('/start', function (BeneficiaryLinkService $link) {
    session()->forget(['otp_verified', 'otp_phone']);

    return redirect()->route('otp.form');
})->name('campaign.start');

/*
|--------------------------------------------------------------------------
| OTP Routes
|--------------------------------------------------------------------------
*/
Route::prefix('otp')->group(function () {

    // صفحة إدخال الهاتف
    Route::get('/', [OtpController::class, 'show'])
        ->name('otp.form');

    // إرسال OTP
    Route::post('/send', [OtpController::class, 'store'])
        ->middleware('rate.limit.otp')
        ->name('otp.send');

    // صفحة التحقق من OTP
    Route::get('/verify', [OtpController::class, 'verifyForm'])
        ->middleware('ensure.otp.session')
        ->name('otp.verify.form');

    // التحقق من OTP
    Route::post('/verify', [VerificationController::class, 'verify'])
        ->middleware('ensure.otp.session')
        ->name('otp.verify');
});



/*
|--------------------------------------------------------------------------
| Beneficiary (Single Use Link)
|--------------------------------------------------------------------------
*/
Route::get('/beneficiary/{token}', [BeneficiaryLinkController::class, 'openForm'])
    ->middleware('ensure.valid.single.use.link')
    ->name('beneficiary.form');

Route::post('/beneficiary/{token}', [BeneficiaryLinkController::class, 'storeForm'])
    ->middleware(['ensure.valid.single.use.link'])
    ->name('beneficiary.store');

/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->middleware('guest')
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('guest')
        ->name('login.submit');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Password
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {

    Route::get('/password/change', [AuthController::class, 'showChangePasswordForm'])
        ->name('password.change');

    Route::post('/password/change', [AuthController::class, 'updatePassword'])
        ->name('password.update');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});


/*
|--------------------------------------------------------------------------
| Admin Dashboard (Protected)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {

    Route::post('/dashboard/send-batch',
    [DashboardController::class, 'sendBatch']
)->name('dashboard.send.batch');

    Route::post('/dashboard/send-link', [DashboardController::class, 'send'])
    ->name('dashboard.send.link');

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/beneficiaries/fields_values',
            [BeneficiaryController::class, 'fieldsValues']
        )->name('beneficiaries.fields_values');

        // حذف مرفق
        Route::delete('attachments/{attachment}',
            [BeneficiaryController::class, 'deleteAttachment']
        )->name('attachments.delete');

        // استبدال مرفق (الجديد)
        Route::post('attachments/{attachment}/replace',
            [BeneficiaryController::class, 'replaceAttachment']
        )->name('attachments.replace');

        Route::resource('beneficiaries', BeneficiaryController::class);

        Route::get('beneficiaries-export-all',
    [BeneficiaryController::class, 'exportAll']
)->name('beneficiaries.exportAll');

        Route::get('beneficiaries-export',
            [BeneficiaryController::class, 'export']
        )->name('beneficiaries.export');
    });
