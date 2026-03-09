<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminRegisterController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate([
            'full_name' => ['required','string','max:120'],
            'phone'     => ['nullable','string','max:30'],
            'username'  => ['required','string','max:60','unique:admins,username'],
            'role'      => ['required', Rule::in(['ADMIN','OPS','CS','CHAUFFEUR'])],
            'password'  => ['required','confirmed','min:8'],
        ]);

        DB::table('admins')->insert([
            'full_name' => $data['full_name'],
            'phone'     => $data['phone'] ?? null,
            'username'  => $data['username'],
            'role'      => $data['role'],
            'password'  => Hash::make($data['password']),
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);

        return back()->with('ok', 'สร้างบัญชีแอดมินสำเร็จ');
    }
}
