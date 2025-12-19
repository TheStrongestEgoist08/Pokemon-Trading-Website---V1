<?php
namespace App\Http\Controllers\user;
use App\Http\Controllers\Controller;

use App\Models\PossibleMove;
use App\Models\PossibleAbility;
use Illuminate\Http\Request;
use App\Models\Pokemon;
use App\Models\Type;

class PokemonController extends Controller
{
    private function applyFilters($query, $generation_id, $type_id) {

        $query->where('generation_id', $generation_id);

        if ($type_id > 0) {
            $query->where(function($q) use ($type_id) {
                $q->where('type_1', $type_id)
                  ->orWhere('type_2', $type_id);
            });
        }

        return $query;
    }

    private function getPokemonData($generation_id, $type_id, $searchType = null, $searchValue = null) {
        $query = Pokemon::with('primaryType', 'secondaryType');

        $query = $this->applyFilters($query, $generation_id, $type_id);

        if ($searchType !== null && $searchValue !== null) {
            if ($searchType === 'id') {
                $query->where('pokemon_id', (int)$searchValue);
            } elseif ($searchType === 'name') {
                $query->where('pokemon_name', 'LIKE', '%' . $searchValue . '%');
            }
        }

        return $query->get();
    }

    public function retrieve_pokemon(Request $request) {
        $generation_id = $request->input('generation_id', 1);

        $type_id = $request->input('type_id', 0);

        $pokemon = $this->getPokemonData($generation_id, $type_id);

        $possible_abilities = PossibleAbility::all();
        $possible_moves = PossibleMove::all();
        $types = Type::all();

        # dd($possible_abilities, $possible_moves);

        return view('contents.user.pokedex', [
            'pokemon' => $pokemon,
            'generation_id' => $generation_id,
            'type_id' => $type_id,
            'possible_abilities' => $possible_abilities,
            'possible_moves' => $possible_moves,
            'types' => $types,
        ]);
    }

    public function search(Request $request) {
        $searchValue = $request->input('search_value');

        $searchType = $request->input('search_type');

        $generation_id = $request->input('generation_id', 1);

        $type_id = $request->input('type_id', 0);

        $pokemon = $this->getPokemonData($generation_id, $type_id, $searchType, $searchValue);

        $possible_abilities = PossibleAbility::all();
        $possible_moves = PossibleMove::all();
        $types = Type::all();

        return view('contents.user.pokedex', [
            'pokemon' => $pokemon,
            'generation_id' => $generation_id,
            'type_id' => $type_id,
            'possible_abilities' => $possible_abilities,
            'possible_moves' => $possible_moves,
            'types' => $types,
        ]);
    }
}
