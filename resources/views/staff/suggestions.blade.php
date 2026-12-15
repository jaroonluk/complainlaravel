@extends('layouts.app')

@section('title', 'ข้อเสนอแนะ')

@section('content')
    <div class="form-card">
        @include('staff.partials.menu')
        <div class="eyebrow">ผู้บริหาร</div>
        <h2>ข้อเสนอแนะ</h2>
        <p class="lead">รายการเรียงจากข้อเสนอแนะล่าสุด สามารถกำหนดช่วงวันที่เพื่อค้นหาได้</p>
        <form class="range-form" method="get" action="{{ route('staff.suggestions') }}">
            <label>ตั้งแต่วันที่
                <input type="date" name="from" value="{{ $range?->fromInput() }}">
            </label>
            <label>ถึงวันที่
                <input type="date" name="to" value="{{ $range?->toInput() }}">
            </label>
            <button type="submit">ดูข้อมูล</button>
        </form>
        <p class="hint">
            @if($range)
                {{ \App\Support\ThaiDate::date($range->from) }} ถึง {{ \App\Support\ThaiDate::date($range->to) }}
                · <a href="{{ route('staff.suggestions') }}">ดูทั้งหมด</a>
            @else
                ทุกช่วงเวลา
            @endif
            · {{ number_format($suggestions->total()) }} รายการ
        </p>
        <div style="overflow-x: auto; margin-top: 16px;">
            <table class="exec-table">
                <thead>
                    <tr><th>วันที่</th><th>ผู้ส่ง</th><th>ข้อความ</th></tr>
                </thead>
                <tbody>
                    @forelse($suggestions as $suggestion)
                        <tr>
                            <td style="white-space: nowrap;">{{ \App\Support\ThaiDate::format($suggestion->write_date) }}</td>
                            <td>{{ $suggestion->name ?: '-' }}@if($suggestion->email)<br><span class="hint">{{ $suggestion->email }}</span>@endif</td>
                            <td style="white-space: pre-wrap;">{{ $suggestion->detail }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">ไม่มีข้อเสนอแนะในช่วงนี้</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top: 16px;">{{ $suggestions->links() }}</div>
    </div>
    <style>
        .range-form { display: flex; gap: 12px; align-items: end; flex-wrap: wrap; margin-top: 18px; }
        .range-form label { display: grid; gap: 6px; font-weight: 700; color: var(--forest); }
        .exec-table { width: 100%; border-collapse: collapse; }
        .exec-table th, .exec-table td { text-align: left; padding: 12px 10px; border-bottom: 1px solid var(--line); vertical-align: top; }
        .exec-table th { color: var(--forest); font-size: 14px; }
    </style>
@endsection
