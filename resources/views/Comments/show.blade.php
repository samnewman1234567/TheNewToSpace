<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="\img\users\ToSpace Logo.png">
    <title>ToSpace</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</head>

<body>

</body>

</html>


<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight text-center">
            {{ __('Comment Details') }}
        </h2>
    </x-slot>



    <div class="p-8 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-200">

            <!-- رأس الصفحة -->
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-2xl font-bold text-gray-800">Comment details</h2>
                <a href="{{ route('comments.index') }}"
                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-full font-semibold transition">
                    Back to comment pages
                </a>
            </div>

            <!-- تفاصيل التعليق -->
            <div class="p-6 space-y-6">

                <!-- المستخدم -->
                <div class="flex items-center space-x-4 rtl:space-x-reverse">
                    <a href="{{ route('profile.show', $comment->user) }}">

                        <img src="{{ $comment->user->profile_image_url ?  asset('storage/avatars/' . $comment->user->profile_image) : asset('storage/avatars/Default_pfp.svg.png') }}"
                            alt="User Image"
                            class="w-16 h-16 rounded-full object-cover border border-gray-300 shadow-sm">
                    </a>
                    <div>
                        <a href="{{ route('profile.show', $comment->user) }}">

                            <h3 class="text-lg font-semibold text-gray-800">{{ $comment->user->name }}</h3>
                        </a>
                        <p class="text-sm text-gray-500">ID: {{ $comment->user->id }}</p>
                        <p class="text-sm text-gray-500">ID: {{ $comment->user->username }}</p>
                    </div>
                </div>

                <!-- التعليق -->
                <div class="bg-gray-50 border rounded-xl p-4">
                    <p class="text-gray-700 mb-2">
                        <span class="font-semibold text-green-600">Comment (EN):</span>
                        {{ $comment->comment_en ?? '—' }}
                    </p>
                   
                </div>

                <!-- المنشور -->
                <div class="text-lg text-gray-600 mb-3">
                    <i class="fa-solid text-lg fa-address-card"></i> <strong>Post:</strong>
                    <a href="{{ route('posttt.show', $comment->post) }}"
                        class="hover:underline hover:text-black font-semibold">

                        {{ $comment->post->title_en ?? '—' }}
                    </a>
                </div>

                <!-- معلومات إضافية -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700">
                    <p><span class="font-semibold text-green-600">ID:</span> {{ $comment->id }}</p>
                    <p><span class="font-semibold text-green-600">Post ID:</span> {{ $comment->post_id }}</p>
                    <p><span class="font-semibold text-green-600">Status:</span> {{ ucfirst($comment->status) }}</p>
                    <p><span class="font-semibold text-green-600">Created at:</span>
                        {{ $comment->created_at->format('Y-m-d H:i') }}</p>
                    <p><span class="font-semibold text-green-600">Updated at:</span>
                        {{ $comment->updated_at->format('Y-m-d H:i') }}</p>
                    <p><span class="font-semibold text-green-600">Likes:</span> {{ $comment->likes->count() }}</p>
                </div>











                <!-- الردود -->
                @if ($comment->replies->count() > 0)
                    <div class="mt-10">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Replies to this comment</h3>
                        <div class="space-y-4 overflow-auto">
                            @foreach ($comment->replies as $reply)
                                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 shadow-sm">
                                    <div class="flex items-center space-x-3 rtl:space-x-reverse mb-2">
                                        <a href="{{ route('profile.show', $reply->user->id) }}">
                                            <img src="{{ $reply->user->profile_image_url ?? asset('img/users/Default_pfp.svg.png') }}"
                                                class="w-10 h-10 rounded-full border object-cover" alt="User">
                                        </a>
                                        <div>
                                            <a href="{{ route('profile.show', $reply->user) }}">

                                                <p class="font-semibold text-gray-800">
                                                    {{ $reply->user->name }}</p>
                                            </a>
                                            <p class="text-xs text-gray-500">
                                                {{ $reply->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>
                                    <p class="text-gray-700">
                                        {{ $reply->comment_ar ?? $reply->comment_en }}</p>

                                    <!-- ردود متداخلة إن وجدت -->
                                    @if ($reply->replies->count() > 0)
                                        <div class="ml-8 mt-3 border-l-4 border-green-200 pl-3 space-y-2">
                                            @foreach ($reply->replies as $nested)
                                                <div class="bg-white border border-gray-100 rounded-lg p-3 shadow-sm">
                                                    <p class="text-sm font-semibold text-gray-800">
                                                        {{ $nested->user->name }}</p>
                                                    <p class="text-gray-700">
                                                        {{ $nested->comment_ar ?? $nested->comment_en }}
                                                    </p>
                                                    <p class="text-xs text-gray-500">
                                                        {{ $nested->created_at->diffForHumans() }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>









</x-app-layout>
