@extends('owner.layout')

@section('content')
    <h2 class="text-xl font-bold mb-4">Create Restaurant</h2>

    <form method="POST" action="{{ route('owner.restaurant.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- NAME --}}
        <input type="text" name="name" placeholder="Restaurant Name" class="border p-2 w-full mb-3" required>

        {{-- LOCATION --}}
        <input type="text" name="location" placeholder="Location" class="border p-2 w-full mb-3" required>

        {{-- DESCRIPTION --}}
        <textarea name="description" placeholder="Description" class="border p-2 w-full mb-3"></textarea>
        <input type="file" name="logo">

        <button type="submit">Save</button>
    </form>
@endsection
