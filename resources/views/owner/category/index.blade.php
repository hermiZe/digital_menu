@extends('owner.layout')

@section('content')
    @if (!$hasRestaurant)
        {{-- EMPTY STATE --}}
        <div class="bg-white shadow rounded p-6">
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
        </div>
    @else
        {{-- FLASH MESSAGES --}}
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
        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Categories</h1>

            <a href="{{ route('owner.category.create') }}" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                + Add Category
            </a>
        </div>

        {{-- CARD CONTAINER --}}
        <div class="bg-white shadow rounded overflow-hidden">

            @if ($categories->count() > 0)
                <table class="w-full text-left">

                    {{-- TABLE HEADER --}}
                    <thead class="bg-gray-100 text-gray-600 text-sm">
                        <tr>
                            <th class="p-4">#</th>
                            <th class="p-4">Category Name</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    {{-- TABLE BODY --}}
                    <tbody>

                        @foreach ($categories as $index => $category)
                            <tr class="border-t hover:bg-gray-50">

                                {{-- INDEX --}}
                                <td class="p-4 text-gray-500">
                                    {{ $index + 1 }}
                                </td>

                                {{-- NAME --}}
                                <td class="p-4 font-medium text-gray-800">
                                    {{ $category->name }}
                                </td>

                                {{-- ACTIONS --}}
                                <td class="p-4 text-right">

                                    <a href="{{ route('owner.category.edit', $category->id) }}"
                                        class="bg-yellow-400 text-white px-3 py-1 rounded text-sm hover:bg-yellow-500">
                                        Edit
                                    </a>

                                    <form action="{{ route('owner.category.destroy', $category->id) }}" method="POST"
                                        class="inline-block ml-2">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" onclick="return confirm('Are you sure?')"
                                            class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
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
                <div class="text-center py-10">

                    <h2 class="text-lg font-semibold text-gray-700 mb-2">
                        No Categories Found
                    </h2>

                    <p class="text-gray-500 mb-4">
                        Start by adding your first category.
                    </p>

                    <a href="{{ route('owner.category.create') }}"
                        class="bg-red-500 text-white px-5 py-2 rounded hover:bg-red-600">
                        Add Category
                    </a>

                </div>
            @endif

        </div>
    @endif
@endsection
