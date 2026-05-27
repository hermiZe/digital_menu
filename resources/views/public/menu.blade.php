<!DOCTYPE html>
<html>

<head>
    <title>{{ $restaurant->name }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .menu-content {
            max-height: 0;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .menu-content.active {
            max-height: 1000px;
            margin-top: 16px;
        }

        .slider {
            transition: transform 0.5s ease;
        }
    </style>
</head>

<body class="bg-gray-100">
    {{-- DEACTIVATED RESTAURANT CHECK --}}
    @if (!$restaurant->is_active)
        <div class="min-h-screen flex items-center justify-center bg-gray-100">
            <div class="bg-white shadow rounded p-10 text-center max-w-md">
                <h1 class="text-2xl font-bold text-red-500 mb-3">
                    Menu Unavailable
                </h1>
                <p class="text-gray-500">
                    This restaurant's digital menu is currently unavailable.
                    Please ask staff for assistance.
                </p>
            </div>
        </div>
    @else
        {{-- MAIN CONTAINER --}}
        <div class="min-h-screen">

            {{-- HERO SECTION --}}
            <div class="bg-gradient-to-r from-red-500 to-red-400 text-white pb-10">

                <div class="max-w-6xl mx-auto px-4 pt-8">

                    {{-- RESTAURANT INFO --}}
                    <div class="flex flex-col items-center text-center">

                        @if ($restaurant->logo)
                            <img src="{{ asset('storage/' . $restaurant->logo) }}"
                                class="w-28 h-28 rounded-full object-cover border-4 border-white shadow-lg mb-4">
                        @endif

                        <h1 class="text-4xl font-bold mb-2">
                            {{ $restaurant->name }}
                        </h1>

                        <p class="text-red-100 max-w-2xl">
                            {{ $restaurant->description }}
                        </p>

                    </div>

                    {{-- SEARCH --}}
                    <div class="mt-8 max-w-2xl mx-auto">

                        <input type="text" id="searchInput" placeholder="Search food or ingredients..."
                            class="w-full rounded-full px-5 py-3 text-gray-700 outline-none shadow">

                    </div>

                </div>

            </div>

            {{-- CATEGORY NAVIGATION --}}
            <div class="sticky top-0 z-40 bg-white shadow-sm">

                <div class="max-w-6xl mx-auto px-4">

                    <div class="flex gap-3 overflow-x-auto py-4 hide-scrollbar">

                        {{-- ALL BUTTON --}}
                        <button onclick="showCategory('all', this)"
                            class="category-btn bg-red-500 text-white px-5 py-2 rounded-full whitespace-nowrap transition">
                            All
                        </button>

                        {{-- CATEGORY BUTTONS --}}
                        @foreach ($restaurant->categories as $category)
                            <button onclick="showCategory('{{ $category->id }}', this)"
                                class="category-btn bg-gray-100 hover:bg-red-500 hover:text-white px-5 py-2 rounded-full whitespace-nowrap transition">

                                {{ $category->name }}

                            </button>
                        @endforeach

                    </div>

                </div>

            </div>

            {{-- MENU SECTION --}}
            <div class="max-w-5xl mx-auto px-4 py-8">

                @foreach ($restaurant->categories as $category)
                    <div class="category-section mb-12" data-category="{{ $category->id }}"
                        id="category-section-{{ $category->id }}">

                        {{-- CATEGORY HEADER --}}
                        <div class="flex justify-between items-center mb-5">

                            <h2 class="text-2xl font-bold text-gray-800">
                                {{ $category->name }}
                            </h2>

                            <span class="text-sm text-gray-400">
                                {{ $category->menuItems->where('is_available', true)->count() }} items
                            </span>

                        </div>

                        {{-- MENU ITEMS --}}
                        <div class="bg-white rounded-2xl shadow overflow-hidden">

                            @foreach ($category->menuItems->where('is_available', true)->sortBy('price') as $item)
                                <div class="menu-item border-b last:border-b-0"
                                    data-search="{{ strtolower($item->name . ' ' . $item->ingredients) }}">

                                    {{-- ITEM HEADER --}}
                                    <div onclick="toggleMenu({{ $item->id }})"
                                        class="flex justify-between items-center p-5 cursor-pointer hover:bg-gray-50 transition">

                                        {{-- LEFT --}}
                                        <div>

                                            <h3 class="font-semibold text-lg text-gray-800">
                                                {{ $item->name }}
                                            </h3>

                                        </div>

                                        {{-- RIGHT --}}
                                        <div class="flex items-center gap-4">

                                            <span class="text-red-500 font-bold text-lg">
                                                {{ $item->price }} ETB
                                            </span>

                                            <span id="icon-{{ $item->id }}"
                                                class="text-gray-400 text-2xl leading-none transition">
                                                +
                                            </span>

                                        </div>

                                    </div>

                                    {{-- EXPANDABLE CONTENT --}}
                                    <div id="menu-{{ $item->id }}" class="menu-content bg-gray-50">

                                        <div class="px-5 pb-5">

                                            {{-- INGREDIENTS --}}
                                            <div class="mb-4">

                                                <h4 class="font-semibold text-gray-700 mb-2">
                                                    Ingredients
                                                </h4>

                                                <p class="text-gray-500 text-sm leading-relaxed">
                                                    {{ $item->ingredients }}
                                                </p>

                                            </div>

                                            {{-- IMAGE SLIDER --}}
                                            @if ($item->images->count() > 0)
                                                <div class="relative overflow-hidden rounded-xl">

                                                    {{-- SLIDER --}}
                                                    <div class="slider flex" id="slider-{{ $item->id }}">

                                                        @foreach ($item->images as $img)
                                                            <img src="{{ asset('storage/' . $img->image_path) }}"
                                                                class="w-full h-64 object-cover flex-shrink-0">
                                                        @endforeach

                                                    </div>

                                                    {{-- LEFT BUTTON --}}
                                                    @if ($item->images->count() > 1)
                                                        <button
                                                            onclick="event.stopPropagation(); slideLeft({{ $item->id }})"
                                                            class="absolute left-3 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white w-9 h-9 rounded-full transition">

                                                            ‹

                                                        </button>

                                                        {{-- RIGHT BUTTON --}}
                                                        <button
                                                            onclick="event.stopPropagation(); slideRight({{ $item->id }})"
                                                            class="absolute right-3 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white w-9 h-9 rounded-full transition">

                                                            ›

                                                        </button>
                                                    @endif

                                                </div>
                                            @endif

                                        </div>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                    </div>
                @endforeach

            </div>

        </div>

        {{-- JAVASCRIPT --}}
        <script>
            // CATEGORY FILTER
            function showCategory(categoryId, button) {

                document.querySelectorAll('.category-section')
                    .forEach(section => {

                        if (categoryId === 'all') {

                            section.style.display = 'block';

                        } else {

                            section.style.display =
                                section.dataset.category === categoryId ?
                                'block' :
                                'none';
                        }
                    });

                // ACTIVE BUTTON
                document.querySelectorAll('.category-btn')
                    .forEach(btn => {

                        btn.classList.remove('bg-red-500', 'text-white');
                        btn.classList.add('bg-gray-100');
                    });

                button.classList.remove('bg-gray-100');
                button.classList.add('bg-red-500', 'text-white');
            }

            // SEARCH FUNCTION
            document.getElementById('searchInput')
                .addEventListener('keyup', function() {

                    let value = this.value.toLowerCase();

                    // LOOP CATEGORY SECTIONS
                    document.querySelectorAll('.category-section')
                        .forEach(category => {

                            let hasVisibleItems = false;

                            // LOOP MENU ITEMS
                            category.querySelectorAll('.menu-item')
                                .forEach(item => {

                                    let searchText =
                                        item.dataset.search || '';

                                    if (searchText.includes(value)) {

                                        item.style.display = 'block';
                                        hasVisibleItems = true;

                                    } else {

                                        item.style.display = 'none';
                                    }
                                });

                            // SHOW/HIDE CATEGORY
                            category.style.display =
                                hasVisibleItems ?
                                'block' :
                                'none';
                        });
                });

            // EXPAND / COLLAPSE
            function toggleMenu(id) {

                let section = document.getElementById('menu-' + id);
                let icon = document.getElementById('icon-' + id);

                section.classList.toggle('active');

                if (section.classList.contains('active')) {

                    icon.innerHTML = '−';

                } else {

                    icon.innerHTML = '+';
                }
            }

            // IMAGE SLIDER
            let sliders = {};

            function slideRight(id) {

                let slider = document.getElementById('slider-' + id);

                let total = slider.children.length;

                if (!sliders[id]) sliders[id] = 0;

                sliders[id] = (sliders[id] + 1) % total;

                slider.style.transform =
                    `translateX(-${sliders[id] * 100}%)`;
            }

            function slideLeft(id) {

                let slider = document.getElementById('slider-' + id);

                let total = slider.children.length;

                if (!sliders[id]) sliders[id] = 0;

                sliders[id] =
                    (sliders[id] - 1 + total) % total;

                slider.style.transform =
                    `translateX(-${sliders[id] * 100}%)`;
            }
        </script>
    @endif
</body>

</html>
