@extends('admin.layout')

@section('title', 'Restaurants')

@section('content')

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Restaurants</h1>
            <p class="text-sm text-gray-500 mt-1">
                Manage and control all restaurants on the platform
            </p>
        </div>

        <div class="flex items-center gap-3">

            <span class="bg-green-50 text-green-700 text-sm
                         font-semibold px-4 py-2 rounded-lg">
                {{ $restaurants->where('is_active', true)->count() }} Active
            </span>

            <span class="bg-red-50 text-red-500 text-sm
                         font-semibold px-4 py-2 rounded-lg">
                {{ $restaurants->where('is_active', false)->count() }} Inactive
            </span>

        </div>
    </div>

    {{-- TABLE CARD --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">

        @if ($restaurants->count() > 0)

            <table class="w-full text-sm">

                {{-- TABLE HEADER --}}
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-4 text-left">#</th>
                        <th class="px-5 py-4 text-left">Restaurant</th>
                        <th class="px-5 py-4 text-left">Owner</th>
                        <th class="px-5 py-4 text-left">Location</th>
                        <th class="px-5 py-4 text-center">Categories</th>
                        <th class="px-5 py-4 text-center">Menu Items</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                {{-- TABLE BODY --}}
                <tbody class="divide-y divide-gray-100">

                    @foreach ($restaurants as $index => $restaurant)
                        <tr class="hover:bg-gray-50 transition">

                            {{-- INDEX --}}
                            <td class="px-5 py-4 text-gray-400">
                                {{ $index + 1 }}
                            </td>

                            {{-- RESTAURANT --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">

                                    {{-- LOGO OR INITIAL --}}
                                    @if ($restaurant->logo)
                                        <img src="{{ asset('storage/' . $restaurant->logo) }}"
                                            class="w-9 h-9 rounded-full object-cover border">
                                    @else
                                        <div
                                            class="w-9 h-9 rounded-full bg-red-100
                                                    text-red-500 flex items-center
                                                    justify-center font-bold text-sm">
                                            {{ strtoupper(substr($restaurant->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-medium text-gray-800">
                                            {{ $restaurant->name }}
                                        </p>
                                        <p class="text-xs text-gray-400">
                                            /{{ $restaurant->slug }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- OWNER --}}
                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-700">
                                    {{ $restaurant->user->name }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $restaurant->user->email }}
                                </p>
                            </td>

                            {{-- LOCATION --}}
                            <td class="px-5 py-4 text-gray-500">
                                {{ $restaurant->location }}
                            </td>

                            {{-- CATEGORIES COUNT --}}
                            <td class="px-5 py-4 text-center">
                                <span
                                    class="bg-gray-100 text-gray-600
                                             text-xs px-2 py-1 rounded-full">
                                    {{ $restaurant->categories_count }}
                                </span>
                            </td>

                            {{-- MENU ITEMS COUNT --}}
                            <td class="px-5 py-4 text-center">
                                <span
                                    class="bg-gray-100 text-gray-600
                                             text-xs px-2 py-1 rounded-full">
                                    {{ $restaurant->menu_items_count }}
                                </span>
                            </td>

                            {{-- STATUS BADGE --}}
                            <td class="px-5 py-4 text-center">
                                @if ($restaurant->is_active)
                                    <span
                                        class="bg-green-100 text-green-700
                                                 text-xs px-3 py-1 rounded-full font-medium">
                                        Active
                                    </span>
                                @else
                                    <span
                                        class="bg-red-100 text-red-500
                                                 text-xs px-3 py-1 rounded-full font-medium">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- ACTIONS --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-3">

                                    {{-- VIEW PUBLIC MENU --}}
                                    <a href="{{ route('restaurant.public', $restaurant->slug) }}" target="_blank"
                                        class="text-xs text-blue-500 hover:underline">
                                        View Menu
                                    </a>

                                    {{-- TOGGLE STATUS --}}
                                    <form action="{{ route('admin.restaurants.toggle', $restaurant->id) }}" method="POST"
                                        class="inline-block">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="text-xs font-medium
                                                   {{ $restaurant->is_active ? 'text-orange-400 hover:text-orange-600' : 'text-green-500 hover:text-green-700' }}
                                                   hover:underline">
                                            {{ $restaurant->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>
        @else
            {{-- EMPTY STATE --}}
            <div class="text-center py-16">
                <p class="text-gray-400 text-sm">
                    No restaurants have been created yet.
                </p>
            </div>

        @endif

    </div>

@endsection
