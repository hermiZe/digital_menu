<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RestaurantController extends Controller
{
    public function index()
    {
        $restaurant = Auth::user()->restaurant;

        return view('owner.restaurant.index', compact('restaurant'));
    }

    public function create()
    {
        return view('owner.restaurant.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $logoPath = null;

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('restaurants', 'public');
        }

        Restaurant::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'location' => $request->location,
            'description' => $request->description,
            'logo' => $logoPath,
        ]);
        return redirect()->route('owner.restaurant.index')->with('success', 'Restaurant created successfully!');
    }
    public function edit()
    {
        $restaurant = Auth::user()->restaurant;

        return view('owner.restaurant.edit', compact('restaurant'));
    }


    public function update(Request $request)
    {
        $restaurant = auth::user()->restaurant;

        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle logo update
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('restaurants', 'public');
            $restaurant->logo = $logoPath;
        }

        $restaurant->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'location' => $request->location,
            'description' => $request->description,
            'logo' => $restaurant->logo,
        ]);

        return redirect()->route('owner.restaurant.index')
            ->with('success', 'Restaurant updated successfully!');
    }
    public function show(string $slug)
    {
        $restaurant = Restaurant::where('slug', $slug)
            ->with([
                'categories.menuItems.images'
            ])
            ->firstOrFail();

        return view('public.menu', compact('restaurant'));
    }
}
