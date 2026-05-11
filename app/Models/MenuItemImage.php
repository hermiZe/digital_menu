<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItemImage extends Model
{

    protected $fillable = ['menu_item_id', 'image_path'];

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}
