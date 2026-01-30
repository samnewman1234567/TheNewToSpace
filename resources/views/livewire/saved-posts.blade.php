<div>

    <div class="grid grid-cols-1 gap-6">
        <div id="posts-container">
            @forelse ($savedPosts as $post)
                <div class="bg-white shadow rounded-lg overflow-visible">




                    <div class="flex items-center justify-between mb-6 p-4 bg-white rounded-lg">
                        <div class="flex items-center space-x-4">
                            {{-- صورة المستخدم --}}
                            <div class="relative inline-block">
                                <a href="{{ route('profile.show', $post->user) }}">
                                    <img src="{{ $post->user->profile_image_url }}" alt="User Image"
                                        class="rounded-full border-2 border-white w-12 h-12 object-cover cursor-pointer hover:opacity-80 transition shadow-sm">
                                </a>

                                {{-- العلم كـ Badge في الزاوية --}}
                                @if ($post->user->country)
                                    <div class="absolute -bottom-0.5 -right-0.5 z-10">
                                        <img src="https://flagcdn.com/w40/{{ $post->user->country_code_short }}.png"
                                            alt="{{ $post->user->country }}" title="{{ $post->user->country }}"
                                            class="w-5 h-auto rounded-sm border border-white shadow-sm block">
                                    </div>
                                @endif
                            </div>

                            <div>
                                <div class="flex items-center flex-wrap gap-2">
                                    {{-- اسم المستخدم --}}
                                    <h2 class="text-lg font-bold">
                                        <a href="{{ route('profile.show', $post->user) }}" class="hover:underline">
                                            {{ $post->user->name }}
                                        </a>

                                    </h2>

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

                                    {{-- شارة المؤسس بجانب الاسم مباشرة --}}
                                    @if ($post->user->is_founder)
                                        <span title="Founder Member" class="text-yellow-500">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M22.5 12.5c0-1.58-.88-2.95-2.18-3.65.54-1.53.4-3.23-.47-4.59s-2.38-2.11-3.92-2.1c-1.15-1.08-2.68-1.66-4.25-1.66-1.57 0-3.1.58-4.25 1.66-1.54-.01-3.05.74-3.92 2.1s-1.01 3.06-.47 4.59c-1.3.7-2.18 2.07-2.18 3.65 0 1.58.88 2.95 2.18 3.65-.54 1.53-.4 3.23.47 4.59s2.38 2.11 3.92 2.1c1.15 1.08 2.68 1.66 4.25 1.66 1.57 0 3.1-.58 4.25-1.66 1.54.01 3.05-.74 3.92-2.1s1.01-3.06.47-4.59c1.3-.7 2.18-2.07 2.18-3.65zm-12.65 4.51l-3.41-3.41 1.41-1.41 2 2 4.59-4.59 1.41 1.41-6 6z" />
                                            </svg>
                                        </span>
                                    @endif

                                </div>

                                {{-- زر التبليغ --}}
                                <a href="{{ route('reports.create', ['type' => 'post', 'id' => $post->id]) }}"
                                    class="text-xs text-red-600 hover:underline flex items-center ml-1">
                                    <i class="fa-solid fa-flag mr-1"></i> Report
                                </a>

                                {{-- وقت النشر --}}
                                <p class="text-gray-500 text-xs mt-0.5">{{ $post->created_at->diffForHumans() }}</p>
                            </div>
                        </div>


                    </div>



                    @if ($post->youtube_url && $post->youtube_id)
                        <div class="mt-4 rounded-2xl overflow-hidden shadow-md border border-gray-100 bg-black">
                            <div class="aspect-video w-full h-0 pb-[56.25%] relative">
                                <iframe class="absolute top-0 left-0 w-full h-full"
                                    src="https://www.youtube.com/embed/{{ $post->youtube_id }}" frameborder="0"
                                    allowfullscreen>
                                </iframe>
                            </div>
                        </div>
                    @endif


                    <!-- صور البوست -->
                    <div x-data="{}" x-init="new Swiper('.mySwiper-{{ $post->id }}', {
                        loop: true,
                        pagination: {
                            el: '.mySwiper-{{ $post->id }} .swiper-pagination',
                            clickable: true
                        },
                        navigation: {
                            nextEl: '.mySwiper-{{ $post->id }} .swiper-button-next',
                            prevEl: '.mySwiper-{{ $post->id }} .swiper-button-prev'
                        },
                    })" class="w-full relative">

                        @if ($post->images->count() > 1)
                            {{-- سلايدر Swiper --}}
                            <div class="swiper mySwiper-{{ $post->id }} w-full group">
                                <div class="swiper-wrapper">
                                    @foreach ($post->images as $image)
                                        <div class="swiper-slide">
                                            <img src="{{ $image->image_url }}" alt="Post Image"
                                                class="w-full h-96 object-contain bg-gray-100 rounded shadow-sm">
                                        </div>
                                    @endforeach
                                </div>

                                <div class="swiper-button-next opacity-0 group-hover:opacity-100 transition-opacity">
                                </div>
                                <div class="swiper-button-prev opacity-0 group-hover:opacity-100 transition-opacity">
                                </div>

                                <div class="swiper-pagination"></div>
                            </div>
                        @else
                            {{-- صورة واحدة --}}
                            @if ($post->images->isNotEmpty())
                                <img src="{{ $post->images->first()->image_url }}" alt="Post Image"
                                    class="w-full h-96 object-contain bg-gray-100 rounded shadow-sm">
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
                                <button wire:click="$set('showFull', false)"
                                    class="text-purple-700 font-bold hover:underline ml-1">
                                    Show less
                                </button>
                            @else
                                {{-- عرض النص مقصوصاً --}}
                                {{ Str::limit($post->description_en, 200) }}

                                @auth
                                    @if (strlen($post->description_en) > 200)
                                        <button wire:click="$set('showFull', true)"
                                            class="text-purple-700 font-bold hover:underline ml-1">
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


                    <!-- الأكشنات -->
                    <div class="flex justify-around items-center mb-4 pl-4">
                        {{-- Like Button --}}
                        <div class="flex items-center space-x-2" x-data="{
                            liked: {{ auth()->check() && $post->isLikedBy(auth()->user()) ? 'true' : 'false' }},
                            count: {{ $post->likes_count ?? $post->likes->count() }}
                        }">

                            <button type="button" {{-- استدعاء دالة Livewire وتحديث الحالة في Alpine فوراً --}}
                                @click="liked = !liked; liked ? count++ : count--; $wire.toggleLike({{ $post->id }})"
                                class="flex items-center space-x-1 focus:outline-none group">

                                <i class="fa-solid fa-heart transition-all duration-300 transform"
                                    :class="liked ? 'text-red-500 scale-110' :
                                        'text-gray-400 scale-100 group-hover:text-gray-600'"
                                    {{-- تأثير النبضة عند الضغط --}}
                                    x-on:click="$el.classList.add('scale-150'); setTimeout(() => $el.classList.remove('scale-150'), 300)">
                                </i>

                                <span class="like-count cursor-pointer text-sm text-gray-500 hover:underline"
                                    x-text="count"
                                    @click.stop="window.location.href='{{ route('posts.likes', $post->slug) }}'">
                                </span>
                            </button>
                        </div>




                        {{-- Comments --}}
                        @if ($post->canAcceptCommentsFrom(auth()->user()))
                            <a href="{{ route('Ucomments.view', $post) }}">
                                <i class="fa-solid fa-comment"></i> {{ $post->comments()->count() }}
                            </a>
                        @else
                            <i class="fa-solid fa-comment text-gray-500 cursor-not-allowed"></i>
                            {{ $post->comments()->count() }}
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



                        {{-- Share --}}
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


                        <a href="{{ route('posttt.show', $post) }}"
                            class="block mt-2 text-black hover:underline text-sm">
                            <i class="fa-solid fa-eye"></i> View Post
                        </a>

                    </div>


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




                    <!-- أزرار التعديل والحذف -->
                    @if (Auth::check() && Auth::id() === $post->user_id)
                        <div class="flex justify-end space-x-2 p-4 border-t bg-gray-50">
                            <a href="{{ route('posttt.edit', $post->id) }}"
                                class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm font-medium">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>

                            <form action="{{ route('posttt.destroy', $post->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-sm font-medium">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <x-empty-state title="No posts yet"
                    subtitle="Your feed is looking a bit quiet. Follow some friends or start save posts or search about found posts!"
                    icon="posts">
                </x-empty-state>
            @endforelse
        </div>
    </div>

    @if ($hasMore)
        <div class="flex justify-center mt-10 mb-10">
            <button wire:click="loadMore" wire:loading.attr="disabled"
                class="w-full max-w-md py-4 font-semibold text-white bg-black rounded-xl hover:bg-gray-800 transition-all flex items-center justify-center shadow-lg">
                <span wire:loading.remove wire:target="loadMore">Show more saved posts</span>
                <span wire:loading wire:target="loadMore">Loading...</span>
            </button>
        </div>
    @endif

</div>
