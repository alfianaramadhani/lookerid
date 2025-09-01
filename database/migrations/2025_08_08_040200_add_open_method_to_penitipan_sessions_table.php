<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOpenMethodToPenitipanSessionsTable extends Migration
{
    public function up()
    {
        Schema::table('penitipan_sessions', function (Blueprint $table) {
            $table->string('open_method')->nullable()->after('user_id'); 
            // nullable supaya data lama yang belum punya nilai ini tetap aman
        });
    }

    public function down()
    {
        Schema::table('penitipan_sessions', function (Blueprint $table) {
            $table->dropColumn('open_method');
        });
    }
}
