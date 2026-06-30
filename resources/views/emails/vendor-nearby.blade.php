<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Inter, Arial, sans-serif; background: #F9FAFB; margin: 0; padding: 0; }
        .wrap { max-width: 480px; margin: 40px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
        .header { background: linear-gradient(135deg, #2563EB, #1D4ED8); padding: 32px; text-align: center; }
        .header .logo { font-size: 24px; font-weight: 800; color: #fff; }
        .header .sub  { font-size: 13px; color: rgba(255,255,255,.8); margin-top: 4px; }
        .body { padding: 36px 40px; text-align: center; }
        .icon { font-size: 56px; margin-bottom: 16px; animation: bounce 1s infinite; }
        .hi   { font-size: 20px; font-weight: 800; color: #111827; margin-bottom: 8px; }
        .msg  { font-size: 14px; color: #4B5563; line-height: 1.7; margin-bottom: 24px; }
        .info-box {
            background: #EFF6FF; border-radius: 14px; padding: 18px;
            margin-bottom: 24px; border: 1px solid #BFDBFE;
        }
        .info-box .vendor-name { font-size: 16px; font-weight: 800; color: #1D4ED8; margin-bottom: 6px; }
        .info-box .order-num   { font-size: 13px; color: #2563EB; }
        .tip-box {
            background: #FFFBEB; border: 1px solid #FDE68A;
            border-radius: 12px; padding: 14px;
            font-size: 13px; color: #92400E; line-height: 1.6; text-align: left;
        }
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
        <div class="icon">🚐</div>
        <div class="hi">Your vendor is almost here!</div>
        <p class="msg">
            Get ready! <strong>{{ $order->vendor->business_name }}</strong>
            is within 500 meters of your location and heading your way right now.
        </p>
        <div class="info-box">
            <div class="vendor-name">{{ $order->vendor->business_name }}</div>
            <div class="order-num">Order #{{ $order->order_number }} · Rs {{ number_format($order->total_amount, 0) }}</div>
        </div>
        <div class="tip-box">
            💡 <strong>Reminder:</strong> When the vendor arrives, give them your
            <strong>6-digit delivery code</strong> to confirm receipt of your order.
            You received this code in a previous email.
        </div>
    </div>
    <div class="footer">© {{ date('Y') }} MaaS Platform · Sri Lanka</div>
</div>
</body>
</html>
