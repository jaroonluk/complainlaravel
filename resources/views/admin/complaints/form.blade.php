@extends('admin.layout')

@section('title', $complaint->exists ? 'แก้ไขข้อร้องเรียน' : 'เพิ่มข้อร้องเรียน')

@section('admin')
    <div class="page-head">
        <div>
            <h2>{{ $complaint->exists ? 'แก้ไขข้อร้องเรียน' : 'เพิ่มข้อร้องเรียน' }}</h2>
            @if($complaint->exists)
                <p class="lead">เลขที่ {{ $complaint->idsearch }} · {{ \App\Support\ThaiDate::format($complaint->write_date) }}</p>
            @endif
        </div>
    </div>
    <form class="work-card" method="post" action="{{ $complaint->exists ? route('admin.complaints.update', $complaint) : route('admin.complaints.store') }}">
        @csrf
        @if($complaint->exists)
            @method('PUT')
        @endif
        <div class="form-split">
            <div class="field">
                <label for="cat_id">ประเภทที่ร้องเรียน</label>
                <select id="cat_id" name="cat_id" required>
                    <option value="">เลือกประเภท</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('cat_id', $complaint->cat_id) == $category->id)>{{ $category->title_name }}</option>
                    @endforeach
                </select>
                @error('cat_id')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="type_id">ประเภทผู้ส่ง</label>
                <select id="type_id" name="type_id">
                    <option value="">เลือกประเภท</option>
                    @foreach($senderTypes as $id => $label)
                        <option value="{{ $id }}" @selected(old('type_id', $complaint->type_id) == $id)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="name">ผู้ส่งเรื่อง <span class="hint">ไม่บังคับ</span></label>
                <input id="name" type="text" name="name" value="{{ old('name', $complaint->name) }}" maxlength="255">
            </div>
            <div class="field">
                <label for="tel">โทรศัพท์</label>
                <input id="tel" type="text" name="tel" value="{{ old('tel', $complaint->tel) }}" maxlength="255">
            </div>
            <div class="field span-2">
                <label for="email">อีเมล</label>
                <input id="email" type="email" name="email" value="{{ old('email', $complaint->email) }}" maxlength="255">
                @error('email')<div class="error">{{ $message }}</div>@enderror
            </div>
            @if($complaint->exists)
                <div class="field">
                    <label for="status">สถานะการดำเนินงาน</label>
                    <select id="status" name="status" required>
                        @foreach(['1' => 'รับเรื่องร้องเรียน', '2' => 'อยู่ระหว่างดำเนินการ', '3' => 'ดำเนินการเรียบร้อย'] as $code => $label)
                            <option value="{{ $code }}" @selected(old('status', $complaint->status) == $code)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')<div class="error">{{ $message }}</div>@enderror
                </div>
            @endif
        </div>
        <div class="field">
            <label for="detail">รายละเอียดเรื่องที่เสนอ</label>
            <textarea id="detail" name="detail" required>{{ old('detail', $complaint->detail) }}</textarea>
            @error('detail')<div class="error">{{ $message }}</div>@enderror
        </div>
        @if($complaint->exists)
            <div class="field">
                <label for="notification_detail">ผลการดำเนินการ</label>
                <textarea id="notification_detail" name="notification_detail">{{ old('notification_detail', $complaint->notification_detail) }}</textarea>
            </div>
        @else
            <fieldset class="choice-grid">
                <legend>วิธีนำเรื่องเข้าสู่ระบบ</legend>
                <label class="choice">
                    <input type="radio" name="entry_mode" value="review" @checked(old('entry_mode', 'review') === 'review')>
                    <span>
                        <b>ส่งให้ผู้บริหารพิจารณา</b>
                        <small>สถานะรับเรื่องร้องเรียน และแจ้งผู้รับผิดชอบตามประเภทเรื่อง</small>
                    </span>
                </label>
                <label class="choice">
                    <input type="radio" name="entry_mode" value="approved" @checked(old('entry_mode') === 'approved')>
                    <span>
                        <b>บันทึกเป็นอนุมัติแล้ว</b>
                        <small>เข้าสู่ระบบทันที สถานะดำเนินการเรียบร้อย</small>
                    </span>
                </label>
            </fieldset>
            @error('entry_mode')<div class="error">{{ $message }}</div>@enderror
        @endif
        <div class="actions">
            <button type="submit">@include('admin.partials.icon', ['name' => $complaint->exists ? 'check' : 'plus']) {{ $complaint->exists ? 'บันทึกการแก้ไข' : 'เพิ่มข้อร้องเรียน' }}</button>
            <a class="button secondary" href="{{ $complaint->exists ? route('admin.complaints.show', $complaint) : route('admin.dashboard') }}">ยกเลิก</a>
        </div>
    </form>
@endsection
