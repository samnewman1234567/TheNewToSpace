<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">



<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/img/users/ToSpace-Logo.png">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- التحقق من كلمة query الموجودة في الرابط --}}
    @if (request()->has('query') && request('query') != '')
        <title>Search results for: "{{ request('query') }}" - ToSpace</title>
        <meta name="robots" content="noindex, follow">
    @else
        <title>ToSpace - Connect with explorers</title>
        <meta name="robots" content="index, follow">
        @stack('meta')
    @endif

    {{-- تحديث الـ Meta Description --}}
    @php
        $description = request()->has('query')
            ? 'Results for "' . request('query') . '" on ToSpace. Explore and connect.'
            : 'ToSpace is a platform for exploring the world and connecting with explorers.';
    @endphp
    <meta name="description" content="{{ $description }}">

    {{-- Open Graph --}}
    <meta property="og:title"
        content="{{ request()->has('query') ? 'Results for: ' . request('query') : 'ToSpace - Your platform for exploring the world' }}">
    <meta property="og:image" content="{{ asset('img/posts/ToSpace-Logo.png') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">

    {{-- باقي الروابط والسكربتات كما هي --}}
    <link href="https://fonts.googleapis.com/css2?family=Noto+Color+Emoji&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>

    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .swiper-button-next,
        .swiper-button-prev {
            visibility: visible;
        }

        .like-icon {
            transition: transform 0.5s ease, color 0.3s ease;
        }

        .scale-110 {
            transform: scale(1.2);
            transition: transform 0.3s ease;
        }
    </style>
</head>


@if (session('success'))
    <div id="successToast"
        class="fixed top-5 right-5 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 animate-fade-in-down z-50">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span>{{ session('success') }}</span>
        <button onclick="document.getElementById('successToast').remove()" class="ml-3 text-white font-bold">✕</button>
    </div>

    <style>
        @keyframes fade-in-down {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-down {
            animation: fade-in-down 0.4s ease-out;
        }
    </style>

    <script>
        // ⏳ اختفاء تلقائي بعد 3 ثوانٍ
        setTimeout(() => {
            const toast = document.getElementById('successToast');
            if (toast) toast.remove();
        }, 3000);
    </script>
@endif




<body class="font-sans bg-white text-gray-900 overflow-auto">





    <!-- الهيدر -->
    <header
        class="sticky top-0 z-[40] h-16 flex items-center justify-between px-4 bg-white/80 backdrop-blur-md border-b border-gray-100 shadow-sm transition-all lg:ml-64">

        <div class="flex items-center gap-4">
            <button id="menu-btn"
                class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-sky-600 transition-colors lg:hidden focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div class="hidden sm:block">
                @auth
                <h1 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Welcome back</h1>
                <p class="text-lg font-bold text-gray-800 leading-tight">{{ Auth::user()->name ?? 'User' }}</p>
                @else
                <p class="text-lg font-bold text-gray-800 leading-tight">Join us for free to see more content (ToSpace wait for you 😉)</p>
                @endauth
            </div>
        </div>

        <div class="flex-1 max-w-md px-4">
            @auth
            <livewire:global-search />
            @endauth
        </div>

        <div class="flex items-center gap-2 sm:gap-4">
            @if (auth()->check())
                <div class="relative p-1">
                    @livewire('notification-bell')
                </div>

                <div class="hidden sm:block h-8 w-px bg-gray-200 mx-2"></div>

                <a href="{{ route('profile.show', auth()->user()->username) }}" wire:navigate
                    class="group flex items-center gap-3">
                    <div class="relative">
                        <img src="{{ Auth::user()->profile_image_url ?? asset('storage/avatars/images.png') }}"
                            class="w-10 h-10 rounded-full border-2 border-transparent group-hover:border-sky-500 transition-all duration-300 object-cover shadow-sm"
                            alt="{{ Auth::user()->name }}">
                        <span
                            class="absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full bg-green-500 ring-2 ring-white"></span>
                    </div>
                    <span
                        class="hidden xl:block text-sm font-semibold text-gray-700 group-hover:text-sky-600 transition-colors">
                        {{ Str::limit(Auth::user()->name, 10) }}
                    </span>
                </a>
            @endif
        </div>
    </header>

    <aside id="sidebar"
        class="fixed top-0 left-0 w-64 h-screen flex flex-col bg-[#0f0f0f] text-gray-300 
           -translate-x-full transition-all duration-300 ease-in-out z-[1200] 
           border-r border-neutral-800 overflow-y-auto lg:translate-x-0">

        <div class="p-6 flex items-center gap-3">
            <div class="rounded-full flex items-center justify-center">
                <img src="{{ asset(setting('logo') ?? 'img\users\Default_pfp.svg.png') }}" alt="Logo"
                    class="h-16 w-16 rounded-full">
            </div>
            <span class="text-xl font-bold text-white tracking-tight">ToSpace (Beta)</span>
        </div>


        <div class="flex-1 px-3 py-2 space-y-1">

            @auth
                <a href="{{ route('welcome') }}"
                    class="group flex items-center gap-4 p-3 rounded-xl transition-all {{ request()->routeIs('welcome') ? 'bg-white/10 text-white font-medium' : 'hover:bg-white/5 hover:text-white' }}">
                    <i
                        class="fa-solid fa-house text-lg {{ request()->routeIs('welcome') ? 'text-red-500' : 'text-gray-400 group-hover:text-white' }}"></i>
                    <span class="text-sm">Home</span>
                </a>

                <a href="{{ route('go.home') }}"
                    class="group flex items-center gap-4 p-3 rounded-xl transition-all {{ request()->routeIs('go.home') ? 'bg-white/10 text-white font-medium' : 'hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-users text-lg text-gray-400 group-hover:text-white"></i>
                    <span class="text-sm">Discover Users</span>
                </a>

                <a href="{{ route('shares') }}"
                    class="group flex items-center gap-4 p-3 rounded-xl transition-all hover:bg-white/5 hover:text-white">
                    <i class="fa-solid fa-share text-lg text-gray-400 group-hover:text-white"></i>
                    <span class="text-sm">Global Shares</span>
                </a>
            @else
                {{-- رابط متاح للجميع (SEO) --}}
                <a href="{{ route('shares') }}"
                    class="group flex items-center gap-4 p-3 rounded-xl transition-all hover:bg-white/5 hover:text-white">
                    <i class="fa-solid fa-share text-lg text-gray-400 group-hover:text-white" aria-hidden="true"></i>
                    <span class="text-sm">Global Shares</span>
                    {{-- إضافة Badge صغير لجذب الانتباه --}}
                    <span
                        class="ml-auto text-[10px] bg-red-500 text-white px-2 py-0.5 rounded-full animate-pulse">New</span>
                </a>

                <a href="{{ route('go.home') }}"
                    class="group flex items-center gap-4 p-3 rounded-xl transition-all {{ request()->routeIs('go.home') ? 'bg-white/10 text-white font-medium' : 'hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-users text-lg text-gray-400 group-hover:text-white"></i>
                    <span class="text-sm">Discover Users</span>
                </a>

                @guest
                    {{-- روابط "للعرض فقط" تظهر للزوار لتحفيزهم --}}
                    <div class="mt-4 pt-4 border-t border-white/10">
                        <p class="px-3 text-[10px] uppercase text-gray-500 font-bold mb-2">Members Only</p>

                        <a href="{{ route('login') }}"
                            class="group flex items-center gap-4 p-3 rounded-xl opacity-60 hover:opacity-100 transition-all">
                            <i class="fa-solid fa-map-location-dot text-lg text-gray-500"></i>
                            <span class="text-sm italic">Secret Trails</span>
                            <i class="fa-solid fa-lock text-[10px] ml-auto"></i>
                        </a>
                    </div>
                @endguest
            @endauth


            @if (auth()->check())
                <a href="{{ route('posts.saved', Auth::id()) }}"
                    class="group flex items-center gap-4 p-3 rounded-xl transition-all hover:bg-white/5 hover:text-white">
                    <i class="fa-solid fa-bookmark text-lg text-gray-400 group-hover:text-white"></i>
                    <span class="text-sm">Saved Videos</span>
                </a>
            @endif

            <hr class="my-4 border-neutral-800 mx-3">

            <div class="px-4 mb-2 text-[11px] font-bold uppercase tracking-widest text-neutral-500">Library</div>

            <a href="{{ route('nova.assistant') }}"
                class="group flex items-center gap-4 p-3 rounded-xl transition-all hover:bg-white/5 hover:text-white text-sm">
                <i class="fa-solid fa-n"></i>
                <span>Nova</span>
            </a>

            <a href="https://youtu.be/KQRaj1vcnrs" target="_blank"
                class="group flex items-center gap-4 p-3 rounded-xl transition-all hover:bg-white/5 hover:text-white text-sm">
                <i class="fa-solid fa-music text-lg text-purple-400"></i>
                <span>Völlig losgelöst</span>
            </a>


            <a href="https://youtu.be/vDEpdWF3j9I?si=_RpWcF2U125c5XaZ" target="_blank"
                class="group flex items-center gap-4 p-3 rounded-xl transition-all hover:bg-white/5 hover:text-white text-sm">
                <i class="fa-solid fa-music text-lg text-purple-400"></i>
                <span>Apollo Sunshine ~ I Was On The Moon</span>
            </a>

            <div class="px-4 mt-6 mb-2 text-[11px] font-bold uppercase tracking-widest text-neutral-500">System</div>

            @if (auth()->check())
                <a href="{{ route('profile.edit', auth()->id()) }}"
                    class="group flex items-center gap-4 p-3 rounded-xl transition-all hover:bg-white/5 hover:text-white text-sm">
                    <i class="fa-solid fa-gear text-lg text-gray-400 group-hover:text-white"></i>
                    <span>Settings</span>
                </a>

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('dashboard') }}"
                        class="group flex items-center gap-4 p-3 rounded-xl transition-all bg-red-500/10 text-red-500 hover:bg-red-500/20 text-sm">
                        <i class="fa-solid fa-chart-line text-lg"></i>
                        <span class="font-medium">Admin Dashboard</span>
                    </a>
                @endif
            @endif
        </div>


        <div class="p-4 bg-[#161616] border-t border-neutral-800">
            @auth
                <div class="flex flex-col gap-2">
                    <a href="{{ route('profile.show', Auth::user()) }}"
                        class="flex items-center gap-3 p-2 rounded-xl bg-white text-black hover:bg-gray-200 transition-all font-semibold justify-center text-sm">
                        <i class="fa-solid fa-circle-user text-lg"></i>
                        <span>My Profile</span>
                    </a>

                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-4 py-2 text-xs font-medium text-neutral-500 hover:text-red-500 transition-colors">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <div class="space-y-2">
                    <a href="{{ route('login') }}"
                        class="block w-full text-center py-2 bg-white text-black rounded-lg font-bold text-sm">Login</a>
                    <a href="{{ route('register') }}"
                        class="block w-full text-center py-2 border border-neutral-700 rounded-lg text-sm hover:bg-white/5">Sign
                        Up</a>
                </div>
            @endauth
        </div>
    </aside>







    <!-- Overlay -->
    <div id="overlay"
        class="fixed inset-0 bg-black/50 opacity-0 pointer-events-none transition-opacity duration-200 z-[1100] lg:hidden">
    </div>



    <!-- المحتوى -->
    <main class="p-4 lg:ml-64">





        <div class="lg:col-span-8">
            @livewire('home-feed')
        </div>


    </main>


    {{-- <div class="relative overflow-hidden bg-white min-h-screen flex items-center justify-center p-6">
            <div
                class="absolute top-0 -left-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
            </div>
            <div
                class="absolute top-0 -right-4 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
            </div>

            <div class="container mx-auto flex flex-col md:flex-row items-center justify-between relative z-10 max-w-6xl">

                <div class="w-full md:w-1/2 text-center md:text-left z-20 order-2 md:order-1">
                    <h1 class="text-4xl md:text-6xl font-black text-gray-900 leading-tight tracking-tight">
                        Welcome to <br />
                        <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-500">ToSpace</span>
                    </h1>
                    <p class="mt-6 text-lg text-gray-600 max-w-lg leading-relaxed">
                        Your creative corner in the digital universe. Join us today to share, explore, and connect with
                        creative minds around the globe.
                    </p>

                    <div class="flex flex-col sm:flex-row justify-center md:justify-start gap-4 mt-10">
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}"
                                class="px-8 py-4 bg-gray-900 text-white font-bold rounded-2xl shadow-xl hover:bg-gray-800 hover:-translate-y-1 transition-all duration-300 text-center">
                                Sign In
                            </a>
                        @endif

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="px-8 py-4 bg-white text-gray-900 font-bold rounded-2xl border-2 border-gray-100 shadow-sm hover:bg-gray-50 hover:-translate-y-1 transition-all duration-300 text-center">
                                Create Account
                            </a>
                        @endif
                    </div>
                </div>

                <div class="w-full md:w-1/2 flex justify-center mb-12 md:mb-0 order-1 md:order-2">
                    <div class="relative group">
                        <div
                            class="absolute inset-0 bg-gradient-to-tr from-blue-100 to-purple-100 rounded-3xl rotate-6 group-hover:rotate-3 transition-transform duration-500">
                        </div>

                        <img src="{{ asset('storage/avatars/ToSpace -Logo.png') }}" alt="ToSpace Universe"
                            class="relative w-72 h-72 md:w-[450px] md:h-[450px] object-contain rounded-3xl drop-shadow-2xl animate-float transition-all">
                    </div>
                </div>

            </div>
        </div>

        <style>
            /* أنيميشن الطفو للصورة */
            @keyframes float {
                0% {
                    transform: translateY(0px);
                }

                50% {
                    transform: translateY(-20px);
                }

                100% {
                    transform: translateY(0px);
                }
            }

            .animate-float {
                animation: float 6s ease-in-out infinite;
            }

            /* أنيميشن الدوائر في الخلفية */
            @keyframes blob {
                0% {
                    transform: translate(0px, 0px) scale(1);
                }

                33% {
                    transform: translate(30px, -50px) scale(1.1);
                }

                66% {
                    transform: translate(-20px, 20px) scale(0.9);
                }

                100% {
                    transform: translate(0px, 0px) scale(1);
                }
            }

            .animate-blob {
                animation: blob 7s infinite;
            }

            .animation-delay-2000 {
                animation-delay: 2s;
            }
        </style> --}}








    {{-- Feedback Popup --}}
    @include('components.feedback-popup')




    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>


    <script>
        document.getElementById('youtube_input').addEventListener('input', function(e) {
            const url = e.target.value;
            const previewDiv = document.getElementById('video_preview');

            // Regex لاستخراج الـ ID
            const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
            const match = url.match(regExp);

            if (match && match[2].length == 11) {
                const videoId = match[2];
                // إظهار منطقة المعاينة وحقن الفيديو
                previewDiv.innerHTML =
                    `<iframe class="w-full h-full" src="https://www.youtube.com/embed/${videoId}" frameborder="0" allowfullscreen></iframe>`;
                previewDiv.classList.remove('hidden');
            } else {
                // إخفاء المعاينة إذا كان الرابط غير صحيح أو فارغ
                previewDiv.classList.add('hidden');
                previewDiv.innerHTML = '';
            }
        });
    </script>






    <script>
        // --- أولاً: منطق فتح وإغلاق المودال ---
        const openModalBtn = document.getElementById('openPostModal');
        const closeModalBtn = document.getElementById('closePostModal');
        const modal = document.getElementById('postModal');
        const modalContent = modal.querySelector('.bg-white');

        openModalBtn.addEventListener('click', () => {
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.replace('opacity-0', 'opacity-100');
                modal.classList.replace('scale-95', 'scale-100');
                modalContent.classList.replace('opacity-0', 'opacity-100');
                modalContent.classList.replace('scale-95', 'scale-100');
            }, 10);
        });

        function closeModal() {
            modal.classList.replace('opacity-100', 'opacity-0');
            modal.classList.replace('scale-100', 'scale-95');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        closeModalBtn.addEventListener('click', closeModal);
        window.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        // --- ثانياً: منطق معاينة الصور (كودك مع تحسينات بسيطة) ---
        const fileInput = document.getElementById('dropzone-file');
        const previewContainer = document.getElementById('preview-container');
        const placeholder = document.getElementById('placeholder');

        function createImagePreview(file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const wrapper = document.createElement('div');
                wrapper.className = 'relative w-20 h-20 shadow-sm border rounded-md overflow-hidden';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'w-full h-full object-cover';

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.innerHTML = '&times;';
                removeBtn.className =
                    'absolute top-0 right-0 bg-red-500/80 hover:bg-red-600 text-white rounded-bl-md w-6 h-6 flex items-center justify-center transition-colors';

                removeBtn.onclick = function() {
                    wrapper.remove();
                    // إذا فرغ الحاوية، أعد الـ Placeholder
                    if (previewContainer.querySelectorAll('div.relative').length === 0) {
                        previewContainer.appendChild(placeholder);
                    }
                };

                wrapper.appendChild(img);
                wrapper.appendChild(removeBtn);
                previewContainer.appendChild(wrapper);
            }
            reader.readAsDataURL(file);
        }

        fileInput.addEventListener('change', function() {
            // لا نمسح الـ placeholder إلا إذا تم اختيار ملفات فعلاً
            if (this.files.length > 0) {
                previewContainer.innerHTML = ''; // تنظيف الحاوية
                Array.from(this.files).forEach(file => {
                    if (file.type.startsWith('image/')) {
                        createImagePreview(file);
                    }
                });
            }

            // إذا ألغى الاختيار (Cancel) وكان فارغاً
            if (this.files.length === 0 && !previewContainer.contains(placeholder)) {
                previewContainer.appendChild(placeholder);
            }
        });
    </script>









    <script>
        // دالة موحدة لتشغيل السوايبير
        function initPostSwiper() {
            // نختار فقط السوايبير الذي لم يتم تفعيله بعد لتجنب الأخطاء
            const swipers = document.querySelectorAll('.swiper:not(.swiper-initialized)');

            swipers.forEach(swiperEl => {
                new Swiper(swiperEl, {
                    // الإعدادات الخاصة بك
                    loop: false,
                    pagination: {
                        el: swiperEl.querySelector('.swiper-pagination'),
                        clickable: true,
                    },
                    navigation: {
                        nextEl: swiperEl.querySelector('.swiper-button-next'),
                        prevEl: swiperEl.querySelector('.swiper-button-prev'),
                    },
                });
            });
        }

        // 1. تشغيله عند تحميل الصفحة لأول مرة
        document.addEventListener('DOMContentLoaded', () => {
            initPostSwiper();
        });

        // 2. تشغيله في كل مرة يقوم Livewire بتحديث الصفحة أو إضافة منشورات
        document.addEventListener('livewire:load', function() {
            window.livewire.hook('message.processed', (message, component) => {
                initPostSwiper();
            });
        });
    </script>













    {{-- Share --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. تعريف الثوابت الأساسية
            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const postsContainer = document.getElementById('posts-container');

            // 2. دالة تشغيل الصوت (منظمة أكثر)
            function playSound(action) {
                const audioPath = action === 'shared' ? '/Music/share.mp3' : '/Music/unshare.mp3';
                const audio = new Audio(audioPath);
                audio.volume = 0.3;
                audio.play().catch(e => console.log("Audio play blocked or failed"));
            }

            // 3. دالة معالجة الطلب (Logic)

            async function handleShareClick(btn) {
                const container = btn.closest('.share-container');
                if (!container) return;

                const postId = container.dataset.postId;
                // نأخذ الأكشن الحالي من الزر مباشرة
                const currentAction = btn.dataset.action;

                try {
                    btn.disabled = true;

                    const res = await fetch(`/share/${postId}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            action: currentAction
                        }) // نرسل الأكشن الحالي
                    });

                    const data = await res.json();

                    // التبديل بناءً على ما يرجعه السيرفر (status) لضمان الدقة
                    if (data.status === 'shared') {
                        btn.dataset.action = 'unshare';
                        btn.classList.remove('text-black');
                        btn.classList.add('text-red-500');
                        btn.innerHTML = '<i class="fa-solid fa-ban"></i> <span>Unshare</span>';
                    } else {
                        // هنا حالة التراجع (Unshared)
                        btn.dataset.action = 'share';
                        btn.classList.remove('text-red-500');
                        btn.classList.add('text-black');
                        btn.innerHTML = '<i class="fa-solid fa-share"></i> <span>Share</span>';
                    }

                    // تحديث العداد
                    const counter = container.querySelector('[data-share-count]');
                    if (counter) counter.textContent = data.share_count;

                    playSound(data.status);

                } catch (err) {
                    console.error("Error during share toggle:", err);
                } finally {
                    btn.disabled = false;
                }
            }

            // 4. الربط باستخدام Event Delegation
            // نربطه بـ postsContainer لضمان عمله مع منشورات الـ Infinite Scroll
            if (postsContainer) {
                postsContainer.addEventListener('click', (e) => {
                    const btn = e.target.closest('.share-btn');
                    if (btn) {
                        e.preventDefault();
                        handleShareClick(btn);
                    }
                });
            }
        });











        // Saved

        document.addEventListener("click", async (e) => {
            // التحقق من أن العنصر الذي تم النقر عليه هو زر الحفظ أو بداخل زر الحفظ
            const btn = e.target.closest('.save-btn');
            if (!btn) return;

            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            const postId = btn.dataset.postId;
            const icon = btn.querySelector('i');
            const text = btn.querySelector('span');
            const url = btn.dataset.url;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.saved) {
                    icon.classList.remove('fa-regular', 'text-gray-400');
                    icon.classList.add('fa-solid', 'text-black', 'scale-110');
                    if (text) text.textContent = "Saved";
                } else {
                    icon.classList.remove('fa-solid', 'text-black', 'scale-110');
                    icon.classList.add('fa-regular', 'text-gray-400');
                    if (text) text.textContent = "Save";
                }
            } catch (error) {
                console.error('Error saving post:', error);
            }
        });














        // Follow

        document.addEventListener("DOMContentLoaded", () => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

            // 🧠 دالة تحديث شكل الزر (تعمل على أي زر يتم تمريره لها)
            function updateButtonStyle(btn, {
                following = false,
                pending = false
            }) {
                btn.setAttribute("data-following", following ? "true" : "false");
                btn.setAttribute("data-request-pending", pending ? "true" : "false");

                if (following) {
                    btn.textContent = "Unfollow";
                    btn.className = "follow-btn px-3 py-1 rounded-full bg-gray-300 text-black text-xs font-bold";
                } else if (pending) {
                    btn.textContent = "Request Sent";
                    btn.className = "follow-btn px-3 py-1 rounded-full bg-yellow-400 text-black text-xs font-bold";
                } else {
                    btn.textContent = "Follow";
                    btn.className = "follow-btn px-3 py-1 rounded-full bg-black text-white text-xs font-bold";
                }
            }

            // 🧠 استخدام Event Delegation للتعامل مع كل الأزرار حتى القادمة من AJAX
            document.addEventListener("click", async (e) => {
                const btn = e.target.closest('.follow-btn');
                if (!btn || btn.disabled) return;

                btn.disabled = true;

                const isFollowing = btn.getAttribute("data-following") === "true";
                const isPending = btn.getAttribute("data-request-pending") === "true";

                let url = btn.getAttribute("data-follow-url");
                let method = "POST";

                if (isFollowing) {
                    url = btn.getAttribute("data-unfollow-url");
                    method = "DELETE";
                } else if (isPending) {
                    url = btn.getAttribute("data-cancel-url");
                    method = "DELETE";
                }

                try {
                    const res = await fetch(url, {
                        method,
                        headers: {
                            "X-CSRF-TOKEN": csrfToken,
                            "Accept": "application/json",
                        },
                    });

                    const data = await res.json();

                    if (res.ok) {
                        // نحدث كل الأزرار التي تخص هذا المستخدم (في حال تكراره في الصفحة)
                        const allSameUserBtns = document.querySelectorAll(
                            `.follow-btn[data-user-id="${btn.dataset.userId}"]`);

                        allSameUserBtns.forEach(targetBtn => {
                            switch (data.status) {
                                case "followed":
                                    updateButtonStyle(targetBtn, {
                                        following: true,
                                        pending: false
                                    });
                                    break;
                                case "unfollowed":
                                case "request_cancelled":
                                    updateButtonStyle(targetBtn, {
                                        following: false,
                                        pending: false
                                    });
                                    break;
                                case "requested":
                                case "request_sent":
                                    updateButtonStyle(targetBtn, {
                                        following: false,
                                        pending: true
                                    });
                                    break;
                            }
                        });

                        // تحديث العداد (اختياري - يعمل فقط إذا كان العداد موجوداً في الصفحة)
                        const followersCountEl = document.getElementById("followers-count");
                        if (followersCountEl && data.followers_count !== undefined) {
                            followersCountEl.textContent = data.followers_count;
                        }
                    } else {
                        alert(data.message || "Something went wrong.");
                    }
                } catch (err) {
                    console.error("Network error:", err);
                } finally {
                    btn.disabled = false;
                }
            });
        });
    </script>

    </script>

















    <script>
        // search

        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('search-input');
            const resultsDiv = document.getElementById('users-container');
            const locale = '{{ app()->getLocale() }}';


            if (!searchInput || !resultsDiv) {
                console.error('Search input or results container not found');
                return;
            }

            let timeout;
            let nextPage = null;
            let loading = false;

            // مؤشر تحميل
            const loaderHTML = '<p class="text-gray-500 text-center my-4">Loading...</p>';

            // دالة لإعادة ربط أزرار التفاعل بعد تحميل النتائج ديناميكيًا
            function bindDynamicButtons(container) {
                // Follow
                container.querySelectorAll('.follow-btn').forEach(btn => {
                    btn.removeEventListener('click', handleFollowClick);
                    btn.addEventListener('click', handleFollowClick);
                });
                // Save
                container.querySelectorAll('.save-btn').forEach(btn => {
                    btn.removeEventListener('click', handleSaveClick);
                    btn.addEventListener('click', handleSaveClick);
                });
                // Share
                container.querySelectorAll('.share-btn').forEach(btn => {
                    btn.removeEventListener('click', handleShareClick);
                    btn.addEventListener('click', handleShareClick);
                });
                // Like
                container.querySelectorAll('.like-btn').forEach(btn => {
                    btn.removeEventListener('click', handleLikeClick);
                    btn.addEventListener('click', handleLikeClick);
                });
            }

            // ============================
            // Handlers (يمكنك استيرادهم أو وضعهم هنا كما في كودك السابق)
            // ============================
            async function handleFollowClick(e) {
                // ضع هنا كود Follow/Unfollow من النسخة السابقة
            }
            async function handleSaveClick(e) {
                // ضع هنا كود Save/Unsave من النسخة السابقة
            }
            async function handleShareClick(e) {
                // ضع هنا كود Share/Unshare من النسخة السابقة
            }
            async function handleLikeClick(e) {
                // ضع هنا كود Like/Unlike من النسخة السابقة
            }

            // ============================
            // البحث
            // ============================
            searchInput.addEventListener('input', function() {
                clearTimeout(timeout);
                const query = this.value.trim();

                if (query.length < 2) {
                    resultsDiv.innerHTML = '<p class="text-gray-500">أدخل حرفين على الأقل</p>';
                    nextPage = null;
                    return;
                }

                timeout = setTimeout(async () => {
                    resultsDiv.innerHTML = loaderHTML;

                    try {
                        const res = await fetch(
                            `/${locale}/posts/search?query=${encodeURIComponent(query)}`, {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            });

                        if (!res.ok) throw new Error(`HTTP ${res.status}`);
                        const data = await res.json();

                        // عرض النتائج
                        if (!data.html.trim()) {
                            resultsDiv.innerHTML = '<p class="text-gray-500">لا توجد نتائج</p>';
                            nextPage = null;
                        } else {
                            resultsDiv.innerHTML = data.html;
                            bindDynamicButtons(resultsDiv);
                            nextPage = data.next_page;
                        }

                    } catch (err) {
                        console.error('Search request failed:', err);
                        resultsDiv.innerHTML =
                            '<p class="text-red-500">حدث خطأ، حاول مرة أخرى.</p>';
                        nextPage = null;
                    }
                }, 300);
            });

            // ============================
            // Lazy Loading عند التمرير
            // ============================
            window.addEventListener('scroll', async () => {
                if (loading || !nextPage) return;

                if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 300) {
                    loading = true;
                    resultsDiv.insertAdjacentHTML('beforeend', loaderHTML);

                    try {
                        const res = await fetch(nextPage, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        if (!res.ok) throw new Error(`HTTP ${res.status}`);
                        const data = await res.json();

                        if (data.html.trim()) {
                            // أضف النتائج الجديدة
                            resultsDiv.insertAdjacentHTML('beforeend', data.html);
                            bindDynamicButtons(resultsDiv);
                            nextPage = data.next_page;
                        } else {
                            nextPage = null;
                        }
                    } catch (err) {
                        console.error('Lazy load failed:', err);
                    } finally {
                        loading = false;
                    }
                }
            });


        });
    </script>








    <script>
        const btn = document.getElementById('menu-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('opacity-0', 'pointer-events-none');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('opacity-0', 'pointer-events-none');
        }

        btn.addEventListener('click', () => {
            if (sidebar.classList.contains('-translate-x-full')) openSidebar();
            else closeSidebar();
        });

        overlay.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeSidebar();
        });





        // Likes

        document.addEventListener('DOMContentLoaded', () => {
            document.body.addEventListener('click', async (e) => {
                const button = e.target.closest('.like-btn');
                if (!button) return;


                const form = button.closest('.like-form');
                if (!form) return;

                const likeCount = form.querySelector('.like-count');
                const heartIcon = button.querySelector('i');
                const type = form.dataset.type;
                const id = form.dataset.id;
                const token = form.querySelector('input[name="_token"]').value;

                try {
                    const res = await fetch(`/like/${type}/${id}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!res.ok) throw new Error(`HTTP ${res.status}`);
                    const data = await res.json();

                    if (data.liked) {
                        heartIcon.classList.remove('text-gray-400');
                        heartIcon.classList.add('text-red-500');
                        heartIcon.classList.add('scale-150');
                        setTimeout(() => heartIcon.classList.remove('scale-150'), 500);
                    } else {
                        heartIcon.classList.remove('text-red-500');
                        heartIcon.classList.add('text-gray-400');
                    }

                    if (likeCount && data.count !== undefined) {
                        likeCount.textContent = data.count;
                    }

                } catch (err) {
                    console.error('Like request failed:', err);
                }
            });


        });
    </script>

















    <script>
        document.querySelectorAll('.ignore-btn').forEach(btn => {
            btn.addEventListener("click", function() {
                const uid = this.dataset.userId;

                fetch('/ignore-suggestion', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            user_id: uid
                        })
                    })
                    .then(res => res.json())
                    .then(() => {
                        this.closest('.suggestion-card').remove();
                    });
            });
        });




        function copyPostLink(button, url) {
            // نسخ النص إلى الحافظة
            navigator.clipboard.writeText(url).then(() => {
                // العثور على عنصر الإشعار داخل الزر المضغطوط
                const statusBadge = button.querySelector('.copy-status');

                // إظهار الإشعار
                statusBadge.classList.remove('hidden');

                // تغيير لون الزر مؤقتاً ليعطي انطباع بالنجاح
                button.classList.add('bg-green-100', 'text-green-600');

                // إخفاء الإشعار وإعادة اللون الأصلي بعد 2 ثانية
                setTimeout(() => {
                    statusBadge.classList.add('hidden');
                    button.classList.remove('bg-green-100', 'text-green-600');
                }, 2000);
            }).catch(err => {
                console.error('فشل النسخ: ', err);
            });
        }



        document.addEventListener('DOMContentLoaded', function() {
            // التأكد من أن المستخدم مسجل دخول (اختياري حسب تصميمك)
            const isAuthenticated = document.querySelector('meta[name="csrf-token"]') !== null;
            if (!isAuthenticated) return;

            let viewedPosts = new Set();

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        let postId = entry.target.dataset.postid;
                        let shareId = entry.target.dataset.sharedid ||
                            null; // تأكد من تسمية data-sharedid في الـ Blade

                        // تكوين مفتاح فريد لمنع إرسال نفس المنشور مرتين في نفس الجلسة
                        let uniqueKey = postId + (shareId ? '-' + shareId : '');

                        if (!viewedPosts.has(uniqueKey)) {
                            // ننتظر ثانية واحدة للتأكد من أن المستخدم يقرأ وليس مجرد تمرير سريع
                            setTimeout(() => {
                                // إعادة الفحص بعد ثانية: هل لا يزال المنشور أمام المستخدم؟
                                if (entry.isIntersecting) {
                                    sendView(postId, shareId);
                                    viewedPosts.add(uniqueKey);

                                    // بمجرد تسجيل المشاهدة، يمكننا التوقف عن مراقبة هذا العنصر لتوفير الأداء
                                    observer.unobserve(entry.target);
                                }
                            }, 1000);
                        }
                    }
                });
            }, {
                threshold: 0.5
            });

            // وظيفة لبدء مراقبة المنشورات (تعمل عند التحميل وعند جلب منشورات AJAX)
            function observeNewPosts() {
                document.querySelectorAll('.post-card:not([data-observed])').forEach(post => {
                    observer.observe(post);
                    post.setAttribute('data-observed', 'true'); // علامة لكي لا نراقب العنصر مرتين
                });
            }

            // تشغيل المراقبة لأول مرة
            observeNewPosts();

            // إذا كنت تستخدم Infinite Scroll، قم باستدعاء observeNewPosts() 
            // داخل دالة النجاح (Success) الخاصة بطلب الـ AJAX الذي يجلب المنشورات.
            window.observeNewPosts = observeNewPosts;
        });

        function sendView(postId, shareId) {
            fetch('/posts/record-view', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    post_id: postId,
                    share_id: shareId
                })
            }).catch(err => console.error('Error recording view:', err));
        }
    </script>




    @livewireScripts
</body>

</html>
