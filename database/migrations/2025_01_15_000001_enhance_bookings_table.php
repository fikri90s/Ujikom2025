<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Booking details
            $table->string('booking_code')->nullable()->after('id');
            $table->json('guest_details')->nullable()->after('guests');
            $table->text('special_requests')->nullable()->after('guest_details');
            $table->enum('booking_source', ['website', 'phone', 'walk_in'])->default('website')->after('special_requests');
            
            // Pricing details
            $table->decimal('room_rate', 12, 2)->default(0)->after('total_price');
            $table->decimal('weekend_surcharge', 12, 2)->default(0)->after('room_rate');
            $table->decimal('holiday_surcharge', 12, 2)->default(0)->after('weekend_surcharge');
            $table->decimal('service_charge', 12, 2)->default(0)->after('holiday_surcharge');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('service_charge');
            $table->string('discount_code')->nullable()->after('discount_amount');
            
            // Payment details
            $table->enum('payment_method', ['transfer', 'cash', 'credit_card', 'debit_card', 'ewallet'])->nullable()->after('payment_status');
            $table->datetime('payment_deadline')->nullable()->after('payment_method');
            $table->datetime('payment_confirmed_at')->nullable()->after('payment_deadline');
            $table->string('payment_reference')->nullable()->after('payment_confirmed_at');
            
            // Booking lifecycle
            $table->datetime('confirmed_at')->nullable()->after('payment_reference');
            $table->datetime('checked_in_at')->nullable()->after('confirmed_at');
            $table->datetime('checked_out_at')->nullable()->after('checked_in_at');
            $table->datetime('cancelled_at')->nullable()->after('checked_out_at');
            $table->text('cancellation_reason')->nullable()->after('cancelled_at');
            
            // Staff tracking
            $table->unsignedBigInteger('confirmed_by')->nullable()->after('cancellation_reason');
            $table->unsignedBigInteger('checked_in_by')->nullable()->after('confirmed_by');
            $table->unsignedBigInteger('checked_out_by')->nullable()->after('checked_in_by');
            
            // Additional info
            $table->json('additional_services')->nullable()->after('checked_out_by');
            $table->decimal('additional_charges', 12, 2)->default(0)->after('additional_services');
            $table->text('notes')->nullable()->after('additional_charges');
            
            // Foreign keys
            $table->foreign('confirmed_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('checked_in_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('checked_out_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'confirmed_by')) {
                $table->dropForeign(['confirmed_by']);
            }
            if (Schema::hasColumn('bookings', 'checked_in_by')) {
                $table->dropForeign(['checked_in_by']);
            }
            if (Schema::hasColumn('bookings', 'checked_out_by')) {
                $table->dropForeign(['checked_out_by']);
            }
            
            $table->dropColumn([
                'booking_code', 'guest_details', 'special_requests', 'booking_source',
                'room_rate', 'weekend_surcharge', 'holiday_surcharge', 'service_charge',
                'discount_amount', 'discount_code', 'payment_method', 'payment_deadline',
                'payment_confirmed_at', 'payment_reference', 'confirmed_at', 'checked_in_at',
                'checked_out_at', 'cancelled_at', 'cancellation_reason', 'confirmed_by',
                'checked_in_by', 'checked_out_by', 'additional_services', 'additional_charges', 'notes'
            ]);
        });
    }
};