<x-app-layout>


    {{-- 1. العنوان الديناميكي: يظهر في تبويب المتصفح ونتائج جوجل --}}
    @section('title', ($post->title_en ?? 'Post') . ' - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        @php
            // تجهيز البيانات لمرة واحدة
            $title = $post->title_en ?? 'Post from ToSpace';
            $description = Str::limit(strip_tags($post->description_en), 160);

            // جلب الصورة: أولاً من جدول الصور، ثم من عمود post_image، ثم اللوجو الافتراضي
            $imagePath = optional($post->images->first())->path ?? $post->post_image;
            $imageUrl = $imagePath ? asset('storage/posts/' . $imagePath) : asset('img/posts/ToSpace-Logo.png');
        @endphp

        {{-- الوسوم الأساسية لجوجل --}}
        <meta name="description" content="{{ $description }}">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ route('posttt.show', $post) }}">

        {{-- Open Graph (Facebook, WhatsApp, LinkedIn) --}}
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:image" content="{{ $imageUrl }}">
        <meta property="og:url" content="{{ route('posttt.show', $post) }}">
        <meta property="og:type" content="article">
        <meta property="og:site_name" content="ToSpace">

        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $title }}">
        <meta name="twitter:description" content="{{ $description }}">
        <meta name="twitter:image" content="{{ $imageUrl }}">

        <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "{{ $title }}",
  "description": "{{ $description }}",
  "image": "{{ $imageUrl }}",
  "author": {
    "@type": "Person",
    "name": "{{ $post->user->name }}"
  },
  "datePublished": "{{ $post->created_at->toIso8601String() }}",
  "publisher": {
    "@type": "Organization",
    "name": "ToSpace",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('img/posts/ToSpace-Logo.png') }}"
    }
  }
}

</script>

        <meta name="author" content="{{ $post->user->name }}">
    @endpush




    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Post
        </h2>
    </x-slot>


    <style>
        .pro {
            border-radius: 50%;
            height: 80px;
            width: 80px;
        }

        .like-icon {
            transition: transform 0.5s ease, color 0.3s ease;
        }
    </style>


    <div class="max-w-2xl mx-auto mt-8 mb-12">
        <div id="posts-container">
            {{-- البطاقة الرئيسية --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="p-4 flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('profile.show', $post->user) }}" class="relative">
                            <img src="{{ $post->user->profile_image_url }}"
                                class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm hover:opacity-90 transition"
                                onclick="openModal(this.src)">

                            {{-- شارة المؤسس (أسفل اليمين) --}}
                            @if ($post->user->is_founder)
                                <span class="absolute -bottom-1 -right-1 bg-white rounded-full p-0.5 shadow-sm z-10">
                                    <svg class="w-4 h-4 text-yellow-500" viewBox="0 0 24 24" fill="currentColor">
                                        <path
                                            d="M22.5 12.5c0-1.58-.88-2.95-2.18-3.65.54-1.53.4-3.23-.47-4.59s-2.38-2.11-3.92-2.1c-1.15-1.08-2.68-1.66-4.25-1.66-1.57 0-3.1.58-4.25 1.66-1.54-.01-3.05.74-3.92 2.1s-1.01 3.06-.47 4.59c-1.3.7-2.18 2.07-2.18 3.65 0 1.58.88 2.95 2.18 3.65-.54 1.53-.4 3.23.47 4.59s2.38 2.11 3.92 2.1c1.15 1.08 2.68 1.66 4.25 1.66 1.57 0 3.1-.58 4.25-1.66 1.54.01 3.05-.74 3.92-2.1s1.01-3.06.47-4.59c1.3-.7 2.18-2.07 2.18-3.65zm-12.65 4.51l-3.41-3.41 1.41-1.41 2 2 4.59-4.59 1.41 1.41-6 6z" />
                                    </svg>
                                </span>
                            @endif
                        </a>

                        <div>
                            <div class="flex items-center gap-1.5"> {{-- حاوية للاسم والعلم --}}
                                <a href="{{ route('profile.show', $post->user) }}"
                                    class="block text-sm font-bold text-gray-900 hover:text-blue-600 transition">
                                    {{ $post->user->name }}
                                </a>

                                {{-- العلم بجانب الاسم --}}
                                @if ($post->user->country)
                                    <img src="https://flagcdn.com/w20/{{ $post->user->country_code_short }}.png"
                                        title="{{ $post->user->country }}"
                                        class="w-4 h-auto rounded-[2px] shadow-[0_0_2px_rgba(0,0,0,0.1)]">
                                @endif
                            </div>

                            <p class="text-[11px] text-gray-400 font-medium tracking-tight">
                                {{ $post->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('reports.create', ['type' => 'post', 'id' => $post->id]) }}"
                            class="p-2 text-gray-400 hover:text-red-500 transition-colors" title="Report Post">
                            <i class="fa-solid fa-flag text-xs"></i>
                        </a>
                    </div>
                </div>



                @if ($post->youtube_url && $post->youtube_id)
                    <div class="mt-4 rounded-2xl overflow-hidden shadow-md border border-gray-100 bg-black">
                        <div class="aspect-video w-full h-0 pb-[65%] relative">
                            <iframe class="absolute top-0 left-0 w-full h-full"
                                src="https://www.youtube.com/embed/{{ $post->youtube_id }}" frameborder="0"
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                @endif

                <div class="relative w-full bg-gray-900 rounded-xl overflow-hidden group" x-data="{
                    activeSlide: 0,
                    slidesCount: {{ auth()->check() ? $post->images->count() : 1 }},
                    realCount: {{ $post->images->count() }}
                }">

                    <div class="relative min-h-[300px] max-h-[600px] flex items-center justify-center">
                        @foreach ($post->images as $index => $image)
                            {{-- للعضو: يرى كل الصور | للزائر: يرى الصورة الأولى فقط --}}
                            @if (auth()->check() || $index == 0)
                                <div x-show="activeSlide === {{ $index }}"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 transform scale-95"
                                    x-transition:enter-end="opacity-100 transform scale-100"
                                    class="w-full h-full flex justify-center items-center">
                                    <img src="{{ $image->image_url }}"
                                        class="max-w-full max-h-[600px] object-contain {{ !auth()->check() && $index == 0 ? 'cursor-pointer' : '' }}">
                                </div>
                            @endif
                        @endforeach

                        {{-- رسالة "قفل" تظهر للزوار عند محاولة النقر أو التلميح لوجود المزيد --}}
                        @guest
                            @if ($post->images->count() > 1)
                                <div
                                    class="absolute inset-0 bg-black/40 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center pointer-events-none">
                                    <div
                                        class="bg-black/60 p-4 rounded-2xl border border-white/10 text-center pointer-events-auto">
                                        <i class="fa-solid fa-lock text-purple-500 mb-2"></i>
                                        <p class="text-white text-sm font-bold">+{{ $post->images->count() - 1 }} more
                                            photos</p>
                                        <a href="{{ route('register') }}"
                                            class="text-xs text-purple-400 hover:text-purple-300 underline mt-1 block">Join
                                            us to see all</a>
                                    </div>
                                </div>
                            @endif
                        @endguest
                    </div>

                    @if ($post->images->count() > 1 && auth()->check())
                        <button @click="activeSlide = activeSlide === 0 ? slidesCount - 1 : activeSlide - 1"
                            class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/30 hover:bg-black/60 text-white p-2 rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>

                        <button @click="activeSlide = activeSlide === slidesCount - 1 ? 0 : activeSlide + 1"
                            class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/30 hover:bg-black/60 text-white p-2 rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </button>
                    @endif

                    @if ($post->images->count() > 1)
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                            @auth
                                @foreach ($post->images as $index => $image)
                                    <button @click="activeSlide = {{ $index }}"
                                        :class="activeSlide === {{ $index }} ? 'bg-white w-4' : 'bg-white/50 w-2'"
                                        class="h-2 rounded-full transition-all duration-300"></button>
                                @endforeach
                            @else
                                {{-- للزوار: نقاط وهمية أو نقطة واحدة فقط --}}
                                <div class="h-2 w-4 bg-white rounded-full"></div>
                                <div class="h-2 w-2 bg-white/30 rounded-full"></div>
                                <div class="h-2 w-2 bg-white/30 rounded-full"></div>
                            @endauth
                        </div>
                    @endif
                </div>

                <div class="px-4 pt-4 pb-2 flex items-center justify-between">
                    <div class="flex items-center space-x-6">
                        {{-- Like --}}
                        <form class="like-form" data-type="post" data-id="{{ $post->id }}">
                            @csrf
                            <button type="button" class="like-btn flex items-center group">
                                <i
                                    class="fa-solid fa-heart text-2xl transition-all duration-300 {{ auth()->check() && $post->isLikedBy(auth()->user()) ? 'text-red-500 scale-110' : 'text-gray-300 group-hover:text-red-400' }}"></i>
                                <span
                                    class="like-count ml-2 text-sm font-semibold text-gray-600">{{ $post->likes->count() }}</span>
                            </button>
                        </form>

                        {{-- Comments --}}
                        <div class="flex items-center group">
                            @if ($post->canAcceptCommentsFrom(auth()->user()))
                                <a href="{{ route('Ucomments.view', $post) }}"
                                    class="flex items-center text-gray-300 hover:text-black transition">
                                    <i class="fa-solid fa-comment text-2xl"></i>
                                    <span
                                        class="ml-2 text-sm font-semibold text-gray-600">{{ $post->comments()->count() }}</span>
                                </a>
                            @else
                                <i class="fa-solid fa-comment text-2xl text-gray-100 cursor-not-allowed"></i>
                            @endif
                        </div>

                        {{-- Share Internal --}}
                        <div class="share-container" data-post-id="{{ $post->id }}">
                            @php
                                $shared = $post->shares->where('user_id', auth()->id())->count();
                                $shareCount = $post->shares->count();
                            @endphp

                            @if ($shared)
                                <button class="share-btn text-red-500 hover:text-red-700" data-action="unshare">
                                    <i class="fa-solid fa-ban"></i>
                                    <span>Unshare</span>
                                </button>
                            @else
                                <button class="share-btn text-black hover:text-gray-700" data-action="share">
                                    <i class="fa-solid fa-share"></i>
                                    <span>Share</span>
                                </button>
                            @endif

                            {{-- عداد المشاركات --}}
                            <span class="share-count text-gray-500 text-sm ml-2" data-share-count>
                                {{ $shareCount }}
                            </span>
                        </div>

                    </div>


                    {{-- Save / Unsave --}}
                    @php
                        $isSaved = auth()->check() && auth()->user()->savedPosts->contains($post->id);
                    @endphp

                    <button type="button" class="save-btn flex items-center space-x-1"
                        data-url="{{ route('posts.save', $post) }}">
                        <i
                            class="{{ $isSaved ? 'fa-solid text-black' : 'fa-regular text-gray-400' }} fa-bookmark text-xl transition-all duration-300"></i>
                        <span class="text-sm text-gray-700">{{ $isSaved ? 'Saved' : 'Save' }}</span>
                    </button>
                </div>

                <div class="px-4 pb-4" x-data="{ open: false }"> {{-- استخدام Alpine.js إذا كان متوفراً أو JS عادي --}}
                    <h1 class="text-xl font-extrabold text-gray-900 mb-2 leading-tight">
                        {{ $post->title_en }}
                    </h1>

                    <div class="text-gray-600 text-sm leading-relaxed">
                        @auth
                            {{-- للمسجلين: نصين، واحد قصير وواحد كامل، ونبدل بينهما --}}
                            <span id="short-text">{{ Str::limit($post->description_en, 200) }}</span>
                            <span id="full-text" style="display: none;">{{ $post->description_en }}</span>

                            @if (strlen($post->description_en) > 200)
                                <button onclick="toggleText()" id="read-more-btn"
                                    class="text-purple-700 font-bold hover:underline ml-1">
                                    Read more
                                </button>
                            @endif
                        @else
                            {{-- للزوار: نص مقصوص فقط ورابط يوجه لصفحة الدخول --}}
                            <span>{{ Str::limit($post->description_en, 200) }}</span>
                            <a href="{{ route('login') }}" class="text-purple-700 font-bold hover:underline ml-1">
                                Read more
                            </a>
                        @endauth
                    </div>
                </div>



                <div class="px-4 py-4 bg-gray-50 border-t border-gray-50 flex items-center justify-between">
                    <a href="{{ url()->previous() }}"
                        class="flex items-center text-xs font-bold text-gray-500 hover:text-black transition">
                        <i class="fa-solid fa-arrow-left-long mr-2"></i> BACK
                    </a>


                    {{-- أزرار المشاركة --}}
                    <div class="flex pl-5 mb-3 items-center gap-2">
                        <a target="_blank" title="Share on Facebook"
                            href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('posttt.show', $post)) }}"
                            class="w-8 h-8 flex items-center justify-center bg-[#1877F2] text-white rounded-full hover:opacity-80 transition">
                            <i class="fa-brands fa-facebook-f text-sm"></i>
                        </a>

                        <a target="_blank" title="Share on X"
                            href="https://twitter.com/intent/tweet?url={{ urlencode(route('posttt.show', $post)) }}"
                            class="w-8 h-8 flex items-center justify-center bg-black text-white rounded-full hover:opacity-80 transition">
                            <i class="fa-brands fa-x-twitter text-sm"></i>
                        </a>

                        <a target="_blank" title="Share on WhatsApp"
                            href="https://api.whatsapp.com/send?text={{ urlencode(route('posttt.show', $post)) }}"
                            class="w-8 h-8 flex items-center justify-center bg-[#25D366] text-white rounded-full hover:opacity-80 transition">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                        </a>

                        <button onclick="copyPostLink(this, '{{ route('posttt.show', $post) }}')" title="Copy Link"
                            class="relative w-8 h-8 flex items-center justify-center bg-gray-100 text-gray-600 rounded-full hover:bg-gray-200 transition">
                            <i class="fa-solid fa-link text-xs"></i>
                            <span
                                class="copy-status hidden absolute -top-8 left-1/2 -translate-x-1/2 bg-black text-white text-[10px] px-2 py-1 rounded shadow-lg">
                                Copied!
                            </span>
                        </button>
                    </div>


                </div>
            </div>

        </div>
    </div>










    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script>
        new Swiper(".mySwiper", {
            loop: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            },
        });
    </script>



    <script>
        function toggleText() {
            var shortText = document.getElementById("short-text");
            var fullText = document.getElementById("full-text");
            var btnText = document.getElementById("read-more-btn");

            if (shortText.style.display === "none") {
                shortText.style.display = "inline";
                fullText.style.display = "none";
                btnText.innerHTML = "Read more";
            } else {
                shortText.style.display = "none";
                fullText.style.display = "inline";
                btnText.innerHTML = "Read less";
            }
        }
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // لكل Post ليه سوايبر خاص
            @foreach ($post as $postt)
                new Swiper(".mySwiper-{{ $post->id }}", {
                    loop: true,
                    pagination: {
                        el: ".mySwiper-{{ $post->id }} .swiper-pagination",
                        clickable: true,
                    },
                    navigation: {
                        nextEl: ".mySwiper-{{ $post->id }} .swiper-button-next",
                        prevEl: ".mySwiper-{{ $post->id }} .swiper-button-prev",
                    },
                });
            @endforeach
        });
    </script>




    <script>
        // carsoul
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll("[id^='carousel-']").forEach(carousel => {
                let slides = carousel.querySelectorAll(".slide");
                let current = 0;

                const showSlide = (index) => {
                    slides.forEach((s, i) => s.classList.toggle("hidden", i !== index));
                };

                carousel.querySelector(".prev").addEventListener("click", () => {
                    current = (current - 1 + slides.length) % slides.length;
                    showSlide(current);
                });

                carousel.querySelector(".next").addEventListener("click", () => {
                    current = (current + 1) % slides.length;
                    showSlide(current);
                });
            });
        });








        //  shares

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






        // Likes////

        document.querySelectorAll('.like-form').forEach(form => {
            const button = form.querySelector('.like-btn');
            const likeCount = form.querySelector('.like-count');
            const heartIcon = button.querySelector('i');

            button.addEventListener('click', function() {
                const type = form.dataset.type;
                const id = form.dataset.id;
                const token = form.querySelector('input[name="_token"]').value;

                fetch(`/like/${type}/${id}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.liked) {
                            heartIcon.classList.remove('text-gray-400');
                            heartIcon.classList.add('text-red-500');

                            // نبضة أكبر وأطول ❤️
                            heartIcon.classList.add('scale-150');
                            setTimeout(() => {
                                heartIcon.classList.remove('scale-150');
                            }, 500); // نفس المدة اللي في transition

                        } else {
                            heartIcon.classList.remove('text-red-500');
                            heartIcon.classList.add('text-gray-400');
                        }
                        likeCount.textContent = data.count;
                    })
                    .catch(err => console.error(err));
            });
        });
    </script>











</x-app-layout>
