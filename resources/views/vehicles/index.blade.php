<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-white bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-3 rounded-xl shadow-lg inline-block">
                    <i class="fas fa-truck mr-2"></i>{{ __('Manajemen Armada') }}
                </h2>
                <p class="text-sm text-gray-500 mt-2">Kelola dan pantau status seluruh kendaraan operasional</p>
            </div>

            <!-- Tombol Tambah Kendaraan -->
            @if(auth()->user()->role == 'admin')
            <a href="{{ route('vehicles.create') }}"
                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 border border-transparent rounded-xl font-bold text-sm text-white uppercase tracking-widest hover:from-orange-600 hover:to-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-all duration-300 shadow-lg shadow-orange-200 group">
                <i class="fas fa-plus-circle mr-2 group-hover:scale-110 transition-transform"></i>
                Tambah Kendaraan
            </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Statistik Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total Kendaraan -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-orange-100 flex items-center justify-center text-orange-600">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Total Kendaraan</p>
                        <p class="text-lg font-bold text-gray-900">{{ $vehicles->count() }}</p>
                    </div>
                </div>

                <!-- Tersedia -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center text-green-600">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Tersedia</p>
                        <p class="text-lg font-bold text-green-600">{{ $vehicles->where('status', 'available')->count() }}</p>
                    </div>
                </div>

                <!-- Dipakai -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Sedang Dipakai</p>
                        <p class="text-lg font-bold text-blue-600">{{ $vehicles->where('status', 'in_use')->count() }}</p>
                    </div>
                </div>

                <!-- Maintenance -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center text-red-600">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Maintenance</p>
                        <p class="text-lg font-bold text-red-600">{{ $vehicles->where('status', 'maintenance')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Filter & Search Modern -->
            <div class="bg-white mb-6 p-5 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <div class="flex-1 w-full md:w-auto relative">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                            id="searchInput"
                            placeholder="Cari kendaraan atau plat nomor..."
                            class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all text-sm">
                    </div>
                    <div class="flex flex-wrap gap-2 w-full md:w-auto">
                        <select id="statusFilter"
                            class="px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all text-sm bg-white">
                            <option value="">Semua Status</option>
                            <option value="available">Tersedia</option>
                            <option value="in_use">Sedang Dipakai</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                        <select id="typeFilter"
                            class="px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all text-sm bg-white">
                            <option value="">Semua Tipe</option>
                            <option value="truck">Truck</option>
                            <option value="car">Car</option>
                            <option value="bus">Bus</option>
                        </select>
                        <button onclick="resetFilters()"
                            class="px-4 py-3 bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition-colors text-sm font-medium">
                            <i class="fas fa-redo-alt mr-2"></i>Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table Card Modern -->
            <div class="bg-white overflow-hidden shadow-xl border border-gray-100 sm:rounded-2xl">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="vehiclesTable">
                        <thead class="bg-gradient-to-r from-orange-50 to-orange-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Informasi Kendaraan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Plat Nomor</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Tipe</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($vehicles as $vehicle)
                            <tr class="hover:bg-orange-50/50 transition-colors duration-200 vehicle-row"
                                data-name="{{ strtolower($vehicle->name) }}"
                                data-plate="{{ strtolower($vehicle->plate_number) }}"
                                data-status="{{ $vehicle->status }}"
                                data-type="{{ strtolower($vehicle->type) }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-12 w-12 flex-shrink-0 bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-xl flex items-center justify-center font-bold text-lg shadow-lg shadow-orange-200">
                                            {{ substr($vehicle->name, 0, 1) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-bold text-gray-900">{{ $vehicle->name }}</div>
                                            <div class="text-xs text-gray-500 flex items-center gap-1 mt-1">
                                                <i class="fas fa-clock text-orange-500 text-xs"></i>
                                                Update: {{ $vehicle->updated_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono text-sm font-semibold bg-gray-100 px-3 py-1.5 rounded-lg border border-gray-200 text-gray-700">
                                        <i class="fas fa-hashtag text-orange-500 mr-1 text-xs"></i>
                                        {{ $vehicle->plate_number }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-600 flex items-center gap-2">
                                        <i class="fas fa-{{ $vehicle->type == 'truck' ? 'truck' : ($vehicle->type == 'car' ? 'car' : 'bus') }} text-orange-500"></i>
                                        {{ ucfirst($vehicle->type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($vehicle->status == 'available')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                        <span class="w-2 h-2 mr-1.5 bg-green-500 rounded-full animate-pulse"></span>
                                        <i class="fas fa-check-circle mr-1 text-xs"></i>Tersedia
                                    </span>
                                    @elseif($vehicle->status == 'in_use')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                        <span class="w-2 h-2 mr-1.5 bg-blue-500 rounded-full animate-pulse"></span>
                                        <i class="fas fa-clock mr-1 text-xs"></i>Sedang Dipakai
                                    </span>
                                    @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                        <span class="w-2 h-2 mr-1.5 bg-red-500 rounded-full animate-pulse"></span>
                                        <i class="fas fa-tools mr-1 text-xs"></i>Maintenance
                                    </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="flex justify-end items-center gap-3">
                                        <!-- Tombol Edit -->
                                        <a href="{{ route('vehicles.edit', $vehicle->id) }}"
                                            class="inline-flex items-center gap-2 px-3 py-2 bg-amber-50 text-amber-600 rounded-xl hover:bg-amber-100 border border-amber-100 transition-all duration-200 group shadow-sm"
                                            title="Edit Kendaraan">
                                            <i class="fas fa-edit text-sm group-hover:scale-110 transition-transform"></i>
                                            <span class="text-xs font-bold uppercase tracking-wider hidden md:inline">Edit</span>
                                        </a>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('vehicles.destroy', $vehicle->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus unit {{ $vehicle->name }}?')"
                                                class="inline-flex items-center gap-2 px-3 py-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-100 border border-rose-100 transition-all duration-200 group shadow-sm"
                                                title="Hapus Kendaraan">
                                                <i class="fas fa-trash-alt text-sm group-hover:shake transition-transform"></i>
                                                <span class="text-xs font-bold uppercase tracking-wider hidden md:inline">Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <i class="fas fa-truck text-5xl mb-3 text-orange-200"></i>
                                        <p class="text-sm font-medium text-gray-500">Belum ada data kendaraan</p>
                                        @if(auth()->user()->role == 'admin')
                                        <a href="{{ route('vehicles.create') }}" class="mt-3 text-orange-500 hover:text-orange-600 text-sm font-medium">
                                            <i class="fas fa-plus-circle mr-1"></i>Tambah kendaraan pertama
                                        </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination (jika ada) -->
                @if(method_exists($vehicles, 'links'))
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $vehicles->links() }}
                </div>
                @endif
            </div>

            <!-- Info Card -->
            <div class="mt-6 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 flex-shrink-0">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-800 mb-1">Informasi Armada</h4>
                        <p class="text-xs text-gray-600">Status kendaraan akan otomatis berubah saat ada pemesanan baru. Kendaraan dengan status 'Tersedia' dapat langsung dipesan.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- JavaScript untuk Filter -->
    <script>
        function filterTable() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const typeFilter = document.getElementById('typeFilter').value;
            const rows = document.querySelectorAll('.vehicle-row');

            rows.forEach(row => {
                const name = row.dataset.name;
                const plate = row.dataset.plate;
                const status = row.dataset.status;
                const type = row.dataset.type;

                const matchesSearch = name.includes(searchInput) || plate.includes(searchInput);
                const matchesStatus = !statusFilter || status === statusFilter;
                const matchesType = !typeFilter || type === typeFilter;

                row.style.display = (matchesSearch && matchesStatus && matchesType) ? '' : 'none';
            });
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('statusFilter').value = '';
            document.getElementById('typeFilter').value = '';
            filterTable();
        }

        document.getElementById('searchInput').addEventListener('input', filterTable);
        document.getElementById('statusFilter').addEventListener('change', filterTable);
        document.getElementById('typeFilter').addEventListener('change', filterTable);
    </script>
</x-app-layout>