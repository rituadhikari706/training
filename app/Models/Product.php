<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
     protected $table = "products";
     protected $fillable = [
        'category_id',
        'sub_category_id',
        'title',
        'price',
        'thumbnail',
    ];

    public function category(){
        return $this->belongsTo(Category::class,'category_id');
    }
    public function subCategory(){
        return $this->belongsTo(SubCategory::class,'sub_category_id');
    }
}
