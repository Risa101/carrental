<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::table('bookings', function (Blueprint $t) {
      // ใช้ TEXT แทน JSON เพื่อรองรับ MySQL เก่าๆ ได้ด้วย
      if (!Schema::hasColumn('bookings','options_json')) {
        $t->longText('options_json')->nullable()->after('promo_code');
      }
    });
  }
  public function down(): void {
    Schema::table('bookings', function (Blueprint $t) {
      if (Schema::hasColumn('bookings','options_json')) {
        $t->dropColumn('options_json');
      }
    });
  }
};

