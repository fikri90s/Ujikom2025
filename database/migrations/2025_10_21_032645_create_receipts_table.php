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
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
    $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
    $table->foreignId('resepsionis_id')->constrained('users')->onDelete('cascade');
    $table->text('details'); // info kamar, tanggal, harga, dll
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
