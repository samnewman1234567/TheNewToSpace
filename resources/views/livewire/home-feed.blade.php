<div>



    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <div class="lg:col-span-8">

            <div class="max-w-4xl mx-auto p-6">

                @auth

                    <div class="max-w-2xl mx-auto px-2 mb-8">
                        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-2 flex items-center gap-2">

                            <button id="openPostModal" title="Upload Images"
                                class="flex-shrink-0 w-12 h-12 flex items-center justify-center bg-gray-50 text-gray-600 rounded-2xl hover:bg-gray-100 hover:text-black transition-all">
                                <i class="fa-solid fa-images text-lg"></i>
                            </button>

                            <div class="h-8 w-px bg-gray-100"></div>

                            <form method="post" action="{{ route('user.post') }}" class="flex-1 flex items-center gap-2">
                                @csrf
                                <div class="relative flex-1">
                                    <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                        <i class="fa-brands fa-youtube text-red-600"></i>
                                    </div>
                                    <input type="url" name="youtube_url" id="youtube_input" required
                                        placeholder="Paste video link..."
                                        class="w-full bg-transparent border-none pl-10 pr-4 py-2 text-sm focus:ring-0 outline-none placeholder:text-gray-400">
                                </div>

                                <button type="submit"
                                    class="bg-black hover:bg-gray-700 text-white px-4 py-2 rounded-xl shadow-sm hover:shadow-md transition-all flex items-center gap-2 text-sm font-medium">
                                    <span>Post</span>
                                    <i class="fa-solid fa-paper-plane text-[10px]"></i>
                                </button>
                            </form>
                        </div>

                        <div id="video_preview"
                            class="hidden mt-3 rounded-2xl overflow-hidden border border-gray-100 aspect-video bg-black shadow-lg">
                        </div>
                    </div>



                    <!-- Modal -->
                    <div id="postModal"
                        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden opacity-0 scale-95 transition-all duration-300 z-50">
                        <div
                            class="bg-white rounded-2xl shadow-lg w-full max-w-lg p-6 relative transform transition-all duration-300 scale-95 opacity-0">
                            <button id="closePostModal"
                                class="absolute top-2 right-3 text-gray-500 hover:text-gray-700 text-2xl">&times;</button>

                            <form method="post" action="{{ route('user.post') }}" enctype="multipart/form-data">
                                @csrf

                                <h2 class="text-2xl font-bold mb-6 text-center text-gray-700">Upload Post</h2>

                                <!-- Dropzone -->
                                <label
                                    class="flex flex-col items-center justify-center w-full border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition p-4">

                                    <div id="preview-container" class="grid grid-cols-3 gap-2 w-full justify-items-center">
                                        <div id="placeholder"
                                            class="flex flex-col items-center justify-center col-span-3 py-5">
                                            <svg class="w-10 h-10 mb-2 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 16V4a1 1 0 011-1h8a1 1 0 011 1v12m-4-4l-4 4m0 0l4 4m-4-4h12" />
                                            </svg>
                                            <p class="text-sm text-gray-500"><span class="font-semibold">Click to
                                                    upload</span> or drag and drop</p>
                                        </div>
                                    </div>

                                    <input id="dropzone-file" name="post_images[]" type="file" class="hidden" multiple
                                        accept="image/*" />
                                </label>

                                <!-- Inputs -->
                                <div class="mt-4 space-y-3">
                                    <input placeholder="Title" name="title_en" type="text"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-400 focus:outline-none" />

                                    <input placeholder="Description" name="description_en" type="text"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-400 focus:outline-none" />
                                </div>



                                <button type="submit"
                                    class="mt-6 w-full bg-black text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition">
                                    Post
                                </button>
                            </form>
                        </div>
                    </div>


                    <div
                        class="relative overflow-hidden bg-black mb-5 rounded-3xl p-8 shadow-2xl group hover:shadow-purple-500/20 transition-all duration-500 max-w-lg">
                        <div
                            class="absolute -right-10 -top-10 w-40 h-40 bg-purple-600/20 rounded-full blur-3xl group-hover:bg-purple-600/30 transition-all">
                        </div>

                        <div class="relative">
                            <div class="flex items-center gap-3 mb-6">
                                <span class="flex h-3 w-3">
                                    <span
                                        class="animate-ping absolute inline-flex h-3 w-3 rounded-full bg-purple-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-purple-500"></span>
                                </span>
                                <span class="text-purple-400 text-xs font-black uppercase tracking-[0.2em]">New AI
                                    Feature</span>
                            </div>

                            <h2 class="text-3xl font-black text-white leading-tight mb-4 italic uppercase tracking-tighter">
                                Are you planning your next trip?
                            </h2>

                            <p class="text-gray-400 text-sm mb-8 leading-relaxed font-light">
                                Let your smart advisor design a unique adventure for you. Discover hidden gems, starry
                                locations, and adventurer challenges

                                with the touch of a button
                            </p>

                            <a href="{{ route('nova.assistant') }}"
                                class="inline-flex items-center justify-center w-full sm:w-auto px-8 py-4 bg-purple-600 hover:bg-white text-white hover:text-black font-black uppercase tracking-widest rounded-xl transition-all duration-300 transform group-hover:scale-105 shadow-[0_0_20px_rgba(147,51,234,0.3)]">
                                Start now
                                <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                @endauth


                <div id="posts-container" class="grid grid-cols-1 gap-6">
                    @forelse ($posts as $post)
                        <div wire:key="post-container-{{ $post->id }}" id="post-{{ $post->id }}"
                            class="post-card bg-white shadow rounded-lg overflow-visible mb-4"
                            data-postid="{{ $post->id }}">
                            @include('partials.posts', ['post' => $post])
                        </div>
                    @empty
                        <x-empty-state title="No posts yet"
                            subtitle="Your feed is looking a bit quiet. Follow some friends or start the conversation yourself or search about found posts!"
                            icon="posts">
                        </x-empty-state>
                    @endforelse

                </div>





                <div class="py-12 flex flex-col items-center justify-center border-t border-gray-50 mt-8">

                    @if ($posts->count() >= $amount)
                        {{-- حاوية المراقب --}}
                        <div x-data="{
                            observe() {
                                let observer = new IntersectionObserver((entries) => {
                                    entries.forEach(entry => {
                                        // إذا ظهر العنصر وكان Livewire لا يقوم بعملية تحميل حالياً
                                        if (entry.isIntersecting && !@this.get('loadingMore')) {
                                            @this.call('loadMore');
                                        }
                                    });
                                }, { threshold: 0.5 });
                                observer.observe($el);
                            }
                        }" x-init="observe()"
                            class="py-10 flex flex-col items-center justify-center">

                            @auth
                                {{-- Spinner يظهر دائماً عند السكرول لأسفل --}}
                                <div wire:loading wire:target="loadMore" class="flex flex-col items-center gap-2">
                                    <i class="fa-solid fa-circle-notch animate-spin text-3xl text-purple-700"></i>
                                    <span class="text-xs text-gray-400 font-medium">Loading more posts...</span>
                                </div>

                                {{-- زر احتياطي يظهر فقط في حالة فشل السكرول التلقائي --}}
                                <button wire:loading.remove wire:click="loadMore"
                                    class="text-xs text-gray-300 hover:text-purple-700 transition">
                                    Show more
                                </button>
                            @else
                                <div
                                    class="mt-8 p-4 bg-white/5 border border-dashed border-white/20 rounded-xl text-center">
                                    <p class="text-sm text-gray-400">Sign Up to see more posts</p>
                                    <a href="{{ route('register') }}" class="text-purple-700 font-bold hover:underline">Join
                                        us now</a>
                                </div>
                            @endauth
                        </div>
                    @endif

                </div>


            </div>

        </div>


        <!-- ===== RIGHT SIDEBAR: Suggested Users (4 columns) ===== -->
        <div class="hidden lg:block lg:col-span-4">

            <div
                class="sticky top-24 bg-white border border-gray-200 rounded-xl shadow p-4 max-h-[80vh] overflow-y-auto">

                <h2 class="text-xl font-semibold mb-4">People You May Know</h2>

                @if ($recommendedUsers->isEmpty())
                    <div class="p-4 border border-dashed border-slate-200 rounded-2xl">
                        <x-empty-state title="No suggestions"
                            subtitle="Follow more people to see new suggestions here or Sign up to follow people."
                            icon="default" />
                        <div class="flex flex-col justify-between items-center">
                            <a href="{{ route('register') }}"
                                class="bg-purple-700 text-center text-md text-white hover:underline px-4 py-2 rounded-lg inline-block mt-2">Sign
                                up</a>
                        </div>
                    </div>
                @else
                    <div class="space-y-4">

                        @foreach ($recommendedUsers as $user)
                            <div class="suggestion-card flex items-center justify-between">

                                <div class="flex items-center gap-3">

                                    {{-- صورة المستخدم --}}
                                    <div class="relative inline-block">
                                        <a href="{{ route('profile.show', $user) }}">
                                            <img src="{{ $user->profile_image_url }}" alt="{{ $user->name }}"
                                                class="rounded-full border-2 border-white w-12 h-12 object-cover cursor-pointer hover:opacity-80 transition shadow-sm">
                                        </a>

                                        {{-- العلم كـ Badge في الزاوية --}}
                                        @if ($user->country)
                                            <div class="absolute -bottom-0.5 -right-0.5 z-10">
                                                <img src="https://flagcdn.com/w40/{{ $user->country_code_short }}.png"
                                                    alt="{{ $user->country }}" title="{{ $user->country }}"
                                                    class="w-5 h-auto rounded-sm border border-white shadow-sm block">
                                            </div>
                                        @endif
                                    </div>



                                    <div>



                                        <div class="flex flex-row gap-1">
                                            <a href="{{ route('profile.show', $user) }}">
                                                <p class="font-semibold text-sm">{{ $user->name }}</p>
                                            </a>

                                            @if ($user->is_founder)
                                                <span title="Founder Member" class="flex items-center justify-center">
                                                    <svg class="w-5 h-5 text-yellow-500 drop-shadow-sm"
                                                        viewBox="0 0 24 24" fill="currentColor">
                                                        <path
                                                            d="M22.5 12.5c0-1.58-.88-2.95-2.18-3.65.54-1.53.4-3.23-.47-4.59s-2.38-2.11-3.92-2.1c-1.15-1.08-2.68-1.66-4.25-1.66-1.57 0-3.1.58-4.25 1.66-1.54-.01-3.05.74-3.92 2.1s-1.01 3.06-.47 4.59c-1.3.7-2.18 2.07-2.18 3.65 0 1.58.88 2.95 2.18 3.65-.54 1.53-.4 3.23.47 4.59s2.38 2.11 3.92 2.1c1.15 1.08 2.68 1.66 4.25 1.66 1.57 0 3.1-.58 4.25-1.66 1.54.01 3.05-.74 3.92-2.1s1.01-3.06.47-4.59c1.3-.7 2.18-2.07 2.18-3.65zm-12.65 4.51l-3.41-3.41 1.41-1.41 2 2 4.59-4.59 1.41 1.41-6 6z" />
                                                    </svg>
                                                </span>
                                            @endif
                                        </div>



                                        <p class="text-gray-500 text-xs">{{ $user->mutual_count }} mutual
                                            followers</p>


                                        @if (auth()->id() !== $user->id)
                                            @php
                                                $isFollowing = auth()->user()->isFollowing($user->id);
                                                $isPending = auth()->user()->hasPendingRequest($user->id);
                                            @endphp

                                            <button
                                                class="follow-btn px-3 py-1 rounded-full text-xs font-bold transition-all
                {{ $isFollowing ? 'bg-gray-300 text-black' : ($isPending ? 'bg-yellow-400 text-black' : 'bg-black text-white') }}"
                                                data-user-id="{{ $user->id }}"
                                                data-follow-url="{{ url('/follow/' . $user->id) }}"
                                                data-unfollow-url="{{ url('/unfollow/' . $user->id) }}"
                                                data-cancel-url="{{ url('/follow-requests/' . $user->id . '/cancel') }}"
                                                data-following="{{ $isFollowing ? 'true' : 'false' }}"
                                                data-request-pending="{{ $isPending ? 'true' : 'false' }}"
                                                data-is-private="{{ $user->is_private ? 'true' : 'false' }}">
                                                {{ $isFollowing ? 'Unfollow' : ($isPending ? 'Request Sent' : 'Follow') }}
                                            </button>
                                        @endif



                                        <button class="ignore-btn text-xs text-gray-400 hover:text-red-500 mt-2"
                                            data-user-id="{{ $user->id }}">
                                            <i class="fa-solid fa-circle-xmark hover:text-red-500 transition-all"></i>
                                        </button>





                                        <a href="{{ route('reports.create', ['type' => 'user', 'id' => $user->id]) }}"
                                            class="text-sm">
                                            <i class="fa-solid fa-flag hover:text-red-600 transition-all"></i>
                                        </a>

                                    </div>




                                </div>

                            </div>
                        @endforeach

                    </div>
                @endif

            </div>






        </div>



    </div>



</div>
