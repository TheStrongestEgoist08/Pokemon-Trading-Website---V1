
<!-- View History Details -->
<x-user.history.history-layout>

    @vite(['resources/css/contents/history-details.css'])

    <div class="content-container">

        <div class="main-header">
            @if ($trade_history->trainer->avatar == null)
                <img src="{{ asset('assets/images/icons/Profile-Icon.png') }}" alt="{{ $trade_history->trainer->username }}" class="profile" title="{{ $trade_history->trainer->username }}">
            @else
                <img src="{{ asset('storage/'. $trade_history->trainer->avatar) }}" alt="{{ $trade_history->trainer->username }}" class="profile" title="{{ $trade_history->trainer->username }}">
            @endif
            <h1>History Details</h1>
            @if ($trade_history->trader->avatar == null)
                <img src="{{ asset('assets/images/icons/Profile-Icon.png') }}" alt="{{ $trade_history->trader->username }}" class="profile" title="{{ $trade_history->trader->username }}">
            @else
                <img src="{{ asset('storage/'. $trade_history->trader->avatar) }}" alt="{{ $trade_history->trader->username }}" class="profile" title="{{ $trade_history->trader->username }}">
            @endif
        </div>

        <div class="content">

            <div class="inner-container">

                <div class="header">
                    <h4>{{$trade_history->trainer->username}}</h4>
                    <h5>Trainer</h5>
                </div>

                <div class="inner-content">
                    <img src="{{ asset($trade_history->trainers_pokemon->pokemon->image) }}" alt="{{ $trade_history->trainers_pokemon->pokemon->pokemon_name }}" class="pokemon">
                    <p>{{ $trade_history->trainers_pokemon->pokemon->pokemon_name }}</p>
                    <p>lvl {{ $trade_history->trainers_pokemon->level }}</p>
                </div>

            </div>

            <div class="inner-container">
                <div class="inner-content">
                    <img src="{{ asset('assets/images/icons/Trade.png') }}" alt="trade" id="trade">
                </div>
            </div>

            <div class="inner-container">

                <div class="header">
                    <h4>{{$trade_history->trader->username}}</h4>
                    <h5>Trader</h5>
                </div>

                <div class="inner-content">
                    <img src="{{ asset($trade_history->traders_pokemon->pokemon->image) }}" alt="{{ $trade_history->trainers_pokemon->pokemon->pokemon_name }}" class="pokemon">
                    <p>{{ $trade_history->traders_pokemon->pokemon->pokemon_name }}</p>
                    <p>lvl {{ $trade_history->traders_pokemon->level }}</p>
                </div>

            </div>

        </div>

        <div class="buttons">
            <div class="button">
                <a href="{{ route('history') }}">
                    <button>Back</button>
                </a>
            </div>
        </div>
    </div>

</x-user.history.history-layout>
