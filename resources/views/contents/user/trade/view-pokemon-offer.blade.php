<x-user.pokemon.viewpokemon-layout>
    @vite([
        'resources/css/contents/view-pokemon.css',
        'resources/css/contents/typeColor.css',
        'resources/css/contents/banner.css'
    ])

    <div class="container">

        <div class="header">
            <h1>Pokemon Details</h1>
        </div>

        <div class="content">

            <div class="content-container" id="pokemon-details">

                <div class="header-details">
                    <h4><span>@</span>{{ $trader->username }}'s Pokemon</h4>
                </div>

                <div class="pokemon-content">

                    <div class="content" id="main-details">

                        <div class="details" id="main">

                            <div class="pokemon_card" data-type1="{{ $traders_pokemon->pokemon->primaryType->type ?? 'None' }}" data-type2="{{ $owned_pokemon_information->pokemon->secondaryType->type ?? 'None' }}">
                                <img src="{{asset($traders_pokemon->pokemon->image)}}" alt="">
                            </div>

                            <div class="type-container">
                                <p class="color" data-type="{{ $traders_pokemon->pokemon->primaryType->type }}">
                                    {{$traders_pokemon->pokemon->primaryType->type}}
                                </p>

                                <p class="color" data-type="{{ $traders_pokemon->pokemon->SecondaryType->type ?? ''}}">
                                    {{$traders_pokemon->pokemon->secondaryType->type ?? ''}}
                                </p>
                            </div>

                        </div>

                        <div class="details" id="sub">

                            <p>{{$traders_pokemon->originality_id}}</p>
                            <p>lvl {{$traders_pokemon->level}}</p>
                            <p>{{$traders_pokemon->pokemon->pokemon_name}}</p>
                            <p>Height: {{$traders_pokemon->pokemon->height}} m</p>
                            <p>Weight: {{$traders_pokemon->pokemon->weight}} kg</p>

                        </div>

                    </div>

                    <div class="content" id="sub-details">

                        <div class="moves-container">

                            <div class="move-header">
                                <h4>Moves</h4>
                            </div>

                            <div class="moves">
                                @foreach ($traders_pokemon_moves as $move)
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
                                @foreach ($traders_pokemon_abilities as $ability)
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
                                <p>{{$traders_pokemon->pokemon->description}}</p>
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
                            {{(int)$traders_pokemon->pokemon->hp + (int)$traders_pokemon->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Attack</div>

                        <div class="stat-bar">
                            <div id="attack-stat" class="stat-score"></div>
                        </div>

                        <span id="attack-score" class="score">
                            {{(int)$traders_pokemon->pokemon->attack + (int)$traders_pokemon->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Defense</div>

                        <div class="stat-bar">
                            <div id="defense-stat" class="stat-score"></div>
                        </div>

                        <span id="defense-score" class="score">
                            {{(int)$traders_pokemon->pokemon->defense + (int)$traders_pokemon->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Speed</div>

                        <div class="stat-bar">
                            <div id="speed-stat" class="stat-score"></div>
                        </div>

                        <span id="speed-score" class="score">
                            {{(int)$traders_pokemon->pokemon->speed + (int)$traders_pokemon->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Special-Attack</div>

                        <div class="stat-bar">
                            <div id="special-attack-stat" class="stat-score"></div>
                        </div>

                        <span id="special-attack-score" class="score">
                            {{(int)$traders_pokemon->pokemon->special_attack + (int)$traders_pokemon->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Special-Defense</div>

                        <div class="stat-bar">
                            <div id="special-defense-stat" class="stat-score"></div>
                        </div>

                        <span id="special-defense-score" class="score">
                            {{(int)$traders_pokemon->pokemon->special_defense + (int)$traders_pokemon->level}}
                        </span>
                    </div>

                </div>
            </div>

        </div>

        <div class="buttons">
            <div class="button">
                <button id="accept_button" type="button">Accept</button>
            </div>

            <div class="button">
                <button id="reject_button" type="button">Reject</button>
            </div>

            <div class="button">
                <a href="{{route('trades.notification')}}">
                    <button type="button">Back</button>
                </a>
            </div>
        </div>

        <!-- Reject Modal -->
        <div class="modal" id="rejectConfirmationModal">
            <div class="modal-content">
                <p>Are you sure that you want to reject {{$traders_pokemon->pokemon->pokemon_name}}?</p>
                <div class="modal-buttons">
                    <form action="{{route('trade.reject')}}" method="POST" id="rejectForm">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="notification_id" value="{{$notification->notification_id}}">
                        <input type="hidden" name="trade_id" value="{{$notification->trade_id}}">

                        <button class="confirm" id="reject_confirmBtn" type="submit">Yes</button>
                    </form>
                    <button class="cancel" id="reject_cancelBtn">No</button>
                </div>
            </div>
        </div>

        <!-- Accept Modal -->
        <div class="modal" id="acceptConfirmationModal">
            <div class="modal-content">
                <p>Are you sure that you want to accept {{$traders_pokemon->pokemon->pokemon_name}}?</p>
                <div class="modal-buttons">
                    <form action="{{route('trade.accept', ['id' => Crypt::encrypt($notification->notification_id)])}}" method="POST" id="acceptForm">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="traders_pokemon" value="{{$notification->tradersPokemon->pokemon_id}}">
                        <input type="hidden" name="owners_pokemon" value="{{$notification->ownersPokemon->pokemon_id}}">
                        <input type="hidden" name="trade_id" value="{{$notification->trade_id}}">
                        <input type="hidden" name="notification_id" value="{{$notification->notification_id}}">

                        <button class="confirm" id="accept_confirmBtn" type="submit">Yes</button>
                    </form>
                    <button class="cancel" id="accept_cancelBtn">No</button>
                </div>
            </div>
        </div>

    </div>

    <script src="{{asset('assets/js/others/statsAnimation.js')}}"></script>
    <script src="{{asset('assets/js/others/rejectModal.js')}}"></script>
    <script src="{{asset('assets/js/others/acceptModal.js')}}"></script>
    <script src="{{asset('assets/js/others/banner.js')}}"></script>

</x-viewPokemon-layout>
