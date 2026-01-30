<div>



    <div class="max-w-6xl mx-auto p-6 bg-white mt-9 overflow-auto rounded-lg shadow">




        <div class="flex items-center space-x-2">


            @if ($user->is_private)
                <span class="text-sm px-2 py-1 bg-gray-200 text-gray-700 rounded flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 11c0-1.657-1.343-3-3-3S6 9.343 6 11v2H4v6h16v-6h-2v-2c0-1.657-1.343-3-3-3z" />
                    </svg>
                    Private
                </span>
            @endif
        </div>




        <div class="relative max-w-3xl mx-auto p-6 bg-white mt-9 overflow-auto rounded-lg ">
            <div class="flex flex-col sm:flex-row items-center sm:items-start sm:space-x-4 space-y-4 sm:space-y-0">
                <div class="relative">


                    <!-- صورة البروفايل -->
                    <img src="{{ $user->profile_image_url }}" alt="Profile Image"
                        class="rounded-full object-cover w-40 h-40 sm:w-40 sm:h-40 cursor-pointer border-4 border-white shadow-md transition-transform hover:scale-105"
                        onclick="openModalP(this.src)">

                    <!-- المودال -->
                    <div id="profileModal"
                        class="fixed inset-0 hidden items-center justify-center z-50 backdrop-blur-md bg-black/40 opacity-0 scale-95 transition-all duration-300"
                        role="dialog" aria-modal="true" aria-hidden="true" onclick="overlayClick(event)">

                        <!-- زر الإغلاق -->
                        <button aria-label="Close profile image"
                            class="absolute top-5 right-8 text-white text-3xl cursor-pointer focus:outline-none z-50 hover:scale-110 transition-transform"
                            onclick="closeModalP()">
                            &times;
                        </button>

                        <!-- الصورة داخل المودال -->
                        <img id="modalImage"
                            class="w-72 h-72 sm:w-96 sm:h-96 object-cover rounded-full border-4 border-white shadow-2xl opacity-0 scale-90 transition-all duration-300 pointer-events-none" />
                    </div>



                    <!-- زر تعديل فوق الصورة -->
                    @if ($isOwner)
                        <form action="{{ route('profile.update.image', $user->username) }}" method="POST"
                            enctype="multipart/form-data" class="absolute bottom-0 right-0">
                            @csrf
                            @method('PATCH')

                            <label for="profile_image"
                                class="cursor-pointer bg-black/60 text-white text-xs px-2 py-1 rounded-lg">
                                <i class="fa-solid fa-camera"></i>
                            </label>
                            <input id="profile_image" type="file" name="profile_image" class="hidden"
                                onchange="this.form.submit()">
                        </form>

                        @if ($user->profile_image && $user->profile_image !== 'Default_pfp.svg.png')
                            <form action="{{ route('profile.delete.image', $user->username) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete your profile image?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white text-xs px-2 py-1 rounded-lg">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        @endif

                    @endif
                </div>

                <div class="text-center sm:text-left">
                    <div class="flex items-center justify-center sm:justify-start gap-2">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h2>

                        @if ($user->is_founder)
                            <span title="Founder Member" class="flex items-center justify-center">
                                <svg class="w-6 h-6 text-yellow-500 drop-shadow-sm" viewBox="0 0 24 24"
                                    fill="currentColor">
                                    <path
                                        d="M22.5 12.5c0-1.58-.88-2.95-2.18-3.65.54-1.53.4-3.23-.47-4.59s-2.38-2.11-3.92-2.1c-1.15-1.08-2.68-1.66-4.25-1.66-1.57 0-3.1.58-4.25 1.66-1.54-.01-3.05.74-3.92 2.1s-1.01 3.06-.47 4.59c-1.3.7-2.18 2.07-2.18 3.65 0 1.58.88 2.95 2.18 3.65-.54 1.53-.4 3.23.47 4.59s2.38 2.11 3.92 2.1c1.15 1.08 2.68 1.66 4.25 1.66 1.57 0 3.1-.58 4.25-1.66 1.54.01 3.05-.74 3.92-2.1s1.01-3.06.47-4.59c1.3-.7 2.18-2.07 2.18-3.65zm-12.65 4.51l-3.41-3.41 1.41-1.41 2 2 4.59-4.59 1.41 1.41-6 6z" />
                                </svg>
                            </span>
                        @endif
                    </div>
                    <p class="text-gray-600 mb-2">{{ $user->username }}</p>




                    {{-- Follow --}}



                    @auth
                        @if (auth()->id() !== $user->id)
                            @php
                                $isFollowing = auth()->user()->isFollowing($user->id);
                                $isPending = auth()->user()->hasPendingRequest($user->id);
                            @endphp

                            <button
                                class="follow-btn px-3 py-2 rounded-full text-md font-bold transition-all
                {{ $isFollowing ? 'bg-gray-300 text-black' : ($isPending ? 'bg-yellow-400 text-black' : 'bg-black text-white') }}"
                                data-user-id="{{ $user->id }}" data-follow-url="{{ url('/follow/' . $user->id) }}"
                                data-unfollow-url="{{ url('/unfollow/' . $user->id) }}"
                                data-cancel-url="{{ url('/follow-requests/' . $user->id . '/cancel') }}"
                                data-following="{{ $isFollowing ? 'true' : 'false' }}"
                                data-request-pending="{{ $isPending ? 'true' : 'false' }}"
                                data-is-private="{{ $user->is_private ? 'true' : 'false' }}">
                                {{ $isFollowing ? 'Unfollow' : ($isPending ? 'Request Sent' : 'Follow') }}
                            </button>
                        @endif
                    @endauth











                    <div class="flex space-x-6 text-center mt-4">
                        <div>
                            <span class="block text-lg font-bold">{{ number_format($counts['posts']) }}</span>
                            <span class="text-gray-600 text-sm">Posts</span>
                        </div>


                        @auth
                            {{-- Followers --}}
                            @if (!$user->is_private || (auth()->check() && auth()->user()->isFollowing($user->id)) || auth()->id() === $user->id)
                                <a href="{{ route('profile.followers', $user) }}" class="cursor-pointer">
                                    <span id="followers-count"
                                        class="block text-lg font-bold followers-count text-blue-500">
                                        {{ number_format($counts['followers']) }}
                                    </span>
                                    <span class="text-gray-600 text-sm">Followers</span>
                                </a>
                            @else
                                <div class="cursor-not-allowed opacity-50" title="This account is private">
                                    <span id="followers-count" class="block text-lg font-bold text-blue-500">
                                        {{ number_format($counts['followers']) }}
                                    </span>
                                    <span class="text-gray-600 text-sm">Followers</span>
                                </div>
                            @endif

                            {{-- Following --}}
                            @if (!$user->is_private || (auth()->check() && auth()->user()->isFollowing($user->id)) || auth()->id() === $user->id)
                                <a href="{{ route('profile.following', $user) }}" class="cursor-pointer">
                                    <span id="following-count"
                                        class="block text-lg font-bold following-count text-green-500">
                                        {{ number_format($counts['following']) }}
                                    </span>
                                    <span class="text-gray-600 text-sm">Following</span>
                                </a>
                            @else
                                <div class="cursor-not-allowed opacity-50" title="This account is private">
                                    <span id="following-count" class="block text-lg font-bold text-green-500">
                                        {{ number_format($counts['following']) }}
                                    </span>
                                    <span class="text-gray-600 text-sm">Following</span>
                                </div>
                            @endif
                        @endauth







                        <div>
                            <span class="block text-lg font-bold">{{ number_format($counts['total_shares']) }}</span>
                            <span class="text-gray-600 text-sm">Shares</span>
                        </div>
                        <div>
                            <span class="block text-lg font-bold">{{ number_format($counts['total_likes']) }}</span>
                            <span class="text-gray-600 text-sm">Likes</span>
                        </div>

                        {{-- Country & Flag --}}
                        @if ($user->country)
                            <div class="flex flex-col items-center">
                                <span class="block mb-1">
                                    {{-- العلم بحجم أكبر قليلاً ليتناسب مع أرقام الـ Bold --}}
                                    <img src="https://flagcdn.com/w40/{{ $user->country_code_short }}.png"
                                        alt="{{ $user->country }}" title="{{ $user->country }}"
                                        class="h-6 w-auto rounded shadow-sm">
                                </span>
                                <span class="text-gray-600 text-sm">{{ $user->country }}</span>
                            </div>
                        @endif


                        @auth
                            {{-- زر الحظر --}}
                            {{-- في أي مكان تريد عرض زر الحظر فيه --}}
                            @if (auth()->check() && auth()->id() !== $user->id)
                                @livewire('block-button', ['userId' => $user->id], key('block-' . $user->id))
                            @endif
                        @endauth

                    </div>







                </div>
            </div>
        </div>

        @if ($user->bio)
            <div class="max-w-2xl mx-auto mt-12 mb-10 px-4">
                <div class="flex items-center gap-2 mb-3 px-2">
                    <div class="p-1.5 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white tracking-tight">About</h3>
                </div>

                <div class="relative group">
                    <div
                        class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl blur opacity-5 group-hover:opacity-10 transition duration-1000">
                    </div>

                    <div
                        class="relative bg-white dark:bg-gray-800/50 border border-gray-100 dark:border-gray-700/50 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <p id="userBio"
                            class="text-gray-600 dark:text-gray-300 text-base md:text-lg leading-relaxed whitespace-pre-line break-words italic font-medium">
                            {!! nl2br(e($user->bio)) !!}
                        </p>

                        <button id="toggleBio"
                            class="hidden mt-4 text-indigo-600 dark:text-indigo-400 text-sm font-bold hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors focus:outline-none">
                            Read full bio
                            <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @endif










        @if ($isOwner)
            <div class="max-w-2xl mx-auto px-4 mb-8">
                <div
                    class="bg-white dark:bg-gray-800 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 dark:border-gray-700 p-2.5 transition-all focus-within:ring-2 focus-within:ring-red-100 dark:focus-within:ring-red-900/20">

                    <form method="post" action="{{ route('user.post') }}" class="flex items-center gap-3">
                        @csrf

                        <div
                            class="flex-shrink-0 w-11 h-11 flex items-center justify-center bg-red-50 dark:bg-red-900/20 rounded-2xl">
                            <i class="fa-brands fa-youtube text-red-600 text-xl"></i>
                        </div>

                        <div class="flex-1">
                            <input type="url" name="youtube_url" id="youtube_input" required
                                placeholder="Paste YouTube video link here..."
                                class="w-full bg-transparent border-none py-2 text-sm md:text-base focus:ring-0 outline-none dark:text-white placeholder:text-gray-400 font-medium">
                        </div>

                        <button type="submit"
                            class="bg-gray-900 dark:bg-red-600 hover:bg-black dark:hover:bg-red-700 text-white px-6 py-2.5 rounded-2xl shadow-sm transition-all flex items-center gap-2 text-sm font-bold active:scale-95">
                            <span>Share</span>
                            <i class="fa-solid fa-paper-plane text-[11px] opacity-80"></i>
                        </button>
                    </form>
                </div>

                <div id="video_preview"
                    class="hidden mt-4 rounded-[2rem] overflow-hidden border border-gray-100 dark:border-gray-700 aspect-video bg-black shadow-2xl animate-in fade-in slide-in-from-top-3 duration-500">
                </div>
            </div>

            <div class="max-w-2xl mx-auto mt-6 px-4">
                <form method="post" action="{{ route('user.post') }}" enctype="multipart/form-data"
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4">
                    @csrf

                    <div class="flex gap-3">
                        <img src="{{ auth()->user()->profile_image_url }}"
                            class="w-10 h-10 rounded-full object-cover shadow-sm">
                        <div class="flex-1">
                            <textarea name="title_en" rows="2"
                                class="w-full border-none focus:ring-0 text-lg placeholder-gray-400 dark:text-white dark:bg-transparent resize-none"
                                placeholder="What's on your mind?"></textarea>

                            <input type="text" name="description_en"
                                class="w-full border-none focus:ring-0 text-sm text-gray-400 dark:bg-transparent"
                                placeholder="Add more details (optional)...">
                        </div>
                    </div>

                    <div id="preview-container" class="flex flex-wrap gap-3 mt-3 empty:mt-0">
                    </div>

                    <div id="placeholder" class="hidden"></div>

                    <hr class="my-3 border-gray-50 dark:border-gray-700">

                    <div class="flex items-center justify-between">
                        <label for="dropzone-file"
                            class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 cursor-pointer transition-colors group">
                            <svg class="w-6 h-6 text-blue-500 group-hover:scale-110 transition-all" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-sm font-bold text-gray-600 dark:text-gray-300">Add Photo</span>
                            <input id="dropzone-file" name="post_images[]" type="file" class="hidden" multiple
                                accept="image/*" />
                        </label>

                        <button type="submit"
                            class="bg-black hover:bg-gray-700 text-white px-6 py-2 rounded-xl font-bold shadow-md active:scale-95 transition-all">
                            Post
                        </button>
                    </div>
                </form>
            </div>



            <script>
                const fileInput = document.getElementById('dropzone-file');
                const previewContainer = document.getElementById('preview-container');
                const placeholder = document.getElementById('placeholder');

                function createImagePreview(file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const wrapper = document.createElement('div');
                        // تعديل: جعل الحجم أكبر قليلاً (w-24 h-24) مع تأثيرات جمالية
                        wrapper.className = 'relative w-24 h-24 shadow-sm group';

                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'w-full h-full object-cover rounded-xl border border-gray-100 dark:border-gray-600';

                        const removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.innerHTML = '&times;';
                        // تعديل: شكل زر الحذف ليكون أكثر "عصرية" (أبيض بخلفية شبه شفافة)
                        removeBtn.className =
                            'absolute -top-2 -right-2 bg-black/70 text-white rounded-full w-6 h-6 flex items-center justify-center text-lg hover:bg-red-500 transition-colors shadow-sm';

                        removeBtn.onclick = function() {
                            wrapper.remove();
                        };

                        wrapper.appendChild(img);
                        wrapper.appendChild(removeBtn);
                        previewContainer.appendChild(wrapper);
                    }
                    reader.readAsDataURL(file);
                }

                fileInput.addEventListener('change', function() {
                    previewContainer.innerHTML = ''; // تنظيف الحاوية
                    Array.from(this.files).forEach(file => {
                        if (!file.type.startsWith('image/')) return;
                        createImagePreview(file);
                    });
                });
            </script>
        @endif

        @auth
            {{-- 📑 Tabs Navigation --}}
            <div class="flex border-b border-gray-200 mb-6">
                <button wire:click="setTab('all')"
                    class="flex-1 py-4 text-sm font-medium transition-colors relative {{ $tab === 'all' ? 'text-black' : 'text-gray-500 hover:text-gray-700' }}">
                    All
                    @if ($tab === 'all')
                        <div class="absolute bottom-0 left-0 w-full h-0.5 bg-black"></div>
                    @endif
                </button>

                <button wire:click="setTab('posts')"
                    class="flex-1 py-4 text-sm font-medium transition-colors relative {{ $tab === 'posts' ? 'text-black' : 'text-gray-500 hover:text-gray-700' }}">
                    Posts
                    @if ($tab === 'posts')
                        <div class="absolute bottom-0 left-0 w-full h-0.5 bg-black"></div>
                    @endif
                </button>

                <button wire:click="setTab('shares')"
                    class="flex-1 py-4 text-sm font-medium transition-colors relative {{ $tab === 'shares' ? 'text-black' : 'text-gray-500 hover:text-gray-700' }}">
                    Shares
                    @if ($tab === 'shares')
                        <div class="absolute bottom-0 left-0 w-full h-0.5 bg-black"></div>
                    @endif
                </button>
            </div>


            <div id="posts-container">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-6">


                    @forelse ($posts as $post)
                        <div id="post-{{ $post->id }}"
                            class=" bg-white shadow  rounded-lg overflow-hidden flex flex-col"
                            wire:key="post-card-{{ $post->id }}-{{ $tab }}">

                            @if ($post->youtube_url && $post->youtube_id)
                                <div class="mt-4 rounded-2xl overflow-hidden shadow-md border border-gray-100 bg-black">
                                    <div class="aspect-video w-full h-0 pb-[68%] relative">
                                        <iframe class="absolute top-0 left-0 w-full h-full"
                                            src="https://www.youtube.com/embed/{{ $post->youtube_id }}" frameborder="0"
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                </div>
                            @endif


                            <!-- صور البوست -->
                            <div class="w-full" x-data="{
                                initSwiper() {
                                    new Swiper('.mySwiper-{{ $post->id }}', {
                                        loop: {{ $post->images->count() > 1 ? 'true' : 'false' }},
                                        pagination: {
                                            el: '.mySwiper-{{ $post->id }} .swiper-pagination',
                                            clickable: true
                                        },
                                        navigation: {
                                            nextEl: '.mySwiper-{{ $post->id }} .swiper-button-next',
                                            prevEl: '.mySwiper-{{ $post->id }} .swiper-button-prev'
                                        },
                                        // إضافة تحسينات للسحب واللمس
                                        grabCursor: true,
                                        autoHeight: false
                                    });
                                }
                            }" x-init="initSwiper()">

                                @if ($post->images->count() > 1)
                                    {{-- wire:ignore تمنع لايف واير من المساس بهذا العنصر بعد تحميله --}}
                                    <div wire:ignore
                                        class="swiper mySwiper-{{ $post->id }} w-full relative group shadow-sm rounded-xl overflow-hidden">
                                        <div class="swiper-wrapper">
                                            @foreach ($post->images as $image)
                                                <div class="swiper-slide bg-gray-50 flex items-center justify-center">
                                                    <img src="{{ $image->image_url }}" class="w-full h-96 object-contain"
                                                        {{-- object-contain أفضل للصور المختلفة المقاسات --}} loading="lazy"> {{-- تحسين سرعة الصفحة --}}
                                                </div>
                                            @endforeach
                                        </div>

                                        <div
                                            class="swiper-button-next !w-9 !h-9 after:!text-xs bg-white/80 backdrop-blur-sm rounded-full opacity-0 group-hover:opacity-100 transition-all duration-300 shadow-md !text-gray-800">
                                        </div>
                                        <div
                                            class="swiper-button-prev !w-9 !h-9 after:!text-xs bg-white/80 backdrop-blur-sm rounded-full opacity-0 group-hover:opacity-100 transition-all duration-300 shadow-md !text-gray-800">
                                        </div>

                                        <div class="swiper-pagination !bottom-2"></div>
                                    </div>
                                @else
                                    {{-- حالة الصورة الواحدة لا تحتاج لـ Swiper --}}
                                    @if ($post->images->isNotEmpty())
                                        <div class="rounded-xl overflow-hidden shadow-sm">
                                            <img src="{{ $post->images->first()->image_url }}"
                                                class="w-full h-96 object-contain bg-gray-50">
                                        </div>
                                    @endif
                                @endif
                            </div>









                            {{-- لو البوست مشاركة --}}
                            @php
                                $share = $post->shares->where('user_id', $user->id ?? auth()->id())->first();
                            @endphp
                            @if ($share)
                                <div class="px-3 pt-2 text-xs text-gray-500 flex items-center space-x-1">
                                    <i class="fa-solid fa-share text-blue-500"></i>
                                    <span>{{ $user->name ?? auth()->user()->name }} Shared this post</span>
                                </div>
                            @endif

                            <!-- تفاصيل البوست -->
                            <div class="p-3 flex-1">
                                <h3 class="font-semibold text-lg">{{ $post->title_en }}</h3>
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
                                        {{ Str::limit($post->description_en, 180) }}

                                        @auth
                                            @if (strlen($post->description_en) > 180)
                                                <button wire:click="$set('showFull', true)"
                                                    class="text-purple-700 font-bold hover:underline ml-1">
                                                    Read more
                                                </button>
                                            @endif
                                        @else
                                            <a href="{{ route('login') }}"
                                                class="text-purple-700 font-bold hover:underline ml-1">
                                                Read more
                                            </a>
                                        @endauth
                                    @endif
                                </p>
                                <p class="text-xs text-gray-500 mt-1">{{ $post->created_at->diffForHumans() }}</p>
                                <a href="{{ route('posttt.show', $post) }}"
                                    class="block mt-2 text-black hover:underline text-sm">
                                    <i class="fa-solid fa-eye"></i> View Post
                                </a>
                            </div>

                            {{-- أزرار المشاركة السريعة --}}
                            <div class="flex pl-3 mb-3 gap-1.5 pr-4">
                                <a target="_blank" title="Facebook"
                                    href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('posts.shares', $post)) }}"
                                    class="w-7 h-7 flex items-center justify-center bg-blue-600 text-white rounded-full text-[10px] hover:opacity-80 transition">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>

                                <a target="_blank" title="X"
                                    href="https://twitter.com/intent/tweet?url={{ urlencode(route('posts.shares', $post)) }}"
                                    class="w-7 h-7 flex items-center justify-center bg-black text-white rounded-full text-[10px] hover:opacity-80 transition">
                                    <i class="fa-brands fa-x-twitter"></i>
                                </a>

                                <a target="_blank" title="WhatsApp"
                                    href="https://api.whatsapp.com/send?text={{ urlencode(route('posts.shares', $post)) }}"
                                    class="w-7 h-7 flex items-center justify-center bg-green-600 text-white rounded-full text-[10px] hover:opacity-80 transition">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>

                                <button onclick="copyPostLink(this, '{{ route('posttt.show', $post) }}')"
                                    title="Copy Link"
                                    class="relative w-8 h-8 flex items-center justify-center bg-gray-100 text-gray-600 rounded-full hover:bg-gray-200 transition">
                                    <i class="fa-solid fa-link text-xs"></i>
                                    <span
                                        class="copy-status hidden absolute -top-8 left-1/2 -translate-x-1/2 bg-black text-white text-[10px] px-2 py-1 rounded shadow-lg">
                                        Copied!
                                    </span>
                                </button>
                            </div>

                            <!-- الأكشنات -->
                            <div class="p-3 border-t flex justify-between items-center">
                                {{-- Like --}}
                                <div class="p-3 border-t flex justify-between items-center" x-data="{
                                    liked: {{ $post->isLikedBy(auth()->user()) ? 'true' : 'false' }},
                                    count: {{ $post->likes_count ?? $post->likes->count() }}
                                }">

                                    <div class="flex items-center space-x-2">
                                        <button type="button" {{-- استدعاء الدالة في مكون البروفايل --}}
                                            @click="liked = !liked; liked ? count++ : count--; $wire.toggleLike({{ $post->id }})"
                                            class="flex items-center space-x-1 focus:outline-none">

                                            <i class="fa-solid fa-heart transition-all duration-300 transform"
                                                :class="liked ? 'text-red-500 scale-110' : 'text-gray-400 scale-100'"
                                                x-on:click="$el.classList.add('scale-150'); setTimeout(() => $el.classList.remove('scale-150'), 300)">
                                            </i>
                                        </button>

                                        <a href="{{ route('posts.likes', $post->slug) }}">
                                            <span class="text-sm text-gray-500" x-text="count"></span>
                                        </a>
                                    </div>
                                </div>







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


















                            </div>

                            <!-- أزرار التعديل والحذف -->
                            @if ($isOwner && !$share)
                                <div class="flex justify-between items-center p-3 bg-gray-100 border-t">
                                    <a href="{{ route('posttt.edit', $post->id) }}"
                                        class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm font-medium">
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

                        </div> {{-- إغلاق الكارت --}}
                    @empty
                        <div class="col-span-full"> {{-- نستخدم full للتأكد من أنها تأخذ عرض الشبكة كاملاً --}}
                            <x-empty-state title="No posts yet"
                                subtitle="This user hasn't shared anything with the community. When they do, it'll show up here."
                                icon="posts">
                                {{-- إذا كان هذا بروفايل المستخدم نفسه، يمكنك إظهار زر الإضافة --}}

                            </x-empty-state>
                        </div>
                    @endforelse


                </div>
            </div>


            @if ($hasMore)
                <div class="flex justify-center mt-10 mb-10">
                    <button wire:click="loadMore" wire:loading.attr="disabled"
                        class="w-full max-w-md py-4 font-semibold text-white bg-black rounded-xl hover:bg-gray-800 transition-all flex items-center justify-center">
                        <span wire:loading.remove wire:target="loadMore">Show more content</span>
                        <span wire:loading wire:target="loadMore">Loading...</span>
                    </button>
                </div>
            @endif


        @endauth






    </div>



</div>
