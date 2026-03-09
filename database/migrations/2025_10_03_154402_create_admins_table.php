<?php

// database/migrations/xxxx_xx_xx_xxxxxx_alter_admins_defaults.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('admins', function (Blueprint $t) {
            $t->string('remember_token', 100)->nullable()->change();
            $t->timestamp('last_login_at')->nullable()->change();
             $t->string('password', 255)->change();
            $t->boolean('is_active')->default(true)->change();
        });
    }
    public function down(): void {/* optional */}
};

