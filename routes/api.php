<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', [AuthController::class, 'index']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/send-otp', [authController::class, 'sendOtp']);
Route::post('/verify-otp', [authController::class, 'verifyOtp']);
Route::post('/resetPassword', [authController::class, 'resetPassword'])->middleware('tokenVerify');
Route::get('/resetPassword', [authController::class, 'userResetPassword'])->middleware('tokenVerify');
Route::get('/dashboard', [DashboardController::class, 'dashboard'])->middleware('tokenVerify');


