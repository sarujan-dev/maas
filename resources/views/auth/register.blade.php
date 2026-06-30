<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — MaaS Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --blue:      #2563EB;
            --blue-dark: #1D4ED8;
            --blue-light:#EFF6FF;
            --text-1:    #111827;
            --text-2:    #4B5563;
            --text-3:    #9CA3AF;
            --border:    #E5E7EB;
            --surface:   #FFFFFF;
            --bg:        #F8FAFF;
        }
        html, body { font-family: 'Inter', sans-serif; color: var(--text-1); }

        .page {
            display: grid;
            grid-template-columns: 55fr 45fr;
            min-height: 100vh;
        }

        /* ═══════════════════════
           LEFT
        ═══════════════════════ */
        .left {
    background: linear-gradient(145deg, #1e3a8a 0%, #2563EB 50%, #3b82f6 100%);
    display: flex;
    flex-direction: column;
    padding: 48px;
    position: relative;
    overflow: hidden;
}
.left::before {
    content: ''; position: absolute;
    top: -100px; right: -100px;
    width: 400px; height: 400px;
    border-radius: 50%; background: rgba(255,255,255,.06);
}
.left::after {
    content: ''; position: absolute;
    bottom: -80px; left: -80px;
    width: 300px; height: 300px;
    border-radius: 50%; background: rgba(255,255,255,.04);
}

.logo {
    display: flex; align-items: center; gap: 12px;
    margin-bottom: 32px; position: relative; z-index: 1;
}
.logo-icon { width: 46px; height: 46px; background: rgba(255,255,255,.2); border-radius: 12px; display: grid; place-items: center; font-size: 22px; border: 1px solid rgba(255,255,255,.3); }
.logo-name { font-size: 22px; font-weight: 800; color: #fff; }
.logo-sub  { font-size: 11px; color: rgba(255,255,255,.7); margin-top: 1px; }

.hero {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
}
.hero h1 {
    font-size: 38px; font-weight: 800; color: #fff;
    line-height: 1.15; letter-spacing: -.5px; margin-bottom: 16px;
}
.hero h1 span { color: rgba(255,255,255,.6); }
.hero p {
    font-size: 15px; color: rgba(255,255,255,.75);
    line-height: 1.7; max-width: 360px; margin-bottom: 24px;
}

.feat-list { display: flex; flex-direction: column; gap: 12px; }
.feat-item {
    display: flex; align-items: center; gap: 14px;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 14px; padding: 12px 16px;
}
.feat-icon { font-size: 20px; flex-shrink: 0; }
.feat-text { color: rgba(255,255,255,.9); font-size: 13.5px; font-weight: 500; }
.feat-sub  { font-size: 12px; color: rgba(255,255,255,.55); margin-top: 2px; }

.eco-card {
    position: relative; z-index: 1;
    margin-top: 20px;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 14px; padding: 14px 18px;
    display: flex; align-items: center; gap: 12px;
}
.eco-icon { font-size: 22px; }
.eco-text { font-size: 13px; color: rgba(255,255,255,.85); font-weight: 500; line-height: 1.4; }
        /* ═══════════════════════
           RIGHT
        ═══════════════════════ */
        .right {
            background: var(--surface);
            display: flex; align-items: center; justify-content: center;
            padding: 40px 52px;
            overflow-y: auto;
        }

        .form-box { width: 100%; max-width: 440px; }
        .form-header { text-align: center; margin-bottom: 28px; }
        .form-header h2 { font-size: 26px; font-weight: 800; margin-bottom: 6px; letter-spacing: -.3px; }
        .form-header p  { font-size: 13.5px; color: var(--text-2); }

        /* Role cards */
        .role-label { font-size: 13px; font-weight: 600; color: var(--text-2); margin-bottom: 12px; }
        .role-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 24px; }
        .role-card {
            border: 2px solid var(--border); border-radius: 14px;
            padding: 20px 16px; text-align: center; cursor: pointer;
            transition: all .2s; position: relative;
        }
        .role-card:hover { border-color: #93C5FD; background: #F0F7FF; }
        .role-card.selected { border-color: var(--blue); background: var(--blue-light); }
        .role-card.selected::after {
            content: '✓'; position: absolute; top: 10px; right: 12px;
            width: 20px; height: 20px; border-radius: 50%;
            background: var(--blue); color: #fff;
            font-size: 11px; font-weight: 700;
            display: grid; place-items: center;
        }
        .rc-icon  { font-size: 30px; display: block; margin-bottom: 10px; }
        .rc-title { font-weight: 700; font-size: 14px; margin-bottom: 5px; }
        .rc-desc  { font-size: 11.5px; color: var(--text-2); line-height: 1.4; }

        /* Fields */
        .field { margin-bottom: 0; }
        .field-label { display: block; font-size: 12.5px; font-weight: 600; color: var(--text-2); margin-bottom: 6px; }
        .field-wrap {
            display: flex; align-items: center; gap: 10px;
            border: 1.5px solid var(--border); border-radius: 12px;
            padding: 12px 16px; background: var(--bg);
            transition: all .2s;
        }
        .field-wrap:focus-within { border-color: var(--blue); background: var(--surface); box-shadow: 0 0 0 4px rgba(37,99,235,.08); }
        .f-icon  { font-size: 15px; color: var(--text-3); flex-shrink: 0; }
        .f-input { flex: 1; border: none; outline: none; background: transparent; font-family: 'Inter', sans-serif; font-size: 13.5px; color: var(--text-1); }
        .f-input::placeholder { color: var(--text-3); }
        .f-eye   { color: var(--text-3); cursor: pointer; font-size: 15px; }

        .g2    { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .mt-12 { margin-top: 12px; }

        /* Vendor fields */
        .vendor-section { display: none; margin-top: 16px; }
        .vendor-section.show { display: block; }
        .section-divider {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 14px;
        }
        .section-divider::before, .section-divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }
        .section-divider span { font-size: 11.5px; font-weight: 600; color: var(--text-3); text-transform: uppercase; letter-spacing: .5px; white-space: nowrap; }

        /* Error */
        .err-box { background: #FEF2F2; border: 1px solid #FECACA; border-radius: 10px; padding: 10px 14px; margin-bottom: 16px; font-size: 13px; color: #DC2626; display: flex; align-items: center; gap: 8px; }

        /* Terms */
        .terms-row { display: flex; align-items: flex-start; gap: 10px; margin-top: 20px; margin-bottom: 20px; }
        .terms-row input { width: 16px; height: 16px; accent-color: var(--blue); margin-top: 2px; flex-shrink: 0; cursor: pointer; }
        .terms-row label { font-size: 13px; color: var(--text-2); line-height: 1.6; cursor: pointer; }
        .terms-row a { color: var(--blue); font-weight: 600; text-decoration: none; }
        .terms-row a:hover { text-decoration: underline; }

        /* Button */
        .btn-submit {
            width: 100%; padding: 15px;
            background: var(--blue); color: #fff;
            border: none; border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 15px; font-weight: 700;
            cursor: pointer; letter-spacing: .2px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background .15s, box-shadow .15s;
            box-shadow: 0 4px 16px rgba(37,99,235,.4);
            margin-bottom: 20px;
        }
        .btn-submit:hover { background: var(--blue-dark); }

        .form-footer { text-align: center; font-size: 13.5px; color: var(--text-2); }
        .form-footer a { color: var(--blue); font-weight: 700; text-decoration: none; }
        .form-footer a:hover { text-decoration: underline; }

        .copyright { text-align: center; font-size: 12px; color: var(--text-3); margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border); }

        @media (max-width: 900px) {
            .page { grid-template-columns: 1fr; }
            .left  { display: none; }
            .right { padding: 32px 24px; }
        }
        @media (max-width: 480px) {
            .g2 { grid-template-columns: 1fr; }
            .role-cards { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="page">

    <!-- ══════════ LEFT ══════════ -->
    <div class="left">
        <div class="logo">
            <div class="logo-icon">🚐</div>
            <div>
                <div class="logo-name">MaaS</div>
                <div class="logo-sub">Mobility as a Service</div>
            </div>
        </div>

        <div class="hero">
            <h1>Mobility<br><span>as a</span> Service</h1>
            <p>Connecting you with mobile vendors near you. Track, order and get what you need, on the move.</p>

            <div class="feat-list">
                <div class="feat-item">
                    <div class="feat-icon">📍</div>
                    <div>
                        <div class="feat-text">Live Vendor Tracking</div>
                        <div class="feat-sub">Track nearby vendors in real-time</div>
                    </div>
                </div>
                <div class="feat-item">
                    <div class="feat-icon">🛍️</div>
                    <div>
                        <div class="feat-text">Easy Ordering</div>
                        <div class="feat-sub">Browse and order with ease</div>
                    </div>
                </div>
                <div class="feat-item">
                    <div class="feat-icon">🔔</div>
                    <div>
                        <div class="feat-text">Real-time Notifications</div>
                        <div class="feat-sub">Stay updated on every delivery</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="eco-card">
            <div class="eco-icon">🌱</div>
            <div class="eco-text">Empowering communities with smart and sustainable mobility</div>
        </div>
    </div>

    <!-- ══════════ RIGHT ══════════ -->
    <div class="right">
        <div class="form-box">

            <div class="form-header">
                <h2>Create Your Account</h2>
                <p>Join our platform and get started today</p>
            </div>

            @if($errors->any())
            <div class="err-box">⚠️ {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="hidden" name="role" id="role-input" value="user">

                <!-- Role -->
                <div class="role-label">I want to register as</div>
                <div class="role-cards">
                    <div class="role-card selected" onclick="selectRole('user', this)">
                        <span class="rc-icon">👤</span>
                        <div class="rc-title">Customer</div>
                        <div class="rc-desc">I want to buy products from mobile vendors</div>
                    </div>
                    <div class="role-card" onclick="selectRole('vendor', this)">
                        <span class="rc-icon">🚚</span>
                        <div class="rc-title">Vendor</div>
                        <div class="rc-desc">I want to sell using my mobile van</div>
                    </div>
                </div>

                <!-- Name + Email -->
                <div class="g2">
                    <div class="field">
                        <label class="field-label">Full Name</label>
                        <div class="field-wrap">
                            <span class="f-icon">👤</span>
                            <input class="f-input" type="text" name="name" placeholder="Your full name" value="{{ old('name') }}" required>
                        </div>
                    </div>
                    <div class="field">
                        <label class="field-label">Email Address</label>
                        <div class="field-wrap">
                            <span class="f-icon">✉️</span>
                            <input class="f-input" type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" required>
                        </div>
                    </div>
                </div>

                <!-- Phone -->
                <div class="mt-12">
                    <div class="field">
                        <label class="field-label">Phone Number</label>
                        <div class="field-wrap">
                            <span class="f-icon">📞</span>
                            <input class="f-input" type="tel" name="phone" placeholder="07X XXX XXXX" value="{{ old('phone') }}">
                        </div>
                    </div>
                </div>

                <!-- Password -->
                <div class="g2 mt-12">
                    <div class="field">
                        <label class="field-label">Password</label>
                        <div class="field-wrap">
                            <span class="f-icon">🔒</span>
                            <input class="f-input" type="password" name="password" id="pw1" placeholder="Min 8 characters" required>
                            <span class="f-eye" onclick="togglePw('pw1')">👁</span>
                        </div>
                    </div>
                    <div class="field">
                        <label class="field-label">Confirm Password</label>
                        <div class="field-wrap">
                            <span class="f-icon">🔒</span>
                            <input class="f-input" type="password" name="password_confirmation" id="pw2" placeholder="Repeat password" required>
                            <span class="f-eye" onclick="togglePw('pw2')">👁</span>
                        </div>
                    </div>
                </div>

                <!-- Vendor fields -->
                <div class="vendor-section" id="vendor-section">
                    <div class="section-divider">
                        <span>Vendor Information</span>
                    </div>
                    <div class="g2">
                        <div class="field">
                            <label class="field-label">Business Name</label>
                            <div class="field-wrap">
                                <span class="f-icon">🏪</span>
                                <input class="f-input" type="text" name="business_name" placeholder="e.g. Nimal Fresh Fish" value="{{ old('business_name') }}">
                            </div>
                        </div>
                        <div class="field">
                            <label class="field-label">Category</label>
                            <div class="field-wrap">
                                <span class="f-icon">📦</span>
                                <select class="f-input" name="category_id" style="cursor:pointer;">
                                    <option value="">Select type</option>
                                    <option value="1" {{ old('category_id')==1?'selected':'' }}>🐟 Fish</option>
                                    <option value="2" {{ old('category_id')==2?'selected':'' }}>🥦 Vegetables</option>
                                    <option value="3" {{ old('category_id')==3?'selected':'' }}>🥖 Bakery</option>
                                    <option value="4" {{ old('category_id')==4?'selected':'' }}>🍦 Ice Cream</option>
                                    <option value="5" {{ old('category_id')==5?'selected':'' }}>♻️ Garbage</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mt-12">
                        <div class="field">
                            <label class="field-label">Vehicle / Registration Number</label>
                            <div class="field-wrap">
                                <span class="f-icon">🚗</span>
                                <input class="f-input" type="text" name="vehicle_number" placeholder="e.g. WP CAB 1234" value="{{ old('vehicle_number') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Terms -->
                <div class="terms-row">
                    <input type="checkbox" id="terms" name="terms" required {{ old('terms') ? 'checked' : '' }}>
                    <label for="terms">
                        I agree to the <a href="#">Terms &amp; Conditions</a> and <a href="#">Privacy Policy</a>
                    </label>
                </div>

                <button type="submit" class="btn-submit">
                    Create Account &nbsp;→
                </button>
            </form>

            <div class="form-footer">
                Already have an account? <a href="{{ route('login') }}">Sign in</a>
            </div>

            <div class="copyright">© {{ date('Y') }} MaaS Platform. All rights reserved.</div>

        </div>
    </div>
</div>

<script>
function selectRole(role, el) {
    document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('role-input').value = role;
    document.getElementById('vendor-section').classList.toggle('show', role === 'vendor');
}
function togglePw(id) {
    const f = document.getElementById(id);
    f.type = f.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
