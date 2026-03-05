<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password - FleetMaster Pro</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Custom Styles */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0a0a0a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .reset-wrapper {
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
            padding: 1rem;
            position: relative;
        }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .bg-ornament {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
        }

        .ornament-1 {
            width: 400px;
            height: 400px;
            top: -100px;
            left: -100px;
            background: #f97316;
            animation: float 20s ease-in-out infinite;
        }

        .ornament-2 {
            width: 500px;
            height: 500px;
            bottom: -150px;
            right: -100px;
            background: #ea580c;
            animation: float 25s ease-in-out infinite reverse;
        }

        .ornament-3 {
            width: 300px;
            height: 300px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #c2410c;
            animation: float 15s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(30px, -30px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
        }

        /* Main Card - Compact Design */
        .reset-card {
            background: #1a1a1a;
            border: 1px solid rgba(249, 115, 22, 0.2);
            border-radius: 1.5rem;
            padding: 2rem 1.75rem;
            box-shadow: 0 25px 50px -12px rgba(249, 115, 22, 0.25),
                0 0 0 1px rgba(249, 115, 22, 0.1) inset;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .reset-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #f97316, #ea580c, #c2410c);
            border-radius: 4px 4px 0 0;
        }

        .reset-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 30px 60px -12px rgba(249, 115, 22, 0.3),
                0 0 0 1px rgba(249, 115, 22, 0.2) inset;
        }

        /* Logo Area - Compact */
        .logo-area {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 20px -5px rgba(249, 115, 22, 0.3);
        }

        .logo-icon i {
            font-size: 1.5rem;
            color: white;
        }

        .logo-text h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            line-height: 1.2;
        }

        .logo-text p {
            font-size: 0.7rem;
            color: #f97316;
            letter-spacing: 0.5px;
        }

        /* Title */
        .page-title {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .page-title h3 {
            font-size: 1.3rem;
            font-weight: 600;
            color: white;
            margin-bottom: 0.25rem;
        }

        .page-title p {
            font-size: 0.8rem;
            color: #9ca3af;
        }

        /* Input Fields - Compact */
        .input-group {
            position: relative;
            margin-bottom: 1.25rem;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #f97316;
            font-size: 0.9rem;
            z-index: 10;
            transition: all 0.3s ease;
        }

        .custom-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.8rem;
            background: #262626;
            border: 1px solid #404040;
            border-radius: 1rem;
            font-size: 0.9rem;
            color: white;
            transition: all 0.3s ease;
        }

        .custom-input:focus {
            outline: none;
            border-color: #f97316;
            background: #2d2d2d;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }

        .custom-input:focus+.input-icon {
            color: #fbbf24;
        }

        .custom-input::placeholder {
            color: #6b7280;
            font-size: 0.85rem;
        }

        /* Password Strength Meter */
        .password-strength {
            margin-top: 0.25rem;
            height: 4px;
            background: #404040;
            border-radius: 2px;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0;
            transition: all 0.3s ease;
        }

        .strength-weak {
            background: #ef4444;
            width: 33.33%;
        }

        .strength-medium {
            background: #f97316;
            width: 66.66%;
        }

        .strength-strong {
            background: #10b981;
            width: 100%;
        }

        .strength-text {
            font-size: 0.7rem;
            margin-top: 0.15rem;
            text-align: right;
        }

        /* Password Match Indicator */
        .password-match {
            font-size: 0.7rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        /* Caps Lock Warning */
        .caps-warning {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 0.5rem;
            padding: 0.5rem;
            margin-top: 0.25rem;
            font-size: 0.7rem;
            color: #ef4444;
        }

        .caps-warning i {
            font-size: 0.8rem;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 0.85rem;
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: white;
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            border-radius: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(249, 115, 22, 0.5);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Back to Login Link */
        .back-link {
            text-align: center;
            margin-top: 1.25rem;
        }

        .back-link a {
            color: #f97316;
            font-size: 0.85rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.3s ease;
        }

        .back-link a:hover {
            color: #fbbf24;
        }

        /* Error Messages */
        .error-message {
            color: #ef4444;
            font-size: 0.7rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        /* Info Box */
        .info-box {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            background: rgba(249, 115, 22, 0.03);
            border-radius: 0.75rem;
            padding: 0.75rem;
            margin-top: 1rem;
            border: 1px solid rgba(249, 115, 22, 0.1);
        }

        .info-box i {
            color: #f97316;
            font-size: 1rem;
            margin-top: 0.1rem;
        }

        .info-box p {
            color: #9ca3af;
            font-size: 0.75rem;
            line-height: 1.4;
        }

        /* Social Proof */
        .social-proof {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid #404040;
        }

        .proof-item {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.7rem;
            color: #9ca3af;
        }

        .proof-item i {
            color: #f97316;
            font-size: 0.8rem;
        }

        /* Footer */
        .footer-text {
            text-align: center;
            color: #6b7280;
            font-size: 0.7rem;
            margin-top: 1rem;
        }

        /* Hidden Token */
        .hidden-token {
            display: none;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .reset-wrapper {
                padding: 0.5rem;
            }

            .reset-card {
                padding: 1.5rem;
            }

            .logo-icon {
                width: 40px;
                height: 40px;
            }

            .logo-icon i {
                font-size: 1.2rem;
            }

            .logo-text h2 {
                font-size: 1.3rem;
            }
        }

        /* Dark Mode Optimization */
        ::selection {
            background: #f97316;
            color: white;
        }
    </style>
</head>

<body>
    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="bg-ornament ornament-1"></div>
        <div class="bg-ornament ornament-2"></div>
        <div class="bg-ornament ornament-3"></div>
    </div>

    <!-- Reset Password Wrapper -->
    <div class="reset-wrapper" data-aos="fade-up" data-aos-duration="800">
        <!-- Main Card -->
        <div class="reset-card">
            <!-- Logo Area -->
            <div class="logo-area">
                <div class="logo-icon">
                    <i class="fas fa-truck-fast"></i>
                </div>
                <div class="logo-text">
                    <h2>FleetMaster</h2>
                    <p>Manajemen Armada</p>
                </div>
            </div>

            <!-- Page Title -->
            <div class="page-title">
                <h3>Reset Password</h3>
                <p>Buat password baru untuk akun Anda</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('password.store') }}" id="resetForm">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Field (Read-only style) -->
                <div class="input-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email"
                        id="email"
                        name="email"
                        class="custom-input"
                        placeholder="Alamat Email"
                        value="{{ old('email', $request->email) }}"
                        required
                        readonly
                        style="background: #1f1f1f; color: #9ca3af; cursor: not-allowed;">
                </div>

                <!-- New Password Field -->
                <div class="input-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password"
                        id="password"
                        name="password"
                        class="custom-input"
                        placeholder="Password Baru"
                        required
                        autofocus>

                    <!-- Password Strength Meter -->
                    <div class="password-strength">
                        <div id="strengthBar" class="strength-bar"></div>
                    </div>
                    <p id="strengthText" class="strength-text text-gray-400"></p>

                    @error('password')
                    <p class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Confirm Password Field -->
                <div class="input-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="custom-input"
                        placeholder="Konfirmasi Password Baru"
                        required>

                    <!-- Password Match Indicator -->
                    <div id="passwordMatch" class="password-match hidden"></div>

                    @error('password_confirmation')
                    <p class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Caps Lock Warning -->
                <div id="capsWarning" class="caps-warning hidden">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Caps Lock dalam keadaan aktif!</span>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn">
                    <i class="fas fa-sync-alt"></i>
                    Reset Password
                </button>

                <!-- Back to Login Link -->
                <div class="back-link">
                    <a href="{{ route('login') }}">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Halaman Login
                    </a>
                </div>

                <!-- Info Box -->
                <div class="info-box">
                    <i class="fas fa-info-circle"></i>
                    <p>
                        Password baru harus minimal 8 karakter dan mengandung kombinasi huruf besar, huruf kecil, angka, dan simbol untuk keamanan maksimal.
                    </p>
                </div>
            </form>

            <!-- Social Proof -->
            <div class="social-proof">
                <div class="proof-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Aman</span>
                </div>
                <div class="proof-item">
                    <i class="fas fa-bolt"></i>
                    <span>Cepat</span>
                </div>
                <div class="proof-item">
                    <i class="fas fa-headset"></i>
                    <span>Support 24/7</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <p class="footer-text">
            &copy; {{ date('Y') }} FleetMaster Pro. All rights reserved.
        </p>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init();

        // Password Strength Checker
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;

            // Criteria
            if (password.length >= 8) strength++;
            if (password.length >= 12) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;

            // Update UI
            if (password.length === 0) {
                strengthBar.className = 'strength-bar';
                strengthText.textContent = '';
            } else if (strength <= 2) {
                strengthBar.className = 'strength-bar strength-weak';
                strengthText.textContent = 'Lemah';
                strengthText.className = 'strength-text text-red-400';
            } else if (strength <= 4) {
                strengthBar.className = 'strength-bar strength-medium';
                strengthText.textContent = 'Sedang';
                strengthText.className = 'strength-text text-orange-400';
            } else {
                strengthBar.className = 'strength-bar strength-strong';
                strengthText.textContent = 'Kuat';
                strengthText.className = 'strength-text text-green-400';
            }
        });

        // Password Match Checker
        const confirmInput = document.getElementById('password_confirmation');
        const matchIndicator = document.getElementById('passwordMatch');

        function checkMatch() {
            const password = passwordInput.value;
            const confirm = confirmInput.value;

            if (confirm.length > 0) {
                matchIndicator.classList.remove('hidden');
                if (password === confirm) {
                    matchIndicator.innerHTML = '<i class="fas fa-check-circle text-green-500"></i> <span class="text-green-500">Password cocok</span>';
                } else {
                    matchIndicator.innerHTML = '<i class="fas fa-times-circle text-red-500"></i> <span class="text-red-500">Password tidak cocok</span>';
                }
            } else {
                matchIndicator.classList.add('hidden');
            }
        }

        passwordInput.addEventListener('input', checkMatch);
        confirmInput.addEventListener('input', checkMatch);

        // Caps Lock Detection
        const capsWarning = document.getElementById('capsWarning');

        passwordInput.addEventListener('keyup', function(e) {
            const capsLockOn = e.getModifierState && e.getModifierState('CapsLock');
            capsWarning.classList.toggle('hidden', !capsLockOn);
        });

        confirmInput.addEventListener('keyup', function(e) {
            const capsLockOn = e.getModifierState && e.getModifierState('CapsLock');
            capsWarning.classList.toggle('hidden', !capsLockOn);
        });

        // Show/Hide Password Toggle
        function addTogglePassword(inputId, groupSelector) {
            const input = document.getElementById(inputId);
            const group = input.closest(groupSelector);

            if (group) {
                const toggleBtn = document.createElement('button');
                toggleBtn.type = 'button';
                toggleBtn.className = 'absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-orange-500 transition-colors';
                toggleBtn.innerHTML = '<i class="fas fa-eye"></i>';

                toggleBtn.addEventListener('click', function() {
                    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                    input.setAttribute('type', type);
                    this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
                });

                group.appendChild(toggleBtn);
            }
        }

        // Add toggle to password fields
        addTogglePassword('password', '.input-group');
        addTogglePassword('password_confirmation', '.input-group');

        // Form Validation
        document.getElementById('resetForm').addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const confirm = confirmInput.value;
            const email = document.getElementById('email').value.trim();

            if (!email) {
                e.preventDefault();
                alert('Email tidak valid!');
                return;
            }

            if (!password) {
                e.preventDefault();
                alert('Password baru tidak boleh kosong!');
                return;
            }

            if (password.length < 8) {
                e.preventDefault();
                alert('Password minimal 8 karakter!');
                return;
            }

            if (password !== confirm) {
                e.preventDefault();
                alert('Password tidak cocok!');
                return;
            }

            // Optional: Password strength validation
            const hasNumber = /[0-9]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasUpper = /[A-Z]/.test(password);
            const hasSpecial = /[^a-zA-Z0-9]/.test(password);

            if (!(hasNumber && hasLower && hasUpper && hasSpecial)) {
                e.preventDefault();
                alert('Password harus mengandung huruf besar, huruf kecil, angka, dan simbol!');
                return;
            }
        });

        // Prevent form resubmission
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
</body>

</html>