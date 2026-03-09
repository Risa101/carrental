<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $req)
    {
        // หา user id จาก auth หรือ session
        $userId = auth()->id() ?? $req->session()->get('user.id');
        if (!$userId) {
            return back()->with('error','กรุณาเข้าสู่ระบบก่อนรีวิว')->withInput();
        }

        // อนุญาตเฉพาะผู้เคยจอง
        $hasBooking = DB::table('bookings')
            ->where('user_id', $userId)
            ->whereNotIn('status', ['CANCELLED'])
            ->exists();

        if (!$hasBooking) {
            return back()->with('error','รีวิวได้เฉพาะลูกค้าที่เคยมีการจองเท่านั้น')->withInput();
        }

        // validate
        $data = $req->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'title'   => 'nullable|string|max:160',
            'comment' => 'required|string|min:5',
        ]);

        DB::table('reviews')->insert([
            'user_id'    => $userId,
            'rating'     => $data['rating'],
            'title'      => $data['title'] ?? null,
            'comment'    => $data['comment'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('ok','ขอบคุณสำหรับรีวิวค่ะ 🙏');
    }
}
