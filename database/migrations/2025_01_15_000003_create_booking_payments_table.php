<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('booking_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('payment_method_id');
            $table->string('payment_code')->unique();
            $table->decimal('amount', 12, 2);
            $table->decimal('admin_fee', 8, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->enum('status', ['pending', 'processing', 'paid', 'failed', 'cancelled', 'refunded'])->default('pending');
            $table->enum('type', ['full_payment', 'down_payment', 'installment'])->default('full_payment');
            $table->datetime('payment_deadline');
            $table->datetime('paid_at')->nullable();
            $table->string('payment_proof')->nullable();
            $table->string('bank_reference')->nullable();
            $table->string('external_reference')->nullable(); // For payment gateway
            $table->json('payment_details')->nullable(); // Store additional payment info
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->datetime('verified_at')->nullable();
            $table->timestamps();
            
            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->foreign('payment_method_id')->references('id')->on('payment_methods')->onDelete('restrict');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('booking_payments');
    }
};