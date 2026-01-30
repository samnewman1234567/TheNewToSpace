<div>
    <div class="px-5 py-5">

        @auth
        {{-- 1. حقل البحث الفوري --}}
        <div class="relative mb-10 max-w-md mx-auto">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Find people to follow..."
                class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-2xl shadow-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">

            {{-- مؤشر تحميل البحث --}}
            <div wire:loading wire:target="search" class="absolute right-3 top-3">
                <div class="animate-spin h-4 w-4 border-2 border-blue-500 border-t-transparent rounded-full"></div>
            </div>
        </div>
        @endauth

        {{-- 2. حاوية المستخدمين (Grid) --}}
        <div id="users-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @forelse ($users as $user)
                {{-- إضافة wire:key ضروري جداً هنا للحفاظ على حالة الأزرار --}}
                <div wire:key="user-card-{{ $user->id }}"
                    class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition-shadow relative group">

                    {{-- زر الإبلاغ --}}
                    <a href="{{ route('reports.create', ['type' => 'user', 'id' => $user->id]) }}"
                        class="absolute top-3 right-3 text-gray-300 hover:text-red-500 transition-colors text-xs"
                        title="Report User">
                        <i class="fa-solid fa-flag"></i>
                    </a>

                    {{-- صورة المستخدم واسمه مع العلم --}}
                    <div class="flex items-center space-x-4 group"> {{-- أضفت كلاس group للتفاعل عند الحوم بالماوس --}}
                        <div class="relative flex-shrink-0">
                            <a href="{{ route('profile.show', $user->username) }}">
                                <img src="{{ $user->profile_image_url }}" alt="{{ $user->name }}"
                                    class="w-14 h-14 rounded-full object-cover ring-2 ring-gray-50 group-hover:ring-blue-100 transition shadow-sm">
                            </a>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2"> {{-- حاوية للاسم والعلم --}}
                                <a href="{{ route('profile.show', $user->username) }}" class="block truncate">
                                    <h3 class="text-sm font-bold text-gray-900 hover:text-blue-600 transition truncate">
                                        {{ $user->name }}
                                    </h3>
                                </a>

                                {{-- العلم بجانب الاسم مباشرة --}}
                                @if ($user->country)
                                    <img src="https://flagcdn.com/w20/{{ $user->country_code_short }}.png"
                                        title="{{ $user->country }}" alt="{{ $user->country }}"
                                        class="w-5 h-auto rounded-sm flex-shrink-0 shadow-xs">
                                @endif
                            </div>

                            <p class="text-xs text-gray-500 truncate">
                                <a href="{{ route('profile.show', $user->username) }}">
                                    @<span>{{ $user->username ?? 'user' }}</span>
                                </a>
                                {{-- إضافة اسم الدولة كنص باهت بجانب اليوزر نيم (اختياري) --}}
                                <span class="mx-1">•</span>
                                <span class="text-[10px] text-gray-400">{{ $user->country }}</span>
                            </p>
                        </div>
                    </div>

                    {{-- الأزرار التفاعلية --}}
                    <div class="mt-4 flex items-center justify-between gap-2">
                        @if (auth()->check() && auth()->id() !== $user->id)
                            @php
                                $isFollowing = auth()->user()->isFollowing($user->id);
                                $isPending = auth()->user()->hasPendingRequest($user->id);
                            @endphp

                            {{-- أبقينا الكلاسات والـ data-attributes كما هي ليعمل كود الـ JS الخاص بك --}}
                            <button
                                class="follow-btn px-3 py-1 rounded-full text-xs font-bold transition-all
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

                        <a href="{{ route('profile.show', $user->username) }}"
                            class="px-3 py-2 bg-gray-50 text-gray-600 rounded-xl hover:bg-gray-100 transition text-xs font-medium">
                            View
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-10">
                    <div class="text-gray-300 mb-3 text-5xl"><i class="fa-solid fa-users-slash"></i></div>
                    <p class="text-gray-500">No users match your search.</p>
                </div>
            @endforelse
        </div>

        @auth
        {{-- 3. زر تحميل المزيد --}}
        @if ($hasMore)
            <div class="mt-12 text-center">
                <button wire:click="loadMore" wire:loading.attr="disabled"
                    class="px-8 py-3 bg-white border border-gray-200 text-gray-700 font-semibold rounded-2xl shadow-sm hover:bg-gray-50 transition-all mx-auto">
                    <span wire:loading.remove wire:target="loadMore">Show more people</span>
                    <span wire:loading wire:target="loadMore">Loading...</span>
                </button>
            </div>
        @endif
        @endauth
    </div>

</div>
