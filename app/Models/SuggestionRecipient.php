<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuggestionRecipient extends Model
{
    protected $fillable = [
        'name',
        'email',
    ];

    public static function includes(?string $email): bool
    {
        $email = strtolower(trim((string) $email));
        if ($email === '') {
            return false;
        }

        return static::query()->whereRaw('LOWER(email) = ?', [$email])->exists();
    }
}
