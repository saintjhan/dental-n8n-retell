<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('service')->nullable();          // e.g. "General Checkup", "Emergency"
            $table->dateTime('scheduled_at')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->enum('source', ['ai_voice', 'website_form', 'manual'])->default('website_form');
            $table->text('notes')->nullable();                // free-text summary Arianna captured from the call
            $table->string('call_id')->nullable();             // reference id from the voice agent provider, if any
            $table->timestamps();

            $table->index(['status']);
            $table->index(['scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
