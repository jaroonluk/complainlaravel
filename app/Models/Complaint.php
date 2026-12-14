<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    public const STATUS_WAITING = '1';

    public const STATUS_WORKING = '2';

    public const STATUS_DONE = '3';

    protected $table = 'complaints';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'cat_id',
        'topic',
        'detail',
        'name',
        'type_id',
        'address',
        'tel',
        'email',
        'file',
        'status',
        'write_date',
        'notification',
        'notification_detail',
        'notification_detail_master',
        'idsearch',
        'username',
        'tomaster',
        'formmaster',
        'formmasterdate',
    ];

    protected function casts(): array
    {
        return [
            'write_date' => 'datetime',
            'formmasterdate' => 'datetime',
        ];
    }

    public function category()
    {
        return $this->belongsTo(ComplaintCategory::class, 'cat_id');
    }

    public function assigneeUsernames(): array
    {
        return array_values(array_filter(array_map(
            'trim',
            explode(',', (string) $this->tomaster)
        )));
    }

    public function scopeAssignedTo($query, string $username)
    {
        return $query->whereRaw(
            "CONCAT(',', REPLACE(COALESCE(tomaster, ''), ' ', ''), ',') LIKE ? ESCAPE ?",
            ['%,'.addcslashes($username, '%_\\').',%', '\\']
        );
    }

    public function statusLabel(): string
    {
        return match ((string) $this->status) {
            self::STATUS_WORKING => 'อยู่ระหว่างดำเนินการ',
            self::STATUS_DONE => 'ดำเนินการเรียบร้อยแล้ว',
            default => 'ระบบรับเรื่อง รอการตอบกลับจากผู้บริหาร',
        };
    }

    public function adminStatusLabel(): string
    {
        return match ((string) $this->status) {
            self::STATUS_WORKING => 'อยู่ระหว่างดำเนินการ',
            self::STATUS_DONE => 'ดำเนินการเรียบร้อย',
            default => 'รับเรื่องร้องเรียน',
        };
    }

    public static function nextTrackingNumber($now): string
    {
        $base = $now->format('YmdHis');
        $candidate = $base;
        $suffix = 1;

        while (static::query()->where('idsearch', $candidate)->exists()) {
            $candidate = $base.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    public function statusImage(): string
    {
        $code = in_array((string) $this->status, [self::STATUS_WORKING, self::STATUS_DONE], true)
            ? (string) $this->status
            : self::STATUS_WAITING;

        return asset('images/sciweb/'.$code.'.png');
    }

    public function senderTypeLabel(): string
    {
        return config('complain.sender_types')[(int) $this->type_id] ?? 'บุคคลทั่วไป';
    }
}
