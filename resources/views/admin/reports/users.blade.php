<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size:11px; color:#1a1a2e; }
    .header { background:linear-gradient(135deg,#4c1d95,#8B5CF6); padding:24px 32px; color:#fff; }
    .header-top { display:flex; justify-content:space-between; align-items:center; }
    .logo { font-size:24px; font-weight:900; }
    .logo span { font-size:11px; font-weight:400; opacity:.8; display:block; }
    .report-title h1 { font-size:18px; font-weight:700; text-align:right; }
    .report-title p  { font-size:10px; opacity:.8; text-align:right; margin-top:3px; }
    .header-meta { margin-top:14px; padding-top:14px; border-top:1px solid rgba(255,255,255,.2); display:flex; gap:32px; }
    .meta-item span { font-size:9px; opacity:.7; display:block; text-transform:uppercase; }
    .meta-item strong { font-size:13px; }
    .stats { display:flex; gap:12px; padding:20px 32px; background:#f8fafc; border-bottom:2px solid #e2e8f0; }
    .stat-box { flex:1; background:#fff; border-radius:10px; padding:14px 16px; border:1px solid #e2e8f0; text-align:center; }
    .stat-box .val { font-size:20px; font-weight:800; margin-bottom:3px; }
    .stat-box .lbl { font-size:9px; color:#64748b; text-transform:uppercase; }
    .table-wrap { padding:20px 32px; }
    .section-title { font-size:13px; font-weight:700; margin-bottom:12px; }
    table { width:100%; border-collapse:collapse; }
    thead tr { background:#8B5CF6; color:#fff; }
    thead th { padding:10px 12px; text-align:left; font-size:10px; font-weight:700; text-transform:uppercase; }
    tbody tr:nth-child(even) { background:#f5f3ff; }
    tbody td { padding:9px 12px; font-size:10px; border-bottom:1px solid #e2e8f0; }
    .active-badge   { display:inline-block; padding:3px 9px; border-radius:999px; font-size:9px; font-weight:700; background:#dcfce7; color:#15803d; }
    .inactive-badge { display:inline-block; padding:3px 9px; border-radius:999px; font-size:9px; font-weight:700; background:#f1f5f9; color:#64748b; }
    .amount { font-weight:700; color:#8B5CF6; }
    .footer { padding:16px 32px; background:#f8fafc; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; font-size:9px; color:#94a3b8; }
</style>
</head>
<body>

<div class="header">
    <div class="header-top">
        <div class="logo">🚐 MaaS Platform <span>Mobility as a Service</span></div>
        <div class="report-title">
            <h1>👥 Users Report</h1>
            <p>Generated on {{ now()->format('d M Y, h:i A') }}</p>
        </div>
    </div>
    <div class="header-meta">
        <div class="meta-item"><span>Total Customers</span><strong>{{ $stats['total'] }}</strong></div>
        <div class="meta-item"><span>Active (placed orders)</span><strong>{{ $stats['active'] }}</strong></div>
        <div class="meta-item"><span>Total Orders Placed</span><strong>{{ $stats['total_orders'] }}</strong></div>
        <div class="meta-item"><span>Total Revenue</span><strong>Rs {{ number_format($stats['total_revenue'], 2) }}</strong></div>
    </div>
</div>

<div class="stats">
    <div class="stat-box"><div class="val" style="color:#8B5CF6;">{{ $stats['total'] }}</div><div class="lbl">Total Users</div></div>
    <div class="stat-box"><div class="val" style="color:#10B981;">{{ $stats['active'] }}</div><div class="lbl">Active Users</div></div>
    <div class="stat-box"><div class="val" style="color:#F59E0B;">{{ $stats['total'] - $stats['active'] }}</div><div class="lbl">Inactive Users</div></div>
    <div class="stat-box"><div class="val" style="color:#3B82F6;">{{ $stats['total_orders'] }}</div><div class="lbl">Total Orders</div></div>
    <div class="stat-box"><div class="val" style="color:#8B5CF6;">Rs {{ number_format($stats['total_revenue'], 0) }}</div><div class="lbl">Total Revenue</div></div>
</div>

<div class="table-wrap">
    <div class="section-title">👥 Customer Details</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>City</th>
                <th>Registered</th>
                <th>Status</th>
                <th>Total Orders</th>
                <th>Delivered</th>
                <th>Total Spent</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $i => $user)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $user->name }}</strong></td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone ?? '—' }}</td>
                <td>{{ $user->city ?? '—' }}</td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    @if($user->total_orders > 0)
                        <span class="active-badge">Active</span>
                    @else
                        <span class="inactive-badge">Inactive</span>
                    @endif
                </td>
                <td style="text-align:center;">{{ $user->total_orders }}</td>
                <td style="text-align:center;">{{ $user->delivered_orders }}</td>
                <td class="amount">Rs {{ number_format($user->total_spent, 0) }}</td>
            </tr>
            @empty
            <tr><td colspan="10" style="text-align:center;padding:20px;color:#94a3b8;">No users found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="footer">
    <span>MaaS Platform — Confidential Report</span>
    <span>{{ $stats['total'] }} users | {{ $stats['active'] }} active | Rs {{ number_format($stats['total_revenue'], 2) }} spent</span>
    <span>{{ now()->format('d M Y h:i A') }}</span>
</div>

</body>
</html>
