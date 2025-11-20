<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kotas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kota');
            $table->timestamps();
        });

        // Insert default data
        DB::table('kotas')->insert([
            ['nama_kota' => 'Sukabumi'],
            ['nama_kota' => 'Bandung'],
            ['nama_kota' => 'Bali'],
            ['nama_kota' => 'Jakarta'],
            ['nama_kota' => 'Yogyakarta'],
            ['nama_kota' => 'Palembang'],
            ['nama_kota' => 'Lombok'],
            ['nama_kota' => 'Jambi'],
            ['nama_kota' => 'Bogor']
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('kotas');
    }
};
