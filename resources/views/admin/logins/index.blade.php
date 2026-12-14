@extends('admin.layout')

@section('title', 'ประวัติเข้าใช้งาน')

@section('admin')
    <h2>ประวัติเข้าใช้งาน</h2>
    <div style="overflow-x: auto; margin-top: 16px;">
        <table class="admin-table">
            <thead>
                <tr><th>เวลา</th><th>ชื่อ</th><th>อีเมล</th><th>หมายเลขไอพี</th></tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ \App\Support\ThaiDate::format($log->logged_in_at) }}</td>
                        <td>{{ $log->name }}</td>
                        <td>{{ $log->email }}</td>
                        <td>{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">ยังไม่มีการเข้าใช้งาน</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top: 16px;">{{ $logs->links() }}</div>
@endsection
