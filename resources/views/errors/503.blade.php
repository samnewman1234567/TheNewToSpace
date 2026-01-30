{{-- resources/views/errors/503.blade.php --}}
@extends('errors.layout')

@section('title', 'Service Temporarily Down')

@section('code', '503')

@section('image')
    <svg class="w-32 h-32 mx-auto text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
    </svg>
@endsection

@section('message', "We're over capacity")

@section('description')
    Our servers are taking a quick breather. We’re working hard to get everyone back to their feeds.
    <span class="block mt-4 text-sm font-mono bg-slate-50 p-2 rounded">
        @if ($exception->getMessage())
            Status: {{ $exception->getMessage() }}
        @else
            Status: Hang tight, we'll be back in a sec!
        @endif
    </span>
@endsection
