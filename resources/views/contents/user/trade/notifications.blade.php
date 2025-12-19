
<!-- Notification Page -->
<x-user.pokemon.trade-layout>

    @vite([
        'resources/css/contents/notifications.css',
    ])

    <div class="container">

        <div class="header">
            <h1>
                Notifications
                <div class="combo-box" style="margin-bottom: 10px;">
                    <select name="trades" id="trades">
                        <option value="pending">Pending</option>
                        <option value="accepted">Accepted</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </h1>
            <hr>
        </div>

        <div class="content-container" id="pending">

            @if ($notifications->isEmpty())
                <div class="notifications" id="message">
                    <div class="message">
                        <p>{{$message}}</p>
                    </div>
                </div>
            @else
                @foreach ($notifications as $notification)
                <a href="{{route('trades.notification.view', ['id' => Crypt::encrypt($notification->notification_id)])}}" class="notification-card">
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
                        <img src="{{ asset($notification->tradersPokemon->pokemon->image) }}" alt="Pokemon Image" class="notification-pokemon-image" title="{{ $notification->trader->username }}'s Pokemon">
                        <img src="{{ asset('assets/images/icons/Trade.png') }}" alt="Pokemon Image" class="notification-pokemon-image" id="arrow">
                        <img src="{{ asset($notification->ownersPokemon->pokemon->image) }}" alt="Pokemon Image" class="notification-pokemon-image" title="your Pokemon">
                        <p class="notification-description">{{ $notification->description }}</p>
                    </div>
                </a>
                @endforeach
            @endif

        </div>

        <div class="content-container" id="accepted">
            @if ($accepted_notif->isEmpty())
                <div class="notifications" id="message">
                    <div class="message">
                        <p>No notifications Yet!!! Come back later!!</p>
                    </div>
                </div>
            @else
                @foreach ($accepted_notif as $accepted)
                    <div class="notification-card">
                        <div class="notification-card-header">
                            <div class="profile">
                                @if ($accepted->owner->avatar == null)
                                    <img src="{{ asset('assets/images/icons/Profile-Icon.png') }}" alt="{{ $accepted->owner->username }}" class="notification-avatar">
                                @else
                                    <img src="{{ asset('storage/' . $accepted->owner->avatar) }}" alt="{{ $accepted->owner->username }}" class="notification-avatar">
                                @endif()
                                <h4 class="notification-username">{{ $accepted->owner->username }}</h4>
                            </div>

                            <div class="dates">
                                <p>ACCEPTED on {{\Carbon\Carbon::parse($accepted->date . ' ' . $accepted->time)->format('F j, Y g:i A') }}</p>
                            </div>
                        </div>

                        <div class="notification-card-body">
                            <img src="{{ asset($accepted->tradersPokemon->pokemon->image) }}" alt="Pokemon Image" class="notification-pokemon-image" title="Your Pokemon">
                            <img src="{{ asset('assets/images/icons/Trade.png') }}" alt="Pokemon Image" class="notification-pokemon-image" id="arrow">
                            <img src="{{ asset($accepted->ownersPokemon->pokemon->image) }}" alt="Pokemon Image" class="notification-pokemon-image" title="{{$accepted->owner->username}}'s Pokemon">
                            <p class="notification-description">{{ $accepted->description }}</p>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="content-container" id="rejected">
            @if ($rejected_notif->isEmpty())
                <div class="notifications" id="message">
                    <div class="message">
                        <p>No notifications Yet!!! Come back later!!</p>
                    </div>
                </div>
            @else
                @foreach ($rejected_notif as $rejected)
                    <div class="notification-card">
                        <div class="notification-card-header">
                            <div class="profile">
                                @if ($rejected->owner->avatar == null)
                                    <img src="{{ asset('assets/images/icons/Profile-Icon.png') }}" alt="{{ $rejected->owner->username }}" class="notification-avatar">
                                @else
                                    <img src="{{ asset('storage/' . $rejected->owner->avatar) }}" alt="{{ $rejected->owner->username }}" class="notification-avatar">
                                @endif()
                                <h4 class="notification-username">{{ $rejected->owner->username }}</h4>
                            </div>

                            <div class="dates">
                                <p>REJECTED on{{\Carbon\Carbon::parse($rejected->date . ' ' . $rejected->time)->format('F j, Y g:i A') }}</p>
                            </div>
                        </div>

                        <div class="notification-card-body">
                            <img src="{{ asset($rejected->tradersPokemon->pokemon->image) }}" alt="Pokemon Image" class="notification-pokemon-image" title="Your Pokemon">
                            <img src="{{ asset('assets/images/icons/Trade.png') }}" alt="Pokemon Image" class="notification-pokemon-image" id="arrow">
                            <img src="{{ asset($rejected->ownersPokemon->pokemon->image) }}" alt="Pokemon Image" class="notification-pokemon-image" title="{{$rejected->owner->username}}'s Pokemon">
                            <p class="notification-description">{{ $rejected->description }}</p>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="buttons">
            <div class="button">
                <a href="{{route('trades')}}">
                    <button type="button">Back</button>
                </a>
            </div>
        </div>

    </div>

    <script src="{{asset('assets/js/components/toggleNotification.js')}}"></script>

</x-user.pokemon.trade-layout>
