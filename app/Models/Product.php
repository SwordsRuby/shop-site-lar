<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'image',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(Image::class);
    }

    public function scopeInPriceRange($query, $min, $max)
    {
        return $query->when($min, function ($query, $min) {
            return $query->where('price', '>=', $min);
        })->when($max, function ($query, $max) {
            return $query->where('price', '<=', $max);
        });
    }

    public function scopeSearch($query, $search)
    {
        return $query->when($search, function ($query, $search) {
            return $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%$search%")
                    ->orWhere('description', 'LIKE', "%$search%");
            });
        });
    }

    public function scopeWhereCategory($query, $category_title)
    {
        return $query->when($category_title, function ($query, $category_title) {
            return $query->whereRelation(
                'category',
                'title',
                '=',
                $category_title,
            );
        });
    }
}
