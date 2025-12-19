<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TradeHistory extends Model
{
    protected $table = "trade_history";
    protected $primaryKey = "trade_no";
    public $timestamps = false;

    protected $fillable = [
        'trade_id',
        'trainer_id',
        'pokemon_to_be_trade_id',
        'exchange_pokemon_id',
        'trader_id',
        'date_traded',
    ];

    public function trainer() {
        return $this->belongsTo(User::class, 'trainer_id', 'user_id');
    }

    public function trader() {
        return $this->belongsTo(User::class, 'trader_id', 'user_id');
    }

    public function trainers_pokemon() {
        return $this->belongsTo(OwnedPokemon::class, 'pokemon_to_be_trade_id', 'originality_id');
    }

    public function traders_pokemon() {
        return $this->belongsTo(OwnedPokemon::class, 'exchange_pokemon_id', 'originality_id');
    }
}
