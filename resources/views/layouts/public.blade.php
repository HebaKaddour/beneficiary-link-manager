<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #3fa27d;
            --dark-green: #27654d;
            --bg-gradient: linear-gradient(135deg, #3fa27d33 0%, #0a1f16 100%);
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Tajawal', sans-serif;
            background: var(--bg-gradient);
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
        }

        .main-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            width: 100%;
            box-sizing: border-box;
        }

.footer-logo {
    width: 100%;
    text-align: center;
    padding: 40px 0 50px; /* رفعه قليلاً وإعطاء مساحة فخمة */
    background: linear-gradient(
        to top,
        rgba(0, 0, 0, 0.18),
        rgba(0, 0, 0, 0.05)
    );
}
.footer-logo img {
    max-width: 460px;
    width: 80%;
    height: auto;
    filter: drop-shadow(0 10px 25px rgba(255,255,255,0.3));
    animation: logoFloatIn 1.8s ease-out forwards;
    opacity: 0;
}

@media (max-width: 900px) {
    .footer-logo img {
        max-width: 340px;
        width: 80%;
    }
}

@media (max-width: 600px) {
    .footer-logo img {
        max-width: 260px;
        width: 85%;
    }
}

 @keyframes logoFloatIn {
        0% {
            opacity: 0;
            transform: translateY(25px) scale(0.96);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    </style>
</head>
<body>

    <div class="main-wrapper">
        @yield('content')
    </div>

    <div class="footer-logo">
        <img src="{{ asset('assets/images/widelogow.png') }}" alt="Logo">
    </div>

</body>
</html>
