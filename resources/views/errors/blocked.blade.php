
<x-app-layout>

    <script src="//unpkg.com/alpinejs" defer></script>
        {{-- 1. العنوان --}}
    @section('title', 'Blocked - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        <meta name="description" content="There is a block status ToSpace.">
        <meta property="og:title" content="Blocked - ToSpace">
        <meta property="og:image" content="{{ asset('img\posts\ToSpace -Logo.png') }}">
        <meta property="og:type" content="website">
        @push('meta')
        @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Block found <i class="fa-solid fa-ban fa-2xl" style="color: #de0d0d;"></i>
        </h2>
    </x-slot>


    <div class="flex flex-col items-center justify-center min-h-[60vh] text-center">
        <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-lg max-w-md w-full">
            <div class="bg-red-100 rounded-full p-4 mb-4 mx-auto w-fit">
                <i class="fa-solid fa-ban fa-2xl" style="color: #de0d0d;"></i>
            </div>
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Access Denied</h2>
            <p class="text-gray-600 text-sm leading-relaxed mb-4">
                You cannot view this profile because there is a block between you and
                <strong>{{ $user->name }}</strong>.
            </p>
            <a href="{{ url()->previous() }}" class="text-blue-500 hover:underline">Go back</a>
        </div>
    </div>

</x-app-layout>
