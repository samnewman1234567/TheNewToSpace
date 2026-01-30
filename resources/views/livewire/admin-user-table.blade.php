<div>

    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 mt-10 px-5 gap-4">
        <h1 class="text-2xl font-bold text-gray-800">
            All Users ({{ $users->total() }})
        </h1>


        {{-- شريط البحث والفلترة المحدث --}}
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto mb-6">

            {{-- 🔍 حقل البحث اللحظي --}}
            <div class="relative w-full sm:w-[22rem]">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name or email..."
                    class="w-full px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 focus:ring-2 focus:ring-purple-500 outline-none" />
                <div wire:loading wire:target="search" class="absolute right-3 top-3">
                    <i class="fa-solid fa-spinner animate-spin text-purple-600"></i>
                </div>
            </div>

            {{-- 🧩 فلتر الدور --}}
            <select wire:model.live="role"
                class="px-4 py-2.5 border border-gray-300 rounded-lg text-gray-700 focus:ring-2 focus:ring-purple-500 outline-none">
                <option value="">All Roles</option>
                <option value="admin">Admin</option>
                <option value="user">User</option>
                <option value="moderator">Moderator</option>
            </select>

            {{-- ⚙️ فلتر الحالة --}}
            <select wire:model.live="status"
                class="px-4 py-2.5 border border-gray-300 rounded-lg text-gray-700 focus:ring-2 focus:ring-purple-500 outline-none">
                <option value="">All Statuses</option>
                <option value="1">Active</option>
                <option value="0">Banned</option>
                <option value="pending">Pending</option>
            </select>
        </div>


        <a href="{{ route('user.create') }}"
            class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
            + Add New User
        </a>
    </div>





    <!-- شبكة المستخدمين -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach ($users as $user)
            <div
                class="bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-md transition duration-200 overflow-hidden">
                <!-- صورة البروفايل -->
                <div class="flex flex-col items-center py-6">
                    <div class="relative">
                        <img src="{{ $user->profile_image_url }}" alt="{{ $user->name }}"
                            class="w-24 h-24 rounded-full object-cover border-4 border-purple-200 mb-3">

                        @if ($user->country)
                            <div
                                class="absolute bottom-4 right-0 border-2 border-white rounded shadow-md overflow-hidden">
                                {{-- نستخدم الدالة الجديدة هنا لتحويل الاسم إلى كود --}}
                                <img src="https://flagcdn.com/w40/{{ $user->country_code_short }}.png"
                                    title="{{ $user->country }}" class="w-8 h-auto block">
                            </div>
                        @endif
                    </div>

                    <div class="text-center">
                        <h2 class="text-lg font-semibold text-gray-800">{{ $user->name }}</h2>
                        <h3 class="text-sm font-medium text-purple-600">@ {{ $user->username }}</h3>

                        <p class="text-xs text-gray-400 mt-1 uppercase tracking-wider font-bold">
                            {{ $user->country }}
                        </p>
                    </div>
                </div>
                <hr class="border-gray-200">

                <!-- إحصائيات -->
                <div class="grid grid-cols-1 sm:grid-cols-3 text-center py-4 text-sm gap-4">
                    <div>
                        <p class="text-gray-500">Posts</p>
                        <p class="font-bold text-purple-600">{{ $user->posts_count ?? 0 }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Followers</p>
                        <p class="font-bold text-purple-600">{{ $user->followers_users_count ?? 0 }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Following</p>
                        <p class="font-bold text-purple-600">{{ $user->following_users_count ?? 0 }}</p>
                    </div>
                </div>

                <hr class="border-gray-200">

                <!-- الأزرار -->
                <div class="flex justify-between items-center p-4">
                    <a href="{{ route('user.show', $user->id) }}"
                        class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                        <i class="fa-solid fa-eye"></i> View
                    </a>
                    <a href="{{ route('user.edit', $user->id) }}"
                        class="text-sm text-yellow-600 hover:text-yellow-800 font-medium">
                        <i class="fa-solid fa-file-pen"></i> Edit
                    </a>
                    <form action="{{ route('user.delete', $user->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this user?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">
                            <i class="fa-solid fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <!-- روابط الصفحات -->
    <div class="mt-8">
        {{ $users->links() }}
    </div>

</div>
