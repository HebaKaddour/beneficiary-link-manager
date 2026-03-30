@extends('layouts.public')
@section('title', 'التحقق')
@section('content')

<style>

    .otp-card {
        background: #ffffff;
        width: 100%;
        max-width: 420px; /* عرض مثالي للمتصفح */
        border-radius: 25px;
        padding: 40px 25px;
        text-align: center;
        box-shadow: 0 15px 50px rgba(0,0,0,0.3);
        position: relative;
        z-index: 2;

    }
    /* زخرفة ذهبية علوية تشبه الروح الرمضانية في الصورة */

    .otp-card::before {
        content: "✦";
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 30px;
        color: #d4af37; /* ذهبي */
        text-shadow: 0 0 10px rgba(212, 175, 55, 0.8);

    }
    .otp-card h2 {

        color: #1a3326;
        font-size: clamp(20px, 5vw, 26px); /* حجم خط متجاوب */
        margin-bottom: 10px;

    }
    .otp-card p {
        color: #555;
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 25px;

    }
    .form-group {

        margin-bottom: 20px;
    }

    .otp-card input {
        width: 100%;
        padding: 15px;
        border: 2px solid #eee;
        border-radius: 12px;
        font-size: 16px;
        text-align: center;
        transition: 0.3s;
        box-sizing: border-box;

    }

    .otp-card input:focus {

        border-color: #3fa27d;

        outline: none;

        background: #f9fffb;

    }

    /* زر متوهج وتفاعلي */
    .submit-container {

        position: relative;

        display: inline-block;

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
        font-size: 17px;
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



    /* النجوم المتناثرة كما في الصورة */

    .star {

        position: absolute;
        color: #d4af37;
        font-size: 18px;
        animation: blink 2s infinite;
        pointer-events: none;

    }



    @keyframes blink {

        0%, 100% { opacity: 1; transform: scale(1); }

        50% { opacity: 0.5; transform: scale(0.8); }

    }



    /* توزيع النجوم حول الكارد */

    .s1 { top: 10%; right: -15px; }

    .s2 { bottom: 20%; left: -20px; font-size: 24px; }



    /* التجاوب للشاشات الصغيرة جداً */

    @media (max-width: 400px) {

        .otp-card {

            padding: 30px 15px;
        }

    }

</style>



<div class="otp-card">

    <span class="star s1">✦</span>

    <span class="star s2">✦</span>



    <h2>مرحباً بك</h2>

    <p>يرجى إدخال رقم الجوال لتلقي رمز التحقق</p>



    @if(session('success'))

        <div style="color: #1E7F5C; background: #eaf5f1; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px;">

            {{ session('success') }}

        </div>

    @endif



    <form method="POST" action="{{ route('otp.send') }}">

        @csrf

        <div class="form-group">

<input
    type="tel"
    name="phone"
    placeholder="9665xxxxxxxx"
    pattern="9665[0-9]{8}"
    value="{{ old('phone') }}"
    required
>


            @error('phone')

                <div style="color: #d32f2f; font-size: 13px; margin-top: 8px;">{{ $message }}</div>

            @enderror

        </div>



        <div class="submit-container">

            <button type="submit" class="btn-shine">

                إرسال رمز التحقق

            </button>

        </div>

    </form>

</div>

@endsection
