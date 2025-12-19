<!-- Profile  page -->

<x-user.home.landingpage-layout>

    @vite([
        'resources/css/contents/profile.css',
        'resources/css/contents/typeColor.css',
        'resources/css/contents/banner.css',
    ])

    @auth
        <div class="header-container">
            <h1>My Profile</h1>
            <hr>
        </div>

        <div class="body-container">

            <div class="profile-information">

                @if ($user->avatar == null)
                    <div class="image-container">
                        <img src="{{asset('assets/images/icons/Profile-Icon.PNG')}}" alt="Profile-Picture" title="Your Profile" width="200px" height="200px">
                    </div>
                @else
                    <div class="image-container">
                        <img src="{{asset('storage/' . $user->avatar)}}"  alt="Your Profile Picture" title="Your Profile" width="200px" height="200px">
                    </div>
                @endif()

                <div class="label-container">
                    <h4>Profile</h4>
                </div>

                <div class="button-container">
                    <a href="{{route('profile.edit')}}">
                        <button>Edit Profile</button>
                    </a>

                    <a href="{{route('profile.changePassword', ['id' => Crypt::encrypt(Auth::user()->user_id)])}}">
                        <button>Change Password</button>
                    </a>
                </div>

                <div class="credentials">
                    <div class="user-information">

                        <div class="container">
                            <label for="first-name">First Name:</label>
                            <input type="text" id="first-name" disabled value="{{$user->first_name}}">
                        </div>

                        <div class="container">
                            <label for="last-name">Last Name:</label>
                            <input type="text" id="last-name" disabled value="{{$user->last_name}}">
                        </div>

                    </div>

                    <div class="user-information">

                        <div class="container">
                            <label for="username">Username:</label>
                            <input type="text" id="username" disabled value="{{$user->username}}">
                        </div>

                        <div class="container">
                            <label for="age">Age:</label>
                            <input type="text" id="age" disabled value="{{$user->age}}">
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="body-container">

            <div class="list-of-pokemon">

                <div class="list-header">
                    <h2>List of Pokemon</h2>
                </div>

                <div class="list-body">
                    @for ($i = 0; $i < 6; $i++)
                        @if (isset($ownedPokemon[$i]))
                            <!-- Display Pokémon Card -->
                            <a href="{{route('profile.view.pokemon', ['id' => Crypt::encrypt($ownedPokemon[$i]->originality_id)])}}">

                                <div class="pokemon_card" data-type1="{{ $ownedPokemon[$i]->pokemon->primaryType->type ?? 'None' }}" data-type2="{{ $ownedPokemon[$i]->pokemon->secondaryType->type ?? 'None' }}">
                                    <img src="{{ $ownedPokemon[$i]->pokemon->image }}" alt="{{ $ownedPokemon[$i]->pokemon->pokemon_name }} image" width="150px" height="150px">
                                    <h5>{{ $ownedPokemon[$i]->pokemon->pokemon_name }}</h5>
                                    <h6>{{ $ownedPokemon[$i]->originality_id }}</h6>
                                </div>

                            </a>
                        @else
                            <!-- Display Add Button -->
                            <div class="pokemon-card add-pokemon" title="Add Pokemon">
                                <a href="{{ route('profile.pokemon.add', ['slot' => $i + 1]) }}">+</a>
                            </div>
                        @endif
                    @endfor
                </div>
            </div>

        </div>
    @endauth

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
