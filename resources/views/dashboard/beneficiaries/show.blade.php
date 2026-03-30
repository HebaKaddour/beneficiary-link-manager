@extends('dashboard.layout')


@section('dashboard-content')
<div class="container">

    <h3 class="mb-4">تفاصيل المستفيد</h3>

    {{-- البيانات الشخصية --}}
    @include('dashboard.beneficiaries.partials.personal')

    {{-- البيانات المالية --}}
    @include('dashboard.beneficiaries.partials.financial')

    {{-- المرفقات --}}
    @include('dashboard.beneficiaries.partials.attachments')

</div>

@endsection
