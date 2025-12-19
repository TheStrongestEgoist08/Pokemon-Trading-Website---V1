<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TradeNotification extends Model
{
    protected $table = 'trade_notification';

    protected $primaryKey = 'notification_id';

    public $timestamps = false;

    protected $fillable = [
        'trade_id',
        'owner_id',
        'pokemon_to_be_traded_id',
        'traider_id',
        'traders_pokemon_id',
        'description',
        'transaction_status',
        'read',
        'date',
        'time',
    ];

    public function trade() {
        return $this->belongsTo(TradeRequest::class, 'trade_id', 'trade_id');
    }

    public function owner() {
        return $this->belongsTo(User::class, 'owner_id', 'user_id');
    }

    public function ownersPokemon() {
        return $this->belongsTo(OwnedPokemon::class, 'pokemon_to_be_traded_id', 'originality_id');
    }

    public function trader() {
        return $this->belongsTo(User::class, 'traider_id', 'user_id');
    }

    public function tradersPokemon() {
        return $this->belongsTo(OwnedPokemon::class, 'traders_pokemon_id', 'originality_id');
    }
}
