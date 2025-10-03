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
        Schema::create('stop_time_tables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('timetable_id')->constrained('timetables')->onDelete('cascade');
            $table->time('stop_name')->nullable();
            $table->time('stop_bus_arrival_time')->nullable();
            $table->time('stop_bus_departure_time')->nullable();
            $table->boolean('online_booking_status')->default(0)->comment('1 = active, 0 = inactive');
            $table->boolean('status')->default(1)->comment('1 = active, 0 = inactive'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stop_time_tables');
    }
};
