<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CourseController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ================= PUBLIC ROUTES =================
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::get('/user', [UserController::class, 'getUsers']);
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/specializations', [CourseController::class, 'specializatioList']);

// ================= PROTECTED ROUTES (JWT) =================
Route::middleware('auth:api')->group(function () {
    Route::post('/update', [UserController::class, 'update']);
    Route::get('/profile', [UserController::class, 'profile']);
    Route::post('/logout', [UserController::class, 'logout']);
});


