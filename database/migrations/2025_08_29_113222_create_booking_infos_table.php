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
        Schema::create('booking_infos', function (Blueprint $table) {
            $table->id();
            $table->string('cnic_no', 20);
            $table->string('passenger_name');
            $table->string('phone_no', 20);
            $table->date('dob')->command('date-of-birth')->nullable();
            $table->string('city')->nullable();
            $table->string('gender')->comment('male,female')->nullable();
            
            $table->integer('total_seats')->default(0);
            $table->integer('fare_per_seat')->default(0);
            $table->integer('total_fare')->default(0);
            $table->integer('cash_receive')->default(0);
            $table->integer('change_over')->default(0);
            
            $table->string('payment_type')->comment('cash,jazzcash,easypaisa')->nullable();
            $table->tinyInteger('payment_status')->default(0)->comment('0 = non-payment, 1 = paid');
            
            $table->integer('hotal_i_status')->default(0)->comment('default 0 on sending 1');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_infos');
    }
};
