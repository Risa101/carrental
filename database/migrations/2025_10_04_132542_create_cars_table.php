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
    if (!Schema::hasTable('cars')) {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('brand', 100);
            $table->string('name', 150);
            $table->string('tags', 200)->nullable();
            $table->decimal('price_per_day', 12, 0)->default(0);
            $table->string('image_cover', 255)->nullable();
            $table->integer('horsepower')->nullable();
            $table->integer('top_speed')->nullable();
            $table->string('acceleration', 50)->nullable();
            $table->string('fuel_type', 50)->nullable();
            $table->string('transmission', 20)->nullable();
            $table->integer('price_per_hour')->nullable();
            $table->integer('price_per_week')->nullable();
            $table->integer('deposit')->nullable();
            $table->enum('availability_status', ['Available', 'Reserved', 'Maintenance'])->default('Available');
            $table->decimal('rating', 2, 1)->nullable();
            $table->timestamps();
        });
    }
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
