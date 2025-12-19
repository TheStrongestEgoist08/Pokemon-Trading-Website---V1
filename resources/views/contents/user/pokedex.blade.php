<x-user.home.landingPage-layout>

    @vite([
        'resources/css/contents/pokedex.css',
        'resources/css/contents/typeColor.css'
    ])

    <div class="header">
        <h1>Generation {{$generation_id}}</h1>
        <hr>
    </div>

    <nav class="gen_navigation">

        <ul>
            @for ($i = 1; $i <= 9; $i++)
                <li><a href="{{route('pokedex', ['generation_id' => $i])}}">Generation {{$i}}</a></li>
            @endfor
        </ul>

    </nav>

    <nav class="search_or_filter">

        <div class="pokemon_search">

            <form action="{{ route('pokedex.search') }}" method="GET" id="searchForm">
                @csrf

                <label for="search_value">Search Pokemon:</label>

                <input type="text" name="search_value" id="search_value" required>

                <label>
                    <input type="radio" name="search_type" value="id" checked> ID
                </label>

                <label>
                    <input type="radio" name="search_type" value="name"> Name
                </label>

                <button type="submit">Search</button>

                <input type="hidden" name="generation_id" value="{{ $generation_id }}">

            </form>
        </div>

        <form action="{{ route('pokedex') }}" method="GET">
            @csrf

            <button type="submit">Show all</button>

            <input type="hidden" name="generation_id" value="{{ $generation_id }}">

        </form>

        <form action="{{ route('pokedex') }}" method="GET">
            @csrf

            <div class="pokemon_filter">

                <label for="filter_pokemon">Filter By Type:</label>

                <select name="type_id" id="filter_pokemon" onchange="this.form.submit()">
                    <option value="0" {{ $type_id == 0 ? 'selected' : '' }}>All Types</option>
                    @foreach ($types as $type)
                        <option value="{{$type->type_id}}" {{ $type_id == $type->type_id ? 'selected' : '' }}>{{ $type->type }}</option>
                    @endforeach
                </select>

            </div>

            <input type="hidden" name="generation_id" value="{{ $generation_id }}">

        </form>

    </nav>

    <div class="body">

        @if($pokemon->isEmpty())

            <div class="message_container">
                <p>No Pokémon found for Generation {{ $generation_id }}.</p>
            </div>

        @else

            <div class="card_container" data-name="{{$pokemon}}">

                <div class="moves-container" style="display: none">
                    @foreach ($possible_moves as $move)
                        <div class="move" data-moves= {{ $move->move }} data-type="{{ $move->type->type }}"></div>
                    @endforeach
                </div>

                <div class="abilities-container"  style="display: none">
                    @foreach ($possible_abilities as $ability)
                        <div class="ability" data-abilities="{{ $ability->ability }}" data-type="{{ $ability->type->type }}"></div>
                    @endforeach
                </div>


                @foreach ($pokemon as $poke)

                    <div class="pokemon_card"
                        data-pokemon="{{$poke}}"
                        data-type1="{{ $poke->primaryType->type ?? 'None' }}"
                        data-type2="{{ $poke->secondaryType->type ?? 'None' }}"
                        data-height="{{$poke->height}}"
                        data-weight="{{$poke->weight}}"
                        data-hp="{{ $poke->hp }}"
                        data-attack="{{ $poke->attack }}"
                        data-defense="{{ $poke->defense }}"
                        data-speed="{{ $poke->speed }}"
                        data-special-attack="{{ $poke->special_attack }}"
                        data-special-defense="{{ $poke->special_defense }}"
                        data-evolution-line={{ $poke->evolution_line }}
                    >
                        <div class="image_container">
                            <img src="{{asset($poke->image)}}" alt="{{$poke->pokemon_name}}" title="{{$poke->description}}"width="150px" height="150px" loading='lazy'>
                        </div>

                        <div class="details" title="Evolution-Line {{$poke->evolution_line}}">
                            <p>{{$poke->pokemon_name}}</p>
                            <p>No.{{$poke->pokemon_id}}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pokemon Modal -->

            <div id="pokemon_modal" class="pokemon-modal" style="display: none;">
                <div class="pokemon-modal-content">
                    <span class="pokemon-close">&times;</span>

                    <div class="pokemon-modal-body">
                        <div class="information">
                            <img id="pokemon-modal-image" src="" alt="" width="200px" height="200px">
                            <h2 id="pokemon-modal-name"></h2>
                            <p id="pokemon-modal-number"></p>
                            <p id="pokemon-modal-description"></p>
                            <p id="pokemon-modal-height"></p>
                            <p id="pokemon-modal-weight"></p>
                            <p><strong>Types:</strong> <span id="pokemon-modal-type1"></span> <span id="pokemon-modal-type2" style="display: none"></p>
                        </div>

                        <div class="stats">
                            <div class="stat-header">
                                <h4>Pokemon Stats:</h4>
                            </div>

                            <div class="stat-body">
                                <div class="stat">
                                    <div class="stat-name">HP</div>

                                    <div class="stat-bar">
                                        <div id="hp-stat" class="stat-score"></div>
                                    </div>

                                    <span id="hp-score" class="score"></span>
                                </div>

                                <div class="stat">
                                    <div class="stat-name">Attack</div>

                                    <div class="stat-bar">
                                        <div id="attack-stat" class="stat-score"></div>
                                    </div>

                                    <span id="attack-score" class="score"></span>
                                </div>

                                <div class="stat">
                                    <div class="stat-name">Defense</div>

                                    <div class="stat-bar">
                                        <div id="defense-stat" class="stat-score"></div>
                                    </div>

                                    <span id="defense-score" class="score"></span>
                                </div>

                                <div class="stat">
                                    <div class="stat-name">Speed</div>

                                    <div class="stat-bar">
                                        <div id="speed-stat" class="stat-score"></div>
                                    </div>

                                    <span id="speed-score" class="score"></span>
                                </div>

                                <div class="stat">
                                    <div class="stat-name">Special-Attack</div>

                                    <div class="stat-bar">
                                        <div id="special-attack-stat" class="stat-score"></div>
                                    </div>

                                    <span id="special-attack-score" class="score"></span>
                                </div>

                                <div class="stat">
                                    <div class="stat-name">Special-Defense</div>

                                    <div class="stat-bar">
                                        <div id="special-defense-stat"class="stat-score"></div>
                                    </div>

                                    <span id="special-defense-score" class="score"></span>
                                </div>
                            </div>
                        </div>

                        <div class="evolution">
                            <div class="evolution-header">
                                <h4>Evolution Line</h4>
                            </div>

                            <div class="evolution-container" id="pokemon-evolution-line">
                                <img src="" alt="" width="150px" height="150px">
                                <p></p>
                            </div>
                        </div>

                        <div class="possible-moves">
                            <div class="moves-header">
                                <h4>Learnable Moves</h4>
                            </div>

                            <br>

                            <div class="moves"></div>
                        </div>

                        <div class="possible-abilities">
                            <div class="abilities-header">
                                <h4>Possible Abilities</h4>
                            </div>

                            <br>

                            <div class="abilities"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script src="{{asset('assets/js/components/card.js')}}"></script>
    <script src="{{asset('assets/js/others/card_color.js')}}"></script>
</x-home-layout>
