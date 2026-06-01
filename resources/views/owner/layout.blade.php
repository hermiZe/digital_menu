<!DOCTYPE html>
<html>

<head>
    <title>@yield('title', 'Dashboard') My Restaurant</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍽️</text></svg>">
</head>

<body class="bg-gray-100 overflow-hidden">

    <div class="flex" style="height: 100vh;">

        {{-- SIDEBAR --}}
        <aside class="w-64 bg-white shadow-md flex-shrink-0"
            style="height: 100vh; display: flex; flex-direction: column;">

            {{-- BRAND --}}
            @php $sidebarRestaurant = auth()->user()->restaurant; @endphp

            <div class="p-5 border-b flex-shrink-0">

                @if ($sidebarRestaurant && $sidebarRestaurant->logo)
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full flex-shrink-0
                                    overflow-hidden border-2 border-red-100">
                            <img src="{{ asset('storage/' . $sidebarRestaurant->logo) }}"
                                class="w-full h-full object-cover">
                        </div>
                        {{-- <div class="min-w-0">
                            <h2 class="text-sm font-bold text-gray-800 leading-tight truncate">
                                {{ $sidebarRestaurant->name }}
                            </h2>
                            <p class="text-xs text-gray-400">Owner Panel</p>
                        </div> --}}
                    </div>
                @elseif ($sidebarRestaurant)
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full bg-red-100 text-red-500
                                    flex-shrink-0 flex items-center justify-center
                                    font-bold text-lg">
                            {{ strtoupper(substr($sidebarRestaurant->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-sm font-bold text-gray-800 leading-tight truncate">
                                {{ $sidebarRestaurant->name }}
                            </h2>
                            <p class="text-xs text-gray-400">Owner Panel</p>
                        </div>
                    </div>
                @else
                    <div>
                        <h2 class="text-xl font-bold text-red-500">My Restaurant</h2>
                        <p class="text-xs text-gray-400 mt-1">Owner Panel</p>
                    </div>
                @endif

            </div>

            {{-- NAV LINKS — takes all available space, scrolls if needed --}}
            <nav style="flex: 1; overflow-y: auto; padding: 20px;">
                <ul class="space-y-1">

                    <li>
                        <a href="{{ route('owner.dashboard') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                                   {{ request()->routeIs('owner.dashboard')
                                       ? 'bg-red-50 text-red-500 font-semibold'
                                       : 'text-gray-600 hover:bg-gray-50 hover:text-red-500' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('owner.restaurant.index') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                                   {{ request()->routeIs('owner.restaurant.*')
                                       ? 'bg-red-50 text-red-500 font-semibold'
                                       : 'text-gray-600 hover:bg-gray-50 hover:text-red-500' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            Restaurant
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('owner.category.index') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                                   {{ request()->routeIs('owner.category.*')
                                       ? 'bg-red-50 text-red-500 font-semibold'
                                       : 'text-gray-600 hover:bg-gray-50 hover:text-red-500' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                            </svg>
                            Categories
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('owner.menu.index') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                                   {{ request()->routeIs('owner.menu.*')
                                       ? 'bg-red-50 text-red-500 font-semibold'
                                       : 'text-gray-600 hover:bg-gray-50 hover:text-red-500' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Menu Items
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('owner.qr.index') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                                   {{ request()->routeIs('owner.qr.*')
                                       ? 'bg-red-50 text-red-500 font-semibold'
                                       : 'text-gray-600 hover:bg-gray-50 hover:text-red-500' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h2M4 12h2m0 0V8m0 4v4m0 0h4M4 4h4v4H4V4zm12 0h4v4h-4V4zM4 16h4v4H4v-4z" />
                            </svg>
                            QR Code
                        </a>
                    </li>

                    @if ($sidebarRestaurant)
                        <li class="pt-2 mt-2 border-t">
                            <a href="{{ route('restaurant.public', $sidebarRestaurant->slug) }}" target="_blank"
                                class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                                       text-gray-600 hover:bg-gray-50 hover:text-red-500">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                                View Public Menu
                            </a>
                        </li>
                    @endif

                </ul>
            </nav>

            {{-- BOTTOM: USER INFO + LOGOUT — always pinned to bottom --}}
            <div class="p-5 border-t flex-shrink-0">

                <p class="text-xs text-gray-400 mb-1">Logged in as</p>

                {{-- PROFILE LINK --}}
                <a href="{{ route('owner.profile') }}"
                    class="block text-sm font-medium mb-3 truncate
               {{ request()->routeIs('owner.profile') ? 'text-red-500' : 'text-gray-700 hover:text-red-500' }}">
                    {{ auth()->user()->name }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left text-sm text-red-500
                   hover:text-red-700 font-semibold">
                        Logout
                    </button>
                </form>

            </div>

        </aside>

        {{-- MAIN CONTENT --}}
        <main style="flex: 1; overflow-y: auto; padding: 24px;">

            {{-- FLASH MESSAGES --}}
            @if (session('success'))
                <div
                    class="mb-4 bg-green-100 border border-green-400
                            text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div
                    class="mb-4 bg-red-100 border border-red-400
                            text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('info'))
                <div
                    class="mb-4 bg-blue-100 border border-blue-400
                            text-blue-700 px-4 py-3 rounded">
                    {{ session('info') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</body>

</html>
