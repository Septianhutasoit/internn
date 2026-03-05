<section class="space-y-6">
    <header class="bg-gradient-to-r from-red-50 to-orange-50 p-6 rounded-2xl border border-red-100">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-500 to-orange-500 flex items-center justify-center text-white shadow-lg shadow-red-200">
                <i class="fas fa-exclamation-triangle text-xl"></i>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    {{ __('Hapus Akun') }}
                    <span class="px-2 py-0.5 bg-red-100 text-red-600 text-xs font-semibold rounded-full">Berbahaya</span>
                </h2>
                <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                    {{ __('Setelah akun Anda dihapus, semua data dan sumber daya akan terhapus secara permanen. Sebelum menghapus akun, harap unduh data atau informasi yang ingin Anda pertahankan.') }}
                </p>
            </div>
        </div>
    </header>

    <div class="flex justify-end">
        <button
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-500 to-orange-500 border border-transparent rounded-xl font-bold text-sm text-white uppercase tracking-widest hover:from-red-600 hover:to-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-300 shadow-lg shadow-red-200 group">
            <i class="fas fa-trash-alt mr-2 group-hover:scale-110 transition-transform"></i>
            {{ __('Hapus Akun') }}
        </button>
    </div>

    <!-- Modal Konfirmasi Hapus Akun -->
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <div class="bg-white rounded-2xl overflow-hidden">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-red-500 to-orange-500 px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-white/20 flex items-center justify-center text-white">
                        <i class="fas fa-exclamation-triangle text-xl"></i>
                    </div>
                    <h2 class="text-lg font-bold text-white">
                        {{ __('Konfirmasi Hapus Akun') }}
                    </h2>
                </div>
            </div>

            <!-- Modal Body -->
            <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                @csrf
                @method('delete')

                <div class="space-y-4">
                    <!-- Warning Icon -->
                    <div class="flex justify-center">
                        <div class="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center text-red-500">
                            <i class="fas fa-exclamation-triangle text-4xl"></i>
                        </div>
                    </div>

                    <!-- Warning Message -->
                    <div class="text-center">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">
                            {{ __('Apakah Anda yakin ingin menghapus akun?') }}
                        </h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ __('Tindakan ini tidak dapat dibatalkan. Seluruh data akun Anda akan dihapus secara permanen dari sistem.') }}
                        </p>
                    </div>

                    <!-- Warning List -->
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mt-4">
                        <h4 class="text-sm font-semibold text-red-700 mb-2 flex items-center gap-2">
                            <i class="fas fa-info-circle"></i>
                            {{ __('Data yang akan dihapus:') }}
                        </h4>
                        <ul class="text-xs text-red-600 space-y-1.5 list-disc list-inside">
                            <li>{{ __('Informasi profil dan data pribadi') }}</li>
                            <li>{{ __('Riwayat pemesanan kendaraan') }}</li>
                            <li>{{ __('Data log aktivitas') }}</li>
                            <li>{{ __('Semua data terkait lainnya') }}</li>
                        </ul>
                    </div>

                    <!-- Password Confirmation -->
                    <div class="mt-6">
                        <x-input-label for="password" value="{{ __('Kata Sandi') }}" class="text-sm font-semibold text-gray-700 mb-2" />
                        <div class="relative">
                            <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <x-text-input
                                id="password"
                                name="password"
                                type="password"
                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                                placeholder="{{ __('Masukkan kata sandi untuk konfirmasi') }}" />
                        </div>
                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-xs text-red-500" />
                    </div>

                    <!-- Additional Warning -->
                    <p class="text-xs text-gray-500 italic mt-2">
                        <i class="fas fa-info-circle mr-1 text-orange-500"></i>
                        {{ __('Harap pastikan Anda telah mem-backup data penting sebelum melanjutkan.') }}
                    </p>
                </div>

                <!-- Modal Footer -->
                <div class="mt-8 flex flex-col sm:flex-row justify-end gap-3">
                    <button
                        type="button"
                        x-on:click="$dispatch('close')"
                        class="w-full sm:w-auto px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-all duration-300 flex items-center justify-center gap-2 order-2 sm:order-1">
                        <i class="fas fa-times"></i>
                        {{ __('Batal') }}
                    </button>

                    <button
                        type="submit"
                        class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-red-500 to-orange-500 text-white font-semibold rounded-xl hover:from-red-600 hover:to-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-300 shadow-lg shadow-red-200 flex items-center justify-center gap-2 order-1 sm:order-2 group">
                        <i class="fas fa-trash-alt group-hover:scale-110 transition-transform"></i>
                        {{ __('Hapus Akun Permanen') }}
                    </button>
                </div>
            </form>
        </div>
    </x-modal>
</section>

<!-- Custom Styles untuk Modal -->
<style>
    /* Animasi untuk modal */
    [x-cloak] {
        display: none !important;
    }

    /* Custom scrollbar */
    .overflow-y-auto::-webkit-scrollbar {
        width: 6px;
    }

    .overflow-y-auto::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #f97316, #ef4444);
        border-radius: 10px;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #ea580c, #dc2626);
    }
</style>