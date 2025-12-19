<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    protected $primaryKey = 'type_id';

    protected $table = 'types';

    protected $fillable = [
        'type_id',
        'type',
    ];
}
