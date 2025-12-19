<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pokemon extends Model
{
    protected $table = "pokemon";

    protected $primaryKey = 'pokemon_id';

    protected $fillable = [
        'pokemon_id',
        'generation_id',
        'pokemon_name',
        'height',
        'weight',
        'evolution_requirement',
        'hp',
        'attack',
        'defense',
        'speed',
        'special_attack',
        'special_defense',
        'evolution_line',
        'description',
        'image',
    ];

    public function ownedBy(){
        return $this->hasMany(OwnedPokemon::class, 'pokemon_id');
    }

    public function primaryType() {
        return $this->belongsTo(Type::class, 'type_1');
    }

    public function secondaryType() {
        return $this->belongsTo(Type::class, 'type_2');
    }
}
