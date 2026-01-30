<div>

    <!-- قائمة التعليقات -->
    <div id="comments-container">
        @forelse ($comments as $comment)
            <div wire:key="comment-box-{{ $comment->id }}">
                @include('Ucomments.partials.comment', ['comment' => $comment, 'post' => $post])
            </div>
        @empty
            <div class="text-center py-10 text-gray-500">
                No comments yet.
            </div>
        @endforelse
    </div>

    {{-- زر تحميل المزيد --}}
    @if ($hasMore)
        <div class="flex justify-center pt-4">
            <button wire:click="loadMore" wire:loading.attr="disabled"
                class="text-sm font-bold text-purple-600 hover:text-purple-800 transition">
                <span wire:loading.remove wire:target="loadMore">Show more comments...</span>
                <span wire:loading wire:target="loadMore">Loading...</span>
            </button>
        </div>
    @endif

</div>
