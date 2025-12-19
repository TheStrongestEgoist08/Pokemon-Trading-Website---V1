<x-user.profile.profile-layout>

    @vite([
        'resources/css/contents/setup-pokemon.css'
    ])

    <!-- Other Form Content -->

    <form action="{{route('profile.pokemon.edit.update', ['id' => Crypt::encrypt($specific_pokemon->originality_id)])}}" method="POST">
        @csrf
        @method('PUT')
        <!-- Pokémon Information -->

        <div class="pokemon-details">
            <div class="content">
                <h3>{{ $specific_pokemon->pokemon->pokemon_name }}</h3>
                <input type="hidden" name="pokemon_id" id="pokemon_id" value="{{ $specific_pokemon->pokemon_id }}">
            </div>

            <div class="content">
                <img src="{{asset($specific_pokemon->pokemon->image)}}" alt="{{ $specific_pokemon->pokemon->pokemon_name }}" width="200px" height="250px">
            </div>

            <div class="content">
                <label>OID: {{ $specific_pokemon->originality_id }}</label>
            </div>
        </div>

        <!-- Abilities Dropdowns -->

        <div class="abilities">

            <div class="content">

                <label for="ability_1">Ability 1:</label>

                <select name="ability_1" id="ability_1" class="form-control">
                    <option value="">Select Ability 1</option>
                        @foreach($possible_abilities as $ability)
                            <option value="{{ $ability->ability_id }}" @if($pokemon_abilities->where('ability_no', 1)->pluck('ability_id')->contains($ability->ability_id)) selected @endif>
                                {{ $ability->ability }}
                            </option>
                        @endforeach
                </select>

                <input type="hidden" name="ability_no_1" value="1">

            </div>

            <div class="content">
                <label for="ability_2">Ability 2:</label>

                <select name="ability_2" id="ability_2" class="form-control">
                    <option value="">Select Ability 2</option>
                        @foreach($possible_abilities as $ability)
                            <option value="{{ $ability->ability_id }}" @if($pokemon_abilities->where('ability_no', 2)->pluck('ability_id')->contains($ability->ability_id)) selected @endif>
                                {{ $ability->ability }}
                            </option>
                        @endforeach
                </select>

                <input type="hidden" name="ability_no_2" value="2">
            </div>

            <div class="content">
                <label for="ability_3">Ability 3:</label>

                <select name="ability_3" id="ability_3" class="form-control">
                    <option value="">Select Ability 3</option>
                        @foreach($possible_abilities as $ability)
                            <option value="{{ $ability->ability_id }}" @if($pokemon_abilities->where('ability_no', 3)->pluck('ability_id')->contains($ability->ability_id)) selected @endif>
                                {{ $ability->ability }}
                            </option>
                        @endforeach
                </select>

                <input type="hidden" name="ability_no_3" value="3">
            </div>

            <div class="content">
                <label for="ability_4">Ability 4:</label>

                <select name="ability_4" id="ability_4" class="form-control">
                    <option value="">Select Ability 4</option>
                        @foreach($possible_abilities as $ability)
                            <option value="{{ $ability->ability_id }}" @if($pokemon_abilities->where('ability_no', 4)->pluck('ability_id')->contains($ability->ability_id)) selected @endif>
                                {{ $ability->ability }}
                            </option>
                        @endforeach
                </select>

                <input type="hidden" name="ability_no_4" value="4">
            </div>
        </div>

        <!-- Moves Dropdowns (same concept as abilities) -->

        <div class="moves">

            <div class="content">
                <label for="move_1">Move 1:</label>

                <select name="move_1" id="move_no_1" class="form-control">
                    <option value="">Select Move 1</option>
                        @foreach($possible_moves as $move)
                            <option value="{{ $move->move_id }}" @if($pokemon_moves->where('move_no', 1)->pluck('move_id')->contains($move->move_id)) selected @endif>
                                {{ $move->move }}
                            </option>
                        @endforeach
                </select>

                <input type="hidden" name="move_no_1" value="1">
            </div>

            <div class="content">
                <label for="move_2">Move 2:</label>

                <select name="move_2" id="move_2" class="form-control">
                    <option value="">Select Move 2</option>
                        @foreach($possible_moves as $move)
                            <option value="{{ $move->move_id }}" @if($pokemon_moves->where('move_no', 2)->pluck('move_id')->contains($move->move_id)) selected @endif>
                                {{ $move->move }}
                            </option>
                        @endforeach
                </select>

                <input type="hidden" name="move_no_2" value="2">
            </div>

            <div class="content">
                <label for="move_3">Move 3:</label>

                <select name="move_3" id="move_3" class="form-control">
                    <option value="">Select Move 3</option>
                        @foreach($possible_moves as $move)
                            <option value="{{ $move->move_id }}" @if($pokemon_moves->where('move_no', 3)->pluck('move_id')->contains($move->move_id)) selected @endif>
                                {{ $move->move }}
                            </option>
                        @endforeach
                </select>

                <input type="hidden" name="move_no_3" value="3">
            </div>

            <div class="content">
                <label for="move_4">Move 4:</label>

                <select name="move_4" id="move_4" class="form-control">
                    <option value="">Select Move 4</option>
                        @foreach($possible_moves as $move)
                            <option value="{{ $move->move_id }}" @if($pokemon_moves->where('move_no', 4)->pluck('move_id')->contains($move->move_id)) selected @endif>
                                {{ $move->move }}
                            </option>
                        @endforeach
                </select>

                <input type="hidden" name="move_no_4" value="4">
            </div>

        </div>

        <!-- Buttons -->
        <div class="buttons">
            <div class="button">
                <button type="submit" class="btn btn-primary">Save</button>
            </div>

            <div class="button">
                <a href="{{route('profile.view.pokemon', ['id' => Crypt::encrypt($specific_pokemon->originality_id)])}}">
                    <button type="button" class="btn btn-primary">Cancel</button>
                </a>
            </div>
        </div>

    </form>

    <!-- Other Form Content -->

    <script src="{{asset('assets/js/others/options.js')}}"></script>

</x-user.profile.profile-layout>
