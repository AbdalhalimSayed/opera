<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ResetPasswordController;

Route::group(['prefix' => 'user', 'middleware' => "api"], function () {

    Route::post('login',    [AuthController::class, 'login']);

    Route::post('register', [AuthController::class, 'register']);

    Route::post("verifed-email", [AuthController::class, 'verified_email']);

    Route::Post('reset-password', [ResetPasswordController::class, 'reset_password']);

    Route::Post('otp-password', [ResetPasswordController::class, 'otp_password']);

    Route::post("change-password", [ResetPasswordController::class, 'change_password']);

    Route::middleware(['api', 'JWTVerify', 'verified'])->group(function () {
        Route::get('logout',   [AuthController::class, 'logout']);
//        Route::post('refresh',  [AuthController::class, 'refresh']);
        Route::get('profile',       [AuthController::class, 'profile']);
    });
});
