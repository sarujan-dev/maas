<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Inter, Arial, sans-serif; background: #F9FAFB; margin: 0; padding: 0; }
        .wrap { max-width: 480px; margin: 40px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
        .header { background: #22C55E; padding: 32px; text-align: center; }
        .header .logo { font-size: 24px; font-weight: 800; color: #fff; }
        .header .sub { font-size: 13px; color: rgba(255,255,255,.85); margin-top: 4px; }
        .body { padding: 36px 40px; text-align: center; }
        .icon { font-size: 48px; margin-bottom: 12px; }
        .hi { font-size: 18px; font-weight: 700; color: #111827; margin-bottom: 8px; }
        .msg { font-size: 14px; color: #4B5563; line-height: 1.6; margin-bottom: 20px; }
        .order-box {
            background: #F0FDF4; border-radius: 12px; padding: 14px;
            margin-bottom: 24px; font-size: 13.5px; color: #15803D; font-weight: 600;
        }
        .otp-label { font-size: 12.5px; color: #6B7280; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 10px; }
        .otp-box {
            display: inline-block;
            background: #EFF6FF; border: 2px dashed #2563EB;
            border-radius: 14px; padding: 18px 40px;
            font-size: 38px; font-weight: 900;
            letter-spacing: 10px; color: #2563EB;
            margin-bottom: 20px;
        }
        .warn-box {
            background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 12px;
            padding: 14px; text-align: left; font-size: 12.5px; color: #92400E; line-height: 1.6;
        }
        .footer { background: #F9FAFB; padding: 20px; text-align: center; font-size: 12px; color: #9CA3AF; border-top: 1px solid #E5E7EB; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <div class="logo">✅ Order Accepted!</div>
        <div class="sub">MaaS — Mobility as a Service</div>
    </div>
    <div class="body">
        <div class="icon">🚐</div>
        <div class="hi">Hi {{ $order->user->name }}!</div>
        <p class="msg">
            <strong>{{ $order->vendor->business_name }}</strong> has accepted your order
            and is preparing it for delivery.
        </p>
        <div class="order-box">
            Order #{{ $order->order_number }} · Rs {{ number_format($order->total_amount, 0) }}
        </div>

        <div class="otp-label">Your Delivery Confirmation Code</div>
        <div class="otp-box">{{ $order->delivery_otp }}</div>

        <div class="warn-box">
            🔒 <strong>Keep this code safe.</strong> When the vendor arrives with your order,
            give them this 6-digit code to confirm you received it correctly. Never share it
            before the items are physically in your hands.
        </div>
    </div>
    <div class="footer">© {{ date('Y') }} MaaS Platform · Sri Lanka</div>
</div>
</body>
</html>
