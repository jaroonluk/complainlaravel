@extends('admin.layout')

@section('title', 'ภาพรวมผู้ดูแล')

@section('admin')
    @php
        $total = (int) $counts['1'] + (int) $counts['2'] + (int) $counts['3'];
        $slices = [
            ['1', 'รับเรื่องร้องเรียน', '#C3A24F', (int) $counts['1']],
            ['2', 'อยู่ระหว่างดำเนินการ', '#2E7D55', (int) $counts['2']],
            ['3', 'ดำเนินการเรียบร้อย', '#153D31', (int) $counts['3']],
        ];
        $circ = 339.292;
        $cursor = 0;
    @endphp
    <div class="page-head">
        <div>
            <h2>ภาพรวม</h2>
            <p class="lead">สวัสดี {{ auth('portal')->user()->name }} · {{ auth('portal')->user()->roleLabel() }}</p>
        </div>
        @if(auth('portal')->user()->isAdmin())
            <a class="button" href="{{ route('admin.complaints.create') }}">@include('admin.partials.icon', ['name' => 'plus']) เพิ่มข้อร้องเรียน</a>
        @endif
    </div>

    @include('admin.partials.date-range', [
        'action' => route('admin.dashboard'),
        'range' => $range,
        'status' => $status,
        'required' => true,
    ])

    <section class="overview" aria-label="สัดส่วนข้อร้องเรียน">
        <div class="chart-card">
            <h3>สัดส่วนข้อร้องเรียน</h3>
            <p class="chart-note">{{ \App\Support\ThaiDate::date($range->from) }} ถึง {{ \App\Support\ThaiDate::date($range->to) }}</p>
            <svg class="donut" viewBox="0 0 160 160" role="img" aria-label="ทั้งหมด {{ number_format($total) }} เรื่อง">
                <circle class="donut-track" cx="80" cy="80" r="54"></circle>
                @foreach($slices as [$code, $label, $color, $count])
                    @if($total > 0 && $count > 0)
                        <circle class="donut-slice" cx="80" cy="80" r="54" stroke="{{ $color }}"
                            stroke-dasharray="{{ $count / $total * $circ }} {{ $circ }}"
                            stroke-dashoffset="{{ -$cursor }}"
                            transform="rotate(-90 80 80)">
                            <title>{{ $label }} {{ number_format($count) }} เรื่อง</title>
                        </circle>
                        @php $cursor += $count / $total * $circ; @endphp
                    @endif
                @endforeach
                <text x="80" y="76" text-anchor="middle" fill="#153D31" font-size="32" font-weight="700" font-family="IBM Plex Sans Thai, sans-serif">{{ number_format($total) }}</text>
                <text x="80" y="98" text-anchor="middle" fill="#64748B" font-size="13" font-family="IBM Plex Sans Thai, sans-serif">เรื่องทั้งหมด</text>
            </svg>
            <div class="chart-legend">
                @foreach($slices as [$code, $label, $color, $count])
                    <a class="legend-row" href="{{ route('admin.dashboard', $range->query(['status' => $code])) }}" @if($status === $code) aria-current="true" @endif>
                        <span class="legend-swatch" style="background: {{ $color }}"></span>
                        <span>{{ $label }}</span>
                        <b>{{ number_format($count) }}</b>
                        <span class="legend-pct">{{ $total > 0 ? round($count / $total * 100) : 0 }}%</span>
                        <span class="legend-bar"><span style="width: {{ $total > 0 ? $count / $total * 100 : 0 }}%; background: {{ $color }}"></span></span>
                    </a>
                @endforeach
            </div>
        </div>
        <a class="suggest-only" href="{{ route('admin.suggestions.index', $range->query()) }}">
            <span>ข้อเสนอแนะ-ติชม</span>
            <b>{{ number_format($suggestions) }}</b>
            <small>จำนวนเรื่องในช่วงวันที่นี้</small>
        </a>
    </section>

    <div class="page-head">
        <h2>รายการข้อร้องเรียน</h2>
        <a href="{{ route('admin.complaints.index', $range->query($status !== '' ? ['status' => $status] : [])) }}">เปิดรายการเต็ม</a>
    </div>
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr><th>เลขที่</th><th>วันที่</th><th>ประเภท</th><th>เรื่อง</th><th>สถานะ</th></tr>
            </thead>
            <tbody>
                @forelse($complaints as $complaint)
                    <tr>
                        <td><a href="{{ route('admin.complaints.show', $complaint) }}">{{ $complaint->idsearch }}</a></td>
                        <td>{{ \App\Support\ThaiDate::format($complaint->write_date) }}</td>
                        <td>{{ $complaint->category->title_name ?? $complaint->topic }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($complaint->detail, 90) }}</td>
                        <td><span class="status-tag status-{{ $complaint->status }}">{{ $complaint->adminStatusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5">ไม่มีข้อร้องเรียนในช่วงวันที่นี้</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top: 16px;">{{ $complaints->links() }}</div>
@endsection
