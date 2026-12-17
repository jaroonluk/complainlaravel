<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'รับเรื่องร้องเรียน') · คณะวิทยาศาสตร์</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #2C2416;
            --muted: #7A6848;
            --paper: #FFF8EC;
            --card: #FFFFFF;
            --line: #F0E2C4;
            --forest: #6B4510;
            --leaf: #8A5208;
            --gold: #E8B423;
            --danger: #9f2d2d;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "IBM Plex Sans Thai", sans-serif;
            font-size: 16px;
            line-height: 1.6;
            color: var(--ink);
            background: linear-gradient(180deg, #FFEFC4 0px, var(--paper) 280px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        :focus-visible { outline: 3px solid var(--forest); outline-offset: 3px; }
        header.site :focus-visible { outline-color: #3E2A08; }
        .skip {
            position: absolute; left: 16px; top: -48px; z-index: 20;
            background: #fff; color: var(--forest); padding: 8px 16px; border-radius: 8px;
        }
        .skip:focus { top: 8px; }
        a { color: inherit; }
        .wrap { width: min(1200px, calc(100% - 32px)); margin: 0 auto; }
        header.site {
            background: linear-gradient(90deg, #F6D35A 0%, #E8B423 55%, #D9A21A 100%);
            color: #3E2A08;
            position: relative;
            box-shadow: inset 0 -3px 0 #8A5208;
        }
        .bar {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            min-height: 72px;
            padding: 8px 0;
        }
        .brand { display: flex; gap: 12px; align-items: center; text-decoration: none; color: inherit; }
        .seal {
            width: 48px; height: 48px; border-radius: 50%;
            object-fit: cover; background: #111;
        }
        .nav-toggle {
            display: none;
            width: 44px; height: 44px; padding: 0;
            border: 1px solid rgba(62, 42, 8, .35);
            border-radius: 10px;
            background: transparent;
            color: #3E2A08;
            align-items: center; justify-content: center;
        }
        .tracker { margin: 8px 0 22px; }
        .tracker-summary {
            display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap;
            margin-bottom: 14px; color: var(--muted);
        }
        .tracker-summary strong { color: var(--forest); }
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; list-style: none; margin: 0; padding: 0; }
        .step {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 14px 12px 16px;
            background: #FFF9EE;
            text-align: center;
        }
        .step .icon {
            width: 46px; height: 46px; margin: 0 auto 8px;
            border-radius: 50%; display: grid; place-items: center;
            background: #F8E7C4; color: #8A6840;
        }
        .step img.badge { width: 28px; height: 28px; display: block; margin: 8px auto 0; }
        .step b { display: block; }
        .step small { color: var(--muted); }
        .step.done { background: #FFF6DE; border-color: #E8D7A4; }
        .step.done .icon { background: var(--leaf); color: white; }
        .step.current { background: #fff8ea; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(197, 146, 44, .25); }
        .step.current .icon { background: var(--gold); color: #3a2a08; }
        .step .now {
            display: inline-block; margin-top: 8px;
            background: var(--forest); color: #f7f3e8;
            border-radius: 999px; padding: 2px 8px; font-size: .78rem; font-weight: 700;
        }
        @media (max-width: 800px) {
            .steps { grid-template-columns: 1fr; }
        }
        .brand small { display: block; opacity: .8; font-size: 13px; line-height: 1.3; }
        .brand strong { font-size: 16px; font-weight: 600; }
        .site-nav { display: flex; gap: 4px; flex-wrap: wrap; }
        .site-nav a {
            text-decoration: none;
            padding: 8px 12px;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            color: #3E2A08;
        }
        .site-nav a:hover { background: rgba(62, 42, 8, .08); }
        .site-nav a[aria-current="page"] { background: rgba(62, 42, 8, .14); }
        .site-nav a.nav-login {
            gap: 8px;
            margin-left: 4px;
            background: #3E2A08;
            color: #FFF8E8;
            font-weight: 700;
        }
        .site-nav a.nav-login:hover { background: #5C3808; color: #FFF8E8; }
        main { padding: 32px 0 48px; flex: 1; }
        .hero {
            display: grid;
            grid-template-columns: 1.4fr .8fr;
            gap: 22px;
            align-items: stretch;
            margin-bottom: 22px;
        }
        .panel, .card, .form-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 22px;
            box-shadow: 0 16px 40px rgba(107, 69, 16, .08);
        }
        .panel { padding: 32px; }
        .eyebrow { color: var(--leaf); font-weight: 700; letter-spacing: .08em; font-size: .82rem; }
        h1 { font-size: clamp(2rem, 4vw, 3.2rem); line-height: 1.15; margin: 8px 0 12px; }
        h2 { margin: 0 0 8px; font-size: 1.7rem; }
        p.lead { font-size: 1.08rem; color: var(--muted); margin: 0; }
        .stats { display: grid; gap: 12px; padding: 22px; }
        .stat { padding: 14px 16px; border-radius: 16px; background: #FFF6E4; }
        .stat b { display: block; font-size: 1.2rem; }
        .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .card { padding: 22px; text-decoration: none; display: block; min-height: 160px; }
        .card:hover { transform: translateY(-2px); border-color: #E4C98A; }
        .card span { display: inline-block; color: var(--gold); font-weight: 700; font-size: .85rem; }
        .card h3 { margin: 8px 0; font-size: 1.35rem; }
        .card p { margin: 0; color: var(--muted); }
        .form-card { padding: 28px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        .field { margin-bottom: 16px; }
        input[type="text"], input[type="email"], input[type="date"], select, textarea {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px 14px;
            font: inherit;
            background: #fff;
        }
        textarea { min-height: 150px; resize: vertical; }
        .hint { color: var(--muted); font-weight: 400; font-size: .92rem; }
        .error { color: var(--danger); font-size: .92rem; margin-top: 6px; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        button, .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            background: var(--leaf);
            color: white;
            font: inherit;
            font-weight: 700;
            line-height: 1.3;
            border-radius: 999px;
            padding: 12px 20px;
            text-decoration: none;
            cursor: pointer;
        }
        .button.secondary { background: transparent; color: var(--forest); border: 1px solid var(--line); }
        .alert {
            background: #FFF6DE;
            border: 1px solid #E8D7A4;
            color: var(--forest);
            border-radius: 16px;
            padding: 14px 16px;
            margin-bottom: 16px;
        }
        .alert.warn { background: #fff6e8; border-color: #f0d7a2; }
        .ticket {
            font-size: 2rem;
            letter-spacing: .08em;
            font-weight: 700;
            color: var(--forest);
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 10px; vertical-align: top; border-bottom: 1px solid var(--line); }
        .status-pill {
            display: inline-flex; gap: 8px; align-items: center;
            background: #FFF6E4; border-radius: 999px; padding: 6px 10px;
        }
        .status-pill img { width: 28px; height: 28px; }
        .legend { display: grid; gap: 8px; margin-top: 18px; color: var(--muted); }
        .legend div { display: flex; gap: 8px; align-items: center; }
        .legend img { width: 26px; }
        .check-list { max-height: 240px; overflow: auto; border: 1px solid var(--line); border-radius: 12px; padding: 10px 12px; }
        .check-list label { font-weight: 500; }
        footer.site-foot {
            background: var(--forest);
            color: #FFF4D8;
            margin-top: auto;
        }
        .foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px 32px;
            flex-wrap: wrap;
            padding: 20px 0;
        }
        .foot p { margin: 0; font-size: 14px; line-height: 1.6; }
        .foot strong { color: #fff; font-weight: 600; }
        .foot a { color: #F5F8F6; }
        .foot nav { display: flex; gap: 8px 16px; flex-wrap: wrap; }
        @media (max-width: 980px) {
            .nav-toggle { display: inline-flex; }
            .site-nav {
                display: none;
                position: absolute;
                left: 0; right: 0; top: 100%;
                background: #E8B423;
                padding: 8px 16px 16px;
                flex-direction: column;
                border-top: 1px solid rgba(255,255,255,.12);
            }
            .site-nav.is-open { display: flex; }
        }
        @media (max-width: 800px) {
            .hero, .grid { grid-template-columns: 1fr; }
            .foot { align-items: flex-start; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; scroll-behavior: auto !important; }
        }
    </style>
    @stack('head')
</head>
<body>
<a class="skip" href="#main">ข้ามไปยังเนื้อหาหลัก</a>
<header class="site">
    <div class="wrap bar">
        <a class="brand" href="{{ route('home') }}">
            <img class="seal" src="{{ asset('images/faculty-seal.png') }}" alt="ตราสัญลักษณ์คณะวิทยาศาสตร์ มหาวิทยาลัยขอนแก่น">
            <div>
                <small>คณะวิทยาศาสตร์ มหาวิทยาลัยขอนแก่น</small>
                <strong>ระบบรับเรื่องร้องเรียน</strong>
            </div>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-menu">
            <span class="sr-only">เปิดเมนู</span>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
        <nav id="site-menu" class="site-nav" aria-label="เมนูหลัก">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>หน้าหลัก</a>
            <a href="{{ route('complaints.create') }}" @if(request()->routeIs('complaints.create')) aria-current="page" @endif>ร้องเรียน</a>
            <a href="{{ route('status') }}" @if(request()->routeIs('status')) aria-current="page" @endif>ติดตามผล</a>
            <a href="{{ route('suggestions.create') }}" @if(request()->routeIs('suggestions.create')) aria-current="page" @endif>ข้อเสนอแนะ</a>
            @auth('portal')
                @if(auth('portal')->user()->role === \App\Models\PortalUser::ROLE_EXECUTIVE)
                    <a class="nav-login" href="{{ route('staff.home') }}">คำร้องของฉัน</a>
                @else
                    <a class="nav-login" href="{{ route('admin.dashboard') }}">ผู้ดูแลระบบ</a>
                @endif
            @else
                <a class="nav-login" href="{{ route('admin.login') }}">เข้าสู่ระบบ</a>
            @endauth
        </nav>
    </div>
</header>
<main id="main" tabindex="-1">
    <div class="wrap">
        @if(session('executive_impersonator') && auth('portal')->user()?->isAdmin())
            <form class="alert" method="post" action="{{ route('admin.executives.stop') }}" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
                @csrf
                <span>กำลังตรวจสอบคำร้องในนาม {{ session('executive_impersonator_name') }}</span>
                <button type="submit">กลับหน้าผู้ดูแล</button>
            </form>
        @endif
        @yield('content')
    </div>
</main>
<footer class="site-foot">
    <div class="wrap foot">
        <p><strong>ระบบรับเรื่องร้องเรียน</strong><br>คณะวิทยาศาสตร์ มหาวิทยาลัยขอนแก่น</p>
        <nav aria-label="ท้ายหน้า">
            <a href="https://sc.kku.ac.th" target="_blank" rel="noopener">เว็บไซต์คณะวิทยาศาสตร์</a>
            <a href="https://kku.ac.th/th/privacy-policy/" target="_blank" rel="noopener">นโยบายความเป็นส่วนตัว</a>
            @auth('portal')
                @if(auth('portal')->user()->role === \App\Models\PortalUser::ROLE_EXECUTIVE)
                    <a href="{{ route('staff.home') }}">คำร้องของฉัน</a>
                @else
                    <a href="{{ route('admin.dashboard') }}">ผู้ดูแลระบบ</a>
                @endif
            @else
                <a href="{{ route('admin.login') }}">สำหรับผู้ดูแลระบบ</a>
            @endauth
        </nav>
        <p>© พ.ศ. {{ now()->year + 543 }} คณะวิทยาศาสตร์ มหาวิทยาลัยขอนแก่น</p>
    </div>
</footer>
<style>.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}</style>
@stack('scripts')
<script>
    (function () {
        var button = document.querySelector('.nav-toggle');
        var menu = document.getElementById('site-menu');
        if (!button || !menu) return;
        button.addEventListener('click', function () {
            var open = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', open ? 'false' : 'true');
            button.querySelector('.sr-only').textContent = open ? 'เปิดเมนู' : 'ปิดเมนู';
            menu.classList.toggle('is-open', !open);
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && menu.classList.contains('is-open')) {
                button.setAttribute('aria-expanded', 'false');
                button.querySelector('.sr-only').textContent = 'เปิดเมนู';
                menu.classList.remove('is-open');
                button.focus();
            }
        });
    })();
</script>
</body>
</html>
