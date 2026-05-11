@extends('owner.layout')

@section('content')
    <div class="max-w-2xl mx-auto">

        <div class="bg-white shadow rounded p-6">

            <h1 class="text-2xl font-bold mb-6">
                Restaurant QR Code
            </h1>

            @if ($restaurant)
                <div class="flex flex-col items-center">

                    {{-- QR PREVIEW --}}
                    <div class="mb-5">

                        {!! QrCode::size(250)->generate(route('restaurant.public', $restaurant->slug)) !!}

                    </div>

                    {{-- RESTAURANT NAME --}}
                    <h2 class="text-xl font-semibold mb-2">
                        {{ $restaurant->name }}
                    </h2>

                    {{-- PUBLIC URL --}}
                    <p class="text-gray-500 mb-6 text-center">
                        {{ route('restaurant.public', $restaurant->slug) }}
                    </p>

                    {{-- DOWNLOAD BUTTON --}}
                    <a href="{{ route('qr.download', $restaurant->id) }}"
                        class="bg-green-500 text-white px-5 py-2 rounded hover:bg-green-600">
                        Download QR
                    </a>

                </div>
            @else
                <div class="text-red-500">
                    No restaurant found.
                </div>
            @endif

        </div>

    </div>
@endsection
