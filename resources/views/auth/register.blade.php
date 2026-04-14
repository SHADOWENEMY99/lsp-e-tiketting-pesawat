<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register — Pesawat</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:   #060d1f;
            --deep:   #0a1628;
            --card:   #0f1e35;
            --gold:       #c9a84c;
            --gold-light: #e8c96a;
            --silver: #8fa5bf;
            --white:  #f0f4fa;
            --border: rgba(201,168,76,0.2);
            --glow:   rgba(201,168,76,0.12);
            --danger: #e07070;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--navy);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* ── BACKGROUND ── */
        .sky {
            position: fixed; inset: 0; z-index: 0;
            background:
                radial-gradient(ellipse 80% 60% at 50% 0%,  #0e2244 0%, transparent 70%),
                radial-gradient(ellipse 60% 40% at 80% 100%, #091a30 0%, transparent 60%),
                var(--navy);
        }
        .stars {
            position: fixed; inset: 0; z-index: 1;
            background-image:
                radial-gradient(1px 1px at 8%  12%, rgba(255,255,255,0.6) 0%, transparent 100%),
                radial-gradient(1px 1px at 22% 45%, rgba(255,255,255,0.4) 0%, transparent 100%),
                radial-gradient(1.5px 1.5px at 38% 8%,  rgba(255,255,255,0.7) 0%, transparent 100%),
                radial-gradient(1px 1px at 52% 62%, rgba(255,255,255,0.3) 0%, transparent 100%),
                radial-gradient(1.5px 1.5px at 68% 28%, rgba(255,255,255,0.5) 0%, transparent 100%),
                radial-gradient(1px 1px at 84% 72%, rgba(255,255,255,0.4) 0%, transparent 100%),
                radial-gradient(1px 1px at 93% 6%,  rgba(255,255,255,0.6) 0%, transparent 100%),
                radial-gradient(1px 1px at 14% 88%, rgba(255,255,255,0.3) 0%, transparent 100%),
                radial-gradient(1.5px 1.5px at 33% 68%, rgba(255,255,255,0.5) 0%, transparent 100%),
                radial-gradient(1px 1px at 62% 92%, rgba(255,255,255,0.4) 0%, transparent 100%),
                radial-gradient(2px 2px at 46% 38%, rgba(201,168,76,0.5) 0%, transparent 100%),
                radial-gradient(2px 2px at 19% 57%, rgba(201,168,76,0.3) 0%, transparent 100%);
        }
        .horizon {
            position: fixed; bottom: 0; left: 0; right: 0; height: 35vh; z-index: 1;
            background: linear-gradient(to top, rgba(10,30,60,0.8) 0%, transparent 100%);
        }
        .cloud { position: fixed; border-radius: 50%; filter: blur(40px); z-index: 1; }
        .c1 { width: 500px; height: 120px; background: rgba(14,42,80,0.4);  bottom: 20%; left: -100px; animation: drift 25s ease-in-out infinite; }
        .c2 { width: 380px; height:  90px; background: rgba(10,30,60,0.35); bottom: 35%; right: -80px; animation: drift 30s ease-in-out infinite reverse; }
        .c3 { width: 600px; height: 100px; background: rgba(8,20,45,0.3);   top:    30%; left:   20%; animation: drift 35s ease-in-out infinite 5s; }
        @keyframes drift { 0%,100% { transform: translateX(0); } 50% { transform: translateX(40px); } }

        /* plane */
        .plane-trail {
            position: fixed; top: 18%; left: -200px; z-index: 2;
            animation: flyAcross 20s linear infinite 4s;
            opacity: 0;
        }
        .plane-trail svg { width: 90px; filter: drop-shadow(0 0 8px rgba(201,168,76,0.6)); }
        .trail-line {
            position: absolute; top: 50%; left: 90px;
            width: 160px; height: 1px;
            background: linear-gradient(to right, rgba(201,168,76,0.5), transparent);
            transform: translateY(-50%);
        }
        @keyframes flyAcross {
            0%   { left: -260px; opacity: 0; }
            5%   { opacity: 0.5; }
            90%  { opacity: 0.5; }
            100% { left: 110vw;  opacity: 0; }
        }

        /* ── CARD ── */
        .card-wrap {
            position: relative; z-index: 10;
            display: flex;
            width: min(940px, 95vw);
            border-radius: 24px;
            overflow: hidden;
            box-shadow:
                0 0 0 1px var(--border),
                0 40px 80px rgba(0,0,0,0.6),
                0 0 80px var(--glow);
            animation: cardIn 0.9s cubic-bezier(0.16,1,0.3,1) both;
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(40px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0)    scale(1); }
        }

        /* ── LEFT PANEL ── */
        .panel-left {
            flex: 1;
            background: linear-gradient(160deg, #0d1f3a 0%, #081525 100%);
            padding: 52px 44px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .panel-left::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 30% 20%, rgba(201,168,76,0.06) 0%, transparent 70%),
                radial-gradient(ellipse 60% 80% at 80% 80%, rgba(10,60,120,0.15) 0%, transparent 70%);
        }
        .panel-left::after {
            content: ''; position: absolute; top: 0; right: 0;
            width: 1px; height: 100%;
            background: linear-gradient(to bottom, transparent, var(--border), var(--border), transparent);
        }

        .brand { position: relative; display: flex; align-items: center; gap: 12px; }
        .brand-icon {
            width: 40px; height: 40px;
            border: 1.5px solid var(--gold); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 16px var(--glow);
        }
        .brand-icon svg { width: 20px; color: var(--gold); }
        .brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px; font-weight: 600;
            color: var(--white); letter-spacing: 0.04em;
        }
        .brand-name span { color: var(--gold); }

        .hero-text { position: relative; }
        .hero-text h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(28px, 3.5vw, 42px);
            font-weight: 300; color: var(--white);
            line-height: 1.2; letter-spacing: -0.01em;
            margin-bottom: 16px;
        }
        .hero-text h1 em { font-style: italic; color: var(--gold-light); }
        .hero-text p {
            font-size: 13.5px; color: var(--silver);
            line-height: 1.7; max-width: 280px; font-weight: 300;
        }

        /* steps */
        .steps { position: relative; display: flex; flex-direction: column; gap: 18px; }
        .step {
            display: flex; align-items: flex-start; gap: 14px;
            opacity: 0; animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) forwards;
        }
        .step:nth-child(1) { animation-delay: 0.7s; }
        .step:nth-child(2) { animation-delay: 0.85s; }
        .step:nth-child(3) { animation-delay: 1.0s; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .step-num {
            width: 24px; height: 24px; flex-shrink: 0;
            border: 1px solid rgba(201,168,76,0.4);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 10px; font-weight: 500;
            color: var(--gold); letter-spacing: 0;
            margin-top: 1px;
        }
        .step-body strong {
            display: block; font-size: 13px;
            color: var(--white); font-weight: 500;
            margin-bottom: 3px;
        }
        .step-body span { font-size: 12px; color: var(--silver); font-weight: 300; }

        /* globe deco */
        .globe-deco {
            position: absolute; bottom: -60px; right: -60px;
            width: 240px; height: 240px; border-radius: 50%;
            border: 1px solid rgba(201,168,76,0.08);
        }
        .globe-deco::before { content: ''; position: absolute; inset: 20px; border-radius: 50%; border: 1px solid rgba(201,168,76,0.06); }
        .globe-deco::after  { content: ''; position: absolute; inset: 40px; border-radius: 50%; border: 1px solid rgba(201,168,76,0.04); }

        /* ── RIGHT PANEL — form ── */
        .panel-right {
            width: 390px; flex-shrink: 0;
            background: var(--card);
            padding: 48px 40px;
            display: flex; flex-direction: column; justify-content: center;
        }

        .form-head {
            margin-bottom: 28px;
            opacity: 0;
            animation: fadeUp 0.6s 0.3s cubic-bezier(0.16,1,0.3,1) forwards;
        }
        .form-head h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 30px; font-weight: 600;
            color: var(--white); letter-spacing: 0.01em; margin-bottom: 6px;
        }
        .form-head p { font-size: 13px; color: var(--silver); font-weight: 300; }

        .divider {
            width: 36px; height: 1.5px;
            background: linear-gradient(to right, var(--gold), transparent);
            margin-bottom: 26px;
            opacity: 0;
            animation: fadeUp 0.6s 0.4s cubic-bezier(0.16,1,0.3,1) forwards;
        }

        /* row layout for name+email side by side on wider screens */
        .form-grid { display: grid; grid-template-columns: 1fr; gap: 0; }

        .field {
            margin-bottom: 18px;
            opacity: 0;
            animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) forwards;
        }
        .field:nth-child(1) { animation-delay: 0.50s; }
        .field:nth-child(2) { animation-delay: 0.60s; }
        .field:nth-child(3) { animation-delay: 0.70s; }

        .field label {
            display: block;
            font-size: 10.5px; font-weight: 500;
            color: var(--gold); letter-spacing: 0.12em;
            text-transform: uppercase; margin-bottom: 8px;
        }

        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: var(--silver); opacity: 0.45; pointer-events: none;
        }
        .input-icon svg { width: 15px; height: 15px; }

        .field input {
            width: 100%;
            padding: 12px 42px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px; font-weight: 300;
            transition: border-color 0.25s, box-shadow 0.25s, background 0.25s;
            -webkit-appearance: none;
        }
        .field input::placeholder { color: rgba(143,165,191,0.35); }
        .field input:focus {
            outline: none;
            background: rgba(255,255,255,0.06);
            border-color: rgba(201,168,76,0.45);
            box-shadow: 0 0 0 3px rgba(201,168,76,0.08), 0 0 20px rgba(201,168,76,0.04);
        }
        .field input:-webkit-autofill,
        .field input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 100px #121f36 inset;
            -webkit-text-fill-color: var(--white);
        }

        .eye-btn {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            background: none; border: none;
            color: var(--silver); opacity: 0.45;
            cursor: pointer; padding: 0; line-height: 1;
            transition: opacity 0.2s;
            width: auto;
        }
        .eye-btn:hover { opacity: 1; transform: translateY(-50%) scale(1.1); box-shadow: none; }
        .eye-btn svg { width: 15px; height: 15px; display: block; }

        /* password strength */
        .strength-bar {
            display: flex; gap: 4px; margin-top: 8px;
        }
        .strength-seg {
            height: 3px; flex: 1; border-radius: 2px;
            background: rgba(255,255,255,0.08);
            transition: background 0.35s;
        }
        .strength-label {
            font-size: 10px; color: var(--silver);
            margin-top: 5px; height: 14px;
            transition: color 0.3s;
        }

        .submit-btn {
            width: 100%; padding: 14px; margin-top: 6px;
            background: linear-gradient(135deg, #b8882a, var(--gold) 50%, var(--gold-light));
            border: none; border-radius: 10px;
            color: #0a1628;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px; font-weight: 500; letter-spacing: 0.05em;
            cursor: pointer;
            position: relative; overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            opacity: 0;
            animation: fadeUp 0.6s 0.8s cubic-bezier(0.16,1,0.3,1) forwards;
        }
        .submit-btn::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent 60%);
        }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(201,168,76,0.35); }
        .submit-btn:active { transform: translateY(0); }
        .btn-inner { position: relative; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-inner svg { width: 16px; }

        .login-link {
            margin-top: 22px; text-align: center;
            font-size: 13px; color: var(--silver); font-weight: 300;
            opacity: 0;
            animation: fadeUp 0.6s 0.9s cubic-bezier(0.16,1,0.3,1) forwards;
        }
        .login-link a {
            color: var(--gold-light); text-decoration: none;
            font-weight: 500; transition: color 0.2s;
        }
        .login-link a:hover { color: var(--white); text-decoration: underline; }

        /* responsive */
        @media (max-width: 720px) {
            .card-wrap { flex-direction: column; }
            .panel-left { padding: 36px 28px; }
            .panel-right { width: 100%; padding: 36px 28px; }
            .globe-deco { display: none; }
        }
    </style>
</head>
<body>

<div class="sky"></div>
<div class="stars"></div>
<div class="horizon"></div>
<div class="cloud c1"></div>
<div class="cloud c2"></div>
<div class="cloud c3"></div>

<div class="plane-trail">
    <svg viewBox="0 0 80 30" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M2 15 L60 4 L72 15 L60 26 L2 15Z" fill="rgba(201,168,76,0.35)" stroke="rgba(201,168,76,0.6)" stroke-width="0.5"/>
        <path d="M30 4 L38 0 L42 4"  fill="rgba(201,168,76,0.3)" stroke="rgba(201,168,76,0.5)" stroke-width="0.5"/>
        <path d="M30 26 L38 30 L42 26" fill="rgba(201,168,76,0.3)" stroke="rgba(201,168,76,0.5)" stroke-width="0.5"/>
    </svg>
    <div class="trail-line"></div>
</div>

<div class="card-wrap">

    <!-- ── LEFT ── -->
    <div class="panel-left">
        <div class="globe-deco"></div>

        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.67A2 2 0 012 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.9a16 16 0 006.13 6.13l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
                </svg>
            </div>
            <div class="brand-name">Sky<span>Gate</span></div>
        </div>

        <div class="hero-text">
            <h1>Mulai perjalanan<br><em>impian Anda</em><br>hari ini</h1>
            <p>Bergabunglah dengan jutaan penumpang yang telah mempercayakan perjalanan mereka kepada kami.</p>
        </div>

        <div class="steps">
            <div class="step">
                <div class="step-num">01</div>
                <div class="step-body">
                    <strong>Buat Akun Gratis</strong>
                    <span>Daftar hanya dalam 30 detik</span>
                </div>
            </div>
            <div class="step">
                <div class="step-num">02</div>
                <div class="step-body">
                    <strong>Cari Penerbangan</strong>
                    <span>Bandingkan harga ratusan maskapai</span>
                </div>
            </div>
            <div class="step">
                <div class="step-num">03</div>
                <div class="step-body">
                    <strong>Terbang Menjelajah Dunia</strong>
                    <span>Nikmati perjalanan tanpa hambatan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ── RIGHT (FORM) ── -->
    <div class="panel-right">
        <div class="form-head">
            <h2>Daftar Akun</h2>
            <p>Isi data di bawah untuk memulai</p>
        </div>
        <div class="divider"></div>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <!-- Nama -->
            <div class="field">
                <label for="name">Nama Lengkap</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <input type="text" id="name" name="name" placeholder="Nama lengkap Anda" required autocomplete="name">
                </div>
            </div>

            <!-- Email -->
            <div class="field">
                <label for="email">Alamat Email</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <input type="email" id="email" name="email" placeholder="nama@email.com" required autocomplete="email">
                </div>
            </div>

            <!-- Password -->
            <div class="field">
                <label for="password">Kata Sandi</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                    </span>
                    <input type="password" id="password" name="password" placeholder="Min. 8 karakter" required autocomplete="new-password" oninput="checkStrength(this.value)">
                    <button type="button" class="eye-btn" onclick="togglePassword()" title="Tampilkan / Sembunyikan">
                        <svg id="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                <!-- Password strength meter -->
                <div class="strength-bar" id="strengthBar">
                    <div class="strength-seg" id="seg1"></div>
                    <div class="strength-seg" id="seg2"></div>
                    <div class="strength-seg" id="seg3"></div>
                    <div class="strength-seg" id="seg4"></div>
                </div>
                <div class="strength-label" id="strengthLabel"></div>
            </div>

            <button type="submit" class="submit-btn">
                <div class="btn-inner">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <line x1="19" y1="8" x2="19" y2="14"/>
                        <line x1="22" y1="11" x2="16" y2="11"/>
                    </svg>
                    Buat Akun Sekarang
                </div>
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="/">Login di sini</a>
        </div>
    </div>
</div>

<script>
    /* ── Toggle Password ── */
    const eyeOpen   = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
    const eyeClosed = `<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`;

    function togglePassword() {
        const pass = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        if (pass.type === 'password') {
            pass.type = 'text';
            icon.innerHTML = eyeClosed;
        } else {
            pass.type = 'password';
            icon.innerHTML = eyeOpen;
        }
    }

    /* ── Password Strength ── */
    function checkStrength(val) {
        let score = 0;
        if (val.length >= 8)           score++;
        if (/[A-Z]/.test(val))         score++;
        if (/[0-9]/.test(val))         score++;
        if (/[^A-Za-z0-9]/.test(val))  score++;

        const segs   = [1,2,3,4].map(i => document.getElementById('seg' + i));
        const label  = document.getElementById('strengthLabel');
        const colors = ['#e07070', '#e0a870', '#70b0e0', '#70c990'];
        const labels = ['Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'];

        segs.forEach((s, i) => {
            s.style.background = i < score
                ? colors[score - 1]
                : 'rgba(255,255,255,0.08)';
        });

        if (val.length === 0) {
            label.textContent = '';
            label.style.color = 'var(--silver)';
        } else {
            label.textContent = labels[score - 1] || '';
            label.style.color = colors[score - 1] || 'var(--silver)';
        }
    }
</script>
</body>
</html>