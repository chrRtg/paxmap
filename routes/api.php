<?php

use App\Http\Controllers\API\RegisterController;
use App\Http\Controllers\API\PdlocationApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:api');

Route::controller(RegisterController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('login', 'login');
});

Route::get('pdlocations', [PdlocationApiController::class, 'index']);
Route::get('categories', [PdlocationApiController::class, 'categories']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('pdlocations', [PdlocationApiController::class, 'create']);
    Route::put('pdlocations/{id}', [PdlocationApiController::class, 'update']);
    Route::get('logout', [RegisterController::class, 'logout']);
    Route::get('profile', [RegisterController::class, 'profile']);
});
