@extends('admin.layout')

@section('title', 'Menu Items')

@section('content')

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Menu Items</h1>
            <p class="text-sm text-gray-500 mt-1">
                All menu items across every restaurant on the platform
            </p>
        </div>

        <span class="bg-red-50 text-red-500 text-sm font-semibold
                     px-4 py-2 rounded-lg">
            {{ $menuItems->count() }} Items
        </span>
    </div>

    {{-- FILTER BAR --}}
    <div class="bg-white shadow rounded-lg p-4 mb-6">

        <form method="GET" action="{{ route('admin.menuitems.index') }}" class="flex items-center gap-4">

            <div class="flex-1">
                <label class="block text-xs text-gray-500 mb-1">
                    Filter by Restaurant
                </label>
                <select name="restaurant_id"
                    class="w-full border border-gray-300 rounded px-3 py-2
                           text-sm focus:outline-none focus:border-red-500">

                    <option value="">All Restaurants</option>

                    @foreach ($restaurants as $restaurant)
                        <option value="{{ $restaurant->id }}"
                            {{ request('restaurant_id') == $restaurant->id ? 'selected' : '' }}>
                            {{ $restaurant->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="flex gap-2 mt-4">

                <button type="submit"
                    class="bg-red-500 text-white px-4 py-2 rounded
                           text-sm hover:bg-red-600">
                    Filter
                </button>

                @if (request('restaurant_id'))
                    <a href="{{ route('admin.menuitems.index') }}"
                        class="bg-gray-100 text-gray-600 px-4 py-2 rounded
                               text-sm hover:bg-gray-200">
                        Clear
                    </a>
                @endif

            </div>

        </form>

    </div>

    {{-- TABLE CARD --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">

        @if ($menuItems->count() > 0)

            <table class="w-full text-sm">

                {{-- TABLE HEADER --}}
                <thead class="bg-gray-50 text-gray-500 text-xs
                              uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-4 text-left">#</th>
                        <th class="px-5 py-4 text-left">Item</th>
                        <th class="px-5 py-4 text-left">Restaurant</th>
                        <th class="px-5 py-4 text-left">Category</th>
                        <th class="px-5 py-4 text-right">Price</th>
                        <th class="px-5 py-4 text-center">Availability</th>
                        <th class="px-5 py-4 text-center">Images</th>
                    </tr>
                </thead>

                {{-- TABLE BODY --}}
                <tbody class="divide-y divide-gray-100">

                    @foreach ($menuItems as $index => $item)
                        <tr class="hover:bg-gray-50 transition">

                            {{-- INDEX --}}
                            <td class="px-5 py-4 text-gray-400">
                                {{ $index + 1 }}
                            </td>

                            {{-- ITEM NAME + INGREDIENTS --}}
                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-800">
                                    {{ $item->name }}
                                </p>
                                @if ($item->ingredients)
                                    <p
                                        class="text-xs text-gray-400 mt-1
                                              max-w-xs truncate">
                                        {{ $item->ingredients }}
                                    </p>
                                @endif
                            </td>

                            {{-- RESTAURANT --}}
                            <td class="px-5 py-4">
                                <a href="{{ route('restaurant.public', $item->restaurant->slug) }}" target="_blank"
                                    class="text-blue-500 hover:underline font-medium">
                                    {{ $item->restaurant->name }}
                                </a>
                            </td>

                            {{-- CATEGORY --}}
                            <td class="px-5 py-4">
                                <span
                                    class="bg-gray-100 text-gray-600
                                             text-xs px-2 py-1 rounded-full">
                                    {{ $item->category->name }}
                                </span>
                            </td>

                            {{-- PRICE --}}
                            <td class="px-5 py-4 text-right">
                                <span class="font-bold text-red-500">
                                    {{ number_format($item->price, 2) }} ETB
                                </span>
                            </td>

                            {{-- AVAILABILITY --}}
                            <td class="px-5 py-4 text-center">
                                @if ($item->is_available)
                                    <span
                                        class="bg-green-100 text-green-700
                                                 text-xs px-2 py-1 rounded-full">
                                        Available
                                    </span>
                                @else
                                    <span
                                        class="bg-red-100 text-red-500
                                                 text-xs px-2 py-1 rounded-full">
                                        Unavailable
                                    </span>
                                @endif
                            </td>

                            {{-- IMAGE COUNT --}}
                            <td class="px-5 py-4 text-center">
                                <span class="text-gray-500 text-xs">
                                    {{ $item->images->count() }}
                                    {{ Str::plural('image', $item->images->count()) }}
                                </span>
                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>
        @else
            {{-- EMPTY STATE --}}
            <div class="text-center py-16">

                @if (request('restaurant_id'))
                    <p class="text-gray-400 text-sm">
                        No menu items found for this restaurant.
                    </p>
                    <a href="{{ route('admin.menuitems.index') }}"
                        class="text-red-500 text-sm hover:underline mt-2 inline-block">
                        Clear filter
                    </a>
                @else
                    <p class="text-gray-400 text-sm">
                        No menu items have been created yet.
                    </p>
                @endif

            </div>

        @endif

    </div>

@endsection
