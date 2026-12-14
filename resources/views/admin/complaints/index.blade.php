@extends('admin.layout')

@section('title', 'สรุปข้อร้องเรียน')

@section('admin')
    @php $dateQuery = $range ? $range->query() : []; @endphp
    <div class="page-head">
        <h2>ข้อร้องเรียน</h2>
        @if(auth('portal')->user()->isAdmin())
            <a class="button" href="{{ route('admin.complaints.create') }}">@include('admin.partials.icon', ['name' => 'plus']) เพิ่มข้อร้องเรียน</a>
        @endif
    </div>
    @include('admin.partials.date-range', [
        'action' => route('admin.complaints.index'),
        'range' => $range,
        'status' => $status,
    ])
    @if($range)
        <p class="range-clear"><a href="{{ route('admin.complaints.index', $status !== '' ? ['status' => $status] : []) }}">ดูทุกช่วงเวลา</a></p>
    @endif
    <div class="admin-filters">
        <a href="{{ route('admin.complaints.index', $dateQuery) }}" @if($status === '') aria-current="true" @endif>ทั้งหมด {{ number_format($counts['all']) }}</a>
        <a href="{{ route('admin.complaints.index', array_merge($dateQuery, ['status' => '1'])) }}" @if($status === '1') aria-current="true" @endif>รับเรื่องร้องเรียน {{ number_format($counts['1']) }}</a>
        <a href="{{ route('admin.complaints.index', array_merge($dateQuery, ['status' => '2'])) }}" @if($status === '2') aria-current="true" @endif>อยู่ระหว่างดำเนินการ {{ number_format($counts['2']) }}</a>
        <a href="{{ route('admin.complaints.index', array_merge($dateQuery, ['status' => '3'])) }}" @if($status === '3') aria-current="true" @endif>ดำเนินการเรียบร้อย {{ number_format($counts['3']) }}</a>
    </div>
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr><th>เลขที่</th><th>วันที่</th><th>ประเภท</th><th>เรื่อง</th><th>ผู้บริหารที่ดูแล</th><th>สถานะ</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($complaints as $complaint)
                    <tr>
                        <td><a href="{{ route('admin.complaints.show', $complaint) }}">{{ $complaint->idsearch }}</a></td>
                        <td>{{ \App\Support\ThaiDate::format($complaint->write_date) }}</td>
                        <td>{{ $complaint->category->title_name ?? $complaint->topic }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($complaint->detail, 80) }}</td>
                        <td>
                            @forelse($complaint->assigneeUsernames() as $username)
                                <span class="assignee">{{ $executiveNames[$username] ?? $username }}</span>
                            @empty
                                -
                            @endforelse
                        </td>
                        <td><span class="status-tag status-{{ $complaint->status }}">{{ $complaint->adminStatusLabel() }}</span></td>
                        <td class="row-actions">
                            <a href="{{ route('admin.complaints.show', $complaint) }}">ดู</a>
                            @if(auth('portal')->user()->isAdmin())
                                <a href="{{ route('admin.complaints.edit', $complaint) }}">แก้ไข</a>
                                <form method="post" action="{{ route('admin.complaints.destroy', $complaint) }}" onsubmit="return confirm('ลบข้อร้องเรียนนี้ออกจากระบบหรือไม่')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-button">ลบ</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">ยังไม่มีข้อร้องเรียนในเงื่อนไขนี้</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top: 16px;">{{ $complaints->links() }}</div>
@endsection
