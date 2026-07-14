<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — MaaS</title>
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
            padding: 40px 24px;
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

        /* ── Reset Password Floating Card ── */
        .reset-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 28px;
            padding: 48px 44px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.04);
            position: relative;
            z-index: 1;
            transition: all 0.3s;
        }

        @media(max-width: 480px) {
            .reset-card {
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
            margin-bottom: 24px;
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

        /* ── Form Controls ── */
        .form-group {
            margin-bottom: 18px;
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
            padding: 11px 14px;
            background: #FFFFFF;
            transition: all 0.2s ease;
        }
        .input-wrapper:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        }
        .input-icon {
            font-size: 15px;
            color: #94A3B8;
            flex-shrink: 0;
        }
        .form-input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 13.5px;
            color: var(--text-main);
            width: 100%;
            min-width: 0;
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
            padding: 2px;
            transition: color 0.2s;
            user-select: none;
        }
        .eye-toggle:hover {
            color: var(--primary);
        }

        /* Hide Edge default password reveal eye icon */
        ::-ms-reveal, ::-ms-clear {
            display: none !important;
        }

        /* ── Action Buttons ── */
        .btn-submit {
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
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 14px var(--primary-glow);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 16px;
        }
        .btn-submit:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--primary-glow);
        }

        /* ── Error Message ── */
        .error-msg {
            color: #EF4444;
            font-size: 11px;
            font-weight: 600;
            margin-top: 4px;
            display: none;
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
            gap: 8px;
        }

        /* ── Card Footer ── */
        .card-footer {
            text-align: center;
            margin-top: 28px;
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

    <!-- Centered Reset Password Card -->
    <div class="reset-card">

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
            <h2 class="title">Reset Password</h2>
            <p class="subtitle">Enter the 6-digit OTP code sent to your email along with your new password to verify and reset your account access.</p>
        </div>

        {{-- Success message --}}
        @if(session('success'))
            <div class="suc">✅ {{ session('success') }}</div>
        @endif

        {{-- Error message --}}
        @if($errors->any())
            <div class="err">⚠️ {{ $errors->first() }}</div>
        @endif

        <!-- Reset Form -->
        <form method="POST" action="{{ route('password.store') }}" id="resetForm">
            @csrf

            <!-- OTP Input -->
            <div class="form-group">
                <label class="form-label">6-Digit Verification OTP</label>
                <div class="input-wrapper" id="otp-wrapper">
                    <span class="input-icon">🔑</span>
                    <input
                        class="form-input"
                        type="text"
                        name="otp"
                        id="otp"
                        maxlength="6"
                        placeholder="Enter 6-digit OTP"
                        required
                        autofocus
                    >
                </div>
                <span class="error-msg" id="otp-error"></span>
            </div>

            <!-- New Password -->
            <div class="form-group">
                <label class="form-label">New Password</label>
                <div class="input-wrapper" id="pw1-wrapper">
                    <span class="input-icon">🔒</span>
                    <input
                        class="form-input"
                        type="password"
                        name="password"
                        id="pw1"
                        placeholder="Min 8 - Max 16 characters"
                        required
                    >
                    <span class="eye-toggle" onclick="togglePw('pw1', 'eyeToggleBtn1')" id="eyeToggleBtn1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </span>
                </div>
                <span class="error-msg" id="pw1-error"></span>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <div class="input-wrapper" id="pw2-wrapper">
                    <span class="input-icon">🔒</span>
                    <input
                        class="form-input"
                        type="password"
                        name="password_confirmation"
                        id="pw2"
                        placeholder="Confirm new password"
                        required
                    >
                    <span class="eye-toggle" onclick="togglePw('pw2', 'eyeToggleBtn2')" id="eyeToggleBtn2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </span>
                </div>
                <span class="error-msg" id="pw2-error"></span>
            </div>

            <!-- Submit Action -->
            <button type="submit" class="btn-submit">
                Reset Password &nbsp;→
            </button>
        </form>

        <!-- Redirect to Login -->
        <div class="card-footer">
            Remembered your password?
            <a href="{{ route('login') }}">Sign in</a>
        </div>

    </div>

    <!-- Script Handles -->
    <script>
        function togglePw(inputId, btnId) {
            const inputField = document.getElementById(inputId);
            const eyeBtn = document.getElementById(btnId);
            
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

        // ── CLIENT-SIDE REAL-TIME VALIDATION ──
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('resetForm');
            const otpInput = document.getElementById('otp');
            const pw1Input = document.getElementById('pw1');
            const pw2Input = document.getElementById('pw2');

            const otpWrapper = document.getElementById('otp-wrapper');
            const pw1Wrapper = document.getElementById('pw1-wrapper');
            const pw2Wrapper = document.getElementById('pw2-wrapper');

            const otpError = document.getElementById('otp-error');
            const pw1Error = document.getElementById('pw1-error');
            const pw2Error = document.getElementById('pw2-error');

            function showError(input, wrapper, errorEl, message) {
                wrapper.style.borderColor = "var(--error)";
                wrapper.style.boxShadow = "0 0 0 3px rgba(239, 68, 68, 0.15)";
                errorEl.textContent = message;
                errorEl.style.display = "block";
                input.setCustomValidity(message);
            }

            function clearError(input, wrapper, errorEl) {
                wrapper.style.borderColor = "";
                wrapper.style.boxShadow = "";
                errorEl.textContent = "";
                errorEl.style.display = "none";
                input.setCustomValidity("");
            }

            // 1. OTP validation (exactly 6 digits)
            function validateOtp() {
                const val = otpInput.value.trim();
                // Filter non-digits
                otpInput.value = val.replace(/\D/g, '');
                if (otpInput.value === "") {
                    clearError(otpInput, otpWrapper, otpError);
                    return true;
                }
                if (!/^\d{6}$/.test(otpInput.value)) {
                    showError(otpInput, otpWrapper, otpError, "OTP must be exactly 6 numeric digits.");
                    return false;
                }
                clearError(otpInput, otpWrapper, otpError);
                return true;
            }

            // 2. Password validation (8 to 16 characters)
            function validatePassword() {
                const val = pw1Input.value;
                if (val === "") {
                    clearError(pw1Input, pw1Wrapper, pw1Error);
                    return true;
                }
                if (val.length < 8 || val.length > 16) {
                    showError(pw1Input, pw1Wrapper, pw1Error, "Password must be between 8 and 16 characters.");
                    return false;
                }
                clearError(pw1Input, pw1Wrapper, pw1Error);
                return true;
            }

            // 3. Confirm password validation (matches password)
            function validateConfirmPassword() {
                const val = pw2Input.value;
                if (val === "") {
                    clearError(pw2Input, pw2Wrapper, pw2Error);
                    return true;
                }
                if (val !== pw1Input.value) {
                    showError(pw2Input, pw2Wrapper, pw2Error, "Passwords do not match.");
                    return false;
                }
                clearError(pw2Input, pw2Wrapper, pw2Error);
                return true;
            }

            // Bind inputs
            otpInput.addEventListener('input', validateOtp);
            pw1Input.addEventListener('input', () => { validatePassword(); validateConfirmPassword(); });
            pw2Input.addEventListener('input', validateConfirmPassword);

            // Submit check
            form.addEventListener('submit', function(e) {
                const isOtpValid = validateOtp();
                const isPwValid = validatePassword();
                const isConfirmPwValid = validateConfirmPassword();

                if (!isOtpValid || !isPwValid || !isConfirmPwValid) {
                    e.preventDefault();
                    alert("Please correct the invalid fields highlighted in red before resetting your password.");
                }
            });
        });
    </script>
</body>
</html>
