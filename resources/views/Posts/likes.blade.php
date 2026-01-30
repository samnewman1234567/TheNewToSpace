<x-app-layout>

    {{-- 1. العنوان --}}
    @section('title', 'Post likes - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        <meta name="description" content="Browse the users who liked your post in ToSpace.">
        <meta property="og:title" content="Post likes - ToSpace">
        <meta property="og:image" content="{{ asset('img\posts\ToSpace -Logo.png') }}">
        <meta property="og:type" content="website">
        @push('meta')
        @endpush

        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Post's Likes
            </h2>
        </x-slot>


        <div class="max-w-3xl mx-auto mt-6 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow">

            <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">
                People who liked: "{{ $post->title_en }}"
            </h2>



            @livewire('post-likers', ['postId' => $post->id])

        </div>




    </x-app-layout>
