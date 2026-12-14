@extends('admin.layout')

@section('title', $post ? 'แก้ไขตำแหน่งผู้บริหาร' : 'เพิ่มตำแหน่งผู้บริหาร')

@section('admin')
    <h2>{{ $post ? 'แก้ไขตำแหน่งผู้บริหาร' : 'เพิ่มตำแหน่งผู้บริหาร' }}</h2>
    <form class="form-card" method="post" action="{{ $post ? route('admin.executives.update', $post->id) : route('admin.executives.store') }}" style="margin-top: 16px;">
        @csrf
        @if($post) @method('PUT') @endif
        <div class="field">
            <label for="ext_id">กลุ่มตำแหน่ง</label>
            <select id="ext_id" name="ext_id" required>
                <option value="">เลือกกลุ่มตำแหน่ง</option>
                @foreach($ranks as $extId => $label)
                    <option value="{{ $extId }}" @selected((string) old('ext_id', $post->extID ?? '') === (string) $extId)>{{ $label }}</option>
                @endforeach
            </select>
            <span class="hint">กลุ่มคณบดีเห็นรายชื่อผู้บริหารทั้งหมดในหน้าแจ้งผลการดำเนินการ</span>
            @error('ext_id')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="position">ชื่อตำแหน่ง</label>
            <input id="position" name="position" value="{{ old('position', $post->position ?? '') }}" maxlength="255" required placeholder="เช่น รองคณบดีฝ่ายบริหาร">
            @error('position')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="username">ผู้ดำรงตำแหน่ง</label>
            <input id="staff-search" type="text" placeholder="ค้นหาจากชื่อหรือนามสกุล" autocomplete="off" aria-label="ค้นหาจากชื่อหรือนามสกุล">
            <select id="username" class="staff-list" name="username" size="8" required>
                @foreach($people as $person)
                    <option value="{{ $person['username'] }}" @selected((string) old('username', $post->username ?? '') === $person['username'])>{{ $person['label'] }}</option>
                @endforeach
            </select>
            <span class="hint">เลือกจากชื่อและนามสกุลของบุคลากร การเปลี่ยนคนมีผลกับรายชื่อที่เลือกได้ในคำร้องใหม่ เรื่องที่มอบหมายไว้แล้วยังอยู่กับคนเดิมจนกว่าจะกำหนดผู้ดูแลใหม่</span>
            @error('username')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="actions">
            <button type="submit">บันทึก</button>
            <a class="button secondary" href="{{ route('admin.executives.index') }}">ยกเลิก</a>
        </div>
    </form>
    <script>
        const staffSearch = document.getElementById('staff-search');
        const staffList = document.getElementById('username');
        const staffOptions = [...staffList.options].map((option) => ({
            value: option.value,
            text: option.text,
            selected: option.selected,
        }));
        staffSearch.addEventListener('input', () => {
            const query = staffSearch.value.trim().toLowerCase();
            const selected = staffList.value;
            staffList.replaceChildren();
            staffOptions.forEach((option) => {
                if (query !== '' && !option.text.toLowerCase().includes(query) && option.value !== selected) {
                    return;
                }
                const item = new Option(option.text, option.value, false, option.value === selected);
                staffList.add(item);
            });
        });
    </script>
@endsection
