@extends('layouts.app')

@section('title', 'ข้อร้องเรียน')

@push('head')
    <style>
        .field .hint { margin: 0 0 8px; }
    </style>
@endpush

@section('content')
    <div class="form-card">
        <div class="eyebrow">ข้อร้องเรียน</div>
        <h2>รับเรื่องร้องเรียน</h2>
        <p class="lead">เล่าเรื่องที่เกิดขึ้นก่อน แล้วเลือกประเภทคำร้อง ชื่อ โทรศัพท์ และอีเมลกรอกเมื่อต้องการให้คณะติดต่อกลับ</p>
        <form method="post" action="{{ route('complaints.store') }}" style="margin-top: 22px;">
            @csrf
            @php $examples = config('complain.category_examples', []); @endphp
            <div class="field">
                <label for="detail">เล่าเรื่องที่เกิดขึ้น</label>
                <p class="hint" id="detail-hint">บอกว่าเกิดอะไรขึ้น ที่ไหน และเมื่อไร</p>
                <textarea id="detail" name="detail" required aria-describedby="detail-hint">{{ old('detail') }}</textarea>
                @error('detail')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="cat_id">ประเภทคำร้อง</label>
                <select id="cat_id" name="cat_id" required>
                    <option value="">เลือกประเภท</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" data-example="{{ $examples[$category->id] ?? '' }}" @selected(old('cat_id') == $category->id)>{{ $category->title_name }}@if(!empty($examples[$category->id])) — {{ $examples[$category->id] }}@endif</option>
                    @endforeach
                </select>
                <p class="hint" id="category-hint">เปิดรายการแล้วดูตัวอย่างท้ายชื่อแต่ละประเภท</p>
                @error('cat_id')<div class="error">{{ $message }}</div>@enderror
            </div>
            <h3 style="margin: 22px 0 12px; font-size: 1.15rem;">ข้อมูลติดต่อกลับ <span class="hint">ไม่บังคับ</span></h3>
            <div class="field">
                <label for="name">ผู้ส่งเรื่อง</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="255">
            </div>
            <div class="field">
                <label for="type_id">ประเภทผู้ส่ง</label>
                <select id="type_id" name="type_id">
                    <option value="">เลือกประเภท</option>
                    @foreach ($senderTypes as $id => $label)
                        <option value="{{ $id }}" @selected(old('type_id') == $id)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="tel">โทรศัพท์</label>
                <input id="tel" type="text" name="tel" value="{{ old('tel') }}" maxlength="255">
            </div>
            <div class="field">
                <label for="email">อีเมล</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255">
                @error('email')<div class="error">{{ $message }}</div>@enderror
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
    <script>
        (function () {
            var select = document.getElementById('cat_id');
            var hint = document.getElementById('category-hint');
            if (!select || !hint) return;
            var show = function () {
                var example = select.selectedOptions[0] ? select.selectedOptions[0].getAttribute('data-example') : '';
                hint.textContent = example || 'เปิดรายการแล้วดูตัวอย่างท้ายชื่อแต่ละประเภท';
            };
            select.addEventListener('change', show);
            show();
        })();
    </script>
@endpush
