<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }

        Schema::disableForeignKeyConstraints();

        DB::statement('
            CREATE TABLE "appointments_new" (
                "id" integer primary key autoincrement not null,
                "patient_name" varchar not null,
                "phone" varchar not null,
                "email" varchar,
                "service" varchar,
                "scheduled_at" datetime,
                "status" varchar check ("status" in (\'pending\', \'confirmed\', \'completed\', \'cancelled\')) not null default \'pending\',
                "source" varchar check ("source" in (\'ai_voice\', \'ai_chat\', \'website_form\', \'manual\')) not null default \'website_form\',
                "notes" text,
                "call_id" varchar,
                "created_at" datetime,
                "updated_at" datetime,
                "event_id" varchar
            )
        ');

        DB::statement('
            INSERT INTO "appointments_new"
            SELECT "id", "patient_name", "phone", "email", "service", "scheduled_at",
                   "status", "source", "notes", "call_id", "created_at", "updated_at", "event_id"
            FROM "appointments"
        ');

        DB::statement('DROP TABLE "appointments"');
        DB::statement('ALTER TABLE "appointments_new" RENAME TO "appointments"');

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Not reversing this one — reverting the constraint would risk
        // dropping rows that already used 'completed' or 'ai_chat'.
    }
};
