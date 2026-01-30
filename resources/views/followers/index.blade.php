<x-app-layout>

    {{-- 1. العنوان --}}
    @section('title', 'The followers - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        <meta name="description" content="Browse the users who followers in ToSpace.">
        <meta property="og:title" content="The followers - ToSpace">
        <meta property="og:image" content="{{ asset('img\posts\ToSpace -Logo.png') }}">
        <meta property="og:type" content="website">
        @push('meta')
        @endpush

        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Followers
            </h2>
        </x-slot>




        <div class="max-w-2xl mx-auto p-4">
            <h2 class="text-2xl font-bold mb-4">{{ $user->name }}'s Followers</h2>


            @livewire('user-followers', ['userId' => $user->id, 'type' => 'followers'])


        </div>


    </x-app-layout>
