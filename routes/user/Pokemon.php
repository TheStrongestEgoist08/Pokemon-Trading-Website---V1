<?php

use App\Http\Controllers\user\PokemonController;

Route::group(['middleware' => ['auth', 'NoCache']], function() {

        # PokemonController Group
        Route::controller(PokemonController::class)->group(function() {

            # pokedex - get all pokemon base on generation id
            Route::get('/pokedex', 'retrieve_pokemon')->name('pokedex');

            # Search pokemon by id or name
            Route::get('/pokedex/search', 'search')->name('pokedex.search');

        });

});
