{{-- resources/views/errors/404.blade.php --}}
@extends('errors.layout')

@section('title', 'Page Not Found')

@section('code', '404')

@section('image')
    <svg class="w-32 h-32 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
@endsection

@section('message', "This page doesn't exist")

@section('description')
    The link you followed might be broken, or the page may have been removed. Maybe try searching for something else?
@endsection
