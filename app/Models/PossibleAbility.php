<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PossibleAbility extends Model
{
    protected $primaryKey = 'ability_id';

    protected $table = 'possible_abilities';

    protected $fillable = [
        'ability_id',
        'type_id',
        'ability',
    ];

    public function type()
    {
        return $this->belongsTo(Type::class, 'type_id', 'type_id');
    }
}
