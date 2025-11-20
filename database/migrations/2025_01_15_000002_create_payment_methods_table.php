<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('type'); // bank_transfer, credit_card, ewallet, cash
            $table->string('provider')->nullable(); // BCA, BNI, OVO, GOPAY, etc
            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();
            $table->text('instructions')->nullable();
            $table->decimal('admin_fee', 8, 2)->default(0);
            $table->decimal('admin_fee_percentage', 5, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('logo')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_methods');
    }
};