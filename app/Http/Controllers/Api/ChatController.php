<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Proxies the website chat widget to the n8n Chat Trigger webhook that
 * powers Arianna's text conversations. This is the SAME n8n workflow used
 * by the Retell voice agent — booking / check-availability / reschedule /
 * cancel all reuse the same sub-workflow/tools. Chat is just a different
 * trigger/entry point into it, same as Retell is for voice.
 *
 * n8n side: point a Chat Trigger (or plain Webhook) node here and have it
 * expect a POST body:
 *   { "session_id": "...", "message": "...", "channel": "chat" }
 * secured with:
 *   Authorization: Bearer <N8N_CHAT_WEBHOOK_TOKEN>
 *
 * It must respond with JSON:
 *   { "reply": "The AI's reply text" }
 *
 * "session_id" is a UUID generated and persisted client-side (localStorage)
 * so n8n can look up conversation memory across messages from the same
 * visitor. Since chat has no pre-call form (unlike the voice widget), the
 * agent's prompt should ask for name/phone/email itself when it needs them
 * for booking. Any appointment this workflow creates should still POST to
 * /api/appointments with "channel": "chat" so it's recorded as a chat
 * booking rather than a voice one.
 */
class ChatController extends Controller
{
    public function store(Request $request)
    {
        $webhookUrl = config('services.n8n.chat_webhook_url');
        $turnstileSecret = config('services.turnstile.secret_key');

        if (!$webhookUrl || !$turnstileSecret) {
            return response()->json([
                'success' => false,
                'message' => 'Chat agent is not configured yet.',
            ], 500);
        }

        $clientId = $request->header('X-Client-ID');

        if (!$clientId || !Str::isUuid($clientId) || !$request->userAgent()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid client.',
            ], 400);
        }

        $chatVerified = (bool) $request->session()->get('chat_verified', false);

        $validated = $request->validate([
            'session_id' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:1000'],
            'turnstile_token' => [$chatVerified ? 'nullable' : 'required', 'string', 'max:2048'],
        ]);

        if (!$chatVerified) {
            $captcha = Http::asForm()->acceptJson()->timeout(8)->post(
                'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                [
                    'secret' => $turnstileSecret,
                    'response' => $validated['turnstile_token'],
                    'remoteip' => $request->ip(),
                ]
            );

            if (!$captcha->successful() || !$captcha->json('success')) {
                Log::warning('Turnstile chat verification failed', [
                    'ip' => $request->ip(),
                    'errors' => $captcha->json('error-codes', []),
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Please complete the verification and try again.',
                ], 422);
            }

            $request->session()->put('chat_verified', true);
        }

        $key = hash('sha256', $clientId . '|' . $request->ip());
        $ipKey = hash('sha256', (string) $request->ip());
        $ipCount = Cache::get("chat-ip-count:{$ipKey}", 0);
        if ($ipCount >= 60) {
            return response()->json(['success' => false, 'message' => 'Please try again later.'], 429);
        }

        // Max 40 messages per 5 minutes per visitor.
        $history = Cache::get("chat-history:{$key}", []);
        $history = array_filter($history, function ($timestamp) {
            return $timestamp > now()->subMinutes(5)->timestamp;
        });

        if (count($history) >= 40) {
            return response()->json([
                'success' => false,
                'message' => "You've sent a lot of messages in a short time. Please wait a few minutes and try again.",
            ], 429);
        }

        // Minimum 1 second between messages, to blunt accidental double-sends / spam.
        $lastMessage = end($history);

        if ($lastMessage && (now()->timestamp - $lastMessage) < 1) {
            return response()->json([
                'success' => false,
                'message' => 'Please slow down a little.',
            ], 429);
        }

        $history[] = now()->timestamp;
        Cache::put("chat-history:{$key}", array_values($history), now()->addMinutes(5));
        Cache::put("chat-ip-count:{$ipKey}", $ipCount + 1, now()->addMinutes(5));

        $httpRequest = Http::acceptJson()->timeout(25);

        if ($webhookToken = config('services.n8n.chat_webhook_token')) {
            $httpRequest = $httpRequest->withToken($webhookToken);
        }

        $response = $httpRequest->post($webhookUrl, [
            'session_id' => $validated['session_id'],
            'message' => $validated['message'],
            'channel' => 'chat',
        ]);

        if ($response->failed()) {
            Log::error('n8n chat webhook failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Arianna is having trouble responding right now. Please try again shortly.',
            ], 502);
        }

        $data = $response->json();
        $reply = $data['reply'] ?? $data['output'] ?? $data['message'] ?? null;

        if (!$reply) {
            Log::warning('n8n chat webhook returned no reply field', ['body' => $response->body()]);

            return response()->json([
                'success' => false,
                'message' => "Sorry, I didn't get a response. Please try again.",
            ], 502);
        }

        return response()->json([
            'success' => true,
            'reply' => $reply,
            'chat_verified' => true,
        ]);
    }
}
