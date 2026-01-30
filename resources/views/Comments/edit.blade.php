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
            {{ __('Edit Comment') }}
        </h2>
    </x-slot>


    <div class="flex justify-center items-center min-h-screen mt-10 px-4">
        <form action="{{ route('comment.update.D', $comment->id) }}" method="POST"
            class="w-full max-w-2xl bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-8 space-y-8 transition-all duration-300">
            @csrf
            @method('PUT')

            <h2 class="text-2xl font-bold text-gray-800 dark:text-white text-center mb-6">
                ✏️ Update comment
            </h2>

            <!-- حقول خفية -->
            <input type="hidden" name="user_id" value="{{ $comment->user_id }}">
            <input type="hidden" name="post_id" value="{{ $comment->post_id }}">

            <!-- باقي الحقول كما هي -->
            <!-- Comment ID -->
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Comment ID</label>
                <input type="text" value="{{ $comment->id }}" readonly
                    class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-gray-700 dark:text-gray-200 cursor-not-allowed">
            </div>

            <!-- User -->
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">User</label>
                <div
                    class="flex items-center gap-3 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg p-3">
                    <a href="{{ route('profile.show', $comment->user->id) }}">
                        <img src="{{ $comment->user->profile_image ? asset('storage/avatars/' . $comment->user->profile_image) : asset('storage/avatars/Default_pfp.svg.png') }}"
                            class="w-10 h-10 rounded-full object-cover">
                    </a>
                    <span class="text-blue-600 font-semibold">
                        <a href="{{ route('profile.show', $comment->user->id) }}">
                            {{ $comment->user->name ?? 'Unknown User' }}
                        </a>
                    </span>
                </div>
            </div>

            <!-- Post -->
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Post</label>
                <div class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg p-4">
                    <span class="text-blue-600 font-semibold block mb-2">
                        <a href="{{ route('posttt.show', $comment->post->id) }}">
                            {{ $comment->post->title_en ?? 'No title' }}
                        </a>
                    </span>
                </div>
            </div>

            <!-- Comment EN -->
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Comment (English)</label>
                <textarea name="comment_en" rows="3"
                    class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400">{{ $comment->comment_en }}</textarea>
                @error('comment_en')
                    <p class="text-red-600 mt-2 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- الحالة -->
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Status</label>
                <select name="status"
                    class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400">
                    <option value="1" {{ $comment->status == 1 ? 'selected' : '' }}>Active ✅</option>
                    <option value="0" {{ $comment->status == 0 ? 'selected' : '' }}>Blocked 🚫</option>
                </select>
            </div>

            <!-- زر التحديث -->
            <div class="text-center pt-4">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold px-8 py-3 rounded-lg shadow-lg transition-transform transform hover:scale-105">
                    💾 Update Comment
                </button>
            </div>
        </form>

    </div>




</x-app-layout>
