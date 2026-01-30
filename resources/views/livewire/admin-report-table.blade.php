<div>


    {{-- الفلاتر --}}
    <div class="flex flex-wrap gap-4 mb-6 items-center">
        {{-- فلتر الحالة --}}
        <select wire:model.live="status" class="rounded-lg border-gray-300 text-sm focus:ring-red-500">
            <option value="pending">⏳ Pending</option>
            <option value="resolved">✅ Resolved</option>
            <option value="rejected">❌ Rejected</option>
        </select>

        {{-- فلتر النوع --}}
        <select wire:model.live="type" class="rounded-lg border-gray-300 text-sm">
            <option value="">All Types</option>
            <option value="User">Users</option>
            <option value="Post">Posts</option>
            <option value="Comment">Comments</option>
        </select>

        {{-- فلتر السبب --}}
        <select wire:model.live="reason" class="rounded-lg border-gray-300 text-sm">
            <option value="">All Reasons</option>
            <option value="spam">Spam</option>
            <option value="abuse">Abuse</option>
            <option value="hate">Hate</option>
            <option value="fake">Fake Info</option>
        </select>

        <div wire:loading class="text-red-600 animate-pulse text-sm font-bold">
            Updating list...
        </div>
    </div>



    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse ($reports as $report)
            <div class="bg-white rounded-xl shadow border p-5 flex flex-col justify-between">

                {{-- Header --}}
                <div class="mb-3">
                    <span
                        class="inline-block px-3 py-1 text-xs rounded-full
                        @if ($report->status === 'pending') bg-yellow-100 text-yellow-700
                        @elseif($report->status === 'resolved') bg-green-100 text-green-700
                        @elseif($report->status === 'rejected') bg-gray-100 text-gray-600
                        @else bg-blue-100 text-blue-700 @endif">
                        {{ ucfirst($report->status) }}
                    </span>
                </div>

                {{-- Content --}}
                <div class="space-y-2 text-sm">

                    <div class="flex items-center gap-3">
                        <img src="{{ $report->reporter->profile_image_url }}" alt="Reporter Avatar"
                            class="w-8 h-8 rounded-full object-cover border">

                        <p class="text-sm">
                            <span class="font-medium">Reporter:</span>
                            {{ $report->reporter->name ?? 'User' }}
                        </p>
                    </div>


                    <p>
                        <span class="font-medium">The reason:</span>
                        {{ $report->reason }}
                    </p>

                    @if ($report->details)
                        <p class="text-gray-600 line-clamp-3">
                            {{ $report->details }}
                        </p>
                    @endif

                    <p class="text-xs text-gray-400">
                        {{ $report->created_at->diffForHumans() }}
                    </p>
                </div>

                {{-- Footer --}}
                <div class="mt-4 flex justify-between items-center text-sm">

                    <span class="text-gray-500">
                        {{ class_basename($report->reportable_type) }}
                    </span>

                    @if ($report->reportable)
                        <a href="{{ route('reports.show', $report->id) }}" class="text-indigo-600 hover:underline">
                            <i class="fa-solid fa-eye"></i> Show
                        </a>
                    @else
                        <span class="text-red-500 text-xs">
                            Content deleted
                        </span>
                    @endif
                </div>

            </div>
        @empty
            <div class="flex col-span-3 justify-center items-center p-10">
                <div class="text-center text-gray-600">
                    No reports found
                </div>
            </div>
        @endforelse

    </div>

    <div class="mt-6">
        {{ $reports->links() }}
    </div>

   
</div>
