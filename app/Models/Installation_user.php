<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Installation_user extends Pivot
{
    protected $table = 'installation_user';

    protected $fillable = [
        'user_id',
        'installation_id',
        // any extra pivot fields
    ];
}


