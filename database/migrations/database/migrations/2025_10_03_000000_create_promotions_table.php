<?php

// database/migrations/2025_10_03_000000_create_promotions_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('promotions', function (Blueprint $t) {
            $t->id();
            $t->enum('type', ['COUPON','AUTOMATIC']);
            $t->string('code', 50)->nullable()->unique();     // null ได้ในกรณี AUTOMATIC
            $t->string('name', 160);

            $t->enum('discount_type', ['PERCENT','FIXED']);
            $t->unsignedInteger('discount_value');            // amount ในฟอร์มจะ map มาที่นี่
            $t->unsignedInteger('max_discount')->nullable();  // สำหรับเปอร์เซ็นต์

            $t->date('start_date')->nullable();
            $t->date('end_date')->nullable();

            $t->enum('status', ['ACTIVE','INACTIVE','SCHEDULED'])->default('ACTIVE');

            $t->unsignedInteger('usage_limit')->nullable();    // 0 = unlimited → เราแปลงเป็น null
            $t->unsignedInteger('per_user_limit')->nullable();
            $t->unsignedInteger('min_spend')->nullable();

            $t->enum('applies_to', ['ALL','BRAND','CAR'])->default('ALL');
            $t->string('applies_value', 100)->nullable();

            $t->enum('stackable', ['YES','NO'])->default('NO');

            $t->string('description', 255)->nullable();

            // ไม่จำเป็นต้องมี is_active ถ้าใช้ status แล้ว
            $t->unsignedInteger('used')->default(0); // ถ้าจะนับการใช้งาน

            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('promotions'); }
};


