<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    // แสดงหน้า Register (ลูกค้า)
    public function index()
    {
        return view('auth.register');
    }

    // รับฟอร์มสมัครสมาชิก
    public function store(Request $req)
    {
        $req->validate([
            'name'     => ['required','string','max:120'],
            'email'    => ['required','string','email','max:190','unique:users,email'],
            'password' => ['required','confirmed','min:8'],
            'phone'    => ['nullable','string','max:30'],
        ]);

        $id = DB::table('users')->insertGetId([
            'name'       => $req->name,
            'email'      => $req->email,
            'password'   => Hash::make($req->password),
            'phone'      => $req->phone,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user = DB::table('users')->where('id', $id)->first();
        $req->session()->put('user', ['id'=>$user->id, 'name'=>$user->name, 'email'=>$user->email]);

        return redirect()->route('profile');
    }
}
