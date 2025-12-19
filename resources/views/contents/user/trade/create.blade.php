<x-user.pokemon.trade-layout>

    @vite([
        'resources/css/contents/create.css'
    ])

    <form action="{{route('trade.create.request')}}" method="GET">
        @csrf
        @method('GET')
        <div class="container">

            <!-- header -->
            <div class="header">
                <h1>Select your Pokémon</h1>
            </div>

            <!-- Content -->
            <div class="content-container">
                @if($ownedPokemons->isEmpty())
                    <div class="no-pokemon-message">
                        <p>You don't have any Pokémon to trade. Please go back and try again later.</p>
                        <div class="buttons">
                            <a href="{{ route('trades') }}">
                                <button type="button">Go Back</button>
                            </a>
                        </div>
                    </div>
                @else
                    @foreach($ownedPokemons as $pokemon)
                        <div class="pokemon_card">
                            <input type="radio" name="pokemon_offered" id="pokemon_{{ $pokemon->originality_id }}" value="{{ $pokemon->originality_id }}" required>
                            <label for="pokemon_{{ $pokemon->originality_id }}">
                                <div class="card-content">
                                    <div class="pokemon-image">
                                        <img src="{{asset($pokemon->pokemon->image)}}" alt="{{ $pokemon->pokemon->pokemon_name }}" width="150px" height="200px">
                                    </div>
                                    <div class="pokemon-details">
                                        <h3>{{ $pokemon->pokemon->pokemon_name }}</h3>
                                        <p>Level: {{ $pokemon->level }}</p>
                                        <p>ID: {{ $pokemon->originality_id }}</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    @endforeach
                @endif
            </div>

            <!-- Buttons -->
            @if(!$ownedPokemons->isEmpty())
                <div class="buttons">
                    <div class="button">
                        <button type="submit">Create</button>
                    </div>

                    <div class="button">
                        <a href="{{ route('trades') }}">
                            <button type="button">Cancel</button>
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </form>
</x-user.pokemon.trade-layout>
