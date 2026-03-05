<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FleetMaster Mining - Sistem Manajemen Armada Pertambangan Terintegrasi">
    <title>FleetMaster Mining | Manajemen Armada Pertambangan</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Styles -->
    <style>
        /* Mining Theme Colors */
        :root {
            --primary: #d97706;
            --primary-dark: #b45309;
            --secondary: #4b5563;
            --accent: #fbbf24;
            --mining-bg: #1c1917;
            --mining-surface: #292524;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #fafaf9;
            color: #1c1917;
        }

        /* Mining Pattern Background */
        .mining-pattern {
            background-color: #1c1917;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0 L60 30 L30 60 L0 30 Z' fill='%23374151' fill-opacity='0.1'/%3E%3C/svg%3E");
        }

        /* Gradient Text */
        .text-mining-gradient {
            background: linear-gradient(135deg, #d97706, #fbbf24, #d97706);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% 200%;
            animation: gradient 5s ease infinite;
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Glass Card */
        .mining-glass {
            background: rgba(41, 37, 36, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(217, 119, 6, 0.2);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #292524;
        }

        ::-webkit-scrollbar-thumb {
            background: #d97706;
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #b45309;
        }

        /* Section Offset */
        section[id] {
            scroll-margin-top: 80px;
        }

        /* Hero Overlay */
        .hero-overlay {
            background: linear-gradient(135deg, rgba(28, 25, 23, 0.95), rgba(28, 25, 23, 0.8));
        }

        /* Stat Cards */
        .stat-card {
            background: linear-gradient(145deg, #292524, #1c1917);
            border: 1px solid rgba(217, 119, 6, 0.2);
            transition: all 0.4s ease;
        }

        .stat-card:hover {
            border-color: #d97706;
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(217, 119, 6, 0.2);
        }

        /* Equipment Cards */
        .equipment-card {
            background: white;
            border: 1px solid #e5e7eb;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .equipment-card:hover {
            transform: translateY(-8px);
            border-color: #d97706;
            box-shadow: 0 25px 50px -12px rgba(217, 119, 6, 0.25);
        }

        /* Mining Badge */
        .mining-badge {
            background: linear-gradient(135deg, #d97706, #b45309);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #d97706, #b45309);
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 9999px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(217, 119, 6, 0.4);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #d97706;
            color: #d97706;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 9999px;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: #d97706;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(217, 119, 6, 0.3);
        }

        /* Progress Bar */
        .progress-bar {
            height: 8px;
            background: #e5e7eb;
            border-radius: 9999px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #d97706, #fbbf24);
            border-radius: 9999px;
            transition: width 0.5s ease;
        }

        /* Responsive */
        @media (max-width: 640px) {
            h1 {
                font-size: clamp(2rem, 8vw, 2.5rem);
            }
        }
    </style>
</head>

<body class="antialiased overflow-x-hidden">

    <!-- NAVIGATION - Mining Style -->
    <nav class="fixed w-full z-50 mining-glass backdrop-blur-md border-b border-amber-700/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo -->
                <div class="flex items-center space-x-3 group">
                    <div class="bg-gradient-to-br from-amber-600 to-amber-700 p-2.5 rounded-xl shadow-lg shadow-amber-900/30 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h16v16H4z"></path>
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-white">Fleet<span class="text-amber-500">Mining.</span></span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-1">
                    <div class="flex items-center space-x-1 p-1 rounded-full bg-black/30 border border-amber-700/30">
                        <a href="#home" class="nav-link px-4 py-2 text-sm font-medium rounded-full text-white hover:bg-amber-600/20 transition-all">Beranda</a>
                        <a href="#features" class="nav-link px-4 py-2 text-sm font-medium rounded-full text-white/80 hover:text-white hover:bg-amber-600/20 transition-all">Fitur</a>
                        <a href="#fleet" class="nav-link px-4 py-2 text-sm font-medium rounded-full text-white/80 hover:text-white hover:bg-amber-600/20 transition-all">Armada</a>
                        <a href="#stats" class="nav-link px-4 py-2 text-sm font-medium rounded-full text-white/80 hover:text-white hover:bg-amber-600/20 transition-all">Statistik</a>
                        <a href="#contact" class="nav-link px-4 py-2 text-sm font-medium rounded-full text-white/80 hover:text-white hover:bg-amber-600/20 transition-all">Kontak</a>
                    </div>
                </div>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center space-x-4">
                    @if (Route::has('login'))
                    @auth
                    <a href="{{ url('/dashboard') }}" class="btn-primary">
                        <i class="fas fa-dashboard mr-2"></i>Dashboard
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="text-white/80 hover:text-amber-500 transition font-medium">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn-primary">
                        <i class="fas fa-user-plus mr-2"></i>Daftar
                    </a>
                    @endauth
                    @endif
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="md:hidden p-2 rounded-xl hover:bg-amber-600/20 transition">
                    <i class="fas fa-bars text-2xl text-white"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden mining-glass border-t border-amber-700/20">
            <div class="max-w-7xl mx-auto px-4 py-4 space-y-2">
                <a href="#home" class="block py-3 px-4 text-white hover:bg-amber-600/20 rounded-xl transition">Beranda</a>
                <a href="#features" class="block py-3 px-4 text-white/80 hover:text-white hover:bg-amber-600/20 rounded-xl transition">Fitur</a>
                <a href="#fleet" class="block py-3 px-4 text-white/80 hover:text-white hover:bg-amber-600/20 rounded-xl transition">Armada</a>
                <a href="#stats" class="block py-3 px-4 text-white/80 hover:text-white hover:bg-amber-600/20 rounded-xl transition">Statistik</a>
                <a href="#contact" class="block py-3 px-4 text-white/80 hover:text-white hover:bg-amber-600/20 rounded-xl transition">Kontak</a>
                <div class="pt-4 mt-4 border-t border-amber-700/20">
                    @if (Route::has('login'))
                    @auth
                    <a href="{{ url('/dashboard') }}" class="block py-3 px-4 bg-amber-600 text-white rounded-xl text-center">Dashboard</a>
                    @else
                    <a href="{{ route('login') }}" class="block py-3 px-4 text-white/80 hover:bg-amber-600/20 rounded-xl transition">Masuk</a>
                    <a href="{{ route('register') }}" class="block py-3 px-4 bg-amber-600 text-white rounded-xl text-center mt-2">Daftar</a>
                    @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION - Mining Themed -->
    <section id="home" class="relative pt-32 pb-24 lg:pt-40 lg:pb-32 overflow-hidden mining-pattern">
        <!-- Overlay -->
        <div class="absolute inset-0 hero-overlay"></div>

        <!-- Animated Background -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-20 left-10 w-96 h-96 bg-amber-600 rounded-full mix-blend-multiply filter blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-amber-800 rounded-full mix-blend-multiply filter blur-3xl animate-pulse animation-delay-2000"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div data-aos="fade-right" data-aos-duration="1000">
                    <!-- Mining Badge -->
                    <div class="inline-flex items-center gap-2 mining-badge mb-6">
                        <i class="fas fa-hard-hat"></i>
                        <span>Solusi Pertambangan v3.0</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-5xl lg:text-6xl xl:text-7xl font-extrabold text-white mb-6 tracking-tight leading-tight">
                        Manajemen Armada <br>
                        <span class="text-mining-gradient">Pertambangan</span>
                    </h1>

                    <!-- Description -->
                    <p class="text-lg text-gray-300 mb-8 max-w-xl leading-relaxed">
                        Optimalkan operasional tambang Anda dengan sistem manajemen armada terintegrasi.
                        Pantau dump truck, excavator, dan alat berat lainnya secara real-time dengan fitur
                        geofencing dan analitik canggih.
                    </p>

                    <!-- Mining Stats -->
                    <div class="flex flex-wrap gap-6 mb-10">
                        <div class="flex items-center gap-3 bg-white/5 backdrop-blur-sm rounded-full px-4 py-2 border border-amber-700/30">
                            <i class="fas fa-truck text-amber-500"></i>
                            <span class="text-sm font-semibold text-white">250+ Unit Aktif</span>
                        </div>
                        <div class="flex items-center gap-3 bg-white/5 backdrop-blur-sm rounded-full px-4 py-2 border border-amber-700/30">
                            <i class="fas fa-hard-hat text-amber-500"></i>
                            <span class="text-sm font-semibold text-white">15 Tambang</span>
                        </div>
                        <div class="flex items-center gap-3 bg-white/5 backdrop-blur-sm rounded-full px-4 py-2 border border-amber-700/30">
                            <i class="fas fa-clock text-amber-500"></i>
                            <span class="text-sm font-semibold text-white">99.9% Uptime</span>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('register') }}" class="btn-primary inline-flex items-center justify-center gap-2">
                            <i class="fas fa-rocket"></i>
                            <span>Mulai Kelola Armada</span>
                        </a>
                        <a href="#features" class="btn-outline inline-flex items-center justify-center gap-2">
                            <i class="fas fa-play-circle"></i>
                            <span>Lihat Demo</span>
                        </a>
                    </div>

                    <!-- Trust Badge -->
                    <div class="mt-10 flex items-center gap-4">
                        <div class="flex -space-x-2">
                            <img src="https://ui-avatars.com/api/?name=PT+Adaro&size=32&background=d97706&color=fff&bold=true" class="w-8 h-8 rounded-full border-2 border-amber-600" alt="">
                            <img src="https://ui-avatars.com/api/?name=PT+KPC&size=32&background=d97706&color=fff&bold=true" class="w-8 h-8 rounded-full border-2 border-amber-600" alt="">
                            <img src="https://ui-avatars.com/api/?name=PT+Freeport&size=32&background=d97706&color=fff&bold=true" class="w-8 h-8 rounded-full border-2 border-amber-600" alt="">
                        </div>
                        <p class="text-sm text-gray-400">
                            Dipercaya <span class="text-white font-bold">15+ perusahaan tambang</span> terkemuka
                        </p>
                    </div>
                </div>

                <!-- Right Content - Dashboard Preview -->
                <div class="relative hidden lg:block" data-aos="fade-left" data-aos-duration="1000">
                    <div class="relative">
                        <!-- Main Dashboard Card -->
                        <div class="relative mining-glass rounded-3xl p-4 border border-amber-700/30 transform rotate-3 hover:rotate-0 transition-all duration-500">
                            <!-- Live Badge -->
                            <div class="absolute -top-3 -right-3 mining-badge flex items-center gap-2">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                                </span>
                                Live Monitoring
                            </div>

                            <!-- Dashboard Content -->
                            <div class="bg-[#1c1917] rounded-2xl p-4">
                                <!-- Header -->
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                        <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                    </div>
                                    <span class="text-xs text-amber-500 font-mono">Fleet Status</span>
                                </div>

                                <!-- Fleet Stats -->
                                <div class="grid grid-cols-2 gap-3 mb-4">
                                    <div class="bg-black/30 rounded-xl p-3">
                                        <p class="text-amber-500 text-xs">Active Units</p>
                                        <p class="text-white text-2xl font-bold">127</p>
                                    </div>
                                    <div class="bg-black/30 rounded-xl p-3">
                                        <p class="text-amber-500 text-xs">On Haul</p>
                                        <p class="text-white text-2xl font-bold">89</p>
                                    </div>
                                </div>

                                <!-- Progress Bars -->
                                <div class="space-y-3">
                                    <div>
                                        <div class="flex justify-between text-xs text-gray-400 mb-1">
                                            <span>DT-101 (Dump Truck)</span>
                                            <span>85%</span>
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: 85%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between text-xs text-gray-400 mb-1">
                                            <span>EX-202 (Excavator)</span>
                                            <span>62%</span>
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: 62%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between text-xs text-gray-400 mb-1">
                                            <span>LD-303 (Loader)</span>
                                            <span>94%</span>
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: 94%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Mining Card -->
                        <div class="absolute -bottom-6 -left-6 mining-glass rounded-xl p-3 border border-amber-700/30">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-amber-600/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-map-marker-alt text-amber-500"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Lokasi Tambang</p>
                                    <p class="text-white font-semibold text-sm">Site Kalimantan</p>
                                </div>
                            </div>
                        </div>

                        <!-- Mining Operation Badge -->
                        <div class="absolute -top-6 -left-6 mining-glass rounded-full px-4 py-2 border border-amber-700/30">
                            <p class="text-amber-500 text-xs font-bold">⚡ 24/7 Operasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION - Mining Focus -->
    <section id="features" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <span class="mining-badge inline-block mb-4">Fitur Unggulan</span>
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Solusi Lengkap <span class="text-mining-gradient">Manajemen Tambang</span></h2>
                <p class="text-lg text-gray-600">Dirancang khusus untuk kebutuhan operasional pertambangan modern</p>
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 - Fleet Tracking -->
                <div class="equipment-card p-8 rounded-3xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-map-marked-alt text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Real-time Fleet Tracking</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">
                        Pantau posisi dump truck, excavator, dan alat berat lainnya secara real-time dengan integrasi GPS dan geofencing.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Live map dengan update 5 detik</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Geofencing area tambang</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>History perjalanan</span>
                        </li>
                    </ul>
                </div>

                <!-- Feature 2 - Load Management -->
                <div class="equipment-card p-8 rounded-3xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-weight-hanging text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Load Management</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">
                        Monitor beban angkut, cycle time, dan produktivitas setiap unit untuk optimalisasi operasional.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Overload detection</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Cycle time analysis</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Target vs actual</span>
                        </li>
                    </ul>
                </div>

                <!-- Feature 3 - Maintenance -->
                <div class="equipment-card p-8 rounded-3xl" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-tools text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Predictive Maintenance</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">
                        Jadwalkan perawatan preventif dan prediksi potensi kerusakan berdasarkan data operasional.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Maintenance schedule</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Parts inventory</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Work order management</span>
                        </li>
                    </ul>
                </div>

                <!-- Feature 4 - Fuel Monitoring -->
                <div class="equipment-card p-8 rounded-3xl" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-gas-pump text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Fuel Monitoring</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">
                        Pantau konsumsi BBM real-time, deteksi kebocoran, dan optimalkan efisiensi bahan bakar.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Real-time fuel level</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Fuel theft detection</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Consumption analytics</span>
                        </li>
                    </ul>
                </div>

                <!-- Feature 5 - Safety Compliance -->
                <div class="equipment-card p-8 rounded-3xl" data-aos="fade-up" data-aos-delay="500">
                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-shield-alt text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Safety & Compliance</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">
                        Pastikan kepatuhan terhadap standar keselamatan tambang dengan sistem monitoring otomatis.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Speed monitoring</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Operator fatigue detection</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Incident reporting</span>
                        </li>
                    </ul>
                </div>

                <!-- Feature 6 - Analytics -->
                <div class="equipment-card p-8 rounded-3xl" data-aos="fade-up" data-aos-delay="600">
                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Mining Analytics</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">
                        Analisis produktivitas, biaya operasional, dan KPI tambang dengan dashboard interaktif.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Production reports</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Cost per ton analysis</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-amber-500"></i>
                            <span>Fleet utilization</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- FLEET SECTION - Equipment Showcase -->
    <section id="fleet" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <span class="mining-badge inline-block mb-4">Armada Kami</span>
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Tipe <span class="text-mining-gradient">Alat Berat</span></h2>
                <p class="text-lg text-gray-600">Berbagai jenis alat berat yang dapat dimonitor dengan sistem kami</p>
            </div>

            <!-- Fleet Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Dump Truck -->
                <div class="equipment-card rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="100">
                    <div class="h-48 bg-gradient-to-br from-amber-600 to-amber-800 relative overflow-hidden">
                        <i class="fas fa-truck text-7xl text-white/20 absolute -bottom-4 -right-4 transform rotate-12"></i>
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-all"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="text-xl font-bold">Dump Truck</h3>
                            <p class="text-sm opacity-90">HD 785, 777F</p>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Unit Aktif</span>
                            <span class="font-bold text-amber-600">127 unit</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 85%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Utilisasi: 85%</p>
                    </div>
                </div>

                <!-- Excavator -->
                <div class="equipment-card rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="200">
                    <div class="h-48 bg-gradient-to-br from-amber-600 to-amber-800 relative overflow-hidden">
                        <i class="fas fa-digging text-7xl text-white/20 absolute -bottom-4 -right-4 transform rotate-12"></i>
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-all"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="text-xl font-bold">Excavator</h3>
                            <p class="text-sm opacity-90">PC 300, PC 400</p>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Unit Aktif</span>
                            <span class="font-bold text-amber-600">85 unit</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 78%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Utilisasi: 78%</p>
                    </div>
                </div>

                <!-- Wheel Loader -->
                <div class="equipment-card rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="300">
                    <div class="h-48 bg-gradient-to-br from-amber-600 to-amber-800 relative overflow-hidden">
                        <i class="fas fa-tractor text-7xl text-white/20 absolute -bottom-4 -right-4 transform rotate-12"></i>
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-all"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="text-xl font-bold">Wheel Loader</h3>
                            <p class="text-sm opacity-90">WA 380, WA 500</p>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Unit Aktif</span>
                            <span class="font-bold text-amp;quot;>text-amber-600">42 unit</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 72%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Utilisasi: 72%</p>
                    </div>
                </div>

                <!-- Bulldozer -->
                <div class="equipment-card rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="400">
                    <div class="h-48 bg-gradient-to-br from-amber-600 to-amber-800 relative overflow-hidden">
                        <i class="fas fa-tractor text-7xl text-white/20 absolute -bottom-4 -right-4 transform rotate-12"></i>
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-all"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="text-xl font-bold">Bulldozer</h3>
                            <p class="text-sm opacity-90">D85, D155</p>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Unit Aktif</span>
                            <span class="font-bold text-amber-600">38 unit</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 68%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Utilisasi: 68%</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS SECTION - Mining Performance -->
    <section id="stats" class="py-20 mining-pattern relative">
        <div class="absolute inset-0 hero-overlay"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="stat-card rounded-2xl p-6 text-center" data-aos="zoom-in">
                    <i class="fas fa-truck text-4xl text-amber-500 mb-3"></i>
                    <div class="text-4xl font-bold text-white mb-1">250+</div>
                    <div class="text-amber-500 text-sm">Unit Alat Berat</div>
                </div>
                <div class="stat-card rounded-2xl p-6 text-center" data-aos="zoom-in" data-aos-delay="100">
                    <i class="fas fa-hard-hat text-4xl text-amber-500 mb-3"></i>
                    <div class="text-4xl font-bold text-white mb-1">15</div>
                    <div class="text-amber-500 text-sm">Site Tambang</div>
                </div>
                <div class="stat-card rounded-2xl p-6 text-center" data-aos="zoom-in" data-aos-delay="200">
                    <i class="fas fa-chart-line text-4xl text-amber-500 mb-3"></i>
                    <div class="text-4xl font-bold text-white mb-1">2.5M</div>
                    <div class="text-amber-500 text-sm">Ton/Bulan</div>
                </div>
                <div class="stat-card rounded-2xl p-6 text-center" data-aos="zoom-in" data-aos-delay="300">
                    <i class="fas fa-clock text-4xl text-amber-500 mb-3"></i>
                    <div class="text-4xl font-bold text-white mb-1">99.9%</div>
                    <div class="text-amber-500 text-sm">Sistem Uptime</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION - Mining Contact -->
    <section id="contact" class="py-24 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div data-aos="zoom-in">
                <span class="mining-badge inline-block mb-4">Ready to Optimize?</span>
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Siap Optimalkan <span class="text-mining-gradient">Operasional Tambang?</span></h2>
                <p class="text-xl text-gray-600 mb-10 max-w-2xl mx-auto">
                    Konsultasikan kebutuhan manajemen armada tambang Anda dengan tim ahli kami
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('register') }}" class="btn-primary inline-flex items-center justify-center gap-2">
                        <i class="fas fa-rocket"></i>
                        <span>Mulai Sekarang</span>
                    </a>
                    <a href="#contact" class="btn-outline inline-flex items-center justify-center gap-2">
                        <i class="fas fa-headset"></i>
                        <span>Hubungi Sales</span>
                    </a>
                </div>

                <!-- Contact Info -->
                <div class="mt-12 flex flex-wrap justify-center gap-6">
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-phone-alt text-amber-500"></i>
                        <span>+62 21 1234 5678</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-envelope text-amber-500"></i>
                        <span>mining@fleetmaster.com</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-map-marker-alt text-amber-500"></i>
                        <span>Jakarta, Indonesia</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER - Mining Style -->
    <footer class="bg-[#1c1917] text-white pt-16 pb-8 border-t border-amber-800/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="bg-gradient-to-br from-amber-600 to-amber-700 p-2.5 rounded-xl">
                            <i class="fas fa-truck text-white text-xl"></i>
                        </div>
                        <span class="text-xl font-extrabold">Fleet<span class="text-amber-500">Mining.</span></span>
                    </div>
                    <p class="text-gray-400 mb-4 leading-relaxed">
                        Solusi manajemen armada pertambangan terintegrasi untuk meningkatkan produktivitas,
                        efisiensi, dan keselamatan operasional tambang Anda.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition-all">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition-all">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition-all">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h5 class="font-bold mb-4 text-lg">Produk</h5>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="#features" class="hover:text-amber-500 transition flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs"></i>Fitur
                            </a></li>
                        <li><a href="#fleet" class="hover:text-amber-500 transition flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs"></i>Armada
                            </a></li>
                        <li><a href="#" class="hover:text-amber-500 transition flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs"></i>Harga
                            </a></li>
                    </ul>
                </div>

                <div>
                    <h5 class="font-bold mb-4 text-lg">Perusahaan</h5>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="#" class="hover:text-amber-500 transition flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs"></i>Tentang Kami
                            </a></li>
                        <li><a href="#" class="hover:text-amber-500 transition flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs"></i>Karir
                            </a></li>
                        <li><a href="#contact" class="hover:text-amber-500 transition flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs"></i>Kontak
                            </a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-gray-500 text-sm">
                <p>&copy; {{ date('Y') }} FleetMining Pro. All rights reserved. Dikembangkan untuk sektor pertambangan.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Navbar Scroll Effect
        const navbar = document.querySelector('nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('bg-opacity-95');
                navbar.classList.remove('bg-opacity-80');
            } else {
                navbar.classList.remove('bg-opacity-95');
                navbar.classList.add('bg-opacity-80');
            }
        });

        // Smooth Scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                        mobileMenu.classList.add('hidden');
                    }
                }
            });
        });
    </script>
</body>

</html>