@extends('layouts.public')

@section('title', 'إدخال رمز التحقق')

@section('content')
<style>
    /* الحاوية الرئيسية */
    .otp-card {
        background: #ffffff;
        width: 95%; /* استخدام نسبة مئوية للموبايل */
        max-width: 420px;
        border-radius: 25px;
        padding: 40px 20px;
        text-align: center;
        box-shadow: 0 15px 50px rgba(0,0,0,0.15); /* تخفيف الظل قليلاً لراحة العين */
        position: relative;
        z-index: 2;
        margin: 40px auto;
        box-sizing: border-box;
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

    .otp-card h2 { color: #1a3326; margin-bottom: 10px; font-size: 1.5rem; }
    .otp-card p { color: #555; font-size: 14px; margin-bottom: 25px; line-height: 1.5; }

    /* حاوية المربعات الستة - جعلناها مرنة تماماً */
    .otp-inputs-container {
        display: flex;
        justify-content: center;
        gap: 8px;
        direction: ltr;
        margin-bottom: 25px;
        flex-wrap: nowrap; /* منع المربعات من النزول لسطر جديد */
    }

    .otp-input {
        flex: 1; /* تجعل المربعات تتوزع بالتساوي */
        max-width: 50px; /* أقصى عرض للمربع الواحد */
        aspect-ratio: 1 / 1.2; /* يحافظ على تناسق الطول مع العرض تلقائياً */
        border: 2px solid #eee;
        border-radius: 12px;
        font-size: 20px;
        font-weight: bold;
        text-align: center;
        background: #fdfdfd;
        transition: all 0.3s ease;
        min-width: 35px; /* لضمان عدم صغرها لدرجة لا يمكن النقر عليها */
    }

    .otp-input:focus {
        border-color: #1E7F5C;
        outline: none;
        background: #f9fffb;
        box-shadow: 0 0 8px rgba(30, 127, 92, 0.2);
        transform: scale(1.05); /* تأثير بصري بسيط عند التركيز */
    }

    .submit-container { width: 100%; margin-top: 10px; }

    .btn-shine {
        width: 100%;
        background: #1E7F5C;
        color: white;
        border: none;
        padding: 14px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-shine:active {
        transform: scale(0.98);
    }

    /* تحسينات للشاشات الصغيرة جداً (أقل من 360px) */
    @media (max-width: 360px) {
        .otp-inputs-container { gap: 4px; }
        .otp-input { border-radius: 8px; font-size: 18px; }
        .otp-card { padding: 30px 15px; }
    }

    .star { position: absolute; color: #d4af37; animation: blink 2s infinite; pointer-events: none; }
    @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
    .s1 { top: 10%; right: -10px; }
    .s2 { bottom: 20%; left: -10px; font-size: 20px; }

    .error-msg {
        color: #d32f2f;
        font-size: 13px;
        margin-bottom: 15px;
        background: #fdf2f2;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid rgba(211, 47, 47, 0.1);
    }
</style>

<div class="otp-card">
    <span class="star s1">✦</span>
    <span class="star s2">✦</span>

    <h2>تأكيد الرمز</h2>
    <p>أدخل رمز التحقق المرسل إليك</p>

    <form method="POST" action="{{ route('otp.verify') }}" id="otp-form">
        @csrf

        <input type="hidden" name="code" id="full-code">

        <div class="otp-inputs-container">
            <input type="text" class="otp-input" maxlength="1" pattern="\d*" inputmode="numeric" required>
            <input type="text" class="otp-input" maxlength="1" pattern="\d*" inputmode="numeric" required>
            <input type="text" class="otp-input" maxlength="1" pattern="\d*" inputmode="numeric" required>
            <input type="text" class="otp-input" maxlength="1" pattern="\d*" inputmode="numeric" required>
            <input type="text" class="otp-input" maxlength="1" pattern="\d*" inputmode="numeric" required>
            <input type="text" class="otp-input" maxlength="1" pattern="\d*" inputmode="numeric" required>
        </div>

        @error('code')
            <div class="error-msg">{{ $message }}</div>
        @enderror

        <div class="submit-container">
            <button type="submit" class="btn-shine">تأكيد الرمز</button>
        </div>
    </form>
</div>

<script>
    const inputs = document.querySelectorAll('.otp-input');
    const fullCodeInput = document.getElementById('full-code');
    const form = document.getElementById('otp-form');

    inputs.forEach((input, index) => {
        // التعامل مع اللصق (Paste)
        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const data = e.clipboardData.getData('text').slice(0, inputs.length);
            data.split('').forEach((char, i) => {
                if (inputs[index + i]) inputs[index + i].value = char;
            });
            if (inputs[index + data.length]) {
                inputs[index + data.length].focus();
            } else {
                inputs[inputs.length - 1].focus();
            }
        });

        input.addEventListener('input', (e) => {
            if (e.target.value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });

    form.addEventListener('submit', (e) => {
        let code = "";
        inputs.forEach(input => code += input.value);
        fullCodeInput.value = code;
    });
</script>
@endsection
