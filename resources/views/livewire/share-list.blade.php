<div>


    @auth
        {{-- 🔍 Search Bar --}}
        <div class="flex justify-center items-center mt-5 px-4">
            <div class="relative w-full max-w-2xl">
                {{-- ربط المدخل بمتغير search في Livewire --}}
                <input type="text" wire:model.live.debounce.500ms="search"
                    placeholder="Search shared posts by title, description or username..."
                    class="w-full border border-gray-300 rounded-full px-5 py-3 pl-12 focus:outline-none focus:ring-2 focus:ring-black transition shadow-sm">

                <div class="absolute left-4 top-3.5 text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>

                {{-- مؤشر تحميل صغير يظهر أثناء البحث --}}
                <div wire:loading wire:target="search" class="absolute right-4 top-3.5">
                    <div class="animate-spin h-5 w-5 border-2 border-black border-t-transparent rounded-full"></div>
                </div>
            </div>
        </div>
    @endauth

    <hr class="my-8 border-gray-100">


    <div class="max-w-4xl mx-auto p-6">


        <div class="grid grid-cols-1 gap-6">

            <div id="posts-container">
                @forelse ($shares as $share)
                    <div class="post-card bg-white shadow mt-5 rounded-lg overflow-visible flex flex-col"
                        data-postid="{{ $share->post_id }}" data-sharedid="{{ $share->id }}"
                        wire:key="{{ $share->post->id }}">


                        {{-- User details --}}
                        <div class="flex items-center justify-between pl-5 mt-5 mb-6">
                            <div class="flex items-center space-x-4">
                                {{-- User image --}}
                                {{-- حاوية الصورة مع العلم (نفس نظام الصفحة الرئيسية) --}}
                                <div class="relative inline-block">
                                    <a href="{{ route('profile.show', $share->post->user) }}">
                                        <img src="{{ $share->post->user->profile_image_url }}" alt="User Image"
                                            class="rounded-full border-2 border-white w-12 h-12 object-cover cursor-pointer hover:opacity-80 transition shadow-sm">
                                    </a>

                                    {{-- العلم كـ Badge في الزاوية --}}
                                    @if ($share->post->user->country)
                                        <div class="absolute -bottom-0.5 -right-0.5 z-10">
                                            <img src="https://flagcdn.com/w40/{{ $share->post->user->country_code_short }}.png"
                                                alt="{{ $share->post->user->country }}"
                                                title="{{ $share->post->user->country }}"
                                                class="w-5 h-auto rounded-sm border border-white shadow-sm block">
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    <div class="flex items-center gap-2">
                                        {{-- User name --}}
                                        <h2 class="text-lg font-bold">
                                            <a href="{{ route('profile.show', $share->post->user) }}"
                                                class="hover:underline">
                                                {{ $share->post->user->name }}
                                            </a>



                                        </h2>


                                        @auth
                                            @if (auth()->id() !== $share->post->user->id)
                                                @php
                                                    $isFollowing = auth()
                                                        ->user()
                                                        ->isFollowing($share->post->user->id);
                                                    $isPending = auth()
                                                        ->user()
                                                        ->hasPendingRequest($share->post->user->id);
                                                @endphp

                                                <button
                                                    class="follow-btn px-3 py-1 rounded-full text-xs font-bold transition-all
        {{ $isFollowing ? 'bg-gray-300 text-black' : ($isPending ? 'bg-yellow-400 text-black' : 'bg-black text-white') }}"
                                                    data-user-id="{{ $share->post->user->id }}"
                                                    data-follow-url="{{ url('/follow/' . $share->post->user->id) }}"
                                                    data-unfollow-url="{{ url('/unfollow/' . $share->post->user->id) }}"
                                                    data-cancel-url="{{ url('/follow-requests/' . $share->post->user->id . '/cancel') }}"
                                                    data-following="{{ $isFollowing ? 'true' : 'false' }}"
                                                    data-request-pending="{{ $isPending ? 'true' : 'false' }}"
                                                    data-is-private="{{ $share->post->user->is_private ? 'true' : 'false' }}">
                                                    {{ $isFollowing ? 'Unfollow' : ($isPending ? 'Request Sent' : 'Follow') }}
                                                </button>
                                            @endif
                                        @else
                                            <i class="fa-regular fa-heart cursor-pointer"
                                                onclick="window.location.href='/login'"></i>
                                        @endauth

                                        {{-- شارة المؤسس بجانب الاسم مباشرة --}}
                                        @if ($share->post->user->is_founder)
                                            <span title="Founder Member" class="text-yellow-500">
                                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                                    <path
                                                        d="M22.5 12.5c0-1.58-.88-2.95-2.18-3.65.54-1.53.4-3.23-.47-4.59s-2.38-2.11-3.92-2.1c-1.15-1.08-2.68-1.66-4.25-1.66-1.57 0-3.1.58-4.25 1.66-1.54-.01-3.05.74-3.92 2.1s-1.01 3.06-.47 4.59c-1.3.7-2.18 2.07-2.18 3.65 0 1.58.88 2.95 2.18 3.65-.54 1.53-.4 3.23.47 4.59s2.38 2.11 3.92 2.1c1.15 1.08 2.68 1.66 4.25 1.66 1.57 0 3.1-.58 4.25-1.66 1.54.01 3.05-.74 3.92-2.1s1.01-3.06.47-4.59c1.3-.7 2.18-2.07 2.18-3.65zm-12.65 4.51l-3.41-3.41 1.41-1.41 2 2 4.59-4.59 1.41 1.41-6 6z" />
                                                </svg>
                                            </span>
                                        @endif


                                    </div>

                                    {{-- Report Link --}}
                                    <a href="{{ route('reports.create', ['type' => 'post', 'id' => $share->post->id]) }}"
                                        class="text-xs text-red-600 hover:underline block mt-1">
                                        <i class="fa-solid fa-flag"></i> Report
                                    </a>


                                </div>
                            </div>


                        </div>


                        @if ($share->post->youtube_url && $share->post->youtube_id)
                            <div class="mt-4 rounded-2xl overflow-hidden shadow-md border border-gray-100 bg-black">
                                <div class="aspect-video w-full h-0 pb-[65%] relative">
                                    <iframe class="absolute top-0 left-0 w-full h-full"
                                        src="https://www.youtube.com/embed/{{ $share->post->youtube_id }}"
                                        frameborder="0" allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                        @endif


                        {{-- Image post --}}
                        <!-- صور البوست -->
                        <div x-data="{}" x-init="new Swiper('.mySwiper-{{ $share->post->id }}', {
                            loop: {{ auth()->check() ? 'true' : 'false' }},
                            {{-- منع الدوران التلقائي للزوار --}}
                            allowTouchMove: {{ auth()->check() ? 'true' : 'false' }},
                            {{-- منع السحب بالإصبع للزوار --}}
                            pagination: {
                                el: '.mySwiper-{{ $share->post->id }} .swiper-pagination',
                                clickable: {{ auth()->check() ? 'true' : 'false' }}
                            },
                            navigation: {
                                nextEl: '.mySwiper-{{ $share->post->id }} .swiper-button-next',
                                prevEl: '.mySwiper-{{ $share->post->id }} .swiper-button-prev'
                            },
                        })">

                            @php
                                $images = $share->post->images;
                                $canSeeMore = auth()->check(); // هل هو مسجل؟
                            @endphp

                            @if ($images->count() > 1)
                                <div class="swiper mySwiper-{{ $share->post->id }} w-full relative group">
                                    <div class="swiper-wrapper">
                                        @foreach ($images as $index => $image)
                                            {{-- للزوار: اعرض أول صورة فقط، والبقية لا تظهر أو تظهر مشفرة --}}
                                            @if ($index == 0 || $canSeeMore)
                                                <div class="swiper-slide relative">
                                                    <img src="{{ $image->image_url }}" alt="Post Image"
                                                        class="w-full h-96 object-contain bg-gray-100 rounded">

                                                    {{-- طبقة حماية إذا لم يكن مسجلاً على الصور الإضافية --}}
                                                    @if ($index > 0 && !$canSeeMore)
                                                        <div
                                                            class="absolute inset-0 bg-gray-200/50 backdrop-blur-md flex items-center justify-center">
                                                            <i class="fa-solid fa-lock text-gray-400 text-3xl"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>

                                    {{-- أزرار التنقل تظهر فقط للمسجلين --}}
                                    @auth
                                        <div
                                            class="swiper-button-next !w-8 !h-8 after:!text-xs bg-white/80 rounded-full shadow-sm opacity-0 group-hover:opacity-100 transition">
                                        </div>
                                        <div
                                            class="swiper-button-prev !w-8 !h-8 after:!text-xs bg-white/80 rounded-full shadow-sm opacity-0 group-hover:opacity-100 transition">
                                        </div>
                                        <div class="swiper-pagination"></div>
                                    @else
                                        {{-- رسالة تظهر فوق السلايدر للزوار تخبرهم بوجود المزيد من الصور --}}
                                        <div
                                            class="absolute bottom-4 right-4 z-10 bg-black/60 text-white text-[10px] px-2 py-1 rounded-md backdrop-blur-sm">
                                            +{{ $images->count() - 1 }} more photos. <a href="{{ route('login') }}"
                                                class="underline font-bold">Sign in</a>
                                        </div>
                                    @endauth
                                </div>
                            @else
                                {{-- حالة الصورة الواحدة --}}
                                @if ($images->isNotEmpty())
                                    <img src="{{ $images->first()->image_url }}" alt="Post Image"
                                        class="w-full h-96 object-contain bg-gray-100 rounded">
                                @endif
                            @endif
                        </div>


                        @php

                            $shareUsers = $share->post->shares->map(function ($share) {
                                return [
                                    'id' => $share->user->id,
                                    'name' => $share->user->name,
                                    'profile_image' => $share->user->profile_image_url,
                                ];
                            });

                            $shareCount = count($shareUsers);
                        @endphp
                        @if ($shareCount > 0)
                            <div class="px-3 pt-2 text-xs text-gray-500 flex items-center space-x-1">
                                <i class="fa-solid fa-share text-blue-500"></i>
                                <span>
                                    <a href="{{ route('posts.shares', $share->post->slug) }}"
                                        class="font-semibold hover:underline">
                                        {{ $shareCount }} {{ Str::plural('person', $shareCount) }} shared this post
                                    </a>
                                </span>
                            </div>
                        @endif









                        {{-- post detalis --}}
                        <div class="p-3 flex-1">
                            {{-- العنوان --}}
                            <h3 class="font-semibold text-lg text-gray-900 leading-tight">
                                {{ $share->post->title_en }}
                            </h3>

                            {{-- الوصف --}}
                            <p class="text-gray-700 text-sm mt-2">
                                @if ($showFull)
                                    {{-- عرض النص كاملاً --}}
                                    {{ strip_tags($share->post->description_en) }}

                                    <button wire:click="$set('showFull', false)"
                                        class="text-blue-600 font-bold hover:underline ml-1">
                                        Show less
                                    </button>
                                @else
                                    {{-- عرض النص مقصوصاً --}}
                                    {{ Str::limit(strip_tags($share->post->description_en), 180) }}

                                    @auth
                                        @if (strlen(strip_tags($share->post->description_en)) > 180)
                                            <button wire:click="$set('showFull', true)"
                                                class="text-blue-600 font-bold hover:underline ml-1">
                                                Read more
                                            </button>
                                        @endif
                                    @else
                                        {{-- الزائر يذهب لصفحة الدخول --}}
                                        <a href="{{ route('login') }}"
                                            class="text-purple-700 font-bold hover:underline ml-1">
                                            Read more
                                        </a>
                                    @endauth
                                @endif
                            </p>

                            <p class="text-xs text-gray-500 mt-2">
                                {{ $share->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <div class="flex justify-around items-center ">


                            {{-- Actions and likes --}}
                            <div class="p-3 border-t flex justify-between items-center" x-data="{
                                liked: {{ $share->post->isLikedBy(auth()->user()) ? 'true' : 'false' }},
                                count: {{ $share->post->likes->count() }}
                            }">

                                <div class="flex items-center space-x-2">
                                    {{-- عند الضغط: نغير الشكل فوراً عبر Alpine ثم نرسل الطلب للسيرفر عبر Livewire --}}
                                    <button type="button"
                                        @click="liked = !liked; liked ? count++ : count--; $wire.toggleLike({{ $share->post->id }}, 'post')"
                                        class="flex items-center space-x-1 focus:outline-none">

                                        <i class="fa-solid fa-heart transition-all duration-300 transform"
                                            :class="liked ? 'text-red-500 scale-110' : 'text-gray-400 scale-100'"
                                            x-on:click="$el.classList.add('scale-150'); setTimeout(() => $el.classList.remove('scale-150'), 300)">
                                        </i>
                                    </button>

                                    <span class="like-count cursor-pointer text-sm text-gray-500" x-text="count"
                                        onclick="window.location.href='{{ route('posts.likes', $share->post->slug) }}'">
                                    </span>
                                </div>
                            </div>




                            {{-- Comments --}}
                            @if ($share->post->canAcceptCommentsFrom(auth()->user()))
                                <a href="{{ route('Ucomments.view', $share->post->slug) }}">
                                    <i class="fa-solid fa-comment"></i> {{ $share->post->comments()->count() }}
                                </a>
                            @else
                                <i class="fa-solid fa-comment text-gray-500 cursor-not-allowed"></i>
                                {{ $share->post->comments()->count() }}
                            @endif







                            {{-- Save / Unsave --}}
                            @php
                                $isSaved = auth()->check() && auth()->user()->savedPosts->contains($share->post->id);
                            @endphp

                            <button type="button" class="save-btn flex items-center space-x-1"
                                data-url="{{ route('posts.save', $share->post) }}">
                                <i
                                    class="{{ $isSaved ? 'fa-solid text-black' : 'fa-regular text-gray-400' }} fa-bookmark text-xl transition-all duration-300"></i>
                                <span class="text-sm text-gray-700">{{ $isSaved ? 'Saved' : 'Save' }}</span>
                            </button>



                            <div class="share-container" data-post-id="{{ $share->post->id }}">
                                @php
                                    $shared = $share->post->shares->where('user_id', auth()->id())->count();
                                    $shareCount = $share->post->shares->count();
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




                            <a href="{{ route('posttt.show', $share->post->slug) }}"
                                class="block mt-2 text-black hover:underline text-sm">
                                <i class="fa-solid fa-eye"></i> View Post
                            </a>


                        </div>



                        {{-- أزرار المشاركة السريعة --}}
                        <div class="flex pl-5 mb-3 gap-1.5 pr-4">
                            <a target="_blank" title="Facebook"
                                href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('posts.shares', $share->post)) }}"
                                class="w-7 h-7 flex items-center justify-center bg-blue-600 text-white rounded-full text-[10px] hover:opacity-80 transition">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>

                            <a target="_blank" title="X"
                                href="https://twitter.com/intent/tweet?url={{ urlencode(route('posts.shares', $share->post)) }}"
                                class="w-7 h-7 flex items-center justify-center bg-black text-white rounded-full text-[10px] hover:opacity-80 transition">
                                <i class="fa-brands fa-x-twitter"></i>
                            </a>

                            <a target="_blank" title="WhatsApp"
                                href="https://api.whatsapp.com/send?text={{ urlencode(route('posts.shares', $share->post)) }}"
                                class="w-7 h-7 flex items-center justify-center bg-green-600 text-white rounded-full text-[10px] hover:opacity-80 transition">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>

                            <button onclick="copyPostLink(this, '{{ route('posttt.show', $share->post) }}')"
                                title="Copy Link"
                                class="relative w-8 h-8 flex items-center justify-center bg-gray-100 text-gray-600 rounded-full hover:bg-gray-200 transition">
                                <i class="fa-solid fa-link text-xs"></i>
                                <span
                                    class="copy-status hidden absolute -top-8 left-1/2 -translate-x-1/2 bg-black text-white text-[10px] px-2 py-1 rounded shadow-lg">
                                    Copied!
                                </span>
                            </button>
                        </div>



                    </div>



                @empty
                    <x-empty-state title="No posts yet"
                        subtitle="Your feed is looking a bit quiet. Follow some friends or start share posts or search about found posts!"
                        icon="posts">
                    </x-empty-state>
                @endforelse
            </div>

        </div>




        @auth
            @if ($hasMore)
                <div class="flex justify-center mt-10 mb-10 px-4">
                    <button wire:click="loadMore" wire:loading.attr="disabled"
                        class="w-full max-w-md py-4 font-semibold text-white bg-black rounded-xl hover:bg-gray-800 active:scale-[0.98] disabled:opacity-60 transition-all shadow-lg flex items-center justify-center">

                        <span wire:loading.remove wire:target="loadMore">Show more posts</span>
                        <span wire:loading wire:target="loadMore">Sorting the best for you...</span>
                    </button>
                </div>
            @endif
        @else
            <div class="mt-8 p-4 bg-white/5 border border-dashed border-white/20 rounded-xl text-center">
                <p class="text-sm text-gray-400">Sign Up to see more posts</p>
                <a href="{{ route('register') }}" class="text-purple-700 font-bold hover:underline">Join us now</a>
            </div>
        @endauth




    </div>


</div>
