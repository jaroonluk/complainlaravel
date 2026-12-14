@extends('admin.layout')

@section('title', $user->exists ? 'แก้ไขสิทธิ' : 'เพิ่มผู้ใช้งาน')

@section('admin')
    <h2>{{ $user->exists ? 'แก้ไขสิทธิผู้ใช้งาน' : 'เพิ่มผู้ใช้งาน' }}</h2>
    <form class="form-card" method="post" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" style="margin-top: 16px;">
        @csrf
        @if($user->exists) @method('PUT') @endif
        <div class="field">
            <label for="name">ชื่อ</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="email">อีเมล @kku.ac.th</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="role">สิทธิ</label>
            <select id="role" name="role" required>
                @foreach(\App\Models\PortalUser::roleOptions() as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('role')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="staff_username">รหัสผู้ใช้ในระบบบุคลากร <span class="hint">ใช้เชื่อมกับผู้บริหารที่รับผิดชอบหมวด</span></label>
            <input id="staff_username" name="staff_username" value="{{ old('staff_username', $user->staff_username) }}">
        </div>
        <div class="field">
            <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active))> เปิดใช้งาน</label>
        </div>
        <fieldset class="field">
            <legend>หมวดที่ผู้บริหารรับผิดชอบ</legend>
            <div class="check-grid">
                @foreach($categories as $category)
                    <label><input type="checkbox" name="categories[]" value="{{ $category->id }}" @checked(in_array($category->id, array_map('intval', old('categories', $selected))))> {{ $category->title_name }}</label>
                @endforeach
            </div>
        </fieldset>
        <div class="actions">
            <button type="submit">บันทึก</button>
            <a class="button secondary" href="{{ route('admin.users.index') }}">ยกเลิก</a>
        </div>
    </form>
@endsection
