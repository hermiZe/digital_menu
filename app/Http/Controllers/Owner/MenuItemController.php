<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\MenuItemImage;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    public function index()
    {
        $restaurant = Auth::user()->restaurant;

        // No restaurant exists
        if (!$restaurant) {

            return view('owner.menu.index', [
                'menuItems' => collect(),
                'hasRestaurant' => false
            ]);
        }

        // Load menu items
        $menuItems = $restaurant
            ->menuItems()
            ->with('images', 'category')
            ->get();

        return view('owner.menu.index', [
            'menuItems' => $menuItems,
            'hasRestaurant' => true
        ]);
    }

    public function create()
    {
        $restaurant = Auth::user()->restaurant;

        if (!$restaurant) {
            return redirect()->route('owner.dashboard')
                ->with('error', 'Please create a restaurant first.');
        }

        $categories = $restaurant->categories;
        return view('owner.menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
            'ingredients' => 'nullable|string',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $restaurant = Auth::user()->restaurant;

        $baseSlug = Str::slug($request->name);
        $slug = $baseSlug;
        $count = 1;

        while (\App\Models\MenuItem::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        $menuItem = MenuItem::create([
            'restaurant_id' => $restaurant->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $slug,
            'price' => $request->price,
            'ingredients' => $request->ingredients,
            // 'description' => $request->description,
        ]);

        // MULTIPLE IMAGES
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('menu_items', 'public');

                $menuItem->images()->create([
                    'image_path' => $path
                ]);
            }
        }

        return redirect()->route('owner.menu.index');
    }
    public function edit(int $id)
    {
        $restaurant = auth::user()->restaurant;

        $menuItem = $restaurant->menuItems()
            ->with('images')
            ->findOrFail($id);

        $categories = $restaurant->categories;

        return view('owner.menu.edit', compact('menuItem', 'categories'));
    }
    public function update(Request $request, int $id)
    {
        $restaurant = auth::user()->restaurant;

        $menuItem = $restaurant->menuItems()->findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // 🔥 UNIQUE SLUG LOGIC
        $baseSlug = Str::slug($request->name);
        $slug = $baseSlug;
        $count = 1;

        while (\App\Models\MenuItem::where('slug', $slug)
            ->where('id', '!=', $menuItem->id)
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        $menuItem->update([
            'name' => $request->name,
            'slug' => $slug,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'ingredients' => $request->ingredients,


        ]);

        // ADD NEW IMAGES
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('menu_items', 'public');

                $menuItem->images()->create([
                    'image_path' => $path
                ]);
            }
        }

        return redirect()->route('owner.menu.index')
            ->with('success', 'Menu updated!');
    }
    public function destroy(int $id)
    {
        $restaurant = auth::user()->restaurant;

        $menuItem = $restaurant->menuItems()->findOrFail($id);

        $menuItem->delete(); // images auto-delete (cascade)

        return back()->with('success', 'Deleted successfully');
    }


    public function deleteImage(int $id)
    {
        $image = MenuItemImage::findOrFail($id);

        // delete file
        Storage::disk('public')->delete($image->image_path);

        $image->delete();

        return back()->with('success', 'Image removed');
    }
}
