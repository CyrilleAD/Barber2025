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
        Schema::table('reservations', function (Blueprint $table) {
            $table->foreign(['availability_id'], 'fk_res_avail')->references(['id'])->on('availabilities')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['user_id'], 'fk_res_user')->references(['id'])->on('users')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropForeign('fk_res_avail');
            $table->dropForeign('fk_res_user');
        });
    }
};
