<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    /** แสดงหน้าโปรไฟล์  รายการใบขับขี่ของผู้ใช้ */
    public function show(Request $r)
    {
        
        $id = auth()->id() ?: $r->session()->get('user.id');
        if (!$id) {
            return redirect()->route('login');
        }

        $user = DB::table('users')->where('id', $id)->first();

        // ดึงรายการใบขับขี่ผูกกับผู้ใช้ปัจจุบัน 
        $licenses = DB::table('driver_licenses')
            ->where('user_id', $id)
            ->orderByDesc('created_at')
            ->get();

        return view('supercar.profile', compact('user', 'licenses'));
    }

    /** บันทึกแก้ไขโปรไฟล์ผู้ใช้ */
    public function update(Request $r)
    {
        $id = auth()->id() ?: $r->session()->get('user.id');
        if (!$id) {
            return redirect()->route('login');
        }

        $r->validate([
            'first_name'    => 'required|string|max:120',
            'last_name'     => 'nullable|string|max:120',
            'email'         => 'required|email|max:190|unique:users,email,' . $id,
            'phone'         => 'nullable|string|max:30',
            'date_of_birth' => 'nullable|date',
        ]);

        $fullName = trim($r->first_name . ' ' . ($r->last_name ?? ''));

        DB::table('users')->where('id', $id)->update([
            'name'          => $fullName,
            'email'         => $r->email,
            'phone'         => $r->phone,
            'date_of_birth' => $r->date_of_birth,
            'updated_at'    => now(),
        ]);

        return back()->with('ok', 'อัปเดตโปรไฟล์เรียบร้อย');
    }
    public function uploadLicense(Request $r)
    {
        $r->validate([
            'file'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'number' => 'required|string|max:64',
            'expire' => 'required|date',
        ]);

        // ระบุตัวตนผู้ใช้ 
        $userId = auth()->id() ?: $r->session()->get('user.id');
        if (!$userId) {
            return response()->json(['ok'=>false,'message'=>'กรุณาเข้าสู่ระบบก่อน'], 401);
        }

        $path = $r->file('file')->store('licenses', 'public');

        $id = DB::table('driver_licenses')->insertGetId([
            'user_id'    => $userId,
            'license_no' => $r->number,
            'expire_at'  => $r->expire,
            'file_path'  => $path,
            'status'     => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['ok'=>true, 'license_id'=>$id, 'path'=>$path]);
    }

    public function deleteLicense(Request $r, $id)
    {
        $userId = auth()->id() ?: $r->session()->get('user.id');
        if (!$userId) {
            return back()->with('error', 'กรุณาเข้าสู่ระบบก่อน');
        }

        $lic = DB::table('driver_licenses')->where('id', $id)->where('user_id', $userId)->first();
        if (!$lic) {
            return back()->with('error', 'ไม่พบข้อมูลใบขับขี่');
        }

        // ลบไฟล์จริงถ้ามี
        if ($lic->file_path && Storage::disk('public')->exists($lic->file_path)) {
            Storage::disk('public')->delete($lic->file_path);
        }

        DB::table('driver_licenses')->where('id', $lic->id)->delete();

        return back()->with('ok', 'ลบใบขับขี่เรียบร้อยแล้ว');
    }
}

