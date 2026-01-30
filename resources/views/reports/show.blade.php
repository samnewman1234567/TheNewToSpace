<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="\img\users\ToSpace Logo.png">
    <title>ToSpace</title>
</head>

<body>

</body>

</html>







<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Report details
        </h2>
    </x-slot>



    <div class="p-6 max-w-4xl mx-auto">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold">
                Report details {{ $report->id }}
            </h1>

            <span
                class="px-3 py-1 text-sm rounded-full
            @if ($report->status === 'pending') bg-yellow-100 text-yellow-700
            @elseif($report->status === 'resolved') bg-green-100 text-green-700
            @elseif($report->status === 'rejected') bg-gray-100 text-gray-600
            @else bg-blue-100 text-blue-700 @endif">
                {{ ucfirst($report->status) }}
            </span>
        </div>

        {{-- Reporter --}}
        <div class="bg-white rounded-xl shadow p-5 mb-6">
            <h2 class="font-semibold mb-3">Reporter</h2>

            @if ($report->reporter)
                <div class="flex items-center gap-4">
                    <img src="{{ $report->reporter->profile_image_url }}"
                        class="w-12 h-12 rounded-full object-cover border" alt="">
                    <div>
                        <p class="font-medium">{{ $report->reporter->name }}</p>
                        <p class="text-sm text-gray-500">{{ $report->reporter->email }}</p>
                    </div>
                </div>
            @else
                <p class="text-sm text-gray-500">User deleted</p>
            @endif
        </div>

        {{-- Report Info --}}
        <div class="bg-white rounded-xl shadow p-5 mb-6">
            <h2 class="font-semibold mb-3">Report information</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <p><span class="font-medium">Reason:</span> {{ $report->reason }}</p>
                <p>
                    <span class="font-medium">Type:</span>
                    {{ class_basename($report->reportable_type) }}
                </p>
                <p>
                    <span class="font-medium">Report date</span>
                    {{ $report->created_at->format('Y-m-d H:i') }}
                </p>
            </div>

            @if ($report->details)
                <div class="mt-4">
                    <p class="font-medium mb-1">Additional details</p>
                    <p class="text-gray-700">{{ $report->details }}</p>
                </div>
            @endif
        </div>

        {{-- Reported Content --}}
        <div class="bg-white rounded-xl shadow p-5">
            <h2 class="font-semibold mb-3">
                Reported content
            </h2>

            @if ($report->reportable)

                @if ($report->reportable instanceof \App\Models\Post)

                    <div class="space-y-4">

                        {{-- Title --}}
                        <h3 class="text-lg font-semibold">
                            {{ $report->reportable->title_en }}
                        </h3>

                        {{-- Description --}}
                        <p class="text-sm text-gray-700 whitespace-pre-line">
                            <a href="{{ route('posttt.show', $report->reportable->slug) }}">
                                {{ $report->reportable->description_en }}
                            </a>
                        </p>

                        {{-- Images --}}
                        @if ($report->reportable->images->count())
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-4">
                                @foreach ($report->reportable->images as $image)
                                    <a href="{{ route('posttt.show', $report->reportable) }}">
                                        <img src="{{$image->image_url}}"
                                            class="rounded-lg border object-cover aspect-square" alt="">
                                    </a>
                                @endforeach
                            </div>
                        @endif

                    </div>
                @elseif ($report->reportable instanceof \App\Models\Comment)
                    <div class="space-y-3">

                        {{-- Comment Owner --}}
                        <div class="flex items-center gap-3">
                            <img src="{{ $report->reportable->user->profile_image_url}}"
                                class="w-12 h-12 rounded-full object-cover border" alt="">

                            <div class="leading-tight">
                                <p class="text-sm font-medium">
                                    {{ $report->reportable->user->name ?? 'User' }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    Comment author
                                </p>
                            </div>
                        </div>

                        {{-- Comment Text --}}
                        <p class="text-sm text-gray-700 whitespace-pre-line">
                            {{ $report->reportable->comment_en }}
                        </p>

                    </div>
                @elseif ($report->reportable instanceof \App\Models\User)
                    {{-- المستخدم --}}
                    <div class="flex items-center gap-4">
                        <a href="{{ route('profile.show', $report->reportable) }}">
                            <img src="{{ $report->reportable->Profile_image_url}}"
                                class="w-12 h-12 rounded-full border">
                        </a>
                        <div>
                            <p class="font-medium">{{ $report->reportable->name }}</p>
                            <p class="font-medium">{{ $report->reportable->username }}</p>
                            <p class="text-sm text-gray-500">{{ $report->reportable->email }}</p>
                        </div>
                    </div>

                @endif
            @else
                <p class="text-sm text-red-500">Content deleted</p>
            @endif

        </div>

        @if ($report->status === 'pending')
            <form method="POST" action="{{ route('reports.reject', $report) }}" class="mt-4 space-y-3">

                @csrf
                @method('PATCH')

                <label class="block text-sm font-medium text-gray-700">
                    Rejection reason
                </label>

                <textarea name="rejection_reason" rows="3" required
                    class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500 text-sm"
                    placeholder="Explain why this report is rejected..."></textarea>

                <div class="flex gap-3">
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition">
                        Reject Report
                    </button>

                    {{-- Resolve remains --}}
                    <form method="POST" action="{{ route('reports.resolve', $report) }}">
                        @csrf
                        @method('PATCH')

                        <button
                            class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-medium hover:bg-green-700 transition">
                            Resolve
                        </button>
                    </form>
                </div>
            </form>
        @endif

        @if ($report->status === 'rejected')
            <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-sm font-medium text-red-800">
                    Rejection Reason
                </p>
                <p class="text-sm text-red-700 mt-1 whitespace-pre-line">
                    {{ $report->rejection_reason }}
                </p>
            </div>
        @endif


        @if ($report->status === 'pending')
            <form method="POST" action="{{ route('reports.action', $report) }}" class="mt-6 space-y-4">

                @csrf
                @method('PATCH')

                <div class="space-y-2">

                    {{-- Delete content --}}
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="delete_content" value="1" class="rounded border-gray-300">
                        Delete reported content
                    </label>

                    {{-- Ban user --}}
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="ban_user" value="1" class="rounded border-gray-300">
                        Ban content owner
                    </label>

                </div>

                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-red-700 text-white text-sm font-medium hover:bg-red-800 transition">
                    Apply Action
                </button>

            </form>
        @endif




        @if ($report->status !== 'pending')
            <p class="text-sm text-gray-500 mt-3">
                This report has been {{ $report->status }}.
            </p>
        @endif




    </div>



</x-app-layout>
