<div>

    <div class="p-8 bg-gray-50 min-h-screen">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-800">📸 {{ __('language.Posts') }} ({{ $posts->total() }})</h2>
            <a href="{{ route('post.create') }}"
                class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition-all">
                + {{ __('language.CreateP') }}
            </a>
        </div>



        {{-- شريط البحث المطور --}}
        <div class="w-full flex justify-center mb-8 mt-4">
            <div class="w-full max-w-3xl relative">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search posts or users..."
                    class="w-full bg-gray-50 border border-gray-300 rounded-2xl px-5 py-3 text-lg text-gray-800 focus:outline-none focus:ring-4 focus:ring-green-300 shadow-sm transition-all duration-200">

                <div class="absolute right-4 top-1/2 -translate-y-1/2 flex items-center gap-2">
                    {{-- أيقونة التحميل تظهر فقط عند البحث --}}
                    <div wire:loading wire:target="search">
                        <i class="fa-solid fa-spinner animate-spin text-green-600"></i>
                    </div>
                    <i wire:loading.remove wire:target="search"
                        class="fa-solid fa-magnifying-glass text-xl text-green-600"></i>
                </div>
            </div>
        </div>




        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($posts as $post)
                <div class="bg-white rounded-2xl shadow-md hover:shadow-lg transition-all duration-300 overflow-hidden">

                    @if ($post->youtube_url && $post->youtube_id)
                        <div class="mt-4 rounded-2xl overflow-hidden shadow-md border border-gray-100 bg-black">
                            <div class="aspect-video w-full h-0 pb-[56.25%] relative">
                                <iframe class="absolute top-0 left-0 w-full h-full"
                                    src="https://www.youtube.com/embed/{{ $post->youtube_id }}" frameborder="0"
                                    allowfullscreen>
                                </iframe>
                            </div>
                        </div>
                    @else
                        {{-- السلايدر --}}
                        <div class="relative group">
                            <div class="overflow-hidden relative">
                                @php
                                    $images = $post->images;
                                @endphp
                                <div class="slider flex transition-transform duration-500"
                                    id="slider-{{ $post->id }}">
                                    @if ($images->count() > 0)
                                        @foreach ($images as $img)
                                            {{-- تم تصحيح القوس هنا --}}
                                            <img src="{{ $img->image_url }}" alt="Post Image"
                                                class="w-full h-64 object-cover flex-shrink-0 rounded-t-2xl">
                                        @endforeach
                                    @else
                                        {{-- تم تصحيح القوس هنا واستخدام Accessor المنشور --}}
                                        <img src="{{ $post->post_image_url }}" alt="Post Image"
                                            class="w-full h-64 object-cover flex-shrink-0 rounded-t-2xl">
                                    @endif
                                </div>
                            </div>



                            {{-- أزرار التنقل --}}
                            @if ($images->count() > 1)
                                <button onclick="prevSlide({{ $post->id }})"
                                    class="absolute top-1/2 left-3 transform -translate-y-1/2 bg-gray-800/60 text-white rounded-full p-2 opacity-0 group-hover:opacity-100 transition">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>
                                <button onclick="nextSlide({{ $post->id }}, {{ $images->count() }})"
                                    class="absolute top-1/2 right-3 transform -translate-y-1/2 bg-gray-800/60 text-white rounded-full p-2 opacity-0 group-hover:opacity-100 transition">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            @endif
                        </div>
                    @endif
                    {{-- محتوى الكرت --}}
                    <div class="p-4 space-y-2">
                        {{-- المستخدم --}}
                        <div class="flex items-center gap-3">
                            <a href="{{ route('profile.show', $post->user) }}">
                                <img src="{{ $post->user->profile_image_url }}" alt="User Image"
                                    class="w-10 h-10 rounded-full object-cover">
                            </a>
                            <div>
                                <a href="{{ route('profile.show', $post->user) }}"
                                    class="font-semibold text-gray-800">{{ $post->user->name }}</a>
                                <p class="font-semibold text-gray-800">{{ $post->user->username }}</p>
                                <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        {{-- المحتوى --}}
                        <div>
                            <h3 class="font-bold text-lg text-gray-800">{{ $post->title_en }}</h3>
                            <p class="text-gray-600 text-sm line-clamp-3">{{ $post->description_en }}</p>
                            <a href="{{ route('posttt.show', $post) }}" class="text-black hover:underline"><i
                                    class="fa-solid fa-eye"></i> View post</a>
                        </div>

                        {{-- الإحصائيات --}}
                        <div class="flex items-center mb-3 justify-between text-sm text-gray-500 mt-3">
                            <span><i class="fa-solid fa-heart" style="color: #c51616;"></i>
                                {{ $post->likes->count() }}</span>
                            <span><i class="fa-solid fa-share"></i>{{ $post->shares->count() }}</span>
                            <span><i class="fa-solid fa-bookmark"
                                    style="color: #6517c4;"></i>{{ $post->saves->count() }}</span>
                            <span><i class="fa-solid fa-comment" style="color: #1558cb;"></i>
                                {{ $post->comments->count() }}</span>
                            <span class="px-2 py-1 bg-gray-100 rounded text-xs">{{ ucfirst($post->status) }}</span>
                        </div>

                        {{-- الأزرار --}}
                        <div class="flex justify-between mt-5">
                            <a href="{{ route('post.show', $post->id) }}"
                                class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-md text-sm font-semibold">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('post.edit', $post->id) }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md text-sm font-semibold">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="{{ route('posttt.delete', $post->id) }}"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm font-semibold">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-xl">No posts found matching your search.</p>
                </div>
            @endforelse
        </div>

    </div>

    {{-- أرقام الصفحات (Livewire Pagination) --}}
    <div class="mt-10">
        {{ $posts->links() }}
    </div>


</div>
