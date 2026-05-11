<!DOCTYPE html>
<html>

<head>
    <title>Owner Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        {{-- SIDEBAR --}}
        <aside class="w-64 bg-white shadow-md p-5">

            <h2 class="text-xl font-bold text-red-500 mb-6">
                My Restaurant
            </h2>

            <ul class="space-y-3 text-gray-700">

                <li>
                    <a href="/owner/dashboard" class="hover:text-red-500">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="/owner/restaurant" class="hover:text-red-500">
                        Restaurant
                    </a>
                </li>

                <li>
                    <a href="/owner/categories" class="hover:text-red-500">
                        Categories
                    </a>
                </li>

                <li>
                    <a href="/owner/menu" class="hover:text-red-500">
                        Menu Items
                    </a>
                </li>

                <li>

                    @php
                        $restaurant = auth()->user()->restaurant;
                    @endphp

                    @if ($restaurant)
                        <a href="{{ route('restaurant.public', $restaurant->slug) }}" target="_blank"
                            class="hover:text-red-500">

                            View Menu

                        </a>
                    @endif

                </li>
                <li>
                    <a href="{{ route('owner.qr.index') }}" class="hover:text-red-500">
                        QR Code
                    </a>
                </li>
                {{-- LOGOUT --}}
                <li class="pt-6">

                    <form method="POST" action="{{ route('logout') }}">

                        @csrf

                        <button type="submit" class="text-red-500 hover:text-red-700 font-semibold">

                            Logout

                        </button>

                    </form>

                </li>
            </ul>

        </aside>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 p-6">

            @yield('content')

        </main>

    </div>

</body>

</html>
