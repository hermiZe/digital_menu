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
        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Menu Items</h1>

            <a href="{{ route('owner.menu.create') }}" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                + Add Menu Item
            </a>
        </div>

        {{-- CONTENT --}}
        @if ($menuItems->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach ($menuItems as $item)
                    <div class="bg-white shadow rounded overflow-hidden">

                        {{-- IMAGE SLIDER --}}
                        <div class="relative h-40 bg-gray-100 overflow-hidden">

                            @if ($item->images && $item->images->count() > 0)
                                {{-- IMAGES --}}
                                <div class="slider flex transition-transform duration-500" id="slider-{{ $item->id }}">

                                    @foreach ($item->images as $img)
                                        <img src="{{ asset('storage/' . $img->image_path) }}"
                                            class="w-full h-40 object-cover flex-shrink-0">
                                    @endforeach

                                </div>

                                {{-- LEFT BUTTON --}}
                                <button onclick="slideLeft({{ $item->id }})"
                                    class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-black/50 text-white px-2 py-1 rounded">
                                    ‹
                                </button>

                                {{-- RIGHT BUTTON --}}
                                <button onclick="slideRight({{ $item->id }})"
                                    class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-black/50 text-white px-2 py-1 rounded">
                                    ›
                                </button>
                            @else
                                <div class="flex items-center justify-center h-full text-gray-400 text-sm">
                                    No Image
                                </div>
                            @endif

                        </div>

                        {{-- CONTENT --}}
                        <div class="p-4">

                            {{-- NAME + PRICE --}}
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="font-semibold text-gray-800">
                                    {{ $item->name }}
                                </h3>

                                <span class="text-red-500 font-bold">
                                    {{ $item->price }} ETB
                                </span>
                            </div>

                            {{-- CATEGORY --}}
                            <p class="text-sm text-gray-500 mb-2">
                                {{ $item->category->name }}
                            </p>

                            {{-- INGREDIENTS --}}
                            <p class="text-sm text-gray-600 line-clamp-2">
                                {{ $item->ingredients }}
                            </p>

                        </div>

                        {{-- AVAILABILITY BADGE --}}
                        <div class="px-4 pb-2">
                            <span
                                class="text-xs px-2 py-1 rounded-full font-medium
        {{ $item->is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-500' }}">
                                {{ $item->is_available ? 'Available' : 'Unavailable' }}
                            </span>
                        </div>

                        {{-- FOOTER ACTIONS --}}
                        <div class="border-t p-3 flex justify-between items-center">

                            <a href="{{ route('owner.menu.edit', $item->id) }}"
                                class="text-sm text-yellow-500 hover:underline">
                                Edit
                            </a>

                            {{-- TOGGLE AVAILABILITY --}}
                            <form action="{{ route('owner.menu.toggle', $item->id) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="text-sm {{ $item->is_available ? 'text-orange-400' : 'text-green-500' }} hover:underline">
                                    {{ $item->is_available ? 'Mark Unavailable' : 'Mark Available' }}
                                </button>
                            </form>

                            <form action="{{ route('owner.menu.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" onclick="return confirm('Delete this item?')"
                                    class="text-sm text-red-500 hover:underline">
                                    Delete
                                </button>
                            </form>

                        </div>

                    </div>
                @endforeach

            </div>
        @else
            {{-- EMPTY STATE --}}
            <div class="bg-white shadow rounded p-10 text-center">

                <h2 class="text-lg font-semibold text-gray-700 mb-2">
                    No Menu Items Yet
                </h2>

                <p class="text-gray-500 mb-4">
                    Start by adding your first menu item.
                </p>

                <a href="{{ route('owner.menu.create') }}"
                    class="bg-red-500 text-white px-5 py-2 rounded hover:bg-red-600">
                    Add Menu Item
                </a>
            </div>
        @endif
    @endif
@endsection
<script>
    let sliders = {};

    function slideRight(id) {
        let slider = document.getElementById('slider-' + id);
        let total = slider.children.length;

        if (!sliders[id]) sliders[id] = 0;

        sliders[id] = (sliders[id] + 1) % total;

        slider.style.transform = `translateX(-${sliders[id] * 100}%)`;
    }

    function slideLeft(id) {
        let slider = document.getElementById('slider-' + id);
        let total = slider.children.length;

        if (!sliders[id]) sliders[id] = 0;

        sliders[id] = (sliders[id] - 1 + total) % total;

        slider.style.transform = `translateX(-${sliders[id] * 100}%)`;
    }
</script>
