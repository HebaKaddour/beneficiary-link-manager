@extends('dashboard.layout')
@section('dashboard-content')

<div class="container-fluid">

    {{-- عنوان الصفحة --}}
    <div class="dashboard-header mb-4">
        لوحة الإحصائيات
    </div>

    {{--  كرت إجمالي المستفيدين --}}
<div class="col-md-3">
    <div class="stat-card text-white" style="background: linear-gradient(135deg,#4e73df,#1cc88a);
        padding: 15px;
        border-radius: 12px;
        position: relative;
        margin-bottom: 20px;"> {{-- أضفنا margin-bottom --}}
        <h6 style="font-size: 0.9rem;">إجمالي المستفيدين</h6>
        <h1 class="fw-bold" style="font-size: 1.8rem;">{{ $stats['total'] }}</h1>
        <i class="fas fa-users icon" style="position: absolute; top: 8px; right: 8px; font-size: 2rem; opacity: 0.2;"></i>
    </div>
</div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @error('phone')
            <div class="alert alert-danger">
                {{ $message }}
            </div>
        @enderror
{{-- إرسال رابط للمستفيد --}}
<div class="card mb-4">
    <div class="card-header">
      إرسال رابط لمستفيد واحد
    </div>
    <div class="card-body">

        <form method="POST" action="{{ route('admin.dashboard.send.link') }}">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <input type="text"
                           name="phone"
                           class="form-control"
                           placeholder="9665XXXXXXXX"
                           required>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        إرسال الرابط لمستفيد واحد
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>


{{-- إرسال رابط لعدة مستفيدين --}}
<div class="card mb-4">
    <div class="card-header">
       إرسال الرابط لعدة مستفيدين
    </div>
    <div class="card-body">

<form action="{{ route('admin.dashboard.send.batch') }}"
      method="POST"
      enctype="multipart/form-data"
      class="mb-4">

    @csrf

    <div class="row">
        <div class="col-md-6">
            <input type="file"
                   name="file"
                   class="form-control"
                   accept=".xlsx,.xls,.csv"
                   required>
        </div>

        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">
              إرسال الرابط لعدة مستفيدين
            </button>
        </div>
    </div>

</form>
    </div>
</div>


    {{-- Accordion للإحصائيات --}}
    <div class="accordion" id="statsAccordion">

        {{-- التوزيع حسب الجنس --}}
        <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingGender">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGender" aria-expanded="false" aria-controls="collapseGender">
                    الطلبات حسب الجنس
                </button>
            </h2>
            <div id="collapseGender" class="accordion-collapse collapse" aria-labelledby="headingGender" data-bs-parent="#statsAccordion">
                <div class="accordion-body">
                    <ul class="list-group">
                        @foreach($stats['gender'] as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $item['label'] }}
                                <span class="badge bg-primary rounded-pill">{{ $item['count'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <canvas id="genderChart" class="mt-3" style="height:5px;"></canvas>
                </div>
            </div>
        </div>

        {{-- التوزيع حسب نوع المساعدة --}}
        <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingRequest">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRequest" aria-expanded="false" aria-controls="collapseRequest">
                    الطلبات حسب نوع المساعدة
                </button>
            </h2>
            <div id="collapseRequest" class="accordion-collapse collapse" aria-labelledby="headingRequest" data-bs-parent="#statsAccordion">
                <div class="accordion-body">
                    <ul class="list-group">
                        @foreach($stats['request_types'] as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $item['label'] }}
                                <span class="badge bg-success rounded-pill">{{ $item['count'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <canvas id="requestChart" class="mt-3" style="height:20px;"></canvas>
                </div>
            </div>
        </div>

        {{-- الحالة الصحية --}}
        <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingHealth">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHealth" aria-expanded="false" aria-controls="collapseHealth">
                    الطالب حسب الحالة الصحية
                </button>
            </h2>
            <div id="collapseHealth" class="accordion-collapse collapse" aria-labelledby="headingHealth" data-bs-parent="#statsAccordion">
                <div class="accordion-body">
                    <ul class="list-group">
                        @foreach($stats['health_status'] as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $item['label'] }}
                                <span class="badge bg-info rounded-pill">{{ $item['count'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <canvas id="healthChart" class="mt-3" style="height:20px;"></canvas>
                </div>
            </div>
        </div>

        {{-- الحالة الاجتماعية --}}
 {{--     <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingMarital">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMarital" aria-expanded="false" aria-controls="collapseMarital">
                    التوزيع حسب الحالة الاجتماعية
                </button>
            </h2>
            <div id="collapseMarital" class="accordion-collapse collapse" aria-labelledby="headingMarital" data-bs-parent="#statsAccordion">
                <div class="accordion-body">
                    <ul class="list-group">
                        @foreach($stats['marital_status'] as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $item['label'] }}
                                <span class="badge bg-warning rounded-pill">{{ $item['count'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <canvas id="maritalChart" class="mt-3" style="height:20px;"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>
--}}
{{-- Charts Script --}}
<script>
    // التوزيع حسب الجنس
    const genderLabels = {!! json_encode($stats['gender']->pluck('label')) !!};
    const genderCounts = {!! json_encode($stats['gender']->pluck('count')) !!};

    new Chart(document.getElementById('genderChart'), {
        type: 'doughnut',
        data: {
            labels: genderLabels,
            datasets: [{
                data: genderCounts,
                backgroundColor: ['#4e73df','#e74a3b']
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    // التوزيع حسب نوع المساعدة
    const requestLabels = {!! json_encode($stats['request_types']->pluck('label')) !!};
    const requestCounts = {!! json_encode($stats['request_types']->pluck('count')) !!};

    new Chart(document.getElementById('requestChart'), {
        type: 'bar',
        data: {
            labels: requestLabels,
            datasets: [{ label:'عدد الطلبات', data: requestCounts, backgroundColor:'#1cc88a' }]
        },
        options: { responsive:true, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true } } }
    });

    // التوزيع حسب الحالة الصحية
    const healthLabels = {!! json_encode($stats['health_status']->pluck('label')) !!};
    const healthCounts = {!! json_encode($stats['health_status']->pluck('count')) !!};

    new Chart(document.getElementById('healthChart'), {
        type: 'bar',
        data: {
            labels: healthLabels,
            datasets: [{ label:'عدد المستفيدين', data: healthCounts, backgroundColor:'#36b9cc' }]
        },
        options: { responsive:true, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true } } }
    });

</script>

{{-- Bootstrap JS + Popper --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection
