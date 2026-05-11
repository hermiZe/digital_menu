@extends('owner.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Owner Dashboard</h1>

    {{-- RESTAURANT STATUS CARD --}}
    <div class="bg-white p-6 shadow rounded mb-6 border-l-4 border-red-500">

        @if ($hasRestaurant)
            <h2 class="text-xl font-semibold text-gray-800">
                Your Restaurant
            </h2>

            <p class="text-gray-600 mt-2">
                {{ $restaurant->name }}
            </p>
        @else
            <h2 class="text-xl font-semibold text-red-500">
                No Restaurant Created Yet
            </h2>

            <p class="text-gray-500 mt-2 mb-4">
                You need to create your restaurant to start managing your menu.
            </p>

            <a href="{{ route('owner.restaurant.create') }}" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                Create Restaurant
            </a>
        @endif

    </div>

    {{-- STATS SECTION --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white p-4 shadow rounded">
            <h3 class="text-gray-500">Categories</h3>
            <p class="text-2xl font-bold text-red-500">
                {{ $categoriesCount }}
            </p>
        </div>

        <div class="bg-white p-4 shadow rounded">
            <h3 class="text-gray-500">Menu Items</h3>
            <p class="text-2xl font-bold text-red-500">
                {{ $menuItemsCount }}
            </p>
        </div>

        <div class="bg-white p-4 shadow rounded">
            <h3 class="text-gray-500">Status</h3>
            <p class="text-green-600 font-bold">
                Active
            </p>
        </div>

    </div>
@endsection
