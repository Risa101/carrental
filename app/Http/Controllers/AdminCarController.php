<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminCarController extends Controller
{
    
     //แสดงหน้า Cars  ค้นหา/กรอง
     
    public function index(Request $r)
    {
        $q  = trim($r->query('q', ''));
        $st = trim($r->query('status', ''));

        $cars = DB::table('cars')
            ->when($q, function ($qq) use ($q) {
                $qq->where(function ($sub) use ($q) {
                    $sub->where('brand', 'like', "%$q%")
                        ->orWhere('name', 'like', "%$q%")
                        ->orWhere('slug', 'like', "%$q%");
                });
            })
            ->when($st, fn ($qq) => $qq->where('availability_status', $st))
            ->orderByDesc('id')
            ->get();

        return view('admin.cars', compact('cars', 'q', 'st'));
    }

    
     //เพิ่ม/อัปเดตรถ
     
   public function save(Request $r)
{
    $isUpdate = filled($r->id);

    // ถ้าเป็นการอัปเดต ดึงค่าเก่ามาไว้ก่อนเพื่อใช้ fallback
    $old = null;
    if ($isUpdate) {
        $old = DB::table('cars')->where('id', $r->id)->first();
        if (!$old) {
            return back()->with('error', 'ไม่พบข้อมูลรถที่ต้องการอัปเดต');
        }
    }

    
    $rules = [
        'id'                  => 'nullable|integer',
        'slug'                => ['required','string','max:100', Rule::unique('cars','slug')->ignore($r->id ?? null, 'id')],
        'brand'               => $isUpdate ? 'nullable|string|max:100' : 'required|string|max:100',
        'name'                => $isUpdate ? 'nullable|string|max:150' : 'required|string|max:150',
        'tags'                => 'nullable|string|max:200',

        'price_per_day'       => $isUpdate ? 'nullable|numeric|min:0' : 'required|numeric|min:0',
        'deposit'             => 'nullable|numeric|min:0',

        'horsepower'          => 'nullable|integer',
        'top_speed'           => 'nullable|integer',
        'acceleration'        => 'nullable|string|max:50',
        'fuel_type'           => 'nullable|string|max:50',
        'transmission'        => 'nullable|string|max:30',
        'image_cover'         => 'nullable|string|max:255',

        'availability_status' => ['required', Rule::in(['Available','Reserved','Maintenance'])],
    ];

    $data = $r->validate($rules);

    // เคลียร์ path รูป (ถ้ามีการส่งมา)
    $imagePath = array_key_exists('image_cover', $data) ? ($data['image_cover'] ?: null) : null;
    if ($imagePath) $imagePath = ltrim($imagePath, '/');

    // helper เลือกค่าจาก request ถ้าไม่ได้ส่งมาให้ใช้ค่าจาก $old
    $pick = function ($key, $default = null) use ($data, $old) {
        if (array_key_exists($key, $data) && $data[$key] !== null && $data[$key] !== '') {
            return $data[$key];
        }
        return $old ? ($old->{$key} ?? $default) : $default;
    };

    $payload = [
        'slug'                => $pick('slug',            $old->slug ?? null),       
        'brand'               => $pick('brand',           $old->brand ?? null),
        'name'                => $pick('name',            $old->name ?? null),
        'tags'                => $pick('tags',            $old->tags ?? null),

        'price_per_day'       => $pick('price_per_day',   $old->price_per_day ?? 0),
        'deposit'             => $pick('deposit',         $old->deposit ?? null),

        'horsepower'          => $pick('horsepower',      $old->horsepower ?? null),
        'top_speed'           => $pick('top_speed',       $old->top_speed ?? null),
        'acceleration'        => $pick('acceleration',    $old->acceleration ?? null),
        'fuel_type'           => $pick('fuel_type',       $old->fuel_type ?? null),
        'transmission'        => $pick('transmission',    $old->transmission ?? null),
        'image_cover'         => $imagePath ?? ($old->image_cover ?? null),

        'availability_status' => $pick('availability_status', $old->availability_status ?? 'Available'),
        'updated_at'          => now(),
    ];

    if ($isUpdate) {
        DB::table('cars')->where('id', $r->id)->update($payload);
        return back()->with('ok', 'อัปเดตรถเรียบร้อย');
    }

    // create
    $payload['created_at'] = now();
    DB::table('cars')->insert($payload);
    return back()->with('ok', 'เพิ่มรถเรียบร้อย');
}
public function delete(Request $r, $id)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return back()->with('error', 'ID ไม่ถูกต้อง');
        }

        $car = DB::table('cars')->where('id', $id)->first();
        if (!$car) {
            return back()->with('error', 'ไม่พบรถที่ต้องการลบ');
        }

        // ตรวจสอบว่ามี booking อยู่หรือไม่
        $hasActiveBookings = DB::table('bookings')
            ->where('car_id', $id)
            ->whereIn('status', ['PENDING','APPROVED','DEPOSIT_PAID'])
            ->exists();

        if ($hasActiveBookings) {
            return back()->with('error', 'ลบไม่ได้ รถคันนี้มีการจองที่ยังไม่เสร็จสิ้น');
        }

        DB::beginTransaction();
        try {
            DB::table('cars')->where('id', $id)->delete();

            if (!empty($car->image_cover)) {
                $path = public_path(ltrim($car->image_cover, '/'));
                if (is_file($path)) {
                    @unlink($path);
                }
            }

            DB::commit();
            return back()->with('ok', 'ลบรถเรียบร้อย');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'ลบไม่สำเร็จ: '.$e->getMessage());
        }
    }
}