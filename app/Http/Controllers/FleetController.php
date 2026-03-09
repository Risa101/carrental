<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FleetController extends Controller
{
    public function show(Request $request)
    {
        // ดึงรถทั้งหมดจากตาราง cars
        $rows = DB::table('cars')
            ->orderBy('brand')
            ->orderBy('name')
            ->get();

        // แปลงข้อมูลให้ Blade ใช้งานได้โดยตรง
        $cars = $rows->map(function ($r) {
            $slug = $r->slug ?: Str::slug(trim(($r->brand ?? '') . '-' . ($r->name ?? '')), '-');

            return [
                'id' => $r->id,
                'slug' => $slug,
                'brand' => $r->brand,
                'name' => $r->name,
                'tags' => $r->tags,

                // specs หลัก
                'horsepower' => $r->horsepower,
                'top_speed' => $r->top_speed,
                'acceleration' => $r->acceleration,
                'fuel_type' => $r->fuel_type,
                'transmission' => $r->transmission,

                // รูป + ราคา
                'image_cover' => $r->image_cover,
                'gallery' => array_values(array_filter([$r->image_cover])),
                'price_per_day' => $r->price_per_day,
                'deposit' => $r->deposit,

                // สถานะ
                'availability_status' => $r->availability_status ?? 'Available',

                // ใช้ใน compare / js
                'hp' => $r->horsepower,
                'topspeed' => $r->top_speed,
                'accel' => $r->acceleration,
                'fuel' => $r->fuel_type,
                'status' => $r->availability_status ?? 'Available',
                'img_cover' => $r->image_cover,
                'price_day' => $r->price_per_day,

                // ฟอร์แมตราคา
                'price_day_fmt' => '฿' . number_format((int)($r->price_per_day ?? 0), 0),
                'deposit_fmt' => ($r->deposit || $r->deposit === 0)
                    ? '฿' . number_format((int)($r->deposit ?? 0), 0)
                    : '—',
            ];
        });

        
        $slug = $request->query('car');
        $selected = $slug
            ? $cars->firstWhere('slug', $slug)
            : $cars->first();

        
        if (!$selected) {
            $selected = [
                'id' => 0,
                'slug' => '',
                'brand' => '',
                'name' => '',
                'tags' => '',
                'horsepower' => null,
                'top_speed' => null,
                'acceleration' => null,
                'fuel_type' => null,
                'transmission' => null,
                'price_per_day' => 0,
                'deposit' => 0,
                'availability_status' => 'Available',
                'image_cover' => 'img/placeholder.jpg',
                'gallery' => ['img/placeholder.jpg'],
                'price_day_fmt' => '฿0',
                'deposit_fmt' => '฿0',
            ];
        }

        // รถในแบรนด์เดียวกัน
        $brandPeers = $cars
            ->where('brand', $selected['brand'] ?? null)
            ->where('slug', '!=', $selected['slug'] ?? null)
            ->take(6)
            ->values();

        
        return view('supercar.fleet', compact('cars', 'selected', 'brandPeers'));
    }
}
