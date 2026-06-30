<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #EFF6FF, #E0EAFF);
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
        }
        .card {
            background: #fff;
            border-radius: 20px;
            padding: 48px 44px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 60px rgba(37,99,235,.12);
            text-align: center;
        }
        .icon { font-size: 52px; margin-bottom: 20px; }
        h1 { font-size: 24px; font-weight: 800; margin-bottom: 8px; }
        .sub { font-size: 14px; color: #4B5563; margin-bottom: 28px; line-height: 1.6; }

        /* OTP inputs */
        .otp-inputs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 16px;
        }
        .otp-inputs input {
            width: 52px;
            height: 60px;
            border-radius: 12px;
            border: 2px solid #E5E7EB;
            text-align: center;
            font-size: 24px;
            font-weight: 800;
            font-family: 'Inter', sans-serif;
            color: #111827;
            outline: none;
            background: #F9FAFB;
            transition: border-color .15s, box-shadow .15s;
        }
        .otp-inputs input:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 4px rgba(37,99,235,.12);
            background: #fff;
        }
        .otp-inputs input.filled {
            border-color: #2563EB;
            background: #EFF6FF;
        }

        /* Timer */
        .timer {
            font-size: 13px;
            color: #9CA3AF;
            margin-bottom: 24px;
        }
        .timer span { color: #EF4444; font-weight: 700; }

        /* Messages */
        .err {
            background: #FEF2F2;
            color: #DC2626;
            border: 1px solid #FECACA;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .suc {
            background: #F0FDF4;
            color: #15803D;
            border: 1px solid #BBF7D0;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 16px;
        }

        /* Verify button */
        .btn-verify {
            width: 100%;
            padding: 15px;
            background: #2563EB;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            margin-bottom: 16px;
            box-shadow: 0 4px 14px rgba(37,99,235,.3);
            transition: background .15s;
        }
        .btn-verify:hover { background: #1D4ED8; }

        /* Resend */
        .resend-row {
            font-size: 13.5px;
            color: #4B5563;
            margin-bottom: 16px;
        }
        .resend-btn {
            background: none;
            border: none;
            color: #2563EB;
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }
        .resend-btn:hover { text-decoration: underline; }
        .resend-btn:disabled {
            color: #9CA3AF;
            cursor: not-allowed;
            text-decoration: none;
        }

        .back-link {
            font-size: 13px;
            color: #9CA3AF;
        }
        .back-link a {
            color: #2563EB;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="card">

    <div class="icon">📧</div>
    <h1>Check your email</h1>
    <p class="sub">
        We sent a 6-digit verification code to your email address.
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

<script>
// Auto advance OTP inputs
const digits   = document.querySelectorAll('.otp-digit');
const hidden   = document.getElementById('otp-hidden');
const form     = document.getElementById('otp-form');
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

        // Auto submit when all filled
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

// Countdown timer 10 minutes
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
        resendBtn.disabled  = false;
        verifyBtn.disabled  = true;
        verifyBtn.style.opacity = '.5';
    }
}, 1000);

// Enable resend after 60 seconds
setTimeout(() => {
    resendBtn.disabled = false;
}, 60000);

// Focus first input on load
digits[0].focus();
</script>
</body>
</html>
