{{-- resources/views/followers/partials/list.blade.php --}}
<li class="flex items-center space-x-3 p-2 hover:bg-gray-100 rounded">
    <a href="{{ route('profile.show', $follower->username) }}">
        <img src="{{ $follower->profile_image_url }}" class="w-16 h-16 rounded-full object-cover">
    </a>
    <a href="{{ route('profile.show', $follower->username) }}" class="font-medium text-gray-800">
        {{ $follower->name }}
    </a>
</li>

