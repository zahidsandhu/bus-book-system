<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update the column comment to include all seat status types
        DB::statement("ALTER TABLE seat_bookings MODIFY COLUMN seat_status TINYINT DEFAULT 1 COMMENT '0 = available, 1 = hold, 2 = booked (male), 3 = booked (female), 4 = booked (general)'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original comment
        DB::statement("ALTER TABLE seat_bookings MODIFY COLUMN seat_status TINYINT DEFAULT 1 COMMENT '0 = available, 1 = hold, 2 = booked'");
    }
};
