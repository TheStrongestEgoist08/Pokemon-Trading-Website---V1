<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PokemonMove extends Model
{
    use HasFactory;

    protected $table = 'pokemon_moves';
    public $timestamps = false;

    protected $fillable = [
        'originality_id',
        'move_no',
        'move_id',
    ];

    public function ownedPokemon() {
        return $this->belongsTo(OwnedPokemon::class, 'originality_id', 'originality_id');
    }

    public function possibleMove() {
        return $this->belongsTo(PossibleMove::class, 'move_id', 'move_id');
    }
}
