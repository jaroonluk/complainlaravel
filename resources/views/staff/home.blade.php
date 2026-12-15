@extends('layouts.app')

@section('title', 'คำร้องของผู้บริหาร')

@push('head')
    <style>
        .exec-table td { vertical-align: middle; }
        .exec-table th:nth-child(1),
        .exec-table td:nth-child(1),
        .exec-table th:nth-child(2),
        .exec-table td:nth-child(2),
        .exec-table th:nth-child(4),
        .exec-table td:nth-child(4),
        .exec-table th:nth-child(5),
        .exec-table td:nth-child(5) { width: 1%; white-space: nowrap; }
        .exec-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 5px 12px 5px 8px;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.3;
            white-space: nowrap;
        }
        .exec-status svg { flex: none; }
        .exec-status-1 { background: #C0392B; color: #fff; }
        .exec-status-2 { background: #FFF1E0; color: #C2410C; }
        .exec-status-3 { background: #E7F6EC; color: #1B7A45; }
        .exec-open {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            font-size: .92rem;
            white-space: nowrap;
        }
        .exec-open svg { flex: none; }
        .exec-cards { display: none; }
        .exec-card {
            display: grid;
            gap: 10px;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 14px;
            background: #f7faf6;
        }
        .exec-card-meta {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            color: var(--muted);
            font-size: .92rem;
        }
        .exec-card-topic { font-weight: 700; }
        .exec-card .exec-open { justify-content: center; }
        @media (max-width: 860px) {
            .exec-scroll { display: none; }
            .exec-cards { display: grid; gap: 12px; margin-top: 18px; }
        }
    </style>
@endpush

@section('content')
    <div class="form-card">
        @include('staff.partials.menu')
        <div class="eyebrow">ผู้บริหาร</div>
        @if($viewer === null)
            <h2>เปิดจากอีเมลของผู้บริหาร</h2>
            <p class="lead">เข้าสู่ระบบด้วยบัญชีผู้บริหารที่กำหนดไว้ หรือกดลิงก์ในอีเมลที่ระบบส่งถึงท่าน หากเปิดหน้านี้ตรงๆ โดยยังไม่ได้เข้าสู่ระบบ จะยังไม่เห็นคำร้อง</p>
            <div class="actions">
                <a class="button" href="{{ route('admin.login') }}">เข้าสู่ระบบผู้บริหาร</a>
            </div>
        @else
            <h2>คำร้องที่เกี่ยวข้อง</h2>
            <p class="lead">{{ $directory->displayName($viewer) ?: 'ผู้บริหาร' }} ดูสถานะของคำร้องที่มอบหมายให้ท่าน และกดเข้าไปแจ้งผลการดำเนินการได้</p>
            @if(session('executive_impersonator') === null && auth('portal')->check())
                <div class="actions">
                    <a class="button secondary" href="{{ route('home') }}">กลับหน้าหลัก</a>
                    <form method="post" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit">ออกจากระบบ</button>
                    </form>
                </div>
            @endif
        @endif
        @error('complaint')<div class="error">{{ $message }}</div>@enderror
        @if($complaints !== null)
            <div class="exec-scroll" style="overflow-x: auto; margin-top: 18px;">
                <table class="exec-table">
                    <thead>
                        <tr><th>เลขที่</th><th>วันที่</th><th>เรื่อง</th><th>สถานะ</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($complaints as $complaint)
                            @php
                                $statusCode = in_array((string) $complaint->status, ['2', '3'], true) ? (string) $complaint->status : '1';
                            @endphp
                            <tr>
                                <td>{{ $complaint->idsearch }}</td>
                                <td style="white-space: nowrap;">{{ \App\Support\ThaiDate::format($complaint->write_date) }}</td>
                                <td>{{ $complaint->category->title_name ?? \Illuminate\Support\Str::limit($complaint->detail, 80) }}</td>
                                <td>
                                    <span class="exec-status exec-status-{{ $statusCode }}">
                                        @if($statusCode === '2')
                                            <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M12 8v5l3 2"/></svg>
                                        @elseif($statusCode === '3')
                                            <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M8.5 12.5 11 15l4.5-5"/></svg>
                                        @else
                                            <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg>
                                        @endif
                                        {{ $complaint->adminStatusLabel() }}
                                    </span>
                                </td>
                                <td>
                                    <a class="button exec-open" href="{{ route('staff.complaint', ['id' => $complaint->getKey()]) }}">
                                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/><path d="M10 13h6"/><path d="M10 17h4"/></svg>
                                        แจ้งผลการดำเนินการ
                                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">ยังไม่มีคำร้องที่มอบหมายให้ท่าน</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="exec-cards">
                @forelse($complaints as $complaint)
                    @php
                        $statusCode = in_array((string) $complaint->status, ['2', '3'], true) ? (string) $complaint->status : '1';
                    @endphp
                    <article class="exec-card">
                        <div class="exec-card-meta">
                            <span>เลขที่ {{ $complaint->idsearch }}</span>
                            <span>{{ \App\Support\ThaiDate::format($complaint->write_date) }}</span>
                        </div>
                        <div class="exec-card-topic">{{ $complaint->category->title_name ?? \Illuminate\Support\Str::limit($complaint->detail, 80) }}</div>
                        <div>
                            <span class="exec-status exec-status-{{ $statusCode }}">
                                @if($statusCode === '2')
                                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M12 8v5l3 2"/></svg>
                                @elseif($statusCode === '3')
                                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M8.5 12.5 11 15l4.5-5"/></svg>
                                @else
                                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg>
                                @endif
                                {{ $complaint->adminStatusLabel() }}
                            </span>
                        </div>
                        <a class="button exec-open" href="{{ route('staff.complaint', ['id' => $complaint->getKey()]) }}">
                            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/><path d="M10 13h6"/><path d="M10 17h4"/></svg>
                            แจ้งผลการดำเนินการ
                            <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
                        </a>
                    </article>
                @empty
                    <p>ยังไม่มีคำร้องที่มอบหมายให้ท่าน</p>
                @endforelse
            </div>
            <div style="margin-top: 16px;">{{ $complaints->links() }}</div>
        @endif
    </div>
@endsection
