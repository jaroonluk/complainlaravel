<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExecutiveMailToken extends Model
{
    protected $fillable = [
        'complaint_id',
        'username',
        'token_hash',
        'browser_hash',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }
}
