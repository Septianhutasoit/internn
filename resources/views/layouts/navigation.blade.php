<nav x-data="{ open: false }" class="fixed w-full z-50 bg-gradient-to-r from-gray-900 to-gray-800 border-b border-orange-500/30 shadow-lg">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo dengan Icon Modern (Sama dengan Halaman Login) -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/30 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-truck-fast text-white text-lg"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xl font-extrabold text-white leading-tight">
                                Fleet<span class="text-orange-500">Master</span>
                            </span>
                            <span class="text-[10px] text-orange-400 tracking-wider -mt-1">Manajemen Armada</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links Desktop -->
                <div class="hidden md:flex md:items-center md:ml-10 space-x-1">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-orange-500/10 text-orange-500' : 'text-gray-300 hover:text-orange-500 hover:bg-gray-700' }}">
                        <i class="fas fa-chart-pie text-orange-500"></i>
                        <span>{{ __('Dashboard') }}</span>
                    </a>

                    <!-- Menu Kendaraan (Hanya Admin) -->
                    @if(auth()->user()->role == 'admin')
                    <a href="{{ route('vehicles.index') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('vehicles.*') ? 'bg-orange-500/10 text-orange-500' : 'text-gray-300 hover:text-orange-500 hover:bg-gray-700' }}">
                        <i class="fas fa-truck text-orange-500"></i>
                        <span>{{ __('Kendaraan') }}</span>
                    </a>
                    @endif

                    <!-- Menu Booking (Semua Bisa Lihat) -->
                    <a href="{{ route('bookings.index') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('bookings.*') ? 'bg-orange-500/10 text-orange-500' : 'text-gray-300 hover:text-orange-500 hover:bg-gray-700' }}">
                        <i class="fas fa-calendar-check text-orange-500"></i>
                        <span>{{ __('Booking') }}</span>
                    </a>

                    <!-- Menu Log (Admin Saja) -->
                    @if(auth()->user()->role == 'admin')
                    <a href="{{ route('logs.index') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('logs.index') ? 'bg-orange-500/10 text-orange-500' : 'text-gray-300 hover:text-orange-500 hover:bg-gray-700' }}">
                        <i class="fas fa-history text-orange-500"></i>
                        <span>{{ __('System Logs') }}</span>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Desktop Right Section -->
            <div class="hidden md:flex md:items-center md:space-x-4">
                <!-- Notification Bell -->
                <button class="relative p-2 text-gray-300 hover:text-orange-500 transition-colors duration-200">
                    <i class="fas fa-bell text-xl"></i>
                    <span class="absolute top-1 right-1 w-4 h-4 bg-orange-500 text-white text-xs rounded-full flex items-center justify-center animate-pulse">3</span>
                </button>

                <!-- Settings Dropdown -->
                <div class="relative" x-data="{ dropdownOpen: false }">
                    <button @click="dropdownOpen = !dropdownOpen"
                        class="flex items-center gap-3 px-3 py-2 rounded-xl bg-gray-700/50 hover:bg-gray-700 border border-gray-600 transition-all duration-200 group">
                        <!-- Avatar with Initial -->
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-orange-500 to-orange-600 flex items-center justify-center text-white font-bold text-sm shadow-lg shadow-orange-500/30">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="text-left">
                            <div class="text-sm font-semibold text-white">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-orange-500">{{ ucfirst(Auth::user()->role) }}</div>
                        </div>
                        <i class="fas fa-chevron-down text-gray-400 text-xs group-hover:text-orange-500 transition-colors ml-2"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="dropdownOpen"
                        @click.away="dropdownOpen = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-64 bg-gray-800 border border-gray-700 rounded-xl shadow-xl z-50">
                        <div class="py-2">
                            <!-- User Info Header -->
                            <div class="px-4 py-3 border-b border-gray-700">
                                <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ Auth::user()->email }}</p>
                            </div>

                            <!-- Profile Link -->
                            <a href="{{ route('profile.edit') }}"
                                class="flex items-center gap-3 px-4 py-2 text-gray-300 hover:text-orange-500 hover:bg-gray-700 transition-colors">
                                <i class="fas fa-user-circle w-5 text-orange-500"></i>
                                <span>{{ __('Profile') }}</span>
                            </a>

                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="w-full flex items-center gap-3 px-4 py-2 text-gray-300 hover:text-red-500 hover:bg-gray-700 transition-colors">
                                    <i class="fas fa-sign-out-alt w-5 text-red-500"></i>
                                    <span>{{ __('Log Out') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hamburger Mobile -->
            <div class="flex items-center md:hidden">
                <button @click="open = ! open" class="p-2 rounded-lg text-gray-300 hover:text-orange-500 hover:bg-gray-700 focus:outline-none transition-all duration-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu Mobile -->
    <div x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="md:hidden bg-gray-800 border-t border-gray-700">

        <div class="px-4 py-3 space-y-1">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 py-3 px-4 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-orange-500/10 text-orange-500' : 'text-gray-300 hover:text-orange-500 hover:bg-gray-700' }} transition-colors">
                <i class="fas fa-chart-pie w-5 text-orange-500"></i>
                <span>{{ __('Dashboard') }}</span>
            </a>

            <!-- Kendaraan (Admin Only) -->
            @if(auth()->user()->role == 'admin')
            <a href="{{ route('vehicles.index') }}"
                class="flex items-center gap-3 py-3 px-4 rounded-lg {{ request()->routeIs('vehicles.*') ? 'bg-orange-500/10 text-orange-500' : 'text-gray-300 hover:text-orange-500 hover:bg-gray-700' }} transition-colors">
                <i class="fas fa-truck w-5 text-orange-500"></i>
                <span>{{ __('Kendaraan') }}</span>
            </a>
            @endif

            <!-- Booking -->
            <a href="{{ route('bookings.index') }}"
                class="flex items-center gap-3 py-3 px-4 rounded-lg {{ request()->routeIs('bookings.*') ? 'bg-orange-500/10 text-orange-500' : 'text-gray-300 hover:text-orange-500 hover:bg-gray-700' }} transition-colors">
                <i class="fas fa-calendar-check w-5 text-orange-500"></i>
                <span>{{ __('Booking') }}</span>
            </a>

            <!-- System Logs (Admin Only) -->
            @if(auth()->user()->role == 'admin')
            <a href="{{ route('logs.index') }}"
                class="flex items-center gap-3 py-3 px-4 rounded-lg {{ request()->routeIs('logs.index') ? 'bg-orange-500/10 text-orange-500' : 'text-gray-300 hover:text-orange-500 hover:bg-gray-700' }} transition-colors">
                <i class="fas fa-history w-5 text-orange-500"></i>
                <span>{{ __('System Logs') }}</span>
            </a>
            @endif
        </div>

        <!-- User Menu Mobile -->
        <div class="border-t border-gray-700 pt-4 pb-3">
            <div class="px-4 flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-r from-orange-500 to-orange-600 flex items-center justify-center text-white font-bold shadow-lg">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <div class="text-sm font-semibold text-white">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-orange-500">{{ ucfirst(Auth::user()->role) }}</div>
                </div>
            </div>

            <div class="space-y-1 px-2">
                <!-- Profile -->
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 py-3 px-4 rounded-lg text-gray-300 hover:text-orange-500 hover:bg-gray-700 transition-colors">
                    <i class="fas fa-user-circle w-5 text-orange-500"></i>
                    <span>{{ __('Profile') }}</span>
                </a>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="w-full flex items-center gap-3 py-3 px-4 rounded-lg text-red-500 hover:text-red-400 hover:bg-gray-700 transition-colors">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>{{ __('Log Out') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- Spacer untuk konten karena navbar fixed -->
<div class="h-16"></div>