<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class PortalUser extends Authenticatable
{
    public const ROLE_ADMIN = 'admin';

    public const ROLE_STAFF = 'staff';

    public const ROLE_EXECUTIVE = 'executive';

    protected $fillable = [
        'google_id',
        'name',
        'email',
        'password',
        'role',
        'staff_username',
        'is_active',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public static function roleOptions(): array
    {
        return [
            self::ROLE_ADMIN => 'ผู้ดูแลระบบ',
            self::ROLE_STAFF => 'ผู้เข้าใช้งานระบบ',
            self::ROLE_EXECUTIVE => 'ผู้บริหาร',
        ];
    }

    public function roleLabel(): string
    {
        return self::roleOptions()[$this->role] ?? $this->role;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function canReassignExecutives(): bool
    {
        $allowed = array_map('strtolower', config('complain.assignment_editors', []));

        return in_array(strtolower((string) $this->email), $allowed, true);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(ComplaintCategory::class, 'portal_user_categories', 'portal_user_id', 'category_id');
    }

    public static function makePassword(): string
    {
        return Str::random(40);
    }
}
