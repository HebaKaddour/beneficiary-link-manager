<table class="table table-bordered table-hover align-middle text-center" id="beneficiariesTable">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>الاسم الكامل</th>
            <th>السجل المدني</th>
            <th>الهاتف</th>
            <th>الجنس</th>
            <th>الحالة الاجتماعية</th>
            <th>نوع الطلب</th>
            <th>الحالة</th>
            <th>تاريخ الإضافة</th>
            <th>إجراءات</th>
        </tr>
    </thead>
    <tbody>
        @forelse($beneficiaries as $index => $b)
        <tr>
            <td>{{ $beneficiaries->firstItem() + $index }}</td>
            <td>{{ $b->full_name }}</td>
            <td>{{ $b->national_id }}</td>
            <td>{{ $b->phone }}</td>
            <td>{{ $b->gender?->label() ?? $b->gender }}</td>
            <td>
    @php
        $statuses = is_array($b->marital_status) ? $b->marital_status : [$b->marital_status];
        $gender = $b->gender?->value ?? 'male';
        $mappedStatuses = collect($statuses)->map(function($status) use ($gender) {
            $enum = \App\Enums\Beneficiary\MaritalStatusEnum::tryFrom($status);
            $label = $enum?->label() ?? $status;

            if($gender === 'female') {
                return match($status) {
                    'married'        => 'زوجة أجنبي',
                    'divorced'       => 'مطلقة',
                    'widowed'        => 'أرملة',
                    'head_of_family' => 'مهجورة / معلقة',
                    'prisoner_family'=> 'أسرة سجين',
                    'absent_family'  => 'أسرة متغيب',
                    default          => $label,
                };
            } else { // ذكر
                return match($status) {
                    'married'        => 'زوج مواطنة',
                    'head_of_family' => 'رب أسرة',
                    'divorced'       => 'مطلق',
                    default          => $label,
                };
            }
        });
    @endphp
    {{ $mappedStatuses->implode('، ') }}
</td>

            <td>{{ $b->request_type?->label() }}</td>
            <td>
                <span class="badge @if($b->status == 'accepted') bg-success @elseif($b->status == 'pending') bg-warning @else bg-secondary @endif">
                    {{ ucfirst($b->status) }}
                </span>
            </td>
            <td>{{ $b->created_at->format('Y-m-d') }}</td>
            <td class="d-flex justify-content-center gap-1">
                <a href="{{ route('admin.beneficiaries.show', $b) }}" class="btn btn-primary btn-sm">عرض</a>
                <a href="{{ route('admin.beneficiaries.edit', $b) }}" class="btn btn-warning btn-sm">تعديل</a>
                <form action="{{ route('admin.beneficiaries.destroy', $b) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="10" class="text-center">لا توجد بيانات</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- Pagination --}}
<div class="d-flex justify-content-center mt-3">
    {{ $beneficiaries->links('pagination::bootstrap-5') }}
</div>
