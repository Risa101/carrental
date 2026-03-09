<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $t) {
            $t->increments('id'); // int(10) unsigned auto_increment

            $t->unsignedInteger('user_id')->nullable();
            $t->foreign('user_id')
              ->references('id')->on('users')
              ->onDelete('set null');

            $t->unsignedTinyInteger('rating'); // 1–5
            $t->string('title', 160)->nullable();
            $t->text('comment')->nullable();

            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
