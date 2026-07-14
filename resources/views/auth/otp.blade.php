<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP — MaaS</title>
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
            --success: #15803D;
            --success-bg: #F0FDF4;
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
        .otp-card {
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
            text-align: center;
            transition: all 0.3s;
        }

        @media(max-width: 480px) {
            .otp-card {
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

        /* ── Headings ── */
        h1 {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: var(--text-main);
            margin-bottom: 8px;
        }
        .sub {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.55;
            margin-bottom: 28px;
        }

        /* ── OTP Digits Inputs ── */
        .otp-inputs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 16px;
        }
        .otp-inputs input {
            width: 48px;
            height: 56px;
            border-radius: 12px;
            border: 1.5px solid var(--border);
            text-align: center;
            font-size: 22px;
            font-weight: 800;
            font-family: inherit;
            color: var(--text-main);
            outline: none;
            background: #FFFFFF;
            transition: all 0.2s ease;
        }
        .otp-inputs input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
            background: #fff;
        }
        .otp-inputs input.filled {
            border-color: var(--primary);
            background: #ECFDF5;
        }

        /* ── Timer ── */
        .timer {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 24px;
            font-weight: 500;
        }
        .timer span {
            color: var(--error);
            font-weight: 700;
        }

        /* ── Message Containers ── */
        .err {
            background: var(--error-bg);
            color: var(--error);
            border: 1px solid #FECACA;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .suc {
            background: var(--success-bg);
            color: var(--success);
            border: 1px solid #BBF7D0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        /* ── Action Buttons ── */
        .btn-verify {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            margin-bottom: 20px;
            box-shadow: 0 4px 14px var(--primary-glow);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-verify:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--primary-glow);
        }
        .btn-verify:active {
            transform: translateY(0);
        }

        /* ── Resend Block ── */
        .resend-row {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-bottom: 20px;
            font-weight: 500;
        }
        .resend-btn {
            background: none;
            border: none;
            color: var(--primary);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            font-family: inherit;
            transition: color 0.2s;
        }
        .resend-btn:hover {
            color: var(--primary-hover);
            text-decoration: none;
        }
        .resend-btn:disabled {
            color: #94A3B8;
            cursor: not-allowed;
        }

        .back-link {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
            padding-top: 16px;
            border-top: 1px solid var(--border);
        }
        .back-link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-link a:hover {
            color: var(--primary-hover);
        }
    </style>
</head>
<body>

    <!-- Blurry Ambient Background Details -->
    <div class="blur-orb-1"></div>
    <div class="blur-orb-2"></div>

    <!-- Centered OTP Card -->
    <div class="otp-card">

        <!-- Brand Header Logo -->
        <div class="brand-header">
            <a href="/" class="logo-wrap">
                <div class="logo-icon">🚐</div>
                <span class="logo-name">MaaS</span>
            </a>
            <div class="logo-tagline">Mobility as a Service</div>
        </div>

        <h1>Check your email</h1>
        <p class="sub">
            We sent a 6-digit verification code to your email address.<br>
            Enter it below to verify your account.
        </p>

        {{-- Success message --}}
        @if(session('success'))
            <div class="suc">✅ {{ session('success') }}</div>
        @endif

        {{-- Error message --}}
        @if($errors->any())
            <div class="err">⚠️ {{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('otp.submit') }}" id="otp-form">
            @csrf
            <input type="hidden" name="otp" id="otp-hidden">

            <div class="otp-inputs">
                <input type="text" maxlength="1" class="otp-digit" id="d1" inputmode="numeric" autocomplete="off">
                <input type="text" maxlength="1" class="otp-digit" id="d2" inputmode="numeric" autocomplete="off">
                <input type="text" maxlength="1" class="otp-digit" id="d3" inputmode="numeric" autocomplete="off">
                <input type="text" maxlength="1" class="otp-digit" id="d4" inputmode="numeric" autocomplete="off">
                <input type="text" maxlength="1" class="otp-digit" id="d5" inputmode="numeric" autocomplete="off">
                <input type="text" maxlength="1" class="otp-digit" id="d6" inputmode="numeric" autocomplete="off">
            </div>

            <div class="timer">
                Code expires in <span id="countdown">10:00</span>
            </div>

            <button type="submit" class="btn-verify" id="verify-btn">
                Verify &amp; Continue →
            </button>
        </form>

        <div class="resend-row">
            Didn't receive it?&nbsp;
            <form method="POST" action="{{ route('otp.resend') }}" style="display:inline;">
                @csrf
                <button class="resend-btn" id="resend-btn" disabled type="submit">
                    Resend OTP
                </button>
            </form>
        </div>

        <div class="back-link">
            Wrong email? <a href="{{ route('register') }}">Go back</a>
        </div>

    </div>

    <!-- JS Form Logic -->
    <script>
        const digits = document.querySelectorAll('.otp-digit');
        const hidden = document.getElementById('otp-hidden');
        const form = document.getElementById('otp-form');
        const verifyBtn = document.getElementById('verify-btn');
        const resendBtn = document.getElementById('resend-btn');

        digits.forEach((input, idx) => {
            input.addEventListener('input', () => {
                input.value = input.value.replace(/\D/g, '');
                if (input.value && idx < digits.length - 1) {
                    digits[idx + 1].focus();
                }
                input.classList.toggle('filled', !!input.value);
                syncHidden();

                // Auto submit when all fields are filled
                if (idx === digits.length - 1 && input.value) {
                    syncHidden();
                    setTimeout(() => form.submit(), 300);
                }
            });

            input.addEventListener('keydown', e => {
                if (e.key === 'Backspace' && !input.value && idx > 0) {
                    digits[idx - 1].focus();
                    digits[idx - 1].value = '';
                    digits[idx - 1].classList.remove('filled');
                    syncHidden();
                }
            });
        });

        // Paste support
        document.addEventListener('paste', e => {
            const text = (e.clipboardData || window.clipboardData)
                .getData('text').replace(/\D/g, '').slice(0, 6);
            if (!text) return;
            e.preventDefault();
            digits.forEach((inp, i) => {
                inp.value = text[i] || '';
                inp.classList.toggle('filled', !!inp.value);
            });
            digits[Math.min(text.length, 5)].focus();
            syncHidden();
        });

        function syncHidden() {
            hidden.value = [...digits].map(d => d.value).join('');
        }

        // Countdown timer (10 minutes)
        let seconds = 600;
        const countEl = document.getElementById('countdown');

        const timer = setInterval(() => {
            seconds--;
            const m = String(Math.floor(seconds / 60)).padStart(2, '0');
            const s = String(seconds % 60).padStart(2, '0');
            countEl.textContent = `${m}:${s}`;

            if (seconds <= 0) {
                clearInterval(timer);
                countEl.textContent = 'Expired';
                countEl.style.color = '#EF4444';
                resendBtn.disabled = false;
                verifyBtn.disabled = true;
                verifyBtn.style.opacity = '.5';
            }
        }, 1000);

        // Enable resend button after 60 seconds
        setTimeout(() => {
            resendBtn.disabled = false;
        }, 60000);

        // Auto-focus the first digit field on page load
        digits[0].focus();
    </script>
</body>
</html>
