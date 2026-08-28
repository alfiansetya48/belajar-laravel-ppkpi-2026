<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Category;

class Product extends Model
{
    //
    use HasFactory;
    protected $fillable = ['category_id', 'name', 'price', 'description'];

    //banyak product memiliki satu buah kategori
    //belongsTo
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
