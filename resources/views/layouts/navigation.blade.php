<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                @auth
                    @if (!auth() && auth()->user()->role === 'admin')
                        <!-- Navigation Links -->
                        <div class="hidden text-center space-x-8 sm:-my-px sm:ml-10 sm:flex">

                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                                <i class="fa-solid fa-house"></i> Home
                            </x-nav-link>


                            <x-nav-link :href="route('profile.show', Auth::user())" :active="request()->routeIs('profile.show')">
                                <i class="fa-solid fa-circle-user"></i> Profile
                            </x-nav-link>


                            <x-nav-link :href="route('posts.saved', Auth::user())" :active="request()->routeIs('posts.saved')">
                                <i class="fa-solid fa-bookmark"></i> Saved
                            </x-nav-link>


                            <x-nav-link :href="route('shares')" :active="request()->routeIs('shares')">
                                <i class="fa-solid fa-share"></i> Shares
                            </x-nav-link>


                            <x-nav-link :href="route('test')" :active="request()->routeIs('test')">
                                <i class="fa-solid fa-clock"></i> Stories
                            </x-nav-link>


                            <x-nav-link :href="route('go.home')" :active="request()->routeIs('go.home')">
                                <i class="fa-solid fa-users"></i> Users suggestions
                            </x-nav-link>
                        </div>
                    @endif
                @endauth
            </div>


            {{-- fontasome --}}
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
                integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
                crossorigin="anonymous" referrerpolicy="no-referrer" />



            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">




                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        @auth

                            <button
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                <i class="fa-solid fa-user"></i>
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ml-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>

                        @endauth
                    </x-slot>

                    @auth
                        <x-slot name="content">

                            <x-dropdown-link :href="route('profile.edit')">
                                <i class="fa-solid fa-user-pen"></i> {{ __('Edit profile') }}
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('welcome')">
                                <i class="fa-solid fa-house"></i> {{ __('Home') }}
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('profile.show', Auth::user())">
                                <i class="fa-solid fa-user"></i> {{ __('Profile') }}
                            </x-dropdown-link>


                            <x-dropdown-link :href="route('shares')">
                                <i class="fa-solid fa-share"></i> {{ __('Shares') }}
                            </x-dropdown-link>


                            <x-dropdown-link :href="route('nova.assistant')">
                                <i class="fa-solid fa-n"></i> {{ __('Nova') }}
                            </x-dropdown-link>


                            <x-dropdown-link :href="route('posts.saved', Auth::user())">
                                <i class="fa-solid fa-bookmark"></i> {{ __('Saved') }}
                            </x-dropdown-link>


                            <x-dropdown-link :href="route('go.home')">
                                <i class="fa-solid fa-users"></i> {{ __('Users') }}
                            </x-dropdown-link>



                            <x-dropdown-link :href="route('follow.requests.index', auth()->user())">
                                <i class="fa-solid fa-bell"></i> {{ __('Notifications') }}
                            </x-dropdown-link>


                            <x-dropdown-link :href="route('profile.edit')">
                                <i class="fa-solid fa-bars"></i> {{ __('Settings and Privacy') }}
                            </x-dropdown-link>


                            <x-dropdown-link :href="route('about')">
                                <i class="fa-solid fa-circle-question"></i> {{ __('About & Policies') }}
                            </x-dropdown-link>

                            @if (Auth::user()->role == 'admin')
                                <x-dropdown-link :href="route('dashboard')">
                                    <i class="fa-solid fa-chart-line"></i> {{ __('Dashboard') }}
                                </x-dropdown-link>
                            @endif



                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                    <i class="fa-solid fa-arrow-left"></i> {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>

                    @endauth
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden transition-all duration-150 sm:hidden">

        @if (auth()->user() == 'admin')
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            </div>
        @endif

        @auth
            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-gray-200 overflow-auto dark:border-gray-600">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.show', ['user' => Auth::user()->username])">
                        <i class="fa-solid fa-circle-user"></i> {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('shares')">
                        <i class="fa-solid fa-share"></i> {{ __('Shares') }}
                    </x-responsive-nav-link>


                    <x-responsive-nav-link :href="route('nova.assistant')">
                        <i class="fa-solid fa-n"></i> {{ __('Nova') }}
                    </x-responsive-nav-link>


                    <x-responsive-nav-link :href="route('welcome')">
                        <i class="fa-solid fa-house"></i> {{ __('Home') }}
                    </x-responsive-nav-link>


                    <x-responsive-nav-link :href="route('go.home')">
                        <i class="fa-solid fa-users"></i> {{ __('Users') }}
                    </x-responsive-nav-link>


                    <x-responsive-nav-link :href="route('posts.saved', Auth::user())">
                        <i class="fa-solid fa-bookmark"></i> {{ __('Saves') }}
                    </x-responsive-nav-link>


                    <x-responsive-nav-link :href="route('follow.requests.index', auth()->user())">
                        <i class="fa-solid fa-bell"></i> {{ __('Notifications') }}
                    </x-responsive-nav-link>


                    <x-responsive-nav-link :href="route('profile.edit')">
                        <i class="fa-solid fa-bars"></i> {{ __('Settings and Privacy') }}
                    </x-responsive-nav-link>


                    <x-responsive-nav-link :href="route('about')">
                        <i class="fa-solid fa-circle-question"></i> {{ __('About and Polices') }}
                    </x-responsive-nav-link>


                    @if (Auth::user()->role == 'admin')
                        <x-responsive-nav-link :href="route('dashboard')">
                            <i class="fa-solid fa-chart-line"></i> {{ __('Dashboard') }}
                        </x-responsive-nav-link>
                    @endif



                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Login</a>

        @endauth
    </div>
</nav>
