@extends('layouts.app')

@section('title', 'บันทึกผลการดำเนินการแล้ว')

@section('content')
    <div class="form-card">
        @include('staff.partials.menu')
        <div class="eyebrow">ผู้บริหาร</div>
        <h2>บันทึกข้อมูลสำเร็จ</h2>
        <div class="alert">{{ $mailed ? 'บันทึกสถานะและส่งอีเมลเรียบร้อยแล้ว' : 'บันทึกสถานะในระบบแล้ว ผู้ยื่นไม่ได้ระบุอีเมล จึงไม่ส่งอีเมล ให้ตรวจสอบผลจากหน้าติดตามสถานะ' }}</div>
        <table>
            <tr><th>หมายเลขข้อร้องเรียน</th><td>{{ $complaint->idsearch }}</td></tr>
            <tr><th>สถานะที่บันทึก</th><td>{{ $statusLabel }}</td></tr>
            <tr><th>แจ้งผลการดำเนินการ</th><td style="white-space: pre-wrap;">{{ $complaint->notification_detail }}</td></tr>
            <tr>
                <th>อีเมลที่ส่ง</th>
                <td>
                    @if (! $mailed)
                        ไม่ได้ส่ง ผู้ยื่นไม่ได้ระบุอีเมล
                    @elseif ((string) $complaint->status === '1')
                        ส่งถึงผู้ดูแลระบบเพื่อตรวจสอบคำร้อง
                    @else
                        ส่งถึงผู้ยื่นคำร้อง พร้อมข้อความที่บันทึกไว้
                    @endif
                </td>
            </tr>
        </table>
        <p class="lead" style="margin-top: 18px;">สามารถกลับไปอัปเดตสถานะและแจ้งผลการดำเนินการใหม่ได้ตลอด</p>
        <div class="actions" style="margin-top: 16px;">
            <a class="button secondary" href="{{ route('staff.home') }}">กลับหน้าหลัก</a>
            <a class="button" href="{{ route('staff.complaint', ['id' => $complaint->getKey()]) }}">แก้ไขสถานะและแจ้งผลอีกครั้ง</a>
        </div>
    </div>
@endsection
