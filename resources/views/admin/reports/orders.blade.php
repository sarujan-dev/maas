<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size:11px; color:#1a1a2e; background:#fff; }

    /* Header */
    .header { background:linear-gradient(135deg,#064E3B,#10B981); padding:24px 32px; color:#fff; }
    .header-top { display:flex; justify-content:space-between; align-items:center; }
    .logo { font-size:24px; font-weight:900; letter-spacing:-0.5px; }
    .logo span { font-size:11px; font-weight:400; opacity:.8; display:block; }
    .report-title { text-align:right; }
    .report-title h1 { font-size:18px; font-weight:700; }
    .report-title p  { font-size:10px; opacity:.8; margin-top:3px; }
    .header-meta { margin-top:14px; padding-top:14px; border-top:1px solid rgba(255,255,255,.2); display:flex; gap:32px; }
    .meta-item span { font-size:9px; opacity:.7; display:block; text-transform:uppercase; letter-spacing:.5px; }
    .meta-item strong { font-size:13px; }

    /* Stats */
    .stats { display:flex; gap:12px; padding:20px 32px; background:#f8fafc; border-bottom:2px solid #e2e8f0; }
    .stat-box { flex:1; background:#fff; border-radius:10px; padding:14px 16px; border:1px solid #e2e8f0; text-align:center; }
    .stat-box .val { font-size:20px; font-weight:800; margin-bottom:3px; }
    .stat-box .lbl { font-size:9px; color:#64748b; text-transform:uppercase; letter-spacing:.5px; }
    .stat-green  { color:#10B981; }
    .stat-orange { color:#F59E0B; }
    .stat-red    { color:#EF4444; }
    .stat-blue   { color:#3B82F6; }
    .stat-purple { color:#8B5CF6; }

    /* Table */
    .table-wrap { padding:20px 32px; }
    .section-title { font-size:13px; font-weight:700; margin-bottom:12px; color:#0f172a; display:flex; align-items:center; gap:8px; }
    table { width:100%; border-collapse:collapse; }
    thead tr { background:#10B981; color:#fff; }
    thead th { padding:10px 12px; text-align:left; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; }
    tbody tr:nth-child(even) { background:#f0fdf4; }
    tbody tr:hover { background:#dcfce7; }
    tbody td { padding:9px 12px; font-size:10px; border-bottom:1px solid #e2e8f0; }
    .badge { display:inline-block; padding:3px 9px; border-radius:999px; font-size:9px; font-weight:700; }
    .badge-delivered  { background:#dcfce7; color:#15803d; }
    .badge-pending    { background:#fef9c3; color:#854d0e; }
    .badge-accepted   { background:#dbeafe; color:#1d4ed8; }
    .badge-on_the_way { background:#f3e8ff; color:#7e22ce; }
    .badge-cancelled  { background:#fee2e2; color:#b91c1c; }
    .amount { font-weight:700; color:#10B981; }

    /* Footer */
    .footer { padding:16px 32px; background:#f8fafc; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; font-size:9px; color:#94a3b8; }
</style>
</head>
<body>

<div class="header">
    <div class="header-top">
        <div class="logo">🚐 MaaS Platform <span>Mobility as a Service</span></div>
        <div class="report-title">
            <h1>📋 Orders Report</h1>
            <p>Generated on {{ now()->format('d M Y, h:i A') }}</p>
        </div>
    </div>
    <div class="header-meta">
        <div class="meta-item"><span>Period</span><strong>{{ \Carbon\Carbon::parse($from)->format('d M Y') }} — {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</strong></div>
        <div class="meta-item"><span>Total Orders</span><strong>{{ $stats['total'] }}</strong></div>
        <div class="meta-item"><span>Revenue</span><strong>Rs {{ number_format($stats['revenue'], 2) }}</strong></div>
        <div class="meta-item"><span>Report By</span><strong>Administrator</strong></div>
    </div>
</div>

<div class="stats">
    <div class="stat-box"><div class="val stat-blue">{{ $stats['total'] }}</div><div class="lbl">Total Orders</div></div>
    <div class="stat-box"><div class="val stat-orange">{{ $stats['pending'] }}</div><div class="lbl">Pending</div></div>
    <div class="stat-box"><div class="val stat-blue">{{ $stats['accepted'] }}</div><div class="lbl">Accepted</div></div>
    <div class="stat-box"><div class="val stat-green">{{ $stats['delivered'] }}</div><div class="lbl">Delivered</div></div>
    <div class="stat-box"><div class="val stat-red">{{ $stats['cancelled'] }}</div><div class="lbl">Cancelled</div></div>
    <div class="stat-box"><div class="val stat-green">Rs {{ number_format($stats['revenue'], 0) }}</div><div class="lbl">Total Revenue</div></div>
</div>

<div class="table-wrap">
    <div class="section-title">📋 Order Details</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Order No.</th>
                <th>Customer</th>
                <th>Vendor</th>
                <th>Date</th>
                <th>Status</th>
                <th>Amount</th>
                <th>Delivery Address</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $i => $order)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $order->order_number }}</strong></td>
                <td>{{ $order->user->name ?? '—' }}</td>
                <td>{{ $order->vendor->business_name ?? '—' }}</td>
                <td>{{ $order->created_at->format('d M Y h:i A') }}</td>
                <td><span class="badge badge-{{ $order->status }}">{{ ucwords(str_replace('_',' ',$order->status)) }}</span></td>
                <td class="amount">Rs {{ number_format($order->total_amount, 2) }}</td>
                <td>{{ Str::limit($order->delivery_address, 40) }}</td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;padding:20px;color:#94a3b8;">No orders found for this period.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="footer">
    <span>MaaS Platform — Confidential Report</span>
    <span>Total: {{ $stats['total'] }} orders | Revenue: Rs {{ number_format($stats['revenue'], 2) }}</span>
    <span>{{ now()->format('d M Y h:i A') }}</span>
</div>

</body>
</html>
