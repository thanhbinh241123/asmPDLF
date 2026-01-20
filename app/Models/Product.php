<?php

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'price', 'status'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

