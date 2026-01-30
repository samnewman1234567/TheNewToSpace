<x-app-layout>

    {{-- 1. العنوان --}}
    @section('title', 'Blocked Users - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        <meta name="description" content="Users you blocked them in ToSpace.">
        <meta property="og:title" content="Blocked Users - ToSpace">
        <meta property="og:image" content="{{ asset('img\posts\ToSpace -Logo.png') }}">
        <meta property="og:type" content="website">
        @push('meta')
        @endpush

        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Users you blocked them list
            </h2>
        </x-slot>



        <div class="max-w-2xl mx-auto bg-white shadow rounded-lg p-6 mt-6">
            <h2 class="text-xl font-semibold mb-4">🚫 Blocked Users</h2>

            @livewire('blocked-users-list')
        </div>


    </x-app-layout>



    <script>
        window.livewire.on('notify', data => {
            // هنا تضع الكود الذي يعرض الرسالة
            alert(data.message);
            // أو إذا كنت تستخدم Toastr:
            // toastr.success(data.message);
        });
    </script>
