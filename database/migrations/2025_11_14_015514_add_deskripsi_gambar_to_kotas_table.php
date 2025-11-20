<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kotas', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('nama_kota');
            $table->string('gambar')->nullable()->after('deskripsi');
            $table->string('slug')->nullable()->after('gambar');
        });
    }

    public function down()
    {
        Schema::table('kotas', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'gambar', 'slug']);
        });
    }
};