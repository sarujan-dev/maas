<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Dashboard — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --blue:      #2563EB;
            --blue-dark: #1D4ED8;
            --blue-light:#EFF6FF;
            --text-1:    #111827;
            --text-2:    #4B5563;
            --text-3:    #9CA3AF;
            --border:    #E5E7EB;
            --surface:   #FFFFFF;
            --bg:        #F8FAFF;
            --success:   #22C55E;
            --danger:    #EF4444;
        }
        html, body { height: 100%; font-family: 'Inter', sans-serif; color: var(--text-1); overflow: hidden; }

        .shell { display: flex; height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            width: 240px; flex-shrink: 0;
            background: var(--surface); border-right: 1px solid var(--border);
            display: flex; flex-direction: column; overflow-y: auto;
        }
        .s-logo {
            display: flex; align-items: center; gap: 10px;
            padding: 20px 20px 16px; border-bottom: 1px solid var(--border);
        }
        .s-logo-icon { width: 38px; height: 38px; border-radius: 10px; background: var(--blue); display: grid; place-items: center; font-size: 18px; flex-shrink: 0; }
        .s-logo-name { font-weight: 800; font-size: 16px; }
        .s-logo-sub  { font-size: 10px; color: var(--text-3); }

        /* Online toggle in sidebar */
        .online-toggle {
            margin: 12px; border-radius: 12px; padding: 12px 14px;
            border: 1.5px solid #BBF7D0; background: #F0FDF4;
            cursor: pointer; transition: all .2s;
        }
        .online-toggle.offline { border-color: var(--border); background: var(--bg); }
        .ot-top { display: flex; align-items: center; gap: 8px; margin-bottom: 4px; }
        .ot-dot { width: 9px; height: 9px; border-radius: 50%; background: var(--success); animation: blink 1.5s infinite; flex-shrink: 0; }
        .online-toggle.offline .ot-dot { background: var(--text-3); animation: none; }
        .ot-status { font-weight: 700; font-size: 13px; color: #15803D; }
        .online-toggle.offline .ot-status { color: var(--text-3); }
        .ot-sub { font-size: 11.5px; color: #16A34A; }
        .online-toggle.offline .ot-sub { color: var(--text-3); }
        .ot-btn {
            width: 100%; margin-top: 8px; padding: 7px;
            border-radius: 8px; font-size: 12px; font-weight: 600;
            border: none; cursor: pointer; font-family: 'Inter', sans-serif;
            background: #15803D; color: #fff; transition: background .15s;
        }
        .online-toggle.offline .ot-btn { background: var(--blue); color: #fff; }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }

        .s-nav { padding: 8px 12px; flex: 1; }
        .nav-label { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: var(--text-3); padding: 0 8px; margin: 12px 0 6px; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 10px;
            color: var(--text-2); font-size: 13.5px; font-weight: 500;
            text-decoration: none; transition: all .15s; margin-bottom: 2px;
        }
        .nav-item:hover  { background: var(--bg); color: var(--text-1); }
        .nav-item.active { background: var(--blue-light); color: var(--blue); font-weight: 600; }
        .nav-badge { margin-left: auto; background: var(--danger); color: #fff; border-radius: 999px; font-size: 10px; font-weight: 700; padding: 2px 7px; }

        .s-user {
            padding: 12px; border-top: 1px solid var(--border);
        }
        .user-chip { display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 10px; background: var(--bg); }
        .u-avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--blue-light); color: var(--blue); display: grid; place-items: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }
        .u-name { font-weight: 600; font-size: 13px; }
        .u-role { font-size: 11px; color: var(--text-3); }

        .logout-form { padding: 0 12px 12px; }
        .logout-btn { width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 9px; border-radius: 10px; background: #FEF2F2; color: var(--danger); border: 1px solid #FECACA; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 600; cursor: pointer; }
        .logout-btn:hover { background: #FEE2E2; }

        /* ── Main ── */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }

        /* Topbar */
        .topbar {
            height: 64px; flex-shrink: 0; background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; gap: 16px; padding: 0 24px;
        }
        .topbar-greet { flex: 1; }
        .topbar-greet .g-sub  { font-size: 12px; color: var(--text-3); }
        .topbar-greet .g-name { font-size: 17px; font-weight: 800; }

        .online-pill {
            display: flex; align-items: center; gap: 7px;
            background: #F0FDF4; border: 1.5px solid #BBF7D0;
            border-radius: 999px; padding: 7px 16px;
            font-size: 13px; font-weight: 600; color: #15803D;
        }
        .online-pill.offline { background: var(--bg); border-color: var(--border); color: var(--text-3); }
        .op-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--success); animation: blink 1.5s infinite; }
        .online-pill.offline .op-dot { background: var(--text-3); animation: none; }

        /* Page content */
        .page { flex: 1; overflow-y: auto; padding: 20px 24px; }

        /* Stat cards */
        .stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 20px; }
        .stat-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 16px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }
        .sc-label { font-size: 12.5px; color: var(--text-2); margin-bottom: 8px; }
        .sc-value { font-size: 26px; font-weight: 800; letter-spacing: -.5px; }
        .sc-delta { font-size: 12px; font-weight: 600; margin-top: 6px; color: var(--success); }
        .sc-icon-wrap { float: right; margin-top: -44px; }
        .sc-icon { width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; font-size: 20px; }

        /* Grid */
        .grid2 { display: grid; grid-template-columns: 1fr 340px; gap: 20px; }

        /* Card */
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; }
        .card-head { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-title { font-weight: 700; font-size: 15px; }
        .view-all { font-size: 12.5px; font-weight: 600; color: var(--blue); text-decoration: none; }

        /* Map */
        #vendor-map { height: 300px; width: 100%; }

        /* Map info overlay */
        .map-info {
            position: relative;
        }
        .map-badge {
            position: absolute; top: 10px; left: 10px; z-index: 500;
            background: var(--surface); border-radius: 10px; padding: 10px 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,.1); font-size: 12px;
        }
        .map-badge .mb-title { font-weight: 700; color: var(--text-1); }
        .map-badge .mb-sub   { color: var(--text-3); margin-top: 2px; }

        /* GPS status */
        .gps-status {
            padding: 10px 20px; background: var(--bg);
            border-top: 1px solid var(--border);
            font-size: 12px; color: var(--text-3);
            display: flex; align-items: center; gap: 8px;
        }

        /* Orders list */
        .order-item {
            padding: 14px 20px; border-bottom: 1px solid var(--border);
            transition: background .15s;
        }
        .order-item:last-child { border-bottom: none; }
        .order-item:hover { background: var(--bg); }
        .oi-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
        .oi-num  { font-weight: 700; font-size: 13.5px; color: var(--blue); }
        .oi-user { font-size: 12px; color: var(--text-3); margin-top: 2px; }
        .oi-total{ font-weight: 700; font-size: 14px; }
        .oi-actions { display: flex; gap: 8px; margin-top: 10px; }

        .badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
        .badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
        .b-pending   { background: #FFFBEB; color: #D97706; }
        .b-accepted  { background: var(--blue-light); color: var(--blue); }
        .b-onway     { background: #F5F3FF; color: #7C3AED; }
        .b-delivered { background: #F0FDF4; color: #15803D; }
        .b-cancelled { background: #FEF2F2; color: var(--danger); }

        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 600; border: none; cursor: pointer; font-family: 'Inter', sans-serif; transition: all .15s; }
        .btn-success { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }
        .btn-danger  { background: #FEF2F2; color: var(--danger); border: 1px solid #FECACA; }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-purple  { background: #F5F3FF; color: #7C3AED; border: 1px solid #DDD6FE; }
        .btn:hover { opacity: .85; }

        .empty-state { text-align: center; padding: 40px; color: var(--text-3); }
        .empty-state .ei { font-size: 40px; margin-bottom: 10px; }

        .flash { border-radius: 10px; padding: 10px 14px; margin-bottom: 16px; font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 8px; }
        .flash.success { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }
    </style>
</head>
<body>
<div class="shell">

    <!-- ══════════ SIDEBAR ══════════ -->
    <aside class="sidebar">
        <div class="s-logo">
            <div class="s-logo-icon">🚐</div>
            <div>
                <div class="s-logo-name">MaaS</div>
                <div class="s-logo-sub">Vendor Panel</div>
            </div>
        </div>

        <!-- Online toggle -->
        <div class="online-toggle" id="sidebar-toggle">
            <div class="ot-top">
                <div class="ot-dot"></div>
                <div class="ot-status" id="st-status">You are Online</div>
            </div>
            <div class="ot-sub" id="st-sub">Customers can see your location</div>
            <button class="ot-btn" id="st-btn" type="button">Go Offline</button>
        </div>

        <nav class="s-nav">
            <div class="nav-label">Main</div>
            <a href="{{ route('vendor.dashboard') }}" class="nav-item active">🗺️ Dashboard</a>
            <a href="{{ route('vendor.orders') }}"    class="nav-item">
                📋 Orders
                @php $newOrders = auth()->user()->vendor ? \App\Models\Order::where('vendor_id', auth()->user()->vendor->id)->where('status','pending')->count() : 0; @endphp
                @if($newOrders > 0)<span class="nav-badge">{{ $newOrders }}</span>@endif
            </a>
            <a href="{{ route('vendor.products.index') }}" class="nav-item">📦 Products</a>
        </nav>

        <div class="s-user">
            <div class="user-chip">
                <div class="u-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div class="u-name">{{ auth()->user()->name }}</div>
                    <div class="u-role">{{ auth()->user()->vendor->business_name ?? 'Vendor' }}</div>
                </div>
            </div>
        </div>

        <div class="logout-form">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn" type="submit">🚪 Sign Out</button>
            </form>
        </div>
    </aside>

    <!-- ══════════ MAIN ══════════ -->
    <div class="main">

        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-greet">
                <div class="g-sub">Good {{ now()->format('H') < 12 ? 'Morning' : (now()->format('H') < 17 ? 'Afternoon' : 'Evening') }},</div>
                <div class="g-name">{{ auth()->user()->name }} 👋</div>
            </div>
            <div class="online-pill" id="topbar-pill">
                <div class="op-dot"></div>
                <span id="tp-label">Online</span>
            </div>
        </header>

        <!-- Page -->
        <div class="page">

            @if(session('success'))
            <div class="flash success">✅ {{ session('success') }}</div>
            @endif

            <!-- Stats -->
            <div class="stats">
                <div class="stat-card">
                    <div class="sc-label">Today's Earnings</div>
                    <div class="sc-value" style="color:var(--blue);" id="stat-earnings">Rs 0</div>
                    <div class="sc-delta">↑ Updated live</div>
                    <div class="sc-icon-wrap"><div class="sc-icon" style="background:#EFF6FF;">💰</div></div>
                </div>
                <div class="stat-card">
                    <div class="sc-label">Orders Completed</div>
                    <div class="sc-value" style="color:var(--success);" id="stat-orders">0</div>
                    <div class="sc-delta">↑ Today</div>
                    <div class="sc-icon-wrap"><div class="sc-icon" style="background:#F0FDF4;">📦</div></div>
                </div>
                <div class="stat-card">
                    <div class="sc-label">Pending Orders</div>
                    <div class="sc-value" style="color:#D97706;" id="stat-pending">0</div>
                    <div class="sc-delta" style="color:#D97706;">Needs attention</div>
                    <div class="sc-icon-wrap"><div class="sc-icon" style="background:#FFFBEB;">⏳</div></div>
                </div>
                <div class="stat-card">
                    <div class="sc-label">GPS Status</div>
                    <div class="sc-value" style="color:var(--success);font-size:18px;" id="stat-gps">Getting...</div>
                    <div class="sc-delta" id="stat-gps-time">Waiting</div>
                    <div class="sc-icon-wrap"><div class="sc-icon" style="background:#F0FDF4;">📡</div></div>
                </div>
            </div>

            <!-- Map + Orders -->
            <div class="grid2">

                <!-- Live Location Map -->
                <div class="card">
                    <div class="card-head">
                        <div class="card-title">📍 Your Live Location</div>
                        <span style="background:#F0FDF4;color:#15803D;border:1px solid #BBF7D0;border-radius:999px;padding:4px 12px;font-size:12px;font-weight:600;">● Live Tracking</span>
                    </div>
                    <div class="map-info">
                        <div id="vendor-map"></div>
                        <div class="map-badge">
                            <div class="mb-title">🚐 Your Van</div>
                            <div class="mb-sub" id="map-coords">Getting GPS...</div>
                        </div>
                    </div>
                    <div class="gps-status">
                        <span id="gps-icon">📡</span>
                        <span id="gps-text">Waiting for GPS signal...</span>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="card">
                    <div class="card-head">
                        <div class="card-title">📋 Recent Orders</div>
                        <a href="{{ route('vendor.orders') }}" class="view-all">View All</a>
                    </div>

                    @php
                        $vendor        = auth()->user()->vendor;
                        $recentOrders  = $vendor ? \App\Models\Order::with(['user','items.product'])
                            ->where('vendor_id', $vendor->id)
                            ->latest()->take(5)->get() : collect();
                    @endphp

                    @forelse($recentOrders as $order)
                    <div class="order-item">
                        <div class="oi-top">
                            <div>
                                <div class="oi-num">#{{ $order->order_number }}</div>
                                <div class="oi-user">{{ $order->user->name }} · {{ $order->created_at->diffForHumans() }}</div>
                            </div>
                            <div>
                                <div class="oi-total">Rs {{ number_format($order->total_amount) }}</div>
                                <div style="margin-top:4px;">
                                    <span class="badge b-{{ str_replace('_','',$order->status) }}">
                                        {{ ucwords(str_replace('_',' ',$order->status)) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        @if($order->status === 'pending')
                        <div class="oi-actions">
                            <form method="POST" action="{{ route('vendor.orders.accept', $order->id) }}" style="display:inline;">
                                @csrf <button class="btn btn-success">✓ Accept</button>
                            </form>
                            <form method="POST" action="{{ route('vendor.orders.reject', $order->id) }}" style="display:inline;">
                                @csrf <button class="btn btn-danger">✕ Reject</button>
                            </form>
                        </div>
                        @elseif($order->status === 'accepted')
                        <div class="oi-actions">
                            <form method="POST" action="{{ route('vendor.orders.ontheway', $order->id) }}" style="display:inline;">
                                @csrf <button class="btn btn-purple">🚐 On the Way</button>
                            </form>
                        </div>
@elseif($order->status === 'on_the_way')
<div class="oi-actions" style="flex-direction:column;align-items:stretch;gap:8px;">
    <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:8px;padding:8px 12px;font-size:12px;color:#2563EB;font-weight:600;">
        🔑 Ask customer for their 6-digit delivery code
    </div>
    <form method="POST" action="{{ route('vendor.orders.verify-otp', $order->id) }}" style="display:flex;gap:6px;">
        @csrf
        <input type="text" name="otp" maxlength="6" placeholder="Enter code"
            style="flex:1;padding:8px 10px;border:1.5px solid #E5E7EB;border-radius:8px;font-size:13px;font-family:Inter,sans-serif;letter-spacing:2px;text-align:center;">
        <button class="btn btn-primary" type="submit">✓ Confirm</button>
    </form>
</div>
@endif
                    </div>
                    @empty
                    <div class="empty-state">
                        <div class="ei">📋</div>
                        <p>No orders yet.<br>Go online to start receiving orders!</p>
                    </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</div>

<script>
// ── Map setup ──
const map = L.map('vendor-map', { zoomControl: false }).setView([7.2083, 79.8358], 14);
L.control.zoom({ position: 'bottomright' }).addTo(map);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

// Fix map container size
setTimeout(() => { map.invalidateSize(); }, 200);

const vendorIcon = L.divIcon({
    className: '',
    html: `<div style="width:44px;height:44px;border-radius:50%;background:#2563EB;display:grid;place-items:center;font-size:22px;border:3px solid #fff;box-shadow:0 3px 12px rgba(37,99,235,.4);">🚐</div>`,
    iconSize: [44,44], iconAnchor: [22,22]
});

let vendorMarker = null;
let isOnline     = true;
let apiToken     = null;

// Get token
async function getToken() {
    try {
        const res = await fetch('/vendor/token');
        const data = await res.json();
        apiToken = data.token;
    } catch(e) {}
}

// Update location
async function updateLocation(lat, lng) {
    if (!apiToken) await getToken();
    if (!isOnline) return;

    try {
        await fetch('/api/location/update', {
            method: 'POST',
            headers: {
                'Content-Type':  'application/json',
                'Authorization': 'Bearer ' + apiToken,
                'Accept':        'application/json',
            },
            body: JSON.stringify({ lat, lng })
        });

        // Update map
if (vendorMarker) {
    vendorMarker.setLatLng([lat, lng]);
    map.setView([lat, lng], 15);
} else {
    vendorMarker = L.marker([lat, lng], { icon: vendorIcon })
        .addTo(map).bindPopup('Your Location');
    map.setView([lat, lng], 15);
    map.invalidateSize();
}

        // Update UI
        document.getElementById('gps-icon').textContent  = '✅';
        document.getElementById('gps-text').textContent  = `GPS Active · ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        document.getElementById('map-coords').textContent = `${lat.toFixed(4)}, ${lng.toFixed(4)}`;
        document.getElementById('stat-gps').textContent  = 'Active';
        document.getElementById('stat-gps-time').textContent = 'Updated ' + new Date().toLocaleTimeString();

    } catch(e) {
        document.getElementById('gps-text').textContent = '❌ Update failed';
    }
}

// Watch GPS
if (navigator.geolocation) {
    navigator.geolocation.watchPosition(
        pos => updateLocation(pos.coords.latitude, pos.coords.longitude),
        err => {
            document.getElementById('gps-icon').textContent = '❌';
            document.getElementById('gps-text').textContent = 'GPS Error: Allow location access';
            document.getElementById('stat-gps').textContent = 'Error';
        },
        { enableHighAccuracy: true, maximumAge: 3000, timeout: 10000 }
    );
}

// Load stats
async function loadStats() {
    try {
        const res  = await fetch('/vendor/stats');
        const data = await res.json();
        document.getElementById('stat-earnings').textContent = 'Rs ' + Number(data.earnings || 0).toLocaleString();
        document.getElementById('stat-orders').textContent   = data.orders   || 0;
        document.getElementById('stat-pending').textContent  = data.pending  || 0;
    } catch(e) {}
}

// Online/offline toggle
function toggleOnline() {
    isOnline = !isOnline;
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const topbarPill    = document.getElementById('topbar-pill');
    const stStatus      = document.getElementById('st-status');
    const stSub         = document.getElementById('st-sub');
    const stBtn         = document.getElementById('st-btn');
    const tpLabel       = document.getElementById('tp-label');

    if (isOnline) {
        sidebarToggle.classList.remove('offline');
        topbarPill.classList.remove('offline');
        stStatus.textContent = 'You are Online';
        stSub.textContent    = 'Customers can see your location';
        stBtn.textContent    = 'Go Offline';
        tpLabel.textContent  = 'Online';
    } else {
        sidebarToggle.classList.add('offline');
        topbarPill.classList.add('offline');
        stStatus.textContent = 'You are Offline';
        stSub.textContent    = 'Hidden from customers';
        stBtn.textContent    = 'Go Online';
        tpLabel.textContent  = 'Offline';

        if (apiToken) {
            fetch('/api/location/offline', {
                method: 'POST',
                headers: { 'Authorization': 'Bearer ' + apiToken, 'Accept': 'application/json' }
            });
        }
    }
}

document.getElementById('st-btn').addEventListener('click', toggleOnline);

// Init
getToken();
loadStats();
setInterval(loadStats, 10000);

// Fix map rendering
setTimeout(() => {
    map.invalidateSize();
}, 300);

</script>
</body>
</html>
