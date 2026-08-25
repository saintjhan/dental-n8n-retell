<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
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
        unset($validated['channel']);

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
        $request->validate([
            'patient_name' => 'required|string',
            'phone' => 'required|string',
        ]);

        $appointment = Appointment::whereRaw('LOWER(patient_name) = ?', [strtolower($request->patient_name)])
            ->where('phone', $request->phone)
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

}
