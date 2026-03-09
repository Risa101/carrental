<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    // อนุญาตให้กรอกแบบ mass-assign ได้
    protected $fillable = ['name','price','type','unit','active'];

    // แปลงชนิดอัตโนมัติ
    protected $casts = [
        'price'  => 'integer',
        'active' => 'boolean',
    ];
}
