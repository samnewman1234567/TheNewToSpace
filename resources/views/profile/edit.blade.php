
<x-app-layout>



     <style>
        .bio-text {
            font-family: 'Noto Color Emoji', 'Segoe UI Emoji', 'Arial', sans-serif;
        }
    </style>

     {{-- 1. العنوان --}}
    @section('title', 'Edit Page - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        <meta name="description" content="Edit your profile in ToSpace.">
        <meta property="og:title" content="Edit Page - ToSpace">
        <meta property="og:image" content="{{ asset('img\posts\ToSpace -Logo.png') }}">
        <meta property="og:type" content="website">
        @push('meta')
        @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>




    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">

                    <form action="{{ route('user.updatePrivacy') }}" method="POST" class="p-4  bg-white shadow rounded">
                        @csrf
                        @method('PATCH')

                        <label class="flex items-center space-x-2">
                            <input type="checkbox" name="is_private" value="1"
                                class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                                {{ auth()->user()->is_private ? 'checked' : '' }}>
                            <span class="text-gray-700">Make account private</span>
                        </label>

                        <button type="submit"
                            class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                            Save
                        </button>
                    </form>



                    {{-- إعداد من يمكنه التعليق --}}
                    <form action="{{ route('user.updateCommentPrivacy') }}" method="POST"
                        class="p-4 bg-white shadow rounded mt-6">
                        @csrf
                        @method('PATCH')

                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Who can comment on your posts?</h3>

                        <div class="space-y-2">



                            <label class="flex items-center space-x-2">
                                <input type="radio" name="comment_privacy" value="everyone"
                                    class="text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                    {{ auth()->user()->comment_privacy === 'everyone' ? 'checked' : '' }}>
                                <span class="text-gray-700">Everyone</span>
                            </label>

                            <label class="flex items-center space-x-2">
                                <input type="radio" name="comment_privacy" value="followers_only"
                                    class="text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                    {{ auth()->user()->comment_privacy === 'followers_only' ? 'checked' : '' }}>
                                <span class="text-gray-700">Followers only</span>
                            </label>

                            <label class="flex items-center space-x-2">
                                <input type="radio" name="comment_privacy" value="nobody"
                                    class="text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                    {{ auth()->user()->comment_privacy === 'nobody' ? 'checked' : '' }}>
                                <span class="text-gray-700">No one</span>
                            </label>

                        </div>

                        <button type="submit"
                            class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                            Save
                        </button>
                    </form>



                    {{-- زر عرض المستخدمين المحظورين --}}

                    <div class="p-4 bg-white shadow rounded mb-6 flex items-center justify-between ">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Blocked Users</h3>
                            <p class="text-sm text-gray-500">View and manage the users you have blocked.</p>
                        </div>

                        <a href="{{ route('blocked.index') }}"
                            class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition flex items-center space-x-2">
                            <i class="fa-solid fa-ban"></i>
                            <span>View Blocked List</span>
                        </a>
                    </div>




                    {{-- Update bio --}}

                    <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg mb-6">
                        <div class="max-w-xl">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                                Update your Bio
                            </h2>

                            <form action="{{ route('profile.update.bio') }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label for="bio"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bio</label>
                                    <textarea name="bio" id="bio"
                                        class="mt-1 block w-full border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100"
                                        rows="3" placeholder="Write something about yourself......">{{ old('bio', auth()->user()->bio) }}</textarea>
                                </div>

                                <button type="submit"
                                    class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                                    Save Bio
                                </button>

                            </form>

                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

























    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>









    <script src="https://twemoji.maxcdn.com/v/latest/twemoji.min.js" crossorigin="anonymous"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            twemoji.parse(document.body);
        });
    </script>



</x-app-layout>
