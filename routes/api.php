<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ================= PUBLIC ROUTES =================
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::get('/user', [UserController::class, 'getUsers']);
Route::post('/chat', [ChatController::class, 'chat']);

// ================= PROTECTED ROUTES (JWT) =================
Route::middleware('auth:api')->group(function () {
    Route::post('/update', [UserController::class, 'update']);
   
    // (optional future APIs)
    // Route::post('/logout', [UserController::class, 'logout']);
});