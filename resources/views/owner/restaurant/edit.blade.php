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

            </div>

        </div>

    </form>
@endsection
