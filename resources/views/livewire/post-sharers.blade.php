<div>
    <div class="mb-6 relative">
        <input type="text" wire:model.live.debounce.300ms="search"
            class="w-full p-3 pl-10 border rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none shadow-sm"
            placeholder="Search people who shared this...">
        <i class="fa-solid fa-magnifying-glass absolute left-4 top-4 text-gray-400"></i>
    </div>

    <ul class="space-y-3">
        @forelse($shares as $share)
            <div wire:key="share-{{ $share->id }}">
                {{-- نستخدم نفس البارشل الخاص بالمتابعين لتوحيد النمط --}}
                @include('followers.partials.list', ['follower' => $share->user])
            </div>
        @empty
            <li class="text-center py-10 text-gray-500">
                No one has shared this post yet.
            </li>
        @endforelse
    </ul>

    @if ($hasMore)
        <div class="flex justify-center mt-6">
            <button wire:click="loadMore" wire:loading.attr="disabled"
                class="px-6 py-2 bg-black text-white rounded-full text-sm font-bold hover:bg-gray-800 transition">
                <span wire:loading.remove wire:target="loadMore">Load more sharers</span>
                <span wire:loading wire:target="loadMore text-xs">Loading...</span>
            </button>
        </div>
    @endif
</div>
