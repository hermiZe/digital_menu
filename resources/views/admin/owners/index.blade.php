@extends('admin.layout')

@section('title', 'Owners')

@section('content')

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Owners</h1>
            <p class="text-sm text-gray-500 mt-1">
                All registered restaurant owners on the platform
            </p>
        </div>

        <span class="bg-red-50 text-red-500 text-sm font-semibold px-4 py-2 rounded-lg">
            {{ $owners->count() }} Total
        </span>
    </div>

    {{-- TABLE CARD --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">

        @if ($owners->count() > 0)

            <table class="w-full text-sm">

                {{-- TABLE HEADER --}}
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-4 text-left">#</th>
                        <th class="px-5 py-4 text-left">Owner</th>
                        <th class="px-5 py-4 text-left">Email</th>
                        <th class="px-5 py-4 text-left">Restaurant</th>
                        <th class="px-5 py-4 text-left">Status</th>
                        <th class="px-5 py-4 text-left">Joined</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                {{-- TABLE BODY --}}
                <tbody class="divide-y divide-gray-100">

                    @foreach ($owners as $index => $owner)
                        <tr class="hover:bg-gray-50 transition">

                            {{-- INDEX --}}
                            <td class="px-5 py-4 text-gray-400">
                                {{ $index + 1 }}
                            </td>

                            {{-- OWNER NAME --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">

                                    {{-- AVATAR --}}
                                    <div
                                        class="w-8 h-8 rounded-full bg-red-100 text-red-500
                                                flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr($owner->name, 0, 1)) }}
                                    </div>

                                    <span class="font-medium text-gray-800">
                                        {{ $owner->name }}
                                    </span>

                                </div>
                            </td>

                            {{-- EMAIL --}}
                            <td class="px-5 py-4 text-gray-500">
                                {{ $owner->email }}
                            </td>

                            {{-- RESTAURANT --}}
                            <td class="px-5 py-4">
                                @if ($owner->restaurant)
                                    <div>
                                        <p class="font-medium text-gray-800">
                                            {{ $owner->restaurant->name }}
                                        </p>
                                        <p class="text-xs text-gray-400">
                                            {{ $owner->restaurant->location }}
                                        </p>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-xs italic">
                                        No restaurant yet
                                    </span>
                                @endif
                            </td>

                            {{-- RESTAURANT STATUS --}}
                            <td class="px-5 py-4">
                                @if (!$owner->restaurant)
                                    <span
                                        class="bg-gray-100 text-gray-400
                                                 text-xs px-2 py-1 rounded-full">
                                        No restaurant
                                    </span>
                                @elseif ($owner->restaurant->is_active)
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

                            {{-- JOINED DATE --}}
                            <td class="px-5 py-4 text-gray-400 text-xs">
                                {{ $owner->created_at->format('M d, Y') }}
                            </td>

                            {{-- ACTIONS --}}
                            <td class="px-5 py-4 text-right">

                                @if ($owner->restaurant)
                                    <a href="{{ route('restaurant.public', $owner->restaurant->slug) }}" target="_blank"
                                        class="text-xs text-blue-500 hover:underline mr-3">
                                        View Menu
                                    </a>
                                @endif

                                <form action="{{ route('admin.owners.destroy', $owner->id) }}" method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm(
                                        'Delete {{ $owner->name }}? This will permanently delete their restaurant and all menu data.')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="text-xs text-red-500 hover:text-red-700
                                               hover:underline font-medium">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>
        @else
            {{-- EMPTY STATE --}}
            <div class="text-center py-16">
                <p class="text-gray-400 text-sm">No owners registered yet.</p>
            </div>

        @endif

    </div>

@endsection
