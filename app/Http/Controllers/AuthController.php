<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // แสดงหน้าเข้าสู่ระบบ (ใช้ร่วมกันทั้งลูกค้าและแอดมิน)
    public function showLogin()
    {
        //เช็คแล้ว พาไปหน้าที่เกี่ยวข้องทันที
        if (session('admin_id')) {
            return redirect()->route('admin.dashboard');
        }
        if (session('user.id')) {
            return redirect()->route('home');
        }
        return view('auth.login');
    }

  
    public function login(Request $request)
    {
        //identity ใช้ตรวจสอบได้ทั้งกรณีที่เป็น username กับ email
        $identity = trim($request->input('identity', $request->input('email', '')));
        $password = (string) $request->input('password', '');

        // Validate 
        $request->validate([
        
            'password' => 'required|string',
        ]);

        if ($identity === '') {
            return back()->withErrors(['identity' => 'กรุณากรอกอีเมล (ลูกค้า) หรือชื่อผู้ใช้ (แอดมิน)'])->withInput();
        }

        // เช็คว่าเป็นอีเมลไหม
        $looksEmail = str_contains($identity, '@');

        // อีเมล ล็อกอินเป็นลูกค้าก่อน (users)
        if ($looksEmail) {
            $user = DB::table('users')->where('email', $identity)->first();
            if ($user && Hash::check($password, $user->password)) {
                
                $request->session()->put('user', [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                ]);
                
                return redirect()->intended(route('home'));
            }

            // อีเมลไม่ผ่าน เผื่อเป็นแอดมิน
            $admin = DB::table('admins')->where('username', $identity)->first();
            if ($admin && Hash::check($password, $admin->password)) {
                session([
                    'admin_id'   => $admin->id,
                    'admin_name' => $admin->full_name,
                    'admin_role' => $admin->role,
                ]);
                return redirect()->route('admin.dashboard');
            }

            return back()->with('error', 'อีเมลหรือรหัสผ่านไม่ถูกต้อง')->withInput();
        }

        // ถ้าไม่ใช่อีเมล ก็เป็นแอดมินก่อน (admins.username)
        $admin = DB::table('admins')->where('username', $identity)->first();
        if ($admin && Hash::check($password, $admin->password)) {
            session([
                'admin_id'   => $admin->id,
                'admin_name' => $admin->full_name,
                'admin_role' => $admin->role,
            ]);
            return redirect()->route('admin.dashboard');
        }

        //  อีเมลของ users แต่ลืมใส่ @  จบที่ error ปกติ
        return back()->with('error', 'ชื่อผู้ใช้/อีเมล หรือรหัสผ่านไม่ถูกต้อง')->withInput();
    }

    // ออกจากระบบ (เคลียร์ได้ทั้งลูกค้าและแอดมิน)
    public function logout(Request $request)
    {
        $request->session()->forget('user'); // ลูกค้า
        $request->session()->forget(['admin_id','admin_name','admin_role']); // แอดมิน
        return redirect()->route('login');
    }
}
