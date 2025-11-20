<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('room_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kamar_id');
            $table->date('date');
            $table->decimal('base_rate', 12, 2);
            $table->decimal('weekend_rate', 12, 2)->nullable();
            $table->decimal('holiday_rate', 12, 2)->nullable();
            $table->boolean('is_available')->default(true);
            $table->integer('available_rooms')->default(1);
            $table->string('rate_type')->default('standard'); // standard, weekend, holiday, special
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('kamar_id')->references('id')->on('kamars')->onDelete('cascade');
            $table->unique(['kamar_id', 'date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('room_rates');
    }
};