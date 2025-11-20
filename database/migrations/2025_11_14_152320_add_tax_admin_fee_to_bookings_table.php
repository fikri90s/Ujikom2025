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
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('subtotal', 12, 2)->nullable()->after('total_price');
            $table->decimal('tax_amount', 12, 2)->nullable()->after('subtotal');
            $table->decimal('admin_fee', 12, 2)->nullable()->after('tax_amount');
            $table->decimal('tax_rate', 5, 4)->default(0.11)->after('admin_fee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'tax_amount', 'admin_fee', 'tax_rate']);
        });
    }
};