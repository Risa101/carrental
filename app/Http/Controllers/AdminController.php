<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
   //DASHBOARD 
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    //DASHBOARD DATA (JSON)
    public function dashboardData(Request $request)
    {
        $year = (int) ($request->query('year') ?? date('Y'));

        $totalCars = DB::table('cars')->count();

        // Revenue (Approved)
        $revenueMonthly = DB::table('bookings')
            ->whereYear('pickup_date', $year)
            ->where('status', 'APPROVED')
            ->selectRaw('MONTH(pickup_date) as m, SUM(total_price) as rev')
            ->groupBy('m')->pluck('rev','m')->all();
        $rev12 = array_fill(1,12,0);
        foreach ($revenueMonthly as $m=>$v) { $rev12[$m]=(int)$v; }

        // Status counts
        $statusCounts = [];
        foreach (DB::table('bookings')
                    ->whereYear('pickup_date',$year)
                    ->select('status', DB::raw('COUNT(*) as cnt'))
                    ->groupBy('status')->get() as $r) {
            $statusCounts[$r->status]=(int)$r->cnt;
        }

        // Ongoing monthly (นับ Approved)
        $inprog12 = array_fill(1,12,0);
        foreach (DB::table('bookings')
                    ->whereYear('pickup_date',$year)
                    ->where('status','APPROVED')
                    ->selectRaw('MONTH(pickup_date) as m, COUNT(*) as c')
                    ->groupBy('m')->pluck('c','m')->all() as $m=>$c) {
            $inprog12[$m]=(int)$c;
        }

        // Utilization
        $bookedDaysMonthly = DB::table('bookings')
            ->whereYear('pickup_date', $year)
            ->whereIn('status', ['APPROVED'])
            ->selectRaw('MONTH(pickup_date) as m, SUM(COALESCE(days,0)) as d')
            ->groupBy('m')->pluck('d','m')->all();

        $utilPct12 = array_fill(1,12,0.0);
        for ($m=1; $m<=12; $m++) {
            $booked = (int)($bookedDaysMonthly[$m] ?? 0);
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $year);
            $avail = max(1, $totalCars * $daysInMonth);
            $utilPct12[$m] = round(100.0 * $booked / $avail, 1);
        }

        return response()->json([
            'year' => $year,
            'cards' => [
                'revenueMonthly' => array_values($rev12),
                'ongoingMonthly' => array_values($inprog12),
                'utilPctMonthly' => array_values($utilPct12),
            ],
            'charts' => [
                'revenueMonthly' => array_values($rev12),
                'statusCounts'   => $statusCounts,
                'utilPctMonthly' => array_values($utilPct12),
            ],
            'meta' => [
                'totalCars' => $totalCars,
            ],
        ]);
    }

    //REPORTS 
    public function reports()
    {
        return view('admin.reports');
    }

    //CUSTOMERS 
    public function customers(Request $request)
    {
        $q  = trim($request->get('q',''));
        $st = trim($request->get('status',''));

        $rows = DB::table('users as u')
            ->leftJoin('bookings as b', 'b.user_id', '=', 'u.id')
            ->when($q !== '', function ($sql) use ($q) {
                $like = '%'.$q.'%';
                $sql->where(function ($w) use ($like) {
                    $w->where('u.name',  'like', $like)
                      ->orWhere('u.email','like', $like)
                      ->orWhere('u.phone','like', $like);
                });
            })
            ->when($st !== '', fn($sql) => $sql->where('u.status', $st))
            ->select([
                'u.id','u.name','u.email','u.phone','u.created_at','u.status',
                DB::raw('COUNT(b.id) as total_bookings'),
                DB::raw('COALESCE(SUM(b.total_price),0) as total_spend'),
            ])
            ->groupBy('u.id','u.name','u.email','u.phone','u.created_at','u.status')
            ->orderByDesc('total_spend')
            ->orderBy('u.name')
            ->paginate(20)
            ->withQueryString();

        $customers = $rows->through(function ($r) {
            $r->avatar = 'https://ui-avatars.com/api/?background=2e2728&color=fafafa&name=' . urlencode($r->name ?? '');
            return $r;
        });

        return view('admin.customers', compact('customers'));
    }

   // CUSTOMER PROFILE 
    public function showCustomer($id)
    {
        $customer = DB::table('users')->where('id', $id)->first();
        if (!$customer) {
            return redirect()->route('admin.customers')->with('error', 'ไม่พบข้อมูลลูกค้า');
        }

        $bookings = DB::table('bookings as b')
            ->leftJoin('users as u', 'u.id', '=', 'b.user_id')
            ->leftJoin('cars  as c', 'c.id', '=', 'b.car_id')
            ->where('b.user_id', $id)
            ->orderByDesc('b.created_at')
            ->selectRaw('
                b.id               as booking_id,
                b.ref_code         as ref_code,
                b.city             as city,
                b.pickup_date      as pickup_date,
                b.return_date      as return_date,
                b.days             as days,
                b.total_price      as total_price,
                b.status           as status,
                b.created_at       as created_at,
                u.id               as customer_id,
                u.name             as customer_name,
                u.email            as email,
                COALESCE(c.brand, "") as brand,
                COALESCE(c.name,  "") as car_name
            ')
            ->get();

        $license = DB::table('driver_licenses')
            ->where('user_id', $id)
            ->orderByDesc('created_at')
            ->first();

        $customerData = [
            'id'         => $customer->id,
            'name'       => $customer->name,
            'email'      => $customer->email,
            'phone'      => $customer->phone,
            'status'     => 'ACTIVE',
            'created_at' => $customer->created_at,
            'docs'       => [
                'driver_license' => $license ? asset('storage/'.$license->file_path) : null,
            ],
        ];

    
        return view('admin.customer-profile', compact('customerData','bookings'));
    }

    /* PROMOTIONS — LIST */
    public function promotions()
    {
        $promos = DB::table('promotions')->orderBy('id', 'desc')->get();
        return view('admin.promotions', ['promos' => $promos]);
    }

    /* ADD PAGE (ถ้ามีใช้) */
    public function promoAdd()
    {
        return view('admin.add_promo');
    }

    /* STORE จากหน้า Add*/
    public function promoStore(Request $r)
    {
        $r->validate([
            'code'           => ['required', 'string', 'max:50', 'unique:promotions,code'],
            'discount_type'  => ['required', Rule::in(['FIXED','PERCENT'])],
            'discount_value' => ['required', 'numeric', 'min:1'],
            'max_discount'   => ['nullable', 'numeric', 'min:0'],
            'description'    => ['nullable', 'string', 'max:255'],
            'start_date'     => ['nullable', 'date'],
            'end_date'       => ['nullable', 'date', 'after_or_equal:start_date'],
            'status'         => ['nullable', Rule::in(['ACTIVE','INACTIVE','SCHEDULED'])],
            'is_active'      => ['nullable'],
        ]);

        DB::table('promotions')->insert([
            'code'           => strtoupper($r->code),
            'description'    => $r->description,
            'discount_type'  => $r->discount_type,
            'discount_value' => $r->discount_value,
            'max_discount'   => $r->max_discount ?: null,
            'start_date'     => $r->filled('start_date') ? $r->start_date : null,
            'end_date'       => $r->filled('end_date')   ? $r->end_date   : null,
            'status'         => $r->status ?: 'ACTIVE',
            'is_active'      => $r->filled('is_active') ? 1 : 0,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect()->route('admin.promotions')->with('ok', 'เพิ่มโปรโมชั่นใหม่เรียบร้อย');
    }

    /* PROMOTIONS — SAVE */
    public function promoSave(Request $r)
    {
        
        $data = $r->all();

        $norm = function ($v) {
            if (!$v) return null;
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) return $v;          // Y-m-d
            if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $v, $m)) {      // d/m/Y
                return "{$m[3]}-{$m[2]}-{$m[1]}";
            }
           
            $ts = strtotime($v);
            if ($ts) return date('Y-m-d', $ts);
            return null;
        };

        $data['start_date'] = $norm($data['start_date'] ?? null);
        $data['end_date']   = $norm($data['end_date'] ?? null);

        $validated = Validator::make($data, [
            'id'             => ['nullable','integer','min:1'],
            'code'           => ['required','string','max:50', Rule::unique('promotions','code')->ignore($data['id'] ?? null)],
            'discount_type'  => ['required', Rule::in(['FIXED','PERCENT'])],
            'discount_value' => ['required','numeric','min:1'],
            'max_discount'   => ['nullable','numeric','min:0'],
            'description'    => ['nullable','string','max:255'],
            'start_date'     => ['nullable','date_format:Y-m-d'],
            'end_date'       => ['nullable','date_format:Y-m-d','after_or_equal:start_date'],
            'status'         => ['nullable', Rule::in(['ACTIVE','INACTIVE','SCHEDULED'])],
            'is_active'      => ['nullable','boolean'],
        ])->validate();

        $payload = [
            'code'           => strtoupper($validated['code']),
            'description'    => $validated['description'] ?? null,
            'discount_type'  => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'max_discount'   => $validated['max_discount'] ?? null,
            'start_date'     => $validated['start_date'] ?? null,
            'end_date'       => $validated['end_date'] ?? null,
            'status'         => $validated['status'] ?? 'ACTIVE',
            'is_active'      => !empty($validated['is_active']) ? 1 : 0,
            'updated_at'     => now(),
        ];

        if (!empty($validated['id'])) {
            DB::table('promotions')->where('id', $validated['id'])->update($payload);
        } else {
            $payload['created_at'] = now();
            DB::table('promotions')->insert($payload);
        }

        return response()->json(['ok' => true]);
    }

    /*PROMOTIONS — DELETE*/
    public function promoDelete($id)
    {
        $ok = DB::table('promotions')->where('id', (int)$id)->delete();
        return response()->json(['ok' => (bool)$ok]);
    }
}
