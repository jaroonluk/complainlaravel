@extends('layouts.app')

@section('content')
    <style>
        .admin-shell .button, .admin-shell button { display: inline-flex; align-items: center; gap: 8px; }
        .admin-nav { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; padding: 8px; background: #fff; border: 1px solid var(--line); border-radius: 18px; }
        .admin-nav a, .admin-nav button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 0;
            background: transparent;
            color: var(--forest);
            border-radius: 999px;
            padding: 8px 14px;
            min-height: 44px;
            text-decoration: none;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }
        .admin-nav a[aria-current="page"] { background: var(--forest); color: #fff; }
        .admin-nav a:hover { background: #FFF6E4; }
        .admin-nav a[aria-current="page"]:hover { background: var(--forest); color: #fff; }
        .admin-nav-end { display: flex; gap: 8px; margin-left: auto; flex-wrap: wrap; }
        .page-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
        .page-head h2 { margin: 0; }
        .page-head .lead { margin: 4px 0 0; }
        .overview { display: grid; grid-template-columns: minmax(0, 1fr) 210px; gap: 12px; margin-bottom: 18px; align-items: stretch; }
        .chart-card { display: grid; grid-template-columns: 188px minmax(0, 1fr); gap: 8px 20px; align-items: center; background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 16px 18px; }
        .chart-card h3, .chart-card .chart-note { grid-column: 1 / -1; margin: 0; }
        .chart-note { color: var(--muted); font-size: 14px; }
        .donut { width: 176px; height: 176px; }
        .donut-track { fill: none; stroke: #F3E6C8; stroke-width: 18; }
        .donut-slice { fill: none; stroke-width: 18; }
        .chart-legend { display: grid; gap: 8px; }
        .legend-row { display: grid; grid-template-columns: 14px minmax(0, 1fr) auto auto; gap: 8px 10px; align-items: center; text-decoration: none; color: inherit; padding: 8px 10px; border-radius: 12px; }
        .legend-row[aria-current="true"] { background: #FFF8EC; box-shadow: inset 0 0 0 1px var(--line); }
        .legend-row:hover { background: #FFF8EC; }
        .legend-swatch { width: 14px; height: 14px; border-radius: 4px; }
        .legend-row b { font-size: 22px; line-height: 1; color: var(--forest); }
        .legend-pct { color: var(--muted); font-weight: 700; min-width: 42px; text-align: right; }
        .legend-bar { grid-column: 2 / -1; height: 8px; background: #F3E6C8; border-radius: 999px; overflow: hidden; }
        .legend-bar span { display: block; height: 100%; border-radius: 999px; }
        .suggest-only { display: flex; flex-direction: column; justify-content: center; gap: 6px; background: #F7F4EA; border: 1px solid #E0D3B0; border-radius: 16px; padding: 16px; text-decoration: none; color: inherit; }
        .suggest-only b { font-size: 36px; line-height: 1; color: var(--forest); }
        .suggest-only small { color: var(--muted); }
        .admin-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 18px; }
        .admin-stat { display: flex; gap: 12px; align-items: center; border-radius: 16px; padding: 14px; min-height: 88px; text-decoration: none; color: inherit; }
        .admin-stat .bubble { width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; color: #fff; flex: none; }
        .admin-stat b { display: block; margin-top: 2px; font-size: 28px; line-height: 1.1; color: var(--forest); }
        .admin-stat[aria-current="true"] { box-shadow: inset 0 0 0 2px var(--forest); }
        .tone-wait { background: #FFF8E8; border: 1px solid #E6D3A1; }
        .tone-wait .bubble { background: #8C7040; }
        .tone-work { background: #EAF6EF; border: 1px solid #B7DCC8; }
        .tone-work .bubble { background: #2E7D55; }
        .tone-done { background: #E7F0EC; border: 1px solid #B7CDC2; }
        .tone-done .bubble { background: #153D31; }
        .tone-idea { background: #F7F4EA; border: 1px solid #E0D3B0; }
        .tone-idea .bubble { background: #8C7040; }
        .range-bar { display: flex; gap: 12px; align-items: end; flex-wrap: wrap; background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 12px; margin-bottom: 14px; }
        .range-bar label { display: grid; gap: 6px; font-size: 14px; font-weight: 700; color: var(--forest); }
        .range-bar input { min-height: 44px; }
        .range-label, .range-clear { margin: 0 0 14px; color: var(--muted); }
        .admin-table { width: 100%; border-collapse: collapse; background: #fff; border: 1px solid var(--line); border-radius: 16px; overflow: hidden; }
        .admin-table th, .admin-table td { text-align: left; padding: 12px 14px; border-bottom: 1px solid var(--line); vertical-align: top; }
        .admin-table th { color: var(--forest); font-size: 14px; background: #FFF6E4; }
        .admin-table tr:last-child td { border-bottom: 0; }
        .admin-table a { font-weight: 700; }
        .admin-filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
        .admin-filters a { text-decoration: none; border-radius: 999px; padding: 8px 12px; min-height: 44px; display: inline-flex; align-items: center; border: 1px solid var(--line); background: #fff; font-weight: 700; }
        .admin-filters a[aria-current="true"] { background: var(--forest); color: #fff; }
        .status-tag { display: inline-flex; align-items: center; border-radius: 999px; padding: 4px 10px; font-size: 13px; font-weight: 700; white-space: nowrap; }
        .status-1, .status-tag.status-1 { background: #FFF4D6; color: #6B5420; }
        .status-2 { background: #E5F4EC; color: #145C38; }
        .status-3 { background: #E4EEE9; color: #153D31; }
        .work-card { background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 16px; }
        .work-card h3 { margin: 0 0 8px; color: var(--forest); }
        .work-card h3 + p + h3 { margin-top: 18px; }
        .form-split { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .span-2 { grid-column: 1 / -1; }
        .choice-grid { border: 0; margin: 0 0 16px; padding: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .choice-grid legend { grid-column: 1 / -1; font-weight: 700; color: var(--forest); padding: 0; }
        .choice { display: flex; gap: 12px; align-items: flex-start; border: 1px solid var(--line); border-radius: 16px; padding: 14px; background: #fff; cursor: pointer; }
        .choice:has(input:checked) { border-color: var(--gold); background: #FFF6DE; }
        .choice input { width: 18px; height: 18px; margin-top: 3px; }
        .choice b { display: block; color: var(--forest); }
        .choice small { display: block; color: var(--muted); margin-top: 4px; }
        .detail-grid { display: grid; grid-template-columns: 1.4fr .8fr; gap: 14px; margin-bottom: 16px; }
        .meta-list { display: grid; gap: 10px; margin: 0; }
        .meta-list div { display: grid; gap: 2px; }
        .meta-list dt { color: var(--muted); font-size: 13px; }
        .meta-list dd { margin: 0; font-weight: 700; }
        .row-actions { display: flex; gap: 10px; align-items: center; white-space: nowrap; }
        .row-actions form { margin: 0; }
        .text-button { background: transparent; color: #8F3A32; border: 0; padding: 0; min-height: 0; font-weight: 700; }
        .button.danger { background: #8F3A32; }
        .check-grid { display: grid; gap: 8px; }
        .check-grid label { font-weight: 500; }
        .icon { display: block; }
        .assignee { display: block; line-height: 1.45; }
        .rank-block { margin-top: 22px; }
        .rank-block h3 { margin: 0; color: var(--forest); }
        .rank-block .hint { display: block; margin: 2px 0 8px; }
        .staff-list { min-height: 240px; margin-top: 8px; }
        @media (max-width: 900px) {
            .overview, .chart-card, .admin-stats, .form-split, .choice-grid, .detail-grid { grid-template-columns: 1fr 1fr; }
            .chart-card h3, .chart-card .chart-note { grid-column: 1 / -1; }
            .admin-nav-end { margin-left: 0; }
        }
        @media (max-width: 640px) {
            .overview, .chart-card, .admin-stats, .form-split, .choice-grid, .detail-grid { grid-template-columns: 1fr; }
        }
    </style>
    <div class="admin-shell">
    <nav class="admin-nav" aria-label="เมนูผู้ดูแล">
        <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>@include('admin.partials.icon', ['name' => 'home']) ภาพรวม</a>
        <a href="{{ route('admin.complaints.index') }}" @if(request()->routeIs('admin.complaints.*')) aria-current="page" @endif>@include('admin.partials.icon', ['name' => 'inbox']) ข้อร้องเรียน</a>
        <a href="{{ route('admin.suggestions.index') }}" @if(request()->routeIs('admin.suggestions.*')) aria-current="page" @endif>@include('admin.partials.icon', ['name' => 'message']) ข้อเสนอแนะ</a>
        @if(auth('portal')->user()?->isAdmin())
            <a href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>@include('admin.partials.icon', ['name' => 'users']) สิทธิผู้ใช้งาน</a>
            <a href="{{ route('admin.executives.index') }}" @if(request()->routeIs('admin.executives.*')) aria-current="page" @endif>@include('admin.partials.icon', ['name' => 'seat']) ผู้บริหาร</a>
            <a href="{{ route('admin.categories.index') }}" @if(request()->routeIs('admin.categories.*')) aria-current="page" @endif>@include('admin.partials.icon', ['name' => 'tag']) ประเภทข้อร้องเรียน</a>
            <a href="{{ route('admin.logins.index') }}" @if(request()->routeIs('admin.logins.*')) aria-current="page" @endif>@include('admin.partials.icon', ['name' => 'clock']) ประวัติเข้าใช้งาน</a>
        @endif
        <div class="admin-nav-end">
            <a href="{{ route('home') }}">@include('admin.partials.icon', ['name' => 'home']) กลับหน้าหลัก</a>
            <form method="post" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">@include('admin.partials.icon', ['name' => 'logout']) ออกจากระบบ</button>
            </form>
        </div>
    </nav>
    @if(session('status'))<div class="alert">{{ session('status') }}</div>@endif
    @yield('admin')
    </div>
@endsection
