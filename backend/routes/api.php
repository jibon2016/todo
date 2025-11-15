<?php

use App\Http\Controllers\Auth\AuthApiController;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;



Route::post('/login', [AuthApiController::class, 'login']);
Route::post('/registration', [AuthApiController::class, 'registration']);

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/user', [AuthApiController::class, 'user']);

    Route::apiResource('/todos', TodoController::class)->except('show');
});
