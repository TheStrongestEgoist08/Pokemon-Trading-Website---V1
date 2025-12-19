<?php

use App\Http\Controllers\user\ProfileController;

Route::group(['middleware' => ['auth', 'NoCache']], function() {

    # ProfileController Group
    Route::controller(ProfileController::class)->group(function() {

        # Profile
        Route::get('/profile', 'showProfile')->name('profile');

        # Show edit profile
        Route::get('/profile/edit', 'showEditProfile')->name('profile.edit');

        # Update Profile Information
        Route::put('/profile/{id}', 'updateProfile')->name('profile.update');

        # Show add pokemon
        Route::get('/profile/add/pokemon', 'showAddPokemon')->name('profile.pokemon.add');

        # Show Details Form for adding new pokemon
        Route::get('/profile/add/pokemon/{id}', 'showDetailsForm')->name('profile.pokemon.add.new');

        # Add New pokemon for the users
        Route::post('/profile/add/pokemon/{id}', 'addPokemon')->name('profile.pokemon.add.new.pokemon');

        # View the details of the pokemon
        Route::get('/profile/view/pokemon/{id}', 'viewPokemonDetails')->name('profile.view.pokemon');

        # Release a pokemon
        Route::delete('/profile/release/pokemon/{id}', 'releasePokemon')->name('profile.pokemon.release');

        # edit form for pokemon details
        Route::get('/profile/edit/pokemon/{id}', 'viewEditPokemon')->name('profile.pokemon.edit');

        # update pokemon details
        Route::put('/profile/update/pokemon/{id}', 'updatePokemonData')->name('profile.pokemon.edit.update');

        # User Change Password Page
        Route::get('/profile/changePassword/{id}', 'showChangePassword')->name('profile.changePassword');

        # Update Password
        Route::put('/profile/updatePassword/{id}', 'updatePassword')->name('profile.update.password');
    });

});
