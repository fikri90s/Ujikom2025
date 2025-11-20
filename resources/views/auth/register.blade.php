<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Hotel Ujikom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1a4b8c;
            --deep-blue: #0a2a53;
            --light-blue: #e8f2ff;
            --accent-gold: #d4af37;
            --light-gold: #f8f3e6;
            --pure-white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.95);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg,
                rgba(10, 42, 83, 0.9) 0%,
                rgba(26, 75, 140, 0.85) 50%,
                rgba(10, 42, 83, 0.9) 100%),
                url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            position: relative;
            overflow: hidden;
        }

        /* Luxury Background Overlay */
        .luxury-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                linear-gradient(45deg, transparent 49.5%, rgba(212, 175, 55, 0.03) 50%, transparent 50.5%),
                linear-gradient(-45deg, transparent 49.5%, rgba(212, 175, 55, 0.03) 50%, transparent 50.5%),
                radial-gradient(ellipse at center, transparent 0%, rgba(10, 42, 83, 0.4) 100%),
                radial-gradient(circle at 20% 80%, rgba(212, 175, 55, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 80% 20%, rgba(212, 175, 55, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 40% 40%, rgba(26, 75, 140, 0.15) 0%, transparent 50%);
            background-size: 60px 60px, 60px 60px, 100% 100%, 100% 100%, 100% 100%, 100% 100%;
            z-index: 0;
            animation: backgroundShift 20s ease-in-out infinite;
        }

        @keyframes backgroundShift {
            0%, 100% {
                background-position: 0 0, 0 0, center, 20% 80%, 80% 20%, 40% 40%;
            }
            50% {
                background-position: 30px 30px, 30px 30px, center, 25% 75%, 75% 25%, 45% 45%;
            }
        }

        /* Premium Container */
        .register-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            z-index: 2;
        }

        /* Luxury Card */
        .luxury-card {
            background: var(--glass-bg);
            border-radius: 24px;
            padding: 35px 30px;
            box-shadow:
                0 25px 50px -12px rgba(0, 0, 0, 0.25),
                0 0 0 1px rgba(255, 255, 255, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .luxury-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg,
                transparent,
                var(--accent-gold),
                transparent);
        }

        /* Header Section */
        .brand-section {
            text-align: center;
            margin-bottom: 25px;
            position: relative;
        }

        .hotel-logo {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--deep-blue);
            letter-spacing: 1.5px;
            margin-bottom: 6px;
            position: relative;
            display: inline-block;
        }

        .hotel-logo::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 2px;
            background: var(--accent-gold);
        }

        .hotel-subtitle {
            font-size: 13px;
            color: #666;
            font-weight: 400;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 18px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px 14px 45px;
            border: 1.5px solid #e8e8e8;
            border-radius: 10px;
            background: var(--pure-white);
            font-size: 14px;
            font-weight: 400;
            color: #333;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow:
                0 4px 12px rgba(26, 75, 140, 0.15),
                0 0 0 3px rgba(26, 75, 140, 0.1);
            transform: translateY(-1px);
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-blue);
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus + .input-icon {
            color: var(--accent-gold);
        }

        /* Premium Button */
        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary-blue), var(--deep-blue));
            border: none;
            border-radius: 10px;
            color: var(--pure-white);
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(26, 75, 140, 0.3);
            margin-top: 10px;
        }

        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent);
            transition: left 0.6s;
        }

        .btn-register:hover::before {
            left: 100%;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(26, 75, 140, 0.4);
        }

        /* Links */
        .auth-links {
            text-align: center;
            margin-top: 20px;
        }

        .login-link {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
            font-size: 14px;
        }

        .login-link:hover {
            color: var(--deep-blue);
            text-decoration: underline;
        }

        /* Luxury Badge */
        .luxury-badge {
            position: absolute;
            top: -8px;
            right: 25px;
            background: linear-gradient(135deg, var(--accent-gold), #b8941f);
            color: var(--deep-blue);
            padding: 5px 14px;
            border-radius: 18px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
        }

        /* Floating Elements */
        .floating-elements {
            position: fixed;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .floating-elements div {
            position: absolute;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            animation: float 20s linear infinite;
        }

        .floating-elements div:nth-child(1) {
            width: 100px;
            height: 100px;
            top: 15%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-elements div:nth-child(2) {
            width: 70px;
            height: 70px;
            top: 70%;
            left: 85%;
            animation-delay: -5s;
            animation-duration: 25s;
        }

        .floating-elements div:nth-child(3) {
            width: 50px;
            height: 50px;
            top: 40%;
            left: 5%;
            animation-delay: -10s;
            animation-duration: 30s;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.8;
            }
            90% {
                opacity: 0.8;
            }
            100% {
                transform: translateY(-100px) rotate(720deg);
                opacity: 0;
            }
        }

        /* Animated Particles */
        .particles {
            position: fixed;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .particle {
            position: absolute;
            width: 2px;
            height: 2px;
            background: rgba(212, 175, 55, 0.6);
            border-radius: 50%;
            animation: particleFloat 8s linear infinite;
        }

        @keyframes particleFloat {
            0% {
                transform: translateY(100vh) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) translateX(100px);
                opacity: 0;
            }
        }

        /* Footer */
        .footer-text {
            text-align: center;
            margin-top: 20px;
            color: #888;
            font-size: 11px;
            letter-spacing: 0.5px;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .register-container {
                max-width: 360px;
                padding: 15px;
            }

            .luxury-card {
                padding: 25px 20px;
            }

            .hotel-logo {
                font-size: 22px;
            }

            .form-group {
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Luxury Background Overlay -->
    <div class="luxury-overlay"></div>

    <!-- Floating Elements -->
    <div class="floating-elements">
        <div></div>
        <div></div>
        <div></div>
    </div>

    <!-- Animated Particles -->
    <div class="particles" id="particles"></div>

    <div class="register-container">
        <div class="luxury-card">
            <div class="luxury-badge">PREMIUM</div>

            <div class="brand-section">
                <div class="hotel-logo">Crystal Blue Inn</div>
                <div class="hotel-subtitle">Create Your Account</div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Register Form -->
            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
                        <i class="input-icon fas fa-user"></i>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" name="no_telp" class="form-control" placeholder="Nomor Telepon" required>
                        <i class="input-icon fas fa-phone"></i>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="email" name="email" class="form-control" placeholder="Alamat Email" required>
                        <i class="input-icon fas fa-envelope"></i>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                        <i class="input-icon fas fa-lock"></i>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password" required>
                        <i class="input-icon fas fa-lock"></i>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus me-2"></i>Daftar Akun
                </button>

                <div class="auth-links">
                    <p class="mb-0" style="font-size: 14px; color: #666;">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="login-link">Sign In</a>
                    </p>
                </div>

                <div class="footer-text">
                    &copy; 2024 Crystal Blue Inn
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Create animated particles
        document.addEventListener('DOMContentLoaded', function() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 25;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';

                // Random properties
                const size = Math.random() * 2 + 1;
                const left = Math.random() * 100;
                const delay = Math.random() * 8;
                const duration = Math.random() * 10 + 8;

                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${left}vw`;
                particle.style.animationDelay = `${delay}s`;
                particle.style.animationDuration = `${duration}s`;

                particlesContainer.appendChild(particle);
            }
        });
    </script>
</body>
</html>
