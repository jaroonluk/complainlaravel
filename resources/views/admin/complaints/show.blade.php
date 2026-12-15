@extends('admin.layout')

@section('title', 'รายละเอียดข้อร้องเรียน')

@section('admin')
    <div class="page-head">
        <div>
            <h2>เลขที่ {{ $complaint->idsearch }}</h2>
            <p class="lead">{{ \App\Support\ThaiDate::format($complaint->write_date) }}</p>
        </div>
        <span class="status-tag status-{{ $complaint->status }}">{{ $complaint->adminStatusLabel() }}</span>
    </div>
    <div class="detail-grid">
        <section class="work-card">
            <h3>รายละเอียด</h3>
            <p style="white-space: pre-wrap;">{{ $complaint->detail }}</p>
            <h3>ผลการดำเนินการ</h3>
            <p style="white-space: pre-wrap;">{{ $complaint->notification_detail ?: 'ยังไม่มีความคืบหน้า' }}</p>
        </section>
        <section class="work-card">
            <h3>ข้อมูลเรื่อง</h3>
            <dl class="meta-list">
                <div><dt>สถานะ</dt><dd>{{ $complaint->statusLabel() }}</dd></div>
                <div><dt>ประเภท</dt><dd>{{ $complaint->category->title_name ?? $complaint->topic }}</dd></div>
                <div><dt>วันที่รับเรื่อง</dt><dd>{{ \App\Support\ThaiDate::format($complaint->write_date) }}</dd></div>
                <div><dt>ผู้ส่ง</dt><dd>{{ $complaint->name ?: '-' }} · {{ $complaint->senderTypeLabel() }}</dd></div>
                <div><dt>โทรศัพท์</dt><dd>{{ $complaint->tel ?: '-' }}</dd></div>
                <div><dt>อีเมล</dt><dd>{{ $complaint->email ?: '-' }}</dd></div>
                <div>
                    <dt>ผู้บริหารที่ดูแล</dt>
                    <dd>
                        @forelse($complaint->assigneeUsernames() as $username)
                            <span class="assignee">{{ $executiveNames[$username] ?? $username }}</span>
                        @empty
                            ยังไม่ได้กำหนด
                        @endforelse
                    </dd>
                </div>
                @if($complaint->formmasterdate)
                    <div><dt>วันที่บันทึกผล</dt><dd>{{ \App\Support\ThaiDate::format($complaint->formmasterdate) }}</dd></div>
                @endif
            </dl>
        </section>
    </div>
    @if($canReassign)
        <form class="work-card" method="post" action="{{ route('admin.complaints.executives', $complaint) }}" style="margin-bottom: 16px;">
            @csrf
            @method('PUT')
            <h3>กำหนดผู้บริหารที่ดูแลเรื่องนี้</h3>
            <p class="hint">เลือกได้มากกว่า 1 คน การเปลี่ยนแปลงนี้ทำได้เฉพาะผู้ดูแลที่ได้รับมอบหมาย</p>
            @error('executives')<div class="error">{{ $message }}</div>@enderror
            <div class="check-list">
                @foreach($executives as $person)
                    @php
                        $executiveName = $directory->displayName($person);
                        $executivePosition = trim((string) ($person->position ?? ''));
                    @endphp
                    <label>
                        <input type="checkbox" name="executives[]" value="{{ $person->username }}" @checked(in_array((string) $person->username, old('executives', $complaint->assigneeUsernames()), true))>
                        @if($executivePosition !== '' && $executiveName !== '' && $executivePosition !== $executiveName)
                            {{ $executivePosition }} ({{ $executiveName }})
                        @else
                            {{ $executivePosition !== '' ? $executivePosition : $executiveName }}
                        @endif
                    </label>
                @endforeach
            </div>
            <div class="actions" style="margin-top: 12px;">
                <button type="submit">บันทึกผู้บริหารที่ดูแล</button>
            </div>
        </form>
    @endif
    @if(auth('portal')->user()?->isAdmin())
        <form class="work-card" method="post" action="{{ route('admin.complaints.result', $complaint) }}" style="margin-bottom: 16px;">
            @csrf
            <h3>แจ้งผลการดำเนินการแทนผู้บริหาร</h3>
            <p class="hint">บันทึกผลของคำร้องนี้ได้ทุกเรื่อง ไม่ต้องเป็นผู้บริหารที่ได้รับมอบหมาย ข้อความจะถูกส่งตามสถานะที่เลือก</p>
            <label for="notfi1">แจ้งผลการดำเนินการ</label>
            <textarea id="notfi1" name="notfi1" required>{{ old('notfi1', $complaint->notification_detail_master) }}</textarea>
            @error('notfi1')<div class="error">{{ $message }}</div>@enderror
            <fieldset class="choice-grid" style="margin-top: 14px;">
                <legend>สถานะการดำเนินการ</legend>
                <label class="choice"><input type="radio" name="status" value="2" @checked(old('status', (string) $complaint->status) === '2')> อยู่ระหว่างดำเนินการ</label>
                <label class="choice"><input type="radio" name="status" value="3" @checked(old('status', (string) $complaint->status) === '3')> ดำเนินการเรียบร้อย</label>
                <label class="choice"><input type="radio" name="status" value="1" @checked(old('status', (string) $complaint->status) === '1')> แจ้งกลับผู้ดูแลระบบ</label>
            </fieldset>
            @error('status')<div class="error">{{ $message }}</div>@enderror
            <button type="submit">แจ้งผลการดำเนินการ</button>
        </form>
    @endif
    <div class="actions">
        <a class="button secondary" href="{{ route('admin.complaints.index') }}">กลับหน้ารายการ</a>
        @if(auth('portal')->user()->isAdmin())
            <a class="button" href="{{ route('admin.complaints.edit', $complaint) }}">@include('admin.partials.icon', ['name' => 'pencil']) แก้ไข</a>
            <form method="post" action="{{ route('admin.complaints.destroy', $complaint) }}" onsubmit="return confirm('ลบข้อร้องเรียนนี้ออกจากระบบหรือไม่')">
                @csrf
                @method('DELETE')
                <button type="submit" class="button danger">@include('admin.partials.icon', ['name' => 'trash']) ลบออกจากระบบ</button>
            </form>
        @endif
    </div>
@endsection
