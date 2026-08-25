<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Adds 'ai_chat' to the appointments.source enum, so bookings made
     * through the chat widget can be told apart from voice ones. Raw SQL
     * is used for the same reason as the status-enum migration: this
     * project doesn't have doctrine/dbal installed, which Blueprint's
     * enum(...)->change() requires. MySQL only (matches DB_CONNECTION).
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE appointments MODIFY COLUMN source ENUM('ai_voice', 'ai_chat', 'website_form', 'manual') NOT NULL DEFAULT 'website_form'"
            );
        }
    }

    public function down(): void
    {
        DB::table('appointments')
            ->where('source', 'ai_chat')
            ->update(['source' => 'ai_voice']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE appointments MODIFY COLUMN source ENUM('ai_voice', 'website_form', 'manual') NOT NULL DEFAULT 'website_form'"
            );
        }
    }
};
