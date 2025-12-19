<x-user.pokemon.trade-layout>

    @vite([
        'resources/css/contents/myTrades.css',
        'resources/css/contents/notifications.css',
        'resources/css/contents/myNotification.css',
        'resources/css/contents/banner.css',
    ])

    <div class="container">

        <div class="header">
            <h1>My Trades</h1>
        </div>

        <div class="combo-box" style="margin-bottom: 10px;">
            <select name="trades" id="trades">
                <option value="myTrades">Trade Request</option>
                <option value="sentPokemon">Sent Pokemon</option>
            </select>
        </div>

        <div class="content" id="myTrades">
            <!-- Check if there are trade requests -->
            @if ($trade_requests->isNotEmpty())

                <div class="trade-container">

                    @foreach ($trade_requests as $trade)

                        <a href="{{route('trade.myDetails', ['id' => Crypt::encrypt($trade->trade_id)])}}" title="view details">

                            <div class="trade-card">

                                <div class="user-info">

                                    <div class="profile">
                                        @if ($trade->owner->avatar == null)
                                            <img src="{{ asset('assets/images/icons/Profile-Icon.png') }}" alt="{{ $trade->owner->username }}'s profile picture" width="50" height="50" class="profile-pic">
                                        @else
                                            <img src="{{ asset('storage/' . $trade->owner->avatar) }}" alt="{{ $trade->owner->username }}'s profile picture" width="50" height="50" class="profile-pic">
                                        @endif()
                                        <p><span>@</span>{{ $trade->owner->username}}</p>
                                    </div>
                                    <span>{{ $trade->created_at->format('F j, Y h:i A') }}</span>

                                </div>

                                <div class="trade-content">

                                    <div class="content-details" id="picture_details">
                                        <img src="{{asset($trade->owned_pokemon->pokemon->image)}}" alt="{{$trade->owned_pokemon->pokemon->pokemon_name}}" title="Owner's Pokemon {{$trade->owned_pokemon->pokemon->pokemon_name}}" width="150px" height="150px">
                                        <img src="{{asset('assets/images/icons/Trade.png')}}" alt="Trade" title="Trade" width="50px" height="50px">
                                        <img src="{{asset($trade->requested_pokemon->image)}}" alt="{{ $trade->requested_pokemon->pokemon_name }}" title="Requested Pokemon: {{ $trade->requested_pokemon->pokemon_name }}" width="150px" height="150px">
                                    </div>

                                    <br>

                                    <div class="content-details" id="text_details">
                                        <p><span>Required level:</span> {{ $trade->level_requirement }}</p>
                                        <p><span>Description:</span> {{ $trade->description ?? 'No description available' }}</p>
                                    </div>

                                </div>

                            </div>

                        </a>

                    @endforeach

                </div>

            @else
                <div class="trade-container" id="message">
                    <p>No Trade Request Yet. Come Back Later!</p>
                </div>
            @endif
        </div>

        <div class="content" id="sentPokemon" style="display: none;">
            @if ($trade_notification->isEmpty())
                <div class="notifications" id="message">
                    <div class="message">
                        <p>No sent pokemon yet!!! Come back later!!!</p>
                    </div>
                </div>
            @else
                @foreach ($trade_notification as $notification)
                <a href="{{ route('trade.mySentPokemon', ['id' => Crypt::encrypt($notification->notification_id)]) }}" class="notification-card">
                    <div class="notification-card-header">
                        <div class="profile">
                            @if ($notification->trader->avatar == null)
                                <img src="{{ asset('assets/images/icons/Profile-Icon.png') }}" alt="{{ $notification->trader->username }}" class="notification-avatar">
                            @else
                                <img src="{{ asset('storage/' . $notification->trader->avatar) }}" alt="{{ $notification->trader->username }}" class="notification-avatar">
                            @endif()
                            <h4 class="notification-username">{{ $notification->trader->username }}</h4>
                        </div>

                        <div class="dates">
                            <p>{{\Carbon\Carbon::parse($notification->date . ' ' . $notification->time)->format('F j, Y g:i A') }}</p>
                        </div>
                    </div>

                    <div class="notification-card-body">
                        <img src="{{ asset($notification->tradersPokemon->pokemon->image) }}" alt="Pokemon Image" class="notification-pokemon-image" title="your pokemon">
                        <img src="{{ asset('assets/images/icons/Trade.png') }}" alt="Pokemon Image" class="notification-pokemon-image" id="arrow">
                        <img src="{{ asset($notification->ownersPokemon->pokemon->image) }}" alt="Pokemon Image" class="notification-pokemon-image" title="{{ $notification->owner->username }}'s Pokemon">
                        <p class="notification-description">{{ $notification->description }}</p>
                    </div>
                </a>
                @endforeach
            @endif
        </div>

        <div class="buttons">
            <div class="button">
                <a href="{{route('trades')}}">
                    <button type="button">Go Back</button>
                </a>
            </div>
        </div>

    </div>

    @if (session('success'))
        <div id="popup-banner" class="popup-banner success">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div id="popup-banner" class="popup-banner error">
            <p>{{ session('error') }}</p>
        </div>
    @endif


    <script src="{{asset('assets/js/others/banner.js')}}"></script>
    <script src="{{asset('assets/js/components/toggle.js')}}"></script>

</x-user.pokemon.trade-layout>
