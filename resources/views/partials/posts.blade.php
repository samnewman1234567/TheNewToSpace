<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="img\users\ToSpace Logo.png">
    <title>ToSpace</title>
</head>

<body>

</body>

</html>



<div class="grid grid-cols-1 gap-6">

    <!-- بيانات المستخدم -->
    <div class="flex items-center justify-between mt-6 pl-6">

        <div class="flex items-center space-x-4">
            @if (isset($post->user) && !empty($post->user->username))
                {{-- حاوية الصورة مع العلم --}}
                <div class="relative">
                    <a href="{{ route('profile.show', $post->user) }}">
                        <img src="{{ $post->user->profile_image_url }}" alt="{{ $post->user->name }}"
                            class="pro rounded-full border w-12 h-12 object-cover cursor-pointer hover:opacity-80 transition">
                    </a>

                    {{-- العلم كـ Badge صغير أسفل يمين الصورة --}}
                    @if ($post->user->country)
                        <div
                            class="absolute -bottom-1 -right-1 border-2 border-white rounded-sm overflow-hidden shadow-sm">
                            <img src="https://flagcdn.com/w20/{{ $post->user->country_code_short }}.png"
                                alt="{{ $post->user->country }}" title="{{ $post->user->country }}"
                                class="w-4 h-auto block">
                        </div>
                    @endif
                </div>
            @else
                {{-- في حال فشل العثور على المستخدم، نعرض صورة افتراضية أو اسم مجهول --}}
                <div class="flex items-center space-x-2">
                    <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-gray-400"></i>
                    </div>
                    <span class="text-xs text-gray-500">Deleted user</span>
                </div>
            @endif

            <div>
                <div class="flex items-center">
                    <h2 class="text-xl mr-2 font-bold">
                        @if (isset($post->user) && !empty($post->user->username))
                            <a href="{{ route('profile.show', $post->user) }}" class="hover:underline">
                                {{ $post->user->name }}
                            </a>
                        @else
                            {{-- في حال فشل العثور على المستخدم، نعرض صورة افتراضية أو اسم مجهول --}}
                            <div class="flex items-center space-x-2">
                                <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <span class="text-xs text-gray-500">Deleted user</span>
                            </div>
                        @endif

                        {{-- شارة المؤسس بجانب الاسم مباشرة --}}
                        @if ($post->user->is_founder)
                            <span title="Founder Member" class="text-yellow-500">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M22.5 12.5c0-1.58-.88-2.95-2.18-3.65.54-1.53.4-3.23-.47-4.59s-2.38-2.11-3.92-2.1c-1.15-1.08-2.68-1.66-4.25-1.66-1.57 0-3.1.58-4.25 1.66-1.54-.01-3.05.74-3.92 2.1s-1.01 3.06-.47 4.59c-1.3.7-2.18 2.07-2.18 3.65 0 1.58.88 2.95 2.18 3.65-.54 1.53-.4 3.23.47 4.59s2.38 2.11 3.92 2.1c1.15 1.08 2.68 1.66 4.25 1.66 1.57 0 3.1-.58 4.25-1.66 1.54.01 3.05-.74 3.92-2.1s1.01-3.06.47-4.59c1.3-.7 2.18-2.07 2.18-3.65zm-12.65 4.51l-3.41-3.41 1.41-1.41 2 2 4.59-4.59 1.41 1.41-6 6z" />
                                </svg>
                            </span>
                        @endif

                    </h2>

                    @if (auth()->check())
                        @if (auth()->id() !== $post->user->id)
                            @php
                                $isFollowing = auth()->user()->isFollowing($post->user->id);
                                $isPending = auth()->user()->hasPendingRequest($post->user->id);
                            @endphp

                            <button
                                class="follow-btn px-3 py-1 rounded-full text-xs font-bold transition-all
    {{ $isFollowing ? 'bg-gray-300 text-black' : ($isPending ? 'bg-yellow-400 text-black' : 'bg-black text-white') }}"
                                data-user-id="{{ $post->user->id }}"
                                data-follow-url="{{ url('/follow/' . $post->user->id) }}"
                                data-unfollow-url="{{ url('/unfollow/' . $post->user->id) }}"
                                data-cancel-url="{{ url('/follow-requests/' . $post->user->id . '/cancel') }}"
                                data-following="{{ $isFollowing ? 'true' : 'false' }}"
                                data-request-pending="{{ $isPending ? 'true' : 'false' }}"
                                data-is-private="{{ $post->user->is_private ? 'true' : 'false' }}">
                                {{ $isFollowing ? 'Unfollow' : ($isPending ? 'Request Sent' : 'Follow') }}
                            </button>
                        @endif

                    @endif
                </div>

                <div class="flex items-center gap-3">
                    <p class="text-gray-500 text-sm">{{ $post->created_at->diffForHumans() }}</p>
                    <a href="{{ route('reports.create', ['type' => 'post', 'id' => $post->id]) }}"
                        class="text-xs text-red-600 hover:underline">
                        <i class="fa-solid fa-flag"></i> Report
                    </a>
                </div>
            </div>
        </div>


    </div>


    @if ($post->youtube_url && $post->youtube_id)
        <div class="mt-4 rounded-2xl overflow-hidden shadow-md border border-gray-100 bg-black">
            <div class="aspect-video w-full h-0 pb-[65%] relative">
                <iframe class="absolute top-0 left-0 w-full h-full"
                    src="https://www.youtube.com/embed/{{ $post->youtube_id }}" frameborder="0" allowfullscreen>
                </iframe>
            </div>
        </div>
    @endif


    <!-- صور البوست -->
    <div x-data="{}" x-init="new Swiper('.mySwiper-{{ $post->id }}', {
        loop: {{ auth()->check() ? 'true' : 'false' }},
        allowTouchMove: {{ auth()->check() ? 'true' : 'false' }},
        pagination: {
            el: '.mySwiper-{{ $post->id }} .swiper-pagination',
            clickable: {{ auth()->check() ? 'true' : 'false' }}
        },
        navigation: {
            nextEl: '.mySwiper-{{ $post->id }} .swiper-button-next',
            prevEl: '.mySwiper-{{ $post->id }} .swiper-button-prev'
        },
    })">

        @if ($post->images->count() > 1)
            {{-- سلايدر Swiper --}}
            <div class="swiper mySwiper-{{ $post->id }} w-full relative group">
                <div class="swiper-wrapper">
                    @foreach ($post->images as $index => $image)
                        {{-- إذا كان زائراً، نعرض فقط أول صورة --}}
                        @if ($index == 0 || auth()->check())
                            <div class="swiper-slide">
                                <img src="{{ $image->image_url }}" alt="Post Image"
                                    class="w-full h-96 object-contain bg-gray-100 rounded shadow-sm">
                            </div>
                        @endif
                    @endforeach
                </div>

                @auth
                    {{-- أزرار التحكم تظهر فقط للأعضاء --}}
                    <div
                        class="swiper-button-next !w-8 !h-8 after:!text-[10px] bg-white/90 rounded-full shadow opacity-0 group-hover:opacity-100 transition">
                    </div>
                    <div
                        class="swiper-button-prev !w-8 !h-8 after:!text-[10px] bg-white/90 rounded-full shadow opacity-0 group-hover:opacity-100 transition">
                    </div>
                    <div class="swiper-pagination"></div>
                @else
                    {{-- مؤشر "عدد الصور" للزوار للتشويق --}}
                    <div
                        class="absolute bottom-4 right-4 z-10 bg-black/70 text-white text-[11px] px-3 py-1.5 rounded-full backdrop-blur-sm flex items-center gap-2">
                        <i class="fa-solid fa-images"></i>
                        <span>+{{ $post->images->count() - 1 }} more photos</span>
                        <a href="{{ route('login') }}"
                            class="text-purple-400 hover:text-purple-300 font-bold ml-1 border-l border-white/20 pl-2">Join
                            us</a>
                    </div>
                @endauth
            </div>
        @else
            {{-- صورة واحدة فقط --}}
            @if ($post->images->isNotEmpty())
                <img src="{{ $post->images->first()->image_url }}" alt="Post Image"
                    class="w-full h-96 object-contain bg-gray-100 rounded">
            @endif
        @endif
    </div>







    <!-- نصوص المنشور -->
    <div class="px-4 pb-4">
        <h1 class="text-xl font-extrabold text-gray-900 mb-2 leading-tight">
            {{ $post->title_en }}
        </h1>

        <p class="text-gray-600 text-sm leading-relaxed">
            @if ($showFull)
                {{-- عرض النص كاملاً --}}
                {{ $post->description_en }}

                {{-- زر العودة للوضع المختصر --}}
                <button wire:click="$set('showFull', false)" class="text-purple-700 font-bold hover:underline ml-1">
                    Show less
                </button>
            @else
                {{-- عرض النص مقصوصاً --}}
                {{ Str::limit($post->description_en, 200) }}

                @auth
                    @if (strlen($post->description_en) > 200)
                        <button wire:click="$set('showFull', true)" class="text-purple-700 font-bold hover:underline ml-1">
                            Read more
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-purple-700 font-bold hover:underline ml-1">
                        Read more
                    </a>
                @endauth
            @endif
        </p>
    </div>

    <div class="flex justify-around gap-3 mb-4 pl-4 items-center">


        <form class="like-form" data-type="post" data-id="{{ $post->id }}">
            @csrf

            <div class="flex justify-between items-center space-x-2">

                <button type="button" class="flex items-center space-x-1 like-btn">
                    <i
                        class="fa-solid fa-heart transition transform {{ auth()->check() && $post->isLikedBy(auth()->user()) ? 'text-red-500 scale-110' : 'text-gray-400' }}"></i>
                </button>

                <span class="like-count cursor-pointer text-sm text-gray-500"
                    onclick="window.location.href='{{ route('posts.likes', $post->slug) }}'">
                    {{ $post->likes->count() }}
                </span>
            </div>
        </form>



        {{-- Comments --}}
        @if ($post->canAcceptCommentsFrom(auth()->user()))
            <a href="{{ route('Ucomments.view', $post) }}">
                <i class="fa-solid fa-comment"></i> {{ $post->comments()->count() }}
            </a>
        @else
            <i class="fa-solid fa-comment text-gray-500 cursor-not-allowed"></i>
        @endif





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






        @if ($post->slug)
            <a href="{{ route('posttt.show', ['post' => $post->slug]) }}"
                class="block mt-2 text-black hover:underline text-sm">
                <i class="fa-solid fa-eye"></i> View Post
            </a>
        @else
            <span class="text-gray-400 text-xs italic">Pending...</span>
        @endif












    </div>



    <!-- أزرار التعديل والحذف -->
    @if (Auth::check() && Auth::id() === $post->user_id)
        <div class="flex justify-end space-x-2 p-4 border-t bg-gray-50">
            <!-- زر التعديل -->
            <a href="{{ route('posttt.edit', $post->id) }}"
                class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition text-sm font-medium">
                <i class="fa-solid fa-pen"></i> Edit
            </a>

            <!-- زر الحذف -->
            <form action="{{ route('posttt.destroy', $post->id) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this post?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition text-sm font-medium">
                    <i class="fa-solid fa-trash"></i> Delete
                </button>
            </form>
        </div>
    @endif


    {{-- أزرار المشاركة (تم نقلها لليسار وتصغيرها لتناسب التصميم) --}}
    <div class="flex gap-2 ml-5 mb-3">
        <a target="_blank" title="Share on Facebook"
            href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('posttt.show', $post)) }}"
            class="w-8 h-8 flex items-center justify-center bg-blue-600 text-white rounded-full text-xs hover:bg-blue-700 transition">
            <i class="fa-brands fa-facebook"></i>
        </a>

        <a target="_blank" title="Share on X"
            href="https://twitter.com/intent/tweet?url={{ urlencode(route('posttt.show', $post)) }}"
            class="w-8 h-8 flex items-center justify-center bg-black text-white rounded-full text-xs hover:opacity-80 transition">
            <i class="fa-brands fa-x-twitter"></i>
        </a>

        <a target="_blank" title="Share on WhatsApp"
            href="https://api.whatsapp.com/send?text={{ urlencode(route('posttt.show', $post)) }}"
            class="w-8 h-8 flex items-center justify-center bg-green-600 text-white rounded-full text-xs hover:bg-green-700 transition">
            <i class="fa-brands fa-whatsapp"></i>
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
