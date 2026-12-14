<?php

namespace App\Support;

use Carbon\Carbon;
use DateTimeInterface;
use Throwable;

class ThaiDate
{
    public static function format(DateTimeInterface|string|null $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        try {
            $clock = $value instanceof DateTimeInterface ? $value->format('Y-m-d H:i:s') : $value;
            $date = Carbon::parse($clock, 'Asia/Bangkok');
        } catch (Throwable) {
            return (string) $value;
        }

        $months = ['', 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];

        return $date->day.' '.$months[$date->month].' '.($date->year + 543).' '.$date->format('H:i').' น.';
    }

    public static function date(DateTimeInterface|string|null $value): string
    {
        $formatted = self::format($value);

        if ($formatted === '-') {
            return $formatted;
        }

        return (string) preg_replace('/ \d{2}:\d{2} น\.$/', '', $formatted);
    }
}
