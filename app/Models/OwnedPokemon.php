<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OwnedPokemon extends Model
{
    use HasFactory;

    // Specify the table name (if it's not plural of the model name by convention)
    protected $table = 'owned_pokemon';

    // Specify the primary key if it's not 'id'
    protected $primaryKey = 'originality_id';

    // Ensure the key is not auto-incrementing
    public $incrementing = false;

    // Specify the data type of the primary key
    protected $keyType = 'string';

    // Disable timestamps if your table doesn't use created_at/updated_at
    public $timestamps = false;

    // Mass assignable attributes
    protected $fillable = [
        'originality_id',
        'pokemon_id',
        'level',
        'owner_id',
    ];

    /**
     * Get the user (owner) who owns the Pokémon.
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the Pokémon details for this ownership.
     */
    public function pokemon()
    {
        return $this->belongsTo(Pokemon::class, 'pokemon_id');
    }

    public function tradeRequests()
    {
        return $this->hasMany(TradeRequest::class, 'owned_pokemon_id', 'originality_id');
    }

    public function tradeNotifications() {
        return $this->hasMany(TradeNotification::class, 'traders_pokemon_id', 'originality_id');
    }

    public function abilities()
    {
        return $this->hasMany(PokemonAbility::class, 'originality_id', 'originality_id');
    }

    public function moves()
    {
        return $this->hasMany(PokemonMove::class, 'originality_id', 'originality_id');
    }
}
