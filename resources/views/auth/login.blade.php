<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MaaS Platform</title>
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
        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
            color: var(--text-1);
        }

        .page {
            display: grid;
            grid-template-columns: 55fr 45fr;
            min-height: 100vh;
        }

        /* ═══════════════════════
           LEFT — brand panel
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
    line-height: 1.7; max-width: 380px; margin-bottom: 24px;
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

.trust-badge {
    position: relative; z-index: 1;
    margin-top: 20px;
    display: flex; align-items: center; gap: 12px;
    background: rgba(0,0,0,.2);
    border-radius: 12px; padding: 14px 18px;
    border: 1px solid rgba(255,255,255,.1);
}
.trust-icon { font-size: 22px; }
.trust-text { font-size: 13px; color: rgba(255,255,255,.8); line-height: 1.5; }
.trust-text strong { color: #fff; display: block; margin-bottom: 2px; }

        /* ═══════════════════════
           RIGHT — form panel
        ═══════════════════════ */
        .right {
            background: var(--surface);
            display: flex; align-items: center; justify-content: center;
            padding: 48px 56px;
        }

        .form-box { width: 100%; max-width: 380px; }

        /* Header */
        .form-header { text-align: center; margin-bottom: 36px; }
        .form-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--blue-light); border-radius: 999px;
            padding: 6px 16px; margin-bottom: 20px;
            font-size: 12.5px; font-weight: 600; color: var(--blue);
        }
        .form-badge .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--blue); }
        .form-header h2 { font-size: 28px; font-weight: 800; margin-bottom: 8px; letter-spacing: -.3px; }
        .form-header p  { font-size: 14px; color: var(--text-2); }

        /* Error */
        .err-box {
            background: #FEF2F2; border: 1px solid #FECACA;
            border-radius: 10px; padding: 12px 14px;
            margin-bottom: 20px; font-size: 13px; color: #DC2626;
            display: flex; align-items: center; gap: 8px;
        }

        /* Field */
        .field { margin-bottom: 16px; }
        .field-label {
            display: block; font-size: 12.5px; font-weight: 600;
            color: var(--text-2); margin-bottom: 7px;
        }
        .field-wrap {
            display: flex; align-items: center; gap: 10px;
            border: 1.5px solid var(--border); border-radius: 12px;
            padding: 13px 16px; background: var(--bg);
            transition: all .2s;
        }
        .field-wrap:focus-within {
            border-color: var(--blue);
            background: var(--surface);
            box-shadow: 0 0 0 4px rgba(37,99,235,.08);
        }
        .f-icon  { font-size: 16px; color: var(--text-3); flex-shrink: 0; }
        .f-input {
            flex: 1; border: none; outline: none; background: transparent;
            font-family: 'Inter', sans-serif; font-size: 14px; color: var(--text-1);
        }
        .f-input::placeholder { color: var(--text-3); }
        .f-eye   { color: var(--text-3); cursor: pointer; font-size: 16px; padding: 2px; }
        .f-eye:hover { color: var(--text-2); }

        /* Options row */
        .options-row {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px;
        }
        .remember {
            display: flex; align-items: center; gap: 8px;
            font-size: 13.5px; color: var(--text-2); cursor: pointer;
        }
        .remember input { width: 16px; height: 16px; accent-color: var(--blue); cursor: pointer; }
        .forgot-link {
            font-size: 13.5px; font-weight: 600; color: var(--blue);
            text-decoration: none;
        }
        .forgot-link:hover { text-decoration: underline; }

        /* Submit */
        .btn-submit {
            width: 100%; padding: 15px;
            background: var(--blue); color: #fff;
            border: none; border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 15px; font-weight: 700;
            cursor: pointer; letter-spacing: .2px;
            transition: background .15s, transform .1s, box-shadow .15s;
            box-shadow: 0 4px 16px rgba(37,99,235,.4);
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-submit:hover  { background: var(--blue-dark); box-shadow: 0 6px 20px rgba(37,99,235,.45); }
        .btn-submit:active { transform: scale(.99); }

        /* Footer */
        .form-footer {
            text-align: center; margin-top: 28px;
            font-size: 13.5px; color: var(--text-2);
        }
        .form-footer a { color: var(--blue); font-weight: 700; text-decoration: none; }
        .form-footer a:hover { text-decoration: underline; }

        /* Responsive */
        @media (max-width: 900px) {
            .page { grid-template-columns: 1fr; }
            .left  { display: none; }
            .right { padding: 40px 28px; }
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
            <h1>Smart Mobility,<br><span>Better</span> Tomorrow</h1>
            <p>Connect with nearby mobile vendors, track in real-time, place orders and enjoy convenient services at your doorstep.</p>

            <div class="feat-list">
                <div class="feat-item">
                    <div class="feat-icon">📍</div>
                    <div>
                        <div class="feat-text">Live Vendor Tracking</div>
                        <div class="feat-sub">See vendors moving in real-time on the map</div>
                    </div>
                </div>
                <div class="feat-item">
                    <div class="feat-icon">🛒</div>
                    <div>
                        <div class="feat-text">Easy Ordering</div>
                        <div class="feat-sub">Browse products and place orders instantly</div>
                    </div>
                </div>
                <div class="feat-item">
                    <div class="feat-icon">🔔</div>
                    <div>
                        <div class="feat-text">Real-time Updates</div>
                        <div class="feat-sub">Get notified at every step of your order</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="trust-badge">
            <div class="trust-icon">🛡️</div>
            <div class="trust-text">
                <strong>Secure &amp; Trusted Platform</strong>
                Your data is protected with advanced security
            </div>
        </div>
    </div>

    <!-- ══════════ RIGHT ══════════ -->
    <div class="right">
        <div class="form-box">

            <div class="form-header">
                <div class="form-badge">
                    <span class="dot"></span>
                    MaaS Platform
                </div>
                <h2>Welcome Back!</h2>
                <p>Sign in to your account to continue</p>
            </div>

            @if($errors->any())
            <div class="err-box">
                ⚠️ {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label class="field-label">Email Address</label>
                    <div class="field-wrap">
                        <span class="f-icon">✉️</span>
                        <input
                            class="f-input"
                            type="email"
                            name="email"
                            placeholder="you@example.com"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="field">
                    <label class="field-label">Password</label>
                    <div class="field-wrap">
                        <span class="f-icon">🔒</span>
                        <input
                            class="f-input"
                            type="password"
                            name="password"
                            id="pw"
                            placeholder="Enter your password"
                            required
                        >
                        <span class="f-eye" onclick="togglePw()">👁</span>
                    </div>
                </div>

                <div class="options-row">
                    <label class="remember">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Remember me
                    </label>
                    @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-submit">
                    Sign In &nbsp;→
                </button>
            </form>

            <div class="form-footer">
                Don't have an account?
                <a href="{{ route('register') }}">Create account</a>
            </div>

        </div>
    </div>
</div>

<script>
function togglePw() {
    const f = document.getElementById('pw');
    f.type = f.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
