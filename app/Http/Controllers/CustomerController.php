<?php

namespace App\Http\Controllers;   

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q  = trim($request->get('q',''));
        $st = trim($request->get('status',''));

        $rows = DB::table('users as u')
            ->leftJoin('bookings as b','b.user_id','=','u.id')
            ->when($q !== '', function($sql) use($q){
                $like = '%'.$q.'%';
                $sql->where(function($w) use($like){
                    $w->where('u.name','like',$like)
                      ->orWhere('u.email','like',$like)
                      ->orWhere('u.phone','like',$like);
                });
            })
           
            // ->when($st !== '', fn($sql)=>$sql->where('u.status',$st))
            ->select([
                'u.id','u.name','u.email','u.phone','u.created_at','u.status',
                DB::raw('COUNT(b.id) as total_bookings'),
                DB::raw('COALESCE(SUM(b.total_price),0) as total_spend'),
            ])
            ->groupBy('u.id','u.name','u.email','u.phone','u.created_at','u.status')
            ->orderByDesc('total_spend')
            ->paginate(20)->withQueryString();

        $customers = $rows->through(function($r){
            $r->avatar = 'https://ui-avatars.com/api/?background=2e2728&color=fafafa&name='.urlencode($r->name ?? '');
            return $r;
        });

        return view('admin.customers', compact('customers'));
    }
}
