<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IntroController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReservationController;

// Page 1 - Introduction
Route::get('/', [IntroController::class, 'index']);

// Page 2 - Member Registration
Route::get('/register', [MemberController::class, 'show']);
Route::post('/register', [MemberController::class, 'store']);

// Page 3 - Login
Route::get('/login', [AuthController::class, 'show'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/login-failed', [AuthController::class, 'failed']);
Route::post('/logout', [AuthController::class, 'logout']);

// Page 4 - Reservation (protected)
Route::get('/reserve', [ReservationController::class, 'show']);
Route::post('/reserve', [ReservationController::class, 'store']);

// Page 5 - Thank You (protected)
Route::get('/thank-you', [ReservationController::class, 'thankYou']);
