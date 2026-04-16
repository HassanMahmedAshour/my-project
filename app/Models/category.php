<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    function codings(){
        return $this->hasMany(product::class);
    }
}
