<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TradeRequest extends Model
{
    protected $table = "trade_request";

    protected $primaryKey = "trade_id";

    protected $fillable = [
        'owner_id',
        'owned_pokemon_id',
        'requested_pokemon_id',
        'level_requirement',
        'status',
        'description',
    ];

    public function owner() {
        return $this->belongsTo(User::class, 'owner_id', 'user_id');
    }

    public function owned_pokemon()
    {
        return $this->belongsTo(OwnedPokemon::class, 'owned_pokemon_id', 'originality_id');
    }

    public function requested_pokemon()
    {
        return $this->belongsTo(Pokemon::class, 'requested_pokemon_id', 'pokemon_id');
    }
}
