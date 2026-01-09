<?php

namespace App\Models;
use App\Models\Category;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table="product";
    protected $fillable=['name','description','pdDate','type','picture','price','CatID'];

    function category(){
        return $this->hasOne(Category::class,'id','CatID');
        
    }

    

}

