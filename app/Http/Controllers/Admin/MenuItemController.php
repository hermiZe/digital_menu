<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $restaurants = Restaurant::orderBy('name')->get();

        $query = MenuItem::with('restaurant', 'category', 'images')
            ->latest();

        if ($request->filled('restaurant_id')) {
            $query->where('restaurant_id', $request->restaurant_id);
        }

        $menuItems = $query->get();

        return view('admin.menuitems.index', compact(
            'menuItems',
            'restaurants'
        ));
    }
}
