
<!-- View My Trade Details -->
<x-user.pokemon.trade-layout>

    @vite([
        'resources/css/contents/view-trade.css',
        'resources/css/contents/typeColor.css'
    ])

    <div class="container">

        <div class="header">
            <h1>Trade Details</h1>
        </div>

        <div class="content">

            <div class="content-container" id="pokemon-details">

                <div class="header-details">
                    <h4><span>@</span>{{ $trade_information->owner->username}}'s Pokemon</h4>
                </div>

                <div class="pokemon-content">

                    <div class="content" id="main-details">

                        <div class="details" id="main">

                            <div class="image-container" data-type1="{{ $trade_information->owned_pokemon->pokemon->primaryType->type }}" data-type2="{{ $trade_information->owned_pokemon->pokemon->SecondaryType->type ?? ''}}">
                                <img src="{{asset($trade_information->owned_pokemon->pokemon->image)}}" alt="">
                            </div>

                            <div class="type-container">
                                <p class="color" data-type="{{ $trade_information->owned_pokemon->pokemon->primaryType->type }}">
                                    {{$trade_information->owned_pokemon->pokemon->primaryType->type}}
                                </p>

                                <p class="color" data-type="{{ $trade_information->owned_pokemon->pokemon->SecondaryType->type ?? ''}}">
                                    {{$trade_information->owned_pokemon->pokemon->secondaryType->type ?? ''}}
                                </p>
                            </div>

                        </div>

                        <div class="details" id="sub">

                            <p>{{$trade_information->owned_pokemon->originality_id}}</p>
                            <p>lvl {{$trade_information->owned_pokemon->level}}</p>
                            <p>{{$trade_information->owned_pokemon->pokemon->pokemon_name}}</p>
                            <p>Height: {{$trade_information->owned_pokemon->pokemon->height}} m</p>
                            <p>Weight: {{$trade_information->owned_pokemon->pokemon->weight}} kg</p>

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
                                <p>{{$trade_information->owned_pokemon->pokemon->description}}</p>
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
                            {{(int)$trade_information->owned_pokemon->pokemon->hp + (int)$trade_information->owned_pokemon->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Attack</div>

                        <div class="stat-bar">
                            <div id="attack-stat" class="stat-score"></div>
                        </div>

                        <span id="attack-score" class="score">
                            {{(int)$trade_information->owned_pokemon->pokemon->attack + (int)$trade_information->owned_pokemon->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Defense</div>

                        <div class="stat-bar">
                            <div id="defense-stat" class="stat-score"></div>
                        </div>

                        <span id="defense-score" class="score">
                            {{(int)$trade_information->owned_pokemon->pokemon->defense + (int)$trade_information->owned_pokemon->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Speed</div>

                        <div class="stat-bar">
                            <div id="speed-stat" class="stat-score"></div>
                        </div>

                        <span id="speed-score" class="score">
                            {{(int)$trade_information->owned_pokemon->pokemon->speed + (int)$trade_information->owned_pokemon->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Special-Attack</div>

                        <div class="stat-bar">
                            <div id="special-attack-stat" class="stat-score"></div>
                        </div>

                        <span id="special-attack-score" class="score">
                            {{(int)$trade_information->owned_pokemon->pokemon->special_attack + (int)$trade_information->owned_pokemon->level}}
                        </span>
                    </div>

                    <div class="stat">
                        <div class="stat-name">Special-Defense</div>

                        <div class="stat-bar">
                            <div id="special-defense-stat" class="stat-score"></div>
                        </div>

                        <span id="special-defense-score" class="score">
                            {{(int)$trade_information->owned_pokemon->pokemon->special_defense + (int)$trade_information->owned_pokemon->level}}
                        </span>
                    </div>

                </div>
            </div>

            <div class="content-container" id="requested-pokemon">

                <div class="request-header">
                    <h4><span>@</span>Requested Pokemon</h4>
                </div>

                <div class="request-content">

                    <div class="details" id="main_details">

                        <div class="image-container" data-type1="{{ $trade_information->requested_pokemon->primaryType->type }}" data-type2="{{ $trade_information->requested_pokemon->SecondaryType->type ?? ''}}">
                            <img src="{{asset($trade_information->requested_pokemon->image)}}" alt="">
                        </div>

                        <div class="type-container" >
                            <p class="color" data-type="{{$trade_information->requested_pokemon->primaryType->type}}">
                                {{$trade_information->requested_pokemon->primaryType->type}}
                            </p>
                            <p class="color" data-type="{{$trade_information->requested_pokemon->secondaryType->type ?? ''}}">
                                {{$trade_information->requested_pokemon->secondaryType->type ?? ''}}
                            </p>
                        </div>

                    </div>


                    <div class="details" id="sub_details">
                        <p>No. {{$trade_information->requested_pokemon->pokemon_id}}</p>
                        <p>{{$trade_information->requested_pokemon->pokemon_name}}</p>
                        <p>lvl {{$trade_information->level_requirement}}</p>
                        <p>Height: {{$trade_information->requested_pokemon->height}} m</p>
                        <p>Weight: {{$trade_information->requested_pokemon->weight}} kg</p>
                        <p>{{$trade_information->requested_pokemon->description}}</p>
                    </div>

                </div>
            </div>
        </div>

        <div class="buttons">
            <div class="button">
                <form action="{{ route('myTrade.cancel') }}" id="cancelForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="trade_id" value="{{ $trade_information->trade_id }}">
                    <button type="submit">Cancel Request</button>
                </form>
            </div>

            <div class="button">
                <a href="{{route('trades.myTrades')}}">
                    <button>Back</button>
                </a>
            </div>
        </div>

        <script src="{{asset('assets/js/others/statsAnimation.js')}}"></script>
</x-trade-layout>
