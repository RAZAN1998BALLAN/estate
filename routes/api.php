<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EstateController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\ActiveUserMiddleware;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);


Route::middleware(['auth:sanctum', ActiveUserMiddleware::class])->group(function () {
    Route::apiResource('estate', EstateController::class);
    Route::post('estate/rate/{estate}', [EstateController::class, 'rate']);
    Route::patch('estate/{estate}/change', [EstateController::class, 'changeState']);
    Route::put('profile', [UserController::class, 'updateProfile']);
    Route::get('profile', [UserController::class, 'getProfile']);
    Route::apiResource('user', UserController::class)->only(['index', 'show']);




    Route::middleware([AdminMiddleware::class])->group(function () {
        Route::put('user/{user}/disable', [UserController::class, 'disableUser']);
        Route::put('user/{user}/enable', [UserController::class, 'enableUser']);
    });
});
