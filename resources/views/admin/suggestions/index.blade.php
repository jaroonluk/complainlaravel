@extends('admin.layout')

@section('title', 'สรุปข้อเสนอแนะ')

@section('admin')
    <div class="page-head">
        <div>
            <h2>ข้อเสนอแนะ-ติชม</h2>
            <p class="lead">เรียงจากรายการล่าสุด</p>
        </div>
        @if(auth('portal')->user()?->isAdmin())
            <div class="actions">
                <a class="button" href="{{ route('admin.suggestions.create') }}">@include('admin.partials.icon', ['name' => 'plus']) เพิ่มข้อเสนอแนะ</a>
                <a class="button secondary" href="{{ route('admin.suggestions.recipients') }}">@include('admin.partials.icon', ['name' => 'message']) ผู้รับอีเมล</a>
            </div>
        @endif
    </div>
    @include('admin.partials.date-range', [
        'action' => route('admin.suggestions.index'),
        'range' => $range,
    ])
    @if($range)
        <p class="range-clear"><a href="{{ route('admin.suggestions.index') }}">ดูทุกช่วงเวลา</a></p>
    @endif
    <div style="overflow-x: auto; margin-top: 16px;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>วันที่</th><th>ผู้ส่ง</th><th>ข้อความ</th>
                    @if(auth('portal')->user()?->isAdmin())<th></th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse($suggestions as $suggestion)
                    <tr>
                        <td>{{ \App\Support\ThaiDate::format($suggestion->write_date) }}</td>
                        <td>{{ $suggestion->name ?: '-' }}<br><span class="hint">{{ $suggestion->email ?: '' }}</span></td>
                        <td style="white-space: pre-wrap;">{{ $suggestion->detail }}</td>
                        @if(auth('portal')->user()?->isAdmin())
                            <td class="row-actions">
                                <a href="{{ route('admin.suggestions.edit', $suggestion) }}">แก้ไข</a>
                                <form method="post" action="{{ route('admin.suggestions.destroy', $suggestion) }}" onsubmit="return confirm('ลบข้อเสนอแนะนี้หรือไม่')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-button">ลบ</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ auth('portal')->user()?->isAdmin() ? 4 : 3 }}">ยังไม่มีข้อเสนอแนะ</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top: 16px;">{{ $suggestions->links() }}</div>
@endsection
