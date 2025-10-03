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
        Schema::create('seat_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('cnic_no', 20);
            $table->string('bus_no')->default(0000);
            $table->unsignedBigInteger('terminal_id')->nullable();
            $table->unsignedBigInteger('timetable_id')->nullable();
            
            $table->string('city_terminal')->nullable();
            $table->string('departure')->nullable();
            $table->string('destination')->nullable();
            $table->date('travel_date');
            $table->time('travel_time')->comment('departure time');
            $table->integer('seat_number');
            $table->timestamp('expires_at')->nullable();
            $table->tinyInteger('seat_status')->default(1)->comment('0 = available, 1 = hold, 2 = booked');
            
            $table->time('arrival_time')->nullable();
            $table->time('regular_price')->nullable();
            $table->time('discount_price')->nullable();
             
            
            $table->string('dirver_name')->nullable();
            $table->string('hosts_name')->nullable();
            
            $table->timestamps();
            
            
            // Optional: foreign keys (if these tables exist in your system)
            // $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            // $table->foreign('bus_id')->references('id')->on('buses')->cascadeOnDelete();
            // $table->foreign('terminal_id')->references('id')->on('terminals')->cascadeOnDelete();
            // $table->foreign('timetable_id')->references('id')->on('timetables')->cascadeOnDelete();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seat_bookings');
    }
};
