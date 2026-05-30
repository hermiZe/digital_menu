@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')

    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    {{-- STAT CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

        <div class="bg-white p-5 shadow rounded-lg border-l-4 border-red-500">
            <p class="text-sm text-gray-500 mb-1">Total Owners</p>
            <p class="text-3xl font-bold text-gray-800">{{ $totalOwners }}</p>
        </div>

        <div class="bg-white p-5 shadow rounded-lg border-l-4 border-red-500">
            <p class="text-sm text-gray-500 mb-1">Total Restaurants</p>
            <p class="text-3xl font-bold text-gray-800">{{ $totalRestaurants }}</p>
        </div>

        <div class="bg-white p-5 shadow rounded-lg border-l-4 border-red-500">
            <p class="text-sm text-gray-500 mb-1">Total Menu Items</p>
            <p class="text-3xl font-bold text-gray-800">{{ $totalMenuItems }}</p>
        </div>

        <div class="bg-white p-5 shadow rounded-lg border-l-4 border-green-500">
            <p class="text-sm text-gray-500 mb-1">Active Restaurants</p>
            <p class="text-3xl font-bold text-green-600">{{ $activeRestaurants }}</p>
        </div>

        <div class="bg-white p-5 shadow rounded-lg border-l-4 border-gray-400">
            <p class="text-sm text-gray-500 mb-1">Inactive Restaurants</p>
            <p class="text-3xl font-bold text-gray-400">{{ $inactiveRestaurants }}</p>
        </div>
        <div class="bg-white p-5 shadow rounded-lg border-l-4 border-blue-500">
            <p class="text-sm text-gray-500 mb-1">QR Scans Today</p>
            <p class="text-3xl font-bold text-blue-600">
                {{ $totalScansToday }}
            </p>
            <p class="text-xs text-gray-400 mt-1">Across all restaurants</p>
        </div>

        <div class="bg-white p-5 shadow rounded-lg border-l-4 border-blue-500">
            <p class="text-sm text-gray-500 mb-1">Total QR Scans</p>
            <p class="text-3xl font-bold text-blue-600">
                {{ $totalScansAllTime }}
            </p>
            <p class="text-xs text-gray-400 mt-1">All time platform wide</p>
        </div>
    </div>

    {{-- RECENT ACTIVITY --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- RECENT OWNERS --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">

            <div class="px-5 py-4 border-b">
                <h2 class="font-semibold text-gray-700">Recent Owners</h2>
            </div>

            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Name</th>
                        <th class="px-5 py-3 text-left">Email</th>
                        <th class="px-5 py-3 text-left">Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentOwners as $owner)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">
                                {{ $owner->name }}
                            </td>
                            <td class="px-5 py-3 text-gray-500">
                                {{ $owner->email }}
                            </td>
                            <td class="px-5 py-3 text-gray-400">
                                {{ $owner->created_at->diffForHumans() }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

        {{-- RECENT RESTAURANTS --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">

            <div class="px-5 py-4 border-b">
                <h2 class="font-semibold text-gray-700">Recent Restaurants</h2>
            </div>

            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Name</th>
                        <th class="px-5 py-3 text-left">Owner</th>
                        <th class="px-5 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentRestaurants as $restaurant)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">
                                {{ $restaurant->name }}
                            </td>
                            <td class="px-5 py-3 text-gray-500">
                                {{ $restaurant->user->name }}
                            </td>
                            <td class="px-5 py-3">
                                @if ($restaurant->is_active)
                                    <span
                                        class="bg-green-100 text-green-700
                                                 text-xs px-2 py-1 rounded-full">
                                        Active
                                    </span>
                                @else
                                    <span
                                        class="bg-red-100 text-red-500
                                                 text-xs px-2 py-1 rounded-full">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

    </div>

@endsection
