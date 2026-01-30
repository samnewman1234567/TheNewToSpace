<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">



<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('img/posts/ToSpace-Logo.png') }}?v=1.0">

    {{-- الحل هنا: نضع الشرط مباشرة داخل العنوان --}}
    <title>
        @if (request()->has('query') && request('query') != '')
            Search results for: "{{ request('query') }}" - ToSpace
        @else
            @yield('title', 'ToSpace')
        @endif
    </title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- منطق الـ Robots لمنع أرشفة نتائج البحث --}}
    @if (request()->has('query'))
        <meta name="robots" content="noindex, follow">
    @else
        @stack('meta')
    @endif

    {{-- منطق الـ Description --}}
    @if (request()->has('query'))
        <meta name="description" content="Results for {{ request('query') }} on ToSpace.">
    @elseif (!View::hasSection('meta_description'))
        <meta name="description"
            content="ToSpace - Your favorite platform for social networking and Share your travels, explore space, and travel around the world">
    @endif

    {{-- باقي الروابط والسكربتات كما هي --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Color+Emoji&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />

    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body class="font-sans antialiased">

    <div id="loader"
        class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-white dark:bg-gray-900 transition-opacity duration-500">
        <div class="relative flex flex-col items-center">
            <img src="{{ asset('storage/site/tospace.png') }}" alt="ToSpace Logo" class="w-64 h-64 animate-pulse">

            <div class="mt-5 w-12 h-12 border-4 border-purple-600 border-t-transparent rounded-full animate-spin"></div>

        </div>
    </div>

    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white dark:bg-gray-800 shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>


        {{-- Feedback Popup --}}
        @include('components.feedback-popup')
    </div>


    <script>
        window.addEventListener('load', function() {
            const loader = document.getElementById('loader');

            // إضافة تأثير اختفاء تدريجي
            loader.classList.add('opacity-0');

            // إزالة العنصر تماماً من الصفحة بعد انتهاء التأثير
            setTimeout(() => {
                loader.style.display = 'none';
            }, 500);
        });
    </script>


@livewireScripts
</body>

</html>
