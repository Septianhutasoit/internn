<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-white bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-3 rounded-xl shadow-lg">
                {{ __('Fleet Executive Overview') }}
            </h2>
            <div class="flex items-center gap-4">
                <!-- Notification Bell -->
                <div class="relative">
                    <button class="text-gray-600 hover:text-orange-500 transition-colors">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-1 w-5 h-5 bg-orange-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                    </button>
                </div>
                <!-- User Info -->
                <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-100">
                    <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="hidden md:block">
                        <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ ucfirst(Auth::user()->role) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- STATS CARDS - MODERN DESIGN -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
                <!-- Card 1 - Total Armada -->
                <div class="group bg-white p-5 md:p-6 rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 hover:border-orange-200 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center gap-4">
                        <div class="p-3 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-lg shadow-blue-200">
                            <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                <path stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs md:text-sm text-gray-500 font-medium">Total Armada</p>
                            <h3 class="text-xl md:text-2xl font-bold text-gray-900">{{ $totalVehicles ?? 0 }}</h3>
                            <p class="text-xs text-green-500 mt-1">
                                <i class="fas fa-arrow-up mr-1"></i>+12%
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 - Pending Approval -->
                <div class="group bg-white p-5 md:p-6 rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 hover:border-orange-200 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center gap-4">
                        <div class="p-3 rounded-xl bg-gradient-to-br from-yellow-500 to-yellow-600 text-white shadow-lg shadow-yellow-200">
                            <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs md:text-sm text-gray-500 font-medium">Pending Approval</p>
                            <h3 class="text-xl md:text-2xl font-bold text-gray-900">{{ $pendingBookings ?? 0 }}</h3>
                            <p class="text-xs text-yellow-500 mt-1">
                                <i class="fas fa-clock mr-1"></i>Menunggu
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 3 - Biaya BBM -->
                <div class="group bg-white p-5 md:p-6 rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 hover:border-orange-200 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center gap-4">
                        <div class="p-3 rounded-xl bg-gradient-to-br from-green-500 to-green-600 text-white shadow-lg shadow-green-200">
                            <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs md:text-sm text-gray-500 font-medium">Biaya BBM</p>
                            <h3 class="text-lg md:text-xl font-bold text-gray-900">Rp{{ number_format($totalFuelCost ?? 0, 0, ',', '.') }}</h3>
                            <p class="text-xs text-green-500 mt-1">
                                <i class="fas fa-arrow-down mr-1"></i>-5%
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 4 - Total Biaya Service -->
                <div class="group bg-white p-5 md:p-6 rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 hover:border-orange-200 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center gap-4">
                        <div class="p-3 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 text-white shadow-lg shadow-purple-200">
                            <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs md:text-sm text-gray-500 font-medium">Biaya Service</p>
                            <h3 class="text-lg md:text-xl font-bold text-gray-900">Rp{{ number_format($totalServiceCost ?? 0, 0, ',', '.') }}</h3>
                            <p class="text-xs text-purple-500 mt-1">
                                <i class="fas fa-calendar mr-1"></i>Bulan ini
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CHARTS SECTION - MODERN DESIGN -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8">
                <!-- Trend Booking -->
                <div class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <h3 class="text-base md:text-lg font-bold text-gray-800">Trend Pemesanan Kendaraan</h3>
                        <span class="text-xs font-medium px-3 py-1.5 bg-orange-50 text-orange-600 rounded-full w-fit">
                            <i class="fas fa-chart-line mr-1"></i>6 Bulan Terakhir
                        </span>
                    </div>
                    <div class="relative h-[250px] w-full">
                        <canvas id="bookingChart"></canvas>
                    </div>
                </div>

                <!-- Konsumsi BBM per Kendaraan -->
                <div class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <h3 class="text-base md:text-lg font-bold text-gray-800">Konsumsi BBM Tertinggi</h3>
                        <span class="text-xs font-medium px-3 py-1.5 bg-green-50 text-green-600 rounded-full w-fit">
                            <i class="fas fa-gas-pump mr-1"></i>Top 5 Kendaraan
                        </span>
                    </div>
                    <div class="relative h-[250px] w-full">
                        <canvas id="fuelUsageChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- RECENT ACTIVITIES SECTION (DINAMIS) -->
            <div class="mt-8 bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-base md:text-lg font-bold text-gray-800">
                        <i class="fas fa-history text-orange-500 mr-2"></i>Aktivitas Sistem Terbaru
                    </h3>
                    <a href="{{ route('logs.index') }}" class="text-xs text-orange-500 hover:text-orange-600 font-bold uppercase tracking-wider">
                        Lihat Semua Log
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($recentActivities as $activity)
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl hover:bg-white hover:shadow-md transition-all duration-300 border border-transparent hover:border-orange-100">
                        <div class="w-10 h-10 rounded-lg bg-{{ $activity->color }}-100 flex items-center justify-center text-{{ $activity->color }}-600">
                            <i class="fas fa-{{ $activity->icon }} text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-gray-800">{{ $activity->title }}</p>
                            <p class="text-[10px] uppercase font-black text-gray-400 tracking-widest">{{ $activity->time }}</p>
                        </div>
                        <span class="text-[10px] font-bold px-2 py-1 rounded-full bg-green-50 text-green-600 border border-green-100 uppercase">Selesai</span>
                    </div>
                    @empty
                    <div class="text-center py-6 text-gray-400 italic text-sm">
                        Belum ada aktivitas tercatat.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Logic with Fixed Syntax -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data Global Styling
        Chart.defaults.font.family = 'Plus Jakarta Sans, sans-serif';
        Chart.defaults.color = '#64748b';

        // Chart Data dengan fallback aman - GUNAKAN INI
        const months = {
            !!json_encode($months ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!
        };
        const bookingCounts = {
            !!json_encode($bookingCounts ?? [12, 19, 15, 17, 24, 23], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!
        };
        const vehicleNames = {
            !!json_encode($vehicleNames ?? ['DT-101', 'EX-202', 'WL-303', 'BD-404', 'DT-202'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!
        };
        const fuelUsage = {
            !!json_encode($fuelUsage ?? [450, 380, 320, 290, 260], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!
        };

        // 1. Chart Trend Booking (Line Chart)
        const bookingCtx = document.getElementById('bookingChart').getContext('2d');
        new Chart(bookingCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Jumlah Pesanan',
                    data: bookingCounts,
                    borderColor: '#f97316',
                    backgroundColor: 'rgba(249, 115, 22, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#f97316',
                    pointBorderColor: 'white',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1a1a1a',
                        titleColor: 'white',
                        bodyColor: '#9ca3af',
                        borderColor: '#f97316',
                        borderWidth: 1
                    }
                },
                scales: {
                    y: {
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        },
                        ticks: {
                            color: '#64748b'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#64748b'
                        }
                    }
                }
            }
        });

        // 2. Chart BBM Usage (Bar Chart)
        const fuelCtx = document.getElementById('fuelUsageChart').getContext('2d');
        new Chart(fuelCtx, {
            type: 'bar',
            data: {
                labels: vehicleNames,
                datasets: [{
                    label: 'Liter',
                    data: fuelUsage,
                    backgroundColor: '#f97316',
                    borderRadius: 8,
                    barPercentage: 0.7
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1a1a1a',
                        titleColor: 'white',
                        bodyColor: '#9ca3af',
                        borderColor: '#f97316',
                        borderWidth: 1
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        },
                        ticks: {
                            color: '#64748b'
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            colo    r: '#64748b'
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>