{{-- <x-app-layout>
    {{-- 1. HEADER SECTION --}}
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Owner Dashboard') }}
    </h2>
</x-slot>

<div class="py-12">

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- 2. SUCCESS NOTIFICATION --}}
        @if (session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
            <div class="p-8">

                {{-- 3. DATA FETCHING --}}
                @php
                    $restaurant = Auth::user()->restaurant;
                @endphp

                @if ($restaurant)
                    {{-- 4. STATE: RESTAURANT EXISTS (Management View) --}}
                    <div
                        class="flex flex-col md:flex-row justify-between items-start md:items-center border-b pb-6 mb-8">
                        <div>
                            <h1 class="text-3xl font-extrabold text-gray-900">{{ $restaurant->name }}</h1>
                            <p class="text-gray-500 mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ $restaurant->location ?? 'Addis Ababa, Ethiopia' }}
                            </p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <span
                                class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                Restaurant Account Active
                            </span>
                        </div>
                    </div>

                    {{-- ACTION CARDS --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div
                            class="group bg-white border border-gray-200 p-6 rounded-xl hover:border-blue-500 hover:shadow-lg transition-all duration-300">
                            <div
                                class="bg-blue-50 w-12 h-12 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                                <svg class="w-6 h-6 text-blue-600 group-hover:text-white" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M4 6h16M4 12h16M4 18h7" />
                                </svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-800">Menu Management</h4>
                            <p class="text-sm text-gray-600 mt-2">Create categories and add your food items with
                                prices.</p>
                            <a href="#"
                                class="mt-4 inline-block text-blue-600 font-semibold text-sm hover:text-blue-800">Start
                                Adding Food →</a>
                        </div>

                        <div
                            class="group bg-white border border-gray-200 p-6 rounded-xl hover:border-blue-500 hover:shadow-lg transition-all duration-300">
                            <div
                                class="bg-purple-50 w-12 h-12 rounded-lg flex items-center justify-center mb-4 group-hover:bg-purple-600 transition-colors">
                                <svg class="w-6 h-6 text-purple-600 group-hover:text-white" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                </svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-800">Generate QR</h4>
                            <p class="text-sm text-gray-600 mt-2">Get your unique QR code to print for your
                                restaurant tables.</p>
                            <a href="#"
                                class="mt-4 inline-block text-purple-600 font-semibold text-sm hover:text-purple-800">Download
                                QR →</a>
                        </div>

                        <div
                            class="group bg-white border border-gray-200 p-6 rounded-xl hover:border-blue-500 hover:shadow-lg transition-all duration-300">
                            <div
                                class="bg-gray-50 w-12 h-12 rounded-lg flex items-center justify-center mb-4 group-hover:bg-gray-600 transition-colors">
                                <svg class="w-6 h-6 text-gray-600 group-hover:text-white" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-800">Shop Settings</h4>
                            <p class="text-sm text-gray-600 mt-2">Update your restaurant address, contact info, or
                                logo.</p>
                            <a href="#"
                                class="mt-4 inline-block text-gray-600 font-semibold text-sm hover:text-gray-800">Edit
                                Details →</a>
                        </div>
                    </div>
                @else
                    {{-- 5. STATE: NO RESTAURANT (Onboarding View) --}}
                    <div
                        class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-xl overflow-hidden relative">

                        {{-- Decorative top bar for a touch of class --}}
                        <div
                            class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-amber-400 via-indigo-600 to-amber-400">
                        </div>

                        <div class="px-6">

                            {{-- FORCED MASSIVE & CATCHY WELCOME TEXT --}}
                            <div style="margin-bottom: 3rem; text-align: center;">
                                <h1
                                    style="font-size: 80px; font-weight: 900; line-height: 0.9; letter-spacing: -5px; margin: 0; color: #111827;">
                                    Welcome to
                                </h1>
                                <h1
                                    style="font-size: 80px; font-weight: 900; line-height: 1; letter-spacing: -5px; margin: 0; 
               background: linear-gradient(to right, #f97316, #f59e0b, #fbbf24);
               -webkit-background-clip: text;
               -webkit-text-fill-color: transparent;">
                                    Digital Menu!
                                </h1>
                            </div>

                            {{-- ATTRACTIVE SUB-TEXT (Elegant, not a giant title) --}}
                            <p
                                class="mt-6 text-lg md:text-xl text-gray-500 max-w-2xl mx-auto leading-relaxed italic font-medium">
                                "The future of dining starts here. Every great experience begins with a digital
                                identity.
                                Build yours today and connect with your customers like never before."
                            </p>

                            {{-- CENTERED ACTION BUTTON --}}
                            <div class="mt-12 flex justify-center">
                                <a href="{{ route('restaurants.create') }}"
                                    style="background-color: #f59e0b !important; 
                           color: #000000 !important; 
                           padding: 18px 45px !important; 
                           border-radius: 9999px !important; 
                           display: inline-flex !important; 
                           align-items: center !important;
                           font-weight: 900 !important; 
                           font-size: 1.1rem !important;
                           letter-spacing: 0.05em !important;
                           text-decoration: none !important; 
                           box-shadow: 0 20px 25px -5px rgba(245, 158, 11, 0.4) !important;
                           transition: all 0.3s ease !important;"
                                    onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 25px 30px -5px rgba(245, 158, 11, 0.5)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 20px 25px -5px rgba(245, 158, 11, 0.4)';">
                                    SET UP MY RESTAURANT PROFILE
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>

</x-app-layout> --}}
