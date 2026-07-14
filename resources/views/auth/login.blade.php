<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MaaS Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #10B981; /* Premium Green */
            --primary-hover: #059669;
            --primary-glow: rgba(16, 185, 129, 0.15);
            --bg: #F8FAFC;
            --surface: #FFFFFF;
            --text-main: #0F172A;
            --text-muted: #475569;
            --border: #E2E8F0;
            --error: #EF4444;
            --error-bg: #FEF2F2;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
            background-image: 
                radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.04) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(99, 102, 241, 0.02) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(16, 185, 129, 0.06) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(241, 245, 249, 1) 0px, transparent 50%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
            overflow-x: hidden;
            position: relative;
        }

        /* ── Blurry Background Orbs ── */
        .blur-orb-1 {
            position: absolute;
            top: 15%;
            left: 10%;
            width: 320px;
            height: 320px;
            background: rgba(16, 185, 129, 0.12);
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            pointer-events: none;
        }
        .blur-orb-2 {
            position: absolute;
            bottom: 15%;
            right: 10%;
            width: 380px;
            height: 380px;
            background: rgba(99, 102, 241, 0.05);
            border-radius: 50%;
            filter: blur(100px);
            z-index: 0;
            pointer-events: none;
        }

        /* ── Login Floating Card ── */
        .login-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 28px;
            padding: 48px 44px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.04);
            position: relative;
            z-index: 1;
            transition: all 0.3s;
        }
        
        @media(max-width: 480px) {
            .login-card {
                padding: 32px 24px;
                border-radius: 20px;
            }
        }

        /* ── Brand Logo Header ── */
        .brand-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 28px;
        }
        .logo-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: transform 0.2s;
        }
        .logo-wrap:hover {
            transform: scale(1.02);
        }
        .logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: var(--primary);
            display: grid;
            place-items: center;
            font-size: 20px;
            color: #fff;
            box-shadow: 0 4px 12px var(--primary-glow);
        }
        .logo-name {
            font-weight: 800;
            font-size: 24px;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }
        .logo-tagline {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 6px;
        }

        /* ── Welcome Heading ── */
        .welcome-heading {
            text-align: center;
            margin-bottom: 32px;
        }
        .welcome-title {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: var(--text-main);
            margin-bottom: 8px;
        }
        .welcome-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.55;
        }

        /* ── Form Controls ── */
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .input-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1.5px solid var(--border);
            border-radius: 14px;
            padding: 12px 16px;
            background: #FFFFFF;
            transition: all 0.2s ease;
        }
        .input-wrapper:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        }
        .input-icon {
            font-size: 16px;
            color: #94A3B8;
            flex-shrink: 0;
        }
        .form-input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 14px;
            color: var(--text-main);
        }
        .form-input::placeholder {
            color: #94A3B8;
        }
        .eye-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94A3B8;
            cursor: pointer;
            padding: 4px;
            transition: color 0.2s;
            user-select: none;
        }
        .eye-toggle:hover {
            color: var(--primary);
        }

        /* Hide Edge default reveal/clear buttons */
        ::-ms-reveal, ::-ms-clear {
            display: none !important;
        }

        /* ── Options Row ── */
        .options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: var(--text-muted);
            cursor: pointer;
            font-weight: 500;
        }
        .remember-me input {
            width: 16px;
            height: 16px;
            accent-color: var(--primary);
            cursor: pointer;
            border-radius: 4px;
        }
        .forgot-link {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            transition: color 0.2s;
        }
        .forgot-link:hover {
            color: var(--primary-hover);
        }

        /* ── Buttons ── */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 14px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 14px var(--primary-glow);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-submit:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--primary-glow);
        }
        .btn-submit:active {
            transform: translateY(0);
        }

        /* ── Error Box ── */
        .error-container {
            background: var(--error-bg);
            border: 1px solid #FECACA;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 24px;
            font-size: 13px;
            color: var(--error);
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }

        /* ── Card Footer ── */
        .card-footer {
            text-align: center;
            margin-top: 32px;
            font-size: 13.5px;
            color: var(--text-muted);
            font-weight: 500;
        }
        .card-footer a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s;
        }
        .card-footer a:hover {
            color: var(--primary-hover);
        }
    </style>
</head>
<body>

    <!-- Blurry Ambient Background Details -->
    <div class="blur-orb-1"></div>
    <div class="blur-orb-2"></div>

    <!-- Centered Login Card -->
    <div class="login-card">
        
        <!-- Brand Header Logo -->
        <div class="brand-header">
            <a href="/" class="logo-wrap">
                <div class="logo-icon">🚐</div>
                <span class="logo-name">MaaS</span>
            </a>
            <div class="logo-tagline">Mobility as a Service</div>
        </div>

        <!-- Title Heading -->
        <div class="welcome-heading">
            <h2 class="welcome-title">Welcome Back</h2>
            <p class="welcome-subtitle">Sign in to your dashboard to track moving vendors and manage your cart.</p>
        </div>

        <!-- Laravel Auth Error Box -->
        @if($errors->any())
        <div class="error-container">
            ⚠️ {{ $errors->first() }}
        </div>
        @endif

        <!-- Form Submission -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Field -->
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-wrapper">
                    <span class="input-icon">✉️</span>
                    <input
                        class="form-input"
                        type="email"
                        name="email"
                        placeholder="name@domain.com"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input
                        class="form-input"
                        type="password"
                        name="password"
                        id="pw"
                        placeholder="••••••••"
                        required
                    >
                    <span class="eye-toggle" onclick="togglePw()" id="eyeToggleBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </span>
                </div>
            </div>

            <!-- Remember & Forgot Options -->
            <div class="options-row">
                <label class="remember-me">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Remember me
                </label>
                @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                @endif
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-submit">
                Sign In &nbsp;→
            </button>
        </form>

        <!-- Redirect to Registration -->
        <div class="card-footer">
            Don't have an account?
            <a href="{{ route('register') }}">Create account</a>
        </div>

    </div>

    <!-- Toggle Password Visibility JS -->
    <script>
        function togglePw() {
            const inputField = document.getElementById('pw');
            const eyeBtn = document.getElementById('eyeToggleBtn');
            if (inputField.type === 'password') {
                inputField.type = 'text';
                eyeBtn.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                        <line x1="1" y1="1" x2="23" y2="23"></line>
                    </svg>
                `;
            } else {
                inputField.type = 'password';
                eyeBtn.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                `;
            }
        }
    </script>
</body>
</html>
