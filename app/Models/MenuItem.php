<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'restaurant_id',
        'category_id',
        'name',
        'slug',
        'price',
        'ingredients',
        'video_link',
        'is_available',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(MenuItemImage::class);
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}
