<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\LoginLogController; // ← tambah

// ── PUBLIC ──────────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login'])->name('login');

// Rooms — public read
Route::get('/rooms',      [RoomController::class, 'index']);
Route::get('/rooms/{id}', [RoomController::class, 'show']);

// Categories — public read only
Route::get('/categories',      [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);

// ── PROTECTED ───────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', fn(Request $request) => $request->user());

    // Rooms — write (admin only)
    Route::post('/rooms',      [RoomController::class, 'store']);
    Route::put('/rooms/{id}',  [RoomController::class, 'update']);
    Route::delete('/rooms/{id}', [RoomController::class, 'destroy']);

    // Categories — write (admin only)
    Route::post('/categories',      [CategoryController::class, 'store']);
    Route::put('/categories/{id}',  [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

    // Bookings
    Route::get('/bookings',                    [BookingController::class, 'index']);
    Route::post('/bookings',                   [BookingController::class, 'store']);
    Route::patch('/bookings/{id}/status',      [BookingController::class, 'updateStatus']);
    Route::delete('/bookings/{id}',            [BookingController::class, 'destroy']);

    // Login Log — admin only
    Route::get('/login-logs', [LoginLogController::class, 'index']); // ← tambah
});