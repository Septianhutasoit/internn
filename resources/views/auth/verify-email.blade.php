<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Email - FleetMaster Pro</title>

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

        .verify-wrapper {
            width: 100%;
            max-width: 500px;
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

        /* Main Card */
        .verify-card {
            background: #1a1a1a;
            border: 1px solid rgba(249, 115, 22, 0.2);
            border-radius: 1.5rem;
            padding: 2.5rem 2rem;
            box-shadow: 0 25px 50px -12px rgba(249, 115, 22, 0.25),
                0 0 0 1px rgba(249, 115, 22, 0.1) inset;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .verify-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #f97316, #ea580c, #c2410c);
        }

        /* Logo Area */
        .logo-area {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .logo-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 20px -5px rgba(249, 115, 22, 0.3);
        }

        .logo-icon i {
            font-size: 1.8rem;
            color: white;
        }

        .logo-text h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            line-height: 1.2;
        }

        .logo-text p {
            font-size: 0.8rem;
            color: #f97316;
            letter-spacing: 0.5px;
        }

        /* Icon Circle */
        .icon-circle {
            width: 80px;
            height: 80px;
            background: rgba(249, 115, 22, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            border: 2px solid rgba(249, 115, 22, 0.3);
        }

        .icon-circle i {
            font-size: 2.5rem;
            color: #f97316;
        }

        /* Title */
        .verify-title {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .verify-title h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
        }

        .verify-title p {
            font-size: 1rem;
            color: #9ca3af;
        }

        /* Message Box */
        .message-box {
            background: rgba(249, 115, 22, 0.05);
            border: 1px solid rgba(249, 115, 22, 0.15);
            border-radius: 1rem;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            color: #d1d5db;
            font-size: 0.95rem;
            line-height: 1.6;
            text-align: center;
        }

        .message-box i {
            color: #f97316;
            margin-right: 0.5rem;
        }

        /* Success Message */
        .success-message {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: 1rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
            color: #10b981;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .success-message i {
            font-size: 1.2rem;
        }

        /* Button Container */
        .button-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin: 2rem 0 1.5rem;
        }

        /* Primary Button */
        .btn-primary {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: white;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            border-radius: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(249, 115, 22, 0.5);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        /* Secondary Button (Logout) */
        .btn-secondary {
            width: 100%;
            padding: 1rem;
            background: transparent;
            color: #f97316;
            font-weight: 600;
            font-size: 1rem;
            border: 2px solid rgba(249, 115, 22, 0.3);
            border-radius: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .btn-secondary:hover {
            background: rgba(249, 115, 22, 0.1);
            border-color: #f97316;
            transform: translateY(-2px);
        }

        /* Email Highlight */
        .email-highlight {
            color: #f97316;
            font-weight: 600;
            background: rgba(249, 115, 22, 0.1);
            padding: 0.2rem 0.5rem;
            border-radius: 0.5rem;
            display: inline-block;
        }

        /* Tips Box */
        .tips-box {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 1rem;
            padding: 1.25rem;
            margin-top: 1.5rem;
        }

        .tips-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #f97316;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }

        .tips-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .tips-list li {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #9ca3af;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }

        .tips-list li i {
            color: #f97316;
            font-size: 0.8rem;
        }

        /* Support Link */
        .support-link {
            text-align: center;
            margin-top: 1rem;
        }

        .support-link a {
            color: #f97316;
            font-size: 0.85rem;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .support-link a:hover {
            color: #fbbf24;
        }

        /* Social Proof */
        .social-proof {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #404040;
        }

        .proof-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            color: #9ca3af;
        }

        .proof-item i {
            color: #f97316;
            font-size: 1rem;
        }

        /* Footer */
        .footer-text {
            text-align: center;
            color: #6b7280;
            font-size: 0.75rem;
            margin-top: 1.5rem;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .verify-wrapper {
                padding: 0.5rem;
            }

            .verify-card {
                padding: 1.5rem;
            }

            .logo-icon {
                width: 48px;
                height: 48px;
            }

            .logo-icon i {
                font-size: 1.5rem;
            }

            .logo-text h2 {
                font-size: 1.5rem;
            }

            .verify-title h3 {
                font-size: 1.5rem;
            }

            .icon-circle {
                width: 64px;
                height: 64px;
            }

            .icon-circle i {
                font-size: 2rem;
            }

            .social-proof {
                flex-direction: column;
                gap: 1rem;
            }
        }

        /* Selection */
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

    <!-- Verification Wrapper -->
    <div class="verify-wrapper" data-aos="fade-up" data-aos-duration="800">
        <!-- Main Card -->
        <div class="verify-card">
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

            <!-- Icon Circle -->
            <div class="icon-circle">
                <i class="fas fa-envelope-open-text"></i>
            </div>

            <!-- Title -->
            <div class="verify-title">
                <h3>Verifikasi Email</h3>
                <p>Verifikasi alamat email Anda untuk mengakses dashboard</p>
            </div>

            <!-- Main Message -->
            <div class="message-box">
                <i class="fas fa-info-circle"></i>
                {{ __('Terima kasih telah mendaftar! Sebelum memulai, verifikasi alamat email Anda dengan mengklik tautan yang telah kami kirimkan ke email Anda.') }}
            </div>

            <!-- Success Message -->
            @if (session('status') == 'verification-link-sent')
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                <span>{{ __('Tautan verifikasi baru telah dikirim ke email Anda.') }}</span>
            </div>
            @endif

            <!-- Button Container -->
            <div class="button-container">
                <!-- Resend Verification Form -->
                <form method="POST" action="{{ route('verification.send') }}" class="w-full">
                    @csrf
                    <button type="submit" class="btn-primary" id="resendButton">
                        <i class="fas fa-paper-plane"></i>
                        {{ __('Kirim Ulang Email Verifikasi') }}
                    </button>
                </form>

                <!-- Logout Form -->
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="btn-secondary">
                        <i class="fas fa-sign-out-alt"></i>
                        {{ __('Keluar') }}
                    </button>
                </form>
            </div>

            <!-- Tips Box -->
            <div class="tips-box">
                <div class="tips-title">
                    <i class="fas fa-lightbulb"></i>
                    <span>Tips:</span>
                </div>
                <ul class="tips-list">
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Periksa folder <span class="email-highlight">Spam</span> atau <span class="email-highlight">Promosi</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Pastikan alamat email Anda benar
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Tunggu 1-2 menit sebelum mengirim ulang
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Tambahkan <span class="email-highlight">noreply@fleetmaster.com</span> ke kontak
                    </li>
                </ul>
            </div>

            <!-- Support Link -->
            <div class="support-link">
                <a href="#">
                    <i class="fas fa-headset"></i>
                    Hubungi Support
                </a>
            </div>

            <!-- Social Proof -->
            <div class="social-proof">
                <div class="proof-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Aman & Terpercaya</span>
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

        // Simple Resend Button Handler - tanpa cooldown timer yang kompleks
        const resendForm = document.querySelector('form[action="{{ route('
            verification.send ') }}"]');
        const resendButton = document.getElementById('resendButton');

        if (resendForm && resendButton) {
            resendForm.addEventListener('submit', function() {
                resendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
                resendButton.disabled = true;

                // Form akan submit secara normal
                return true;
            });
        }

        // Auto-hide success message after 8 seconds
        const successMessage = document.querySelector('.success-message');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.transition = 'opacity 0.5s ease';
                successMessage.style.opacity = '0';
                setTimeout(() => {
                    successMessage.style.display = 'none';
                }, 500);
            }, 8000);
        }
    </script>
</body>

</html>