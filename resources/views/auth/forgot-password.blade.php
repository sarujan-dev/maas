<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — MaaS</title>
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

        /* ── Floating Card ── */
        .forgot-card {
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
            .forgot-card {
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

        /* ── Heading ── */
        .heading-section {
            text-align: center;
            margin-bottom: 32px;
        }
        .title {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: var(--text-main);
            margin-bottom: 8px;
        }
        .subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.55;
        }

        /* ── Input Wrapper ── */
        .form-group {
            margin-bottom: 24px;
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
            border-radius: 12px;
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

        /* ── Submit Button ── */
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

        /* ── Error Container ── */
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
            padding-top: 16px;
            border-top: 1px solid var(--border);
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

    <!-- Centered Forgot Password Card -->
    <div class="forgot-card">

        <!-- Brand Header Logo -->
        <div class="brand-header">
            <a href="/" class="logo-wrap">
                <div class="logo-icon">🚐</div>
                <span class="logo-name">MaaS</span>
            </a>
            <div class="logo-tagline">Mobility as a Service</div>
        </div>

        <!-- Headings -->
        <div class="heading-section">
            <h2 class="title">Forgot Password</h2>
            <p class="subtitle">Enter your registered email address below, and we will send a 6-digit OTP code to verify and reset your password.</p>
        </div>

        <!-- Validation Error Message Box -->
        @if($errors->any())
        <div class="error-container">
            ⚠️ {{ $errors->first() }}
        </div>
        @endif

        <!-- Request OTP Form -->
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Input -->
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-wrapper">
                    <span class="input-icon">✉️</span>
                    <input
                        class="form-input"
                        type="email"
                        name="email"
                        placeholder="you@domain.com"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>
            </div>

            <!-- Submit Action -->
            <button type="submit" class="btn-submit">
                Request OTP Code &nbsp;→
            </button>
        </form>

        <!-- Navigation back -->
        <div class="card-footer">
            Remembered your password?
            <a href="{{ route('login') }}">Sign in</a>
        </div>

    </div>

</body>
</html>
