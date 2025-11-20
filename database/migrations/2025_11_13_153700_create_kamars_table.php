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
        Schema::create('kamars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->onDelete('cascade');
            $table->string('nama_kamar');
            $table->string('tipe_kamar');
            $table->decimal('harga_per_malam', 12, 2);
            $table->integer('kapasitas');
            $table->text('deskripsi');
            $table->text('fasilitas');
            $table->integer('jumlah_kamar_tersedia');
            $table->string('gambar')->nullable();
            $table->string('slug')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};
