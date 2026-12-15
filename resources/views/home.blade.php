@extends('layouts.app')

@section('title', 'หน้าหลัก')

@push('head')
    <style>
        .portal-hero {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(180px, .7fr);
            align-items: center;
            gap: 24px;
            min-height: 180px;
            padding: 28px 32px;
            border-radius: 16px;
            background:
                radial-gradient(380px 160px at 100% 0%, rgba(195, 162, 79, .35), transparent 70%),
                linear-gradient(115deg, #12382D 0%, #1C5C42 62%, #2E7D55 100%);
            box-shadow: 0 14px 32px rgba(21, 61, 49, .16);
        }
        .portal-kicker {
            margin: 0 0 8px;
            color: #E4C97A;
            font-size: 14px;
            font-weight: 600;
        }
        .portal-hero h1 {
            margin: 0;
            color: #fff;
            font-size: 32px;
            line-height: 1.35;
            font-weight: 700;
        }
        .portal-hero p { margin: 8px 0 0; max-width: 62ch; color: #E7EEEA; font-size: 16px; }
        .portal-login {
            display: inline-flex;
            align-items: center;
            margin-top: 18px;
            min-height: 44px;
            padding: 12px 18px;
            border-radius: 999px;
            background: #fff;
            color: #12382D;
            font-weight: 700;
            text-decoration: none;
        }
        .portal-login:hover { background: #f3f7f5; }
        .portal-art { justify-self: end; }
        .section { margin-top: 32px; }
        .section h2 {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0 0 16px;
            font-size: 24px;
            line-height: 1.4;
            color: var(--forest);
        }
        .section h2::before {
            content: "";
            width: 28px;
            height: 4px;
            border-radius: 99px;
            background: var(--gold);
            flex: none;
        }
        .service-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }
        .service-card {
            display: flex;
            flex-direction: column;
            min-height: 100%;
            padding: 24px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--card);
            color: var(--ink);
            text-decoration: none;
            border-top: 4px solid var(--leaf);
            box-shadow: 0 8px 24px rgba(21, 61, 49, .06);
            transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
        }
        .service-card:nth-child(2) { border-top-color: #1F6B48; }
        .service-card:nth-child(3) { border-top-color: #3D8F68; }
        .service-card:nth-child(4) { border-top-color: var(--gold); }
        .service-card:hover { transform: translateY(-2px); box-shadow: 0 14px 28px rgba(21, 61, 49, .12); }
        .service-card h3 { margin: 16px 0 8px; font-size: 18px; line-height: 1.4; }
        .service-card p { margin: 0; color: var(--muted); font-size: 14px; line-height: 1.6; flex: 1; }
        .service-cta { margin-top: 16px; font-size: 14px; font-weight: 600; color: var(--leaf); }
        .service-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: grid; place-items: center;
            background: #E8F2EC; color: var(--forest);
        }
        .service-card:nth-child(2) .service-icon { background: #E3F3EA; color: #1B6B45; }
        .service-card:nth-child(3) .service-icon { background: #E7F0EA; color: #153D31; }
        .service-card:nth-child(4) .service-icon { background: #F8F1DE; color: #7A5E16; }
        .service-card.primary { background: var(--forest); color: #F5F8F6; border-color: var(--gold); }
        .service-card.primary p, .service-card.primary .service-cta { color: #E7EEEA; }
        .service-card.primary .service-icon { background: rgba(255,255,255,.12); color: var(--gold); }
        .process-panel {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(21, 61, 49, .05);
        }
        .process {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0;
            list-style: none;
            margin: 0;
            padding: 0;
            position: relative;
        }
        .process::before {
            content: "";
            position: absolute;
            top: 20px;
            left: 22px;
            width: 75%;
            height: 3px;
            border-radius: 99px;
            background: linear-gradient(90deg, #153D31, #2E7D55 62%, #C3A24F);
        }
        .process li {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            min-width: 0;
            padding-right: 16px;
        }
        .process-mark {
            width: 44px;
            height: 44px;
            flex: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--forest);
            color: #fff;
            border: 3px solid #fff;
            box-shadow: 0 0 0 1px #C9DDD2;
            font-size: 16px;
            font-weight: 700;
            line-height: 1;
        }
        .process li:nth-child(2) .process-mark { background: #1F6B48; }
        .process li:nth-child(3) .process-mark { background: var(--leaf); }
        .process li:nth-child(4) .process-mark { background: var(--gold); color: #153D31; }
        .process strong { display: block; margin: 4px 0 0; font-size: 16px; line-height: 1.45; }
        .process-note { display: block; color: var(--muted); font-size: 14px; line-height: 1.55; }
        .trust {
            display: grid;
            gap: 16px;
            grid-template-columns: auto 1fr;
            align-items: center;
            padding: 24px;
            border: 1px solid #C9DDD2;
            border-radius: 16px;
            background: linear-gradient(90deg, #E7F3EC 0%, #fff 46%);
        }
        .trust .service-icon { background: var(--forest); color: #E4C97A; }
        .trust h2 { margin: 0 0 4px; }
        .trust p { margin: 0; color: var(--muted); font-size: 14px; }
        .trust a { color: var(--leaf); font-weight: 600; }
        @media (max-width: 1024px) {
            .service-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 800px) {
            .portal-hero { grid-template-columns: 1fr; max-height: none; min-height: 0; padding: 24px; }
            .portal-hero h1 { font-size: 28px; }
            .portal-art { display: none; }
            .service-grid, .process { grid-template-columns: 1fr; }
            .process { gap: 0; }
            .process::before { display: none; }
            .process li {
                display: grid;
                grid-template-columns: 44px minmax(0, 1fr);
                column-gap: 16px;
                row-gap: 2px;
                padding-bottom: 20px;
            }
            .process-mark { grid-row: 1 / span 2; }
            .process li:not(:last-child)::after {
                content: "";
                position: absolute;
                left: 20.5px;
                top: 44px;
                width: 3px;
                height: calc(100% - 44px);
                background: #C9DDD2;
            }
        }
    </style>
@endpush

@section('content')
    <section class="portal-hero" aria-labelledby="portal-title">
        <div>
            <p class="portal-kicker">ทุกความคิดเห็น มีความหมาย</p>
            <h1 id="portal-title">รับเรื่องร้องเรียนและข้อเสนอแนะถึงคณบดี</h1>
            <p>ร่วมสะท้อนปัญหาและส่งต่อความคิดเห็น เพื่อพัฒนาคณะวิทยาศาสตร์ มหาวิทยาลัยขอนแก่น ให้ดียิ่งขึ้น</p>
            @guest('portal')
                <a class="portal-login" href="{{ route('admin.login') }}">เข้าสู่ระบบสำหรับผู้ดูแลและผู้บริหาร</a>
            @endguest
        </div>
        <svg class="portal-art" width="168" height="120" viewBox="0 0 168 120" fill="none" aria-hidden="true">
            <rect x="8" y="18" width="78" height="84" rx="12" fill="#F5F8F6" stroke="#E4C97A" stroke-width="1.5"/>
            <path d="M22 40h50M22 54h38M22 68h44" stroke="#E7EEEA" stroke-width="1.5" stroke-linecap="round"/>
            <circle cx="112" cy="46" r="28" fill="#1C5C42" stroke="#E4C97A" stroke-width="1.5"/>
            <path d="M102 46h20M112 36v20" stroke="#F5F8F6" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M96 86c8-10 28-10 36 0" stroke="#E4C97A" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
    </section>

    <section class="section" aria-labelledby="services-title">
        <h2 id="services-title">บริการของระบบ</h2>
        <div class="service-grid">
            <a class="service-card primary" href="{{ route('complaints.create') }}">
                <span class="service-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M12 7v4"/><path d="M12 15h.01"/></svg>
                </span>
                <h3>ส่งข้อร้องเรียน</h3>
                <p>แจ้งปัญหาหรือเรื่องที่ต้องการให้ตรวจสอบ</p>
                <span class="service-cta">ส่งเรื่องร้องเรียน</span>
            </a>
            <a class="service-card" href="{{ route('status') }}">
                <span class="service-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="11" cy="11" r="6"/><path d="M16 16l4 4"/><path d="M8 11h6"/></svg>
                </span>
                <h3>ติดตามผลข้อร้องเรียน</h3>
                <p>ตรวจสอบสถานะและความคืบหน้าของเรื่องร้องเรียน</p>
                <span class="service-cta">ตรวจสอบสถานะ</span>
            </a>
            <a class="service-card" href="{{ route('suggestions.create') }}">
                <span class="service-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M6 7.5A3.5 3.5 0 0 1 9.5 4h5A3.5 3.5 0 0 1 18 7.5V12a3.5 3.5 0 0 1-3.5 3.5H11L7 19v-3.2A3.5 3.5 0 0 1 6 12z"/></svg>
                </span>
                <h3>ส่งข้อเสนอแนะ-ติชม</h3>
                <p>ร่วมเสนอความคิดเห็น คำแนะนำ และคำชื่นชมเพื่อพัฒนาการบริการ</p>
                <span class="service-cta">ส่งความคิดเห็น</span>
            </a>
            <a class="service-card" href="{{ config('complain.satisfaction_url') }}" target="_blank" rel="noopener">
                <span class="service-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="6" y="4" width="12" height="16" rx="2"/><path d="M9 9h6M9 13h6M9 16.5l1.2 1.2 2.3-2.4"/></svg>
                </span>
                <h3>ประเมินความพึงพอใจ</h3>
                <p>สะท้อนประสบการณ์และความพึงพอใจจากการใช้บริการ</p>
                <span class="service-cta">เริ่มประเมิน</span>
            </a>
        </div>
    </section>

    <section class="section" aria-labelledby="process-title">
        <h2 id="process-title">ขั้นตอนการดำเนินงาน</h2>
        <div class="process-panel">
        <ol class="process">
            <li>
                <span class="process-mark" aria-hidden="true">1</span>
                <strong>ส่งเรื่องร้องเรียน</strong>
                <span class="process-note">เล่าเรื่องที่เกิดขึ้นในแบบฟอร์ม</span>
            </li>
            <li>
                <span class="process-mark" aria-hidden="true">2</span>
                <strong>รับเรื่องและตรวจสอบ</strong>
                <span class="process-note">ระบบรับเรื่องและรอการพิจารณา</span>
            </li>
            <li>
                <span class="process-mark" aria-hidden="true">3</span>
                <strong>ดำเนินการตามกระบวนการ</strong>
                <span class="process-note">อยู่ระหว่างการดำเนินการ</span>
            </li>
            <li>
                <span class="process-mark" aria-hidden="true">4</span>
                <strong>แจ้งผลการดำเนินงาน</strong>
                <span class="process-note">ตรวจสอบผลได้จากเลขที่ข้อร้องเรียน</span>
            </li>
        </ol>
        </div>
    </section>

    <section class="section" aria-labelledby="privacy-title">
        <div class="trust">
            <span class="service-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 3.5l7 2.5v6.2c0 4.2-2.8 7.2-7 8.8-4.2-1.6-7-4.6-7-8.8V6z"/><path d="M9 12.2l2 2 4-4.2"/></svg>
            </span>
            <div>
                <h2 id="privacy-title">ความเป็นส่วนตัวของท่านคือสิ่งสำคัญ</h2>
                <p>ศึกษานโยบายการคุ้มครองข้อมูลส่วนบุคคลก่อนส่งข้อมูลผ่านระบบ <a href="https://kku.ac.th/th/privacy-policy/" target="_blank" rel="noopener">นโยบายความเป็นส่วนตัวของมหาวิทยาลัยขอนแก่น</a></p>
            </div>
        </div>
    </section>
@endsection
