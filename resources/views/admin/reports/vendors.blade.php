
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size:11px; color:#1a1a2e; }
    .header { background:linear-gradient(135deg,#1e3a5f,#3B82F6); padding:24px 32px; color:#fff; }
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
    thead tr { background:#3B82F6; color:#fff; }
    thead th { padding:10px 12px; text-align:left; font-size:10px; font-weight:700; text-transform:uppercase; }
    tbody tr:nth-child(even) { background:#eff6ff; }
    tbody td { padding:9px 12px; font-size:10px; border-bottom:1px solid #e2e8f0; }
    .badge { display:inline-block; padding:3px 9px; border-radius:999px; font-size:9px; font-weight:700; }
    .badge-approved { background:#dcfce7; color:#15803d; }
    .badge-pending  { background:#fef9c3; color:#854d0e; }
    .badge-rejected { background:#fee2e2; color:#b91c1c; }
    .online-dot { display:inline-block; width:7px; height:7px; border-radius:50%; background:#10B981; margin-right:4px; }
    .offline-dot{ display:inline-block; width:7px; height:7px; border-radius:50%; background:#cbd5e1; margin-right:4px; }
    .stars { color:#F59E0B; }
    .amount { font-weight:700; color:#3B82F6; }
    .footer { padding:16px 32px; background:#f8fafc; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; font-size:9px; color:#94a3b8; }
</style>
</head>
<body>

<div class="header">
    <div class="header-top">
        <div class="logo">🚐 MaaS Platform <span>Mobility as a Service</span></div>
        <div class="report-title">
            <h1>🏪 Vendors Report</h1>
            <p>Generated on {{ now()->format('d M Y, h:i A') }}</p>
        </div>
    </div>
    <div class="header-meta">
        <div class="meta-item"><span>Total Vendors</span><strong>{{ $stats['total'] }}</strong></div>
        <div class="meta-item"><span>Approved</span><strong>{{ $stats['approved'] }}</strong></div>
        <div class="meta-item"><span>Pending</span><strong>{{ $stats['pending'] }}</strong></div>
        <div class="meta-item"><span>Currently Online</span><strong>{{ $stats['online'] }}</strong></div>
        <div class="meta-item"><span>Total Platform Revenue</span><strong>Rs {{ number_format($stats['revenue'], 2) }}</strong></div>
    </div>
</div>

<div class="stats">
    <div class="stat-box"><div class="val" style="color:#3B82F6;">{{ $stats['total'] }}</div><div class="lbl">Total Vendors</div></div>
    <div class="stat-box"><div class="val" style="color:#10B981;">{{ $stats['approved'] }}</div><div class="lbl">Approved</div></div>
    <div class="stat-box"><div class="val" style="color:#F59E0B;">{{ $stats['pending'] }}</div><div class="lbl">Pending Approval</div></div>
    <div class="stat-box"><div class="val" style="color:#EF4444;">{{ $stats['rejected'] }}</div><div class="lbl">Rejected</div></div>
    <div class="stat-box"><div class="val" style="color:#10B981;">{{ $stats['online'] }}</div><div class="lbl">Online Now</div></div>
    <div class="stat-box"><div class="val" style="color:#3B82F6;">Rs {{ number_format($stats['revenue'], 0) }}</div><div class="lbl">Total Revenue</div></div>
</div>

<div class="table-wrap">
    <div class="section-title">🏪 Vendor Details</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Business Name</th>
                <th>Owner</th>
                <th>Category</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Online</th>
                <th>Orders</th>
                <th>Delivered</th>
                <th>Earned</th>
                <th>Rating</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vendors as $i => $vendor)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $vendor->business_name }}</strong></td>
                <td>{{ $vendor->user->name ?? '—' }}</td>
                <td>{{ $vendor->category->emoji ?? '' }} {{ $vendor->category->name ?? '—' }}</td>
                <td>{{ $vendor->phone ?? '—' }}</td>
                <td><span class="badge badge-{{ $vendor->status }}">{{ ucfirst($vendor->status) }}</span></td>
                <td>
                    @if($vendor->is_online)
                        <span class="online-dot"></span>Online
                    @else
                        <span class="offline-dot"></span>Offline
                    @endif
                </td>
                <td style="text-align:center;">{{ $vendor->total_orders }}</td>
                <td style="text-align:center;">{{ $vendor->delivered_orders }}</td>
                <td class="amount">Rs {{ number_format($vendor->total_earned, 0) }}</td>
                <td class="stars">
                    @if($vendor->avg_rating > 0)
                        {{ $vendor->avg_rating }} ★ ({{ $vendor->total_ratings }})
                    @else
                        —
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="11" style="text-align:center;padding:20px;color:#94a3b8;">No vendors found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="footer">
    <span>MaaS Platform — Confidential Report</span>
    <span>{{ $stats['total'] }} vendors | {{ $stats['approved'] }} approved | Rs {{ number_format($stats['revenue'], 2) }} total revenue</span>
    <span>{{ now()->format('d M Y h:i A') }}</span>
</div>

</body>
</html>
