<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/register', [AuthController::class, 'userRegister']);
Route::get('/login', [AuthController::class, 'userLogin']);
Route::get('/send-otp', [authController::class, 'userSendOtp']);
Route::get('/verify-otp', [authController::class, 'userVerifyOtp']);
Route::get('/reset-password', [authController::class, 'userResetPassword'])->middleware('tokenVerify');
