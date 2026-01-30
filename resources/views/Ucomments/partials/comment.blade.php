<div class="mb-4 border-b pb-2" id="comment-{{ $comment->id }}">
    <!-- صاحب التعليق -->
    <div class="flex items-center space-x-2 mb-1">
        <a href="{{ route('profile.show', $comment->user) }}" class="flex items-center space-x-2">
            <img src="{{ $comment->user->profile_image_url }}" class="w-10 h-10 rounded-full object-cover">
            <span class="text-sm font-semibold">{{ $comment->user->name }}</span>
        </a>
    </div>

    <div class="flex justify-between items-center">

        <!-- نص التعليق -->
        <p class="ml-10 text-md" id="comment-text-{{ $comment->id }}">{{ $comment->comment_en }}</p>

        <a href="{{ route('reports.create', ['type' => 'comment', 'id' => $comment->id]) }}"
            class="text-sm text-red-600 hover:underline">
            <i class="fa-solid fa-flag"></i> Report
        </a>
    </div>



    {{-- Likes Section --}}
    <div class="ml-10 flex items-center space-x-2" x-data="{
        liked: {{ auth()->check() && $comment->isLikedBy(auth()->user()) ? 'true' : 'false' }},
        count: {{ $comment->likes->count() }}
    }">

        <button type="button" {{-- استدعاء الدالة من مكون Livewire وتحديث الحالة في Alpine فوراً --}}
            @click="liked = !liked; liked ? count++ : count--; $wire.toggleCommentLike({{ $comment->id }})"
            class="flex items-center space-x-1 focus:outline-none group">

            <i class="fa-solid fa-heart transition-all duration-300 transform"
                :class="liked ? 'text-red-500 scale-110' : 'text-gray-400 scale-100 group-hover:text-gray-600'"
                x-on:click="$el.classList.add('scale-125'); setTimeout(() => $el.classList.remove('scale-125'), 200)">
            </i>

            <span class="text-xs text-gray-500 font-medium" x-text="count"></span>
        </button>
    </div>


    <!-- Reply Button -->
    @auth
        @if ($post->canAcceptCommentsFrom(auth()->user()))
            {{-- تحسين الزر ليكون تفاعلياً مع أيقونة --}}
            <button onclick="toggleReplyForm({{ $comment->id }})"
                class="ml-12 flex items-center gap-1.5 text-xs font-bold text-gray-500 hover:text-purple-600 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                </svg>
                Reply
            </button>

            {{-- فورم الرد بشكل أنيق --}}
            <form id="reply-form-{{ $comment->id }}"
                class="hidden ml-12 mt-3 flex items-center gap-2 bg-gray-50 dark:bg-zinc-800/30 p-2 rounded-xl border border-gray-100 dark:border-zinc-700/50"
                data-parent-id="{{ $comment->id }}">

                @csrf

                {{-- صورة مصغرة للمستخدم الحالي لتعزيز تجربة الرد --}}
                <img src="{{ asset('storage/avatars/' . auth()->user()->profile_image) }}"
                    class="w-7 h-7 rounded-lg object-cover border border-gray-200 dark:border-zinc-700">

                <input type="text" name="comment_en" placeholder="Write a reply..."
                    class="flex-1 bg-transparent border-none focus:ring-0 focus:outline-none text-xs py-1 text-gray-700 dark:text-gray-200">

                <button type="submit"
                    class="px-4 py-1.5 bg-zinc-900 dark:bg-zinc-100 dark:text-zinc-900 text-white rounded-lg text-xs font-bold hover:bg-purple-600 dark:hover:bg-purple-500 dark:hover:text-white transition-all active:scale-95">
                    Reply
                </button>

                {{-- زر إغلاق سريع للفورم --}}
                <button type="button" onclick="toggleReplyForm({{ $comment->id }})"
                    class="text-gray-400 hover:text-red-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </form>
        @endif
    @endauth


    <!-- Edit / Delete -->
    @if (auth()->id() === $comment->user_id)
        <div class="ml-10 mt-1 flex space-x-2">
            <button onclick="openEditForm({{ $comment->id }})" class="text-blue-500 text-xs">Edit</button>
            <button onclick="deleteComment({{ $comment->id }})" class="text-red-500 text-xs">Delete</button>
        </div>

        <!-- Edit Form -->
        <form id="edit-form-{{ $comment->id }}"
            class="hidden ml-12 mt-3 flex flex-col sm:flex-row gap-2 bg-gray-50 dark:bg-zinc-800/40 p-2 rounded-xl border border-dashed border-gray-300 dark:border-zinc-700">
            @csrf
            @method('PUT')

            {{-- حقل الإدخال --}}
            <input type="text" name="comment_en" value="{{ $comment->comment_en }}"
                class="flex-1 bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-700 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500 outline-none transition-all dark:text-gray-200">

            {{-- أزرار التحكم --}}
            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 sm:flex-none px-4 py-1.5 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-xs font-bold transition-all active:scale-95">
                    Save
                </button>

                {{-- زر الإلغاء لإخفاء الفورم مرة أخرى --}}
                <button type="button"
                    onclick="document.getElementById('edit-form-{{ $comment->id }}').classList.add('hidden')"
                    class="flex-1 sm:flex-none px-4 py-1.5 bg-gray-200 dark:bg-zinc-700 text-gray-700 dark:text-gray-200 rounded-lg text-xs font-bold hover:bg-gray-300 dark:hover:bg-zinc-600 transition-all">
                    Cancel
                </button>
            </div>
        </form>
    @endif


    <!-- Replies Nested -->
    @if ($comment->replies->count())
        <!-- زر عرض الردود -->
        <button
            class="view-replies-btn flex items-center gap-1 text-blue-600 text-sm ml-10 mt-2
                   bg-blue-50 px-3 py-1 rounded-full hover:bg-blue-100 transition"
            data-comment-id="{{ $comment->id }}" data-count="{{ $comment->replies->count() }}">
            <i class="fa-solid fa-chevron-down text-xs"></i>
            View replies ({{ $comment->replies->count() }})
        </button>

        <!-- زر إخفاء الردود -->
        <button id="hide-replies-{{ $comment->id }}"
            class="hide-replies-btn hidden flex items-center gap-1 text-red-500 text-sm ml-10 mt-2
                   bg-red-50 px-3 py-1 rounded-full hover:bg-red-100 transition"
            data-comment-id="{{ $comment->id }}">
            <i class="fa-solid fa-chevron-up text-xs"></i>
            Hide replies
        </button>

        <!-- مكان ظهور الردود -->
        <div id="replies-container-{{ $comment->id }}"
            class="ml-10 mt-2 border-l pl-4 hidden transition-all duration-300 overflow-auto
               opacity-0 max-h-0">
        </div>

        <!-- زر تحميل المزيد -->
        <button id="load-more-replies-{{ $comment->id }}"
            class="load-more-replies-btn hidden text-sm text-gray-600 ml-10 mt-2
                   hover:text-black transition"
            data-comment-id="{{ $comment->id }}">
            View more replies
        </button>
    @endif



</div>
