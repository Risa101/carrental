<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
// app/Http/Middleware/AdminAuth.php
public function handle(Request $request, Closure $next)
{
    if (!session()->has('admin_id')) {
        return redirect()->route('login'); // ใช้หน้าเดียวกับลูกค้า
    }
    return $next($request);
}


}