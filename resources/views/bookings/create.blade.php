<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-white bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-3 rounded-xl shadow-lg">
                    <i class="fas fa-plus-circle mr-2"></i>{{ __('Buat Pesanan Kendaraan Baru') }}
                </h2>
                <p class="text-sm text-gray-500 mt-2">Isi formulir berikut untuk mengajukan pemesanan kendaraan</p>
            </div>
            <a href="{{ route('bookings.index') }}"
                class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-gray-500 to-gray-600 text-white text-sm font-semibold rounded-xl shadow-lg hover:shadow-xl hover:from-gray-600 hover:to-gray-700 transition-all duration-300">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Progress Steps -->
            <div class="mb-8">
                <div class="flex items-center justify-between relative">
                    <div class="w-full absolute top-1/2 transform -translate-y-1/2 h-1 bg-gray-200 rounded-full"></div>
                    <div class="w-2/3 absolute top-1/2 transform -translate-y-1/2 h-1 bg-gradient-to-r from-orange-500 to-orange-600 rounded-full" style="width: 33%"></div>

                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold shadow-lg shadow-orange-200">1</div>
                        <span class="text-xs font-medium text-orange-600 mt-2">Pengisian Data</span>
                    </div>
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold">2</div>
                        <span class="text-xs font-medium text-gray-500 mt-2">Konfirmasi</span>
                    </div>
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold">3</div>
                        <span class="text-xs font-medium text-gray-500 mt-2">Selesai</span>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <!-- Card Header -->
                <div class="bg-gradient-to-r from-orange-50 to-orange-100 px-6 py-4 border-b border-orange-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-edit text-orange-500 mr-2"></i>Form Pengajuan Pemesanan
                    </h3>
                </div>

                <!-- Card Body -->
                <div class="p-6 md:p-8">
                    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                        @csrf

                        <!-- Grid 2 Kolom -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Pilih Kendaraan -->
                            <div class="space-y-2">
                                <x-input-label for="vehicle_id" :value="__('Pilih Kendaraan')" class="text-sm font-semibold text-gray-700" />
                                <div class="relative">
                                    <i class="fas fa-truck absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                                    <select name="vehicle_id" id="vehicle_id"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all appearance-none bg-white">
                                        <option value="" disabled selected>-- Pilih Kendaraan --</option>
                                        @foreach($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                            {{ $vehicle->name }} ({{ $vehicle->plate_number }})
                                        </option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                                @error('vehicle_id')
                                <p class="text-xs text-red-500 mt-1 flex items-center gap-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            <!-- Pilih Driver -->
                            <div class="space-y-2">
                                <x-input-label for="driver_id" :value="__('Pilih Driver')" class="text-sm font-semibold text-gray-700" />
                                <div class="relative">
                                    <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                                    <select name="driver_id" id="driver_id"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all appearance-none bg-white">
                                        <option value="" disabled selected>-- Pilih Driver --</option>
                                        @foreach($drivers as $driver)
                                        <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                            {{ $driver->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                                @error('driver_id')
                                <p class="text-xs text-red-500 mt-1 flex items-center gap-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            <!-- Tanggal Mulai -->
                            <div class="space-y-2">
                                <x-input-label for="start_date" :value="__('Tanggal Mulai')" class="text-sm font-semibold text-gray-700" />
                                <div class="relative">
                                    <i class="fas fa-calendar-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                                    <x-text-input id="start_date"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                        type="date"
                                        name="start_date"
                                        :value="old('start_date')"
                                        required
                                        min="{{ date('Y-m-d') }}" />
                                </div>
                                @error('start_date')
                                <p class="text-xs text-red-500 mt-1 flex items-center gap-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            <!-- Tanggal Selesai -->
                            <div class="space-y-2">
                                <x-input-label for="end_date" :value="__('Tanggal Selesai')" class="text-sm font-semibold text-gray-700" />
                                <div class="relative">
                                    <i class="fas fa-calendar-check absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                                    <x-text-input id="end_date"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                        type="date"
                                        name="end_date"
                                        :value="old('end_date')"
                                        required
                                        min="{{ date('Y-m-d') }}" />
                                </div>
                                @error('end_date')
                                <p class="text-xs text-red-500 mt-1 flex items-center gap-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Alasan Pemesanan -->
                        <div class="mt-6 space-y-2">
                            <x-input-label for="reason" :value="__('Keperluan / Alasan')" class="text-sm font-semibold text-gray-700" />
                            <div class="relative">
                                <i class="fas fa-pen absolute left-3 top-3 text-orange-500"></i>
                                <textarea name="reason" id="reason" rows="4"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all resize-none"
                                    placeholder="Jelaskan keperluan pemesanan kendaraan...">{{ old('reason') }}</textarea>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fas fa-info-circle mr-1 text-orange-500"></i>
                                Minimal 10 karakter, maksimal 500 karakter
                            </p>
                            @error('reason')
                            <p class="text-xs text-red-500 mt-1 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        <!-- Informasi Penting -->
                        <div class="mt-6 bg-orange-50 border-l-4 border-orange-500 p-4 rounded-lg">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-info-circle text-orange-500 mt-1"></i>
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-800 mb-1">Informasi Penting:</h4>
                                    <ul class="text-xs text-gray-600 space-y-1 list-disc list-inside">
                                        <li>Pemesanan akan melalui proses approval berjenjang (Level 1-3)</li>
                                        <li>Pastikan tanggal pemesanan tidak bentrok dengan kendaraan lain</li>
                                        <li>Driver akan mendapatkan notifikasi setelah pemesanan disetujui</li>
                                        <li>Anda dapat memantau status pemesanan di halaman daftar</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex flex-col sm:flex-row items-center justify-end gap-3 mt-8 pt-4 border-t border-gray-100">
                            <a href="{{ route('bookings.index') }}"
                                class="w-full sm:w-auto px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-all duration-300 text-center">
                                <i class="fas fa-times mr-2"></i>
                                Batal
                            </a>
                            <button type="submit"
                                class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-xl shadow-lg shadow-orange-200 hover:shadow-xl hover:from-orange-600 hover:to-orange-700 transition-all duration-300 flex items-center justify-center gap-2">
                                <i class="fas fa-paper-plane"></i>
                                Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Preview Card (Opsional) -->
            <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Estimasi Proses Approval</p>
                            <p class="text-sm font-semibold text-gray-800">1-2 Hari Kerja</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Notifikasi</p>
                            <p class="text-sm font-semibold text-gray-800">Email & WhatsApp</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- JavaScript untuk Validasi Form -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');

            // Validasi tanggal
            startDate.addEventListener('change', function() {
                endDate.min = this.value;
                if (endDate.value && endDate.value < this.value) {
                    endDate.value = this.value;
                }
            });

            // Konfirmasi sebelum submit
            document.getElementById('bookingForm').addEventListener('submit', function(e) {
                const reason = document.getElementById('reason').value.trim();

                if (reason.length < 10) {
                    e.preventDefault();
                    alert('Alasan pemesanan minimal 10 karakter!');
                    return;
                }

                if (!confirm('Yakin ingin mengirim pengajuan pemesanan ini?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</x-app-layout>