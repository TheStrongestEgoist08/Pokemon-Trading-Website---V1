<?php

use App\Http\Controllers\user\HomeController;

Route::group(['middleware' => ['auth', 'NoCache']], function() {

    # HomeController Group
    Route::controller(HomeController::class)->group(function() {

        # homepage
        Route::get('/home', 'viewHome')->name('home');

    });

});
