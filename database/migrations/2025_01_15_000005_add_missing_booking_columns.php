<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Check and add columns that don't exist
            if (!Schema::hasColumn('bookings', 'guest_details')) {
                $table->json('guest_details')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'special_requests')) {
                $table->text('special_requests')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'booking_source')) {
                $table->enum('booking_source', ['website', 'phone', 'walk_in'])->default('website');
            }
            if (!Schema::hasColumn('bookings', 'room_rate')) {
                $table->decimal('room_rate', 12, 2)->default(0);
            }
            if (!Schema::hasColumn('bookings', 'weekend_surcharge')) {
                $table->decimal('weekend_surcharge', 12, 2)->default(0);
            }
            if (!Schema::hasColumn('bookings', 'holiday_surcharge')) {
                $table->decimal('holiday_surcharge', 12, 2)->default(0);
            }
            if (!Schema::hasColumn('bookings', 'service_charge')) {
                $table->decimal('service_charge', 12, 2)->default(0);
            }
            if (!Schema::hasColumn('bookings', 'discount_amount')) {
                $table->decimal('discount_amount', 12, 2)->default(0);
            }
            if (!Schema::hasColumn('bookings', 'discount_code')) {
                $table->string('discount_code')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = ['guest_details', 'special_requests', 'booking_source', 'room_rate', 
                       'weekend_surcharge', 'holiday_surcharge', 'service_charge', 
                       'discount_amount', 'discount_code'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('bookings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};