@extends('owner.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Add Menu Item</h1>

    <form method="POST" action="{{ route('owner.menu.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT: MAIN FORM --}}
            <div class="lg:col-span-2 bg-white shadow rounded p-6">

                <h2 class="text-lg font-semibold mb-4 text-gray-700">
                    Item Information
                </h2>

                {{-- NAME --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Item Name</label>
                    <input type="text" name="name"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500"
                        required>
                </div>

                {{-- PRICE --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Price</label>
                    <input type="number" step="0.01" name="price"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500"
                        required>
                </div>

                {{-- CATEGORY --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Category</label>
                    <select name="category_id"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500"
                        required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- INGREDIENTS --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Ingredients</label>
                    <textarea name="ingredients" rows="3"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500"></textarea>
                </div>
                {{-- VIDEO LINK --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">
                        TikTok / Instagram Video Link
                        <span class="text-gray-400 font-normal">(optional)</span>
                    </label>
                    <input type="text" name="video_link" value="{{ old('video_link') }}"
                        placeholder="e.g. https://www.tiktok.com/@user/video/123"
                        class="w-full border border-gray-300 rounded px-3 py-2
               focus:outline-none focus:border-red-500">
                    <p class="text-xs text-gray-400 mt-1">
                        Customers can tap to watch this video from your TikTok or Instagram
                    </p>
                </div>

            </div>

            {{-- RIGHT: IMAGE + ACTION --}}
            <div class="bg-white shadow rounded p-6">

                <h2 class="text-lg font-semibold mb-4 text-gray-700">
                    Images & Action
                </h2>

                {{-- IMAGE UPLOAD --}}
                <div class="mb-6">
                    <label class="block text-sm text-gray-600 mb-1">
                        Upload Images
                    </label>

                    <input type="file" name="images[]" multiple id="imageInput"
                        class="w-full border border-gray-300 rounded px-3 py-2">
                    <div id="previewContainer" class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-3"></div>
                </div>

                {{-- SAVE BUTTON --}}
                <button type="submit" class="w-full bg-red-500 text-white py-2 rounded hover:bg-red-600">
                    Save Menu Item
                </button>

            </div>

        </div>

    </form>
@endsection
<script>
    document.getElementById('imageInput').addEventListener('change', function(event) {

        let container = document.getElementById('previewContainer');
        container.innerHTML = '';

        let files = event.target.files;

        for (let i = 0; i < files.length; i++) {

            let file = files[i];

            if (!file.type.startsWith('image/')) continue;

            let reader = new FileReader();

            reader.onload = function(e) {

                let div = document.createElement('div');
                div.classList.add('relative');

                div.innerHTML = `
                <img src="${e.target.result}"
                     class="w-full h-24 object-cover rounded border">
            `;

                container.appendChild(div);
            };

            reader.readAsDataURL(file);
        }
    });
</script>
