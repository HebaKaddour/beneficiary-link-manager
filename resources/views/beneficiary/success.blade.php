@extends('layouts.public')

@section('title', 'تم إرسال الطلب')

@section('content')
<style>
    .success-card {
        background: #ffffff;
        width: 95%;
        max-width: 420px;
        border-radius: 25px;
        padding: 50px 25px;
        text-align: center;
        box-shadow: 0 15px 50px rgba(0,0,0,0.15);
        position: relative;
        z-index: 2;
        margin: 40px auto;
        box-sizing: border-box;
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .success-icon {
        width: 80px;
        height: 80px;
        background: #f0f9f5;
        color: #1E7F5C;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        margin: 0 auto 20px;
        border: 2px solid #e2f3eb;
    }

    .success-card h2 {
        color: #1a3326;
        margin-bottom: 15px;
        font-size: 1.6rem;
        font-weight: 700;
    }

    .success-card p {
        color: #555;
        font-size: 15px;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    .btn-finish {
        display: block;
        width: 100%;
        background: #1E7F5C;
        color: white;
        text-decoration: none;
        padding: 14px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        transition: 0.3s;
        box-sizing: border-box;
    }

    .btn-finish:hover {
        background: #166146;
        transform: translateY(-2px);
    }

    .btn-finish:active {
        transform: scale(0.98);
    }

    .star { position: absolute; color: #d4af37; animation: blink 2s infinite; pointer-events: none; }
    @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
    .s1 { top: 15px; right: 15px; font-size: 20px; }
    .s2 { bottom: 15px; left: 15px; font-size: 20px; }
    .success-card::before {
        content: "✦";
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 30px;
        color: #d4af37;
        text-shadow: 0 0 10px rgba(212, 175, 55, 0.8);
    }
</style>

<div class="success-card">
    <span class="star s1">✦</span>
    <span class="star s2">✦</span>

    <div class="success-icon">
        ✓
    </div>

    <h2>تم إرسال الطلب بنجاح</h2>

    <p>
        شكرًا لك، تم تسجيل بياناتك بنجاح <br>
        وسيتم مراجعتها من قبل الجمعية في أقرب وقت.
    </p>

    <div class="submit-container">
        <a href="{{ route('otp.form') }}" class="btn-finish">
            إنهاء
        </a>
    </div>
</div>
@endsection
