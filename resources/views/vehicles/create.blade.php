<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-white bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-3 rounded-xl shadow-lg inline-block">
                    <i class="fas fa-plus-circle mr-2"></i>{{ __('Tambah Armada Baru') }}
                </h2>
                <p class="text-sm text-gray-500 mt-2">Isi formulir berikut untuk menambahkan kendaraan baru ke sistem</p>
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
                            <a href="{{ route('vehicles.index') }}" class="ml-1 text-sm font-medium text-gray-500 hover:text-orange-500 md:ml-2">Armada</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                            <span class="ml-1 text-sm font-medium text-gray-700 md:ml-2">Tambah Baru</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Progress Steps -->
            <div class="mb-8">
                <div class="flex items-center justify-between relative">
                    <div class="w-full absolute top-1/2 transform -translate-y-1/2 h-1 bg-gray-200 rounded-full"></div>
                    <div class="w-2/3 absolute top-1/2 transform -translate-y-1/2 h-1 bg-gradient-to-r from-orange-500 to-orange-600 rounded-full" style="width: 50%"></div>

                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold shadow-lg shadow-orange-200">1</div>
                        <span class="text-xs font-medium text-orange-600 mt-2">Data Kendaraan</span>
                    </div>
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold">2</div>
                        <span class="text-xs font-medium text-gray-500 mt-2">Dokumen</span>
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
                <div class="bg-gradient-to-r from-orange-50 to-amber-50 px-6 py-4 border-b border-orange-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center text-white shadow-lg shadow-orange-200">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Formulir Tambah Kendaraan</h3>
                            <p class="text-xs text-gray-500">Lengkapi informasi kendaraan dengan benar</p>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-6 md:p-8">
                    <form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data" id="vehicleForm">
                        @csrf

                        <div class="space-y-6">
                            <!-- Nama Kendaraan -->
                            <div class="space-y-2">
                                <x-input-label for="name" :value="__('Nama Kendaraan')" class="text-sm font-semibold text-gray-700" />
                                <div class="relative">
                                    <i class="fas fa-tag absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                                    <x-text-input
                                        id="name"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                        type="text"
                                        name="name"
                                        :value="old('name')"
                                        placeholder="Contoh: Dump Truck CAT 777"
                                        required
                                        autofocus />
                                </div>
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="fas fa-info-circle mr-1 text-orange-500"></i>
                                    Masukkan nama lengkap kendaraan beserta tipe/model
                                </p>
                                <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs text-red-500" />
                            </div>

                            <!-- Plat Nomor -->
                            <div class="space-y-2">
                                <x-input-label for="plate_number" :value="__('Nomor Lambung / Plat Nomor')" class="text-sm font-semibold text-gray-700" />
                                <div class="relative">
                                    <i class="fas fa-hashtag absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                                    <x-text-input
                                        id="plate_number"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all font-mono"
                                        type="text"
                                        name="plate_number"
                                        :value="old('plate_number')"
                                        placeholder="Contoh: DT-101 atau B 1234 ABC"
                                        required />
                                </div>
                                <x-input-error :messages="$errors->get('plate_number')" class="mt-2 text-xs text-red-500" />
                            </div>

                            <!-- Tipe Kendaraan / Status Kepemilikan -->
                            <div class="space-y-2">
                                <x-input-label for="type" :value="__('Status Kepemilikan')" class="text-sm font-semibold text-gray-700" />
                                <div class="relative">
                                    <i class="fas fa-building absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                                    <select name="type" id="type"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all appearance-none bg-white">
                                        <option value="owned" {{ old('type') == 'owned' ? 'selected' : '' }}>Milik Perusahaan (Owned)</option>
                                        <option value="rented" {{ old('type') == 'rented' ? 'selected' : '' }}>Sewa (Rented)</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                                <x-input-error :messages="$errors->get('type')" class="mt-2 text-xs text-red-500" />
                            </div>

                            <!-- Informasi Tambahan -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <x-input-label for="brand" :value="__('Merek')" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <i class="fas fa-industry absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                                        <x-text-input
                                            id="brand"
                                            class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                            type="text"
                                            name="brand"
                                            :value="old('brand')"
                                            placeholder="Contoh: Caterpillar, Komatsu" />
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <x-input-label for="year" :value="__('Tahun')" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <i class="fas fa-calendar-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                                        <x-text-input
                                            id="year"
                                            class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                            type="number"
                                            name="year"
                                            :value="old('year', date('Y'))"
                                            min="2000"
                                            max="{{ date('Y') }}"
                                            placeholder="Tahun pembuatan" />
                                    </div>
                                </div>
                            </div>

                            <!-- Input Foto Kendaraan -->
                            <div class="space-y-2">
                                <x-input-label for="image" :value="__('Foto Unit (Alat Berat / Kendaraan)')" class="text-sm font-semibold text-gray-700" />
                                <div class="mt-2 flex items-center justify-center w-full">
                                    <label for="image"
                                        class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-xl cursor-pointer bg-gradient-to-br from-orange-50 to-amber-50 hover:from-orange-100 hover:to-amber-100 border-orange-200 transition-all duration-300 group">
                                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                            <div class="w-16 h-16 rounded-full bg-orange-100 group-hover:bg-orange-200 flex items-center justify-center text-orange-500 mb-3 transition-all group-hover:scale-110">
                                                <i class="fas fa-cloud-upload-alt text-2xl"></i>
                                            </div>
                                            <p class="text-sm font-semibold text-gray-700 mb-1">Klik untuk upload foto unit</p>
                                            <p class="text-xs text-gray-500">Format: JPG, PNG, GIF (Maks. 5MB)</p>
                                        </div>
                                        <input id="image" type="file" name="image" class="hidden" accept="image/*" onchange="previewImage(this)" />
                                    </label>
                                </div>

                                <!-- Preview Image -->
                                <div id="imagePreview" class="hidden mt-4 p-4 bg-orange-50 rounded-xl border border-orange-200">
                                    <div class="flex items-center gap-4">
                                        <img id="preview" src="#" alt="Preview" class="w-20 h-20 object-cover rounded-lg border-2 border-orange-300">
                                        <div>
                                            <p class="text-sm font-medium text-gray-700">Preview Foto</p>
                                            <p class="text-xs text-gray-500 mt-1">Pastikan gambar terlihat jelas</p>
                                        </div>
                                        <button type="button" onclick="removeImage()" class="ml-auto text-red-500 hover:text-red-700">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    </div>
                                </div>

                                <x-input-error :messages="$errors->get('image')" class="mt-2 text-xs text-red-500" />
                            </div>

                            <!-- Informasi Tambahan Card -->
                            <div class="bg-gradient-to-r from-orange-50 to-amber-50 rounded-xl p-4 border border-orange-100">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 flex-shrink-0">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-semibold text-gray-700 mb-1">Informasi Penting</h4>
                                        <ul class="text-xs text-gray-600 space-y-1 list-disc list-inside">
                                            <li>Nomor lambung harus unik dan tidak boleh sama dengan kendaraan lain</li>
                                            <li>Upload foto unit untuk memudahkan identifikasi</li>
                                            <li>Status kepemilikan akan mempengaruhi perhitungan biaya operasional</li>
                                            <li>Kendaraan akan otomatis berstatus 'Tersedia' setelah ditambahkan</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-100">
                            <a href="{{ route('vehicles.index') }}"
                                class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-all duration-300 group">
                                <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                                Batal
                            </a>

                            <button type="submit"
                                class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-all duration-300 shadow-lg shadow-orange-200 group">
                                <i class="fas fa-save mr-2 group-hover:scale-110 transition-transform"></i>
                                {{ __('Simpan Kendaraan') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Help Card -->
            <div class="mt-6 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600">Butuh bantuan? <a href="#" class="text-orange-500 hover:text-orange-600 font-medium">Hubungi support</a> atau lihat <a href="#" class="text-orange-500 hover:text-orange-600 font-medium">panduan pengguna</a></p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- JavaScript untuk Preview Image -->
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const img = document.getElementById('preview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    img.src = e.target.result;
                    preview.classList.remove('hidden');
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeImage() {
            const input = document.getElementById('image');
            const preview = document.getElementById('imagePreview');

            input.value = '';
            preview.classList.add('hidden');
        }

        // Form validation
        document.getElementById('vehicleForm').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const plate = document.getElementById('plate_number').value.trim();

            if (!name) {
                e.preventDefault();
                alert('Nama kendaraan tidak boleh kosong!');
                return;
            }

            if (!plate) {
                e.preventDefault();
                alert('Nomor lambung tidak boleh kosong!');
                return;
            }
        });
    </script>

    <!-- Custom Styles -->
    <style>
        /* Transisi halus */
        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 300ms;
        }

        /* Hover effects */
        .hover-lift:hover {
            transform: translateY(-2px);
        }

        /* File input styling */
        input[type="file"] {
            cursor: pointer;
        }

        /* Number input styling */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            opacity: 1;
            height: 20px;
        }
    </style>
</x-app-layout>