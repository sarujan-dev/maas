<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Inter, Arial, sans-serif; background: #F9FAFB; margin: 0; padding: 0; }
        .wrap { max-width: 480px; margin: 40px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
        .header { background: #2563EB; padding: 32px; text-align: center; }
        .header .logo { font-size: 24px; font-weight: 800; color: #fff; }
        .header .sub { font-size: 13px; color: rgba(255,255,255,.7); margin-top: 4px; }
        .body { padding: 36px 40px; text-align: center; }
        .hi { font-size: 18px; font-weight: 700; color: #111827; margin-bottom: 8px; }
        .msg { font-size: 14px; color: #4B5563; line-height: 1.6; margin-bottom: 28px; }
        .otp-box {
            display: inline-block;
            background: #EFF6FF;
            border: 2px dashed #2563EB;
            border-radius: 14px;
            padding: 18px 40px;
            font-size: 38px;
            font-weight: 900;
            letter-spacing: 10px;
            color: #2563EB;
            margin-bottom: 20px;
        }
        .expire { font-size: 13px; color: #9CA3AF; margin-bottom: 28px; }
        .expire span { color: #EF4444; font-weight: 600; }
        .note { font-size: 12.5px; color: #9CA3AF; line-height: 1.6; }
        .footer { background: #F9FAFB; padding: 20px; text-align: center; font-size: 12px; color: #9CA3AF; border-top: 1px solid #E5E7EB; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <div class="logo">🚐 MaaS</div>
        <div class="sub">Mobility as a Service</div>
    </div>
    <div class="body">
        <div class="hi">Hi {{ $userName }}! 👋</div>
        <p class="msg">Use the verification code below to confirm your account.</p>
        <div class="otp-box">{{ $otp }}</div>
        <div class="expire">This code expires in <span>10 minutes</span></div>
        <p class="note">If you didn't create a MaaS account, ignore this email.</p>
    </div>
    <div class="footer">© {{ date('Y') }} MaaS Platform</div>
</div>
</body>
</html>
