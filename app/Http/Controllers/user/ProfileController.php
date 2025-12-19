<?php

namespace App\Http\Controllers\user;
use App\Http\Controllers\Controller;
use App\Models\PokemonAbility;
use App\Models\PokemonMove;
use App\Models\PossibleAbility;
use App\Models\PossibleMove;
use Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\Pokemon;
use App\Models\OwnedPokemon;
use App\Models\OwnerHistory;
use Illuminate\Support\Facades\Crypt;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Helper Function to retrieve the authenticated user
    private function retrieve_user() {
        $user = Auth::user();
        return $user;
    }

    public function showProfile() {
        // Get the logged-in user
        $user = $this->retrieve_user();
        $user_id = $user->user_id;

        // Retrieve the user's owned Pokémon along with their details
        $ownedPokemon = OwnedPokemon::with(['pokemon'])
            ->where('owner_id', '=', $user_id)
            ->get();

        # dd($ownedPokemon);

        // Pass the data to the profile blade view
        return view('contents.user.profile', [
            'user' => $user,
            'ownedPokemon' => $ownedPokemon,
        ]);
    }

    public function showEditProfile() {
        $user = $this->retrieve_user();

        # dd($user);

        return view('contents.user.profile.edit', [
            'user'=> $user,
        ]);
    }

    # function to update user profile
    public function updateProfile(Request $request, $id) {

        // Find the user
        $user = User::findOrFail($id);

        # dd($user);

        // Validate the user inputs
        $validatedData = $request->validate([
            'first_name' => ['required', 'string', 'min:2', 'max:50', 'regex:/^[a-zA-Z]+(?:\s[a-zA-Z]+)*$/'],
            'last_name' => ['required', 'string', 'min:2', 'max:50', 'regex:/^[a-zA-Z]+(?:\s[a-zA-Z]+)*$/'],
            'age' => ['required', 'integer', 'min:18', 'max:120'],
            'username' => ['required', 'string', 'min:8', 'max:25', Rule::unique('users')->ignore($user->user_id, 'user_id')],
            'avatar' => ['nullable', 'image', 'mimes:jpeg, png, jpg', 'max:2048'],
        ]);

        $filePath = $user->avatar;

        if ($request->hasFile('avatar')) {
            $userFolder = 'profiles/users/' . $user->email;
            $filePath = $request->file('avatar')->store($userFolder, 'public');
        }

        # dd($user);

        $user->first_name = $validatedData['first_name'];
        $user->last_name = $validatedData['last_name'];
        $user->age = $validatedData['age'];
        $user->username = $validatedData['username'];
        $user->avatar = $filePath;

        // Save the user data
        $user->save();

        // Redirect to the profile
        return redirect()
            ->route('profile')
            ->with('success', 'Profile updated successfully.');
    }

    public function showAddPokemon() {
        $pokemons = Pokemon::paginate(50);

        return view('contents.user.profile.add-pokemon', [
            'pokemons' => $pokemons,
        ]);
    }

    public function showDetailsForm(Request $request, $id) {
        $pokemonId = $request->selected_pokemon;

        // Validate the input or handle errors
        $specific_pokemon = Pokemon::find($pokemonId);

        # DD($specific_pokemon);
        if (!$specific_pokemon) {
            // Redirect back with an error message
            return redirect()->back()->with('error', 'Pokemon not found!');
        }

        $possible_abilities = PossibleAbility::whereIn('type_id', [$specific_pokemon->type_1, $specific_pokemon->type_2])->get();
        $possible_moves = PossibleMove::whereIn('type_id', [$specific_pokemon->type_1, $specific_pokemon->type_2])->get();

        # dd($possible_abilities, $possible_moves);

        return view('contents.user.profile.setup-pokemon', [
            'specific_pokemon' => $specific_pokemon,
            'possible_abilities' => $possible_abilities,
            'possible_moves' => $possible_moves,
        ]);
    }

    public function addPokemon(Request $request) {
        // Validate the incoming data
        $validatedData = $request->validate([
            'level' => ['required', 'integer', 'min:1', 'max:100'],
            'ability_1' => ['nullable', 'exists:possible_abilities,ability_id'],
            'ability_2' => ['nullable', 'exists:possible_abilities,ability_id'],
            'ability_3' => ['nullable', 'exists:possible_abilities,ability_id'],
            'ability_4' => ['nullable', 'exists:possible_abilities,ability_id'],
            'move_1' => ['nullable', 'exists:possible_moves,move_id'],
            'move_2' => ['nullable', 'exists:possible_moves,move_id'],
            'move_3' => ['nullable', 'exists:possible_moves,move_id'],
            'move_4' => ['nullable', 'exists:possible_moves,move_id'],
        ]);

        # dd($validatedData);

        // Generate a unique originality ID
        $originality_id = 'PK' . now()->format('YmdHi') . rand(100, 999);
        $user = $this->retrieve_user();

        DB::beginTransaction();

        try {
            // Create and save the owned Pokémon record
            OwnedPokemon::create([
                'originality_id' => $originality_id,
                'pokemon_id' => $request->pokemon_id,
                'level' => $validatedData['level'],
                'owner_id' => $user->user_id,
            ]);

            // Save the abilities (only non-null abilities)
            $this->saveAbilities($originality_id, $validatedData);

            // Save the moves (only non-null moves)
            $this->saveMoves($originality_id, $validatedData);

            $maxOwnerNo = DB::table('owner_history')
                ->where('originality_id', $originality_id)
                ->max('owner_no');

            $newOwnerNO = $maxOwnerNo ? $maxOwnerNo + 1 : 1;

            // Create Owner History For this pokemon
            OwnerHistory::create([
                'originality_id' => $originality_id,
                'owner_id' => $user->user_id,
                'owner_no'=> $newOwnerNO,
                'date_owned' => now(),
            ]);

            DB::commit();

            // Return a response (optional)
            return redirect()
                ->route('profile')
                ->with('success', 'Pokémon added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->route('profile')
                ->with('error', 'Failed to add Pokémon: ' . $e->getMessage());
        }
    }

    private function saveAbilities($originality_id, $validatedData) {
        // Define the abilities
        $abilities = [
            $validatedData['ability_1'],
            $validatedData['ability_2'],
            $validatedData['ability_3'],
            $validatedData['ability_4'],
        ];

        // Loop through abilities and save only non-null abilities
        foreach ($abilities as $index => $ability) {
            if ($ability) { // Only save non-null abilities
                PokemonAbility::create([
                    'originality_id' => $originality_id,
                    'ability_no' => $index + 1,
                    'ability_id' => $ability,
                ]);
            }
        }
    }

    private function saveMoves($originality_id, $validatedData) {
        // Define the moves
        $moves = [
            $validatedData['move_1'],
            $validatedData['move_2'],
            $validatedData['move_3'],
            $validatedData['move_4'],
        ];

        // Loop through moves and save only non-null moves
        foreach ($moves as $index => $move) {
            if ($move) { // Only save non-null moves
                PokemonMove::create([
                    'originality_id' => $originality_id,
                    'move_no' => $index + 1,
                    'move_id' => $move,
                ]);
            }
        }
    }

    public function viewPokemonDetails($id) {
        $encrypted_id = Crypt::decrypt($id);

        $owned_pokemon_information = OwnedPokemon::where('originality_id', '=', $encrypted_id)->first();

        $owned_pokemon_id = $owned_pokemon_information->originality_id;

        $pokemon_abilities = PokemonAbility::where('originality_id', '=', $owned_pokemon_id)->get();

        $pokemon_moves = PokemonMove::where('originality_id', '=', $owned_pokemon_id)->get();

        $pokemon_owner_history = OwnerHistory::where('originality_id', '=', $owned_pokemon_id)->get();

        $user_id = Auth::user()->user_id;

        if($owned_pokemon_information->owner_id == $user_id) {
            return view('contents.user.profile.view-pokemon', [
                'owned_pokemon_information' => $owned_pokemon_information,
                'pokemon_abilities' => $pokemon_abilities,
                'pokemon_moves' => $pokemon_moves,
                'pokemon_owner_history' => $pokemon_owner_history,
            ]);
        } else {
            return view('contents.user.profile');
        }
    }

    public function releasePokemon($pokemon_id) {
        $owned_pokemon = OwnedPokemon::find($pokemon_id);

        if(!$owned_pokemon) {
            return back()->with('error', 'Pokémon not found');
        }

        $owned_pokemon->delete();

        return redirect(route('profile'))
            ->with('success', 'Pokémon released successfully');
    }

    public function viewEditPokemon($pokemon_id) {

        $encrypted_id = Crypt::decrypt($pokemon_id);

        $specific_pokemon = OwnedPokemon::find($encrypted_id);

        if(!$specific_pokemon) {
            return back()->with('error', 'Pokémon not found');
        }

        $owned_pokemon_id = $specific_pokemon->originality_id;

        $pokemon_abilities = PokemonAbility::where('originality_id', '=', $owned_pokemon_id)->get();
        $pokemon_moves = PokemonMove::where('originality_id', '=', $owned_pokemon_id)->get();

        $possible_abilities = PossibleAbility::whereIn('type_id', [$specific_pokemon->pokemon->type_1, $specific_pokemon->pokemon->type_2])->get();
        $possible_moves = PossibleMove::whereIn('type_id', [$specific_pokemon->pokemon->type_1, $specific_pokemon->pokemon->type_2])->get();

        return view('contents.user.profile.edit-pokemon', [
            'specific_pokemon' => $specific_pokemon,
            'pokemon_abilities' => $pokemon_abilities,
            'pokemon_moves' => $pokemon_moves,
            'possible_abilities' => $possible_abilities,
            'possible_moves' => $possible_moves,
        ]);
    }

    public function updatePokemonData(Request $request, $id) {
        $specific_id = Crypt::decrypt($id);

        $request->validate([
            'ability_1' => ['required', 'exists:possible_abilities,ability_id'],
            'ability_2' => ['nullable', 'exists:possible_abilities,ability_id'],
            'ability_3' => ['nullable', 'exists:possible_abilities,ability_id'],
            'ability_4' => ['nullable', 'exists:possible_abilities,ability_id'],
            'move_1' => ['required', 'exists:possible_moves,move_id'],
            'move_2' => ['nullable', 'exists:possible_moves,move_id'],
            'move_3' => ['nullable', 'exists:possible_moves,move_id'],
            'move_4' => ['nullable', 'exists:possible_moves,move_id'],
        ]);

        for ($i = 1; $i <= 4; $i++) {
            $abilityId = $request->input("ability_$i");

            if($abilityId){
                DB::table('pokemon_abilities')
                    ->updateOrInsert(['originality_id' => $specific_id, 'ability_no' => $i], ['ability_id' => $abilityId]);
            } else {
                DB::table('pokemon_abilities')
                    ->where('originality_id', $specific_id)
                    ->where('ability_no', $i)
                    ->delete();
            }
        }

        for ($i = 1; $i <= 4; $i++) {
            $moveId = $request->input("move_$i");

            if($moveId){
                DB::table('pokemon_moves')
                    ->updateOrInsert(['originality_id' => $specific_id, 'move_no' => $i], ['move_id' => $moveId]);
            } else {
                DB::table('pokemon_moves')
                    ->where('originality_id', $specific_id)
                    ->where('move_no', $i)
                    ->delete();
            }
        }

        return redirect()
                    ->route('profile.view.pokemon', ['id' => Crypt::encrypt($specific_id)])
                    ->with('success', 'Pokémon updated successfully!');
    }

    public function showChangePassword($encrypted_id) {
        # Decrypt the encrypted id
        try {
            $user_id = Crypt::decrypt(payload: $encrypted_id);
        } catch(\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Invalid user ID.']);
        }

        $user = User::findOrFail($user_id);

        return view('contents.user.profile.password-change', [
            'user' =>  $user,
        ]);

    }

    public function updatePassword(request $request, $encrypted_id) {
        # Decrypt the encrypted id
        try {
            $user_id = Crypt::decrypt(payload: $encrypted_id);
        } catch(\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Invalid user ID.']);
        }

        $user  = User::findOrFail($user_id);

        if(!$user) {
            return redirect()
                ->back()
                ->with('error', 'User not found');
        }

        $validatedData = $request->validate([
            'old_password' => ['required', 'string', 'min:8', 'max:25'],
            'password' => ['required', 'string', 'min:8', 'max:25'],
            'password_confirmation' => ['required', 'string', 'min:8', 'max:25'],
        ]);

        // Check if the old password is correct
        if (!Hash::check($request->old_password, $user->password)) {
            return redirect()
                ->back()
                ->with('error', 'The old password is incorrect.');
        }

        // Check if the user is using his old password as new password
        if($validatedData['old_password'] == $validatedData['password']) {
            return redirect()
                ->back()
                ->with('error', 'You can\'t use your old password');
        }

        // Check if the password match
        if($validatedData['password'] != $validatedData['password_confirmation']) {
            return redirect()
                ->back()
                ->with('error', 'The passwords doesn\'t match');
        }

        // Update the password
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('profile')
            ->with('success', 'Password updated successfully!');
    }
}
