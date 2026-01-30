<div>
    <button wire:click="toggleBlock"
        class="mt-2 px-4 py-1 text-sm rounded-lg transition-all duration-200 
        {{ $isBlocked ? 'bg-red-500 text-white hover:bg-red-600' : 'bg-gray-200 text-gray-800 hover:bg-gray-300' }}">

        {{-- عرض نص الزر بناءً على الحالة --}}
        <span wire:loading.remove wire:target="toggleBlock">
            {{ $isBlocked ? 'Unblock' : 'Block' }}
        </span>

        {{-- مؤشر تحميل بسيط يظهر أثناء المعالجة --}}
        <span wire:loading wire:target="toggleBlock">
            Processing...
        </span>
    </button>
</div>
