<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Edit Armada: ') }} {{ $vehicle->name }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm border border-gray-100 sm:rounded-3xl p-8">

                <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <!-- WAJIB UNTUK UPDATE -->

                    <div class="space-y-6">
                        <!-- Nama Kendaraan -->
                        <div>
                            <x-input-label for="name" :value="__('Nama Kendaraan')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $vehicle->name)" required />
                        </div>

                        <!-- Plat Nomor -->
                        <div>
                            <x-input-label for="plate_number" :value="__('Nomor Lambung / Plat Nomor')" />
                            <x-text-input id="plate_number" class="block mt-1 w-full font-mono" type="text" name="plate_number" :value="old('plate_number', $vehicle->plate_number)" required />
                        </div>

                        <!-- Tipe -->
                        <div>
                            <x-input-label for="type" :value="__('Status Kepemilikan')" />
                            <select name="type" id="type" class="block mt-1 w-full border-gray-300 rounded-xl shadow-sm">
                                <option value="owned" {{ $vehicle->type == 'owned' ? 'selected' : '' }}>Milik Perusahaan</option>
                                <option value="rented" {{ $vehicle->type == 'rented' ? 'selected' : '' }}>Sewa (Rented)</option>
                            </select>
                        </div>

                        <!-- Foto -->
                        <div>
                            <x-input-label for="image" :value="__('Ganti Foto (Kosongkan jika tidak diubah)')" />
                            @if($vehicle->image)
                            <div class="mt-2 mb-2">
                                <img src="{{ asset('storage/' . $vehicle->image) }}" class="h-20 w-32 object-cover rounded-lg border">
                                <p class="text-xs text-gray-500 italic">Foto saat ini</p>
                            </div>
                            @endif
                            <input type="file" name="image" class="block mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-8 border-t pt-6">
                        <a href="{{ route('vehicles.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4 font-semibold">Batal</a>
                        <x-primary-button class="bg-indigo-600">Simpan Perubahan</x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>