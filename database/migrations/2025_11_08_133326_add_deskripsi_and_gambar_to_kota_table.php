<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kota', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('provinsi');
            $table->string('gambar')->nullable()->after('deskripsi');
        });
    }

    public function down()
    {
        Schema::table('kota', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'gambar']);
        });
    }
};
