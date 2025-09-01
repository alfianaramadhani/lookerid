<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('lokers', function (Blueprint $table) {
            $table->longText('qr_token')->nullable()->change();
            $table->dateTime('token_expired_at')->nullable()->change();
        });
    }

    public function down(): void {
        Schema::table('lokers', function (Blueprint $table) {
            $table->string('qr_token', 255)->nullable()->change();
            $table->dateTime('token_expired_at')->nullable()->change();
        });
    }
};
