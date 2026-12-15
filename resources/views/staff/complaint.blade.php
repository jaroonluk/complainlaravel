@extends('layouts.app')

@section('title', 'พิจารณาข้อร้องเรียน')

@section('content')
    <div class="form-card">
        @include('staff.partials.menu')
        <div class="actions" style="margin-bottom: 16px;">
            <a class="button secondary" href="{{ route('staff.home') }}">กลับหน้าหลัก</a>
        </div>
        <div class="eyebrow">ผู้บริหาร</div>
        <h2>แจ้งผลดำเนินการเรื่องร้องเรียน</h2>
        @php
            $steps = [
                ['code' => '1', 'title' => 'รับเรื่องแล้ว', 'text' => 'รอผู้บริหารตอบกลับ', 'icon' => 'inbox'],
                ['code' => '2', 'title' => 'กำลังดำเนินการ', 'text' => 'อยู่ระหว่างพิจารณา', 'icon' => 'progress'],
                ['code' => '3', 'title' => 'ดำเนินการเสร็จ', 'text' => 'แจ้งผลให้ผู้ร้องแล้ว', 'icon' => 'done'],
            ];
            $current = in_array((string) $complaint->status, ['2', '3'], true) ? (string) $complaint->status : '1';
            $currentIndex = (int) $current;
        @endphp
        <section class="tracker" aria-label="สถานะคำร้อง">
            <div class="tracker-summary">
                <span>คำร้องนี้มีทั้งหมด <strong>{{ count($steps) }} สถานะ</strong></span>
                <span>ตอนนี้อยู่ขั้นตอนที่ <strong>{{ $currentIndex }} จาก {{ count($steps) }}</strong> · {{ $complaint->statusLabel() }}</span>
            </div>
            <ol class="steps">
                @foreach ($steps as $step)
                    @php
                        $state = (int) $step['code'] < $currentIndex ? 'done' : ((string) $step['code'] === $current ? 'current' : '');
                    @endphp
                    <li class="step {{ $state }}">
                        <div class="icon" aria-hidden="true">
                            @if ($step['icon'] === 'inbox')
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 13h4l2 3h4l2-3h4"/><path d="M5 13l1.5-7h11L19 13v5H5v-5z"/></svg>
                            @elseif ($step['icon'] === 'progress')
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path d="M12 8v5l3 2"/></svg>
                            @else
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path d="M8.5 12.5l2.2 2.2 4.8-5"/></svg>
                            @endif
                        </div>
                        <b>ขั้นตอนที่ {{ $step['code'] }}</b>
                        {{ $step['title'] }}
                        <small>{{ $step['text'] }}</small>
                        <img class="badge" src="{{ asset('images/sciweb/'.$step['code'].'.png') }}" alt="">
                        @if ($state === 'current')
                            <span class="now">อยู่ขั้นตอนนี้</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </section>
        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif
        <table>
            <tr><th>หมายเลขข้อร้องเรียน</th><td>{{ $complaint->idsearch }}</td></tr>
            <tr><th>วันที่ส่งเรื่อง</th><td>{{ \App\Support\ThaiDate::format($complaint->write_date) }}</td></tr>
            <tr><th>ผู้ส่งเรื่อง</th><td>{{ $complaint->name ?: 'ไม่ระบุชื่อ' }}</td></tr>
            <tr><th>ประเภทผู้ส่งเรื่อง</th><td>{{ $complaint->senderTypeLabel() }}</td></tr>
            <tr><th>อีเมล</th><td>{{ $complaint->email ?: '-' }}</td></tr>
            <tr><th>โทรศัพท์</th><td>{{ $complaint->tel ?: '-' }}</td></tr>
            <tr><th>เนื้อหา</th><td style="white-space: pre-wrap;">{{ $complaint->detail }}</td></tr>
            <tr>
                <th>ผู้บริหารที่ตอบ</th>
                <td>
                    @if ($responder)
                        {{ $directory->displayName($responder) }}
                        @if (filled($responder->position2 ?? null))
                            <strong>{{ $responder->position2 }}</strong>
                        @endif
                    @else
                        ยังไม่มีผู้ตอบข้อร้องเรียน
                    @endif
                </td>
            </tr>
            @if ($complaint->formmasterdate)
                <tr><th>วันที่ตอบ</th><td>{{ \App\Support\ThaiDate::format($complaint->formmasterdate) }}</td></tr>
            @endif
        </table>

        <form method="post" action="{{ route('staff.complaint.update') }}" style="margin-top: 22px;">
            @csrf
            <input type="hidden" name="id" value="{{ $complaint->getKey() }}">
            <input type="hidden" name="userid" value="{{ $userid }}">
            <input type="hidden" name="position_ex" value="{{ $viewer->position ?? '' }}">

            <div class="field">
                <label for="notfi1">แจ้งผลการดำเนินการ</label>
                <p class="hint" id="notfi1-hint">ข้อความนี้จะถูกบันทึกในระบบ และส่งไปในอีเมลตามสถานะที่เลือก</p>
                <textarea id="notfi1" name="notfi1" required aria-describedby="notfi1-hint">{{ old('notfi1', $complaint->notification_detail_master) }}</textarea>
                @error('notfi1')<div class="error">{{ $message }}</div>@enderror
            </div>

            @if ($executives !== [])
                <div class="field">
                    <label>ผู้บริหารที่เกี่ยวข้อง</label>
                    <div class="check-list">
                        @foreach ($executives as $person)
                            @php
                                $value = ($person->email ?? '').':'.$directory->displayName($person).':'.$person->username;
                                $checked = in_array((string) $person->username, $assigned, true);
                            @endphp
                            <label>
                                <input type="checkbox" name="chk[]" value="{{ $value }}" @checked(old('chk') ? in_array($value, old('chk'), true) : $checked)>
                                {{ $person->position ?: $directory->displayName($person) }}
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="field">
                <label>สถานะการดำเนินการ</label>
                <label><input type="radio" name="status" value="2" @checked(old('status', (string) $complaint->status) === '2')> อยู่ระหว่างดำเนินการ</label>
                <label><input type="radio" name="status" value="3" @checked(old('status', (string) $complaint->status) === '3')> ดำเนินการเรียบร้อย</label>
                <label><input type="radio" name="status" value="1" @checked(old('status', (string) $complaint->status) === '1')> แจ้งกลับผู้ดูแลระบบ</label>
                @error('status')<div class="error">{{ $message }}</div>@enderror
            </div>
            <button type="submit">แจ้งผลการดำเนินการ</button>
        </form>
    </div>
@endsection
