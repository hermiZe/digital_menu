@extends('owner.layout')

@section('content')
    <h2 class="text-xl font-bold mb-4">Create Category</h2>

    <form method="POST" action="{{ route('owner.category.store') }}">
        @csrf

        <input type="text" name="name" placeholder="Category Name" class="border p-2 w-full mb-3" required>


        <button type="submit">Save</button>
    </form>
@endsection
