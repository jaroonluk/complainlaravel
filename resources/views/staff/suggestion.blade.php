@extends('layouts.app')

@section('title', 'ข้อเสนอแนะ')

@section('content')
    <div class="form-card">
        <div class="eyebrow">ข้อเสนอแนะ-ติชม</div>
        <h2>ข้อความที่ส่งถึงคณบดี</h2>
        <table>
            <tr><th>ผู้ส่งเรื่อง</th><td>{{ $suggestion->name ?: 'ไม่ระบุชื่อ' }}</td></tr>
            <tr><th>อีเมล</th><td>{{ $suggestion->email ?: '-' }}</td></tr>
            <tr><th>โทรศัพท์</th><td>{{ $suggestion->tel ?: '-' }}</td></tr>
            <tr><th>วันที่</th><td>{{ \App\Support\ThaiDate::format($suggestion->write_date) }}</td></tr>
            <tr><th>ข้อความ</th><td style="white-space: pre-wrap;">{{ $suggestion->detail }}</td></tr>
        </table>
    </div>
@endsection
