@extends('layouts.public')

@section('title', 'تغيير كلمة المرور')

@section('content')
<style>
    .otp-card {
        background: #ffffff;
        width: 100%;
        max-width: 420px;
        border-radius: 25px;
        padding: 40px 25px;
        text-align: center;
        box-shadow: 0 15px 50px rgba(0,0,0,0.3);
        position: relative;
        z-index: 2;
    }

    .otp-card::before {
        content: "✦";
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 30px;
        color: #d4af37;
        text-shadow: 0 0 10px rgba(212, 175, 55, 0.8);
    }

    .otp-card h2 {
        color: #1a3326;
        font-size: clamp(20px, 5vw, 26px);
        margin-bottom: 10px;
    }

    .otp-card p {
        color: #555;
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .otp-card input {
        width: 100%;
        padding: 15px;
        border: 2px solid #eee;
        border-radius: 12px;
        font-size: 15px;
        transition: 0.3s;
        box-sizing: border-box;
    }

    .otp-card input:focus {
        border-color: #3fa27d;
        outline: none;
        background: #f9fffb;
    }

    .submit-container {
        width: 100%;
        margin-top: 10px;
    }

    .btn-shine {
        width: 100%;
        background: #3fa27d;
        color: white;
        border: none;
        padding: 15px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 8px 20px rgba(63, 162, 125, 0.3);
    }

    .btn-shine:hover {
        background: #2e8c69;
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(63, 162, 125, 0.4);
    }

    .star {
        position: absolute;
        color: #d4af37;
        font-size: 18px;
        animation: blink 2s infinite;
        pointer-events: none;
    }

    @keyframes blink {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.85); }
    }

    .s1 { top: 12%; right: -15px; }
    .s2 { bottom: 18%; left: -20px; font-size: 24px; }

    .error-box {
        background: #fdecea;
        color: #c62828;
        padding: 10px;
        border-radius: 10px;
        font-size: 14px;
        margin-bottom: 15px;
    }
</style>
<div class="otp-card">
    <h2>تغيير كلمة المرور</h2>

    @if(session('success'))
        <div class="success-box">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error-box">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.password.update') }}">
        @csrf

        <div class="form-group">
            <input
                type="password"
                name="current_password"
                placeholder="كلمة المرور الحالية"
                required
            >
        </div>

        <div class="form-group">
            <input
                type="password"
                name="password"
                placeholder="كلمة المرور الجديدة"
                required
            >
        </div>

        <div class="form-group">
            <input
                type="password"
                name="password_confirmation"
                placeholder="إعادة كلمة المرور الجديدة"
                required
            >
        </div>

        <div class="submit-container">
            <button type="submit" class="btn-shine">
                تحديث كلمة المرور
            </button>
        </div>
    </form>
</div>
@endsection
