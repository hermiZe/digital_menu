<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\QrScan;

class RestaurantController extends Controller
{
    public function index()
    {
        $restaurant = Auth::user()->restaurant;

        return view('owner.restaurant.index', compact('restaurant'));
    }

    public function create()
    {
        // If owner already has a restaurant, redirect away
        if (Auth::user()->restaurant) {
            return redirect()->route('owner.restaurant.index')
                ->with('info', 'You already have a restaurant. You can edit it below.');
        }

        return view('owner.restaurant.create');
    }

    public function store(Request $request)
    {
        // If owner already has a restaurant, block the request
        if (Auth::user()->restaurant) {
            return redirect()->route('owner.restaurant.index')
                ->with('info', 'You already have a restaurant.');
        }

        $request->validate([
            'name'        => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $logoPath = null;

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('restaurants', 'public');
        }

        Restaurant::create([
            'user_id'       => Auth::id(),
            'name'          => $request->name,
            'slug'          => Str::slug($request->name),
            'location'      => $request->location,
            'phone'         => $request->phone,
            'website'       => $request->website,
            'description'   => $request->description,
            'opening_hours' => $request->opening_hours,
            'instagram'     => $request->instagram,
            'tiktok'        => $request->tiktok,
            'branches'      => $request->branches,
            'logo'          => $logoPath,
        ]);

        return redirect()->route('owner.restaurant.index')
            ->with('success', 'Restaurant created successfully!');
    }

    public function edit()
    {
        $restaurant = Auth::user()->restaurant;

        // If no restaurant yet, redirect to create
        if (!$restaurant) {
            return redirect()->route('owner.restaurant.create')
                ->with('info', 'Please create your restaurant first.');
        }

        return view('owner.restaurant.edit', compact('restaurant'));
    }

    public function update(Request $request)
    {
        $restaurant = Auth::user()->restaurant;

        if (!$restaurant) {
            return redirect()->route('owner.restaurant.create');
        }

        $request->validate([
            'name'        => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // If a new logo is uploaded, delete the old one first
        if ($request->hasFile('logo')) {
            if ($restaurant->logo) {
                Storage::disk('public')->delete($restaurant->logo);
            }
            $restaurant->logo = $request->file('logo')
                ->store('restaurants', 'public');
        }

        $restaurant->update([
            'name'          => $request->name,
            'slug'          => Str::slug($request->name),
            'location'      => $request->location,
            'phone'         => $request->phone,
            'website'       => $request->website,
            'description'   => $request->description,
            'opening_hours' => $request->opening_hours,
            'instagram'     => $request->instagram,
            'tiktok'        => $request->tiktok,
            'branches'      => $request->branches,
            'logo'          => $restaurant->logo,
        ]);
        return redirect()->route('owner.restaurant.index')
            ->with('success', 'Restaurant updated successfully!');
    }

    public function show(string $slug)
    {
        $restaurant = Restaurant::where('slug', $slug)
            ->with(['categories.menuItems.images'])
            ->firstOrFail();

        // Log the scan — one record per visit
        QrScan::create([
            'restaurant_id' => $restaurant->id,
            'scanned_date'  => now()->toDateString(),
        ]);
        return view('public.menu', compact('restaurant'));
    }
}
