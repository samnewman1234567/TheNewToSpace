<div>
    <div class="mb-4 relative">
        <input type="text" wire:model.live.debounce.300ms="search"
            class="w-full p-3 pl-10 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Search people who liked this...">
        <i class="fa-solid fa-magnifying-glass absolute left-4 top-4 text-gray-400"></i>
    </div>

    <ul class="space-y-3">
        @forelse($likes as $like)
            <div wire:key="like-{{ $like->id }}">
                {{-- نستخدم نفس البارشل الخاص بالمتابعين لأنه يعرض بيانات المستخدم --}}
                @include('followers.partials.list', ['follower' => $like->user])
            </div>
        @empty
            <li class="text-center py-6 text-gray-500">No likes found.</li>
        @endforelse
    </ul>

    @if ($hasMore)
        <div class="flex justify-center mt-6">
            <button wire:click="loadMore" wire:loading.attr="disabled" class="text-black font-bold">
                <span wire:loading.remove wire:target="loadMore">Show more</span>
                <span wire:loading wire:target="loadMore">Loading...</span>
            </button>
        </div>
    @endif
</div>
