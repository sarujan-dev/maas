<!DOCTYPE html>
<html>
<head>
    <title>Orders - MaaS Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; padding: 24px; }
        .header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .header h1 { font-size: 22px; font-weight: 800; }
        .back { color: #2563EB; font-weight: 600; font-size: 13px; text-decoration: none; }

        .stats { display: grid; grid-template-columns: repeat(5,1fr); gap: 14px; margin-bottom: 24px; }
        .stat { background: #fff; border-radius: 14px; padding: 16px; border: 1px solid #E5E7EB; text-align: center; }
        .stat .num { font-size: 24px; font-weight: 800; }
        .stat .lbl { font-size: 12px; color: #6B7280; margin-top: 4px; }

        .card { background: #fff; border-radius: 16px; border: 1px solid #E5E7EB; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: #9CA3AF; border-bottom: 1px solid #E5E7EB; }
        tbody td { padding: 13px 16px; border-bottom: 1px solid #F3F4F6; font-size: 13.5px; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #F9FAFB; }

        .badge { display: inline-flex; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
        .badge.pending    { background: #FFFBEB; color: #D97706; }
        .badge.accepted   { background: #EFF6FF; color: #2563EB; }
        .badge.on_the_way { background: #F5F3FF; color: #7C3AED; }
        .badge.delivered  { background: #F0FDF4; color: #15803D; }
        .badge.cancelled  { background: #FEF2F2; color: #DC2626; }
    </style>
</head>
<body>

<div class="header">
    <h1>📦 Order Management</h1>
    <a href="{{ route('admin.dashboard') }}" class="back">← Dashboard</a>
</div>

<!-- Stats -->
<div class="stats">
    <div class="stat">
        <div class="num" style="color:#2563EB;">{{ $totalOrders }}</div>
        <div class="lbl">Total Orders</div>
    </div>
    <div class="stat">
        <div class="num" style="color:#D97706;">{{ $pendingOrders }}</div>
        <div class="lbl">Pending</div>
    </div>
    <div class="stat">
        <div class="num" style="color:#22C55E;">{{ $deliveredOrders }}</div>
        <div class="lbl">Delivered</div>
    </div>
    <div class="stat">
        <div class="num" style="color:#DC2626;">{{ $cancelledOrders }}</div>
        <div class="lbl">Cancelled</div>
    </div>
    <div class="stat">
        <div class="num" style="color:#8B5CF6;">Rs {{ number_format($totalRevenue) }}</div>
        <div class="lbl">Revenue</div>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Vendor</th>
                <th>Items</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td><strong style="color:#2563EB;">#{{ $order->order_number }}</strong></td>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->vendor->business_name }}</td>
                <td style="color:#6B7280;">{{ $order->items->count() }} items</td>
                <td><strong>Rs {{ number_format($order->total_amount) }}</strong></td>
                <td>
                    <span class="badge {{ $order->status }}">
                        {{ ucwords(str_replace('_',' ',$order->status)) }}
                    </span>
                </td>
                <td style="color:#9CA3AF;font-size:12px;">{{ $order->created_at->format('M d, Y h:i A') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:32px;color:#9CA3AF;">No orders found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $orders->links() }}</div>

</body>
</html>
