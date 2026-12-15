@extends('admin.layout')

@section('title', 'ผู้บริหาร')

@section('admin')
    <div class="page-head">
        <div>
            <h2>ผู้บริหาร</h2>
            <p class="lead">กำหนดชื่อตำแหน่ง และเลือกบุคลากรที่ดำรงตำแหน่งนั้น รายชื่อนี้ใช้ตอนมอบหมายผู้ดูแลคำร้อง กดตรวจคำร้องแทนเพื่อเปิดหน้าแจ้งผลของคนนั้น</p>
        </div>
        <a class="button" href="{{ route('admin.executives.create') }}">@include('admin.partials.icon', ['name' => 'plus']) เพิ่มตำแหน่ง</a>
    </div>
    @if($unavailable)
        <div class="alert warn">เชื่อมต่อข้อมูลบุคลากรไม่ได้ จึงยังไม่แสดงรายการ</div>
    @endif
    @error('executive')<div class="error">{{ $message }}</div>@enderror
    @foreach($groups as $extId => $group)
        <section class="rank-block">
            <h3>{{ $group['label'] }}</h3>
            @if((int) $extId === 2)
                <span class="hint">ผู้ที่อยู่ในกลุ่มนี้เห็นรายชื่อผู้บริหารทั้งหมดตอนแจ้งผลการดำเนินการ</span>
            @endif
            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr><th>ชื่อตำแหน่ง</th><th>ผู้ดำรงตำแหน่ง</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($group['posts'] as $post)
                            <tr>
                                <td>{{ $post->position }}</td>
                                <td>{{ $post->person_name }}</td>
                                <td class="row-actions">
                                    @if(filled($post->username))
                                        <form method="post" action="{{ route('admin.executives.act', $post->username) }}">
                                            @csrf
                                            <button type="submit" class="text-button" style="color: var(--forest);">ตรวจคำร้องแทน</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.executives.edit', $post->id) }}">แก้ไข</a>
                                    <form method="post" action="{{ route('admin.executives.destroy', $post->id) }}" onsubmit="return confirm(@js((int) $post->extID === 2 ? 'ลบตำแหน่งนี้หรือไม่ หากไม่มีคนในกลุ่มคณบดี จะไม่มีผู้ที่เห็นรายชื่อผู้บริหารทั้งหมดตอนแจ้งผล' : 'ลบตำแหน่ง '.$post->position.' หรือไม่'))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-button">ลบ</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3">ยังไม่มีตำแหน่งในกลุ่มนี้</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endforeach
@endsection
