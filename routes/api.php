<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group([
    'prefix' => '/v1',
], function () {
    Route::get('/', function () {
        return 'Did you forget where you placed your keys??';
    });

    Route::post('/register', [App\Http\Controllers\Api\AuthController::class, 'register']);
    Route::post('/login', [App\Http\Controllers\Api\AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);
        Route::post('/request/send', [App\Http\Controllers\Api\RequestController::class, 'sendRequest']);
        Route::get('/api/requests', [App\Http\Controllers\Api\RequestController::class, 'index']);
        Route::get('/me', [App\Http\Controllers\Api\AuthController::class, 'me']);
    });

});
