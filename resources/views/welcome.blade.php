<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Menu Platform</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        .hero-bg {
            background:
                linear-gradient(rgba(0, 0, 0, 0.55),
                    rgba(0, 0, 0, 0.55)),
                url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?q=80&w=1600');
            background-size: cover;
            background-position: center;
        }

        .glass {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.08);
        }
    </style>
</head>

<body class="bg-white text-gray-800">

    {{-- HERO SECTION --}}
    <section class="hero-bg min-h-screen flex flex-col">

        {{-- NAVBAR --}}
        <nav class="flex justify-between items-center px-6 lg:px-16 py-6">

            {{-- LOGO --}}
            <div class="text-white text-2xl font-bold">
                DigitalMenu
            </div>

            {{-- NAV BUTTONS --}}
            <div class="flex gap-4">

                @auth

                    <a href="{{ url('owner/dashboard') }}"
                        class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-xl transition shadow-lg">

                        Dashboard

                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="glass border border-white/20 text-white px-5 py-2 rounded-xl hover:bg-white/10 transition">

                        Login

                    </a>

                    <a href="{{ route('register') }}"
                        class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-xl transition shadow-lg">

                        Sign Up

                    </a>

                @endauth

            </div>

        </nav>

        {{-- HERO CONTENT --}}
        <div class="flex-1 flex items-center">

            <div class="max-w-7xl mx-auto px-6 lg:px-16 grid lg:grid-cols-2 gap-12 items-center">

                {{-- LEFT CONTENT --}}
                <div>

                    <span class="bg-red-500/20 text-red-200 px-4 py-2 rounded-full text-sm border border-red-300/20">
                        Smart QR Menu Platform
                    </span>

                    <h1 class="text-5xl lg:text-7xl font-bold text-white leading-tight mt-6">

                        Modern Digital Menu
                        <span class="text-red-400">
                            For Restaurants
                        </span>

                    </h1>

                    <p class="text-gray-200 text-lg mt-6 leading-relaxed max-w-2xl">

                        Create beautiful restaurant menus, generate QR codes,
                        and allow customers to browse your menu instantly
                        from their phones.

                    </p>

                    {{-- ACTIONS --}}
                    <div class="flex flex-wrap gap-4 mt-10">

                        <a href="{{ route('register') }}"
                            class="bg-red-500 hover:bg-red-600 text-white px-8 py-4 rounded-2xl text-lg font-semibold transition shadow-xl">

                            Get Started

                        </a>

                        <a href="#features"
                            class="bg-white/10 border border-white/20 hover:bg-white/20 text-white px-8 py-4 rounded-2xl text-lg transition">

                            Explore Features

                        </a>

                    </div>

                </div>

                {{-- RIGHT CONTENT --}}
                <div class="hidden lg:flex justify-center">

                    <div class="glass rounded-3xl p-6 shadow-2xl border border-white/10 w-[420px]">

                        {{-- PHONE MOCKUP --}}
                        <div class="bg-white rounded-3xl overflow-hidden shadow-2xl">

                            {{-- HEADER --}}
                            <div class="bg-red-500 text-white p-6 text-center">

                                <div
                                    class="w-20 h-20 bg-white rounded-full mx-auto mb-4 flex items-center justify-center">

                                    🍽️

                                </div>

                                <h2 class="text-2xl font-bold">
                                    Bella Restaurant
                                </h2>

                                <p class="text-red-100 text-sm mt-1">
                                    Delicious food for everyone
                                </p>

                            </div>

                            {{-- MENU LIST --}}
                            <div class="p-5 space-y-4">

                                <div class="flex justify-between items-center border-b pb-3">

                                    <div>
                                        <h3 class="font-semibold">
                                            Burger Deluxe
                                        </h3>

                                        <p class="text-sm text-gray-500">
                                            Beef, cheese, tomato
                                        </p>
                                    </div>

                                    <span class="text-red-500 font-bold">
                                        250 ETB
                                    </span>

                                </div>

                                <div class="flex justify-between items-center border-b pb-3">

                                    <div>
                                        <h3 class="font-semibold">
                                            Pizza Special
                                        </h3>

                                        <p class="text-sm text-gray-500">
                                            Mozzarella, olives
                                        </p>
                                    </div>

                                    <span class="text-red-500 font-bold">
                                        480 ETB
                                    </span>

                                </div>

                                <div class="flex justify-between items-center">

                                    <div>
                                        <h3 class="font-semibold">
                                            Pasta Alfredo
                                        </h3>

                                        <p class="text-sm text-gray-500">
                                            Creamy white sauce
                                        </p>
                                    </div>

                                    <span class="text-red-500 font-bold">
                                        320 ETB
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    {{-- FEATURES SECTION --}}
    <section id="features" class="py-24 bg-gray-50">

        <div class="max-w-7xl mx-auto px-6 lg:px-16">

            {{-- HEADER --}}
            <div class="text-center mb-16">

                <span class="text-red-500 font-semibold uppercase tracking-wider">
                    Features
                </span>

                <h2 class="text-4xl font-bold mt-3 text-gray-800">
                    Everything Restaurants Need
                </h2>

                <p class="text-gray-500 mt-4 max-w-2xl mx-auto">
                    Powerful tools for managing modern digital menus and
                    improving customer experience.
                </p>

            </div>

            {{-- FEATURES GRID --}}
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

                {{-- FEATURE --}}
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition duration-300">

                    <div
                        class="w-16 h-16 bg-red-100 text-red-500 rounded-2xl flex items-center justify-center text-3xl mb-6">

                        📱

                    </div>

                    <h3 class="text-xl font-bold mb-3">
                        QR Menus
                    </h3>

                    <p class="text-gray-500 leading-relaxed">
                        Generate QR codes instantly for customer access.
                    </p>

                </div>

                {{-- FEATURE --}}
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition duration-300">

                    <div
                        class="w-16 h-16 bg-red-100 text-red-500 rounded-2xl flex items-center justify-center text-3xl mb-6">

                        🍔

                    </div>

                    <h3 class="text-xl font-bold mb-3">
                        Menu Management
                    </h3>

                    <p class="text-gray-500 leading-relaxed">
                        Easily manage categories, food items, and pricing.
                    </p>

                </div>

                {{-- FEATURE --}}
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition duration-300">

                    <div
                        class="w-16 h-16 bg-red-100 text-red-500 rounded-2xl flex items-center justify-center text-3xl mb-6">

                        🖼️

                    </div>

                    <h3 class="text-xl font-bold mb-3">
                        Food Galleries
                    </h3>

                    <p class="text-gray-500 leading-relaxed">
                        Showcase beautiful food photos with sliders.
                    </p>

                </div>

                {{-- FEATURE --}}
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition duration-300">

                    <div
                        class="w-16 h-16 bg-red-100 text-red-500 rounded-2xl flex items-center justify-center text-3xl mb-6">

                        ⚡

                    </div>

                    <h3 class="text-xl font-bold mb-3">
                        Fast & Mobile
                    </h3>

                    <p class="text-gray-500 leading-relaxed">
                        Fully responsive and optimized for all devices.
                    </p>

                </div>

            </div>

        </div>

    </section>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-gray-400 py-8">

        <div class="max-w-7xl mx-auto px-6 lg:px-16 flex flex-col md:flex-row justify-between items-center gap-4">

            <p>
                © 2026 DigitalMenu Platform. All rights reserved.
            </p>

            <div class="flex gap-6">

                <a href="#" class="hover:text-white transition">
                    Privacy
                </a>

                <a href="#" class="hover:text-white transition">
                    Terms
                </a>

                <a href="#" class="hover:text-white transition">
                    Contact
                </a>

            </div>

        </div>

    </footer>

</body>

</html>
