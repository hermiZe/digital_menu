<!DOCTYPE html>
<html>

<head>
    <title>@yield('title', 'Dashboard') — Admin Panel</title>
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
            <div class="p-5 border-b flex-shrink-0">
                <h2 class="text-xl font-bold text-red-500">Admin Panel</h2>
                <p class="text-xs text-gray-400 mt-1">Platform Management</p>
            </div>

            {{-- NAV LINKS — takes all available space, scrolls if needed --}}
            <nav style="flex: 1; overflow-y: auto; padding: 20px;">
                <ul class="space-y-1">

                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                                   {{ request()->routeIs('admin.dashboard')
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
                        <a href="{{ route('admin.owners.index') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                                   {{ request()->routeIs('admin.owners.*')
                                       ? 'bg-red-50 text-red-500 font-semibold'
                                       : 'text-gray-600 hover:bg-gray-50 hover:text-red-500' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Owners
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.restaurants.index') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                                   {{ request()->routeIs('admin.restaurants.*')
                                       ? 'bg-red-50 text-red-500 font-semibold'
                                       : 'text-gray-600 hover:bg-gray-50 hover:text-red-500' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            Restaurants
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.menuitems.index') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                                   {{ request()->routeIs('admin.menuitems.*')
                                       ? 'bg-red-50 text-red-500 font-semibold'
                                       : 'text-gray-600 hover:bg-gray-50 hover:text-red-500' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Menu Items
                        </a>
                    </li>

                </ul>
            </nav>

            {{-- BOTTOM: ADMIN INFO + LOGOUT — always pinned to bottom --}}
            <div class="p-5 border-t flex-shrink-0">

                <p class="text-xs text-gray-400 mb-1">Logged in as</p>
                <p class="text-sm font-medium text-gray-700 mb-3 truncate">
                    {{ Auth::user()->name }}
                </p>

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
