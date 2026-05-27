<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        {{-- SIDEBAR --}}
        <aside class="w-64 bg-white shadow-md p-5">

            <h2 class="text-xl font-bold text-red-500 mb-6">
                Admin Panel
            </h2>

            <ul class="space-y-3 text-gray-700">

                <li>
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-red-500">
                        Dashboard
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

            <h1 class="text-2xl font-bold mb-6">Admin Dashboard</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div class="bg-white p-4 shadow rounded">
                    <h3 class="text-gray-500">Total Owners</h3>
                    <p class="text-2xl font-bold text-red-500">
                        {{ $totalOwners }}
                    </p>
                </div>

                <div class="bg-white p-4 shadow rounded">
                    <h3 class="text-gray-500">Total Restaurants</h3>
                    <p class="text-2xl font-bold text-red-500">
                        {{ $totalRestaurants }}
                    </p>
                </div>

                <div class="bg-white p-4 shadow rounded">
                    <h3 class="text-gray-500">Platform Status</h3>
                    <p class="text-green-600 font-bold">Active</p>
                </div>

            </div>

        </main>

    </div>

</body>

</html>
