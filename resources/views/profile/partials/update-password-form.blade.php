<section class="space-y-6">
    <header class="bg-gradient-to-r from-orange-50 to-yellow-50 p-6 rounded-2xl border border-orange-100">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-500 to-yellow-500 flex items-center justify-center text-white shadow-lg shadow-orange-200">
                <i class="fas fa-lock text-xl"></i>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    {{ __('Perbarui Password') }}
                    <span class="px-2 py-0.5 bg-orange-100 text-orange-600 text-xs font-semibold rounded-full">Keamanan</span>
                </h2>
                <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                    {{ __('Pastikan akun Anda menggunakan kata sandi yang panjang dan acak untuk tetap aman.') }}
                </p>
            </div>
        </div>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div class="space-y-2">
            <x-input-label for="update_password_current_password" :value="__('Kata Sandi Saat Ini')" class="text-sm font-semibold text-gray-700" />
            <div class="relative">
                <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                <x-text-input
                    id="update_password_current_password"
                    name="current_password"
                    type="password"
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                    placeholder="Masukkan kata sandi saat ini"
                    autocomplete="current-password" />
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-xs text-red-500" />
        </div>

        <!-- New Password -->
        <div class="space-y-2">
            <x-input-label for="update_password_password" :value="__('Kata Sandi Baru')" class="text-sm font-semibold text-gray-700" />
            <div class="relative">
                <i class="fas fa-key absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                <x-text-input
                    id="update_password_password"
                    name="password"
                    type="password"
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                    placeholder="Masukkan kata sandi baru"
                    autocomplete="new-password" />
            </div>

            <!-- Password Strength Indicator -->
            <div class="mt-2">
                <div class="flex gap-1 h-1.5">
                    <div id="strength-bar-1" class="flex-1 rounded-l-full bg-gray-200 transition-all"></div>
                    <div id="strength-bar-2" class="flex-1 bg-gray-200 transition-all"></div>
                    <div id="strength-bar-3" class="flex-1 bg-gray-200 transition-all"></div>
                    <div id="strength-bar-4" class="flex-1 rounded-r-full bg-gray-200 transition-all"></div>
                </div>
                <p id="strength-text" class="text-xs text-gray-500 mt-1"></p>
            </div>

            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-xs text-red-500" />
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2">
            <x-input-label for="update_password_password_confirmation" :value="__('Konfirmasi Kata Sandi Baru')" class="text-sm font-semibold text-gray-700" />
            <div class="relative">
                <i class="fas fa-check-circle absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
                <x-text-input
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                    placeholder="Konfirmasi kata sandi baru"
                    autocomplete="new-password" />
            </div>

            <!-- Password Match Indicator -->
            <div id="password-match" class="text-xs mt-1 hidden">
                <i class="fas fa-check-circle text-green-500 mr-1"></i>
                <span class="text-green-500">Kata sandi cocok</span>
            </div>

            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-xs text-red-500" />
        </div>

        <!-- Password Requirements -->
        <div class="bg-orange-50 border border-orange-100 rounded-xl p-4">
            <h4 class="text-sm font-semibold text-orange-700 mb-2 flex items-center gap-2">
                <i class="fas fa-shield-alt"></i>
                {{ __('Kriteria Kata Sandi:') }}
            </h4>
            <ul class="text-xs text-gray-600 space-y-1.5">
                <li class="flex items-center gap-2">
                    <i class="fas fa-circle text-orange-500 text-[6px]"></i>
                    <span>Minimal 8 karakter</span>
                </li>
                <li class="flex items-center gap-2">
                    <i class="fas fa-circle text-orange-500 text-[6px]"></i>
                    <span>Mengandung huruf besar (A-Z)</span>
                </li>
                <li class="flex items-center gap-2">
                    <i class="fas fa-circle text-orange-500 text-[6px]"></i>
                    <span>Mengandung huruf kecil (a-z)</span>
                </li>
                <li class="flex items-center gap-2">
                    <i class="fas fa-circle text-orange-500 text-[6px]"></i>
                    <span>Mengandung angka (0-9)</span>
                </li>
                <li class="flex items-center gap-2">
                    <i class="fas fa-circle text-orange-500 text-[6px]"></i>
                    <span>Mengandung simbol (@$!%*?&)</span>
                </li>
            </ul>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center gap-4 pt-4">
            <button type="submit"
                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-all duration-300 shadow-lg shadow-orange-200 group">
                <i class="fas fa-save mr-2 group-hover:scale-110 transition-transform"></i>
                {{ __('Simpan Password') }}
            </button>

            @if (session('status') === 'password-updated')
            <div x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 3000)"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform scale-90"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-90"
                class="flex items-center gap-2 px-4 py-2 bg-green-100 text-green-700 rounded-lg shadow-sm">
                <i class="fas fa-check-circle"></i>
                <span class="text-sm font-medium">{{ __('Password berhasil diperbarui!') }}</span>
            </div>
            @endif
        </div>
    </form>
</section>

<!-- JavaScript untuk Password Strength & Match -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const newPassword = document.getElementById('update_password_password');
        const confirmPassword = document.getElementById('update_password_password_confirmation');
        const strengthBars = [
            document.getElementById('strength-bar-1'),
            document.getElementById('strength-bar-2'),
            document.getElementById('strength-bar-3'),
            document.getElementById('strength-bar-4')
        ];
        const strengthText = document.getElementById('strength-text');
        const matchIndicator = document.getElementById('password-match');

        // Password Strength Checker
        function checkPasswordStrength(password) {
            let strength = 0;

            // Length check
            if (password.length >= 8) strength++;
            if (password.length >= 12) strength++;

            // Complexity checks
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;

            return Math.min(strength, 4);
        }

        // Update Strength Bars
        function updateStrengthBars(password) {
            const strength = checkPasswordStrength(password);

            // Reset all bars
            strengthBars.forEach(bar => {
                bar.className = 'flex-1 bg-gray-200 transition-all';
            });

            if (password.length === 0) {
                strengthText.textContent = '';
                return;
            }

            // Set colors based on strength
            const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-500'];
            const messages = ['Sangat Lemah', 'Lemah', 'Sedang', 'Kuat', 'Sangat Kuat'];

            for (let i = 0; i < strength; i++) {
                strengthBars[i].className = `flex-1 ${colors[Math.min(i, 3)]} transition-all`;
                if (i === 0) strengthBars[i].className += ' rounded-l-full';
                if (i === 3) strengthBars[i].className += ' rounded-r-full';
            }

            strengthText.textContent = messages[strength];
            strengthText.className = `text-xs mt-1 ${
                strength <= 1 ? 'text-red-500' :
                strength <= 2 ? 'text-orange-500' :
                strength <= 3 ? 'text-yellow-500' :
                'text-green-500'
            }`;
        }

        // Password Match Checker
        function checkPasswordMatch() {
            const password = newPassword.value;
            const confirm = confirmPassword.value;

            if (confirm.length > 0) {
                if (password === confirm) {
                    matchIndicator.classList.remove('hidden');
                    matchIndicator.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-1"></i><span class="text-green-500">Kata sandi cocok</span>';
                } else {
                    matchIndicator.classList.remove('hidden');
                    matchIndicator.innerHTML = '<i class="fas fa-times-circle text-red-500 mr-1"></i><span class="text-red-500">Kata sandi tidak cocok</span>';
                }
            } else {
                matchIndicator.classList.add('hidden');
            }
        }

        // Event Listeners
        newPassword.addEventListener('input', function() {
            updateStrengthBars(this.value);
            checkPasswordMatch();
        });

        confirmPassword.addEventListener('input', checkPasswordMatch);
    });
</script>

<!-- Custom Styles -->
<style>
    /* Transisi halus untuk strength bars */
    .strength-bar-transition {
        transition: all 0.3s ease;
    }

    /* Animasi untuk success message */
    [x-cloak] {
        display: none !important;
    }
</style>