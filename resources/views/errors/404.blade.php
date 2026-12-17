@extends('layouts.app')

@section('title', 'ไม่พบหน้า')

@section('content')
    <div class="form-card">
        <h2>ไม่พบหน้าที่ต้องการ</h2>
        <p class="lead">ลิงก์อาจหมดอายุ หรือเลขที่เรื่องไม่ถูกต้อง</p>
        <div class="actions" style="margin-top: 20px;">
            <a class="button" href="{{ route('home') }}">กลับหน้าหลัก</a>
        </div>
    </div>
@endsection
