
<x-app-layout>

    
      {{-- 1. العنوان --}}
    @section('title', 'Edit Post - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        <meta name="description" content="Edit post in ToSpace.">
        <meta property="og:title" content="Edit Post - ToSpace">
        <meta property="og:image" content="{{ asset('img\posts\ToSpace-Logo.png') }}">
        <meta property="og:type" content="website">
        @push('meta')
        @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Post
        </h2>
    </x-slot>


    <div class="max-w-2xl mx-auto mt-10 bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6">Edit Post</h2>

        @auth
            @if (auth()->id() === $post->user_id)
                <form action="{{ route('posttt.toggleComments', $post->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="comments_disabled" value="0">

                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="comments_disabled" value="1"
                            {{ $post->comments_disabled ? 'checked' : '' }}>
                        <span>Disable comments for this post</span>
                    </label>

                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded mt-2">Save</button>
                </form>
            @endif
        @endauth

        {{-- <form action="{{ route('posttt.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- صورة البوست -->
            <div class="mb-4">
                <label class="block font-medium mb-2">Current Image</label>
                @if ($post->images->isNotEmpty())
                    <div class="flex flex-wrap gap-2 mb-3">
                        @foreach ($post->images as $image)
                            <img src="{{$image->image_url}}" alt="Post Image"
                                class="w-40 h-40 object-cover rounded mb-2">
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">No images uploaded yet</p>
                @endif

                <input type="file" name="images[]" class="w-full border p-2 rounded" multiple accept="image/*">
            </div>

            <!-- عنوان انجليزي -->
            <div class="mb-4">
                <label class="block font-medium mb-2">Title (EN)</label>
                <input type="text" name="title_en" value="{{ $post->title_en }}" class="w-full border p-2 rounded"
                    required>
            </div>


            <!-- وصف انجليزي -->
            <div class="mb-4">
                <label class="block font-medium mb-2">Description (EN)</label>
                <textarea name="description_en" rows="4" class="w-full border p-2 rounded" required>{{ $post->description_en }}</textarea>
            </div>


            <!-- زر حفظ -->
            <button type="submit" class="w-full bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                Save Changes
            </button>
        </form> --}}

        @livewire('edit-post', ['post' => $post])


    </div>

</x-app-layout>
