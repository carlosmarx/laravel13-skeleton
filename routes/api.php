<?php

use App\Http\Controllers\Auth\AuthenticatedUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['message' => 'welcome to api']);
});

Route::prefix('auth')->group(function () {
    Route::post('/login', LoginController::class);
    Route::post('/register', RegisterController::class);
    Route::post('/logout', LogoutController::class)->middleware('jwt.auth');
    Route::get('/user', AuthenticatedUserController::class)->middleware('jwt.auth');
});

// Route::group(['middleware' => 'jwt.auth'], function () {
//     Route::get('/user', [UserController::class, 'getAuthenticatedUser']);
// });
