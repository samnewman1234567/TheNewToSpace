<div>

    <div class="relative w-full max-w-md mx-auto">
        <div class="relative">
            <input wire:model.live.debounce.300ms="query" type="text"
                class="w-full bg-gray-100 border-none rounded-full py-2 px-10 focus:ring-2 focus:ring-blue-500"
                placeholder="Search for people or posts...">
            <div class="absolute left-3 top-2.5 text-gray-400">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>

            <div wire:loading class="absolute right-3 top-2.5">
                <div class="animate-spin h-5 w-5 border-2 border-blue-500 border-t-transparent rounded-full"></div>
            </div>
        </div>

        @if (strlen($query) >= 2)
            <div class="absolute w-full mt-2 bg-white rounded-xl shadow-lg border border-gray-100 z-50 overflow-hidden">

                {{-- نتائج المستخدمين --}}
                @if ($users->count() > 0)
                    <div class="p-2 border-b border-gray-50 bg-gray-50 font-bold text-xs text-gray-500 uppercase">People
                    </div>
                    @foreach ($users as $user)
                        <a href="{{ route('profile.show', $user->username) }}"
                            class="flex items-center p-3 hover:bg-blue-50 transition">
                            <img src="{{ $user->profile_image_url }}" class="h-8 w-8 rounded-full mr-3 object-cover">
                            <div>
                                <div class="text-sm font-semibold text-gray-800">{{ $user->name }}</div>
                                <div class="text-xs text-gray-500">{{ '@' . $user->username }}</div>
                            </div>
                        </a>
                    @endforeach
                @endif

                {{-- نتائج المنشورات --}}
                @if ($posts->count() > 0)
                    <div class="p-2 border-b border-gray-50 bg-gray-50 font-bold text-xs text-gray-500 uppercase">
                        Posts
                    </div>
                    @foreach ($posts as $post)
                        <a href="{{ route('posttt.show', $post->slug) }}"
                            class="flex items-center p-3 hover:bg-blue-50 transition border-b border-gray-50">

                            {{-- عرض أول صورة من علاقة الـ images --}}
                            <div class="flex-shrink-0 mr-3">
                                @php
                                    // جلب أول سجل من جدول الصور المرتبط بهذا المنشور
                                    $firstImageRecord = $post->images->first();
                                @endphp

                                @if ($firstImageRecord && $firstImageRecord->image)
                                    <img src="{{ asset('storage/posts/' . $firstImageRecord->image) }}"
                                        class="h-10 w-10 rounded-md object-cover border border-gray-100 shadow-sm">
                                @else
                                    {{-- أيقونة بديلة في حال عدم وجود صورة --}}
                                    <div
                                        class="h-10 w-10 rounded-md bg-gray-100 flex items-center justify-center text-gray-400">
                                        <i class="fa-regular fa-image text-xs"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-800 line-clamp-1">
                                    {{ $post->title_en }}
                                </div>
                                <div class="text-xs text-gray-400 truncate">
                                    {{-- عرض جزء من الوصف الإنجليزي --}}
                                    {{ Str::limit(strip_tags($post->description_en), 40) }}
                                </div>
                            </div>
                        </a>
                    @endforeach
                @endif

                {{-- في حالة عدم وجود نتائج --}}
                @if ($users->isEmpty() && $posts->isEmpty())
                    <div class="p-4 text-center text-gray-500 text-sm italic">
                        No results found for "{{ $query }}"
                    </div>
                @endif
            </div>
        @endif
    </div>

</div>
