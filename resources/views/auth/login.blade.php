<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - FleetMaster Pro</title>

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

        .login-wrapper {
            width: 100%;
            max-width: 420px;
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
        .login-card {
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

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #f97316, #ea580c, #c2410c);
            border-radius: 4px 4px 0 0;
        }

        .login-card:hover {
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

        /* Session Status */
        .session-status {
            background: rgba(249, 115, 22, 0.1);
            border: 1px solid rgba(249, 115, 22, 0.3);
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1.25rem;
            color: #f97316;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .session-status i {
            font-size: 1rem;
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

        /* Remember Me Checkbox */
        .remember-checkbox {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 1rem 0 1.25rem;
            cursor: pointer;
        }

        .remember-checkbox input[type="checkbox"] {
            width: 1rem;
            height: 1rem;
            border-radius: 0.25rem;
            border: 1px solid #404040;
            background: #262626;
            cursor: pointer;
            accent-color: #f97316;
        }

        .remember-checkbox span {
            font-size: 0.85rem;
            color: #a3a3a3;
        }

        /* Submit Button - Compact */
        .submit-btn {
            width: 100%;
            padding: 0.8rem;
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

        /* Forgot Password Link */
        .forgot-password {
            text-align: right;
            margin: 0.5rem 0 0.25rem;
        }

        .forgot-password a {
            color: #f97316;
            font-size: 0.8rem;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: #fbbf24;
        }

        /* Register Link */
        .register-link {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.85rem;
            color: #a3a3a3;
        }

        .register-link a {
            color: #f97316;
            text-decoration: none;
            font-weight: 500;
            margin-left: 0.25rem;
        }

        .register-link a:hover {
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

        /* Social Proof - Compact */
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

        /* Responsive */
        @media (max-width: 480px) {
            .login-wrapper {
                padding: 0.5rem;
            }

            .login-card {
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

    <!-- Login Wrapper -->
    <div class="login-wrapper" data-aos="fade-up" data-aos-duration="800">
        <!-- Main Card -->
        <div class="login-card">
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

            <!-- Session Status -->
            @if (session('status'))
            <div class="session-status">
                <i class="fas fa-check-circle"></i>
                {{ session('status') }}
            </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <!-- Email Field -->
                <div class="input-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email"
                        id="email"
                        name="email"
                        class="custom-input"
                        placeholder="Alamat Email"
                        value="{{ old('email') }}"
                        required
                        autofocus>
                    @error('email')
                    <p class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Password Field -->
                <div class="input-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password"
                        id="password"
                        name="password"
                        class="custom-input"
                        placeholder="Kata Sandi"
                        required>
                    @error('password')
                    <p class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Forgot Password Link -->
                @if (Route::has('password.request'))
                <div class="forgot-password">
                    <a href="{{ route('password.request') }}">
                        <i class="fas fa-key mr-1"></i>
                        Lupa Kata Sandi?
                    </a>
                </div>
                @endif

                <!-- Remember Me Checkbox -->
                <label class="remember-checkbox">
                    <input type="checkbox" name="remember" id="remember_me">
                    <span>Ingat saya</span>
                </label>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    Masuk
                </button>

                <!-- Register Link -->
                <div class="register-link">
                    Belum punya akun?
                    <a href="{{ route('register') }}">Daftar Sekarang</a>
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

        // Form Validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            if (!email) {
                e.preventDefault();
                alert('Email tidak boleh kosong!');
                return;
            }

            if (!password) {
                e.preventDefault();
                alert('Kata sandi tidak boleh kosong!');
                return;
            }

            // Optional: Email format validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Format email tidak valid!');
                return;
            }
        });

        // Optional: Show/Hide Password
        // Bisa ditambahkan fitur show/hide password jika diinginkan
    </script>
</body>

</html>