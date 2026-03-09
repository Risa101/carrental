<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'type','code','name','discount_type','discount_value','max_discount',
        'start_date','end_date','status','usage_limit','per_user_limit',
        'min_spend','applies_to','applies_value','stackable',
        'description','used'
    ];

    protected $casts = [
        'discount_value' => 'float',
        'max_discount'   => 'float',
        'min_spend'      => 'float',
        'usage_limit'    => 'integer',
        'per_user_limit' => 'integer',
        'used'           => 'integer',
        'start_date'     => 'date:Y-m-d',
        'end_date'       => 'date:Y-m-d',
    ];
}
