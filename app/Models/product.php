<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\brand;
class product extends Model
{
    protected $fillable = [ "name" , "price" , "category_id" , "brand_id" , "stock" , "description" , "image" ];

    function category(){
        return $this->belongsTo(Category::class);
    }
    function brand(){
        return $this->belongsTo(brand::class);
    }

}
