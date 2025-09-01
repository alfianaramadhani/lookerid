<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokers', function (Blueprint $table) {
            $table->id();
            $table->string('nama_loker'); // nama atau kode loker
            $table->enum('status', ['terbuka', 'tertutup'])->default('tertutup');
            $table->enum('usage_status', ['available', 'in_use'])->default('available');
            $table->unsignedBigInteger('user_id')->nullable(); // user yang sedang pakai
            $table->longText('qr_token')->nullable();
            $table->timestamp('token_expired_at')->nullable();
            $table->timestamps();
            $table->softDeletes(); // biar ada deleted_at

            // Optional: relasi user
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokers');
    }
};
