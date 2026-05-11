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
        $restaurant = auth::user()->restaurant;

        // If no restaurant exists
        if (!$restaurant) {

            return view('owner.category.index', [
                'categories' => [],
                'hasRestaurant' => false
            ]);
        }

        // Load categories
        $categories = $restaurant->categories;

        return view('owner.category.index', [
            'categories' => $categories,
            'hasRestaurant' => true
        ]);
    }

    public function create()
    {
        return view('owner.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $restaurant = Auth::user()->restaurant;

        Category::create([
            'restaurant_id' => $restaurant->id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('owner.category.index');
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
        $category = Auth::user()
            ->restaurant
            ->categories()
            ->findOrFail($id);


        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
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
