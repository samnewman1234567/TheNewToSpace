{{-- resources/views/errors/500.blade.php --}}
@extends('errors.layout')

@section('title', 'Unexpected Error')

@section('code', '500')

@section('image')
    <svg class="w-32 h-32 mx-auto text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
    </svg>
@endsection

@section('message', 'Something went wrong')

@section('description')
    We're having some trouble loading this page for you. Our technical team has been notified and is looking into it.
    <br>
    <span class="text-sm font-medium text-slate-400 mt-4 block italic">
        Please try refreshing the page in a few moments.
    </span>
@endsection
