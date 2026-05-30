@extends('owner.layout')

@section('title', 'My Profile')

@section('content')

    <h1 class="text-2xl font-bold mb-6">My Profile</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- LEFT: UPDATE NAME --}}
        <div class="bg-white shadow rounded-lg p-6">

            <h2 class="text-lg font-semibold text-gray-700 mb-1">
                Display Name
            </h2>
            <p class="text-sm text-gray-400 mb-5">
                Update the name shown in your dashboard
            </p>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success') && !session('open_password'))
                <div
                    class="mb-4 bg-green-100 border border-green-400
                            text-green-700 px-4 py-3 rounded text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('owner.profile.name') }}">
                @csrf
                @method('PATCH')

                {{-- CURRENT EMAIL (READ ONLY) --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">
                        Email Address
                    </label>
                    <input type="text" value="{{ Auth::user()->email }}"
                        class="w-full border border-gray-200 rounded px-3 py-2
                               bg-gray-50 text-gray-400 text-sm"
                        disabled>
                    <p class="text-xs text-gray-400 mt-1">
                        Email cannot be changed
                    </p>
                </div>

                {{-- NAME --}}
                <div class="mb-5">
                    <label class="block text-sm text-gray-600 mb-1">
                        Display Name
                    </label>
                    <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                        class="w-full border border-gray-300 rounded px-3 py-2
                               focus:outline-none focus:border-red-500
                               @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-red-500 text-white py-2 rounded
                           hover:bg-red-600 font-medium">
                    Update Name
                </button>

            </form>

        </div>

        {{-- RIGHT: CHANGE PASSWORD --}}
        <div class="bg-white shadow rounded-lg p-6">

            <h2 class="text-lg font-semibold text-gray-700 mb-1">
                Change Password
            </h2>
            <p class="text-sm text-gray-400 mb-5">
                Choose a strong password of at least 8 characters
            </p>

            {{-- PASSWORD SUCCESS MESSAGE --}}
            @if (session('success') && session('open_password'))
                <div
                    class="mb-4 bg-green-100 border border-green-400
                            text-green-700 px-4 py-3 rounded text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('owner.profile.password') }}">
                @csrf
                @method('PATCH')

                {{-- CURRENT PASSWORD --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">
                        Current Password
                    </label>
                    <input type="password" name="current_password"
                        class="w-full border border-gray-300 rounded px-3 py-2
                               focus:outline-none focus:border-red-500
                               @error('current_password') border-red-500 @enderror">
                    @error('current_password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NEW PASSWORD --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">
                        New Password
                    </label>
                    <input type="password" name="password"
                        class="w-full border border-gray-300 rounded px-3 py-2
                               focus:outline-none focus:border-red-500
                               @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- CONFIRM PASSWORD --}}
                <div class="mb-5">
                    <label class="block text-sm text-gray-600 mb-1">
                        Confirm New Password
                    </label>
                    <input type="password" name="password_confirmation"
                        class="w-full border border-gray-300 rounded px-3 py-2
                               focus:outline-none focus:border-red-500">
                </div>

                <button type="submit"
                    class="w-full bg-red-500 text-white py-2 rounded
                           hover:bg-red-600 font-medium">
                    Update Password
                </button>

            </form>

        </div>

    </div>

@endsection
