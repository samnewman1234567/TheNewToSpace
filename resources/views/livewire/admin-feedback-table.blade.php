<div>


    <div class="flex px-5 flex-col md:flex-row gap-4 mb-8 items-center justify-between">
        {{-- صندوق البحث --}}
        <div class="relative w-full max-w-md">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search feedback or sender..."
                class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-green-500 outline-none transition shadow-sm bg-white">
            <div class="absolute left-3 top-3 text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-sm"></i>
            </div>
        </div>

        {{-- فلتر التقييم اللحظي --}}
        <div class="flex gap-2">
            <button wire:click="$set('rating', '')"
                class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $rating == '' ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-500' }}">All</button>
            <button wire:click="$set('rating', 'good')"
                class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $rating == 'good' ? 'bg-green-500 text-white' : 'bg-green-50 text-green-600' }}">👍
                Good</button>
            <button wire:click="$set('rating', 'neutral')"
                class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $rating == 'neutral' ? 'bg-yellow-500 text-white' : 'bg-yellow-50 text-yellow-600' }}">😐
                Neutral</button>
            <button wire:click="$set('rating', 'bad')"
                class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $rating == 'bad' ? 'bg-red-500 text-white' : 'bg-red-50 text-red-600' }}">👎
                Bad</button>
        </div>
    </div>

    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($feedbacks as $fb)
            {{-- إضافة wire:key لضمان استقرار Livewire أثناء البحث --}}
            <div wire:key="fb-card-{{ $fb->id }}"
                class="bg-white shadow-md rounded-xl p-4 flex flex-col gap-2 relative">

                <div class="flex items-center gap-3">
                    <a href="{{ route('profile.show', $fb->user->username) }}">
                        <img src="{{ $fb->user->profile_image_url }}" alt="{{ $fb->user->name }}"
                            class="w-12 h-12 rounded-full object-cover border border-gray-100">
                    </a>
                    <div>
                        <a href="{{ route('profile.show', $fb->user->username) }}">
                            <h3 class="font-semibold text-gray-800 text-sm">{{ $fb->user->name }}</h3>
                        </a>
                        <p class="text-[11px] text-gray-400">{{ $fb->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                <div class="mt-2 text-xs">
                    @if ($fb->rating === 'good')
                        <span class="bg-green-50 text-green-600 px-2 py-1 rounded-lg font-bold">👍 Good</span>
                    @elseif($fb->rating === 'neutral')
                        <span class="bg-yellow-50 text-yellow-600 px-2 py-1 rounded-lg font-bold">😐 Neutral</span>
                    @else
                        <span class="bg-red-50 text-red-600 px-2 py-1 rounded-lg font-bold">👎 Bad</span>
                    @endif
                </div>

                @if ($fb->message)
                    <p class="mt-2 text-gray-700 text-sm leading-relaxed line-clamp-4">{{ $fb->message }}</p>
                @else
                    <p class="mt-2 text-gray-400 italic text-sm text-center py-2 bg-gray-50 rounded-lg">No additional
                        message.</p>
                @endif

                {{-- زر حذف اختياري (اختياري جداً) --}}
                {{-- <div class="mt-auto pt-3 flex justify-end">
                    <button wire:click="deleteFeedback({{ $fb->id }})"
                        wire:confirm="هل أنت متأكد من حذف هذا التعليق؟"
                        class="text-gray-300 hover:text-red-500 transition-colors">
                        <i class="fa-solid fa-trash-can text-sm"></i>
                    </button>
                </div>
                 --}}
            </div>
        @empty
            <div class="col-span-full text-center py-10">
                <p class="text-gray-500 italic">No feedback found matching your criteria.</p>
            </div>
        @endforelse
    </div>

    <!-- روابط الصفحات -->
    <div class="mt-4">
        {{ $feedbacks->links() }}
    </div>


</div>
