
<!-- Trade Page -->
<x-user.home.landingpage-layout>

    @vite([
        'resources/css/contents/trades.css',
        'resources/css/contents/banner.css',
    ])

    @auth

        <div class="header">
            <h1>Trades</h1><hr>
        </div>

        <div class="content">
            <!-- Check if there are trade requests -->
            @if ($trade_requests->isNotEmpty() && $number_of_pokemon > 0)
                <div class="trade-container">
                    @foreach ($trade_requests as $trade)
                        <a href="{{route('trade.details', ['id' => Crypt::encrypt($trade->trade_id)])}}" title="view details">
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
            @elseif ($number_of_pokemon < 1)
                <div class="trade-container" id="trade-message">
                    <p>Trade requests are currently unavailable!!! Please register your pokemon first!!!</p>
                </div>
            @else
                <div class="trade-container" id="trade-message">
                    <p>No Trade request yet. Come back later!</p>
                </div>
            @endif

            <div class="buttons-container">

                <div class="button">
                    <a href="{{ route('trades.create') }}">
                        <i class='bx bxs-plus-square'></i>
                        <button type="button">Create Trade</button>
                    </a>
                </div>

                <div class="button">
                    <a href="{{ route('trades.myTrades') }}">
                        <i class='bx bxs-user-rectangle'></i>
                        <button type="button">My Trades</button>
                    </a>
                </div>

                <div class="button">
                    <a href="{{ route('trades.notification') }}">
                        <i class='bx bxs-notification'></i>
                        <button type="button">Notifications</button>
                    </a>
                </div>

            </div>
        </div>

    @endauth

    @if ($notification_count > 0)
        <div id="popup-banner" class="popup-banner success">
            <p>You have {{ $notification_count }} Unread Notification/s</p>
        </div>
    @endif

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

</x-home-layout>
