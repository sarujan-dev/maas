<!DOCTYPE html>
<html>
<head>
    <title>My Orders - MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; padding: 24px; }
        .back { color: #2563EB; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        h1 { font-size: 22px; font-weight: 800; margin-bottom: 20px; }

        .order-card {
            background: #fff; border-radius: 16px; border: 1px solid #E5E7EB;
            padding: 20px; margin-bottom: 14px; display: flex;
            align-items: center; gap: 16px;
        }
        .oc-num   { font-weight: 800; font-size: 15px; color: #2563EB; }
        .oc-vendor{ font-size: 13px; color: #6B7280; margin-top: 3px; }
        .oc-info  { flex: 1; }
        .oc-total { font-weight: 800; font-size: 16px; }
        .oc-date  { font-size: 12px; color: #9CA3AF; margin-top: 3px; }

        .badge { display: inline-flex; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .badge.pending    { background: #FFFBEB; color: #D97706; }
        .badge.accepted   { background: #EFF6FF; color: #2563EB; }
        .badge.on_the_way { background: #F5F3FF; color: #7C3AED; }
        .badge.delivered  { background: #F0FDF4; color: #15803D; }
        .badge.cancelled  { background: #FEF2F2; color: #DC2626; }

        .btn-track {
            background: #2563EB; color: #fff; padding: 8px 16px;
            border-radius: 8px; font-size: 13px; font-weight: 600;
            text-decoration: none;
        }
        .empty { text-align: center; padding: 48px; color: #9CA3AF; }
        .empty .icon { font-size: 48px; margin-bottom: 12px; }
    </style>
</head>
<body>

<a href="{{ route('user.home') }}" class="back">← Back to Map</a>
<h1>📦 My Orders</h1>

@forelse($orders as $order)
<div class="order-card">
    <div class="oc-info">
        <div class="oc-num">#{{ $order->order_number }}</div>
        <div class="oc-vendor">{{ $order->vendor->business_name }}</div>
        <div style="margin-top:8px;">
            <span class="badge {{ $order->status }}">
                {{ ucwords(str_replace('_',' ',$order->status)) }}
            </span>
        </div>
    </div>
    <div style="text-align:right;">
        <div class="oc-total">Rs {{ number_format($order->total_amount, 0) }}</div>
        <div class="oc-date">{{ $order->created_at->format('M d, Y h:i A') }}</div>
        <div style="margin-top:8px;">
            <a href="{{ route('user.orders.track', $order->id) }}" class="btn-track">Track →</a>
        </div>
    </div>
</div>
@empty
<div class="empty">
    <div class="icon">📦</div>
    <div>No orders yet.</div>
    <a href="{{ route('user.home') }}" style="color:#2563EB;font-weight:600;font-size:13px;">Browse Vendors →</a>
</div>
@endforelse

</body>
</html>
