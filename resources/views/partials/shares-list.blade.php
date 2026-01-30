@php
    $authUser = auth()->user();

    // فلترة المشاركات لإخفاء أي مستخدم محظور أو حاجب
    $filteredShares = $shares->reject(function ($share) use ($authUser) {
        $user = $share->user;
        return $authUser && ($authUser->hasBlocked($user->id) || $user->hasBlocked($authUser->id));
    });
    
@endphp

<ul class="space-y-3">
    @forelse ($filteredShares as $share)
        <li class="flex items-center space-x-3">
            <a href="{{ route('profile.show', $share->user) }}">
                <img src="{{$share->user->profile_image_url }}" alt="{{ $share->user->name }}"
                    class="w-8 h-8 rounded-full object-cover border">
            </a>
            <a href="{{ route('profile.show', $share->user) }}" class="text-blue-500 hover:underline">
                {{ $share->user->name }}
            </a>
        </li>
    @empty
        <li class="text-gray-500">No users found</li>
    @endforelse
</ul>
