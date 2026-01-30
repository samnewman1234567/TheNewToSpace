<div>

    <div class="max-w-xl mx-auto bg-white shadow rounded p-5 mt-6">
     <h2 class="text-2xl font-bold mb-4">{{ $user->name }}'s Follow requests</h2>

     @forelse ($requests as $request)
         <div class="flex items-center max-w-xl justify-between py-2 border-b">
             <div class="flex items-center space-x-3">
                 <a href="{{ route('profile.show', $request->sender) }}">

                     <img src="{{ $request->sender->profile_image_url ? asset('storage/avatars/' . $request->sender->profile_image) : asset('storage/avatars/Default_pfp.svg.png') }}"
                         alt="{{ $request->sender->name }}" class="w-10 h-10 rounded-full">
                 </a>

                 <a href="{{ route('profile.show', $request->sender->id) }}">
                     <span class="text-semibold">{{ $request->sender->name }}</span>
                 </a>
             </div>

             <div class="flex space-x-2">
                 <form action="{{ route('follow.requests.accept', $request->id) }}" method="POST">
                     @csrf
                     <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded">Accept</button>
                 </form>

                 <form action="{{ route('follow.requests.reject', $request->id) }}" method="POST">
                     @csrf
                     <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded">Reject</button>
                 </form>
             </div>
         </div>
     @empty
         <div class="p-2"> {{-- حاوية صغيرة للتحكم في الحجم --}}
             <x-empty-state title="No pending requests"
                 subtitle="When people ask to follow you, their requests will appear here." icon="requests" />
         </div>
     @endforelse

     @if($hasMoreRequests)
            <div x-intersect="$wire.loadMoreRequests()" class="p-2 text-blue-500">جاري تحميل المزيد من الطلبات...</div>
        @endif
         
    
 </div>

    
    <div class="max-w-xl mx-auto bg-white shadow rounded p-5 mt-6">
    
            <div class="flex justify-between items-center mb-5">
    
                <h3 class="text-xl font-semibold mb-2">Other Notifications</h3>
    
                <button id="clear-all-btn"
                    class="px-3 py-1 bg-red-600 text-white text-sm rounded hover-bg-red-700 transition">
                    Delete All <i class="fa-solid fa-trash"></i>
                </button>
    
            </div>
    
    
    
            <div id="notifications-container">
    
                @forelse ($notifications as $notification)
                    @php
                        $data = $notification->data;
                        $isUnread = is_null($notification->read_at);
                        $type = $data['type'] ?? null;
                    @endphp
    
    
                    <div class="notification-item flex items-center justify-between py-3 border-b rounded-lg transition
            {{ $isUnread ? 'bg-gray-100' : 'bg-white' }}"
                        data-id="{{ $notification->id }}">
    
    
    
    
    
    
    
    
    
    
                        {{-- 👤 صورة المستخدم --}}
    
    
    
    
    
                        @php
                            $userImage =
                                $data['liker_image'] ??
                                ($data['commenter_image'] ??
                                    ($data['replier_image'] ??
                                        ($data['sharer_image'] ??
                                            ($data['follower_image'] ??
                                                ($data['sender_image'] ??
                                                    ($data['receiver_image'] ??
                                                        ($data['author_image'] ??
                                                            ($data['sharerr_image'] ?? // مضافة لدعم followed_share
                                                                ($data['story_owner_image'] ??
                                                                    asset('storage/avatars/Default_pfp.svg.png'))))))))));
    
                            $user =
                                $data['liker_username'] ??
                                ($data['commenter_username'] ??
                                    ($data['replier_username'] ??
                                        ($data['sharer_username'] ??
                                            ($data['follower_username'] ??
                                                ($data['sender_username'] ??
                                                    ($data['receiver_username'] ??
                                                        ($data['author_username'] ??
                                                            ($data['sharer_username'] ?? // مضافة لدعم followed_share
                                                                ($data['story_owner_username'] ?? null)))))))));
    
                            $userName =
                                $data['liker_name'] ??
                                ($data['commenter_name'] ??
                                    ($data['replier_name'] ??
                                        ($data['sharer_name'] ??
                                            ($data['follower_name'] ??
                                                ($data['sender_name'] ??
                                                    ($data['receiver_name'] ??
                                                        ($data['author_name'] ??
                                                            ($data['sharer_name'] ?? // مضافة لدعم followed_share
                                                                ($data['story_owner_name'] ?? 'User')))))))));
    
                            $postAuthorName = $data['post_author_name'] ?? null;
                        @endphp
    
    
    
    
    
    
    
    
    
    
    
    
    
                        <div class="flex items-center space-x-3">
                            @if (!empty($user))
                            <a href="{{ route('profile.show', ['user' => $user]) }}">
                                <img src="{{ $userImage }}" alt="User"
                                    class="w-10 h-10 rounded-full border hover:opacity-80 transition">
                            </a>
                                @else
                                   {{-- إذا كان الاسم غير موجود، نعرض الصورة فقط بدون رابط لتجنب انهيار الموقع --}}
                                   <img src="{{ $userImage }}" alt="User"
                                               class="w-10 h-10 rounded-full border opacity-50">
                                @endif                    
    
                            <div>
                                {{-- ❤️ إشعار إعجاب على منشور --}}
                                @if ($type === 'like')
                                    <p class="text-gray-800 flex items-center gap-1">
                                        @if (!empty($user))
                                            <a href="{{ route('profile.show', $user) }}"
                                                class="font-semibold hover:underline">
                                                {{ $userName }}
                                            </a>
                                        @else
                                            <img src="{{ $userImage }}" alt="User"
                                                class="w-10 h-10 rounded-full border opacity-50">
                                        @endif
                                        liked your post <i class="fa-solid fa-heart text-red-500"></i>
                                    </p>
    
                                    {{-- 💬 إشعار تعليق --}}
                                @elseif ($type === 'comment')
                                    <p class="text-gray-800 flex items-center gap-1">
                                        @if (!empty($user))
                                            <a href="{{ route('profile.show', $user) }}"
                                                class="font-semibold hover:underline">
                                                {{ $userName }}
                                            </a>
                                        @else
                                            <img src="{{ $userImage }}" alt="User"
                                                class="w-10 h-10 rounded-full border opacity-50">
                                        @endif
                                        commented on your post 💬
                                    </p>
    
                                    {{-- 💖 إشعار إعجاب على تعليق --}}
                                @elseif ($type === 'comment_like')
                                    <p class="text-gray-800 flex items-center gap-1">
                                        @if (!empty($user))
                                            <a href="{{ route('profile.show', $user) }}"
                                                class="font-semibold hover:underline">
                                                {{ $userName }}
                                            </a>
                                        @else
                                            <img src="{{ $userImage }}" alt="User"
                                                class="w-10 h-10 rounded-full border opacity-50">
                                        @endif
                                        liked your comment:
                                        <span class="italic text-gray-600">“{{ $data['comment_excerpt'] ?? '' }}”</span>
                                        <i class="fa-solid fa-heart text-red-500"></i>
                                    </p>
    
    
                                    {{-- 👍 إشعار إعجاب على رد --}}
                                @elseif ($type === 'reply_like')
                                    <p class="text-gray-800 flex items-center gap-1">
                                        @if (!empty($user))
                                            <a href="{{ route('profile.show', $user) }}"
                                                class="font-semibold hover:underline">
                                                {{ $userName }}
                                            </a>
                                        @else
                                            <img src="{{ $userImage }}" alt="User"
                                                class="w-10 h-10 rounded-full border opacity-50">
                                        @endif
                                        </a>
                                        liked your reply:
                                        <span class="italic text-gray-600">“{{ $data['reply_excerpt'] ?? '' }}”</span>
                                        <i class="fa-solid fa-heart text-red-500"></i>
                                    </p>
    
    
    
    
    
                                    {{-- 💬 إشعار رد على تعليق --}}
                                @elseif ($type === 'reply')
                                    <p class="text-gray-800 flex items-center gap-1">
                                        @if (!empty($user))
                                            <a href="{{ route('profile.show', $user) }}"
                                                class="font-semibold hover:underline">
                                                {{ $userName }}
                                            </a>
                                        @else
                                            <img src="{{ $userImage }}" alt="User"
                                                class="w-10 h-10 rounded-full border opacity-50">
                                        @endif
                                        replied to your comment 💬
                                    </p>
    
    
    
    
    
                                    {{-- 📤 إشعار مشاركة منشور --}}
                                @elseif ($type === 'share')
                                    <p class="text-gray-800 flex items-center gap-1">
                                        @if (!empty($user))
                                            <a href="{{ route('profile.show', $user) }}"
                                                class="font-semibold hover:underline">
                                                {{ $userName }}
                                            </a>
                                        @else
                                            <img src="{{ $userImage }}" alt="User"
                                                class="w-10 h-10 rounded-full border opacity-50">
                                        @endif
                                        shared your post 📤
                                    </p>
    
    
    
                                    {{-- اشعار نشر منشور جديد --}}
                                @elseif ($type === 'new_post')
                                    <p class="text-gray-800 flex items-center gap-1">
                                        @if (!empty($user))
                                        <a href="{{ route('profile.show', $user) }}"
                                            class="font-semibold hover:underline">
                                            {{ $userName }}
                                        </a>
                                            @else
                                             <img src="{{ $userImage }}" alt="User"
                                                class="w-10 h-10 rounded-full border opacity-50">
                                        @endif
                                        published a new post 📝
                                    </p>
    
    
    
                                    {{-- اشعار تعليق متابع على منشور متابع اخر --}}
                                @elseif ($type === 'followed_comment')
                                    <p class="text-gray-800 flex items-center gap-1">
                                        @if (!empty($user))
                                            <a href="{{ route('profile.show', $user) }}"
                                                class="font-semibold hover:underline">
                                                {{ $userName }}
                                            </a>
                                        @else
                                            <img src="{{ $userImage }}" alt="User"
                                                class="w-10 h-10 rounded-full border opacity-50">
                                        @endif
                                        Commented on post by
                                        <a href="{{ route('profile.show', $data['post_author_name'] ?? '#') }}"
                                            class="font-semibold hover:underline">
                                            {{ $data['post_author_name'] ?? 'a user' }}
                                        </a>
                                        💬
                                    </p>
    
    
    
                                    {{-- اشعار مشاركة متابع لمتابع اخر --}}
                                @elseif ($type === 'followed_share')
                                    <p class="text-gray-800 flex items-center gap-1">
                                        @if (!empty($user))
                                            <a href="{{ route('profile.show', $user) }}"
                                                class="font-semibold hover:underline">
                                                {{ $data['sharer_username'] ?? 'a user' }}
                                            </a>
                                        @else
                                            <img src="{{ $userImage }}" alt="User"
                                                class="w-10 h-10 rounded-full border opacity-50">
                                        @endif
                                        shared a post by
                                        <a href="{{ route('profile.show', $data['post_author_name'] ?? '#') }}"
                                            class="font-semibold hover:underline">
                                            {{ $data['post_author_name'] ?? 'a user' }}
                                        </a>
                                        🔁
                                    </p>
                                @elseif ($type === 'story_added')
                                    <p class="text-gray-800 flex items-center gap-1">
                                        @if (!empty($user))
                                        <a href="{{ route('profile.show', $user) }}"
                                            class="font-semibold hover:underline">
                                            {{ $userName }}
                                        </a>
                                            @else
                                                 {{-- إذا كان الاسم غير موجود، نعرض الصورة فقط بدون رابط لتجنب انهيار الموقع --}}
                                                 <img src="{{ $userImage }}" alt="User"
                                                    class="w-10 h-10 rounded-full border opacity-50">
                                        @endif
                                        add new story
                                    </p>
                                    
    
    
    
    
                                    {{-- 👥 إشعار متابعة --}}
                                @elseif ($type === 'follow')
                                    <p class="text-gray-800 flex items-center gap-1">
                                        @if (!empty($user))
                                        <a href="{{ route('profile.show', $user) }}"
                                            class="font-semibold hover:underline">
                                            {{ $userName }}
                                        </a>
                                            @else
                                             {{-- إذا كان الاسم غير موجود، نعرض الصورة فقط بدون رابط لتجنب انهيار الموقع --}}
                                                 <img src="{{ $userImage }}" alt="User"
                                                    class="w-10 h-10 rounded-full border opacity-50">
    
                                        @endif
                                        started following you 👥
                                    </p>
    
                                    {{-- إشعارات أخرى (افتراضية) --}}
                                @else
                                    <p class="text-gray-800">{{ $data['message'] ?? 'Notification' }}</p>
                                @endif
    
                                {{-- 🔗 زر عرض دائم لكل إشعار --}}
                                @if (!empty($data['url']))
                                    <a href="{{ route('notifications.read', $notification->id) }}"
                                        class="text-sm text-black hover:underline block mt-1">
                                        View
                                    </a>
                                @else
                                    {{-- في حالة لم يوجد URL، يمكن لاحقاً تعديلها لوجهة افتراضية --}}
                                    <span class="text-sm text-gray-400 block mt-1">No link available</span>
                                @endif
                            </div>
                        </div>
    
                        {{-- أدوات التحكم (جديدة / حذف) --}}
                        <div class="flex items-center space-x-2">
                            @if ($isUnread)
                                <span class="text-xs text-red-500 font-semibold">New</span>
                            @endif
                            <button class="delete-notification text-gray-400 hover:text-red-600 transition"
                                data-id="{{ $notification->id }}">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="max-w-xl mx-auto">
            <x-empty-state 
                title="All caught up!" 
                subtitle="No new notifications for now. We'll let you know when something exciting happens." 
                icon="notifications"
            />
                    </div>
                @endforelse
    
            </div>


          @if($hasMoreNotifications || $hasMoreRequests)
    <div class="flex justify-center pb-8 pt-4">
        <button 
            wire:click="loadMoreNotifications" 
            wire:loading.attr="disabled"
            class="relative inline-flex items-center justify-center px-10 py-3 font-medium text-white transition-all duration-200 bg-black rounded-lg hover:bg-gray-700 focus:outline-none active:scale-95 disabled:opacity-60 disabled:cursor-wait shadow-md"
        >
            {{-- النص الذي يظهر في الحالة العادية --}}
            <span wire:loading.remove wire:target="loadMoreNotifications">
                Load more 
            </span>

            {{-- النص الذي يظهر فقط أثناء التحميل --}}
            <span wire:loading wire:target="loadMoreNotifications">
                 Loading...
            </span>
        </button>
    </div>
@endif
      
          
    
    </div>

</div>
