<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $restaurant = Restaurant::where('user_id', $user->id)->first();

        return view('owner.dashboard', [
            'restaurant' => $restaurant,

            'categoriesCount' => $restaurant
                ? $restaurant->categories()->count()
                : 0,

            'menuItemsCount' => $restaurant
                ? $restaurant->menuItems()->count()
                : 0,

            'hasRestaurant' => $restaurant ? true : false,
        ]);
    }
}
