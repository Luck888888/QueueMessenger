<?php

use App\Http\Controllers\V1\MessageController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1'], function () {

    Route::get('/messages', [MessageController::class, 'index']);
    Route::get('/messages/{id}', [MessageController::class, 'show']);
    Route::post('/messages', [MessageController::class, 'store']);

    Route::post('/messages/dispatch', [MessageController::class, 'dispatch']);
});

