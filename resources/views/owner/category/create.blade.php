@extends('owner.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Create Category</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT: FORM --}}
        <div class="lg:col-span-2 bg-white shadow rounded p-6">

            <form method="POST" action="{{ route('owner.category.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">
                        Category Name
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        placeholder="e.g. Drinks, Desserts, Main Course"
                        class="w-full border border-gray-300 rounded px-3 py-2
                               focus:outline-none focus:border-red-500
                               @error('name') border-red-500 @enderror"
                        required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('owner.category.index') }}"
                        class="px-4 py-2 border rounded text-gray-600 hover:bg-gray-100">
                        Cancel
                    </a>
                    <button type="submit" class="bg-red-500 text-white px-5 py-2 rounded hover:bg-red-600">
                        Save Category
                    </button>
                </div>

            </form>

        </div>

        {{-- RIGHT: TIPS --}}
        <div class="bg-white shadow rounded p-6">

            <h2 class="text-lg font-semibold mb-3 text-gray-700">
                Category Tips
            </h2>

            <p class="text-sm text-gray-500 mb-4">
                Categories help organize your menu and improve customer navigation.
            </p>

            <ul class="text-sm text-gray-600 space-y-2">
                <li>• Use simple names (e.g. Drinks, Desserts)</li>
                <li>• Avoid duplicate categories</li>
                <li>• Keep structure clean and minimal</li>
            </ul>

        </div>

    </div>
@endsection
