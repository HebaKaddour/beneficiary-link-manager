<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعذر المتابعة</title>
    <style>
        body {
            font-family: Tahoma, Arial, sans-serif;
            background: linear-gradient(135deg, #f8f9fa, #eef1f4);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: #ffffff;
            padding: 40px 35px;
            max-width: 420px;
            width: 90%;
            border-radius: 14px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .icon {
            font-size: 42px;
            margin-bottom: 15px;
        }

        h1 {
            font-size: 20px;
            color: #2c3e50;
            margin-bottom: 12px;
        }

        p {
            font-size: 15px;
            color: #6c757d;
            line-height: 1.7;
            margin: 0;
        }

        .hint {
            margin-top: 20px;
            font-size: 13px;
            color: #adb5bd;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">🚫</div>

        <h1>عذرًا، لا يمكن إكمال الطلب</h1>

        <p>
            {{ $message }}
        </p>

        <div class="hint">
            إذا كنت تعتقد أن هناك خطأ، يرجى التواصل مع الجهة المختصة.
        </div>
    </div>
</body>
</html>
