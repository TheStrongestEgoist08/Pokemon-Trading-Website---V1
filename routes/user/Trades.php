<?php

use App\Http\Controllers\user\TradesController;

Route::group(['middleware' => ['auth', 'NoCache']], function() {

    # TradesController Group
    Route::controller(TradesController::class)->group(function() {

        # Trades
        Route::get('/trades', 'viewTrades')->name('trades');

        # View Trade Request Form
        Route::get('/trade/requestForm', 'showTradeForm')->name('trades.create');

        #View Request Pokemon_Form
        Route::get('/trade/requestForm/requestPokemon', 'showSelectRequestedPokemon')->name('trade.create.request');

        # Create Trade Request
        Route::post('/trade/requstForm/requestPokemon/create', 'createTradeRequest')->name('trade.create.request.pokemon');

        # Show your created trades
        Route::get('/trade/myTrades', 'showMyTrades')->name('trades.myTrades');

        # Show Trade Details
        Route::get('/trade/details/{id}', 'viewTradeDetails')->name('trade.details');

        # Show Send pokemon form
        Route::get('/trade/send/pokemon/{id}', 'viewSendPokemon')->name('trade.details.send');

        # Send pokemon
        Route::post('/trade/send/yourPokemon/{id}', 'sendPokemon')->name('trade.pokemon.send');

        # Show Notifictions
        Route::get('/trade/notifications', 'showNotifications')->name('trades.notification');

        # View Trade
        Route::get('/trade/notifications/{id}', 'viewTradeOffer')->name('trades.notification.view');

        # Accept Trade
        Route::put('/trade/accept/pokemon/{id}', 'acceptPokemon')->name('trade.accept');

        # Reject Trade
        Route::put('/trade/reject/pokemon/', 'rejectPokemon')->name('trade.reject');

        # Show My Trade Details
        Route::get('/trade/myTrades/{id}', 'viewMyTradeDetails')->name('trade.myDetails');

        # Cancel My Trade Request
        Route::delete('/trade/myTrade/cancel/', 'cancelMyTradeRequest')->name('myTrade.cancel');

        # Show My Sent Pokemon
        Route::get('/trade/mySentPokemon/{id}', 'viewMySentPokemon')->name('trade.mySentPokemon');

        # Cancel My Sent Pokemon
        Route::delete('/trade/mySentPokemon/cancel', 'cancelSentPokemon')->name('trade.mySentPokemon.cancel');
    });
});
