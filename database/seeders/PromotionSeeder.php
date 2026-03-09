<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('promotions')->insert([
            [
                'type'           => 'COUPON',
                'code'           => 'THDEALS50',
                'name'           => 'Thailand Deals 50%',
                'discount_type'  => 'PERCENT',
                'discount_value' => 50,
                'max_discount'   => 30000,
                'start_date'     => today()->toDateString(),
                'end_date'       => today()->addMonth()->toDateString(),
                'status'         => 'ACTIVE',
                'usage_limit'    => 100,
                'per_user_limit' => 1,
                'min_spend'      => 50000,
                'applies_to'     => 'ALL',
                'applies_value'  => null,
                'stackable'      => 'NO',
                'description'    => 'Launch campaign',
                'used'           => 0,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'type'           => 'AUTOMATIC',
                'code'           => null,
                'name'           => 'Ferrari Autumn ฿20,000 off',
                'discount_type'  => 'FIXED',
                'discount_value' => 20000,
                'max_discount'   => null,
                'start_date'     => today()->toDateString(),
                'end_date'       => today()->addWeeks(2)->toDateString(),
                'status'         => 'SCHEDULED',
                'usage_limit'    => null,
                'per_user_limit' => null,
                'min_spend'      => null,
                'applies_to'     => 'BRAND',
                'applies_value'  => 'Ferrari',
                'stackable'      => 'YES',
                'description'    => 'Auto discount for Ferrari',
                'used'           => 0,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}
