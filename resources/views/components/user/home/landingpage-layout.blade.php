<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ env('APP_NAME') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/images/icons/pokeball.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    @vite([
        'resources/css/others/user-admin-sidebar-layout.css',
    ])

</head>

<body>
    <div class="sidebar">
        <div class="logo-content">
            <div class="logo">
                <div class="logo-name">Pokemon Trading</div>
            </div>
            <i class="bx bx-menu" id="sidebar-button"></i>
        </div>

        <ul class="sidebar-list">
            <li>
                <a href="{{route('home')}}">
                    <i class='bx bxs-home'></i>
                    <span class="link-name">Home</span>
                </a>

                <span class="tooltip">Home</span>
            </li>

            <li>
                <a href="{{route('profile')}}">
                    <i class='bx bxs-user' ></i>
                    <span class="link-name">Profile</span>
                </a>

                <span class="tooltip">Profile</span>
            </li>

            <li>
                <a href="{{route('trades')}}">
                    <i class='bx bxs-store' ></i>
                    <!-- <i class='bx bxs-bar-chart-alt-2' ></i> -->
                    <span class="link-name">Trades</span>
                </a>

                <span class="tooltip">Trades</span>
            </li>

            <li>
                <a href="{{route('pokedex', ['generation_id' => 1])}}">
                    <i class='bx bxs-book-alt'></i>
                    <span class="link-name">Pokedex</span>
                </a>

                <span class="tooltip">Pokedex</span>
            </li>

            <li>
                <a href="{{route('history')}}">
                    <i class='bx bx-history' ></i>
                    <span class="link-name">History</span>
                </a>

                <span class="tooltip">History</span>
            </li>
        </ul>

        <div class="profile-content">
            <div class="profile">
                <div class="profile-details">
                    @if (Auth::user()->avatar == null)
                        <img src="{{asset('assets/images/icons/items/ProfileIcon.jpg')}}" alt="Profile-Picture" title="Your Profile">
                    @else
                        <img src="{{asset('storage/' . Auth::user()->avatar)}}"  alt="Your Profile Picture" title="Your Profile">
                    @endif()
                    <div class="content">
                        <div class="name">{{Auth::user()->first_name}}</div>
                        <div class="role">User</div>
                    </div>
                </div>

                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class='bx bx-log-out' id="logout"></i>
                </a>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <div class="content-container">
        {{ $slot }}
    </div>

    <script src="{{asset('assets/js/others/sidebar.js')}}"></script>
</body>

</html>
