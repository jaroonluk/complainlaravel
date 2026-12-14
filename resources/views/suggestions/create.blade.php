@extends('layouts.app')

@section('title', 'ข้อเสนอแนะ')

@section('content')
    <div class="form-card">
        <div class="eyebrow">ข้อเสนอแนะ-ติชม</div>
        <h2>ข้อความถึงคณบดี</h2>
        <form method="post" action="{{ route('suggestions.store') }}" style="margin-top: 22px;">
            @csrf
            <div class="field">
                <label for="name">ผู้ส่งเรื่อง <span class="hint">ไม่บังคับ</span></label>
                <input id="name" type="text" name="name" value="{{ old('name') }}">
            </div>
            <div class="field">
                <label for="tel">โทรศัพท์</label>
                <input id="tel" type="text" name="tel" value="{{ old('tel') }}" placeholder="หากประสงค์ให้ทางคณะฯ ติดต่อกลับ">
            </div>
            <div class="field">
                <label for="email">อีเมล</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="หากประสงค์ให้ทางคณะฯ ติดต่อกลับ">
                @error('email')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="detail">ข้อความ</label>
                <textarea id="detail" name="detail" required>{{ old('detail') }}</textarea>
                @error('detail')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>รหัสป้องกันสแปม</label>
                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                @error('g-recaptcha-response')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="actions">
                <button type="submit">ส่งเรื่อง</button>
                <a class="button secondary" href="{{ route('home') }}">กลับหน้าหลัก</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush
