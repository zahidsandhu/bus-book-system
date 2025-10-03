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
        Schema::create('add_bus_to_bookings', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->time('travel_time');
            $table->string('from_terminal');
            $table->string('to_terminal');
            $table->string('bus_number');
            $table->string('adda')->nullable();
            $table->string('hakri')->nullable();
            $table->string('others')->nullable();
            $table->text('other_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('add_bus_to_bookings');
    }
};
