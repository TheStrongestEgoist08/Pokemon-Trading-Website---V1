<x-user.profile.profile-layout>

    @vite([
        'resources/css/contents/add-pokemon.css',
        'resources/css/contents/pagination.css',
        'resources/css/contents/typeColor.css'
    ])

    <form action="{{ route('profile.pokemon.add.new', ['id' => 'selected_pokemon']) }}" method="GET" class="pokemon-form">
        @csrf
        @method('GET')
        <!-- Header Section -->
        <div class="header">
            <h1>Select Your Pokémon</h1>
        </div>

        <!-- Pagination Controls -->
        <div class="pagination-container">
            {{ $pokemons->links('vendor.pagination.custom') }}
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

        <!-- Buttons -->
        <div class="buttons">
            <div class="button">
                <button type="submit" class="submit-button">Proceed</button>
            </div>

            <div class="button">
                <a href="{{route('profile')}}">
                    <button type="button">Cancel</button>
                </a>
            </div>
        </div>

    </form>

    <script src="{{asset('assets/js/others/card_color.js')}}"></script>

</x-user.profile.profile-layout>
