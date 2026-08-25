<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adds 'completed' to the appointments.status enum.
     *
     * Uses raw SQL rather than Blueprint::enum(...)->change() because that
     * method requires doctrine/dbal, which this project doesn't have
     * installed. This only targets MySQL (the app's DB_CONNECTION).
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE appointments MODIFY COLUMN status ENUM('pending', 'confirmed', 'completed', 'cancelled') NOT NULL DEFAULT 'pending'"
            );
        }
    }

    public function down(): void
    {
        DB::table('appointments')
            ->where('status', 'completed')
            ->update(['status' => 'confirmed']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE appointments MODIFY COLUMN status ENUM('pending', 'confirmed', 'cancelled') NOT NULL DEFAULT 'pending'"
            );
        }
    }
};
