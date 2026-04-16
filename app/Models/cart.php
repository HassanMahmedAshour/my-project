<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cart extends Model
{
    public function items(){
        return $this->hasMany(CartItem::class);
    }
}
