<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class OwnerHistory extends Model
{
    use Notifiable;

    protected $table = "owner_history";
    public $timestamps = false;

    protected $fillable = [
        'originality_id',
        'owner_no',
        'owner_id',
        'date_owned',
    ];

    public function ownedPokemon()
    {
        return $this->belongsTo(OwnedPokemon::class, 'originality_id', 'originality_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'owner_id', 'user_id');
    }
}
