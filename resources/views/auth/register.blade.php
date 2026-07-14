<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — MaaS Platform</title>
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

        /* ── Registration Card ── */
        .register-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 28px;
            padding: 48px 44px;
            width: 100%;
            max-width: 520px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.04);
            position: relative;
            z-index: 1;
            transition: all 0.3s;
        }
        
        @media(max-width: 580px) {
            .register-card {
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
            margin-bottom: 24px;
        }
        .welcome-title {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: var(--text-main);
            margin-bottom: 6px;
        }
        .welcome-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.55;
        }

        /* ── Role Selector ── */
        .role-title {
            font-size: 11px;
            font-weight: 800;
            color: var(--text-muted);
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .role-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }
        .role-card {
            border: 1.5px solid var(--border);
            border-radius: 16px;
            padding: 18px 14px;
            text-align: center;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            background: #FFFFFF;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }
        .role-card:hover {
            border-color: var(--primary);
            background: #F8FAFC;
        }
        .role-card.selected {
            border-color: var(--primary);
            background: var(--primary-glow);
        }
        .role-card.selected::after {
            content: '✓';
            position: absolute;
            top: 10px;
            right: 12px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            display: grid;
            place-items: center;
        }
        .rc-icon {
            font-size: 28px;
            line-height: 1;
        }
        .rc-title {
            font-weight: 800;
            font-size: 14px;
            color: var(--text-main);
        }
        .rc-desc {
            font-size: 11px;
            color: var(--text-muted);
            line-height: 1.4;
        }

        /* ── Input Grid ── */
        .g2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .form-group {
            margin-bottom: 16px;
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

        /* ── Vendor Fields Section ── */
        .vendor-section {
            display: none;
            margin-top: 24px;
            animation: slideDown 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .vendor-section.show {
            display: block;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }
        .divider span {
            font-size: 11px;
            font-weight: 800;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1px;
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
            margin-top: 10px;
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
            margin-top: 28px;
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

        @media(max-width: 580px) {
            .g2 {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .role-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Blurry Ambient Background Details -->
    <div class="blur-orb-1"></div>
    <div class="blur-orb-2"></div>

    <!-- Centered Registration Card -->
    <div class="register-card">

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
            <h2 class="welcome-title">Create Account</h2>
            <p class="welcome-subtitle">Join us to locate local vans and track orders in real-time.</p>
        </div>

        <!-- Laravel Auth Error Box -->
        @if($errors->any())
        <div class="error-container">
            ⚠️ {{ $errors->first() }}
        </div>
        @endif

        <!-- Form Submission -->
        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf
            <input type="hidden" name="role" id="role-input" value="user">

            <!-- Role Selector Option -->
            <div class="role-title">I want to register as:</div>
            <div class="role-cards">
                <div class="role-card selected" onclick="selectRole('user', this)">
                    <span class="rc-icon">👤</span>
                    <span class="rc-title">Customer</span>
                    <span class="rc-desc">Order products from moving vehicles</span>
                </div>
                <div class="role-card" onclick="selectRole('vendor', this)">
                    <span class="rc-icon">🚚</span>
                    <span class="rc-title">Vendor</span>
                    <span class="rc-desc">Sell goods using a mobile service van</span>
                </div>
            </div>

            <!-- Name and Email Grid -->
            <div class="g2">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <div class="input-wrapper" id="name-wrapper">
                        <span class="input-icon">👤</span>
                        <input class="form-input" type="text" name="name" id="name" placeholder="Your name" value="{{ old('name') }}" required>
                    </div>
                    <span class="error-msg" id="name-error"></span>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-wrapper" id="email-wrapper">
                        <span class="input-icon">✉️</span>
                        <input class="form-input" type="email" name="email" id="email" placeholder="name@domain.com" value="{{ old('email') }}" required>
                    </div>
                    <span class="error-msg" id="email-error"></span>
                </div>
            </div>

            <!-- Phone Input -->
            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <div class="input-wrapper" id="phone-wrapper">
                    <span class="input-icon">📞</span>
                    <input class="form-input" type="tel" name="phone" id="phone" placeholder="07XXXXXXXX" value="{{ old('phone') }}">
                </div>
                <span class="error-msg" id="phone-error"></span>
            </div>

            <!-- Password Grid -->
            <div class="g2">
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrapper" id="pw1-wrapper">
                        <span class="input-icon">🔒</span>
                        <input class="form-input" type="password" name="password" id="pw1" placeholder="Min 8 chars" required>
                        <span class="eye-toggle" onclick="togglePw('pw1', 'eyeToggleBtn1')" id="eyeToggleBtn1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </span>
                    </div>
                    <span class="error-msg" id="pw1-error"></span>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <div class="input-wrapper" id="pw2-wrapper">
                        <span class="input-icon">🔒</span>
                        <input class="form-input" type="password" name="password_confirmation" id="pw2" placeholder="Repeat pw" required>
                        <span class="eye-toggle" onclick="togglePw('pw2', 'eyeToggleBtn2')" id="eyeToggleBtn2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </span>
                    </div>
                    <span class="error-msg" id="pw2-error"></span>
                </div>
            </div>

            <!-- Vendor Info Fields (Expanded only if Vendor is selected) -->
            <div class="vendor-section" id="vendor-section">
                <div class="divider">
                    <span>Vendor Details</span>
                </div>
                <div class="g2">
                    <div class="form-group">
                        <label class="form-label">Business Name</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🏪</span>
                            <input class="form-input" type="text" name="business_name" placeholder="e.g. Nimal Fresh Fish" value="{{ old('business_name') }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🥬</span>
                            <select class="form-input" name="category_id" style="cursor:pointer; background: transparent; border: none; outline: none; -webkit-appearance: none;">
                                <option value="" style="color: #94A3B8;">Select type</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->emoji }} {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Vehicle Registration Number</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🚗</span>
                        <input class="form-input" type="text" name="vehicle_number" placeholder="e.g. WP CAB 1234" value="{{ old('vehicle_number') }}">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-submit">
                Create Account &nbsp;→
            </button>
        </form>

        <!-- Redirect to Login -->
        <div class="card-footer">
            Already have an account?
            <a href="{{ route('login') }}">Sign in</a>
        </div>

    </div>

    <!-- Javascript Handlers -->
    <script>
        function selectRole(role, el) {
            document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
            el.classList.add('selected');
            document.getElementById('role-input').value = role;
            
            const vendorSection = document.getElementById('vendor-section');
            if (role === 'vendor') {
                vendorSection.classList.add('show');
            } else {
                vendorSection.classList.remove('show');
            }
        }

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
            const form = document.getElementById('registerForm');
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const phoneInput = document.getElementById('phone');
            const pw1Input = document.getElementById('pw1');
            const pw2Input = document.getElementById('pw2');

            const nameWrapper = document.getElementById('name-wrapper');
            const emailWrapper = document.getElementById('email-wrapper');
            const phoneWrapper = document.getElementById('phone-wrapper');
            const pw1Wrapper = document.getElementById('pw1-wrapper');
            const pw2Wrapper = document.getElementById('pw2-wrapper');

            const nameError = document.getElementById('name-error');
            const emailError = document.getElementById('email-error');
            const phoneError = document.getElementById('phone-error');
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

            // 1. Name validation: letters and spaces only
            function validateName() {
                const val = nameInput.value.trim();
                if (val === "") {
                    clearError(nameInput, nameWrapper, nameError);
                    return true;
                }
                if (!/^[a-zA-Z\s]+$/.test(val)) {
                    showError(nameInput, nameWrapper, nameError, "Name must only contain letters and spaces.");
                    return false;
                }
                clearError(nameInput, nameWrapper, nameError);
                return true;
            }

            // 2. Email validation: valid format, one @, at most one .com, at most one gmail, no symbols
            function validateEmail() {
                const val = emailInput.value.trim().toLowerCase();
                if (val === "") {
                    clearError(emailInput, emailWrapper, emailError);
                    return true;
                }

                const atCount = (val.match(/@/g) || []).length;
                const comCount = (val.match(/\.com/g) || []).length;
                const gmailCount = (val.match(/gmail/g) || []).length;
                
                // standard email format checker
                const basicPattern = /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/;
                const invalidSymbols = /[^a-z0-9.@_+-\s]/i.test(val);

                if (!basicPattern.test(val)) {
                    showError(emailInput, emailWrapper, emailError, "Please enter a valid email format.");
                    return false;
                }
                if (atCount !== 1) {
                    showError(emailInput, emailWrapper, emailError, "Email must contain exactly one '@' symbol.");
                    return false;
                }
                if (comCount > 1) {
                    showError(emailInput, emailWrapper, emailError, "Email can contain at most one '.com'.");
                    return false;
                }
                if (gmailCount > 1) {
                    showError(emailInput, emailWrapper, emailError, "Email can contain at most one 'gmail' reference.");
                    return false;
                }
                if (invalidSymbols) {
                    showError(emailInput, emailWrapper, emailError, "Email contains invalid special characters.");
                    return false;
                }

                clearError(emailInput, emailWrapper, emailError);
                return true;
            }

            // 3. Phone validation: exactly 10 numbers, no characters or symbols
            function validatePhone() {
                const val = phoneInput.value.trim();
                if (val === "") {
                    clearError(phoneInput, phoneWrapper, phoneError);
                    return true;
                }
                if (!/^\d{10}$/.test(val)) {
                    showError(phoneInput, phoneWrapper, phoneError, "Phone number must be exactly 10 digits (numbers only).");
                    return false;
                }
                clearError(phoneInput, phoneWrapper, phoneError);
                return true;
            }

            // 4. Password validation: 8 to 16 characters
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

            // 5. Confirm password validation: matches password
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

            // Bind input event listeners
            nameInput.addEventListener('input', validateName);
            emailInput.addEventListener('input', validateEmail);
            phoneInput.addEventListener('input', validatePhone);
            pw1Input.addEventListener('input', () => { validatePassword(); validateConfirmPassword(); });
            pw2Input.addEventListener('input', validateConfirmPassword);

            // Block form submission if validations are not passing
            form.addEventListener('submit', function(e) {
                const isNameValid = validateName();
                const isEmailValid = validateEmail();
                const isPhoneValid = validatePhone();
                const isPwValid = validatePassword();
                const isConfirmPwValid = validateConfirmPassword();

                if (!isNameValid || !isEmailValid || !isPhoneValid || !isPwValid || !isConfirmPwValid) {
                    e.preventDefault();
                    alert("Please correct the invalid fields highlighted in red before submitting.");
                }
            });
        });
    </script>
</body>
</html>
