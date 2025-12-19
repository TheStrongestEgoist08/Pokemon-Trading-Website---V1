<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PossibleMove extends Model
{
    protected $primaryKey = 'move_id';

    protected $table = 'possible_moves';

    protected $fillable = [
        'move_id',
        'type_id',
        'move',
    ];

    public function type()
    {
        return $this->belongsTo(Type::class, 'type_id', 'type_id');
    }
}
