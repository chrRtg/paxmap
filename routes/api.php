<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\RegisterController;
use App\Http\Controllers\SocialiteController;
use App\Http\Controllers\API\PdlocationApiController;
use App\Http\Controllers\API\PdserverApiController;
use App\Http\Controllers\API\PdgalleryController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:api');

Route::controller(RegisterController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('login', 'login');
});

Route::group(['middleware' => ['web']], function () {
    Route::get('/auth/discord', [SocialiteController::class, 'redirectToDiscord']);
    Route::get('/auth/discord/callback', [SocialiteController::class, 'handleProviderCallback']);
});


Route::get('pdlocations', [PdlocationApiController::class, 'index']);
Route::get('pdservers', [PdserverApiController::class, 'index']);
Route::get('categories', [PdlocationApiController::class, 'categories']);
Route::get('pdgallery/{id?}', [PdgalleryController::class, 'index']);
Route::get('pdgallery_categories', [PdgalleryController::class, 'PdimageCategories']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('pdlocations', [PdlocationApiController::class, 'create']);
    Route::post('pdgallery', [PdgalleryController::class, 'store']);
    Route::post('pdgalleryvote/vote/{id}/{vote}', [PdgalleryController::class, 'vote']);
    Route::put('pdlocations/{id}', [PdlocationApiController::class, 'update']);
    Route::delete('pdlocations/{id}', [PdlocationApiController::class, 'delete']);
    Route::get('logout', [RegisterController::class, 'logout']);
    Route::get('profile', [RegisterController::class, 'profile']);
});
