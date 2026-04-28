<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Profile\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rotas públicas
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
});

// Rotas protegidas — o middleware valida o token antes de chegar aqui
Route::middleware('auth.jwt')->group(function () {
    
    //rotas usuario
    Route::get('me', [UserController::class, 'me']);
    Route::put('profile', [UserController::class, 'update']);

});