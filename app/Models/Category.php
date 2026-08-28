<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Category extends Model
{
    //
    protected $fillable = ['name'];

    //banyak product hanya dimiliki oleh 1 kategori

    public function products()
    {
    return $this->hasMany(Product::class);
    }
}
