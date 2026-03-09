<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
   public function index()
{
   
    return view('admin.reports');
}

    public function data(Request $request)
    {
        $year  = (int) ($request->query('year') ?? date('Y'));
        $brand = $request->query('brand'); // '' หรือ null = ทุกแบรนด์

        // base join: bookings + cars (ใช้ cars.brand สำหรับฟิลเตอร์)
        $base = DB::table('bookings as b')
            ->join('cars as c', 'c.id', '=', 'b.car_id')
            ->when($year,  fn($q) => $q->whereYear('b.pickup_date', $year))
            ->when($brand, fn($q) => $q->where('c.brand', $brand));

        // 1) KPI: revenue (YTD) เฉพาะ COMPLETED
        $kpiRevenue = (clone $base)
            ->where('b.status', 'APPROVED')
            ->sum('b.total_price');

        // 2) KPI: Active bookings (APPROVED + IN_PROGRESS)
        $kpiActive = (clone $base)
            ->whereIn('b.status', ['APPROVED'])
            ->count();

        // 3) Top car
        $topCar = (clone $base)
            ->selectRaw('c.id, c.name as car, c.brand,
                         COUNT(*) as bookings,
                         SUM(b.days) as days,
                         SUM(CASE WHEN b.status IN ("COMPLETED","APPROVED","IN_PROGRESS")
                                  THEN b.total_price ELSE 0 END) as revenue')
            ->groupBy('c.id','c.name','c.brand')
            ->orderByDesc('bookings')->orderByDesc('days')
            ->first();

        // 4) Monthly revenue
        $monthly = (clone $base)
            ->whereIn('b.status', ['COMPLETED','APPROVED','IN_PROGRESS'])
            ->selectRaw('MONTH(b.pickup_date) as m, SUM(b.total_price) as revenue')
            ->groupBy('m')->orderBy('m')
            ->pluck('revenue','m');

        $m12 = array_fill(1, 12, 0);
        foreach ($monthly as $m => $rev) $m12[$m] = (int)$rev;

        // 5) Status counts
        $status = (clone $base)
            ->select('b.status', DB::raw('COUNT(*) as cnt'))
            ->groupBy('b.status')
            ->pluck('cnt','b.status');

        // 6) Top rented cars
        $topCars = (clone $base)
            ->selectRaw('c.id, c.name as car, c.brand,
                         COUNT(*) as bookings,
                         SUM(b.days) as days,
                         SUM(CASE WHEN b.status IN ("COMPLETED","APPROVED","IN_PROGRESS")
                                  THEN b.total_price ELSE 0 END) as revenue')
            ->groupBy('c.id','c.name','c.brand')
            ->orderByDesc('bookings')->orderByDesc('days')
            ->get();

        // 7) Loyal customers
        $loyal = DB::table('bookings as b')
            ->join('users as u','u.id','=','b.user_id')
            ->join('cars as c','c.id','=','b.car_id')
            ->when($year,  fn($q)=>$q->whereYear('b.pickup_date',$year))
            ->when($brand, fn($q)=>$q->where('c.brand',$brand))
            ->selectRaw('u.id, u.name,
                         COUNT(*) as bookings,
                         SUM(CASE WHEN b.status IN ("COMPLETED","APPROVED","IN_PROGRESS")
                                  THEN b.total_price ELSE 0 END) as spend,
                         MAX(b.pickup_date) as last_booking')
            ->groupBy('u.id','u.name')
            ->orderByDesc('bookings')->orderByDesc('spend')
            ->limit(12)
            ->get();

        return response()->json([
            'kpi'    => [
                'revenue' => (int)$kpiRevenue,
                'active'  => (int)$kpiActive,
                'topCar'  => $topCar,
            ],
            'charts' => [
                'monthly' => array_values($m12),
                'status'  => $status,
                'topCars' => $topCars,
            ],
            'tables' => [
                'topCars' => $topCars,
                'loyal'   => $loyal,
            ],
        ]);
    }
}
