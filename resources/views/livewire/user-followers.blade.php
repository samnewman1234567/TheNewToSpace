<div>

    {{-- صندوق البحث المتطور --}}
    <div class="mb-6 relative">
        <input type="text" wire:model.live.debounce.300ms="search"
            class="w-full p-4 pl-12 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm outline-none transition-all"
            placeholder="Search by name or username...">

        {{-- أيقونة بحث جمالية --}}
        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>

        {{-- مؤشر تحميل يظهر أثناء معالجة البحث --}}
        <div wire:loading wire:target="search" class="absolute right-4 top-1/2 transform -translate-y-1/2">
            <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-500"></div>
        </div>
    </div>

    <ul class="space-y-2">
        @forelse($users as $item)
            <div wire:key="user-{{ $item->id }}">
                @if ($type === 'following')
                    {{-- نمرر المتغير بالاسم الذي يتوقعه ملف الـ Following --}}
                    @include('following.partials.list', ['userFollowing' => $item])
                @else
                    {{-- نمرر المتغير بالاسم الذي يتوقعه ملف الـ Followers --}}
                    @include('followers.partials.list', ['follower' => $item])
                @endif
            </div>
        @empty
            <li class="text-gray-500 p-2 text-center">No users found.</li>
        @endforelse
    </ul>

    @if ($hasMore)
        <div class="flex justify-center mt-4">
            <button wire:click="loadMore" wire:loading.attr="disabled"
                class="text-purple-700 font-bold py-2 px-4 hover:underline">
                <span wire:loading.remove wire:target="loadMore">Show more</span>
                <span wire:loading wire:target="loadMore">Loading...</span>
            </button>
        </div>
    @endif
</div>
