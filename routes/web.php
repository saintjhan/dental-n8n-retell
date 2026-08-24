<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
| Serves the homepage (resources/views/home.blade.php) — the same landing
| page that used to be a standalone index.html, now rendered by Laravel so
| it can pull config (like the n8n webhook URL) from .env and share one
| codebase/deploy with the admin panel.
|
| Note: the admin panel itself needs no route here — Filament registers
| its own routes under /admin automatically once installed.
*/
Route::view('/', 'home');
