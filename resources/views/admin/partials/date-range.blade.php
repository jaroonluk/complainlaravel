<form class="range-bar" method="get" action="{{ $action }}">
    @if(!empty($status))
        <input type="hidden" name="status" value="{{ $status }}">
    @endif
    <label>ตั้งแต่วันที่
        <input type="date" name="from" value="{{ $range?->fromInput() }}" @if(!empty($required)) required @endif>
    </label>
    <label>ถึงวันที่
        <input type="date" name="to" value="{{ $range?->toInput() }}" @if(!empty($required)) required @endif>
    </label>
    <button type="submit">@include('admin.partials.icon', ['name' => 'search']) ดูข้อมูล</button>
    @if($range)
        <p class="range-label">{{ \App\Support\ThaiDate::date($range->from) }} ถึง {{ \App\Support\ThaiDate::date($range->to) }}</p>
    @else
        <p class="range-label">ทุกช่วงเวลา</p>
    @endif
</form>
