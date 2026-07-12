<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <i class="fas fa-book-reader text-2xl text-blue-600 mr-2"></i>
                        <span class="text-xl font-bold text-gray-800 dark:text-gray-200">Online Bookstore</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex items-center">
                    <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" class="flex items-center">
                        <i class="fas fa-home mr-2"></i>{{ __('Home') }}
                    </x-nav-link>
                    <x-nav-link href="{{ route('books.index') }}" :active="request()->routeIs('books.index')" class="flex items-center">
                        <i class="fas fa-book mr-2"></i>{{ __('Books') }}
                    </x-nav-link>
                    
                    <!-- Admin Dashboard Link (only for admins) -->
                    @auth
                        @if(auth()->user()->isAdmin())
                            <x-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')" class="flex items-center">
                                <i class="fas fa-tachometer-alt mr-2"></i>{{ __('Admin Dashboard') }}
                            </x-nav-link>
                            <!-- Orders Link for Admin -->
                            <x-nav-link href="{{ route('admin.orders.index') }}" :active="request()->routeIs('admin.orders.*')" class="flex items-center">
                                <i class="fas fa-shopping-bag mr-2"></i>{{ __('Orders') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right Side Of Navbar -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Cart Icon (for all authenticated non-admin users) -->
                @auth
                    @if(!auth()->user()->isAdmin())
                        <div class="mr-4">
                            <a href="{{ route('cart.index') }}" class="relative flex items-center text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 transition-colors duration-200">
                                <i class="fas fa-shopping-cart text-xl"></i>
                                @php
                                    $cartCount = auth()->user()->carts()->count();
                                @endphp
                                @if($cartCount > 0)
                                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        </div>
                    @endif
                @endauth

                @auth
                    <!-- Settings Dropdown -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                <div class="flex items-center">
                                    <i class="fas fa-user-circle mr-2"></i>
                                    <div>{{ Auth::user()->name }}</div>
                                    <i class="fas fa-chevron-down ml-2"></i>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <!-- Admin Dashboard in Dropdown (only for admins) -->
                            @if(auth()->user()->isAdmin())
                                <x-dropdown-link href="{{ route('admin.dashboard') }}" class="flex items-center">
                                    <i class="fas fa-tachometer-alt mr-2"></i>{{ __('Admin Dashboard') }}
                                </x-dropdown-link>
                                <x-dropdown-link href="{{ route('admin.orders.index') }}" class="flex items-center">
                                    <i class="fas fa-shopping-bag mr-2"></i>{{ __('Orders') }}
                                </x-dropdown-link>
                                <div class="border-t border-gray-200 dark:border-gray-600 my-1"></div>
                            @else
                                <!-- Cart Link in Dropdown for non-admin users -->
                                <x-dropdown-link href="{{ route('cart.index') }}" class="flex items-center">
                                    <i class="fas fa-shopping-cart mr-2"></i>{{ __('My Cart') }}
                                    @php
                                        $cartCount = auth()->user()->carts()->count();
                                    @endphp
                                    @if($cartCount > 0)
                                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                            {{ $cartCount }}
                                        </span>
                                    @endif
                                </x-dropdown-link>
                                <div class="border-t border-gray-200 dark:border-gray-600 my-1"></div>
                            @endif
                            
                            <x-dropdown-link href="{{ route('profile.edit') }}" class="flex items-center">
                                <i class="fas fa-user-edit mr-2"></i>{{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link href="{{ route('logout') }}" 
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();"
                                        class="flex items-center">
                                    <i class="fas fa-sign-out-alt mr-2"></i>{{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <!-- Login and Register Links -->
                    <div class="flex space-x-4">
                        <x-nav-link href="{{ route('login') }}" class="flex items-center">
                            <i class="fas fa-sign-in-alt mr-2"></i>{{ __('Login') }}
                        </x-nav-link>
                        <x-nav-link href="{{ route('register') }}" class="flex items-center">
                            <i class="fas fa-user-plus mr-2"></i>{{ __('Register') }}
                        </x-nav-link>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div class="sm:hidden" x-show="open" x-transition>
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" class="flex items-center">
                <i class="fas fa-home mr-3"></i>{{ __('Home') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link href="{{ route('books.index') }}" :active="request()->routeIs('books.index')" class="flex items-center">
                <i class="fas fa-book mr-3"></i>{{ __('Books') }}
            </x-responsive-nav-link>
            
            <!-- Admin Dashboard Mobile Link (only for admins) -->
            @auth
                @if(auth()->user()->isAdmin())
                    <x-responsive-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')" class="flex items-center">
                        <i class="fas fa-tachometer-alt mr-3"></i>{{ __('Admin Dashboard') }}
                    </x-responsive-nav-link>
                    <!-- Orders Mobile Link for Admin -->
                    <x-responsive-nav-link href="{{ route('admin.orders.index') }}" :active="request()->routeIs('admin.orders.*')" class="flex items-center">
                        <i class="fas fa-shopping-bag mr-3"></i>{{ __('Orders') }}
                    </x-responsive-nav-link>
                @endif
            @endauth

            <!-- Cart Mobile Link (for non-admin users) -->
            @auth
                @if(!auth()->user()->isAdmin())
                    <x-responsive-nav-link href="{{ route('cart.index') }}" :active="request()->routeIs('cart.index')" class="flex items-center">
                        <i class="fas fa-shopping-cart mr-3"></i>{{ __('My Cart') }}
                        @php
                            $cartCount = auth()->user()->carts()->count();
                        @endphp
                        @if($cartCount > 0)
                            <span class="ml-auto bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        @auth
            <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800 dark:text-gray-200 flex items-center">
                        <i class="fas fa-user-circle mr-3"></i>{{ Auth::user()->name }}
                    </div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <!-- Admin Dashboard in Mobile Menu (only for admins) -->
                    @if(auth()->user()->isAdmin())
                        <x-responsive-nav-link href="{{ route('admin.dashboard') }}" class="flex items-center">
                            <i class="fas fa-tachometer-alt mr-3"></i>{{ __('Admin Dashboard') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link href="{{ route('admin.orders.index') }}" class="flex items-center">
                            <i class="fas fa-shopping-bag mr-3"></i>{{ __('Orders') }}
                        </x-responsive-nav-link>
                    @endif
                    
                    <x-responsive-nav-link href="{{ route('profile.edit') }}" class="flex items-center">
                        <i class="fas fa-user-edit mr-3"></i>{{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();"
                                class="flex items-center">
                            <i class="fas fa-sign-out-alt mr-3"></i>{{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <!-- Guest Mobile Menu -->
            <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link href="{{ route('login') }}" class="flex items-center">
                        <i class="fas fa-sign-in-alt mr-3"></i>{{ __('Login') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link href="{{ route('register') }}" class="flex items-center">
                        <i class="fas fa-user-plus mr-3"></i>{{ __('Register') }}
                    </x-responsive-nav-link>
                </div>
            </div>
        @endauth
    </div>
</nav>