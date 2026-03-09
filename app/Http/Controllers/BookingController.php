<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    
    
    protected function currentUserOrRedirect(Request $req)
    {
        if (auth()->check()) return auth()->user();

        $sid = $req->session()->get('user.id');
        if ($sid) {
            $u = DB::table('users')->find($sid);
            if ($u) return $u;
        }
        return null;
    }

    
     //Reserve
    public function reserve(Request $req)
    {
        $slug   = $req->query('car'); 
        $carId  = $req->query('car_id');
        $pickup = $req->query('pickup') ?: now()->toDateString();
        $ret    = $req->query('return') ?: now()->addDays(2)->toDateString();
        $city   = $req->query('city') ?: 'Bangkok';

        $car = null;
        if ($carId) $car = DB::table('cars')->where('id', $carId)->first(); //ดึงรถจากcarid
        if (!$car && $slug) $car = DB::table('cars')->where('slug', $slug)->first(); //ไม่ก็ดึง slug

        if (!$car) {  //ตั้ง default
            $car = (object)[
                'id'            => null,
                'brand'         => 'Unknown',
                'name'          => ' Car',
                'price_per_day' => 0,
                'tags'          => '—',
                'image_cover'   => asset('img/placeholder-car.jpg'),
                'slug'          => null,
                'deposit'       => 0,
            ];
        }

        $days        = max(1, Carbon::parse($pickup)->diffInDays(Carbon::parse($ret))); //คำนวณจำนวนวันเช่า
        $pricePerDay = (int)($car->price_per_day ?? 0); //แปลงเป็นint
        $base        = $pricePerDay * $days; //คำนวณเอาจำนวนวันคูณราคา

        $opts = DB::table('options')->where('active', 1)->orderBy('id')->get(); //โหลด options ที่active

        return view('supercar.reserve', compact('car','opts','pickup','ret','city','days','base')); 
    }

   
     // ตรวจโค้ดโปรโมชัน (AJAX) แบบไม่ต้องรีเฟรชหน้า
    public function promoCheck(Request $req)
    {
        $code = strtoupper(trim($req->query('code', ''))); //ตรวจโค้ดส่วนลด trimลบช่องว่าง แปลงเปนตัวใหญ่
        if ($code === '') return response()->json(['ok'=>false,'reason'=>'EMPTY']);

        $today = today()->toDateString();

        $promo = DB::table('promotions') //เช็ค 
            ->where('code', $code)
            ->where(fn($q)=>$q->whereNull('start_date')->orWhere('start_date','<=',$today))
            ->where(fn($q)=>$q->whereNull('end_date')->orWhere('end_date','>=',$today))
            ->where('is_active', 1)
            ->where('status', 'ACTIVE')
            ->first();

        if (!$promo) return response()->json(['ok'=>false,'reason'=>'NOT_FOUND']);

        return response()->json([
            'ok'    => true,
            'type'  => strtoupper($promo->discount_type ?? 'FIXED'),
            'value' => (float)($promo->discount_value ?? 0),
            'max'   => (float)($promo->max_discount ?? 0),
        ]);
    }

    
     //บันทึกการจอง
    public function store(Request $req)
    {

        // ต้องล็อกอินก่อน
        $user = $this->currentUserOrRedirect($req);
        if (!$user) {
            return redirect()->route('login')->with('error','กรุณาเข้าสู่ระบบก่อนทำการจอง');
        }

        $req->validate([
            'car_id'     => 'required|exists:cars,id',
            'pickup'     => 'required|date',
            'return'     => 'required|date|after:pickup',
            'city'       => 'nullable|string|max:120',
            'promo_code' => 'nullable|string|max:50',
            'options'    => 'array',
            'options.*'  => 'integer',
            'deposit'    => 'nullable|numeric|min:0',
        ]);

        // ดึงรถ คำนวณราคา 
        $car = DB::table('cars')->where('id', $req->car_id)->first();
        if (!$car) return back()->withErrors(['car_id'=>'Car not found'])->withInput();

        $pickup = Carbon::parse($req->pickup)->startOfDay();
        $return = Carbon::parse($req->return)->startOfDay();
        $days   = max(1, $pickup->diffInDays($return)); //คำนวณจำนวนวัน 

        $pricePerDay = (int)($car->price_per_day ?? 0);
        $base_price  = $pricePerDay * $days; //ราคา 

        // OPTIONS
        $selectedIds = (array)$req->input('options', []);
        $opts = $selectedIds
            ? DB::table('options')->whereIn('id', $selectedIds)->where('active',1)->get() // ดึง options ที่เลือกและ active
            : collect();

        $extra_price = 0;
        $names = [];
        foreach ($opts as $op) {
            $names[] = (string)$op->name;
            $perDay  = ($op->type === 'รายวัน') || (trim((string)$op->unit) === '/day');
            $qty     = $perDay ? $days : 1;
            $extra_price += (float)$op->price * $qty;
        }
        $options_text = implode(', ', $names);

        // PROMOTION
        $subtotal = $base_price + $extra_price; // ยอดก่อนส่วนลด  ราคาเบื้องต้น + ออปชัน
        $discount = 0.0;
        $code = strtoupper(trim($req->promo_code ?? '')); // อ่านโค้ดโปรโมชัน
        if ($code !== '') {
            $today = today()->toDateString();
            $promo = DB::table('promotions')
                ->where('code', $code)
                ->where(fn($q)=>$q->whereNull('start_date')->orWhere('start_date','<=',$today))
                ->where(fn($q)=>$q->whereNull('end_date')->orWhere('end_date','>=',$today))
                ->where('is_active', 1)
                ->where('status', 'ACTIVE')
                ->first();

            if ($promo) {
                $type  = strtoupper($promo->discount_type ?? 'FIXED');
                $value = (float)($promo->discount_value ?? 0);
                $max   = (float)($promo->max_discount ?? 0);

                $discount = $type === 'PERCENT' ? round($subtotal * ($value/100)) : $value;
                if ($max > 0) $discount = min($discount, $max);
                $discount = min($discount, $subtotal);
            }
        }

        // DEPOSIT ถ้ารถไม่มี ให้คิด 30%
        $deposit = (float)($car->deposit ?? 0);
        if ($deposit <= 0) $deposit = round($subtotal * 0.30);

        // รวมสุทธิ หักส่วนลด + บวกมัดจำ
        $total_price = max(0, $subtotal - $discount + $deposit);
        $ref_code    = 'SC'.now()->format('YmdHis').rand(100,999); //แรนด้อมเลขใบเสร็จ

        try {
            $bookingId = DB::transaction(function () use (
                $user, $car, $req, $pickup, $return, $days,
                $base_price, $extra_price, $discount, $deposit, $total_price,
                $code, $options_text, $ref_code
            ) {
                // เพิ่มเข้าBooking
                $id = DB::table('bookings')->insertGetId([
                    'user_id'      => $user->id,
                    'car_id'       => $car->id,
                    'city'         => $req->city ?: 'Bangkok',
                    'pickup_date'  => $pickup,
                    'return_date'  => $return,
                    'days'         => $days,
                    'base_price'   => $base_price,
                    'extra_price'  => $extra_price,
                    'discount'     => $discount,
                    'deposit'      => $deposit,
                    'total_price'  => $total_price,
                    'promo_code'   => $code ?: null,
                    'options_text' => $options_text,
                    'ref_code'     => $ref_code,
                    'status'       => 'PENDING',
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);

                //  ชำระมัดจำ 
                if ($deposit > 0) {
                    DB::table('payments')->insert([ //เพิ่มเข้าpayment
                        'booking_id'      => $id,
                        'provider'        => 'DEMO',
                        'status'          => 'PAID',
                        'amount'          => $deposit,
                        'transaction_ref' => 'DEMO-'.strtoupper(Str::random(10)),
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                    DB::table('bookings')->where('id',$id)->update([ // หลังจ่ายมัดจำ เปลี่ยนสถานะ booking
                        'status'     => 'DEPOSIT_PAID',
                        'updated_at' => now(),
                    ]);
                }

                return $id;
            });

            return redirect()->route('booking.confirmation', ['id'=>$bookingId])// ไปหน้า Confirmation ใบเสร็จ
                ->with('ok','ชำระเงินมัดจำเรียบร้อยแล้ว');

        } catch (\Throwable $e) {
            Log::error('Booking store failed', [ // เขียน log รายละเอียดความผิดพลาด
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
                'input'   => $req->all(),
            ]);
            return back()->with('error', 'ไม่สามารถบันทึกการจองได้: '.$e->getMessage())->withInput();
        }
    }

    /* หน้า Confirmation */
    public function confirmation($id)
    {
        $booking = DB::table('bookings') //แสดงผลการจอง ใบเสร็จ (booking + car + user)
            ->join('cars',  'bookings.car_id', '=', 'cars.id')
            ->join('users', 'bookings.user_id', '=', 'users.id')
            ->select(
                'bookings.*',
                'cars.brand',
                'cars.name as car_name',
                'users.name as user_name',
                'users.email'
            )
            ->where('bookings.id', $id)
            ->first();

        abort_if(!$booking, 404);

        $optionNames = (string)($booking->options_text ?? ''); //ออปชั่นเปนstring
        return view('supercar.booking-confirmation', compact('booking','optionNames'));
    }

    
     // หน้า My Bookings 
    public function index(Request $req)
    {
        $user = $this->currentUserOrRedirect($req);
        if (!$user) return redirect()->route('login');

        $bookings = DB::table('bookings')
            ->join('cars','bookings.car_id','=','cars.id')
            ->select(
                'bookings.id',
                'bookings.ref_code',
                'bookings.city',
                'bookings.pickup_date',
                'bookings.return_date',
                'bookings.days',
                'bookings.total_price',
                'bookings.status',
                'cars.name as car_name',
                'cars.brand',
                'cars.slug',
                'cars.image_cover'
            )
            ->where('bookings.user_id', $user->id)
            ->orderByDesc('bookings.created_at')
            ->get();

        return view('supercar.bookings', compact('bookings'));
    }

    
     //ยกเลิกการจอง
     
    public function cancel(Request $req, $id)
    {
        $user = $this->currentUserOrRedirect($req);
        if (!$user) {
            return redirect()->route('login')->with('error', 'กรุณาเข้าสู่ระบบก่อนยกเลิกการจอง');
        }

        $booking = DB::table('bookings')->where('id', $id)->where('user_id', $user->id)->first();
        if (!$booking) {
            return back()->with('error', 'ไม่พบข้อมูลการจอง');
        }

        if (in_array($booking->status, ['CANCELLED', 'COMPLETED']) ||
            Carbon::parse($booking->pickup_date)->isPast()) {
            return back()->with('warn', 'ไม่สามารถยกเลิกการจองนี้ได้');
        }

        DB::table('bookings')->where('id', $booking->id)->update([ // อัปเดตสถานะเป็น CANCELLED
            'status' => 'CANCELLED',
            'updated_at' => now(),
        ]);

        return redirect()->route('bookings.index')->with('ok', 'ยกเลิกการจองเรียบร้อยแล้ว');
    }
}
