@if($canReadSuggestions ?? false)
    <nav class="exec-menu" aria-label="เมนูผู้บริหาร">
        <a href="{{ route('staff.home') }}" @if(request()->routeIs('staff.home')) aria-current="page" @endif>คำร้องของฉัน</a>
        <a href="{{ route('staff.suggestions') }}" @if(request()->routeIs('staff.suggestions')) aria-current="page" @endif>ข้อเสนอแนะ</a>
    </nav>
    <style>
        .exec-menu { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
        .exec-menu a {
            display: inline-flex;
            align-items: center;
            min-height: 40px;
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--forest);
            font-weight: 700;
            text-decoration: none;
        }
        .exec-menu a[aria-current="page"] { background: var(--forest); color: #fff; border-color: var(--forest); }
    </style>
@endif
