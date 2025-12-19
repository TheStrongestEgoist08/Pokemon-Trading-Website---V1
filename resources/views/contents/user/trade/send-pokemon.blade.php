
<!-- Send Pokemon Page -->
<x-user.pokemon.trade-layout>

    @vite([
        'resources/css/contents/send-pokemon.css',
        'resources/css/contents/banner.css',
    ])

    <form action="{{route('trade.pokemon.send', ['id' => Crypt::encrypt($trade_information->trade_id)])}}" method="POST">
        @csrf

        <div class="container">

            <div class="header">
                <h1>Send your pokemon</h1>
            </div>

            <div class="content-container">

                <div class="card-container">

                    @if($your_pokemons->isEmpty())

                        <div class="no-pokemon-message">

                            <p>You don't have any Pokémon to trade. Please go back and try again later.</p>

                            <div class="buttons">
                                <a href="{{ route('trades') }}">
                                    <button type="button">Go Back</button>
                                </a>
                            </div>

                        </div>

                    @else
                        @foreach($your_pokemons as $pokemon)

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

                <div class="inner-container">
                    <div class="inputs">
                        <label for="description">Description:</label>
                        <textarea name="description" id="description" cols="30" rows="10" placeholder="Enter short description" required></textarea>
                    </div>
                </div>
            </div>

            <div class="buttons">

                <div class="button">
                    <a href="">
                        <button type="submit">Send</button>
                    </a>
                </div>

                <div class="button">
                    <a href="{{ route('trade.details', ['id' => Crypt::encrypt($trade_information->trade_id)]) }}">
                        <button type="button">Back</button>
                    </a>
                </div>

            </div>

        </div>
    </form>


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

</x-user.pokemon.trade-layout>
