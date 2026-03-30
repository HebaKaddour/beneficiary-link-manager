@extends('admin.layouts.app')

@section('content')
<h1>المستفيدين</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="GET" action="{{ route('beneficiaries.index') }}" class="mb-3 d-flex gap-2">
    <input type="text" name="search" class="form-control" placeholder="بحث برقم الهاتف أو ID" value="{{ request('search') }}">
    <button type="submit" class="btn btn-primary">بحث</button>
    <a href="{{ route('beneficiaries.export') }}" class="btn btn-success">تصدير Excel</a>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>الهاتف</th>
                <th>Link ID</th>
                <th>تاريخ الإنشاء</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($beneficiaries as $b)
            <tr>
                <td>{{ $b->id }}</td>
                <td>{{ $b->phone }}</td>
                <td>{{ $b->link_id }}</td>
                <td>{{ $b->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <a href="{{ route('beneficiaries.show', $b) }}" class="btn btn-info btn-sm">عرض التفاصيل</a>
                    <a href="{{ route('beneficiaries.edit', $b) }}" class="btn btn-warning btn-sm">تعديل</a>
                    <form action="{{ route('beneficiaries.destroy', $b) }}" method="POST" style="display:inline" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $beneficiaries->links() }}
@endsection
