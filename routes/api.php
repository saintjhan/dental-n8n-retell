<?php

use App\Http\Controllers\Api\AppointmentWebhookController;
use App\Http\Controllers\Api\RetellWebCallController;
use App\Http\Controllers\Api\ChatController;
use Illuminate\Support\Facades\Route;

Route::middleware('n8n.token')->post('/appointments', [AppointmentWebhookController::class, 'store']);

// routes/api.php
Route::middleware('n8n.token')->get('/appointments/search', [AppointmentWebhookController::class, 'search']);
Route::middleware('n8n.token')->post('/appointments/cancel', [AppointmentWebhookController::class, 'cancel']);
Route::middleware('n8n.token')->post('/appointments/reschedule', [AppointmentWebhookController::class, 'reschedule']);

Route::middleware('throttle:6,1')->post('/retell/web-call', [RetellWebCallController::class, 'store']);
Route::middleware('throttle:20,1')->post('/retell/end-call', [RetellWebCallController::class, 'endCall']);

Route::middleware(['web', 'throttle:45,5'])->post('/chat/message', [ChatController::class, 'store']);

Route::middleware('n8n.token')->get('/appointments/recall-candidates', [AppointmentWebhookController::class, 'recallCandidates']);
Route::middleware('n8n.token')->get('/appointments/due-reminders', [AppointmentWebhookController::class, 'dueReminders']);
Route::middleware('n8n.token')->post('/appointments/mark-reminded', [AppointmentWebhookController::class, 'markReminded']);

Route::middleware('n8n.token')->post('/appointments/complete', [AppointmentWebhookController::class, 'complete']);
