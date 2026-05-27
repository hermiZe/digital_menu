<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user       = Auth::user();
        $restaurant = $user->restaurant;

        return view('owner.dashboard', [
            'restaurant'        => $restaurant,
            'hasRestaurant'     => (bool) $restaurant,

            'categoriesCount'   => $restaurant
                ? $restaurant->categories()->count()
                : 0,

            'menuItemsCount'    => $restaurant
                ? $restaurant->menuItems()->count()
                : 0,

            'availableItemsCount' => $restaurant
                ? $restaurant->menuItems()->where('is_available', true)->count()
                : 0,

            'recentMenuItems'   => $restaurant
                ? $restaurant->menuItems()
                ->with('category')
                ->latest()
                ->take(5)
                ->get()
                : collect(),

            'recentCategories'  => $restaurant
                ? $restaurant->categories()
                ->withCount('menuItems')
                ->latest()
                ->take(5)
                ->get()
                : collect(),
        ]);
    }
}
