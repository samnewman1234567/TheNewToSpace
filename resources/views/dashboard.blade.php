<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ToSpace</title>
    <script src="//unpkg.com/alpinejs" defer></script>
</head>

<body>

</body>

</html>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-center text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
    </x-slot>


    <div class="flex min-h-screen bg-gray-50">

        {{-- ✅ Sidebar --}}
        <aside id="sidebar"
            class="sidebar bg-black text-gray-100 w-64 fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40">
            <div class="p-4 text-2xl font-bold text-white border-b border-gray-800">
                ToSpace
            </div>

            <nav class="mt-4 flex flex-col gap-1">
                <a href="{{ route('dashboard') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                    <i class="fa-solid fa-house"></i> <span>Home</span>
                </a>
                <a href="{{ route('welcome') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                    <i class="fa-regular fa-id-card"></i><span>Feed page</span>
                </a>
                <a href="{{ route('dashboard.users') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                    <i class="fa-solid fa-users"></i> <span>Users</span>
                </a>
                <a href="{{ route('posts.index') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                    <i class="fa-solid fa-images"></i> <span>Posts</span>
                </a>
                <a href="{{ route('comments.index') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                    <i class="fa-solid fa-comments"></i> <span>Comments</span>
                </a>

                <a href="{{ route('admin.settings.index') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                    <i class="fa-solid fa-gear"></i> <span>Setting</span>
                </a>
                <a href="{{ route('dashboard.feedback') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                    <i class="fa-solid fa-message"></i> <span>Feedbacks</span>
                </a>
                <a href="{{ route('reports.index') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                    <i class="fa-solid fa-flag"></i> <span>Reports</span>
                </a>
            </nav>
        </aside>

        {{-- ✅ Overlay للموبايل --}}
        <div class="overlay fixed inset-0 bg-black/50 z-30 hidden"></div>

        {{-- ✅ Main content --}}
        <div class="flex-1 md:ml-64 flex flex-col">
            {{-- Navbar --}}
            <header class="flex items-center justify-between bg-white px-6 py-4 shadow">
                <div class="flex items-center gap-3">
                    <button id="menu-btn" class="block md:hidden text-gray-700 text-2xl">
                        ☰
                    </button>
                    <h1 class="text-xl font-semibold text-gray-800">ToSpace Statistics</h1>
                    <img width="80" src="\img\users\ToSpace Logo.png" alt="">
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-gray-700 font-medium">{{ Auth::user()->name ?? 'Admin' }}</span>
                    {{-- نستخدم الـ Accessor مباشرة هنا --}}
                    <img src="{{ Auth::check() ? Auth::user()->profile_image_url : asset('storage/avatars/Default_pfp.svg.png') }}"
                        class="w-10 h-10 rounded-full border border-gray-200 object-cover"
                        alt="{{ Auth::user()->name ?? 'Admin' }}">
                </div>
            </header>







            <h2 class="text-2xl text-center mt-5 font-bold text-gray-800 mb-3"><i
                    class="fa-solid fa-magnifying-glass"></i>
                Quick Search</h2>
            <p class="text-gray-500 text-center mb-6 text-sm">Search posts or users created in the last 24 hours</p>



            <!-- 🔍 شريط البحث الأنيق -->
            <form method="GET" action="{{ route('dashboard') }}"
                class="relative flex items-center justify-center mb-8">
                <div class="relative w-full md:w-1/2">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search posts or users..."
                        class="w-full bg-gray-50 border border-gray-200 rounded-full py-3 pl-12 pr-4 
                   text-gray-700 focus:ring-2 focus:ring-purple-400 focus:border-transparent 
                   shadow-sm placeholder-gray-400 transition-all duration-200">
                </div>

                <button type="submit"
                    class="ml-3 bg-gradient-to-r from-purple-600 to-purple-700 
               hover:from-purple-700 hover:to-purple-800 text-white 
               px-5 py-3 rounded-full font-semibold shadow-md transition-all duration-200">
                    Search
                </button>
            </form>







            <div class="grid px-5 grid-cols-1 md:grid-cols-2 gap-6 mt-10">

                <!-- المستخدمين الجدد -->
                <div class="bg-white shadow-md overflow-auto rounded-2xl p-5 border border-gray-200">
                    <h3 class="text-lg font-bold mb-3 text-green-700">New users (last 24 hours)</h3>
                    @forelse ($recentUsers as $user)
                        @if ($user)
                            <div class="flex items-center gap-3 mb-2 p-2 rounded-md hover:bg-green-50 transition">
                                <a href="{{ route('profile.show', $user) }}">
                                    <img src="{{ $user->profile_image_url }}"
                                        class="w-10 h-10 rounded-full object-cover">
                                </a>
                                <div>
                                    <a href="{{ route('profile.show', $user) }}">

                                        <p class="font-semibold">{{ $user->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                    </a>
                                </div>
                            </div>
                        @endif
                    @empty
                        <p class="text-gray-500">No new users in the last 24 hours.</p>
                    @endforelse
                </div>



                <!-- المنشورات الجديدة -->
                <div class="bg-white shadow-md overflow-auto rounded-2xl p-5 border border-gray-200">
                    <h3 class="text-lg font-bold mb-3 text-purple-700">🖼️ New posts (last 24 hours)</h3>

                    @forelse ($recentPosts as $post)
                        @if ($post)
                            <div
                                class="flex flex-col md:flex-row items-start gap-4 mb-4 p-3 rounded-xl hover:bg-purple-50 transition">

                                <!-- كاروسيل الصور -->
                                <div x-data="{ active: 0 }"
                                    class="relative w-full md:w-48 h-48 overflow-hidden rounded-xl shadow">

                                    @if ($post && $post->images)
                                        @foreach ($post->images as $index => $image)
                                            <img src="{{ $image->image_url }}" x-show="active === {{ $index }}"
                                                class="absolute inset-0 w-full h-full object-cover rounded-xl transition-opacity duration-500"
                                                x-transition.opacity>
                                        @endforeach
                                    @endif

                                    @if ($post->youtube_url && $post->youtube_id)
                                        <div
                                            class="mt-4 rounded-2xl overflow-hidden shadow-md border border-gray-100 bg-black">
                                            <div class="aspect-video w-full h-0 pb-[56.25%] relative">
                                                <iframe class="absolute top-0 left-0 w-full h-full"
                                                    src="https://www.youtube.com/embed/{{ $post->youtube_id }}"
                                                    frameborder="0" allowfullscreen>
                                                </iframe>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- أزرار التنقل -->
                                    @if ($post && $post->images && $post->images->count() > 1)
                                        <button
                                            @click="active = (active === 0) ? {{ $post->images->count() - 1 }} : active - 1"
                                            class="absolute left-2 top-1/2 -translate-y-1/2 bg-white/80 text-purple-700 p-1 rounded-full hover:bg-purple-100">
                                            ‹
                                        </button>
                                        <button
                                            @click="active = (active === {{ $post->images->count() - 1 }}) ? 0 : active + 1"
                                            class="absolute right-2 top-1/2 -translate-y-1/2 bg-white/80 text-purple-700 p-1 rounded-full hover:bg-purple-100">
                                            ›
                                        </button>
                                    @endif
                                </div>

                                <!-- تفاصيل المنشور -->
                                @if ($post)
                                    <div class="flex-1">
                                        <a href="{{ route('posttt.show', $post) }}">
                                            <p class="font-semibold text-gray-800">{{ $post->title_en }}</p>
                                        </a>
                                        <div class="overflow-auto mt-1">
                                            <p class="font-semibold text-gray-600">{{ $post->description_en }}</p>
                                        </div>
                                        <a href="{{ route('profile.show', $post->user) }}">

                                            <p class="text-sm text-gray-500">By
                                                {{ $post->user->name ?? 'Unknown User' }}
                                            </p>
                                        </a>
                                        <p class="text-xs text-gray-400 mt-1">{{ $post->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        @endif
                    @empty
                        <p class="text-gray-500">There are no new posts in the last 24 hours.</p>
                    @endforelse
                </div>

            </div>

            <div class="grid px-5 grid-cols-1 gap-6 mt-10">

                <!-- التعليقات الجديدة -->
                <div class="bg-white shadow-md overflow-auto rounded-2xl p-5 border border-gray-200">
                    <h3 class="text-lg font-bold mb-3 text-blue-700">💬 New Comments (last 24 hours)</h3>

                    @forelse ($recentComments as $comment)
                        @if ($comment)
                            <div class="mb-4">
                                <!-- التعليق الأساسي -->
                                <div class="flex items-start gap-3 p-3 rounded-md hover:bg-blue-50 transition">
                                    <!-- صورة المستخدم -->
                                    <a href="{{ route('profile.show', $comment->user) }}">
                                        <img src="{{ $comment->user->profile_image_url }}"
                                            class="w-10 h-10 rounded-full object-cover">
                                    </a>

                                    <!-- تفاصيل التعليق -->
                                    <div class="flex-1">
                                        <a href="{{ route('profile.show', $comment->user) }}">
                                            <p class="font-semibold">{{ $comment->user->name }}</p>
                                        </a>
                                        <a href="{{ route('posttt.show', $comment->post) }}">
                                            <strong class="font-semibold">{{ $comment->post->title_en }}</strong>
                                        </a>

                                        <p class="text-sm text-gray-700">{{ $comment->comment_en }}</p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $comment->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>

                                <!-- الردود (إن وُجدت) -->
                                @if ($comment->replies && $comment->replies->count() > 0)
                                    <div class="ml-10 mt-2 space-y-2 border-l-2 border-blue-200 pl-4">
                                        @foreach ($comment->replies as $reply)
                                            <div class="flex items-start gap-3 p-2 rounded-md bg-blue-50">
                                                <a href="{{ route('profile.show', $reply->user) }}">
                                                    <img src="{{ $reply->user->profile_image_url }}"
                                                        class="w-8 h-8 rounded-full object-cover">
                                                </a>

                                                <div class="flex-1">
                                                    <a href="{{ route('profile.show', $reply->user) }}">
                                                        <p class="font-semibold text-sm">{{ $reply->user->name }}</p>
                                                    </a>
                                                    <p class="text-sm text-gray-700">{{ $reply->comment_en }}</p>
                                                    <p class="text-xs text-gray-400 mt-1">
                                                        {{ $reply->created_at->diffForHumans() }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif
                    @empty
                        <p class="text-gray-500">No new comments in the last 24 hours.</p>
                    @endforelse
                </div>

            </div>












            {{-- المحتوى الرئيسي --}}


            <div class="p-8  bg-white">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                    @php
                        $cards = [
                            ['title' => 'Users', 'count' => $stats['users'], 'icon' => 'fa-user'],
                            ['title' => 'Posts', 'count' => $stats['posts'], 'icon' => 'fa-image'],
                            ['title' => 'Comments', 'count' => $stats['comments'], 'icon' => 'fa-comments'],
                            ['title' => 'Likes', 'count' => $stats['likes'], 'icon' => 'fa-heart'],
                            ['title' => 'Shares', 'count' => $stats['shares'], 'icon' => 'fa-share-nodes'],
                            ['title' => 'Saves', 'count' => $stats['saves'], 'icon' => 'fa-bookmark'],
                            ['title' => 'Follows', 'count' => $stats['follows'], 'icon' => 'fa-user-plus'],
                            [
                                'title' => 'Follow Requests',
                                'count' => $stats['followRequests'],
                                'icon' => 'fa-user-clock',
                            ],
                            ['title' => 'Notifications', 'count' => $stats['notifications'], 'icon' => 'fa-bell'],
                            ['title' => 'Users blocked', 'count' => $stats['blocks'], 'icon' => 'fa-solid fa-ban'],
                        ];
                    @endphp

                    @foreach ($cards as $item)
                        <div
                            class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm hover:shadow-md hover:border-purple-400 transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 font-medium">{{ $item['title'] }}</p>
                                    <h3 class="text-3xl font-bold mt-2 text-gray-800">
                                        {{ number_format($item['count']) }}</h3>
                                </div>
                                <div class="p-3 bg-purple-100 text-purple-600 rounded-xl">
                                    <i class="fa-solid {{ $item['icon'] }} text-2xl"></i>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>












        </div>
    </div>























    <script>
        function nextSlide(id, count) {
            const slider = document.getElementById(`slider-${id}`);
            let index = parseInt(slider.dataset.index || "0");
            index = (index + 1) % count;
            slider.dataset.index = index;
            slider.style.transform = `translateX(-${index * 100}%)`;
        }

        function prevSlide(id) {
            const slider = document.getElementById(`slider-${id}`);
            let index = parseInt(slider.dataset.index || "0");
            index = index === 0 ? (slider.children.length - 1) : (index - 1);
            slider.dataset.index = index;
            slider.style.transform = `translateX(-${index * 100}%)`;
        }
    </script>





    {{-- JS بسيط للسايدبار في الموبايل --}}
    <script>
        const btn = document.getElementById('menu-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.querySelector('.overlay');

        btn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    </script>




</x-app-layout>
