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
            {{ __('Create Comment') }}
        </h2>
    </x-slot>


    <div class="flex justify-center items-center min-h-screen mt-10 px-4">
        <form action="{{ route('comment.store.D') }}" method="POST"
            class="w-full max-w-2xl bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-8 space-y-8 transition-all duration-300">
            @csrf

            <h2 class="text-2xl font-bold text-gray-800 dark:text-white text-center mb-6">
                📝 Create new comment
            </h2>

            <!-- المستخدم -->
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">User</label>
                <select name="user_id"
                    class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Choose user --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="text-red-600 mt-2 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- المنشور -->
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Post</label>
                <select name="post_id"
                    class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Choose post --</option>
                    @foreach ($posts as $post)
                        <option value="{{ $post->id }}">{{ $post->title_en }}</option>
                    @endforeach
                </select>
                @error('post_id')
                    <p class="text-red-600 mt-2 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- التعليق بالإنجليزية -->
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Comment (English)</label>
                <textarea name="comment_en" rows="3"
                    class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400"></textarea>
                @error('comment_en')
                    <p class="text-red-600 mt-2 text-sm">{{ $message }}</p>
                @enderror
            </div>

           

            <!-- الحالة -->
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Status</label>
                <select name="status"
                    class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400">
                    <option value="1">Active ✅</option>
                    <option value="0">Blocked 🚫</option>
                </select>
            </div>

            <!-- زر الإنشاء -->
            <div class="text-center pt-4">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold px-8 py-3 rounded-lg shadow-lg transition-transform transform hover:scale-105">
                     Create Comment
                </button>
            </div>
        </form>
    </div>




</x-app-layout>
