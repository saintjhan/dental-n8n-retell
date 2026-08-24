<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class RetellWebCallController extends Controller
{
    public function store(Request $request)
    {
        $apiKey = config('services.retell.api_key');
        $agentId = config('services.retell.agent_id');

        if (!$apiKey || !$agentId) {
            return response()->json([
                'success' => false,
                'message' => 'Voice agent is not configured yet.',
            ], 500);
        }

        $clientId = $request->header('X-Client-ID');

        if (!$clientId) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid client.',
            ], 400);
        }

        $validated = $request->validate([
            'patient_name' => ['required', 'string', 'max:120'],
            'patient_email' => ['required', 'email', 'max:160'],
            'patient_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,}$/'],
        ]);

        // Digits-only, matching the same normalization rule used elsewhere
        // (Retell prompt, Laravel storage) so this stays consistent.
        $normalizedPhone = preg_replace('/\D+/', '', $validated['patient_phone']);

        $key = hash(
            'sha256',
            $clientId . '|' . $request->ip()
        );

        if (Cache::has("active-call:{$key}")) {
            return response()->json([
                'success' => false,
                'message' => 'A voice consultation is already in progress. Please end the current call before starting a new one.',
            ], 429);
        }

        $calls = Cache::get("call-history:{$key}", []);

        $calls = array_filter($calls, function ($timestamp) {
            return $timestamp > now()->subMinutes(10)->timestamp;
        });

        if (count($calls) >= 10) {
            return response()->json([
                'success' => false,
                'message' => 'To ensure fair access for all visitors, you have reached the maximum number of voice consultations. Please try again in about 10 minutes.',
            ], 429);
        }

        $lastCall = end($calls);

        if ($lastCall && (now()->timestamp - $lastCall) < 10) {
            return response()->json([
                'success' => false,
                'message' => 'Please wait a few seconds before starting another voice consultation.',
            ], 429);
        }

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->post('https://api.retellai.com/v2/create-web-call', [
                'agent_id' => $agentId,
                // Optional context passed through to the agent/LLM, and
                // available later in n8n via the call's metadata.
                'metadata' => [
                    'source' => 'website_homepage',
                ],
                // Pre-filled from the pre-call form so Arianna doesn't need
                // to ask the caller to spell these out again. All values
                // must be strings per Retell's API.
                'retell_llm_dynamic_variables' => [
                    'patient_name' => $validated['patient_name'],
                    'patient_email' => $validated['patient_email'],
                    'patient_phone' => $normalizedPhone,
                ],
            ]);

        if ($response->failed()) {
            Log::error('Retell create-web-call failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Could not start the voice call. Please try again.',
            ], 502);
        }

        $data = $response->json();

        Cache::put(
            "active-call:{$key}",
            $data['call_id'] ?? true,
            now()->addMinutes(4)
        );

        $calls[] = now()->timestamp;

        Cache::put(
            "call-history:{$key}",
            array_values($calls),
            now()->addMinutes(10)
        );

        return response()->json([
            'success' => true,
            'access_token' => $data['access_token'] ?? null,
            'call_id' => $data['call_id'] ?? null,
        ]);
    }
    public function endCall(Request $request)
    {
        $clientId = $request->header('X-Client-ID');

        if (!$clientId) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid client.'
            ], 400);
        }

        $key = hash(
            'sha256',
            $clientId . '|' . $request->ip()
        );

        Cache::forget("active-call:{$key}");


        return response()->json([
            'success' => true
        ]);
    }
}