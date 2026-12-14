<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Throwable;

class DateRange
{
    public function __construct(
        public Carbon $from,
        public Carbon $to,
    ) {}

    public static function fromRequest(Request $request): self
    {
        $today = now('Asia/Bangkok')->startOfDay();
        $from = self::parseDay($request->query('from')) ?? $today->copy()->startOfMonth();
        $to = self::parseDay($request->query('to')) ?? $today->copy();

        if ($from->greaterThan($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->startOfDay()];
        }

        return new self($from->copy()->startOfDay(), $to->copy()->endOfDay());
    }

    public function fromInput(): string
    {
        return $this->from->timezone('Asia/Bangkok')->toDateString();
    }

    public function toInput(): string
    {
        return $this->to->timezone('Asia/Bangkok')->toDateString();
    }

    public function query(array $extra = []): array
    {
        return array_merge([
            'from' => $this->fromInput(),
            'to' => $this->toInput(),
        ], $extra);
    }

    public function apply(Builder $query, string $column = 'write_date'): Builder
    {
        return $query->whereBetween($column, [
            $this->from->timezone('Asia/Bangkok')->format('Y-m-d H:i:s'),
            $this->to->timezone('Asia/Bangkok')->format('Y-m-d H:i:s'),
        ]);
    }

    private static function parseDay(mixed $value): ?Carbon
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        try {
            $date = Carbon::createFromFormat('Y-m-d', $value, 'Asia/Bangkok');
        } catch (Throwable) {
            return null;
        }

        return $date === false ? null : $date->startOfDay();
    }
}
