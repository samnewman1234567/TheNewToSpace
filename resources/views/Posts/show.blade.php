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
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight text-center">
            {{ __('Post Details') }}
        </h2>
    </x-slot>

    <div class="min-h-screen flex justify-center items-center bg-gray-50 dark:bg-gray-900 py-10 px-4">
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl max-w-2xl w-full p-8 space-y-6">

            <!-- عنوان المنشور -->
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 text-center">
                {{ $post->title_en }}
            </h1>

            <!-- الوصف -->
            <p class="text-gray-600 dark:text-gray-300 leading-relaxed text-center">
                {{ $post->description_en }}
            </p>

            <!-- الحالة -->
            <div class="text-center">
                @if ($post->status == 1)
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">Active</span>
                @else
                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">Blocked</span>
                @endif
            </div>

            <!-- معلومات المستخدم -->
            <div class="flex items-center justify-center gap-3 mt-4">
                <a href="{{ route('profile.show', $post->user) }}">
                    <img src="{{ $post->user->profile_image_url}}"
                        alt="User image" class="w-12 h-12 rounded-full object-cover">
                </a>
                <div>
                    <h3 class="text-gray-800 dark:text-gray-200 font-semibold">{{ $post->user->name }}</h3>
                    <p class="text-gray-500 text-sm">User ID: {{ $post->user_id }}</p>
                    <p class="text-gray-500 text-sm">username: {{ $post->user->username }}</p>
                </div>
            </div>

            <!-- معرض الصور -->
            @if ($post->images->count() > 0)
                <div class="mt-6">
                    <h2 class="text-lg font-semibold text-gray-700 dark:text-gray-200 mb-3">Images</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach ($post->images as $image)
                            <div class="relative group">
                                <img src="{{$image->image_url}}"
                                    class="rounded-xl shadow-md w-full h-40 object-cover transition-transform duration-300 group-hover:scale-105"
                                    alt="Post image">
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 text-center mt-4">No images available for this post.</p>
            @endif

            <!-- زر العودة -->
            <div class="text-center mt-8">
                <a href="{{ route('posts.index') }}"
                    class="bg-gray-600 hover:bg-gray-700 text-white font-semibold px-6 py-2 rounded-lg transition duration-200">
                    Back to Dashboard
                </a>
            </div>

        </div>
    </div>

</x-app-layout>
