<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-white bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-3 rounded-xl shadow-lg inline-block">
                    <i class="fas fa-history mr-2"></i>{{ __('System Logs') }}
                </h2>
                <p class="text-sm text-gray-500 mt-2">Monitor seluruh aktivitas dan perubahan dalam sistem</p>
            </div>

            <!-- Export Button -->
            <a href="{{ route('logs.export') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white text-sm font-semibold rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-300 shadow-lg shadow-green-200">
                <i class="fas fa-file-excel mr-2"></i>
                Export Excel
            </a>
            <button onclick="refreshLogs()" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-semibold rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 shadow-lg shadow-blue-200">
                <i class="fas fa-sync-alt mr-2"></i>
                Refresh
            </button>
        </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Statistik Logs -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-orange-100 flex items-center justify-center text-orange-600">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Total Logs</p>
                        <p class="text-lg font-bold text-gray-900">{{ $logs->count() }}</p>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Pengguna Aktif</p>
                        <p class="text-lg font-bold text-gray-900">{{ $logs->pluck('user_id')->unique()->count() }}</p>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center text-green-600">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Hari Ini</p>
                        <p class="text-lg font-bold text-gray-900">{{ $logs->where('created_at', '>=', now()->startOfDay())->count() }}</p>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center text-purple-600">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Aktivitas</p>
                        <p class="text-lg font-bold text-gray-900">{{ $logs->where('created_at', '>=', now()->subHour())->count() }}/jam</p>
                    </div>
                </div>
            </div>

            <!-- Filter & Search -->
            <div class="bg-white mb-6 p-5 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <div class="flex-1 w-full md:w-auto relative">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                            id="searchInput"
                            placeholder="Cari berdasarkan user, aktivitas, atau detail..."
                            class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all text-sm">
                    </div>
                    <div class="flex flex-wrap gap-2 w-full md:w-auto">
                        <select id="userFilter"
                            class="px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all text-sm bg-white min-w-[150px]">
                            <option value="">Semua User</option>
                            @foreach($logs->pluck('user.name')->unique() as $user)
                            <option value="{{ $user }}">{{ $user }}</option>
                            @endforeach
                        </select>
                        <select id="dateFilter"
                            class="px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all text-sm bg-white min-w-[150px]">
                            <option value="">Semua Waktu</option>
                            <option value="today">Hari Ini</option>
                            <option value="yesterday">Kemarin</option>
                            <option value="week">Minggu Ini</option>
                            <option value="month">Bulan Ini</option>
                        </select>
                        <button onclick="resetFilters()"
                            class="px-4 py-3 bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition-colors text-sm font-medium">
                            <i class="fas fa-redo-alt mr-2"></i>Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- Logs Table -->
            <div class="bg-white overflow-hidden shadow-xl border border-gray-100 sm:rounded-2xl">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="logsTable">
                        <thead class="bg-gradient-to-r from-orange-50 to-orange-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Waktu</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">User</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Aktivitas</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Detail</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">IP Address</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($logs as $log)
                            <tr class="hover:bg-orange-50/50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $log->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">{{ $log->user->name ?? 'System' }}</div>
                                    <div class="text-xs text-gray-500">{{ $log->user->role ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <!-- PAKAI $log->action -->
                                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-orange-100 text-orange-700 uppercase">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $log->details }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-gray-400">
                                    {{ $log->ip_address }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center text-gray-400">
                                    <i class="fas fa-history text-5xl mb-3 opacity-20"></i>
                                    <p>Belum ada aktivitas yang tercatat dalam sistem.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if(method_exists($logs, 'links'))
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $logs->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- JavaScript untuk Filter -->
    <script>
        function filterTable() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const userFilter = document.getElementById('userFilter').value;
            const dateFilter = document.getElementById('dateFilter').value;
            const rows = document.querySelectorAll('.log-row');

            rows.forEach(row => {
                const user = row.dataset.user.toLowerCase();
                const activity = row.dataset.activity.toLowerCase();
                const detail = row.dataset.detail.toLowerCase();
                const date = row.dataset.date;

                const matchesSearch = user.includes(searchInput) ||
                    activity.includes(searchInput) ||
                    detail.includes(searchInput);

                const matchesUser = !userFilter || user === userFilter.toLowerCase();

                let matchesDate = true;
                if (dateFilter === 'today') {
                    matchesDate = date === new Date().toISOString().split('T')[0];
                } else if (dateFilter === 'yesterday') {
                    const yesterday = new Date();
                    yesterday.setDate(yesterday.getDate() - 1);
                    matchesDate = date === yesterday.toISOString().split('T')[0];
                } else if (dateFilter === 'week') {
                    const weekAgo = new Date();
                    weekAgo.setDate(weekAgo.getDate() - 7);
                    matchesDate = new Date(date) >= weekAgo;
                } else if (dateFilter === 'month') {
                    const monthAgo = new Date();
                    monthAgo.setMonth(monthAgo.getMonth() - 1);
                    matchesDate = new Date(date) >= monthAgo;
                }

                row.style.display = (matchesSearch && matchesUser && matchesDate) ? '' : 'none';
            });
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('userFilter').value = '';
            document.getElementById('dateFilter').value = '';
            filterTable();
        }

        function exportLogs() {
            alert('Fitur export dalam pengembangan');
        }

        function refreshLogs() {
            location.reload();
        }

        document.getElementById('searchInput').addEventListener('input', filterTable);
        document.getElementById('userFilter').addEventListener('change', filterTable);
        document.getElementById('dateFilter').addEventListener('change', filterTable);
    </script>
</x-app-layout>