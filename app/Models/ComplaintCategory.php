<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplaintCategory extends Model
{
    protected $table = 'title';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'title_name',
        'user_ex',
    ];

    public static function publicList()
    {
        $order = config('complain.category_order', []);

        return static::query()
            ->where(function ($query) {
                $query->where('title_name', 'not like', '%Test%')
                    ->orWhere('title_name', 'like', '%ด้านการบริการสารสนเทศ%Test%');
            })
            ->get()
            ->sortBy(function (self $row) use ($order) {
                $index = array_search($row->id, $order, true);

                return $index === false ? 1000 + $row->id : $index;
            })
            ->values();
    }
}
