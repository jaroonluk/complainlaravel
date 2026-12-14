@extends('admin.layout')

@section('title', 'ประเภทข้อร้องเรียน')

@section('admin')
    <div class="actions">
        <h2 style="margin-right: auto;">ประเภทข้อร้องเรียน</h2>
        <a class="button" href="{{ route('admin.categories.create') }}">เพิ่มประเภท</a>
    </div>
    @error('category')<div class="error">{{ $message }}</div>@enderror
    <div style="overflow-x: auto; margin-top: 16px;">
        <table class="admin-table">
            <thead>
                <tr><th>ชื่อประเภท</th><th>ผู้บริหารที่รับผิดชอบ</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->title_name }}</td>
                        <td>
                            @forelse(array_values(array_filter(array_map('trim', explode(',', (string) $category->user_ex)))) as $username)
                                <span class="assignee">{{ $executiveNames[$username] ?? $username }}</span>
                            @empty
                                -
                            @endforelse
                        </td>
                        <td>
                            <a href="{{ route('admin.categories.edit', $category) }}">แก้ไข</a>
                            <form method="post" action="{{ route('admin.categories.destroy', $category) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button secondary" style="padding: 4px 10px;">ลบ</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
