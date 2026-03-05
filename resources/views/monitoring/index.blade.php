<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Monitoring BBM & Maintenance') }}
            </h2>
            <div class="flex space-x-2">
                <button onclick="openModal('fuelModal')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition">
                    + Catat BBM
                </button>
                <button onclick="openModal('serviceModal')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition">
                    + Catat Service
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12" x-data="{ tab: 'fuel' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Statistik Ringkas -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border-t-4 border-blue-500">
                    <p class="text-sm text-gray-500 font-bold uppercase">Total Biaya BBM (Bulan Ini)</p>
                    <h3 class="text-2xl font-black text-gray-800">Rp {{ number_format($vehicles->sum(fn($v) => $v->fuelLogs->sum('cost')), 0, ',', '.') }}</h3>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-t-4 border-indigo-500">
                    <p class="text-sm text-gray-500 font-bold uppercase">Total Biaya Service</p>
                    <h3 class="text-2xl font-black text-gray-800">Rp {{ number_format($vehicles->sum(fn($v) => $v->serviceLogs->sum('cost')), 0, ',', '.') }}</h3>
                </div>
            </div>

            <!-- Navigasi Tab -->
            <div class="flex space-x-4 mb-4 border-b">
                <button @click="tab = 'fuel'" :class="tab === 'fuel' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="py-2 px-4 border-b-2 font-bold transition">Riwayat BBM</button>
                <button @click="tab = 'service'" :class="tab === 'service' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="py-2 px-4 border-b-2 font-bold transition">Riwayat Service</button>
            </div>

            <!-- Konten Tab BBM -->
            <div x-show="tab === 'fuel'" class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kendaraan</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Liter</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Biaya</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">KM Terakhir</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($vehicles as $vehicle)
                        @foreach($vehicle->fuelLogs as $log)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $vehicle->name }}</td>
                            <td class="px-6 py-4">{{ $log->amount }} L</td>
                            <td class="px-6 py-4 text-blue-600 font-bold">Rp {{ number_format($log->cost, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">{{ number_format($log->mileage, 0, ',', '.') }} km</td>
                            <td class="px-6 py-4 text-gray-500">{{ $log->date }}</td>
                        </tr>
                        @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Konten Tab Service -->
            <div x-show="tab === 'service'" class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kendaraan</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Keterangan</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Biaya</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($vehicles as $vehicle)
                        @foreach($vehicle->serviceLogs as $log)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $vehicle->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $log->description }}</td>
                            <td class="px-6 py-4 text-indigo-600 font-bold">Rp {{ number_format($log->cost, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $log->date }}</td>
                        </tr>
                        @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- MODAL FUEL -->
    <div id="fuelModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-md">
            <h2 class="text-xl font-bold mb-4">Catat Konsumsi BBM</h2>
            <form action="{{ route('monitoring.fuel.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <select name="vehicle_id" class="w-full border-gray-300 rounded-lg">
                        @foreach($vehicles as $v) <option value="{{ $v->id }}">{{ $v->name }}</option> @endforeach
                    </select>
                    <input type="number" name="amount" placeholder="Jumlah Liter (L)" class="w-full border-gray-300 rounded-lg" required>
                    <input type="number" name="cost" placeholder="Total Biaya (Rp)" class="w-full border-gray-300 rounded-lg" required>
                    <input type="number" name="mileage" placeholder="Kilometer Kendaraan" class="w-full border-gray-300 rounded-lg" required>
                    <input type="date" name="date" class="w-full border-gray-300 rounded-lg" required value="{{ date('Y-m-d') }}">
                </div>
                <div class="flex justify-end mt-6 space-x-2">
                    <button type="button" onclick="closeModal('fuelModal')" class="bg-gray-200 px-4 py-2 rounded-lg">Batal</button>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL SERVICE -->
    <div id="serviceModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-md">
            <h2 class="text-xl font-bold mb-4">Catat Riwayat Service</h2>
            <form action="{{ route('monitoring.service.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <select name="vehicle_id" class="w-full border-gray-300 rounded-lg">
                        @foreach($vehicles as $v) <option value="{{ $v->id }}">{{ $v->name }}</option> @endforeach
                    </select>
                    <textarea name="description" placeholder="Deskripsi Service (Ganti Oli, Ban, dll)" class="w-full border-gray-300 rounded-lg" required></textarea>
                    <input type="number" name="cost" placeholder="Biaya Service (Rp)" class="w-full border-gray-300 rounded-lg" required>
                    <input type="date" name="date" class="w-full border-gray-300 rounded-lg" required value="{{ date('Y-m-d') }}">
                </div>
                <div class="flex justify-end mt-6 space-x-2">
                    <button type="button" onclick="closeModal('serviceModal')" class="bg-gray-200 px-4 py-2 rounded-lg">Batal</button>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.getElementById(id).classList.add('flex');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
        }
    </script>
</x-app-layout>