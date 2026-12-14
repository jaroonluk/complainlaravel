@extends('layouts.app')

@section('title', 'ติดตามผล')

@section('content')
    <div class="form-card">
        <div class="eyebrow">ติดตามผล</div>
        <h2>รับเรื่องร้องเรียน</h2>
        <form method="post" action="{{ route('status') }}" style="margin-top: 18px;">
            @csrf
            <div class="field">
                <label for="idsearch">เลขที่ข้อร้องเรียน</label>
                <input id="idsearch" type="text" name="idsearch" value="{{ old('idsearch', $idsearch) }}" required>
                @error('idsearch')<div class="error">{{ $message }}</div>@enderror
            </div>
            <button type="submit">ตรวจสอบข้อมูล</button>
        </form>

        @if ($searched)
            @if ($complaint)
                <table style="margin-top: 22px;">
                    <thead>
                    <tr>
                        <th>วันที่</th>
                        <th>ข้อร้องเรียน</th>
                        <th>สถานะ</th>
                        <th>รายละเอียดการดำเนินการ</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>{{ \App\Support\ThaiDate::format($complaint->write_date) }}</td>
                        <td>{{ $complaint->detail }}</td>
                        <td>
                            <span class="status-pill">
                                <img src="{{ $complaint->statusImage() }}" alt="">
                                {{ $complaint->statusLabel() }}
                            </span>
                        </td>
                        <td>{{ $complaint->notification_detail_master ?: 'ยังไม่มีความคืบหน้า' }}</td>
                    </tr>
                    </tbody>
                </table>
            @else
                <div class="alert warn" style="margin-top: 18px;">ไม่พบเลขที่ข้อร้องเรียนนี้</div>
            @endif
        @endif

        <div class="legend">
            <div><img src="{{ asset('images/sciweb/1.png') }}" alt=""> ระบบรับเรื่อง รอการตอบกลับจากผู้บริหาร</div>
            <div><img src="{{ asset('images/sciweb/2.png') }}" alt=""> อยู่ระหว่างดำเนินการ</div>
            <div><img src="{{ asset('images/sciweb/3.png') }}" alt=""> ดำเนินการเรียบร้อย</div>
        </div>
    </div>
@endsection
