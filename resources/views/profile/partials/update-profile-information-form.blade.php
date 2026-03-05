<section class="space-y-6">
    <header class="bg-gradient-to-r from-orange-50 to-amber-50 p-6 rounded-2xl border border-orange-100">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center text-white shadow-lg shadow-orange-200">
                <i class="fas fa-user-circle text-xl"></i>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    {{ __('Informasi Profil') }}
                    <span class="px-2 py-0.5 bg-orange-100 text-orange-600 text-xs font-semibold rounded-full">Personal</span>
                </h2>
                <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                    {{ __("Perbarui informasi profil dan alamat email akun Anda.") }}
                </p>
            </div>
        </div>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Name Field -->
        <div class="space-y-2">
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-sm font-semibold text-gray-700" />
            <div class="relative">
                <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                <x-text-input
                    id="name"
                    name="name"
                    type="text"
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                    :value="old('name', $user->name)"
                    placeholder="Masukkan nama lengkap Anda"
                    required
                    autofocus
                    autocomplete="name" />
            </div>
            <x-input-error class="mt-2 text-xs text-red-500" :messages="$errors->get('name')" />
        </div>

        <!-- Email Field -->
        <div class="space-y-2">
            <x-input-label for="email" :value="__('Alamat Email')" class="text-sm font-semibold text-gray-700" />
            <div class="relative">
                <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                <x-text-input
                    id="email"
                    name="email"
                    type="email"
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                    :value="old('email', $user->email)"
                    placeholder="nama@email.com"
                    required
                    autocomplete="username" />
            </div>
            <x-input-error class="mt-2 text-xs text-red-500" :messages="$errors->get('email')" />

            <!-- Email Verification Status -->
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mt-4 bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-yellow-800 mb-2">
                            {{ __('Email Anda belum terverifikasi.') }}
                        </p>
                        <button
                            form="send-verification"
                            class="inline-flex items-center gap-2 text-xs font-semibold text-yellow-700 bg-yellow-100 px-4 py-2 rounded-lg hover:bg-yellow-200 transition-colors">
                            <i class="fas fa-paper-plane"></i>
                            {{ __('Kirim ulang email verifikasi') }}
                        </button>
                    </div>
                </div>

                @if (session('status') === 'verification-link-sent')
                <div class="mt-3 flex items-center gap-2 text-sm text-green-600 bg-green-50 p-3 rounded-lg">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ __('Tautan verifikasi baru telah dikirim ke email Anda.') }}</span>
                </div>
                @endif
            </div>
            @endif
        </div>

        <!-- Additional Info Card -->
        <div class="bg-gradient-to-r from-orange-50 to-amber-50 rounded-xl p-4 border border-orange-100">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-gray-700">{{ __('Keamanan Akun') }}</h4>
                    <p class="text-xs text-gray-500 mt-0.5">{{ __('Pastikan email Anda selalu terverifikasi untuk keamanan akun.') }}</p>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex flex-col sm:flex-row items-center gap-4 pt-4 border-t border-gray-100">
            <button type="submit"
                class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-all duration-300 shadow-lg shadow-orange-200 group order-2 sm:order-1">
                <i class="fas fa-save mr-2 group-hover:scale-110 transition-transform"></i>
                {{ __('Simpan Perubahan') }}
            </button>

            @if (session('status') === 'profile-updated')
            <div x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 3000)"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform scale-90"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-90"
                class="w-full sm:w-auto flex items-center justify-center gap-2 px-4 py-3 bg-green-100 text-green-700 rounded-xl shadow-sm order-1 sm:order-2">
                <i class="fas fa-check-circle"></i>
                <span class="text-sm font-medium">{{ __('Profil berhasil diperbarui!') }}</span>
            </div>
            @endif
        </div>
    </form>

    <!-- Last Updated Info -->
    @if($user->updated_at)
    <div class="flex items-center justify-end gap-2 text-xs text-gray-400">
        <i class="fas fa-clock"></i>
        <span>{{ __('Terakhir diperbarui:') }} {{ $user->updated_at->diffForHumans() }}</span>
    </div>
    @endif
</section>

<!-- Custom Styles -->
<style>
    /* Animasi untuk success message */
    [x-cloak] {
        display: none !important;
    }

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
</style>