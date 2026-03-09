<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $table = 'cars';

    protected $fillable = [
        'slug','brand','name','tags',
        'price_per_day','image_cover',
        'horsepower','top_speed','acceleration',
        'fuel_type','transmission',
        'price_per_hour','price_per_week','deposit',
        'availability_status','rating'
    ];

    // ป้องกันไม่ให้แคส enum เพี้ยน
    public $timestamps = true;
}
