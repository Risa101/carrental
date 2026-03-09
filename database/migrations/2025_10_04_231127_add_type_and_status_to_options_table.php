<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('options', function (Blueprint $table) {
        $table->string('type')->default('รายวัน'); // รายวัน / เหมา
        $table->boolean('active')->default(true);  // true=Active, false=Inactive
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('options', function (Blueprint $table) {
            //
        });
    }
};
