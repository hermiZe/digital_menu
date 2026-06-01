<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>{{ $restaurant->name }} Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
    {{-- DYNAMIC FAVICON --}}
    @if ($restaurant->logo)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $restaurant->logo) }}">
    @else
        <link rel="icon"
            href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍴</text></svg>">
    @endif
</head>

<body>

    @if (!$restaurant->is_active)
        {{-- DEACTIVATED --}}
        <div
            style="min-height:100vh;display:flex;align-items:center;
                justify-content:center;background:#f5f5f5;padding:20px;">
            <div
                style="text-align:center;background:white;padding:40px;
                    border-radius:24px;max-width:360px;width:100%;
                    box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <div style="font-size:48px;margin-bottom:16px;">🚫</div>
                <h1 style="font-size:20px;font-weight:800;color:#1f2937;margin-bottom:8px;" data-en="Menu Unavailable"
                    data-am="የምግብ ዝርዝር አልተገኘም">
                    Menu Unavailable
                </h1>
                <p style="color:#6b7280;font-size:14px;line-height:1.6;"
                    data-en="This restaurant's menu is currently unavailable. Please ask staff for assistance."
                    data-am="የዚህ ምግብ ቤት የምግብ ዝርዝር ለጊዜው አልተገኘም። እባክዎ ሰራተኞቹን ይጠይቁ።">
                    This restaurant's menu is currently unavailable.
                    Please ask staff for assistance.
                </p>
            </div>
        </div>
    @else
        @php
            $allCategories = $restaurant->categories->filter(function ($cat) {
                return $cat->menuItems->where('is_available', true)->count() > 0;
            });
            $allItems = $allCategories->flatMap(fn($c) => $c->menuItems->where('is_available', true));
            $hasItems = $allItems->count() > 0;
        @endphp

        {{-- TOP BAR --}}
        <div class="top-bar">

            {{-- RESTAURANT PROFILE --}}
            <div class="restaurant-profile" onclick="openModal()">

                @if ($restaurant->logo)
                    <img src="{{ asset('storage/' . $restaurant->logo) }}" class="profile-logo"
                        alt="{{ $restaurant->name }}">
                @else
                    <div class="profile-initial">
                        {{ strtoupper(substr($restaurant->name, 0, 1)) }}
                    </div>
                @endif

                <div class="profile-info">
                    <div class="profile-name">{{ $restaurant->name }}</div>
                    <div class="profile-tap-hint" data-en="Tap for details" data-am="ለዝርዝር ይንኩ">
                        Tap for details
                    </div>
                </div>

            </div>

            {{-- LANGUAGE TOGGLE --}}
            <div class="lang-toggle">
                <button class="lang-btn active" onclick="setLang('en', this)">EN</button>
                <button class="lang-btn" onclick="setLang('am', this)">አማ</button>
            </div>

        </div>

        {{-- RESTAURANT DETAIL MODAL --}}
        <div class="modal-overlay" id="modalOverlay" onclick="closeModalOutside(event)">
            <div class="modal-sheet">

                <div class="modal-handle"></div>

                @if ($restaurant->logo)
                    <img src="{{ asset('storage/' . $restaurant->logo) }}" class="modal-logo"
                        alt="{{ $restaurant->name }}">
                @else
                    <div class="modal-initial">
                        {{ strtoupper(substr($restaurant->name, 0, 1)) }}
                    </div>
                @endif

                <div class="modal-restaurant-name">{{ $restaurant->name }}</div>

                @if ($restaurant->location)
                    <div class="modal-location">
                        📍 {{ $restaurant->location }}
                    </div>
                @endif

                <div class="modal-divider"></div>

                @if ($restaurant->description)
                    <div class="modal-row">
                        <div class="modal-row-icon">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="modal-row-content">
                            <div class="modal-row-label" data-en="About" data-am="ስለ ምግብ ቤቱ">About</div>
                            <div class="modal-row-value">{{ $restaurant->description }}</div>
                        </div>
                    </div>
                @endif

                @if ($restaurant->phone)
                    <div class="modal-row">
                        <div class="modal-row-icon">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div class="modal-row-content">
                            <div class="modal-row-label" data-en="Phone" data-am="ስልክ">Phone</div>
                            <div class="modal-row-value">
                                <a href="tel:{{ $restaurant->phone }}">{{ $restaurant->phone }}</a>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($restaurant->opening_hours)
                    <div class="modal-row">
                        <div class="modal-row-icon">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="modal-row-content">
                            <div class="modal-row-label" data-en="Opening Hours" data-am="የሥራ ሰዓት">Opening Hours</div>
                            <div class="modal-row-value">{{ $restaurant->opening_hours }}</div>
                        </div>
                    </div>
                @endif

                @if ($restaurant->website)
                    <div class="modal-row">
                        <div class="modal-row-icon">
                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9" />
                            </svg>
                        </div>
                        <div class="modal-row-content">
                            <div class="modal-row-label" data-en="Website" data-am="ድህረ-ገጽ">Website</div>
                            <div class="modal-row-value">
                                <a href="{{ $restaurant->website }}" target="_blank">
                                    {{ $restaurant->website }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($restaurant->branches)
                    <div class="modal-row">
                        <div class="modal-row-icon">
                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            </svg>
                        </div>
                        <div class="modal-row-content">
                            <div class="modal-row-label" data-en="Branches" data-am="ቅርንጫፎች">Branches</div>
                            <div class="modal-row-value" style="white-space: pre-line;">{{ $restaurant->branches }}
                            </div>
                        </div>
                    </div>
                @endif

                {{-- SOCIAL LINKS --}}
                @if ($restaurant->instagram || $restaurant->tiktok)
                    <div class="modal-divider"></div>
                    <div class="modal-social-row">

                        @if ($restaurant->instagram)
                            <a href="{{ $restaurant->instagram }}" target="_blank" class="social-btn">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                                    <circle cx="12" cy="12" r="4" />
                                    <circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" />
                                </svg>
                                Instagram
                            </a>
                        @endif

                        @if ($restaurant->tiktok)
                            <a href="{{ $restaurant->tiktok }}" target="_blank" class="social-btn">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.95a8.18 8.18 0 004.78 1.52V7.03a4.85 4.85 0 01-1.01-.34z" />
                                </svg>
                                TikTok
                            </a>
                        @endif

                    </div>
                @endif

                <button class="modal-close-btn" onclick="closeModal()" data-en="Close" data-am="ዝጋ">
                    Close
                </button>

            </div>
        </div>

        @if (!$hasItems)

            {{-- FULL EMPTY STATE --}}
            <div class="empty-state" style="margin-top: 60px;">
                <div class="empty-icon">🍽️</div>
                <div class="empty-title" data-en="Menu Coming Soon" data-am="የምግብ ዝርዝር በቅርቡ ይመጣል">
                    Menu Coming Soon
                </div>
                <div class="empty-text" data-en="This restaurant hasn't added any items yet. Check back later!"
                    data-am="ይህ ምግብ ቤት እስካሁን ምንም ምግብ አልጨመረም። ቆይተው ይሞክሩ!">
                    This restaurant hasn't added any items yet.<br>Check back later!
                </div>
            </div>
        @else
            {{-- SEARCH + FILTER --}}
            <div class="search-section">

                {{-- SEARCH INPUT --}}
                <div class="search-wrapper">
                    <svg class="search-icon" width="16" height="16" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" id="searchInput" class="search-input"
                        data-placeholder-en="Search menu items..." data-placeholder-am="ምግቦችን ይፈልጉ..."
                        placeholder="Search menu items...">
                </div>

                {{-- PRICE SORT --}}
                <div class="filter-row">
                    <span class="filter-label" data-en="Sort:" data-am="ደርድር:">Sort:</span>
                    <select id="priceSort" class="price-sort">
                        <option value="" data-en="Default" data-am="ነባሪ">Default</option>
                        <option value="asc" data-en="Price: Low to High" data-am="ዋጋ: ከዝቅተኛ ወደ ከፍተኛ">
                            Price: Low to High
                        </option>
                        <option value="desc" data-en="Price: High to Low" data-am="ዋጋ: ከፍተኛ ወደ ዝቅተኛ">
                            Price: High to Low
                        </option>
                    </select>
                </div>

                {{-- BUDGET FILTER --}}
                <div class="budget-row" id="budgetRow">
                    <button class="budget-btn active" data-budget="" onclick="setBudget('', this)" data-en="All"
                        data-am="ሁሉም">All</button>
                    <button class="budget-btn" data-budget="200" onclick="setBudget('200', this)">
                        &lt;200 ETB
                    </button>
                    <button class="budget-btn" data-budget="500" onclick="setBudget('500', this)">
                        &lt;500 ETB
                    </button>
                    <button class="budget-btn" data-budget="1000" onclick="setBudget('1000', this)">
                        &lt;1000 ETB
                    </button>
                    <button class="budget-btn" data-budget="2000" onclick="setBudget('2000', this)">
                        &lt;2000 ETB
                    </button>
                    <button class="budget-btn" data-budget="2000+" onclick="setBudget('2000+', this)">
                        &gt;2000 ETB
                    </button>
                </div>

            </div>

            {{-- CATEGORY TABS --}}
            <div class="category-tabs">

                <button class="tab-btn active" data-tab="all" onclick="switchTab('all', this)" data-en="All"
                    data-am="ሁሉም">
                    All
                    <span class="tab-count">{{ $allItems->count() }}</span>
                </button>

                @foreach ($allCategories as $cat)
                    <button class="tab-btn" data-tab="cat{{ $cat->id }}"
                        onclick="switchTab('cat{{ $cat->id }}', this)">
                        {{ $cat->name }}
                        <span class="tab-count">
                            {{ $cat->menuItems->where('is_available', true)->count() }}
                        </span>
                    </button>
                @endforeach

            </div>

            {{-- VIEW TOGGLE --}}
            <div class="view-toggle-bar">
                <span class="view-toggle-label" data-en="View:" data-am="እይታ:">View:</span>
                <div class="view-btns">
                    {{-- GRID symbol --}}
                    <button class="view-btn active" onclick="setView('grid', this)" title="Grid view">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="8" height="8" rx="1" />
                            <rect x="13" y="3" width="8" height="8" rx="1" />
                            <rect x="3" y="13" width="8" height="8" rx="1" />
                            <rect x="13" y="13" width="8" height="8" rx="1" />
                        </svg>
                    </button>

                    {{-- LIST symbol --}}
                    <button class="view-btn" onclick="setView('list', this)" title="List view">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <line x1="3" y1="6" x2="21" y2="6" />
                            <line x1="3" y1="12" x2="21" y2="12" />
                            <line x1="3" y1="18" x2="21" y2="18" />
                        </svg>
                    </button>

                </div>
            </div>

            {{-- CONTENT --}}
            <div class="content">

                {{-- NO RESULTS --}}
                <div class="no-results" id="noResults">
                    <div class="empty-icon">🔍</div>
                    <div class="empty-title" data-en="No items found" data-am="ምንም አልተገኘም">No items found</div>
                    <div class="empty-text" data-en="Try a different search or filter" data-am="ሌላ ፍለጋ ይሞክሩ">Try a
                        different search or filter</div>
                </div>

                {{-- ALL TAB --}}
                <div id="tab-all">
                    @foreach ($allCategories as $cat)
                        <div class="section-title">{{ $cat->name }}</div>

                        {{-- GRID --}}
                        <div class="grid-view items-container" data-view-target>
                            @foreach ($cat->menuItems->where('is_available', true) as $item)
                                <div class="grid-card menu-item-card" data-name="{{ strtolower($item->name) }}"
                                    data-price="{{ $item->price }}" data-cat="{{ strtolower($cat->name) }}">

                                    @if ($item->images->first())
                                        <img src="{{ asset('storage/' . $item->images->first()->image_path) }}"
                                            class="grid-card-image" alt="{{ $item->name }}">
                                    @else
                                        <div class="grid-card-no-image">🍴</div>
                                    @endif

                                    <div class="grid-card-body">
                                        <div class="grid-card-name">{{ $item->name }}</div>
                                        <div>
                                            @if ($item->ingredients)
                                                <div class="list-card-ingredients">
                                                    {{ $item->ingredients }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="grid-card-price">
                                            {{ number_format($item->price, 2) }} ETB
                                        </div>
                                        <div class="grid-card-footer">
                                            @if ($item->video_link)
                                                <a href="{{ $item->video_link }}" target="_blank" class="tiktok-btn"
                                                    title="Watch video">
                                                    <svg width="14" height="14" viewBox="0 0 24 24"
                                                        fill="#1f2937">
                                                        <path
                                                            d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.95a8.18 8.18 0 004.78 1.52V7.03a4.85 4.85 0 01-1.01-.34z" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>

                        {{-- LIST (hidden by default) --}}
                        <div class="list-view items-container" data-view-target style="display:none;">
                            @foreach ($cat->menuItems->where('is_available', true) as $item)
                                <div class="list-card menu-item-card" data-name="{{ strtolower($item->name) }}"
                                    data-price="{{ $item->price }}" data-cat="{{ strtolower($cat->name) }}">

                                    @if ($item->images->first())
                                        <img src="{{ asset('storage/' . $item->images->first()->image_path) }}"
                                            class="list-card-image" alt="{{ $item->name }}">
                                    @else
                                        <div class="list-card-no-image">🍴</div>
                                    @endif

                                    <div class="list-card-body">
                                        <div>
                                            <div class="list-card-name">{{ $item->name }}</div>
                                            @if ($item->ingredients)
                                                <div class="list-card-ingredients">
                                                    {{ $item->ingredients }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="list-card-footer">
                                            <span class="list-card-price">
                                                {{ number_format($item->price, 2) }} ETB
                                            </span>
                                            @if ($item->video_link)
                                                <a href="{{ $item->video_link }}" target="_blank" class="tiktok-btn"
                                                    title="Watch video">
                                                    <svg width="14" height="14" viewBox="0 0 24 24"
                                                        fill="#1f2937">
                                                        <path
                                                            d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.95a8.18 8.18 0 004.78 1.52V7.03a4.85 4.85 0 01-1.01-.34z" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                {{-- INDIVIDUAL CATEGORY TABS --}}
                @foreach ($allCategories as $cat)
                    <div id="tab-cat{{ $cat->id }}" style="display:none;">

                        {{-- GRID --}}
                        <div class="grid-view items-container" data-view-target>
                            @foreach ($cat->menuItems->where('is_available', true) as $item)
                                <div class="grid-card menu-item-card" data-name="{{ strtolower($item->name) }}"
                                    data-price="{{ $item->price }}" data-cat="{{ strtolower($cat->name) }}">

                                    @if ($item->images->first())
                                        <img src="{{ asset('storage/' . $item->images->first()->image_path) }}"
                                            class="grid-card-image" alt="{{ $item->name }}">
                                    @else
                                        <div class="grid-card-no-image">🍴</div>
                                    @endif

                                    <div class="grid-card-body">
                                        <div class="grid-card-name">{{ $item->name }}</div>
                                        <div>
                                            @if ($item->ingredients)
                                                <div class="list-card-ingredients">
                                                    {{ $item->ingredients }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="grid-card-price">
                                            {{ number_format($item->price, 2) }} ETB
                                        </div>
                                        <div class="grid-card-footer">

                                            @if ($item->video_link)
                                                <a href="{{ $item->video_link }}" target="_blank" class="tiktok-btn"
                                                    title="Watch video">
                                                    <svg width="14" height="14" viewBox="0 0 24 24"
                                                        fill="#1f2937">
                                                        <path
                                                            d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.95a8.18 8.18 0 004.78 1.52V7.03a4.85 4.85 0 01-1.01-.34z" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>

                        {{-- LIST --}}
                        <div class="list-view items-container" data-view-target style="display:none;">
                            @foreach ($cat->menuItems->where('is_available', true) as $item)
                                <div class="list-card menu-item-card" data-name="{{ strtolower($item->name) }}"
                                    data-price="{{ $item->price }}" data-cat="{{ strtolower($cat->name) }}">

                                    @if ($item->images->first())
                                        <img src="{{ asset('storage/' . $item->images->first()->image_path) }}"
                                            class="list-card-image" alt="{{ $item->name }}">
                                    @else
                                        <div class="list-card-no-image">🍴</div>
                                    @endif

                                    <div class="list-card-body">
                                        <div>
                                            <div class="list-card-name">{{ $item->name }}</div>
                                            @if ($item->ingredients)
                                                <div class="list-card-ingredients">
                                                    {{ $item->ingredients }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="list-card-footer">
                                            <span class="list-card-price">
                                                {{ number_format($item->price, 2) }} ETB
                                            </span>
                                            @if ($item->video_link)
                                                <a href="{{ $item->video_link }}" target="_blank" class="tiktok-btn"
                                                    title="Watch video">
                                                    <svg width="14" height="14" viewBox="0 0 24 24"
                                                        fill="#1f2937">
                                                        <path
                                                            d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.95a8.18 8.18 0 004.78 1.52V7.03a4.85 4.85 0 01-1.01-.34z" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>

                    </div>
                @endforeach

            </div>

        @endif

        {{-- POWERED BY --}}
        <div class="powered-by">
            Powered by <span>Yene Digital Menu</span>
        </div>

    @endif
    <script src="{{ asset('js/menu.js') }}"></script>
</body>

</html>
