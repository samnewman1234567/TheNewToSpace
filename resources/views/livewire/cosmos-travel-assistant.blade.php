<div>

    <div class="max-w-5xl mx-auto mt-6">
        <div class="mb-10 flex flex-col items-center text-center">
            <div
                class="inline-flex items-center justify-center w-20 h-20 bg-black rounded-3xl mb-6 shadow-2xl shadow-purple-500/20 rotate-3 hover:rotate-0 transition-transform duration-500">
                <span class="text-white text-4xl font-black italic">N</span>
            </div>
            <h3 class="text-5xl font-black text-black tracking-tighter uppercase italic mb-2">
                <span class="text-purple-600">Nova</span> <span class="text-gray-900">Intelligence</span>
            </h3>
            <p class="text-gray-400 font-medium tracking-[0.3em] uppercase text-xs">Architecting Extraordinary Journeys
            </p>

            <p class="text-black mt-6 font-black text-xl">Hi! <strong class="text-purple-700">({{ auth()->user()->name }})</strong> <br> I'm Nova, how I can help you in your Journeys ?
            </p>
        </div>

        <div
            class="bg-white rounded-[40px] shadow-[0_40px_100px_rgba(0,0,0,0.05)] border border-gray-50 overflow-hidden">
            <div class="p-2">
                <div class="bg-gray-50 rounded-[35px] p-10">
                    <div class="max-w-3xl mx-auto">
                        <div class="relative group">
                            <input type="text" wire:model.blur="destination"
                                placeholder="Where should Nova take you?"
                                class="w-full p-6 pr-20 rounded-2xl bg-white border-none text-xl font-medium shadow-sm focus:ring-4 focus:ring-purple-100 outline-none transition-all duration-500 placeholder-gray-300">

                            <button wire:click="askGemini" wire:loading.attr="disabled"
                                class="absolute right-3 top-3 bottom-3 px-6 bg-black hover:bg-purple-600 text-white rounded-xl font-bold transition-all duration-300 active:scale-95 disabled:opacity-50">

                                {{-- إذا كانت قيمة المتغير false، اعرض كلمة Go فقط --}}
                                @if (!$loading)
                                    <span>Go</span>
                                @else
                                    {{-- إذا كانت قيمة المتغير true (فقط عند الضغط)، اعرض السبنر --}}
                                    <span class="flex items-center">
                                        <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                    </span>
                                @endif
                            </button>

                        </div>
                    </div>
                </div>
            </div>

            @if ($result)
                <div class="p-10 lg:p-16 animate-fade-in">
                    <div class="flex items-center gap-4 mb-10 pb-6 border-b border-gray-100">
                        <div class="h-10 w-1 bg-purple-600 rounded-full"></div>
                        <div>
                            <h4 class="font-black uppercase tracking-widest text-sm text-black">Strategic Intelligence
                                Report</h4>
                            <p class="text-[10px] text-gray-400 font-mono">ID: NOVA-{{ rand(1000, 9999) }} | STARK-CLASS
                                ENCRYPTION</p>
                        </div>
                    </div>

                    <div
                        class="prose prose-lg prose-slate max-w-none 
                            prose-headings:text-black prose-headings:font-black prose-headings:uppercase prose-headings:tracking-tighter
                            prose-strong:text-purple-600 prose-strong:font-black
                            text-gray-700 leading-relaxed italic-quotes">
                        {!! \Illuminate\Support\Str::markdown($result) !!}
                    </div>

                    <div
                        class="mt-16 pt-8 border-t border-gray-50 flex justify-between items-center text-gray-400 text-[10px] uppercase tracking-[0.2em] font-bold">
                        <span>Target: {{ $destination }}</span>
                        <span>System Status: Operational</span>
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>
