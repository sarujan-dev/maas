<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; }

        /* Topnav */
        .topnav {
            background: #fff; border-bottom: 1px solid #E5E7EB;
            padding: 14px 24px; display: flex;
            align-items: center; justify-content: space-between;
        }
        .topnav .logo { font-size: 18px; font-weight: 800; color: #2563EB; }
        .topnav .right { display: flex; align-items: center; gap: 12px; }
        .btn-logout {
            background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA;
            padding: 7px 14px; border-radius: 8px; font-size: 12px;
            font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;
        }

        /* Layout */
        .layout { display: grid; grid-template-columns: 220px 1fr; min-height: calc(100vh - 57px); }

        /* Sidebar */
        .sidebar {
            background: #fff; border-right: 1px solid #E5E7EB;
            padding: 20px 12px;
        }
        .nav-label { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: #9CA3AF; padding: 0 8px; margin-bottom: 6px; margin-top: 16px; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 10px;
            color: #4B5563; font-size: 13.5px; font-weight: 500;
            text-decoration: none; transition: all .15s; margin-bottom: 2px;
        }
        .nav-item:hover  { background: #F9FAFB; color: #111827; }
        .nav-item.active { background: #EFF6FF; color: #2563EB; font-weight: 600; }

        /* Content */
        .content { padding: 24px; overflow-y: auto; }

        /* Stats grid */
        .stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: #fff; border-radius: 16px; padding: 20px;
            border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }
        .stat-card .sc-label { font-size: 12.5px; color: #6B7280; font-weight: 500; margin-bottom: 8px; }
        .stat-card .sc-value { font-size: 28px; font-weight: 800; letter-spacing: -.5px; }
        .stat-card .sc-delta { font-size: 12px; font-weight: 600; margin-top: 6px; }
        .sc-delta.up   { color: #22C55E; }
        .sc-delta.warn { color: #F59E0B; }

        /* Grid 2 */
        .grid2 { display: grid; grid-template-columns: 1fr 360px; gap: 20px; margin-bottom: 24px; }

        /* Map card */
        .map-card { background: #fff; border-radius: 16px; border: 1px solid #E5E7EB; overflow: hidden; }
        .card-head { padding: 16px 20px; border-bottom: 1px solid #E5E7EB; display: flex; align-items: center; justify-content: space-between; }
        .card-title { font-weight: 700; font-size: 15px; }
        #admin-map { height: 320px; }

        /* Pending vendors */
        .side-card { background: #fff; border-radius: 16px; border: 1px solid #E5E7EB; overflow: hidden; }
        .approval-item { display: flex; align-items: center; gap: 12px; padding: 12px 20px; border-bottom: 1px solid #F3F4F6; }
        .approval-item:last-child { border-bottom: none; }
        .ai-icon { width: 38px; height: 38px; border-radius: 50%; background: #F9FAFB; display: grid; place-items: center; font-size: 18px; flex-shrink: 0; }
        .ai-name { font-weight: 600; font-size: 13px; }
        .ai-sub  { font-size: 11.5px; color: #9CA3AF; }
        .ai-actions { margin-left: auto; display: flex; gap: 6px; }
        .btn-approve { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; padding: 5px 10px; border-radius: 7px; font-size: 11.5px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; }
        .btn-reject  { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; padding: 5px 10px; border-radius: 7px; font-size: 11.5px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; }

        /* Recent orders */
        .orders-card { background: #fff; border-radius: 16px; border: 1px solid #E5E7EB; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 10px 16px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: #9CA3AF; border-bottom: 1px solid #E5E7EB; }
        tbody td { padding: 12px 16px; border-bottom: 1px solid #F3F4F6; font-size: 13.5px; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #F9FAFB; }

        .badge { display: inline-flex; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
        .badge.pending    { background: #FFFBEB; color: #D97706; }
        .badge.accepted   { background: #EFF6FF; color: #2563EB; }
        .badge.on_the_way { background: #F5F3FF; color: #7C3AED; }
        .badge.delivered  { background: #F0FDF4; color: #15803D; }
        .badge.cancelled  { background: #FEF2F2; color: #DC2626; }

        .view-all { font-size: 12.5px; font-weight: 600; color: #2563EB; text-decoration: none; }

        .flash { border-radius: 10px; padding: 12px 16px; margin-bottom: 16px; font-size: 13px; font-weight: 500; }
        .flash.success { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }
    </style>
</head>
<body>

<!-- Topnav -->
<div class="topnav">
    <div class="logo">🚐 MaaS Admin</div>
    <div class="right">
        <span style="font-size:13px;color:#6B7280;">👋 {{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn-logout">Logout</button>
        </form>
    </div>
</div>

<div class="layout">

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="nav-label">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item active">📊 Dashboard</a>
        <a href="{{ route('admin.vendors') }}"   class="nav-item">🚐 Vendors
            @if($pendingVendors > 0)
                <span style="background:#EF4444;color:#fff;border-radius:999px;font-size:10px;font-weight:700;padding:1px 7px;margin-left:auto;">{{ $pendingVendors }}</span>
            @endif
        </a>
        <a href="{{ route('admin.users') }}"    class="nav-item">👥 Users</a>
        <a href="{{ route('admin.orders') }}"   class="nav-item">📦 Orders</a>
        <a href="{{ route('admin.tracking') }}" class="nav-item">🗺️ Live Tracking</a>
    </div>

    <!-- Content -->
    <div class="content">

        @if(session('success'))
        <div class="flash success">✅ {{ session('success') }}</div>
        @endif

        <!-- Stats -->
        <div class="stats">
            <div class="stat-card">
                <div class="sc-label">Total Users</div>
                <div class="sc-value" style="color:#2563EB;">{{ $totalUsers }}</div>
                <div class="sc-delta up">👥 Registered customers</div>
            </div>
            <div class="stat-card">
                <div class="sc-label">Active Vendors</div>
                <div class="sc-value" style="color:#22C55E;">{{ $totalVendors }}</div>
                <div class="sc-delta warn">⏳ {{ $pendingVendors }} pending approval</div>
            </div>
            <div class="stat-card">
                <div class="sc-label">Today's Orders</div>
                <div class="sc-value" style="color:#F97316;">{{ $todayOrders }}</div>
                <div class="sc-delta up">📦 {{ $totalOrders }} total orders</div>
            </div>
            <div class="stat-card">
                <div class="sc-label">Today's Revenue</div>
                <div class="sc-value" style="color:#8B5CF6;">Rs {{ number_format($todayRevenue) }}</div>
                <div class="sc-delta up">💰 Rs {{ number_format($totalRevenue) }} total</div>
            </div>
        </div>

        <!-- Map + Pending Vendors -->
        <div class="grid2">

            <!-- Live Map -->
            <div class="map-card">
                <div class="card-head">
                    <div class="card-title">🗺️ Live Vendor Tracking</div>
                    <span style="background:#F0FDF4;color:#15803D;border:1px solid #BBF7D0;border-radius:999px;padding:4px 12px;font-size:12px;font-weight:600;">
                        ● {{ $onlineVendors }} Online
                    </span>
                </div>
                <div id="admin-map"></div>
            </div>

            <!-- Pending Vendors -->
            <div class="side-card">
                <div class="card-head">
                    <div class="card-title">⏳ Pending Approvals</div>
                    <a href="{{ route('admin.vendors') }}" class="view-all">View All</a>
                </div>
                @forelse($pendingVendorsList as $vendor)
                <div class="approval-item">
                    <div class="ai-icon">{{ $vendor->category->emoji }}</div>
                    <div>
                        <div class="ai-name">{{ $vendor->business_name }}</div>
                        <div class="ai-sub">{{ $vendor->user->name }} · {{ $vendor->category->name }}</div>
                    </div>
                    <div class="ai-actions">
                        <form method="POST" action="{{ route('admin.vendors.approve', $vendor->id) }}">
                            @csrf
                            <button class="btn-approve">✓</button>
                        </form>
                        <form method="POST" action="{{ route('admin.vendors.reject', $vendor->id) }}">
                            @csrf
                            <button class="btn-reject">✕</button>
                        </form>
                    </div>
                </div>
                @empty
                <div style="text-align:center;padding:32px;color:#9CA3AF;font-size:13px;">
                    No pending approvals 🎉
                </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="orders-card">
            <div class="card-head">
                <div class="card-title">📦 Recent Orders</div>
                <a href="{{ route('admin.orders') }}" class="view-all">View All</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Vendor</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td><strong style="color:#2563EB;">#{{ $order->order_number }}</strong></td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->vendor->business_name }}</td>
                        <td><strong>Rs {{ number_format($order->total_amount) }}</strong></td>
                        <td>
                            <span class="badge {{ $order->status }}">
                                {{ ucwords(str_replace('_',' ',$order->status)) }}
                            </span>
                        </td>
                        <td style="color:#9CA3AF;font-size:12px;">{{ $order->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:32px;color:#9CA3AF;">No orders yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
// Admin map
const map = L.map('admin-map').setView([7.2083, 79.8358], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

// Fix map rendering issue
setTimeout(() => {
    map.invalidateSize();
    loadVendors();
}, 200);

const markers = {};
const colors  = {
    'fish': '#3B82F6', 'vegetables': '#22C55E',
    'bakery': '#F97316', 'ice-cream': '#EC4899', 'garbage': '#8B5CF6'
};

function makeIcon(emoji, color) {
    return L.divIcon({
        className: '',
        html: `<div style="width:36px;height:36px;border-radius:50%;background:${color};display:grid;place-items:center;font-size:16px;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.2);">${emoji}</div>`,
        iconSize: [36,36], iconAnchor: [18,18]
    });
}

async function loadVendors() {
    try {
        const res     = await fetch('/api/vendors/locations');
        const vendors = await res.json();

        if (vendors.length === 0) return;

        const bounds = [];

        vendors.forEach(v => {
            const color = colors[v.category_slug] || '#2563EB';

            if (markers[v.id]) {
                markers[v.id].setLatLng([v.lat, v.lng]);
            } else {
                markers[v.id] = L.marker([v.lat, v.lng], { icon: makeIcon(v.emoji, color) })
                    .addTo(map)
                    .bindPopup(`<strong>${v.name}</strong><br><small>${v.category}</small>`);
            }

            bounds.push([v.lat, v.lng]);
        });

        // Auto zoom to show all vendors
        if (bounds.length > 0) {
            map.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 });
        }

    } catch(e) {
        console.log('Error:', e);
    }
}

setInterval(loadVendors, 5000);
</script>
</body>
</html>
