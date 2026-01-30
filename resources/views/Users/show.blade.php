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
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight text-center">
            {{ __('User Details') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-50 flex justify-center items-start py-10 px-4">
        <div class="w-full max-w-3xl space-y-6">

            <!-- User Card -->
            <div class="bg-white shadow-lg rounded-2xl p-6 flex flex-col md:flex-row items-center gap-6">
                <!-- Profile Image -->
                <div class="flex-shrink-0">
                    <img src="{{ $user->profile_image_url }}" alt="{{ $user->name }}"
                        class="w-32 h-32 object-cover rounded-full border-4 border-green-400 shadow-sm">
                </div>

                <!-- User Info -->
                <div class="flex-1 space-y-3">
                    <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                    <h2 class="text-2xl font-semibold text-gray-700">{{ $user->username }}</h2>
                    <p class="text-gray-600"><span class="font-semibold">ID:</span> {{ $user->id }}</p>
                    <p class="text-gray-600"><span class="font-semibold">Email:</span> {{ $user->email }}</p>
                    <p class="text-gray-600"><span class="font-semibold">Phone:</span> {{ $user->phone }}</p>
                    <p class="text-gray-600"><span class="font-semibold">Status:</span>
                        @if ($user->status)
                            Active
                        @else
                            Blocked
                        @endif
                    </p>
                    <p class="text-gray-600"><span class="font-semibold">Role:</span> {{ ucfirst($user->role) }}</p>

                    <!-- Optional Stats -->
                    <div class="flex flex-wrap gap-4 mt-2">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                            Posts: {{ $user->posts_count ?? 0 }}
                        </span>
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                            Comments: {{ $user->comments_count ?? 0 }}
                        </span>
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">
                            Followers: {{ $user->followers_users_count ?? 0 }}
                        </span>
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                            Following: {{ $user->following_users_count ?? 0 }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-center gap-4">
                <a href="{{ route('dashboard.users') }}"
                    class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-semibold shadow transition">
                   <i class="fa-solid fa-arrow-left"></i> Back to Users page
                </a>
                <a href="{{ route('user.edit', $user->id) }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold shadow transition">
                   <i class="fa-solid fa-file-pen"></i> Edit User
                </a>

                <a href="{{ route('profile.show', $user) }}"
                    class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg font-semibold shadow transition">
                   <i class="fa-solid fa-circle-user"></i> Profile
                </a>
            </div>

        </div>
    </div>


</x-app-layout>
