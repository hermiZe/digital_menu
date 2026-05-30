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
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Menu Items</h1>
            <a href="{{ route('owner.menu.create') }}"
                class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 text-sm">
                + Add Item
            </a>
        </div>

        {{-- SEARCH BAR --}}
        <div class="bg-white shadow rounded-lg p-4 mb-6">
            <div class="flex items-center gap-3">

                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" id="menuSearch" placeholder="Search menu items by name..."
                        class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg
                       text-sm focus:outline-none focus:border-red-500">
                </div>

                <div class="text-sm text-gray-400" id="searchCount"></div>

            </div>
        </div>

        {{-- FLASH MESSAGES --}}
        @if (session('success'))
            <div class="mb-4 bg-green-100 border border-green-400
                text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- CONTENT --}}
        @if ($menuItems->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach ($menuItems as $item)
                    <div class="bg-white shadow rounded overflow-hidden menu-card" data-name="{{ strtolower($item->name) }}"
                        data-category="{{ strtolower($item->category->name ?? '') }}">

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
                {{-- NO RESULTS MESSAGE --}}
                <div id="noResultsMsg" style="display:none;" class="col-span-full text-center py-12 text-gray-400">
                    <svg class="w-10 h-10 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <p class="text-sm font-medium text-gray-500">No items found</p>
                    <p class="text-xs mt-1">Try a different search term</p>
                </div>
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

    <script>
        const searchInput = document.getElementById('menuSearch');
        const searchCount = document.getElementById('searchCount');
        const cards = document.querySelectorAll('.menu-card');
        const total = cards.length;

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            let visible = 0;

            cards.forEach(card => {
                const name = card.dataset.name || '';
                const category = card.dataset.category || '';
                const matches = !query ||
                    name.includes(query) ||
                    category.includes(query);

                card.style.display = matches ? '' : 'none';
                if (matches) visible++;
            });

            // Update count display
            if (query) {
                searchCount.textContent = visible + ' of ' + total + ' items';
            } else {
                searchCount.textContent = '';
            }

            // Show no results message if needed
            const noResults = document.getElementById('noResultsMsg');
            if (noResults) {
                noResults.style.display = visible === 0 && query ? 'block' : 'none';
            }
        });
    </script>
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
