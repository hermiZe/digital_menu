@extends('owner.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Edit Menu Item</h1>

    <form method="POST" action="{{ route('owner.menu.update', $menuItem->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT: FORM --}}
            <div class="lg:col-span-2 bg-white shadow rounded p-6">

                <h2 class="text-lg font-semibold mb-4 text-gray-700">
                    Item Information
                </h2>

                {{-- NAME --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Item Name</label>
                    <input type="text" name="name" value="{{ $menuItem->name }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:border-red-500">
                </div>

                {{-- PRICE --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Price</label>
                    <input type="number" step="0.01" name="price" value="{{ $menuItem->price }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:border-red-500">
                </div>

                {{-- CATEGORY --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Category</label>
                    <select name="category_id" class="w-full border border-gray-300 rounded px-3 py-2 focus:border-red-500">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $menuItem->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- INGREDIENTS --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Ingredients</label>
                    <textarea name="ingredients" rows="3"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:border-red-500">{{ $menuItem->ingredients }}</textarea>
                </div>
                {{-- VIDEO LINK --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">
                        TikTok / Instagram Video Link
                        <span class="text-gray-400 font-normal">(optional)</span>
                    </label>
                    <input type="text" name="video_link" value="{{ old('video_link', $menuItem->video_link) }}"
                        placeholder="e.g. https://www.tiktok.com/@user/video/123"
                        class="w-full border border-gray-300 rounded px-3 py-2
               focus:outline-none focus:border-red-500">
                    <p class="text-xs text-gray-400 mt-1">
                        Customers can tap to watch this video from your TikTok or Instagram
                    </p>
                </div>

            </div>

            {{-- RIGHT: IMAGES + ACTION --}}
            <div class="bg-white shadow rounded p-6">

                <h2 class="text-lg font-semibold mb-4 text-gray-700">
                    Images & Action
                </h2>

                {{-- ADD NEW IMAGES --}}
                <div class="mb-6">
                    <label class="block text-sm text-gray-600 mb-1">Add Images</label>
                    <input type="file" name="images[]" multiple class="w-full border border-gray-300 rounded px-3 py-2">
                </div>

                <button type="submit" class="w-full bg-red-500 text-white py-2 rounded hover:bg-red-600">
                    Update Item
                </button>

                <a href="{{ route('owner.menu.index') }}"
                    class="block text-center mt-3 text-sm text-gray-500
           hover:text-gray-700">
                    Cancel
                </a>

            </div>

        </div>
    </form>

    {{-- CURRENT IMAGES --}}
    <div class="mt-8 bg-white shadow rounded p-6">

        <h2 class="text-lg font-semibold mb-4 text-gray-700">
            Current Images
        </h2>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">

            @foreach ($menuItem->images as $img)
                <div class="relative group">

                    <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-32 object-cover rounded border">

                    {{-- DELETE BUTTON OVERLAY --}}
                    <form method="POST" action="{{ route('owner.menu.image.delete', $img->id) }}"
                        class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition">
                        @csrf
                        @method('DELETE')

                        <button class="bg-red-500 text-white text-xs px-2 py-1 rounded">
                            Delete
                        </button>
                    </form>

                </div>
            @endforeach

        </div>

    </div>
@endsection
