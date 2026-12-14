@extends('admin.layout')

@section('title', 'ผู้รับอีเมลข้อเสนอแนะ')

@section('admin')
    <div class="page-head">
        <div>
            <h2>ผู้รับอีเมลข้อเสนอแนะ</h2>
            <p class="lead">เมื่อมีคนส่งข้อเสนอแนะจากหน้าเว็บ ระบบจะส่งอีเมลถึงทุกคนในรายการนี้</p>
        </div>
        <a class="button secondary" href="{{ route('admin.suggestions.index') }}">กลับรายการข้อเสนอแนะ</a>
    </div>
    @if($unavailable)
        <div class="alert warn">เชื่อมต่อข้อมูลบุคลากรไม่ได้ จึงยังเลือกชื่อเพิ่มไม่ได้</div>
    @endif
    @error('recipient')<div class="error">{{ $message }}</div>@enderror
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr><th>ผู้รับ</th><th>อีเมล</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($recipients as $recipient)
                    <tr>
                        <td>{{ $recipient->name ?: $recipient->email }}</td>
                        <td>{{ $recipient->email }}</td>
                        <td class="row-actions">
                            <form method="post" action="{{ route('admin.suggestions.recipients.destroy', $recipient) }}" onsubmit="return confirm('นำคนนี้ออกจากผู้รับอีเมลข้อเสนอแนะหรือไม่')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-button">นำออก</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3">ยังไม่มีผู้รับ ข้อเสนอแนะใหม่จะถูกบันทึก แต่ยังไม่ส่งอีเมล</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <form class="form-card" method="post" action="{{ route('admin.suggestions.recipients.store') }}" style="margin-top: 16px;">
        @csrf
        <div class="field">
            <label for="username">เพิ่มผู้รับจากชื่อบุคลากร</label>
            <input id="staff-search" type="text" placeholder="ค้นหาจากชื่อหรือนามสกุล" autocomplete="off" aria-label="ค้นหาจากชื่อหรือนามสกุล">
            <select id="username" class="staff-list" name="username" size="8" required @disabled($people === [])>
                @foreach($people as $person)
                    <option value="{{ $person['username'] }}" @selected(old('username') === $person['username'])>{{ $person['label'] }}</option>
                @endforeach
            </select>
            <span class="hint">เลือกจากชื่อและนามสกุล ระบบจะใช้อีเมลของคนนั้นในระบบบุคลากร</span>
            @error('username')<div class="error">{{ $message }}</div>@enderror
        </div>
        <button type="submit" @disabled($people === [])>เพิ่มผู้รับอีเมล</button>
    </form>
    <script>
        const staffSearch = document.getElementById('staff-search');
        const staffList = document.getElementById('username');
        if (staffSearch && staffList) {
            const staffOptions = [...staffList.options].map((option) => ({
                value: option.value,
                text: option.text,
            }));
            staffSearch.addEventListener('input', () => {
                const query = staffSearch.value.trim().toLowerCase();
                const selected = staffList.value;
                staffList.replaceChildren();
                staffOptions.forEach((option) => {
                    if (query !== '' && !option.text.toLowerCase().includes(query) && option.value !== selected) {
                        return;
                    }
                    staffList.add(new Option(option.text, option.value, false, option.value === selected));
                });
            });
        }
    </script>
@endsection
