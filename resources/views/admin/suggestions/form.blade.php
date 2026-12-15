@extends('admin.layout')

@section('title', $suggestion->exists ? 'แก้ไขข้อเสนอแนะ' : 'เพิ่มข้อเสนอแนะ')

@section('admin')
    <div class="page-head">
        <div>
            <h2>{{ $suggestion->exists ? 'แก้ไขข้อเสนอแนะ' : 'เพิ่มข้อเสนอแนะ' }}</h2>
        </div>
        <a class="button secondary" href="{{ route('admin.suggestions.index') }}">กลับรายการ</a>
    </div>
    <form class="work-card form-split" method="post" action="{{ $suggestion->exists ? route('admin.suggestions.update', $suggestion) : route('admin.suggestions.store') }}">
        @csrf
        @if($suggestion->exists) @method('PUT') @endif
        <label>วันที่
            <input type="date" name="write_date" value="{{ old('write_date', optional($suggestion->write_date)->timezone('Asia/Bangkok')->toDateString()) }}" required>
        </label>
        <label>ชื่อผู้ส่ง
            <input type="text" name="name" value="{{ old('name', $suggestion->name) }}" maxlength="255">
        </label>
        <label>โทรศัพท์
            <input type="text" name="tel" value="{{ old('tel', $suggestion->tel) }}" maxlength="100">
        </label>
        <label>อีเมล
            <input type="email" name="email" value="{{ old('email', $suggestion->email) }}" maxlength="100">
            @error('email')<span class="error">{{ $message }}</span>@enderror
        </label>
        <label class="span-2">ข้อความ
            <textarea name="detail" required maxlength="5000">{{ old('detail', $suggestion->detail) }}</textarea>
            @error('detail')<span class="error">{{ $message }}</span>@enderror
        </label>
        <div class="actions span-2">
            <button type="submit">บันทึก</button>
        </div>
    </form>
@endsection
