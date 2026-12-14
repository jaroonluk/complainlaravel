@extends('admin.layout')

@section('title', 'สิทธิผู้ใช้งาน')

@section('admin')
    <div class="actions">
        <h2 style="margin-right: auto;">สิทธิผู้ใช้งาน</h2>
        <a class="button" href="{{ route('admin.users.create') }}">เพิ่มผู้ใช้งาน</a>
    </div>
    @error('user')<div class="error">{{ $message }}</div>@enderror
    <div style="overflow-x: auto; margin-top: 16px;">
        <table class="admin-table">
            <thead>
                <tr><th>ชื่อ</th><th>อีเมล</th><th>สิทธิ</th><th>หมวดที่รับผิดชอบ</th><th>สถานะ</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->roleLabel() }}</td>
                        <td>{{ $user->categories->pluck('title_name')->join(', ') ?: '-' }}</td>
                        <td>{{ $user->is_active ? 'ใช้งานได้' : 'ระงับ' }}</td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user) }}">แก้ไข</a>
                            <form method="post" action="{{ route('admin.users.destroy', $user) }}" style="display: inline;">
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
