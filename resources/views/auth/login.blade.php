<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Pesawat</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, #060d1f 0%, #0a1628 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Pesawat Terbang */
        .plane {
            position: absolute;
            font-size: 60px;
            animation: flyAround 20s linear infinite;
            z-index: 0;
            opacity: 0.6;
        }

        @keyframes flyAround {
            0% {
                transform: translate(-100px, 100px) rotate(-10deg);
                opacity: 0;
            }
            10% {
                opacity: 0.6;
            }
            90% {
                opacity: 0.6;
            }
            100% {
                transform: translate(calc(100vw + 100px), -100px) rotate(10deg);
                opacity: 0;
            }
        }

        /* Pesawat kedua */
        .plane2 {
            position: absolute;
            font-size: 40px;
            animation: flyAround2 25s linear infinite;
            z-index: 0;
            opacity: 0.4;
            animation-delay: 5s;
        }

        @keyframes flyAround2 {
            0% {
                transform: translate(-100px, 500px) rotate(-5deg);
                opacity: 0;
            }
            10% {
                opacity: 0.4;
            }
            90% {
                opacity: 0.4;
            }
            100% {
                transform: translate(calc(100vw + 100px), 300px) rotate(5deg);
                opacity: 0;
            }
        }

        /* Awan */
        .cloud {
            position: absolute;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            filter: blur(30px);
            z-index: 0;
        }

        .cloud1 {
            width: 300px;
            height: 100px;
            top: 20%;
            left: -100px;
            animation: moveCloud 30s linear infinite;
        }

        .cloud2 {
            width: 400px;
            height: 120px;
            bottom: 10%;
            right: -150px;
            animation: moveCloud 35s linear infinite reverse;
        }

        @keyframes moveCloud {
            from {
                transform: translateX(0);
            }
            to {
                transform: translateX(calc(100vw + 200px));
            }
        }

        /* Card Login */
        .login-card {
            max-width: 420px;
            width: 100%;
            background: rgba(15, 30, 53, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 48px 40px;
            box-shadow: 0 40px 80px rgba(0,0,0,0.5), 0 0 0 1px rgba(201,168,76,0.2);
            animation: fadeIn 0.6s ease-out;
            position: relative;
            z-index: 1;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Brand */
        .brand {
            text-align: center;
            margin-bottom: 40px;
        }

        .brand-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, rgba(201,168,76,0.1), rgba(201,168,76,0.05));
            border: 2px solid #c9a84c;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            animation: flyPlane 3s ease-in-out infinite;
        }

        @keyframes flyPlane {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            25% {
                transform: translateY(-5px) rotate(-5deg);
            }
            75% {
                transform: translateY(5px) rotate(5deg);
            }
        }

        .brand-icon svg {
            width: 38px;
            height: 38px;
            color: #c9a84c;
        }

        .brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 600;
            color: #f0f4fa;
        }

        .brand-name span {
            color: #c9a84c;
        }

        .tagline {
            font-size: 12px;
            color: #8fa5bf;
            margin-top: 8px;
        }

        /* Form Header */
        .form-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .form-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 600;
            color: #f0f4fa;
            margin-bottom: 8px;
        }

        .form-header p {
            font-size: 14px;
            color: #8fa5bf;
        }

        /* Form Fields */
        .field {
            margin-bottom: 24px;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: #c9a84c;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #8fa5bf;
            opacity: 0.5;
        }

        .input-icon svg {
            width: 18px;
            height: 18px;
        }

        .field input {
            width: 100%;
            padding: 12px 42px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            color: #f0f4fa;
            font-size: 14px;
            transition: all 0.2s;
        }

        .field input:focus {
            outline: none;
            border-color: rgba(201,168,76,0.5);
            background: rgba(255,255,255,0.06);
        }

        .field input::placeholder {
            color: rgba(143,165,191,0.4);
        }

        /* Eye Button */
        .eye-btn {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            color: #8fa5bf;
            opacity: 0.5;
        }

        .eye-btn:hover {
            opacity: 1;
        }

        .eye-btn svg {
            width: 18px;
            height: 18px;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 14px;
            margin-top: 8px;
            background: linear-gradient(135deg, #b8882a, #c9a84c);
            border: none;
            border-radius: 10px;
            color: #0a1628;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(201,168,76,0.3);
        }

        /* Register Link */
        .register-link {
            text-align: center;
            margin-top: 28px;
            font-size: 13px;
            color: #8fa5bf;
        }

        .register-link a {
            color: #e8c96a;
            text-decoration: none;
            font-weight: 500;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-card {
                padding: 32px 24px;
            }
            
            .plane, .plane2 {
                display: none;
            }
        }
    </style>
</head>
<body>

<!-- Pesawat Terbang -->
<div class="plane">
    ✈️
</div>
<div class="plane2">
    🛩️
</div>

<!-- Awan -->
<div class="cloud cloud1"></div>
<div class="cloud cloud2"></div>

<div class="login-card">
    <!-- Brand dengan Logo Pesawat -->
    <div class="brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <!-- Logo Pesawat -->
                <path d="M22 2L11 13" stroke="currentColor" stroke-width="1.8"/>
                <path d="M22 2l-7 20-4-9-9-4 20-7z" stroke="currentColor" stroke-width="1.8" fill="rgba(201,168,76,0.1)"/>
                <path d="M15 15l6 6" stroke="currentColor" stroke-width="1.8"/>
                <!-- Sayap pesawat -->
                <path d="M9 11l4 4" stroke="currentColor" stroke-width="1.5"/>
                <path d="M5 8l3 3" stroke="currentColor" stroke-width="1.5"/>
            </svg>
        </div>
        <div class="brand-name">Sky<span>Gate</span></div>
        <div class="tagline">Terbang bersama kami ✈️</div>
    </div>

    <!-- Form Header -->
    <div class="form-header">
        <h2>Masuk</h2>
        <p>Silakan masuk ke akun Anda</p>
    </div>

    <!-- Login Form -->
    <form action="/login" method="POST">
        @csrf

        <!-- Email Field -->
        <div class="field">
            <label for="email">Alamat Email</label>
            <div class="input-wrap">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                </span>
                <input type="email" id="email" name="email" placeholder="nama@email.com" required autocomplete="email">
            </div>
        </div>

        <!-- Password Field -->
        <div class="field">
            <label for="password">Kata Sandi</label>
            <div class="input-wrap">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0110 0v4"/>
                    </svg>
                </span>
                <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                <button type="button" class="eye-btn" onclick="togglePassword()">
                    <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="submit-btn">
            ✈️ Masuk Sekarang
        </button>
    </form>

    <!-- Register Link -->
    <div class="register-link">
        Belum punya akun? <a href="/register">Daftar sekarang</a>
    </div>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.innerHTML = `
                <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/>
                <path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/>
                <line x1="1" y1="1" x2="23" y2="23"/>
            `;
        } else {
            passwordInput.type = 'password';
            eyeIcon.innerHTML = `
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
            `;
        }
    }
</script>

</body>
</html>