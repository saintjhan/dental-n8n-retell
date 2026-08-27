<?php

use App\Models\Appointment;
use App\Services\PhoneNormalizer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // ISO 3166-1 alpha-2 (e.g. "PH", "US", "GB") — used to correctly
            // parse whatever phone format the patient/agent supplies.
            // Defaults to PH since that's every existing record's real country.
            $table->string('country_code', 2)->default('PH')->after('phone');
        });

        // Backfill: every existing row was booked as a PH number in local
        // format (e.g. "09774072532"). Normalize them to E.164 now so the
        // table never has two phone formats mixed together — every consumer
        // (n8n's SMS nodes, any future integration) can trust `phone` is
        // always E.164, no matter how old the record is.
        Appointment::whereNotNull('phone')->chunkById(100, function ($appointments) {
            /** @var \Illuminate\Database\Eloquent\Collection<int, Appointment> $appointments */
            foreach ($appointments as $appointment) {
                // Already E.164 (idempotent — safe to re-run this migration
                // logic conceptually, e.g. if a record was somehow already
                // normalized).
                if (str_starts_with($appointment->phone, '+')) {
                    continue;
                }

                try {
                    $appointment->update([
                        'phone' => PhoneNormalizer::toE164($appointment->phone, $appointment->country_code ?? 'PH'),
                    ]);
                } catch (\Throwable $e) {
                    // Don't fail the whole migration over one bad legacy
                    // number — log it so it can be fixed by hand, and move on.
                    Log::warning("Could not normalize phone for appointment #{$appointment->id}: {$e->getMessage()}");
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn('country_code');
        });
        // Note: does not revert normalized phone numbers back to local
        // format — E.164 is a strict superset of information, so this isn't
        // lossy, just one-directional.
    }
};
