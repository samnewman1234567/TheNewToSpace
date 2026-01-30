<div id="comment-{{ $reply->id }}" class="flex items-start space-x-3 ml-10 mt-3">

    <!-- صورة المستخدم -->
    <a href="{{ route('profile.show', $reply->user) }}">
        <img src="{{ $reply->user->profile_image_url }}" class="w-7 h-7 rounded-full object-cover">
    </a>

    <!-- محتوى الرد -->
    <div class="flex-1">

        <!-- الاسم + زر الخيارات -->
        <div class="flex items-center justify-between">

            <!-- اسم المستخدم -->
            <p class="text-sm font-semibold">
                <a href="{{ route('profile.show', $reply->user) }}">
                    {{ $reply->user->name }}
                </a>
            </p>

            <a href="{{ route('reports.create', ['type' => 'comment', 'id' => $reply->id]) }}"
                class="text-xs text-red-600 hover:underline">
                <i class="fa-solid fa-flag"></i>
            </a>

            <!-- زر النقاط -->
            @if (auth()->id() === $reply->user_id)
                <button onclick="toggleOptions('{{ $reply->id }}')"
                    class="text-xl text-gray-400 hover:text-gray-600 px-2">
                    ⋮
                </button>
            @endif

        </div>

        <!-- نص الرد -->
        <div class="text-sm mt-1" id="reply-text-{{ $reply->id }}">
            {{ $reply->comment_en }}
        </div>

        {{-- Likes Section for Replies --}}
        <div class="ml-10 flex items-center space-x-2" x-data="{
            liked: {{ auth()->check() && $reply->isLikedBy(auth()->user()) ? 'true' : 'false' }},
            count: {{ $reply->likes->count() }}
        }">

            <button type="button" {{-- نستخدم نفس الدالة لأن الرد هو تعليق في قاعدة البيانات --}}
                @click="liked = !liked; liked ? count++ : count--; $wire.toggleCommentLike({{ $reply->id }})"
                class="flex items-center space-x-1 focus:outline-none group">

                <i class="fa-solid fa-heart transition-all duration-300 transform"
                    :class="liked ? 'text-red-500 scale-110' : 'text-gray-400 scale-100 group-hover:text-gray-600'"
                    x-on:click="$el.classList.add('scale-125'); setTimeout(() => $el.classList.remove('scale-125'), 200)">
                </i>

                <span class="text-xs text-gray-500 font-medium" x-text="count"></span>
            </button>
        </div>

        <!-- قائمة الخيارات -->
        @if (auth()->id() === $reply->user_id)
            <div id="options-reply-{{ $reply->id }}"
                class="hidden absolute bg-white border rounded shadow-lg w-32 mt-1 right-5 z-50
                       transform scale-95 opacity-0 transition-all duration-200 ease-out">

                <button onclick="openEditReplyForm({{ $reply->id }})"
                    class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100">
                    Edit
                </button>

                <button onclick="deleteComment({{ $reply->id }})"
                    class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-gray-100">
                    Delete
                </button>

            </div>

            <!-- فورم التعديل -->
            <form id="edit-form-reply-{{ $reply->id }}" action="{{ route('comment.update', $reply->id) }}"
                method="POST" class="hidden mt-2 flex gap-2">

                @csrf
                @method('PUT')

                <input type="text" name="comment_en" value="{{ $reply->comment_en }}"
                    class="flex-1 border rounded px-2 py-1 text-sm">

                <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded text-sm">
                    Save
                </button>
            </form>
        @endif

    </div>

</div>
