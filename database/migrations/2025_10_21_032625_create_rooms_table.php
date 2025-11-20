<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->string('nama_kamar');
            $table->string('tipe_kamar');
            $table->decimal('harga_per_malam', 12, 2);
            $table->integer('kapasitas');
            $table->text('deskripsi')->nullable();
            $table->text('fasilitas')->nullable();
            $table->integer('jumlah_kamar')->default(1); // Tambahkan kolom ini
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rooms');
    }
};
