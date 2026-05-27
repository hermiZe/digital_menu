@extends('owner.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-6">My Restaurant</h1>
    @if (session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if (session('info'))
        <div class="mb-4 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">
            {{ session('info') }}
        </div>
    @endif
    <div class="bg-white shadow rounded p-6">

        @if ($restaurant)
            {{-- HEADER --}}
            <div class="border-b pb-4 mb-4">
                <h2 class="text-xl font-semibold text-gray-800">
                    {{ $restaurant->name }}
                </h2>
                <p class="text-sm text-gray-500">
                    Manage your restaurant details
                </p>
            </div>

            {{-- DETAILS GRID --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- <div>
                    <p class="text-sm text-gray-500">Slug</p>
                    <p class="font-medium text-gray-800">
                        {{ $restaurant->slug }}
                    </p>
                </div> --}}

                <div>
                    <p class="text-sm text-gray-500">Location</p>
                    <p class="font-medium text-gray-800">
                        {{ $restaurant->location }}
                    </p>
                </div>

            </div>

            {{-- DESCRIPTION --}}
            <div class="mt-6">
                <p class="text-sm text-gray-500 mb-1">Description</p>
                <p class="text-gray-700 leading-relaxed">
                    {{ $restaurant->description }}
                </p>
            </div>

            {{-- ACTION BUTTON --}}
            <div class="mt-6">
                <a href="{{ route('owner.restaurant.edit', $restaurant->id) }}"
                    class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                    Edit Restaurant
                </a>
            </div>
        @else
            {{-- EMPTY STATE --}}
            <div class="text-center py-10">

                <h2 class="text-xl font-semibold text-red-500 mb-2">
                    No Restaurant Found
                </h2>

                <p class="text-gray-500 mb-4">
                    You haven’t created a restaurant yet. Start now to manage your menu.
                </p>

                <a href="{{ route('owner.restaurant.create') }}"
                    class="bg-red-500 text-white px-5 py-2 rounded hover:bg-red-600">
                    Create Restaurant
                </a>
            </div>
        @endif
    </div>
@endsection
