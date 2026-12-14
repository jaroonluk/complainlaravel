@extends('layouts.app')

@section('title', 'เข้าสู่ระบบผู้ดูแล')

@section('content')
    <div class="form-card" style="max-width: 560px; margin: 0 auto;">
        <div class="eyebrow">ผู้ดูแลระบบ</div>
        <h2>เข้าสู่ระบบด้วย Google</h2>
        <p class="lead">สำหรับผู้ดูแล ผู้ใช้งานระบบ และผู้บริหารที่ได้รับสิทธิแล้ว การส่งข้อร้องเรียน ติดตามผล และส่งข้อเสนอแนะยังใช้งานได้โดยไม่ต้องเข้าสู่ระบบ</p>
        @error('google')<div class="error" style="margin-top: 16px;">{{ $message }}</div>@enderror
        <div class="actions" style="margin-top: 24px;">
            <a class="button" href="{{ route('admin.google.redirect') }}">เข้าสู่ระบบด้วย Google</a>
            <a class="button secondary" href="{{ route('home') }}">กลับหน้าหลัก</a>
        </div>
    </div>
@endsection
