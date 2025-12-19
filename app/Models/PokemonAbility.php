<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PokemonAbility extends Model
{
    use HasFactory;

    protected $table = 'pokemon_abilities';
    public $timestamps = false;

    protected $fillable = [
        'originality_id',
        'ability_no',
        'ability_id',
    ];

    public function ownedPokemon() {
        return $this->belongsTo(OwnedPokemon::class, 'originality_id', 'originality_id');
    }

    public function possibleAbility() {
        return $this->belongsTo(PossibleAbility::class, 'ability_id', 'ability_id');
    }
}
