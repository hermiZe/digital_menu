@extends('owner.layout')

@section('title', 'Dashboard')

@section('content')

    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    @if (!$hasRestaurant)

        {{-- NO RESTAURANT STATE --}}
        <div class="bg-white shadow rounded-lg p-10 text-center max-w-lg mx-auto mt-10">

            <div
                class="w-16 h-16 bg-red-50 rounded-full flex items-center
                        justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>

            <h2 class="text-xl font-bold text-gray-800 mb-2">
                No Restaurant Yet
            </h2>

            <p class="text-gray-500 mb-6">
                You haven't created your restaurant yet.
                Start now to manage your menu and generate your QR code.
            </p>

            <a href="{{ route('owner.restaurant.create') }}"
                class="bg-red-500 text-white px-6 py-2 rounded-lg
                       hover:bg-red-600 font-medium">
                Create Your Restaurant
            </a>

        </div>
    @else
        {{-- RESTAURANT HEADER CARD --}}
        <div class="bg-white shadow rounded-lg p-6 mb-6">

            <div class="flex items-center justify-between">

                <div class="flex items-center gap-4">

                    {{-- LOGO OR INITIAL --}}
                    @if ($restaurant->logo)
                        <img src="{{ asset('storage/' . $restaurant->logo) }}"
                            class="w-16 h-16 rounded-full object-cover border-2 border-red-100">
                    @else
                        <div
                            class="w-16 h-16 rounded-full bg-red-100 text-red-500
                                    flex items-center justify-center text-2xl font-bold">
                            {{ strtoupper(substr($restaurant->name, 0, 1)) }}
                        </div>
                    @endif

                    <div>
                        <h2 class="text-xl font-bold text-gray-800">
                            {{ $restaurant->name }}
                        </h2>
                        <p class="text-sm text-gray-400 mt-1">
                            {{ $restaurant->location }}
                        </p>
                    </div>

                </div>

                <div class="flex items-center gap-3">

                    {{-- STATUS BADGE --}}
                    @if ($restaurant->is_active)
                        <span
                            class="bg-green-100 text-green-700 text-xs
                                     px-3 py-1 rounded-full font-medium">
                            Active
                        </span>
                    @else
                        <span
                            class="bg-red-100 text-red-500 text-xs
                                     px-3 py-1 rounded-full font-medium">
                            Inactive
                        </span>
                    @endif

                    <a href="{{ route('owner.restaurant.edit') }}"
                        class="text-sm text-gray-500 border border-gray-300
                               px-3 py-1 rounded-lg hover:bg-gray-50">
                        Edit
                    </a>

                </div>

            </div>

        </div>

        {{-- STAT CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

            <div class="bg-white p-5 shadow rounded-lg border-l-4 border-red-500">
                <p class="text-sm text-gray-500 mb-1">Categories</p>
                <p class="text-3xl font-bold text-gray-800">
                    {{ $categoriesCount }}
                </p>
                <a href="{{ route('owner.category.index') }}"
                    class="text-xs text-red-500 hover:underline mt-2 inline-block">
                    Manage →
                </a>
            </div>

            <div class="bg-white p-5 shadow rounded-lg border-l-4 border-red-500">
                <p class="text-sm text-gray-500 mb-1">Menu Items</p>
                <p class="text-3xl font-bold text-gray-800">
                    {{ $menuItemsCount }}
                </p>
                <a href="{{ route('owner.menu.index') }}" class="text-xs text-red-500 hover:underline mt-2 inline-block">
                    Manage →
                </a>
            </div>

            <div class="bg-white p-5 shadow rounded-lg border-l-4 border-red-500">
                <p class="text-sm text-gray-500 mb-1">Available Items</p>
                <p class="text-3xl font-bold text-gray-800">
                    {{ $availableItemsCount }}
                </p>
                <a href="{{ route('owner.menu.index') }}" class="text-xs text-red-500 hover:underline mt-2 inline-block">
                    View →
                </a>
            </div>

            <div class="bg-white p-5 shadow rounded-lg border-l-4 border-blue-500">
                <p class="text-sm text-gray-500 mb-1">Today's Scans</p>
                <p class="text-3xl font-bold text-blue-600">
                    {{ $todayScans }}
                </p>
                <p class="text-xs text-gray-400 mt-2">QR scans today</p>
            </div>

            <div class="bg-white p-5 shadow rounded-lg border-l-4 border-blue-500">
                <p class="text-sm text-gray-500 mb-1">Total Scans</p>
                <p class="text-3xl font-bold text-blue-600">
                    {{ $totalScans }}
                </p>
                <p class="text-xs text-gray-400 mt-2">All time</p>
            </div>

        </div>
        {{-- QR SCAN CHART --}}
        @if ($hasRestaurant && count($scanData) > 0)
            <div class="bg-white shadow rounded-lg p-6 mb-6">

                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h2 class="font-semibold text-gray-700">QR Scans — Last 7 Days</h2>
                        <p class="text-xs text-gray-400 mt-1">
                            How many times customers scanned your QR code
                        </p>
                    </div>
                    <span class="text-sm font-bold text-blue-600">
                        {{ array_sum(array_column($scanData, 'count')) }} total
                    </span>
                </div>

                {{-- BAR CHART --}}
                <div class="flex items-end gap-2 h-32">
                    @php
                        $maxCount = max(array_column($scanData, 'count'));
                        $maxCount = $maxCount > 0 ? $maxCount : 1;
                    @endphp

                    @foreach ($scanData as $day)
                        @php
                            $height = ($day['count'] / $maxCount) * 100;
                            $height = max($height, 4);
                        @endphp
                        <div class="flex-1 flex flex-col items-center gap-1">

                            {{-- COUNT LABEL --}}
                            <span class="text-xs font-bold text-blue-600">
                                {{ $day['count'] > 0 ? $day['count'] : '' }}
                            </span>

                            {{-- BAR --}}
                            <div class="w-full rounded-t-md transition-all"
                                style="height: {{ $height }}%;
                           background: {{ $day['count'] > 0 ? 'linear-gradient(to top, #2563eb, #60a5fa)' : '#e5e7eb' }};">
                            </div>

                            {{-- DATE LABEL --}}
                            <span class="text-xs text-gray-400 text-center leading-tight">
                                {{ $day['date'] }}
                            </span>

                        </div>
                    @endforeach

                </div>

            </div>
        @endif


        {{-- QUICK ACTIONS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

            {{-- RECENT MENU ITEMS --}}
            <div class="bg-white shadow rounded-lg overflow-hidden">

                <div class="px-5 py-4 border-b flex justify-between items-center">
                    <h2 class="font-semibold text-gray-700">Recent Menu Items</h2>
                    <a href="{{ route('owner.menu.create') }}"
                        class="text-xs bg-red-500 text-white px-3 py-1
                               rounded hover:bg-red-600">
                        + Add Item
                    </a>
                </div>

                @if ($recentMenuItems->count() > 0)
                    <table class="w-full text-sm">
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($recentMenuItems as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-3">
                                        <p class="font-medium text-gray-800">
                                            {{ $item->name }}
                                        </p>
                                        <p class="text-xs text-gray-400">
                                            {{ $item->category->name }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        <span class="font-bold text-red-500 text-sm">
                                            {{ number_format($item->price, 2) }} ETB
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-right">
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="px-5 py-8 text-center text-gray-400 text-sm">
                        No menu items yet.
                    </div>
                @endif

            </div>

            {{-- CATEGORIES + QR QUICK ACCESS --}}
            <div class="flex flex-col gap-6">

                {{-- CATEGORIES CARD --}}
                <div class="bg-white shadow rounded-lg overflow-hidden">

                    <div class="px-5 py-4 border-b flex justify-between items-center">
                        <h2 class="font-semibold text-gray-700">Categories</h2>
                        <a href="{{ route('owner.category.create') }}"
                            class="text-xs bg-red-500 text-white px-3 py-1
                                   rounded hover:bg-red-600">
                            + Add
                        </a>
                    </div>

                    @if ($recentCategories->count() > 0)
                        <ul class="divide-y divide-gray-100">
                            @foreach ($recentCategories as $category)
                                <li
                                    class="px-5 py-3 flex justify-between
                                           items-center hover:bg-gray-50">
                                    <span class="text-sm text-gray-700">
                                        {{ $category->name }}
                                    </span>
                                    <span class="text-xs text-gray-400">
                                        {{ $category->menu_items_count }}
                                        {{ Str::plural('item', $category->menu_items_count) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="px-5 py-8 text-center text-gray-400 text-sm">
                            No categories yet.
                        </div>
                    @endif

                </div>

                {{-- QR CODE QUICK ACCESS --}}
                <div class="bg-white shadow rounded-lg p-5">

                    <div class="flex items-center justify-between">

                        <div>
                            <h2 class="font-semibold text-gray-700 mb-1">
                                QR Code
                            </h2>
                            <p class="text-xs text-gray-400">
                                Download and print for your tables
                            </p>
                        </div>

                        <a href="{{ route('owner.qr.index') }}"
                            class="bg-red-500 text-white text-sm px-4 py-2
                                   rounded-lg hover:bg-red-600">
                            View QR
                        </a>

                    </div>

                </div>

            </div>

        </div>

    @endif

@endsection
