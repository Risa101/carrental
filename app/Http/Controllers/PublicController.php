<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    /** หน้าแรก (โชว์รถที่ Available ทั้งหมด + รีวิวล่าสุด) */
 public function home(Request $req)
{
    // รถหน้าแรก
    $cars = DB::table('cars')
        ->where('availability_status', 'Available')
        ->orderBy('id', 'asc')
        ->get();

    // ดึงรีวิวล่าสุด  ชื่อผู้ใช้ (ถ้ามี)
    $reviews = DB::table('reviews')
        ->leftJoin('users', 'reviews.user_id', '=', 'users.id')
        ->select('reviews.*', 'users.name as user_name')
        ->orderByDesc('reviews.created_at')
        ->limit(6)
        ->get();

    // ค่าเฉลี่ยดาว  จำนวนรีวิว
    $agg = DB::table('reviews')
        ->selectRaw('COALESCE(AVG(rating),0) as avg_rating, COUNT(*) as cnt')
        ->first();
    $avgRating   = round((float)$agg->avg_rating, 1);
    $reviewCount = (int)$agg->cnt;

    // อนุญาตรีวิวเฉพาะผู้ที่เคยจอง (ถ้าล็อกอิน)
    $userId = auth()->id() ?? $req->session()->get('user.id');
    $canReview = false;
    if ($userId) {
        $hasBooking = DB::table('bookings')
            ->where('user_id', $userId)
            ->whereNotIn('status', ['CANCELLED'])
            ->exists();
        $canReview = $hasBooking; // เคยจองอย่างน้อย 1 รายการ
    }

    return view('supercar.home', compact('cars','reviews','avgRating','reviewCount','canReview'));
}

    /** Fleet (รายการรถ + detail) */
    public function fleet(Request $request)
    {
        $rows = DB::table('cars')->orderBy('brand')->orderBy('name')->get();

        $cars = $rows->map(function ($r) {
            return [
                'id'                 => $r->id,
                'slug'               => $r->slug,
                'brand'              => $r->brand,
                'name'               => $r->name,
                'tags'               => $r->tags,

                
                'horsepower'         => $r->horsepower,
                'top_speed'          => $r->top_speed,
                'acceleration'       => $r->acceleration,
                'fuel_type'          => $r->fuel_type,
                'transmission'       => $r->transmission,

                'image_cover'        => $r->image_cover,
                'gallery'            => array_values(array_filter([$r->image_cover])),
                'price_per_day'      => $r->price_per_day,
                'deposit'            => $r->deposit,
                'availability_status'=> $r->availability_status ?? 'Available',

               
                'hp'        => $r->horsepower,
                'topspeed'  => $r->top_speed,
                'accel'     => $r->acceleration,
                'fuel'      => $r->fuel_type,
                'status'    => $r->availability_status ?? 'Available',
                'img_cover' => $r->image_cover,
                'price_day' => $r->price_per_day,

                'price_day_fmt' => '฿'.number_format((int)($r->price_per_day ?? 0), 0),
                'deposit_fmt'   => ($r->deposit || $r->deposit === 0)
                                    ? '฿'.number_format((int)($r->deposit ?? 0), 0) : '—',
            ];
        });

        $slug = $request->query('car');
        $selected = $slug ? $cars->firstWhere('slug', $slug) : $cars->first();

        if (!$selected) {
            $selected = [
                'id'=>0,'slug'=>'','brand'=>'','name'=>'','tags'=>'',
                'horsepower'=>null,'top_speed'=>null,'acceleration'=>null,
                'fuel_type'=>null,'transmission'=>null,
                'price_per_day'=>0,'deposit'=>0,'availability_status'=>'Available',
                'image_cover'=>'img/placeholder.jpg','gallery'=>['img/placeholder.jpg'],
                'price_day_fmt'=>'฿0','deposit_fmt'=>'—',
            ];
        }

        $brandPeers = $cars
            ->where('brand', $selected['brand'] ?? null)
            ->where('slug', '!=', $selected['slug'] ?? null)
            ->take(6)->values();

        return view('supercar.fleet', compact('cars','selected','brandPeers'));
    }

    /**  หน้าโปรโมชั่น */
    public function promo()
    {
        $coupons = DB::table('promotions')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('supercar.promo', compact('coupons'));
    }
}
