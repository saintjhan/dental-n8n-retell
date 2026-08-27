<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\PhoneNormalizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Receives appointment data from the n8n workflow after Arianna (the AI voice
 * agent) finishes a booking call. Protected by a static bearer token — see
 * routes/api.php and .env's N8N_API_TOKEN.
 *
 * n8n side: add an "HTTP Request" node at the end of your workflow.
 *   Method:  POST
 *   URL:     https://your-app-domain/api/appointments
 *   Headers: Authorization: Bearer <N8N_API_TOKEN>
 *             Content-Type: application/json
 *   Body:    { "patient_name": "...", "phone": "...", "service": "...",
 *              "scheduled_at": "2026-08-04 09:00:00", "notes": "...",
 *              "call_id": "..." }
 */
class AppointmentWebhookController extends Controller
{
    public function store(Request $request)
    {
        \Log::info($request->all());

        $validator = Validator::make($request->all(), [
            'patient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'country_code' => ['nullable', 'string', 'size:2'],
            'email' => ['nullable', 'email', 'max:255'],
            'service' => ['nullable', 'string', 'max:255'],
            'scheduled_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'call_id' => ['nullable', 'string', 'max:255'],
            'event_id' => ['nullable', 'string', 'max:255'],
            'channel' => ['nullable', 'in:voice,chat'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $channel = $validated['channel'] ?? 'voice';
        $countryCode = $validated['country_code'] ?? 'PH';
        unset($validated['channel'], $validated['country_code']);

        try {
            $validated['phone'] = PhoneNormalizer::toE164($validated['phone'], $countryCode);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);
        }

        $validated['country_code'] = strtoupper($countryCode);

        $appointment = Appointment::create([
            ...$validated,
            'source' => $channel === 'chat' ? 'ai_chat' : 'ai_voice',
            'status' => 'confirmed',
        ]);

        return response()->json([
            'success' => true,
            'appointment_id' => $appointment->id,
        ], 201);
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'patient_name' => 'required|string',
            'phone' => 'required|string',
            'country_code' => 'nullable|string|size:2',
        ]);

        try {
            $normalizedPhone = PhoneNormalizer::toE164($validated['phone'], $validated['country_code'] ?? 'PH');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['found' => false]);
        }

        $appointment = Appointment::whereRaw('LOWER(patient_name) = ?', [strtolower($request->patient_name)])
            ->where('phone', $normalizedPhone)
            ->where('scheduled_at', '>=', now())
            ->where('status', 'confirmed')
            ->orderBy('scheduled_at', 'asc')
            ->first();

        if (!$appointment) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found' => true,
            'appointment_id' => $appointment->id,
            'patient_name' => $appointment->patient_name,
            'phone' => $appointment->phone,
            'email' => $appointment->email,
            'scheduled_at' => $appointment->scheduled_at->format('Y-m-d\TH:i:s'),
            'service' => $appointment->service,
            'status' => $appointment->status,
            'event_id' => $appointment->event_id,
        ]);
    }

    public function cancel(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|integer',
        ]);

        $appointment = Appointment::find($request->appointment_id);

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment not found'
            ], 404);
        }

        $appointment->update([
            'status' => 'cancelled',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Appointment cancelled successfully.',
        ]);
    }

    public function recallCandidates(Request $request)
    {
        $validated = $request->validate([
            'mode' => ['nullable', 'in:no_show,recall_due'],
            'days_back' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $mode = $validated['mode'] ?? 'no_show';
        $daysBack = $validated['days_back'] ?? 30;

        $query = Appointment::query();

        if ($mode === 'no_show') {
            $query->where('status', 'confirmed')
                ->where('scheduled_at', '<', now())
                ->where('scheduled_at', '>=', now()->subDays($daysBack));
        } else {
            $query->where('status', 'completed')
                ->where('scheduled_at', '<=', now()->subMonths(6))
                ->where('scheduled_at', '>=', now()->subMonths(6)->subDays($daysBack));
        }

        $candidates = $query->orderBy('scheduled_at', 'asc')
            ->get(['id', 'patient_name', 'phone', 'email', 'scheduled_at', 'status'])
            ->map(function ($appointment) {
                return [
                    'id' => $appointment->id,
                    'patient_name' => $appointment->patient_name,
                    'phone' => $appointment->phone,
                    'email' => $appointment->email,
                    'status' => $appointment->status,
                    // Formatted without a 'Z'/offset, matching search() below —
                    // scheduled_at is stored as naive Asia/Manila local time,
                    // not UTC, and Eloquent's default JSON cast would otherwise
                    // tag it "Z" and mislead any consumer that parses it as UTC.
                    'scheduled_at' => $appointment->scheduled_at?->format('Y-m-d\TH:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'mode' => $mode,
            'days_back' => $daysBack,
            'count' => $candidates->count(),
            'candidates' => $candidates,
        ]);
    }

    public function dueReminders(Request $request)
    {
        $appointments = Appointment::where('status', 'confirmed')
            ->whereNull('reminder_sent_at')
            ->where('scheduled_at', '>=', now()->addMinutes(50))
            ->where('scheduled_at', '<=', now()->addMinutes(70))
            ->orderBy('scheduled_at', 'asc')
            ->get(['id', 'patient_name', 'phone', 'email', 'service', 'scheduled_at'])
            ->map(function ($appointment) {
                return [
                    'id' => $appointment->id,
                    'patient_name' => $appointment->patient_name,
                    'phone' => $appointment->phone,
                    'email' => $appointment->email,
                    'service' => $appointment->service,
                    // No 'Z'/offset — see the note in recallCandidates() above.
                    'scheduled_at' => $appointment->scheduled_at?->format('Y-m-d\TH:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'count' => $appointments->count(),
            'appointments' => $appointments,
        ]);
    }

    public function markReminded(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
        ]);

        $appointment = Appointment::findOrFail($validated['appointment_id']);
        $appointment->update(['reminder_sent_at' => now()]);

        return response()->json([
            'success' => true,
            'appointment_id' => $appointment->id,
            'reminder_sent_at' => $appointment->reminder_sent_at,
        ]);
    }

    public function reschedule(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'scheduled_at' => 'required|date',
        ]);

        $appointment = Appointment::findOrFail($validated['appointment_id']);

        $appointment->scheduled_at = $validated['scheduled_at'];
        $appointment->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Appointment rescheduled successfully.',
            'appointment_id' => $appointment->id,
            'event_id' => $appointment->event_id,
            'scheduled_at' => $appointment->scheduled_at,
        ]);
    }

    public function complete(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|string',
        ]);

        $appointment = Appointment::where('event_id', $validated['event_id'])->firstOrFail();

        $appointment->update(['status' => 'completed']);

        return response()->json([
            'success' => true,
            'message' => 'Appointment marked as completed.',
            'appointment_id' => $appointment->id,
        ]);
    }

}
