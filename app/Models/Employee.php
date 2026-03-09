<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';
    public $timestamps = false; // เราใช้ DATETIME เอง
    protected $fillable = [
        'username','password_hash','full_name','phone','role','status','license_no','license_expire',
        'created_at','updated_at',
    ];
}
