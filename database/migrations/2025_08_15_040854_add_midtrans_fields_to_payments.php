<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            // Tambahkan hanya kolom yang belum ada
            if (!Schema::hasColumn('payments', 'order_id')) {
                $table->string('order_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('payments', 'snap_token')) {
                $table->string('snap_token')->nullable()->after('order_id');
            }
        });
    }


    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['order_id','snap_token']);
        });
    }

};
