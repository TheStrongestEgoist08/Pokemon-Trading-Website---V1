<?php

use App\Http\Controllers\userAuth\AuthController;
use App\Http\Controllers\userAuth\ForgotPasswordController;
# guest routes
Route::group(['middleware' => ['guest', 'NoCache']], function() {

    # landing page
    Route::get('/', function () {
        return view('posts.index');
    });

    # AuthController Group
    Route::controller(AuthController::class)->group(function() {
        # register
        Route::get('/register', 'showRegisterForm')->name('register');
        Route::post('/register', 'register')->name('store');

        # login
        Route::get('/login','showLoginForm')->name('login');
        Route::post('/login','login')->name('authenticate');
    });

    Route::controller(ForgotPasswordController::class)->group(function() {
        # Forgot password form
        Route::get('/forget-password', 'showForgotPasswordForm')->name('forget-password');

        # Send Password Reset Link
        Route::post('/forget-password', 'sendPasswordResetLink')->name('send-password-reset-link');

        # Reset Password Form
        Route::get('/reset-password/{token}', 'showResetPasswordForm')->name('password.reset');

        # reset Password
        Route::post('/reset-password', 'resetPassword')->name('password.update');
    });
});

# Authenticated routes
Route::group(['middleware' => ['auth', 'NoCache']], function(){
    # AuthController Group
    Route::controller(AuthController::class)->group(function() {
        # logout
        Route::post('/logout', 'logout')->name('logout');
    });
});
