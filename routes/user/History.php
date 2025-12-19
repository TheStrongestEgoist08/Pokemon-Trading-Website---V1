<?php

use App\Http\Controllers\user\HistoryController;

Route::group(['middleware' => ['auth', 'NoCache']], function() {

    # HistoryController Group
    Route::controller(HistoryController::class)->group(function() {

        # History
        Route::get('/history', 'viewHistory')->name('history');

        # View History Details
        Route::get('/history/details/{id}', 'viewHistoryDetails')->name('history.details');

    });

});
