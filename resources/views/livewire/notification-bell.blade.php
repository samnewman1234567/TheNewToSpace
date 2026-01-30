<div>
    <div class="relative inline-block" wire:poll.15s>
        <a href="{{ route('follow.requests.index', auth()->user()) }}"
            class="relative inline-flex items-center p-2 transition-transform active:scale-90">

            <i class="fa-regular fa-bell fa-2xl" style="color: #000000;"></i>

            @if ($hasUnread)
                <span class="absolute top-2 right-2 flex h-3 w-3">
                    {{-- تأثير النبض لجذب الانتباه --}}
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                    {{-- النقطة الثابتة --}}
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-red-600 border-2 border-white"></span>
                </span>
            @endif
        </a>
    </div>
</div>
