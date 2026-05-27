<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $restaurant = Auth::user()->restaurant;

        if (!$restaurant) {
            return view('owner.category.index', [
                'categories'    => [],
                'hasRestaurant' => false
            ]);
        }

        $categories = $restaurant->categories;

        return view('owner.category.index', [
            'categories'    => $categories,
            'hasRestaurant' => true
        ]);
    }

    public function create()
    {
        $restaurant = Auth::user()->restaurant;

        if (!$restaurant) {
            return redirect()->route('owner.restaurant.create')
                ->with('info', 'Please create your restaurant first.');
        }

        return view('owner.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $restaurant = Auth::user()->restaurant;

        // Generate a slug unique within this restaurant only
        $baseSlug = Str::slug($request->name);
        $slug     = $baseSlug;
        $count    = 1;

        while (Category::where('restaurant_id', $restaurant->id)
            ->where('slug', $slug)
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        Category::create([
            'restaurant_id' => $restaurant->id,
            'name'          => $request->name,
            'slug'          => $slug,
        ]);

        return redirect()->route('owner.category.index')
            ->with('success', 'Category created successfully!');
    }

    public function edit(int $id)
    {
        $category = Auth::user()
            ->restaurant
            ->categories()
            ->findOrFail($id);

        return view('owner.category.edit', compact('category'));
    }

    public function update(Request $request, int $id)
    {
        $restaurant = Auth::user()->restaurant;

        $category = $restaurant->categories()->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Generate a slug unique within this restaurant,
        // excluding the current category being updated
        $baseSlug = Str::slug($request->name);
        $slug     = $baseSlug;
        $count    = 1;

        while (Category::where('restaurant_id', $restaurant->id)
            ->where('slug', $slug)
            ->where('id', '!=', $category->id)
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        $category->update([
            'name' => $request->name,
            'slug' => $slug,
        ]);

        return redirect()->route('owner.category.index')
            ->with('success', 'Category updated successfully!');
    }

    public function destroy(int $id)
    {
        $category = Auth::user()
            ->restaurant
            ->categories()
            ->findOrFail($id);

        $category->delete();

        return redirect()->route('owner.category.index')
            ->with('success', 'Category deleted successfully!');
    }
}
