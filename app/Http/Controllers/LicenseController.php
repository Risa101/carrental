<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class LicenseController extends Controller
{
    
    public function upload(Request $r)
    {
        $r->validate([
            'file'    => 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'number'  => 'required|string|max:64',
            'expire'  => 'required|string', 
            'user_id' => 'nullable|integer',
        ]);

        // หาผู้ใช้ปัจจุบัน 
        $user = auth()->user();
        $userId = $user->id ?? $r->input('user_id') ?? $r->session()->get('user.id');
        if (!$userId) {
            return response()->json(['ok' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อน'], 401);
        }

        // แปลงวันหมดอายุให้รองรับหลายรูปแบบ
        $expireRaw = trim((string)$r->input('expire'));
        $expire = $this->parseDateFlexible($expireRaw);
        if (!$expire) {
            return response()->json([
                'ok'      => false,
                'message' => 'รูปแบบวันที่ไม่ถูกต้อง (ใช้ YYYY-MM-DD หรือ DD/MM/YYYY)',
            ], 422);
        }

        // อัปโหลดไฟล์ไปที่ storage/app/public/licenses
        $path = $r->file('file')->store('licenses', 'public');

        // บันทึก DB
        $id = DB::table('driver_licenses')->insertGetId([
            'user_id'    => $userId,
            'license_no' => $r->number,
            'expire_at'  => $expire->toDateString(),
            'file_path'  => $path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['ok' => true, 'license_id' => $id, 'path' => $path]);
    }

    /* ลบรายการใบขับขี่ของผู้ใช้ปัจจุบัน ใช้กับปุ่มถังขยะในหน้าโปรไฟล์ (method=DELETE) */
    public function destroy(Request $r, int $id)
    {
        $user = auth()->user();
        $userId = $user->id ?? $r->session()->get('user.id');
        if (!$userId) {
            return back()->with('error', 'กรุณาเข้าสู่ระบบก่อน');
        }

        $row = DB::table('driver_licenses')->where('id', $id)->where('user_id', $userId)->first();
        if (!$row) {
            return back()->with('error', 'ไม่พบข้อมูลใบขับขี่');
        }

        // ลบไฟล์ใน storage ถ้ามี
        if (!empty($row->file_path) && Storage::disk('public')->exists($row->file_path)) {
            Storage::disk('public')->delete($row->file_path);
        }

        DB::table('driver_licenses')->where('id', $id)->delete();

        return back()->with('ok', 'ลบใบขับขี่เรียบร้อยแล้ว');
    }

    /* Helper: แปลงวันที่ได้ทั้ง Y-m-d และ d/m/Y */
   protected function parseDateFlexible(string $s): ?\Carbon\Carbon
{
    $s = trim($s);

    // ถ้ามี "T" แสดงว่าเป็นรูปแบบ ISO 8601 เช่น 2025-10-08T00:00:00
    if (str_contains($s, 'T')) {
        try {
            return \Carbon\Carbon::parse($s);
        } catch (\Throwable $e) {
         
        }
    }

   
    $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y', 'm-d-Y'];

    foreach ($formats as $fmt) {
        $dt = \DateTime::createFromFormat($fmt, $s);
        if ($dt) {
            return \Carbon\Carbon::instance($dt);
        }
    }

   
    try {
        return \Carbon\Carbon::parse($s);
    } catch (\Throwable $e) {
        return null;
    }
}

}
