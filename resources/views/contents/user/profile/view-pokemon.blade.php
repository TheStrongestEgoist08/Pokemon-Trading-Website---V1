<x-user.pokemon.viewpokemon-layout>
    @vite([
        'resources/css/contents/view-pokemon.css',
        'resources/css/contents/typeColor.css',
        'resources/css/contents/banner.css',
    ])

    <div class="container">

        <div class="header">
            <h1>Pokemon Details</h1>
        </div>

        <div class="content">

            <div class="content-container" id="pokemon-details">

                <div class="header-details">
                    <h4><span>@</span>{{ Auth::user()->username }}'s Pokemon</h4>
                </div>

                <div class="pokemon-content">

                    <div class="content" id="main-details">

                        <div class="details" id="main">

                            <div class="pokemon_card" data-type1="{{ $owned_pokemon_information->pokemon->primaryType->type ?? 'None' }}" data-type2="{{ $owned_pokemon_information->pokemon->secondaryType->type ?? 'None' }}">
                                <img src="{{asset($owned_pokemon_information->pokemon->image)}}" alt="">
                            </div>

                            <div class="type-container">
                                <p class="color" data-type="{{ $owned_pokemon_information->pokemon->primaryType->type }}">
                                    {{$owned_pokemon_information->pokemon->primaryType->type}}
                                </p>

                                <p class="color" data-type="{{ $owned_pokemon_information->pokemon->SecondaryType->type ?? ''}}">
                                    {{$owned_pokemon_information->pokemon->secondaryType->type ?? ''}}
                                </p>
                            </div>

                        </div>

                        <div class="details" id="sub">

                            <p>{{$owned_pokemon_information->originality_id}}</p>
                            <p>lvl {{$owned_pokemon_information->level}}</p>
                            <p>{{$owned_pokemon_information->pokemon->pokemon_name}}</p>
                            <p>Height: {{$owned_pokemon_information->pokemon->height}} m</p>
                            <p>Weight: {{$owned_pokemon_information->pokemon->weight}} kg</p>

                        </div>

                    </div>

                    <div class="content" id="sub-details">

                        <div class="moves-container">

                            <div class="move-header">
                                <h4>Moves</h4>
                            </div>

                            <div class="moves">
                                @foreach ($pokemon_moves as $move)
                                    <div class="move" data-type="{{ $move->possibleMove->type->type }}">
                                        <p>{{ $move->possibleMove->move }}</p>
                                    </div>
                                @endforeach
                            </div>

                        </div>

                        <div class="abilities-container">

                            <div class="ability-header">
                                <h4>Abilities</h4>
                            </div>

                            <div class="abilities">
                                @foreach ($pokemon_abilities as $ability)
                                    <div class="ability" data-type="{{ $ability->possibleAbility->type->type }}">
                                        <p>{{ $ability->possibleAbility->ability }}</p>
                                    </div>
                                @endforeach
                            </div>

                        </div>

                        <div class="description-container">

                            <div class="description-header">
                                <h4>Description</h4>
                            </div>

                            <div class="description">
                                <p>{{$owned_pokemon_information->pokemon->description}}</p>
                            </div>

                        </div>

                    </div>

                </div>
            </div>

            <div class="content-container" id="pokemon-stats">
                <div class="stat-header">
                    <h4>Pokemon Stats:</h4>
                </div>

                <div class="stat-body">

                    <div class="stat">
                        <div class="stat-name">HP</div>

                        <div class="stat-bar">
                            <div id="hp-stat" class="stat-score"></div>
                        </div>

                        <span id="hp-score" class="score">
                            {{(int)$owned_pokemon_information->pokemon->hp + (int)$owned_pokemon_information->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Attack</div>

                        <div class="stat-bar">
                            <div id="attack-stat" class="stat-score"></div>
                        </div>

                        <span id="attack-score" class="score">
                            {{(int)$owned_pokemon_information->pokemon->attack + (int)$owned_pokemon_information->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Defense</div>

                        <div class="stat-bar">
                            <div id="defense-stat" class="stat-score"></div>
                        </div>

                        <span id="defense-score" class="score">
                            {{(int)$owned_pokemon_information->pokemon->defense + (int)$owned_pokemon_information->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Speed</div>

                        <div class="stat-bar">
                            <div id="speed-stat" class="stat-score"></div>
                        </div>

                        <span id="speed-score" class="score">
                            {{(int)$owned_pokemon_information->pokemon->speed + (int)$owned_pokemon_information->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Special-Attack</div>

                        <div class="stat-bar">
                            <div id="special-attack-stat" class="stat-score"></div>
                        </div>

                        <span id="special-attack-score" class="score">
                            {{(int)$owned_pokemon_information->pokemon->special_attack + (int)$owned_pokemon_information->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Special-Defense</div>

                        <div class="stat-bar">
                            <div id="special-defense-stat" class="stat-score"></div>
                        </div>

                        <span id="special-defense-score" class="score">
                            {{(int)$owned_pokemon_information->pokemon->special_defense + (int)$owned_pokemon_information->level}}
                        </span>
                    </div>

                </div>
            </div>

            <div class="content-container" id="owner_history">

                <div class="owner_history_header">
                    <h4>Owner History:</h4>
                </div>

                <div class="owner_history_container">
                    <table>
                        <thead>
                            <tr>
                                <th>Owner No.</th>
                                <th>Avatar</th>
                                <th>Username</th>
                                <th>Date Owned</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pokemon_owner_history as $owner)
                                <tr>
                                    <td>{{ $owner->owner_no }}</td>
                                    <td>
                                        @if ($owner->user->avatar == null)
                                            <img src="{{ asset('assets/images/icons/Profile-Icon.png') }}" alt="{{ $owner->user->username }}" style="width: 50px; height: 50px; border-radius: 50%;">
                                        @else
                                            <img src="{{ asset('storage/' . $owner->user->avatar) }}" alt="{{ $owner->user->username }}" style="width: 50px; height: 50px; border-radius: 50%;">
                                        @endif()
                                    </td>
                                    <td>{{ $owner->user->username }}</td>
                                    <td>{{ \Carbon\Carbon::parse($owner->date_owned)->format('F j, Y g:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <div class="buttons">
            <div class="button">
                <a href="{{route('profile.pokemon.edit', ['id' => Crypt::encrypt($owned_pokemon_information->originality_id)])}}">
                    <button>Edit</button>
                </a>
            </div>

            <div class="button">
                <button id="release_button" type="button">Release</button>
            </div>

            <div class="button">
                <a href="{{route('profile')}}">
                    <button type="button">Back</button>
                </a>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal" id="confirmationModal">
            <div class="modal-content">
                <p>Are you sure that you want to release {{$owned_pokemon_information->pokemon->pokemon_name}}?</p>
                <div class="modal-buttons">
                    <form action="{{route('profile.pokemon.release', ['id' => $owned_pokemon_information->originality_id])}}" method="POST" id="releaseForm">
                        @csrf
                        @method('DELETE')
                        <button class="confirm" id="confirmBtn" type="submit">Yes</button>
                    </form>
                    <button class="cancel" id="cancelBtn">No</button>
                </div>
            </div>
        </div>

    </div>

    @if (session('success'))
        <div id="popup-banner" class="popup-banner success">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <script src="{{asset('assets/js/others/statsAnimation.js')}}"></script>
    <script src="{{asset('assets/js/others/releaseModal.js')}}"></script>
    <script src="{{asset('assets/js/others/banner.js')}}"></script>

</x-viewPokemon-layout>
