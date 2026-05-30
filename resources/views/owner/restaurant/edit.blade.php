@extends('owner.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Edit Restaurant</h1>

    <form method="POST" action="{{ route('owner.restaurant.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- LEFT: MAIN INFO --}}
            <div class="md:col-span-2 bg-white shadow rounded p-6">

                <h2 class="text-lg font-semibold mb-4 text-gray-700">
                    Restaurant Information
                </h2>

                {{-- NAME --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Restaurant Name</label>
                    <input type="text" name="name" value="{{ $restaurant->name }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500"
                        required>
                </div>

                {{-- LOCATION --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Location</label>
                    <input type="text" name="location" value="{{ $restaurant->location }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500"
                        required>
                </div>

                {{-- DESCRIPTION --}}
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Description</label>
                    <textarea name="description" rows="5"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">{{ $restaurant->description }}</textarea>
                </div>
                {{-- PHONE --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">
                        Phone Number
                    </label>
                    <input type="text" name="phone" value="{{ old('phone', $restaurant->phone) }}"
                        placeholder="e.g. +251 91 234 5678"
                        class="w-full border border-gray-300 rounded px-3 py-2
               focus:outline-none focus:border-red-500">
                </div>

                {{-- WEBSITE --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">
                        Website
                    </label>
                    <input type="text" name="website" value="{{ old('website', $restaurant->website) }}"
                        placeholder="e.g. https://yourrestaurant.com"
                        class="w-full border border-gray-300 rounded px-3 py-2
               focus:outline-none focus:border-red-500">
                </div>

                {{-- OPENING HOURS --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">
                        Opening Hours
                    </label>
                    <input type="text" name="opening_hours"
                        value="{{ old('opening_hours', $restaurant->opening_hours) }}"
                        placeholder="e.g. Mon-Sat: 8AM - 10PM, Sun: 10AM - 8PM"
                        class="w-full border border-gray-300 rounded px-3 py-2
               focus:outline-none focus:border-red-500">
                </div>

                {{-- INSTAGRAM --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">
                        Instagram Link
                    </label>
                    <input type="text" name="instagram" value="{{ old('instagram', $restaurant->instagram) }}"
                        placeholder="e.g. https://instagram.com/yourrestaurant"
                        class="w-full border border-gray-300 rounded px-3 py-2
               focus:outline-none focus:border-red-500">
                </div>

                {{-- TIKTOK --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">
                        TikTok Link
                    </label>
                    <input type="text" name="tiktok" value="{{ old('tiktok', $restaurant->tiktok) }}"
                        placeholder="e.g. https://tiktok.com/@yourrestaurant"
                        class="w-full border border-gray-300 rounded px-3 py-2
               focus:outline-none focus:border-red-500">
                </div>

                {{-- BRANCHES --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">
                        Branches
                        <span class="text-gray-400 font-normal">
                            (optional — list your branch locations)
                        </span>
                    </label>
                    <textarea name="branches" rows="3" placeholder="e.g. Branch 1: Bole, Branch 2: Kazanchis"
                        class="w-full border border-gray-300 rounded px-3 py-2
               focus:outline-none focus:border-red-500">{{ old('branches', $restaurant->branches) }}</textarea>
                </div>

            </div>

            {{-- RIGHT: LOGO / ACTION --}}
            <div class="bg-white shadow rounded p-6">

                <h2 class="text-lg font-semibold mb-4 text-gray-700">
                    Logo & Actions
                </h2>

                {{-- CURRENT LOGO --}}
                @if ($restaurant->logo)
                    <div class="mb-4 text-center">
                        <img src="{{ asset('storage/' . $restaurant->logo) }}"
                            class="w-24 h-24 object-cover rounded border mx-auto">
                    </div>
                @endif

                {{-- NEW LOGO --}}
                <div class="mb-6">
                    <label class="block text-sm text-gray-600 mb-1">Upload New Logo</label>
                    <input type="file" name="logo" class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
                </div>

                {{-- BUTTON --}}
                <button type="submit" class="w-full bg-red-500 text-white py-2 rounded hover:bg-red-600">
                    Update Restaurant
                </button>

                <a href="{{ route('owner.restaurant.index') }}"
                    class="block text-center mt-3 text-sm text-gray-500 hover:text-gray-700">
                    Cancel
                </a>

            </div>

        </div>

    </form>
@endsection
