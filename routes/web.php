<?php

use App\Http\Controllers\SocialiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Discord login of the map frontend. The browser navigates here, so these are web
// routes; the URLs stay below /api, where Discord expects the callback.
Route::middleware('throttle:discord-login')->prefix('api/auth/discord')->group(function () {
    Route::get('/', [SocialiteController::class, 'redirectToDiscord']);
    Route::get('callback', [SocialiteController::class, 'handleProviderCallback']);
});
