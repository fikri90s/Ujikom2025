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
          Schema::table('hotels', function (Blueprint $table) {
        // Hapus constraint foreign key jika ada
        $table->dropForeign(['admin_id']);

        // Buat kolom nullable
        $table->foreignId('admin_id')->nullable()->change();

        // Tambahkan foreign key constraint
        $table->foreign('admin_id')->references('id')->on('users')->onDelete('set null');
            //
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('hotels', function (Blueprint $table) {
        $table->dropForeign(['admin_id']);
        $table->foreignId('admin_id')->change();
            //
        });
    }
};
