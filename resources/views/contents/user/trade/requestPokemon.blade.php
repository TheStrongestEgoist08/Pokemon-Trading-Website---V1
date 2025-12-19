
<x-user.pokemon.trade-layout>

    @vite([
        'resources/css/contents/request-pokemon.css',
        'resources/css/contents/typeColor.css'
    ])

    <form action="{{route('trade.create.request.pokemon')}}" method="POST" class="pokemon-form">
        @csrf
        <div class="box" id="box1">
            <!-- Header Section -->
            <div class="header">
                <h1>Select Your Prefered Pokémon</h1>
            </div>

            <!-- Pokémon Cards Container -->
            <div class="container">

                @if ($pokemons->isNotEmpty())
                    @foreach($pokemons as $pokemon)
                        <div class="pokemon_card" data-type1="{{ $pokemon->primaryType->type ?? 'None' }} "data-type2="{{ $pokemon->secondaryType->type ?? 'None' }}">
                            <label class="pokemon-label">
                                <input type="radio" name="selected_pokemon" value="{{ $pokemon->pokemon_id }}" required>
                                <img class="pokemon-image" src="{{ asset($pokemon->image) }}" alt="{{ $pokemon->pokemon_name }}" width="200px" height="250px">
                                <p class="pokemon-name">{{ $pokemon->pokemon_name }}</p>
                                <p class="pokemon-id">No. {{$pokemon->pokemon_id}}</p>
                            </label>
                        </div>
                    @endforeach
                @else
                    <div class="message_container">
                        <p>No available pokemons here</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="box" id="box2">
            <div class="input-container">
                <div class="inputfields" id="input1">
                    <label for="level_requirement">Level Requirement:</label>
                    <input type="number" name="level_requirement" id="level_requirement" placeholder="1 - 100" min="1" max="100" required>
                </div>
                <div class="inputfields" id="input2">
                    <label for="description">Description:</label>
                    <textarea name="description" id="description" cols="30" rows="10" placeholder="Enter a short description for the trade" required></textarea>
                </div>

                <input type="hidden" name="owned_pokemon_id" value="{{$owned_pokemon->originality_id}}" required>
            </div>

            <!-- Buttons -->
            <div class="buttons">
                <div class="button">
                    <button type="submit" class="submit-button">Submit</button>
                </div>
                <div class="button">
                    <a href="{{route('trades.create')}}">
                        <button type="button">Cancel</button>
                    </a>
                </div>
            </div>
        </div>
    </form>

    <script src="{{asset('assets/js/others/card_color.js')}}"></script>
</x-user.pokemon.trade-layout>
