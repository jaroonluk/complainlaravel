@extends('layouts.app')

@section('title', 'ส่งข้อเสนอแนะแล้ว')

@push('head')
    <style>
        .sent-note { margin: 0; max-width: 40rem; }
        .sent-actions { margin-top: 22px; }
    </style>
@endpush

@section('content')
    <div class="form-card">
        <div class="eyebrow">ข้อเสนอแนะ-ติชม</div>
        @if(session()->has('mail_sent') && ! session('mail_sent'))
            <h2>บันทึกข้อเสนอแนะแล้ว</h2>
            <p class="lead sent-note">ข้อความถูกบันทึกในระบบแล้ว แต่ส่งอีเมลถึงผู้รับผิดชอบไม่สำเร็จ</p>
        @else
            <h2>ส่งข้อความเรียบร้อยแล้ว</h2>
            <p class="lead sent-note">คณะได้รับข้อเสนอแนะของท่านแล้ว และแจ้งผู้รับผิดชอบทางอีเมล</p>
        @endif
        <div class="actions sent-actions">
            <a class="button" href="{{ route('home') }}">กลับหน้าหลัก</a>
        </div>
    </div>
@endsection
