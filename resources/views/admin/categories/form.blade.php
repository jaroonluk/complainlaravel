@extends('admin.layout')

@section('title', $category->exists ? 'แก้ไขประเภท' : 'เพิ่มประเภท')

@section('admin')
    <h2>{{ $category->exists ? 'แก้ไขประเภทข้อร้องเรียน' : 'เพิ่มประเภทข้อร้องเรียน' }}</h2>
    <form class="form-card" method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" style="margin-top: 16px;">
        @csrf
        @if($category->exists) @method('PUT') @endif
        <div class="field">
            <label for="title_name">ชื่อประเภท</label>
            <input id="title_name" name="title_name" value="{{ old('title_name', $category->title_name) }}" required>
            @error('title_name')<div class="error">{{ $message }}</div>@enderror
        </div>
        @if($executives !== [])
            <fieldset class="field">
                <legend>ผู้บริหารที่รับผิดชอบหมวดนี้</legend>
                <div class="check-grid">
                    @foreach($executives as $person)
                        <label>
                            <input type="checkbox" name="executives[]" value="{{ $person->username }}" @checked(in_array((string) $person->username, array_map('strval', old('executives', $selected)), true))>
                            {{ trim(($person->title_name ?? '').($person->fname ?? '').' '.($person->lname ?? '')) }}
                            <span class="hint">{{ $person->username }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @else
            <div class="field">
                <label for="user_ex">รหัสผู้บริหารที่รับผิดชอบ <span class="hint">คั่นด้วยจุลภาค</span></label>
                <input id="user_ex" name="user_ex" value="{{ old('user_ex', $category->user_ex) }}">
            </div>
        @endif
        <div class="actions">
            <button type="submit">บันทึก</button>
            <a class="button secondary" href="{{ route('admin.categories.index') }}">ยกเลิก</a>
        </div>
    </form>
@endsection
