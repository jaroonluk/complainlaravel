@extends('layouts.app')

@section('title', 'ส่งเรื่องแล้ว')

@section('content')
    <div class="form-card">
        <div class="eyebrow">ส่งเรื่องแล้ว</div>
        <h2>รับข้อร้องเรียนเรียบร้อย</h2>
        <p class="lead">เก็บเลขที่นี้ไว้เพื่อติดตามผล ระบบส่งต่อให้ผู้รับผิดชอบตามประเภทเรื่องแล้ว</p>
        <p class="ticket">{{ $complaint->idsearch }}</p>
        <p class="lead">วันที่ส่งเรื่อง {{ \App\Support\ThaiDate::format($complaint->write_date) }}</p>
        <div class="actions">
            <a class="button" href="{{ route('status', ['idsearch' => $complaint->idsearch]) }}">ติดตามสถานะ</a>
            <a class="button secondary" href="{{ route('home') }}">กลับหน้าหลัก</a>
        </div>
    </div>
@endsection
