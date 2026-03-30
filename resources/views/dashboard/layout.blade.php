<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة التحكم')</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ar.js"></script>

    <style>
        :root {
            --primary-green: #3fa27d;
            --accent-gold: #d4af37;
        }

        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Tajawal', sans-serif;
            background: #f6f8f7;
            min-height: 100vh;
        }

        /* Sidebar card */
.sidebar {
    width: 260px;
    min-height: 100vh;
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(60deg, #02191133 0%, #073014 100%);
    border-radius: 25px;
    box-shadow: 0 15px 50px rgb(123 21 21 / 20%);
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

        .sidebar .logo {
            position: relative;
            width: 100%;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar .logo img {
            max-width: 140px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }



        .sidebar .nav-link {
            width: 100%;
            color: #333;
            font-weight: 600;
            padding: 12px 20px;
            margin: 12px 0;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s;
            background: #f9f9f9;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background: var(--primary-green);
            color: #fff;
            box-shadow: 0 12px 25px rgba(63,162,125,0.3);
        }

        /* Main content */
        .main-content {
            margin-right: 300px;
            padding: 40px 30px;
        }

        /* Cards */
        .dashboard-card {
            background: #fff;
            border-radius: 25px;
            padding: 25px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.08);
            text-align: center;
            margin-bottom: 25px;
        }

        .dashboard-card h6 {
            color: #555;
            margin-bottom: 10px;
        }

        .dashboard-card h2 {
            font-size: 2rem;
            margin: 0;
            color: #1a3326;
        }

        /* Table styling */
        table.table {
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0,0,0,0.08);
        }

        table.table th, table.table td {
            vertical-align: middle;
        }

        .btn-action {
            border-radius: 12px;
            font-weight: 600;
        }

        /* Pagination */
        .pagination {
            justify-content: center;
        }

        @media(max-width: 768px){
            .sidebar {
                width: 100%;
                border-radius: 0 0 25px 25px;
                flex-direction: row;
                justify-content: space-around;
                padding: 15px;
            }
            .main-content {
                margin: 0;
                padding: 20px 15px;
            }
            .sidebar .nav-link {
                margin: 0 5px;
                flex: 1;
            }
        }
/* Success & Error Messages */
.alert-success-custom {
    background: linear-gradient(60deg, #3fa27d 0%, #2e8c69 100%);
    color: #fff;
    padding: 15px 20px;
    border-radius: 15px;
    margin-bottom: 20px;
    font-weight: 600;
    box-shadow: 0 10px 25px rgba(63,162,125,0.3);
    text-align: center;
    animation: fadeIn 0.4s ease-in-out;
}

.alert-error-custom {
    background: linear-gradient(60deg, #c62828 0%, #8e0000 100%);
    color: #fff;
    padding: 15px 20px;
    border-radius: 15px;
    margin-bottom: 20px;
    font-weight: 600;
    box-shadow: 0 10px 25px rgba(198,40,40,0.3);
    text-align: center;
    animation: fadeIn 0.6s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
.dashboard-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
    border: none;
}

.dashboard-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
}

.dashboard-title {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 30px;
}

.stat-number {
    font-size: 32px;
    font-weight: bold;
}

.stat-badge {
    font-size: 14px;
    padding: 6px 12px;
}

.dashboard-header {
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 30px;
}

.stat-card {
    border-radius: 18px;
    padding: 30px;
    color: #fff;
    position: relative;
    overflow: hidden;
    transition: 0.3s;
}

.stat-card:hover {
    transform: translateY(-6px);
}

.stat-card .icon {
    font-size: 40px;
    opacity: 0.2;
    position: absolute;
    left: 20px;
    bottom: 20px;
}

.card-glass {
    background: #ffffff;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.gender-list li {
    flex: 1;
    text-align: center;
}

.gender-circle {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}


.gender-list {
    display: flex;
    justify-content: space-around;
    align-items: center;
    padding: 0;
    margin: 0;
    list-style: none;
}

.gender-list li {
    flex: 1;
    text-align: center;
}

.gender-circle {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.ltr-input {
    direction: ltr !important;
    unicode-bidi: bidi-override;
    text-align: right;;
}

    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <img src="{{ asset('assets/images/widelogow.png') }}" alt="Logo">
        </div>

        <a class="nav-link @if(request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">
            لوحة التحكم
        </a>

        <a class="nav-link @if(request()->routeIs('admin.beneficiaries.*')) active @endif" href="{{ route('admin.beneficiaries.index') }}">
            المستفيدين
        </a>
            <!-- إضافة تغيير كلمة المرور -->
    <a class="nav-link @if(request()->routeIs('admin.password.change')) active @endif" href="{{ route('admin.password.change') }}">
        تغيير كلمة المرور
    </a>

    <!-- زر تسجيل الخروج -->
    <form method="POST" action="{{ route('admin.logout') }}" style="width:100%;">
        @csrf
        <button type="submit" class="nav-link" style="background:none; border:none; padding:12px 20px; width:100%; text-align:center; cursor:pointer;">
            تسجيل الخروج
        </button>
    </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">

    {{-- رسالة نجاح --}}
    @if(session('success'))
        <div class="alert-success-custom">
            {{ session('success') }}
        </div>
    @endif

    {{-- رسالة خطأ --}}
    @if(session('error'))
        <div class="alert-error-custom">
            {{ session('error') }}
        </div>
    @endif

    {{-- أخطاء الفاليديشن --}}
    @if ($errors->any())
        <div class="alert-error-custom">
            {{ $errors->first() }}
        </div>
    @endif

    @yield('dashboard-content')
</div>

<script>
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-success-custom, .alert-error-custom');
        alerts.forEach(function(alertBox){
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";
            setTimeout(() => alertBox.remove(), 500);
        });
    }, 4000);
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@yield('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
