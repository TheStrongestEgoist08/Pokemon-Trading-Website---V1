<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>{{env('APP_NAME')}}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="icon" href="{{ asset('assets/images/icons/pokeball.png') }}" type="image/x-icon">

    @vite([
        'resources/css/components/user/home-layout.css',
    ])
</head>

<body>
    <header>
        <h1>Pokemon Trading</h1>

        <nav class="navigation">
            <ul>
                <li><a href="{{route('home')}}">Home</a></li>
                <li><a href="{{route('profile')}}">Profile</a></li>
                <li><a href="{{route('trades')}}">Trades</a></li>
                <li><a href="{{route('pokedex', ['generation_id' => 1])}}">Pokedex</a></li>
                <li><a href="{{route('history')}}">History</a></li>
                <li><a href="#" onclick="event.preventDefault(); showLogoutModal();">Logout</a></li>
            </ul>
        </nav>
    </header>

   <main>
        {{$slot}}
   </main>

    <footer>
        <p>&copy; 2024 Bigal Carl Michael C. All Rights Reserved.</p>
    </footer>

    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLogoutLabel">Confirm Logout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">Are you sure you want to logout?</div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="logout-form" action="{{route('logout')}}" method="POST" style="display: inline">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/js/components/logout.js')}}"></script>
</body>

</html>
