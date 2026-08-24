<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class VapiWebCallController extends Controller
{
    public function store(Request $request)
    {
        $apiKey = config('services.vapi.private_key');
        $assistantId = config('services.vapi.assistant_id');

        if (!$apiKey || !$assistantId) {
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

        $key = hash(
            'sha256',
            $clientId . '|' . $request->ip()
        );

        // Prevent multiple simultaneous calls
        if (Cache::has("active-call:{$key}")) {
            return response()->json([
                'success' => false,
                'message' => 'A voice consultation is already in progress. Please end the current call before starting a new one.',
            ], 429);
        }

        // Get recent calls
        $calls = Cache::get("call-history:{$key}", []);

        // Keep only calls from the last 10 minutes
        $calls = array_filter($calls, function ($timestamp) {
            return $timestamp > now()->subMinutes(10)->timestamp;
        });

        // Maximum 10 calls every 10 minutes
        if (count($calls) >= 10) {
            return response()->json([
                'success' => false,
                'message' => 'To ensure fair access for all visitors, you have reached the maximum number of voice consultations. Please try again in about 10 minutes.',
            ], 429);
        }

        // Minimum 10 seconds between calls
        $lastCall = end($calls);

        if ($lastCall && (now()->timestamp - $lastCall) < 10) {
            return response()->json([
                'success' => false,
                'message' => 'Please wait a few seconds before starting another voice consultation.',
            ], 429);
        }

        // Mark active call
        Cache::put(
            "active-call:{$key}",
            true,
            now()->addMinutes(4)
        );

        // Save call history
        $calls[] = now()->timestamp;

        Cache::put(
            "call-history:{$key}",
            array_values($calls),
            now()->addMinutes(10)
        );

        // Return the Assistant ID to the frontend
        return response()->json([
            'success' => true,
            'assistant_id' => $assistantId,
        ]);
    }

    public function endCall(Request $request)
    {
        $clientId = $request->header('X-Client-ID');

        if (!$clientId) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid client.',
            ], 400);
        }

        $key = hash(
            'sha256',
            $clientId . '|' . $request->ip()
        );

        Cache::forget("active-call:{$key}");

        return response()->json([
            'success' => true,
        ]);
    }
}