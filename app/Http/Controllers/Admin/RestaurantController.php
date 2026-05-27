<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;

class RestaurantController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::with('user')
            ->withCount('menuItems', 'categories')
            ->latest()
            ->get();

        return view('admin.restaurants.index', compact('restaurants'));
    }

    public function toggleStatus(int $id)
    {
        $restaurant = Restaurant::findOrFail($id);

        $restaurant->update([
            'is_active' => !$restaurant->is_active
        ]);

        $status = $restaurant->is_active ? 'activated' : 'deactivated';

        return redirect()->route('admin.restaurants.index')
            ->with('success', "\"{$restaurant->name}\" has been {$status}.");
    }
}
