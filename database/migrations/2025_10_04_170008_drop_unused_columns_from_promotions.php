<?php

// database/migrations/xxxx_xx_xx_xxxxxx_drop_unused_columns_from_promotions.php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends \Illuminate\Database\Migrations\Migration {
    public function up(): void
    {
        Schema::table('promotions', function (Blueprint $t) {
            // เช็คก่อนลบ เผื่อบาง env ไม่มีคอลัมน์
            foreach (['usage_limit','per_user_limit','min_spend','applies_to','applies_value','stackable'] as $col) {
                if (Schema::hasColumn('promotions', $col)) $t->dropColumn($col);
            }
        });
    }

    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $t) {
            // ใส่กลับ (ถ้าจำเป็น)
            if (!Schema::hasColumn('promotions','usage_limit'))     $t->integer('usage_limit')->nullable();
            if (!Schema::hasColumn('promotions','per_user_limit')) $t->integer('per_user_limit')->nullable();
            if (!Schema::hasColumn('promotions','min_spend'))      $t->decimal('min_spend',10,2)->nullable();
            if (!Schema::hasColumn('promotions','applies_to'))     $t->string('applies_to',20)->nullable();
            if (!Schema::hasColumn('promotions','applies_value'))  $t->string('applies_value',100)->nullable();
            if (!Schema::hasColumn('promotions','stackable'))      $t->enum('stackable',['YES','NO'])->nullable();
        });
    }
};

