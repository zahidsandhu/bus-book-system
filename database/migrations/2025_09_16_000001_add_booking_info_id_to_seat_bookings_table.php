<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seat_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('seat_bookings', 'booking_info_id')) {
                $table->unsignedBigInteger('booking_info_id')->nullable()->after('id');
                // Optional FK if booking_infos exists and you want constraints
                // $table->foreign('booking_info_id')->references('id')->on('booking_infos')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('seat_bookings', function (Blueprint $table) {
            if (Schema::hasColumn('seat_bookings', 'booking_info_id')) {
                // $table->dropForeign(['booking_info_id']);
                $table->dropColumn('booking_info_id');
            }
        });
    }
};


