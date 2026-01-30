<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="\img\users\ToSpace Logo.png">
    <title>ToSpace</title>
</head>

<body>

</body>

</html>





<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Post') }}
        </h2>
    </x-slot>


    <div class="flex justify-center items-center min-h-screen bg-gray-50 py-10">
        <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data"
            class="w-full max-w-2xl bg-white shadow-lg rounded-2xl p-8 space-y-6 border border-gray-200">
            @csrf

            <h2 class="text-3xl font-bold text-center text-green-700 mb-6">Create New Post</h2>

            {{-- 📸 Multiple Images --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Post Images</label>
                <input type="file" name="post_images[]" multiple
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400">
                <p class="text-sm text-gray-500 mt-1">You can select multiple images.</p>

                {{-- Preview Container --}}
                <div id="imagePreview" class="flex flex-wrap gap-3 mt-3"></div>

                @error('post_images')
                    <div class="text-sm font-bold p-3 mt-2 bg-red-600 text-white text-center rounded-md">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- 🧾 English Title --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Title (EN)</label>
                <input type="text" name="title_en"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400">
                @error('title_en')
                    <div class="text-sm font-bold p-3 mt-2 bg-red-600 text-white text-center rounded-md">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- 📝 English Description --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Description (EN)</label>
                <textarea name="description_en" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400"></textarea>
                @error('description_en')
                    <div class="text-sm font-bold p-3 mt-2 bg-red-600 text-white text-center rounded-md">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- 👤 User ID --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">User ID</label>
                <input type="text" name="user_id"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400">
                @error('user_id')
                    <div class="text-sm font-bold p-3 mt-2 bg-red-600 text-white text-center rounded-md">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- 🏷️ Status --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Status</label>
                <select name="status"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400">
                    <option value="1">Active</option>
                    <option value="0">Blocked</option>
                </select>
            </div>

            {{-- ✅ Submit --}}
            <div class="text-center pt-4">
                <button type="submit"
                    class="bg-green-500 hover:bg-green-600 text-white font-semibold px-8 py-2 rounded-lg shadow-md transition duration-200">
                    Create Post
                </button>
            </div>
        </form>
    </div>

    {{-- 💡 JS to Preview Multiple Images --}}
    <script>
        document.querySelector('input[name="post_images[]"]').addEventListener('change', function(e) {
            const previewContainer = document.getElementById('imagePreview');
            previewContainer.innerHTML = '';

            Array.from(e.target.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = event => {
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.classList.add('w-24', 'h-24', 'object-cover', 'rounded-lg', 'shadow');
                    previewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
    </script>



</x-app-layout>
