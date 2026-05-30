<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    use HasFactory;

    // This is the "White-list" that allows the controller to save data
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'location',
        'phone',
        'website',
        'description',
        'opening_hours',
        'instagram',
        'tiktok',
        'branches',
        'logo',
        'is_active',
    ];
    /**
     * Get the user that owns the restaurant.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function categories()
    {
        return $this->hasMany(Category::class);
    }
    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
    public function qrScans()
    {
        return $this->hasMany(QrScan::class);
    }
}
