<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model
{
    protected $table = 'messages';

    protected $primaryKey = 'ids';

    public $timestamps = false;

    public function getRouteKeyName(): string
    {
        return 'ids';
    }

    protected $fillable = [
        'name',
        'tel',
        'email',
        'status',
        'write_date',
        'detail',
    ];

    protected function casts(): array
    {
        return [
            'write_date' => 'datetime',
        ];
    }
}
