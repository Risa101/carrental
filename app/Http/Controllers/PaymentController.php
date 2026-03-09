<?php
// app/Http/Controllers/PaymentController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function charge(Request $req)
    {
        $req->validate([
            'booking_id' => 'required|integer|exists:bookings,id',
            'amount'     => 'required|numeric|min:1',
            'provider'   => 'nullable|string|max:50',
        ]);

        $booking = DB::table('bookings')->where('id', $req->booking_id)->first();
        if (!$booking) {
            return back()->with('error', 'Booking not found.');
        }

        // ป้องกันจ่ายซ้ำ ถ้าชำระครบมัดจำแล้ว
        $paid = (float) DB::table('payments')
            ->where('booking_id', $booking->id)
            ->where('status', 'PAID')
            ->sum('amount');

        $targetDeposit = (float) ($booking->deposit ?? 0);

        // ถ้ากำหนด deposit = 0 ให้ถือว่าจ่ายเต็มยอด
        if ($targetDeposit <= 0) {
            $targetDeposit = (float) $booking->total_price;
        }

        if ($paid >= $targetDeposit) {
            return back()->with('ok', 'ชำระเรียบร้อยแล้ว');
        }

        // บันทึกรายการชำระเงิน 
        $amount = (float) $req->amount;
        $transactionRef = 'PAY'.now()->format('YmdHis').rand(100,999);

        DB::table('payments')->insert([
            'booking_id'     => $booking->id,
            'provider'       => $req->provider ?: 'FAKE',
            'status'         => 'PAID',
            'amount'         => $amount,
            'transaction_ref'=> $transactionRef,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        // ถ้าจ่ายครบ “มัดจำ” แล้ว ตั้งสถานะ booking เป็น PAID
        $paidNow = (float) DB::table('payments')
            ->where('booking_id', $booking->id)
            ->where('status', 'PAID')
            ->sum('amount');

        if ($paidNow >= $targetDeposit) {
            DB::table('bookings')->where('id', $booking->id)->update([
                'status'     => 'PAID',
                'updated_at' => now(),
            ]);
        }

        return back()->with('ok', 'ชำระเงินสำเร็จ — เลขอ้างอิง: '.$transactionRef);
    }
}
