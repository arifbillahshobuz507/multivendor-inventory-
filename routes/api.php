<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/user', [AuthController::class, 'index']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/send-otp', [authController::class, 'sendOtp']);
Route::post('/verify-otp', [authController::class, 'verifyOtp']);
Route::post('/reset-password', [authController::class, 'resetPassword'])->middleware('tokenVerify');
