<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public function productType()
    {
        return $this->belongsTo('App\Models\ProductType','product_type_id','id');

    }
    protected $fillable = ['artist', 'title', 'price','product_type_id'];
}
