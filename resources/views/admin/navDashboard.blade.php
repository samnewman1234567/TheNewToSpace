 <div class="flex flex-wrap justify-center gap-4 my-8">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-2 bg-green-500 text-white font-semibold px-6 py-3 rounded-xl shadow-md hover:bg-green-600 transition-all duration-200">
            <i class="fa-solid fa-chart-line"></i>
            <span>Dashboard</span>
        </a>

        <!-- Users -->
        <a href="{{ route('dashboard.users') }}"
            class="flex items-center gap-2 bg-blue-500 text-white font-semibold px-6 py-3 rounded-xl shadow-md hover:bg-blue-600 transition-all duration-200">
            <i class="fa-solid fa-users"></i>
            <span>Users</span>
        </a>

        <!-- Posts -->
        <a href="{{ route('posts.index') }}"
            class="flex items-center gap-2 bg-emerald-500 text-white font-semibold px-6 py-3 rounded-xl shadow-md hover:bg-emerald-600 transition-all duration-200">
            <i class="fa-solid fa-pen-to-square"></i>
            <span>Posts</span>
        </a>

        <!-- Comments -->
        <a href="{{ route('comments.index') }}"
            class="flex items-center gap-2 bg-yellow-500 text-white font-semibold px-6 py-3 rounded-xl shadow-md hover:bg-yellow-600 transition-all duration-200">
            <i class="fa-solid fa-comments"></i>
            <span>Comments</span>
        </a>


        <!-- Settings -->
        <a href="{{ route('admin.settings.index') }}"
            class="flex items-center gap-2 bg-gray-600 text-white font-semibold px-6 py-3 rounded-xl shadow-md hover:bg-gray-700 transition-all duration-200">
            <i class="fa-solid fa-gear"></i>
            <span>Settings</span>
        </a>

        <!-- Feedback -->
        <a href="{{ route('dashboard.feedback') }}"
            class="flex items-center gap-2 bg-orange-500 text-white font-semibold px-6 py-3 rounded-xl shadow-md hover:bg-orange-700 transition-all duration-200">
            <i class="fa-solid fa-message"></i>
            <span>Feedbacks</span>
        </a>

        <!-- Reports -->
        <a href="{{ route('reports.index') }}"
            class="flex items-center gap-2 bg-red-500 text-white font-semibold px-6 py-3 rounded-xl shadow-md hover:bg-orange-700 transition-all duration-200">
            <i class="fa-solid fa-message"></i>
            <span>Reports</span>
        </a>

    </div>
