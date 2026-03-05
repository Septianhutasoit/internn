<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-white bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-3 rounded-xl shadow-lg inline-block">
                    <i class="fas fa-user-circle mr-2"></i>{{ __('Profile') }}
                </h2>
                <p class="text-sm text-gray-500 mt-2">Kelola informasi profil dan pengaturan akun Anda</p>
            </div>

            <!-- Breadcrumb Navigation -->
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-orange-500 transition-colors">
                            <i class="fas fa-home mr-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                            <span class="ml-1 text-sm font-medium text-gray-700 md:ml-2">Profile</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Profile Header Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden mb-6">
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-white shadow-lg">
                            <i class="fas fa-user-circle text-3xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-white">{{ Auth::user()->name }}</h3>
                            <p class="text-orange-100 text-sm flex items-center gap-2 mt-1">
                                <i class="fas fa-envelope"></i>
                                {{ Auth::user()->email }}
                            </p>
                        </div>
                        <div class="hidden md:block">
                            <span class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white text-sm font-semibold rounded-lg">
                                <i class="fas fa-shield-alt mr-2"></i>
                                {{ ucfirst(Auth::user()->role) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Sidebar Navigation -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden sticky top-24">
                        <div class="p-4 bg-gradient-to-r from-orange-50 to-amber-50 border-b border-orange-100">
                            <h4 class="font-semibold text-gray-700 flex items-center gap-2">
                                <i class="fas fa-cog text-orange-500"></i>
                                Pengaturan Profile
                            </h4>
                        </div>

                        <div class="p-4 space-y-2">
                            <a href="#profile-info"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-all duration-200 group"
                                onclick="scrollToSection('profile-info')">
                                <div class="w-8 h-8 rounded-lg bg-orange-100 group-hover:bg-orange-200 flex items-center justify-center text-orange-600 transition-colors">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <span class="text-sm font-medium">Informasi Profil</span>
                                    <p class="text-xs text-gray-500">Nama, email, dan verifikasi</p>
                                </div>
                            </a>

                            <a href="#password"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-all duration-200 group"
                                onclick="scrollToSection('password')">
                                <div class="w-8 h-8 rounded-lg bg-orange-100 group-hover:bg-orange-200 flex items-center justify-center text-orange-600 transition-colors">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <div>
                                    <span class="text-sm font-medium">Keamanan</span>
                                    <p class="text-xs text-gray-500">Update password</p>
                                </div>
                            </a>

                            <a href="#delete"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-red-50 hover:text-red-600 transition-all duration-200 group"
                                onclick="scrollToSection('delete')">
                                <div class="w-8 h-8 rounded-lg bg-red-100 group-hover:bg-red-200 flex items-center justify-center text-red-600 transition-colors">
                                    <i class="fas fa-trash"></i>
                                </div>
                                <div>
                                    <span class="text-sm font-medium">Hapus Akun</span>
                                    <p class="text-xs text-gray-500">Tindakan berbahaya</p>
                                </div>
                            </a>
                        </div>

                        <!-- User Stats -->
                        <div class="p-4 border-t border-gray-100 bg-gray-50">
                            <div class="grid grid-cols-2 gap-3">
                                <div class="text-center">
                                    <p class="text-xs text-gray-500">Bergabung</p>
                                    <p class="text-sm font-semibold text-gray-700">{{ Auth::user()->created_at->format('M Y') }}</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-xs text-gray-500">Terakhir Login</p>
                                    <p class="text-sm font-semibold text-gray-700">{{ Auth::user()->last_login_at ? Auth::user()->last_login_at->diffForHumans() : 'Baru' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Area -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Profile Information Section -->
                    <div id="profile-info" class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden scroll-mt-24">
                        <div class="bg-gradient-to-r from-orange-50 to-amber-50 px-6 py-4 border-b border-orange-100">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-user-circle text-orange-500"></i>
                                Informasi Profil
                            </h3>
                        </div>
                        <div class="p-6">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <!-- Password Section -->
                    <div id="password" class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden scroll-mt-24">
                        <div class="bg-gradient-to-r from-orange-50 to-amber-50 px-6 py-4 border-b border-orange-100">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-lock text-orange-500"></i>
                                Update Password
                            </h3>
                        </div>
                        <div class="p-6">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    <!-- Delete Account Section -->
                    <div id="delete" class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden scroll-mt-24">
                        <div class="bg-gradient-to-r from-red-50 to-orange-50 px-6 py-4 border-b border-red-100">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-exclamation-triangle text-red-500"></i>
                                Hapus Akun
                            </h3>
                        </div>
                        <div class="p-6">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for Smooth Scroll -->
    <script>
        function scrollToSection(sectionId) {
            const element = document.getElementById(sectionId);
            if (element) {
                element.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }

        // Highlight active section in sidebar
        window.addEventListener('scroll', function() {
            const sections = ['profile-info', 'password', 'delete'];
            const scrollPosition = window.scrollY + 200;

            sections.forEach(section => {
                const element = document.getElementById(section);
                if (element) {
                    const top = element.offsetTop;
                    const bottom = top + element.offsetHeight;

                    if (scrollPosition >= top && scrollPosition < bottom) {
                        // Remove active class from all
                        document.querySelectorAll('[onclick^="scrollToSection"]').forEach(link => {
                            link.classList.remove('bg-orange-50', 'text-orange-600');
                            link.classList.add('text-gray-700');
                        });

                        // Add active class to current
                        const activeLink = document.querySelector(`[onclick="scrollToSection('${section}')"]`);
                        if (activeLink) {
                            activeLink.classList.add('bg-orange-50', 'text-orange-600');
                            activeLink.classList.remove('text-gray-700');
                        }
                    }
                }
            });
        });
    </script>

    <!-- Custom Styles -->
    <style>
        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }

        /* Scroll margin for fixed header */
        .scroll-mt-24 {
            scroll-margin-top: 100px;
        }

        /* Active sidebar link */
        .sidebar-link-active {
            @apply bg-orange-50 text-orange-600;
        }

        /* Transitions */
        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 200ms;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #f97316, #fb923c);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, #ea580c, #f97316);
        }
    </style>
</x-app-layout>