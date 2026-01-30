<div>
    {{-- إضافة شريط البحث الفوري --}}
    <div class="mb-6 relative">
        <input type="text" wire:model.live.debounce.300ms="search"
            class="w-full p-2.5 pl-10 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition"
            placeholder="Search blocked users...">
        <div class="absolute left-3 top-3 text-gray-400">
            <i class="fa-solid fa-magnifying-glass text-sm"></i>
        </div>
    </div>

    @if ($blockedUsers->count() > 0)
        <ul class="space-y-3">
            @foreach ($blockedUsers as $user)
                {{-- أضفنا wire:key لضمان عدم حدوث تداخل عند حذف عنصر من القائمة --}}
                <li class="flex items-center justify-between border-b pb-2" wire:key="blocked-row-{{ $user->id }}">
                    <div class="flex items-center space-x-3">
                        <img src="{{ $user->profile_image_url }}" class="w-10 h-10 rounded-full object-cover">
                        <a href="{{ route('profile.show', $user->username) }}" class="text-blue-500 hover:underline">
                            {{ $user->name }}
                        </a>
                    </div>

                    {{-- استبدلنا الـ form بـ wire:click لإلغاء الحظر فورياً --}}
                    <button wire:click="unblock({{ $user->id }})"
                        wire:confirm="Are you sure you want to unblock this user?"
                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition">
                        <span wire:loading.remove wire:target="unblock({{ $user->id }})">Unblock</span>
                        <span wire:loading wire:target="unblock({{ $user->id }})">...</span>
                    </button>
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-gray-500">
            {{ $search ? 'No users found matching your search.' : 'You haven’t blocked anyone yet.' }}
        </p>
    @endif

    {{-- زر تحميل المزيد (Lazy Loading) --}}
    @if ($hasMore)
        <div class="text-center mt-6">
            <button wire:click="loadMore" class="text-sm text-blue-600 font-medium hover:underline">
                Show more
            </button>
        </div>
    @endif
</div>
