<?php

namespace App\Http\Controllers\user;
use App\Http\Controllers\Controller;
use App\Models\OwnedPokemon;
use App\Models\OwnerHistory;
use App\Models\Pokemon;
use App\Models\TradeHistory;
use App\Models\User;
use App\Models\TradeRequest;
use App\Models\TradeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

use Illuminate\Support\Facades\DB;
use App\Models\PokemonAbility;
use App\Models\PokemonMove;

class TradesController extends Controller
{
    # Function for view trade Page
    public function viewTrades() {
        # Get user id
        $user_id = Auth::id();

        $trade_requests = TradeRequest::with(['owned_pokemon', 'requested_pokemon', 'owner'])
            ->where('status', 'PENDING')
            ->where('owner_id', '!=', $user_id)
            ->orderBy('created_at', 'ASC')
            ->get();

        $number_of_pokemon = OwnedPokemon::where('owner_id', $user_id)
            ->count();

        # $notification_count = TradeNotification::where('read', 0)->count();

        $notification_count = TradeNotification::with(['owner'])
            ->where('owner_id', '=', $user_id)
            ->Where('read', '=', 0)
            ->count();

        return view('contents.user.trades', [
            'trade_requests' => $trade_requests,
            'number_of_pokemon' => $number_of_pokemon,
            'notification_count' => $notification_count,
        ]);
    }

    public function showTradeForm() {
        $user_id = Auth::id();

        // Fetch owned Pokémon that are not involved in PENDING or ONGOING trades
        $ownedPokemons = OwnedPokemon::where('owner_id', $user_id)
            ->whereDoesntHave('tradeRequests', function ($query) {
                $query->whereIn('status', ['PENDING', 'ONGOING']);
            })
            ->whereDoesntHave('tradeNotifications', function ($query) {
                $query->whereIn('transaction_status', ['PENDING']);
            })
            ->get();

        return view('contents.user.trade.create', [
            'ownedPokemons' => $ownedPokemons,
        ]);
    }

    public function showSelectRequestedPokemon(Request $request) {
        $validatedData = $request->validate([
            'pokemon_offered' => ['required', 'string', 'exists:owned_pokemon,originality_id'],
        ]);

        $owned_pokemon = OwnedPokemon::find($validatedData['pokemon_offered']);

        $pokemons = Pokemon::all();

        return view('contents.user.trade.requestPokemon', [
            'owned_pokemon' => $owned_pokemon,
            'pokemons' => $pokemons,
        ]);
    }

    public function createTradeRequest(Request $request) {
        $validatedData = $request->validate([
            'owned_pokemon_id' => ['string', 'required', 'max:30'],
            'selected_pokemon' => ['required', 'string'],
            'level_requirement' => ['required','min:1', 'max:10'],
            'description' => ['required', 'string']
        ]);

        $owner_id = Auth::user()->user_id;

        try {
            TradeRequest::create([
                'owner_id' => $owner_id,
                'owned_pokemon_id' => $validatedData['owned_pokemon_id'],
                'requested_pokemon_id' => $validatedData['selected_pokemon'],
                'level_requirement' => $validatedData['level_requirement'],
                'description' => $validatedData['description'],
            ]);

            return redirect(route('trades'))
                ->with('success', 'Trade request created successfully!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'An error occurred while creating the trade request.']);
        }
    }

    # function to show the user's created trade request
    public function showMyTrades() {
        $user_id = Auth::id();

        $trade_requests = TradeRequest::with(['owned_pokemon', 'requested_pokemon', 'owner'])
            ->where('status', 'PENDING')
            ->where('owner_id', '=', $user_id)
            ->orderBy('created_at', 'ASC')
            ->get();

        $trade_notification = TradeNotification::where([
            ['traider_id', '=', $user_id],
            ['transaction_status', '=', 'PENDING'],
        ])->get();

        return view('contents.user.trade.my-trades', [
            'trade_requests' => $trade_requests,
            'trade_notification' => $trade_notification,
        ]);
    }

    public function viewTradeDetails($trade_id) {

        try {
            $encrypted_id = Crypt::decrypt($trade_id);
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Invalid trade ID.']);
        }

        $trade_information = TradeRequest::find($encrypted_id);

        if(!$trade_information) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Trade request not found.']);
        }

        $owned_pokemon_id = $trade_information->owned_pokemon_id;

        $owned_pokemon = OwnedPokemon::with(['abilities', 'moves'])->find($owned_pokemon_id);

        if(!$owned_pokemon) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Pokemon not found.']);
        }

        $pokemon_abilities = $owned_pokemon->abilities;
        $pokemon_moves =  $owned_pokemon->moves;

        # dd($trade_information, $owned_pokemon, $pokemon_abilities, $pokemon_moves);

         return view('contents.user.trade.view-trade', [
            'trade_information' => $trade_information,
            'pokemon_abilities' => $pokemon_abilities,
            'pokemon_moves' => $pokemon_moves,
         ]);
    }

    public function viewMyTradeDetails($encrypted_id) {
        try {
            $trade_id = Crypt::decrypt($encrypted_id);
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Invalid trade ID.']);
        }

        $trade_information = TradeRequest::find($trade_id);

        if(!$trade_information) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Trade request not found.']);
        }

        $owned_pokemon_id = $trade_information->owned_pokemon_id;

        $owned_pokemon = OwnedPokemon::with(['abilities', 'moves'])->find($owned_pokemon_id);

        if(!$owned_pokemon) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Pokemon not found.']);
        }

        $pokemon_abilities = $owned_pokemon->abilities;
        $pokemon_moves =  $owned_pokemon->moves;

        # dd($trade_information, $owned_pokemon, $pokemon_abilities, $pokemon_moves);

         return view('contents.user.trade.view-myTrade', [
            'trade_information' => $trade_information,
            'pokemon_abilities' => $pokemon_abilities,
            'pokemon_moves' => $pokemon_moves,
         ]);
    }

    public function cancelMyTradeRequest(Request $request) {
        $validatedData = $request->validate([
            'trade_id' => ['required', 'integer'],
        ]);

        $trade_information = TradeRequest::find($validatedData['trade_id']);

        if (!$trade_information) {
            return redirect()
                ->back()
                ->with('error', 'Trade not found.');
        }

        $trade_information->delete();

        // Redirect with success message
        return redirect()
            ->route('trades.myTrades')
            ->with('success', 'Trade cancelled successfully.');
    }

    public function viewSendPokemon($encrypted_id) {
        # Decrypt the encrypted id
        try {
            $trade_id = Crypt::decrypt(payload: $encrypted_id);
        } catch(\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Invalid trade ID.']);
        }

        # Get The user's ID
        $user_id = Auth::user()->user_id;

        # Get the trade information using the trade_id;
        $trade_information = TradeRequest::find($trade_id);

        if(!$trade_information) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Trade request not found.']);
        }

        # Get the users pokemon
        $your_pokemons = OwnedPokemon::where('owner_id', $user_id)
            ->whereDoesntHave('tradeRequests', function ($query) {
                $query->where('status', 'PENDING');
            })
            ->whereDoesntHave('tradeRequests', function ($query) {
                $query->where('status', 'ONGOING');
            })
            ->whereDoesntHave('tradeNotifications', function ($query) {
                $query->where('transaction_status', 'PENDING');
            })
            ->get();

        return view('contents.user.trade.send-pokemon', [
            'trade_information' => $trade_information,
            'user_id' => $user_id,
            'your_pokemons' => $your_pokemons,
        ]);
    }

    public function sendPokemon(Request $request, $encrypted_id) {

        $traders_id = Auth::id();

        try {
            $trade_id = Crypt::decrypt($encrypted_id);
        } catch(\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Trade request not found']);
        }

        $trade_information = TradeRequest::find($trade_id);

        # dd($trade_information);

        if(!$trade_information) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Trade request not found.']);
        }

        $owners_id = $trade_information->owner_id;

        $validatedData = $request->validate([
            'pokemon_offered' => ['string', 'required', 'exists:owned_pokemon,originality_id'],
            'description' => ['string', 'required'],
        ]);

        if(!$validatedData) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Input data invalid!']);
        }

        $traders_pokemon = OwnedPokemon::find($validatedData['pokemon_offered']);

        if(!$traders_pokemon) {
            return redirect()
                ->back()
                ->with(['error' => 'Pokemon not found.']);
        }

        $traders_pokemon_id = $traders_pokemon->pokemon->pokemon_id;
        $requested_pokemon_id = $trade_information->requested_pokemon_id;

        if($traders_pokemon_id !== $requested_pokemon_id) {
            return redirect()
                ->back()
                ->with(['error' => 'Not the requested pokemon.']);
        }

        $traders_pokemon_level = $traders_pokemon->level;
        $requested_pokemon_level = $trade_information->level_requirement;

        if($traders_pokemon_level < $requested_pokemon_level) {
            return redirect()
                ->back()
                ->with(['error' => 'The level of your pokemon is not valid']);
        }

        $owners_pokemon_oid = $trade_information->owned_pokemon_id;
        $traders_pokemon_oid = $validatedData['pokemon_offered'];

        # dd($owners_pokemon_oid,  $traders_pokemon_oid);

        TradeNotification::create([
            'trade_id' => $trade_id,
            'owner_id' => $owners_id,
            'pokemon_to_be_traded_id' => $owners_pokemon_oid,
            'traider_id' => $traders_id,
            'traders_pokemon_id' => $traders_pokemon_oid,
            'description' => $validatedData['description'],
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
        ]);

        TradeRequest::where('trade_id', $trade_id)->update(['status' => 'ONGOING']);

        # dd($trade_information, $validatedData, $traders_pokemon, $traders_pokemon_id, $requested_pokemon_id, $traders_pokemon_level, $requested_pokemon_level, $trade_notification);

        return redirect()
            ->route('trades')
            ->with([
                'success' => 'Pokemon Sent Successfully!!!'
            ]);
    }

    public function showNotifications() {
        $owner_id = Auth::id();

        $notifications = TradeNotification::where([
            ['owner_id', '=', $owner_id],
            ['transaction_status', '=', 'PENDING'],
        ])->orderBy('date', 'DESC')
            ->orderBy('time', 'DESC')
            ->get();

        $accepted_notif = TradeNotification::where([
            ['traider_id', '=', $owner_id],
            ['transaction_status', '=', 'ACCEPTED'],
        ])->orderBy('date', 'DESC')
            ->orderBy('time', 'DESC')
            ->get();

        $rejected_notif = TradeNotification::where([
            ['traider_id', '=', $owner_id],
            ['transaction_status', '=', 'REJECTED'],
        ])->orderBy('date', 'DESC')
            ->orderBy('time', 'DESC')
            ->get();

        # dd($notifications, $accepted_notif, $rejected_notif);

        if($notifications->isEmpty() || $accepted_notif->isEmpty() || $rejected_notif->isEmpty()) {
            return view('contents.user.trade.notifications', [
                'notifications' => $notifications,
                'accepted_notif' => $accepted_notif,
                'rejected_notif' => $rejected_notif,
                'message' => 'No notifications Yet!!! Come back later!!',
            ]);
        }

        # dd($notifications);

        return view('contents.user.trade.notifications', [
            'notifications' => $notifications,
            'accepted_notif' => $accepted_notif,
            'rejected_notif' => $rejected_notif,
            'message' => null,
        ]);
    }

    public function viewTradeOffer($encrypted_id) {
        try {
            $notification_id = Crypt::decrypt($encrypted_id);
        } catch(\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Invalid Notification ID']);
        }

        $notification = TradeNotification::find($notification_id);

        if(!$notification) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Notification request not found']);
        }

        $traders_pokemon_id = $notification->traders_pokemon_id;
        $traders_pokemon = OwnedPokemon::with(['abilities', 'moves'])->find($traders_pokemon_id);

        $traders_id = $notification->traider_id;
        $trader = User::find($traders_id);

        if(!$traders_pokemon) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Pokemon not found']);
        }

        $traders_pokemon_abilities = $traders_pokemon->abilities;
        $traders_pokemon_moves =  $traders_pokemon->moves;

        # dd($notification, $traders_pokemon, $trader, $owned_pokemon_information);

        TradeNotification::where('notification_id', '=', $notification_id)->update([
            'read' => 1,
        ]);

        return view('contents.user.trade.view-pokemon-offer', [
            'traders_pokemon' => $traders_pokemon,
            'notification' => $notification,
            'trader' => $trader,
            'traders_pokemon_moves' => $traders_pokemon_moves,
            'traders_pokemon_abilities' => $traders_pokemon_abilities,
        ]);
    }

    public function acceptPokemon(Request $request, $encrypted_id) {
        try {
            $notification_id = Crypt::decrypt($encrypted_id);
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Invalid Notification ID']);
        }

        $notification_data = TradeNotification::find($notification_id);

        $owners_id = $notification_data->owner_id;
        $owners_pokemon_id = $notification_data->pokemon_to_be_traded_id;

        $traders_id = $notification_data->traider_id;
        $traders_pokemon_id = $notification_data->traders_pokemon_id;

        $owners_data = User::find($owners_id);
        $traders_data = User::find($traders_id);

        $owners_pokemon = OwnedPokemon::find($owners_pokemon_id);
        $traders_pokemon = OwnedPokemon::find($traders_pokemon_id);

        # dd($notification_data, $traders_data, $owners_data, $owners_pokemon, $traders_pokemon);

        # update the pokemon owners
        OwnedPokemon::where('originality_id', $owners_pokemon->originality_id)->update(['owner_id' => $traders_id]);
        OwnedPokemon::where('originality_id', $traders_pokemon->originality_id)->update(['owner_id' => $owners_id]);

        # update the trade request status to DONE
        TradeRequest::where('trade_id', $notification_data->trade_id)->update(['status' => 'DONE']);

        # update the trade notification transaction status to ACCEPTED
        TradeNotification::where('notification_id', $notification_id)->update(['transaction_status' => 'ACCEPTED']);

        # add owner history for the pokemon
        $ownersPokemonMaxCount = OwnerHistory::where('originality_id', $owners_pokemon_id)->max('owner_no');
        $tradersPokemonMaxCount = OwnerHistory::where('originality_id', $traders_pokemon_id)->max('owner_no');

        $newOwnersPokemonMaxCount = $ownersPokemonMaxCount ? $ownersPokemonMaxCount + 1 : 1;
        $newTradersPokemonMaxCount = $tradersPokemonMaxCount ? $tradersPokemonMaxCount + 1 : 1;

        # owner's new pokemon
        OwnerHistory::create([
            'originality_id' => $traders_pokemon_id,
            'owner_no' => $newTradersPokemonMaxCount,
            'owner_id' => $owners_id,
            'date_owned' => now(),
        ]);

        # trader's new pokemo
        OwnerHistory::create([
            'originality_id' => $owners_pokemon_id,
            'owner_no' => $newOwnersPokemonMaxCount,
            'owner_id' => $traders_id,
            'date_owned' => now(),
        ]);

        # Add Trade History
        TradeHistory::create([
            'trade_id' => $notification_data->trade_id,
            'trainer_id' => $owners_id,
            'pokemon_to_be_trade_id' => $owners_pokemon_id,
            'exchange_pokemon_id' => $traders_pokemon_id,
            'trader_id' => $traders_id,
            'date_traded' => now(),
        ]);

        # Add trade points and count to the users

        # Get the points based on the level of the pokemons
        $owners_points = $owners_pokemon->level;
        $traders_points = $traders_pokemon->level;

        $owner_max_points = $owners_data->trade_points;
        $traders_max_points = $traders_data->trade_points;

        $owner_max_trade_count = $owners_data->trade_count;
        $trader_max_trade_count = $traders_data->trade_count;

        $new_owners_max_point = $owner_max_points ? $owner_max_points + $owners_points : $owners_points;
        $new_traders_max_point = $traders_max_points ? $traders_max_points + $traders_points : $traders_points;

        $new_owners_max_trade_count = $owner_max_trade_count ? $owner_max_trade_count + 1 : 1;
        $new_traders_max_trade_count = $trader_max_trade_count ? $trader_max_trade_count + 1 : 1;

        # Get the total points of the trainers

        # owner
        User::where('user_id', $owners_id)->update([
            'trade_points' => $new_owners_max_point,
            'trade_count' => $new_owners_max_trade_count,
        ]);
        # trader

        User::where('user_id', $traders_id)->update([
            'trade_points' => $new_traders_max_point,
            'trade_count' => $new_traders_max_trade_count,
        ]);

        return redirect(route('trades.notification'))->with(['success', 'Pokemon Trade Successfully!!!']);
    }

    public function rejectPokemon(Request $request) {
        $validatedData = $request->validate([
            'notification_id' => ['required', 'integer'],
            'trade_id' => ['required', 'integer'],
        ]);

        $trade_notification = TradeNotification::findOrFail($validatedData['notification_id']);
        $trade_request = TradeRequest::findOrFail($validatedData['trade_id']);

        if (!$trade_notification || !$trade_request) {
            return redirect()
                ->back()
                ->with('error', 'Trade not found.');
        }

        $trade_notification->update(['transaction_status' => 'REJECTED']);
        $trade_request->update(['status' => 'PENDING']);

        return redirect()
            ->route('trades.notification')
            ->with('success', 'Trade cancelled successfully.');
    }

    public function viewMySentPokemon($encrypted_id) {
        try {
            $notification_id = Crypt::decrypt($encrypted_id);
        } catch(\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Invalid Notification ID']);
        }

        $notification = TradeNotification::find($notification_id);

        if(!$notification) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Notification request not found']);
        }

        $traders_pokemon_id = $notification->traders_pokemon_id;
        $traders_pokemon = OwnedPokemon::with(['abilities', 'moves'])->find($traders_pokemon_id);

        $traders_id = $notification->traider_id;
        $trader = User::find($traders_id);

        if(!$traders_pokemon) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Pokemon not found']);
        }

        $traders_pokemon_abilities = $traders_pokemon->abilities;
        $traders_pokemon_moves =  $traders_pokemon->moves;

        # dd($notification, $traders_pokemon, $trader, $owned_pokemon_information);

        return view('contents.user.trade.mySentPokemon', [
            'traders_pokemon' => $traders_pokemon,
            'notification' => $notification,
            'trader' => $trader,
            'traders_pokemon_moves' => $traders_pokemon_moves,
            'traders_pokemon_abilities' => $traders_pokemon_abilities,
        ]);
    }

    public function cancelSentPokemon(Request $request) {
        $validatedData = $request->validate([
            'notification_id' => ['required', 'integer'],
            'trade_id' => ['required', 'integer'],
        ]);

        $trade_notification = TradeNotification::find($validatedData['notification_id']);
        $trade_request = TradeRequest::find($validatedData['trade_id']);

        if (!$trade_notification || !$trade_request) {
            return redirect()
                ->back()
                ->with('error', 'Trade not found.');
        }

        $trade_request->update(['status' => 'PENDING']);
        $trade_notification->delete();

        // Redirect with success message
        return redirect()
            ->route('trades.myTrades')
            ->with('success', 'Trade cancelled successfully.');
    }
}
