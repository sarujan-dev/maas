<!DOCTYPE html>
<html>
<head>
    <title>Vendor Management - MaaS Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; padding: 24px; }
        .header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .header h1 { font-size: 22px; font-weight: 800; }
        .back { color: #2563EB; font-weight: 600; font-size: 13px; text-decoration: none; }

        /* Stats */
        .stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 24px; }
        .stat { background: #fff; border-radius: 14px; padding: 20px; border: 1px solid #E5E7EB; text-align: center; }
        .stat .num { font-size: 28px; font-weight: 800; }
        .stat .lbl { font-size: 12px; color: #6B7280; margin-top: 4px; }
        .stat.pending  .num { color: #D97706; }
        .stat.approved .num { color: #22C55E; }
        .stat.rejected .num { color: #EF4444; }

        /* Flash */
        .flash { border-radius: 10px; padding: 12px 16px; margin-bottom: 16px; font-size: 13px; font-weight: 500; }
        .flash.success { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }

        /* Table */
        .card { background: #fff; border-radius: 16px; border: 1px solid #E5E7EB; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: #9CA3AF; border-bottom: 1px solid #E5E7EB; }
        tbody td { padding: 14px 16px; border-bottom: 1px solid #F3F4F6; font-size: 13.5px; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #F9FAFB; }

        /* Badge */
        .badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
        .badge.pending  { background: #FFFBEB; color: #D97706; }
        .badge.approved { background: #F0FDF4; color: #15803D; }
        .badge.rejected { background: #FEF2F2; color: #DC2626; }

        /* Buttons */
        .btn-approve { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; }
        .btn-reject  { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; margin-left: 6px; }
        .btn-approve:hover { background: #DCFCE7; }
        .btn-reject:hover  { background: #FEE2E2; }

        .actions { display: flex; gap: 6px; }
    </style>
</head>
<body>

<div class="header">
    <h1>🚐 Vendor Management</h1>
    <a href="{{ route('admin.dashboard') }}" class="back">← Back to Dashboard</a>
</div>

@if(session('success'))
<div class="flash success">✅ {{ session('success') }}</div>
@endif

<!-- Stats -->
<div class="stats">
    <div class="stat pending">
        <div class="num">{{ $pendingCount }}</div>
        <div class="lbl">Pending</div>
    </div>
    <div class="stat approved">
        <div class="num">{{ $approvedCount }}</div>
        <div class="lbl">Approved</div>
    </div>
    <div class="stat rejected">
        <div class="num">{{ $rejectedCount }}</div>
        <div class="lbl">Rejected</div>
    </div>
</div>

<!-- Vendors Table -->
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Vendor</th>
                <th>Owner</th>
                <th>Category</th>
                <th>Phone</th>
                <th>Vehicle</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vendors as $vendor)
            <tr>
                <td><strong>{{ $vendor->business_name }}</strong></td>
                <td>{{ $vendor->user->name }}<br><small style="color:#9CA3AF;">{{ $vendor->user->email }}</small></td>
                <td>{{ $vendor->category->emoji }} {{ $vendor->category->name }}</td>
                <td>{{ $vendor->phone }}</td>
                <td>{{ $vendor->vehicle_number }}</td>
                <td>
                    <span class="badge {{ $vendor->status }}">
                        {{ ucfirst($vendor->status) }}
                    </span>
                </td>
                <td>
                    @if($vendor->status === 'pending')
                    <div class="actions">
                        <form method="POST" action="{{ route('admin.vendors.approve', $vendor->id) }}">
                            @csrf
                            <button class="btn-approve">✓ Approve</button>
                        </form>
                        <form method="POST" action="{{ route('admin.vendors.reject', $vendor->id) }}">
                            @csrf
                            <button class="btn-reject">✕ Reject</button>
                        </form>
                    </div>
                    @else
                        <span style="color:#9CA3AF;font-size:12px;">No actions</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:32px;color:#9CA3AF;">
                    No vendors found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div style="margin-top:16px;">
    {{ $vendors->links() }}
</div>

</body>
</html>
