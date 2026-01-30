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
            {{ __('Edit Post') }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-2xl p-6 mt-10">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">✏️ Edit Post</h2>

        <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div class="mb-4">
                <label class="block text-gray-700 mb-2 font-medium">Title (EN)</label>
                <input type="text" name="title_en" id="title_en" value="{{ old('title_en', $post->title_en) }}"
                    class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-300" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2 font-medium">Post Slug (URL URL)</label>
                <div class="flex items-center border border-gray-300 rounded-lg bg-gray-50 p-2">
                    <span class="text-gray-500 text-sm mr-2">tospace.com/view-post/</span>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $post->slug) }}"
                        class="w-full bg-transparent outline-none focus:ring-0 text-blue-600 font-mono"
                        placeholder="auto-generated-slug">
                </div>
                <p class="text-xs text-gray-500 mt-1 italic">
The link will be created automatically, and you can edit it manually when needed.
                </p>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-gray-700 mb-2 font-medium">Description (EN)</label>
                <textarea name="description_en" rows="4"
                    class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-300" required>{{ old('description_en', $post->description_en) }}</textarea>
            </div>

            <!-- الصور الحالية -->
            <div>
                <label class="block text-gray-700 mb-2 font-medium">Current Images</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    @foreach ($post->images as $image)
                        <div class="relative group border rounded-lg overflow-hidden">
                            <img src="{{ $image->image_url }}" class="w-full h-32 object-cover">
                            <label
                                class="absolute top-1 right-1 bg-white bg-opacity-80 rounded-full cursor-pointer p-1 text-red-500 group-hover:bg-opacity-100">
                                <input type="checkbox" name="delete_images[]" value="{{ $image->id }}"
                                    class="absolute top-1 right-1 bg-white bg-opacity-80 rounded-full cursor-pointer p-1 text-red-500 group-hover:bg-opacity-100">

                            </label>
                        </div>
                    @endforeach
                </div>
                <p class="text-gray-500 text-sm mt-1">Select the images you want to delete.</p>
            </div>

            <!-- رفع صور جديدة -->
            <div>
                <label class="block text-gray-700 mb-2 font-medium">Add New Images</label>
                <input type="file" name="post_images[]" multiple
                    class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-300">
                <p class="text-gray-500 text-sm mt-1">You can upload more than one image at the same time.</p>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-gray-700 mb-2 font-medium">Status</label>
                <select name="status" class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-300"
                    required>
                    <option value="1" {{ $post->status == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ $post->status == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <!-- Submit -->
            <div class="text-right">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    Update Post
                </button>
            </div>
        </form>
    </div>






    <script>
        const titleInput = document.getElementById('title_en');
        const slugInput = document.getElementById('slug');

        titleInput.addEventListener('input', function() {
            // نقوم بتوليد الـ Slug فقط إذا كان الحقل فارغاً أو إذا كان المستخدم لم يقم بتعديله يدوياً بشكل كبير بعد
            // هذا السطر يحول النص إلى حروف صغيرة، يستبدل المسافات بشرطات، ويحذف الرموز الغريبة
            let slug = titleInput.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '') // حذف الرموز الخاصة
                .replace(/[\s_-]+/g, '-') // استبدال المسافات والشرطات السفلية بشرطة واحدة
                .replace(/^-+|-+$/g, ''); // حذف الشرطات من البداية والنهاية

            slugInput.value = slug;
        });
    </script>


</x-app-layout>
