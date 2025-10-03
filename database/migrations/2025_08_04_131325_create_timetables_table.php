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
        Schema::create('timetables', function (Blueprint $table) {
            $table->id();
            // Foreign keys
            $table->foreignId('terminal_id')->constrained('terminals')->onDelete('cascade');
            $table->foreignId('terminal_stop_id')->constrained('terminal_stops')->onDelete('cascade');

            // Other fields
            $table->string('city_terminal_name');
            $table->string('departure_destination');
            $table->time('bus_arrival_time')->nullable();
            $table->time('bus_departure_time')->nullable();
            $table->time('last_destination_time')->nullable();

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
        Schema::dropIfExists('timetables');
    }
};
