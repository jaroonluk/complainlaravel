<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuggestionRecipient extends Model
{
    protected $fillable = [
        'name',
        'email',
    ];
}
