<div>

    <div class="main-container p-8 bg-gray-50 min-h-screen">
        <!-- العنوان -->
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-3xl text-gray-800">
                <i class="fa-solid fa-comment"></i> {{ __('language.Comments') }}
                <span class="text-gray-500 text-lg">({{ $comments->total() }})</span>
            </h3>





            <a href="{{ route('comment.create') }}"
                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold shadow">
                <i class="fa-solid fa-plus mr-1"></i> {{ __('language.CreateCC') }}
            </a>
        </div>





        {{-- شريط البحث اللحظي --}}
        <div class="w-full flex justify-center mb-8 mt-4">
            <div class="w-full max-w-3xl relative">
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Search comment, post, or user..."
                    class="w-full bg-gray-50 border border-gray-300 rounded-2xl px-5 py-3 text-lg text-gray-800 focus:outline-none focus:ring-4 focus:ring-green-300 shadow-sm transition-all duration-200">

                <div class="absolute right-4 top-1/2 -translate-y-1/2 flex items-center gap-2">
                    {{-- سبينر التحميل اللحظي --}}
                    <div wire:loading wire:target="search">
                        <i class="fa-solid fa-spinner animate-spin text-green-600"></i>
                    </div>
                    <i wire:loading.remove wire:target="search"
                        class="fa-solid fa-magnifying-glass text-xl text-green-600"></i>
                </div>
            </div>
        </div>





        <!-- الكروت -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($comments as $item)
                <div
                    class="bg-white border border-gray-200 rounded-2xl shadow hover:shadow-lg transition p-5 flex flex-col justify-between">

                    <!-- رأس البطاقة: صورة المستخدم + الاسم -->
                    <div class="flex items-center gap-3 mb-3">
                        <a href="{{ route('profile.show', $item->user) }}">

                            <img src="{{ $item->user->profile_image_url ? asset('storage/avatars/' . $item->user->profile_image) : asset('storage/avatars/Default_pfp.svg.png') }}"
                                alt="User Image" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                        </a>

                        <div>
                            <h4 class="text-gray-800 font-semibold text-sm">
                                <a href="{{ route('profile.show', $item->user) }}">
                                    {{ $item->user->name ?? 'Deleted user' }}--
                                    {{ $item->user->username ?? 'Deleted user' }}
                                </a>
                            </h4>
                            <p class="text-xs text-gray-500">
                                #{{ $item->id }} • {{ $item->created_at->format('Y-m-d') }}
                            </p>
                        </div>
                    </div>

                    <!-- نص التعليق -->
                    <p class="text-gray-800 text-sm leading-relaxed mb-3 line-clamp-3">
                        {{ $item->comment_ar ?? ($item->comment_en ?? '—') }}
                    </p>

                    <!-- المنشور -->
                    <div class="text-sm text-gray-600 mb-3">
                        <i class="fa-solid fa-address-card"></i> <strong>Post:</strong>
                        <a href="{{ route('posttt.show', $item->post) }}"
                            class="hover:underline hover:text-black font-semibold">

                            {{ $item->post->title_en ?? '—' }}
                        </a>
                    </div>

                    <!-- عدد الإعجابات والحالة -->
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm text-gray-600">
                            <i class="fa-solid fa-heart" style="color: #d01616;"></i> {{ $item->likes->count() ?? 0 }}
                            Like
                        </span>

                        @if ($item->status == 1)
                            <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full">Active</span>
                        @else
                            <span class="text-xs px-2 py-1 bg-red-100 text-red-700 rounded-full">Blocked</span>
                        @endif
                    </div>

                    <!-- الأزرار -->
                    <div class="flex justify-between mt-auto">
                        <a href="{{ route('comment.show', $item->id) }}"
                            class="flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-sm font-semibold transition">
                            <i class="fa-solid fa-eye"></i> Show
                        </a>

                        <a href="{{ route('comment.edit', $item->id) }}"
                            class="flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg text-sm font-semibold transition">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>

                        <form action="{{ route('comment.delete.D', $item->id) }}" method="POST"
                            onsubmit="return confirm('Delete this comment ?')" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm font-semibold transition">
                                <i class="fa-solid fa-trash"></i> Delete
                            </button>
                        </form>

                    </div>
                </div>
            @empty
                <div class="flex col-span-3 justify-center items-center p-10"> 
                    <div class="text-center text-gray-600">
                        No comments match your search.
                    </div>
                </div>
            @endforelse
        </div>

        {{-- الترقيم --}}
        <div class="mt-8">
            {{ $comments->links() }}
        </div>
    </div>


</div>


</div>
