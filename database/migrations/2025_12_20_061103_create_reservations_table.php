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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();  // unsignedBigInteger auto-increment
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('availability_id')->constrained('availabilities')->onDelete('cascade');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->nullable()->default('pending');
            $table->text('note')->nullable();
            $table->timestamps();

            // Index pour recherche rapide
            $table->index('status');
            $table->index('user_id');
            $table->index('availability_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
