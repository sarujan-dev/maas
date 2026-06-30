<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Inter, Arial, sans-serif; background: #F9FAFB; margin: 0; padding: 0; }
        .wrap { max-width: 480px; margin: 40px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
        .header { padding: 32px; text-align: center; }
        .header.approved { background: #22C55E; }
        .header.rejected { background: #EF4444; }
        .header .logo { font-size: 24px; font-weight: 800; color: #fff; }
        .header .sub { font-size: 13px; color: rgba(255,255,255,.8); margin-top: 4px; }
        .body { padding: 36px 40px; text-align: center; }
        .icon { font-size: 52px; margin-bottom: 16px; }
        .title { font-size: 20px; font-weight: 800; color: #111827; margin-bottom: 8px; }
        .msg { font-size: 14px; color: #4B5563; line-height: 1.6; margin-bottom: 24px; }
        .btn {
            display: inline-block;
            background: #2563EB;
            color: #fff;
            padding: 12px 32px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
        }
        .footer { background: #F9FAFB; padding: 20px; text-align: center; font-size: 12px; color: #9CA3AF; border-top: 1px solid #E5E7EB; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="header {{ $status }}">
        <div class="logo">🚐 MaaS</div>
        <div class="sub">Mobility as a Service</div>
    </div>
    <div class="body">
        @if($status === 'approved')
            <div class="icon">🎉</div>
            <div class="title">Congratulations {{ $vendor->user->name }}!</div>
            <p class="msg">
                Your vendor account <strong>{{ $vendor->business_name }}</strong>
                has been approved. You can now login and start selling!
            </p>
            <a href="{{ url('/vendor/dashboard') }}" class="btn">Go to Dashboard</a>
        @else
            <div class="icon">😔</div>
            <div class="title">Application Not Approved</div>
            <p class="msg">
                Unfortunately your vendor account <strong>{{ $vendor->business_name }}</strong>
                was not approved at this time. Please contact support for more information.
            </p>
        @endif
    </div>
    <div class="footer">© {{ date('Y') }} MaaS Platform</div>
</div>
</body>
</html>
