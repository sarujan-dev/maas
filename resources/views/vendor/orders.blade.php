<!DOCTYPE html>
<html>
<head>
    <title>Orders - MaaS Vendor</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; padding: 24px; }
        .back { color: #2563EB; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        h1 { font-size: 22px; font-weight: 800; margin-bottom: 20px; }

        .flash { border-radius: 10px; padding: 12px 16px; margin-bottom: 16px; font-size: 13px; font-weight: 500; }
        .flash.success { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }

        /* Stats */
        .stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 14px; margin-bottom: 24px; }
        .stat { background: #fff; border-radius: 14px; padding: 18px; border: 1px solid #E5E7EB; text-align: center; }
        .stat .num { font-size: 26px; font-weight: 800; }
        .stat .lbl { font-size: 12px; color: #6B7280; margin-top: 4px; }
        .stat.pending  .num { color: #D97706; }
        .stat.accepted .num { color: #2563EB; }
        .stat.delivered .num { color: #22C55E; }

        /* Order card */
        .order-card {
            background: #fff; border-radius: 16px; border: 1px solid #E5E7EB;
            padding: 20px; margin-bottom: 14px;
        }
        .order-card.new { border-color: #2563EB; background: #EFF6FF; }

        .oc-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .oc-num  { font-weight: 800; font-size: 15px; }
        .oc-user { font-size: 13px; color: #6B7280; margin-top: 3px; }
        .oc-addr { font-size: 13px; color: #6B7280; margin-bottom: 12px; }

        .items-list { background: #F9FAFB; border-radius: 10px; padding: 12px; margin-bottom: 12px; }
        .item-row { display: flex; justify-content: space-between; font-size: 13px; padding: 4px 0; }
        .item-row:not(:last-child) { border-bottom: 1px solid #E5E7EB; margin-bottom: 4px; padding-bottom: 4px; }

        .oc-total { font-weight: 800; font-size: 16px; color: #2563EB; margin-bottom: 12px; }

        .badge { display: inline-flex; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .badge.pending    { background: #FFFBEB; color: #D97706; }
        .badge.accepted   { background: #EFF6FF; color: #2563EB; }
        .badge.on_the_way { background: #F5F3FF; color: #7C3AED; }
        .badge.delivered  { background: #F0FDF4; color: #15803D; }
        .badge.cancelled  { background: #FEF2F2; color: #DC2626; }

        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn { padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; font-family: 'Inter', sans-serif; }
        .btn-accept  { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }
        .btn-onway   { background: #F5F3FF; color: #7C3AED; border: 1px solid #DDD6FE; }
        .btn-deliver { background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE; }
        .btn-reject  { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
        .btn:hover { opacity: .85; }

        .empty { text-align: center; padding: 48px; color: #9CA3AF; }
        .empty .icon { font-size: 48px; margin-bottom: 12px; }
    </style>
</head>
<body>

<a href="{{ route('vendor.dashboard') }}" class="back">← Dashboard</a>
<h1>📋 Orders</h1>

@if(session('success'))
<div class="flash success">✅ {{ session('success') }}</div>
@endif

@if($errors->any())
<div class="flash" style="background:#FEF2F2;color:#DC2626;border:1px solid #FECACA;">
    ⚠️ {{ $errors->first() }}
</div>
@endif

<!-- Stats -->
<div class="stats">
    <div class="stat pending">
        <div class="num">{{ $pendingCount }}</div>
        <div class="lbl">Pending</div>
    </div>
    <div class="stat accepted">
        <div class="num">{{ $acceptedCount }}</div>
        <div class="lbl">Accepted</div>
    </div>
    <div class="stat delivered">
        <div class="num">{{ $deliveredCount }}</div>
        <div class="lbl">Delivered</div>
    </div>
</div>

<!-- Orders -->
@forelse($orders as $order)
<div class="order-card {{ $order->status === 'pending' ? 'new' : '' }}">
    <div class="oc-head">
        <div>
            <div class="oc-num">#{{ $order->order_number }}</div>
            <div class="oc-user">{{ $order->user->name }} · {{ $order->created_at->diffForHumans() }}</div>
        </div>
        <span class="badge {{ $order->status }}">
            {{ ucwords(str_replace('_',' ',$order->status)) }}
        </span>
    </div>

    <div class="oc-addr">📍 {{ $order->delivery_address }}</div>

    <!-- Items -->
    <div class="items-list">
        @foreach($order->items as $item)
        <div class="item-row">
            <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
            <span style="font-weight:600;">Rs {{ number_format($item->subtotal, 0) }}</span>
        </div>
        @endforeach
    </div>

    <div class="oc-total">Total: Rs {{ number_format($order->total_amount, 0) }}</div>

    <!-- Actions -->
    <div class="actions">
        @if($order->status === 'pending')
        <form method="POST" action="{{ route('vendor.orders.accept', $order->id) }}">
            @csrf <button class="btn btn-accept">✓ Accept</button>
        </form>
        <form method="POST" action="{{ route('vendor.orders.reject', $order->id) }}">
            @csrf <button class="btn btn-reject">✕ Reject</button>
        </form>

        @elseif($order->status === 'accepted')
        <form method="POST" action="{{ route('vendor.orders.ontheway', $order->id) }}">
            @csrf <button class="btn btn-onway">🚐 On the Way</button>
        </form>

      @elseif($order->status === 'on_the_way')
      <div class="oi-actions" style="flex-direction:column;align-items:stretch;gap:8px;">
     <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:8px;padding:8px 12px;font-size:12px;color:#2563EB;font-weight:600;">
        🔑 Ask customer for their 6-digit delivery code
    </div>
    <form method="POST" action="{{ route('vendor.orders.verify-otp', $order->id) }}" style="display:flex;gap:6px;">
        @csrf
        <input type="text" name="otp" maxlength="6" placeholder="Enter code"
            style="flex:1;padding:8px 10px;border:1.5px solid #E5E7EB;border-radius:8px;font-size:13px;font-family:Inter,sans-serif;letter-spacing:2px;text-align:center;">
        <button class="btn btn-primary" type="submit">✓ Confirm Delivery</button>
    </form>
</div>
@endif
    </div>
</div>
@empty
<div class="empty">
    <div class="icon">📋</div>
    <div>No orders yet.</div>
</div>
@endforelse

</body>
</html>
