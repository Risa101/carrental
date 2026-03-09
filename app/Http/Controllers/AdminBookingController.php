<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminBookingController extends Controller
{
    
     // แปลง/ตรวจสอบสถานะให้ถูกต้องตามที่อนุญาต
     
    private function normalizeStatus($status): ?string
    {
        $allowed = [
            'PENDING',
            'APPROVED',
            'REJECTED',
            'DEPOSIT_PAID',
            'IN_PROGRESS',
            'COMPLETED',
            'CANCELLED',
            'CONFIRMED',
        ];
        $status = strtoupper(trim((string)$status));
        return in_array($status, $allowed, true) ? $status : null;
    }

    
     // แสดงรายการจอง 
     
    public function index(Request $req)
    {
        $q      = trim($req->get('q', ''));
        $status = $req->get('status', '');
        $from   = $req->get('from', '');
        $to     = $req->get('to', '');

        $rows = DB::table('bookings as b')
            ->leftJoin('users as u', 'b.user_id', '=', 'u.id')
            ->leftJoin('cars as c',  'b.car_id',  '=', 'c.id')
            ->select([
                'b.*',
                'u.name  as customer_name',
                'u.email as email',
                'c.name  as car_name',
                'c.brand',
                'c.image_cover',
            ])
            ->when($q !== '', function ($qb) use ($q) {
                $like = "%{$q}%";
                $qb->where(function ($x) use ($like) {
                    $x->where('b.ref_code', 'like', $like)
                      ->orWhere('u.name',  'like', $like)
                      ->orWhere('u.email', 'like', $like)
                      ->orWhere('c.name',  'like', $like)
                      ->orWhere('c.brand', 'like', $like)
                      ->orWhere('b.city',  'like', $like);
                });
            })
            ->when($status !== '', fn($qb) => $qb->where('b.status', $status))
            ->when($from   !== '', fn($qb) => $qb->whereDate('b.created_at', '>=', $from))
            ->when($to     !== '', fn($qb) => $qb->whereDate('b.created_at', '<=', $to))
            ->orderByDesc('b.created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.bookings', compact('rows'));
    }

    
     //อัปเดตสถานะรายเดียว (กดปุ่ม ✓ หรือ ✕)
     
    public function updateStatus(Request $req, $id)
    {
        $status = $this->normalizeStatus($req->input('status'));
        if (!$status) {
            return back()->with('warn', 'สถานะไม่ถูกต้อง');
        }

        $ok = DB::table('bookings')
            ->where('id', (int) $id)
            ->update([
                'status'     => $status,
                'updated_at' => now(),
            ]);

        return back()->with(
            $ok ? 'ok' : 'warn',
            $ok ? 'อัปเดตสถานะสำเร็จ' : 'ไม่พบรายการที่ต้องการอัปเดต'
        );
    }

    
     //อัปเดตสถานะแบบกลุ่ม (Approve/Reject selected)
     
    public function bulkStatus(Request $req)
    {
        $ids = collect((array) $req->input('ids', []))
            ->map(fn($v) => (int) $v)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $status = $this->normalizeStatus($req->input('status'));
        if (!$ids || !$status) {
            return back()->with('warn', 'โปรดเลือกแถวและสถานะที่จะอัปเดต');
        }

        $affected = DB::table('bookings')
            ->whereIn('id', $ids)
            ->update([
                'status'     => $status,
                'updated_at' => now(),
            ]);

        return back()->with('ok', "อัปเดตสถานะ {$affected} รายการแล้ว");
    }

    
      //ส่งรายละเอียดการจอง + ใบขับขี่ 
     
    public function show($id)
    {
        $b = DB::table('bookings as b')
            ->leftJoin('users as u', 'u.id', '=', 'b.user_id')
            ->leftJoin('cars  as c', 'c.id', '=', 'b.car_id')
            ->where('b.id', (int)$id)
            ->selectRaw('
                b.id, b.ref_code, b.status, b.city,
                b.pickup_date, b.return_date, b.days,
                b.total_price, b.created_at,
                u.id as customer_id, u.name as customer_name, u.email, u.phone,
                c.brand, c.name as car_name
            ')
            ->first();

        if (!$b) {
            return response()->json(['ok'=>false,'message'=>'Booking not found'], 404);
        }

      
        $pickupISO  = null; $pickupFMT  = '-';
        $returnISO  = null; $returnFMT  = '-';
        $createdISO = null; $createdFMT = '-';

        try {
            if ($b->pickup_date) {
                $dt = Carbon::parse($b->pickup_date);
                $pickupISO = $dt->toIso8601String();
                $pickupFMT = $dt->format('d M Y');
            }
        } catch (\Throwable $e) {}

        try {
            if ($b->return_date) {
                $dt = Carbon::parse($b->return_date);
                $returnISO = $dt->toIso8601String();
                $returnFMT = $dt->format('d M Y');
            }
        } catch (\Throwable $e) {}

        try {
            if ($b->created_at) {
                $dt = Carbon::parse($b->created_at);
                $createdISO = $dt->toIso8601String();
                $createdFMT = $dt->format('d M Y H:i');
            }
        } catch (\Throwable $e) {}

        $dl = DB::table('driver_licenses')
            ->where('user_id', $b->customer_id)
            ->orderByDesc('created_at')
            ->first();

        $licenseUrl = $dl && $dl->file_path ? asset('storage/'.$dl->file_path) : null;

        return response()->json([
            'ok' => true,
            'booking' => [
                'id'           => $b->id,
                'ref_code'     => $b->ref_code,
                'status'       => $b->status,
                'city'         => $b->city,
                'days'         => $b->days,
                'total_price'  => $b->total_price,
                'car'          => trim(($b->brand ?? '').' '.($b->car_name ?? '')),
                // dates
                'pickup_date'  => $pickupISO,
                'return_date'  => $returnISO,
                'created_at'   => $createdISO,
                'pickup_fmt'   => $pickupFMT,
                'return_fmt'   => $returnFMT,
                'created_fmt'  => $createdFMT,
            ],
            'customer' => [
                'id'    => $b->customer_id,
                'name'  => $b->customer_name,
                'email' => $b->email,
                'phone' => $b->phone,
            ],
            'driver_license' => [
                'exists'      => (bool) $licenseUrl,
                'url'         => $licenseUrl,
                'uploaded_at' => $dl->created_at ?? null,
            ],
        ]);
    }
}
