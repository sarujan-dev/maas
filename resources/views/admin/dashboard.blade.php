<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #10B981; --primary-hover: #059669;
            --bg: #F8FAFC; --surface: #FFFFFF;
            --text-main: #0F172A; --text-muted: #64748B;
            --border: #E2E8F0; --success: #10B981; --success-bg: #ECFDF5;
            --warning: #F59E0B; --warning-bg: #FFFBEB;
            --danger: #EF4444; --info: #3B82F6; --info-bg: #EFF6FF;
            --purple: #8B5CF6; --purple-bg: #F5F3FF;
        }
        html, body { height: 100%; font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-main); background: var(--bg); overflow: hidden; }
        .shell { display: flex; height: 100vh; }

        /* Sidebar */
        .sidebar { width: 260px; flex-shrink: 0; background: var(--surface); border-right: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; }
        .s-logo { display: flex; align-items: center; gap: 12px; padding: 24px 28px; flex-shrink: 0; }
        .s-logo-icon { width: 40px; height: 40px; border-radius: 12px; background: var(--primary); display: grid; place-items: center; font-size: 20px; flex-shrink: 0; color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
        .s-logo-name { font-weight: 800; font-size: 20px; letter-spacing: -0.5px; }
        .s-logo-sub { font-size: 12px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }
        .s-nav { padding: 12px 16px; flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; min-height: 0; }
        .nav-item { display: flex; align-items: center; gap: 14px; padding: 12px 16px; border-radius: 12px; color: var(--text-muted); font-size: 14px; font-weight: 600; text-decoration: none; transition: all .2s; }
        .nav-item:hover { background: var(--bg); color: var(--text-main); }
        .nav-item.active { background: var(--primary); color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.2); }
        .nav-icon { font-size: 18px; width: 24px; text-align: center; }
        .nav-badge { margin-left: auto; background: rgba(255,255,255,0.2); color: #fff; border-radius: 999px; font-size: 11px; font-weight: 700; padding: 2px 8px; }
        .s-user { display: flex; align-items: center; gap: 12px; padding: 16px 24px; border-top: 1px solid var(--border); flex-shrink: 0; }
        .u-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 16px; }
        .u-name { font-weight: 600; font-size: 14px; }
        .u-role { font-size: 12px; color: var(--text-muted); }

        /* Main */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { height: 76px; flex-shrink: 0; background: var(--surface); border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; }
        .search-box { display: flex; align-items: center; gap: 12px; background: var(--bg); border-radius: 12px; padding: 10px 16px; width: 380px; border: 1px solid transparent; transition: all .2s; }
        .search-box:focus-within { border-color: var(--primary); background: var(--surface); }
        .search-box input { border: none; outline: none; background: transparent; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; color: var(--text-main); flex: 1; }
        .topbar-right { display: flex; align-items: center; gap: 20px; }
        .icon-btn { width: 40px; height: 40px; border-radius: 50%; background: var(--bg); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 18px; cursor: pointer; position: relative; transition: all .2s; }
        .icon-btn:hover { background: var(--primary); color: #fff; border-color: var(--primary); }
        .notif-dot { position: absolute; top: 6px; right: 6px; width: 8px; height: 8px; border-radius: 50%; background: var(--danger); border: 2px solid var(--surface); }
        .admin-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 700; border: 2px solid var(--border); }

        /* Page */
        .page { flex: 1; overflow-y: auto; padding: 32px; }
        .main-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 32px; }

        /* Map */
        .map-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .map-title { font-size: 20px; font-weight: 700; display: flex; align-items: center; gap: 12px; }
        .live-dot { display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: var(--success); }
        .live-dot::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; }
        @keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(16,185,129,.4)} 70%{box-shadow:0 0 0 6px rgba(16,185,129,0)} 100%{box-shadow:0 0 0 0 rgba(16,185,129,0)} }
        .map-container { height: 400px; border-radius: 20px; overflow: hidden; position: relative; box-shadow: 0 4px 15px rgba(0,0,0,0.04); border: 1px solid var(--border); }
        #admin-map { height: 100%; width: 100%; }
        .map-legend { position: absolute; bottom: 20px; left: 20px; z-index: 1000; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 16px; padding: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); min-width: 180px; }
        .legend-title { font-size: 13px; font-weight: 700; margin-bottom: 14px; }
        .legend-item { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; font-size: 12px; font-weight: 500; }
        .legend-item:last-child { margin-bottom: 0; }
        .legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

        /* KPI */
        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 32px; margin-bottom: 32px; }
        .kpi-card { background: var(--surface); border-radius: 20px; padding: 24px; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.02); display: flex; justify-content: space-between; align-items: center; }
        .kpi-label { font-size: 13px; color: var(--text-muted); font-weight: 600; margin-bottom: 8px; }
        .kpi-value { font-size: 28px; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 6px; }
        .kpi-delta { font-size: 12px; font-weight: 600; color: var(--success); }
        .kpi-icon { width: 52px; height: 52px; border-radius: 16px; display: grid; place-items: center; font-size: 24px; }

        /* Card */
        .card { background: var(--surface); border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.02); overflow: hidden; }
        .card-header { padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        .card-title { font-size: 16px; font-weight: 700; }
        .card-body { padding: 24px; }
        .btn-link { font-size: 13px; font-weight: 600; color: var(--primary); text-decoration: none; }

        /* Bottom grid */
        .bottom-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px; }
        .chart-container { height: 260px; }

        /* Top performers */
        .performer-item { display: flex; align-items: center; gap: 16px; margin-bottom: 20px; }
        .performer-item:last-child { margin-bottom: 0; }
        .perf-img { width: 36px; height: 36px; border-radius: 50%; display: grid; place-items: center; font-size: 18px; flex-shrink: 0; border: 2px solid #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        .perf-info { flex: 1; }
        .perf-name { font-size: 13px; font-weight: 600; margin-bottom: 8px; }
        .perf-bar { height: 8px; background: var(--bg); border-radius: 999px; overflow: hidden; }
        .perf-fill { height: 100%; border-radius: 999px; }
        .perf-pct { font-size: 13px; font-weight: 700; flex-shrink: 0; width: 40px; text-align: right; }

        /* Quick actions */
        .qa-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .qa-item { background: var(--bg); border-radius: 16px; padding: 24px 16px; text-align: center; cursor: pointer; transition: all .2s; border: 1px solid transparent; text-decoration: none; color: inherit; display: block; }
        .qa-item:hover { border-color: var(--primary); background: rgba(16,185,129,0.05); transform: translateY(-2px); }
        .qa-icon { width: 48px; height: 48px; border-radius: 14px; background: var(--surface); display: grid; place-items: center; font-size: 24px; margin: 0 auto 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.04); }
        .qa-label { font-size: 12px; font-weight: 600; }

        /* Right panel */
        .right-panel { display: flex; flex-direction: column; gap: 24px; }
        .vendor-item { display: flex; align-items: center; gap: 12px; padding: 14px 24px; border-bottom: 1px solid var(--border); transition: all .15s; }
        .vendor-item:last-child { border-bottom: none; }
        .vendor-item:hover { background: var(--bg); }
        .vi-img { width: 42px; height: 42px; border-radius: 50%; display: grid; place-items: center; font-size: 20px; flex-shrink: 0; border: 2px solid #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        .vi-info { flex: 1; }
        .vi-name { font-size: 14px; font-weight: 600; margin-bottom: 2px; }
        .vi-type { font-size: 12px; color: var(--text-muted); }
        .vi-status { font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 999px; }
        .status-online  { background: var(--success-bg); color: var(--success); }
        .status-offline { background: var(--bg); color: var(--text-muted); }

        /* Activity feed */
        .feed-item { display: flex; align-items: flex-start; gap: 12px; padding: 14px 24px; border-bottom: 1px solid var(--border); }
        .feed-item:last-child { border-bottom: none; }
        .feed-dot { width: 8px; height: 8px; border-radius: 50%; margin-top: 6px; flex-shrink: 0; }
        .feed-text { font-size: 13px; flex: 1; line-height: 1.4; }
        .feed-text strong { font-weight: 600; }
        .feed-time { font-size: 11px; color: var(--text-muted); white-space: nowrap; }

        .flash { border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 10px; }
        .flash.success { background: var(--success-bg); color: var(--success); border: 1px solid #A7F3D0; }

        /* Reports */
        .report-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px 22px; display: flex; align-items: center; gap: 16px; box-shadow: 0 2px 8px rgba(0,0,0,.03); }
        .rc-icon { width: 48px; height: 48px; border-radius: 13px; display: grid; place-items: center; font-size: 22px; flex-shrink: 0; }
        .rc-title { font-size: 14px; font-weight: 700; margin-bottom: 3px; }
        .rc-desc  { font-size: 12px; color: #64748b; }
        .rc-info  { flex: 1; }
        .rc-btn   { padding: 9px 18px; color: #fff; border: none; border-radius: 10px; font-family: inherit; font-size: 12.5px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; transition: all .2s; }
        .rc-btn:hover { opacity: .9; transform: translateY(-1px); }
    </style>
    <link rel="stylesheet" href="/css/responsive-mobile.css">
</head>
<body>

@php
    $totalVendors   = \App\Models\Vendor::where('status','approved')->count();
    $onlineVendors  = \App\Models\Vendor::where('status','approved')->where('is_online',true)->count();
    $pendingVendors = \App\Models\Vendor::where('status','pending')->count();
    $totalUsers     = \App\Models\User::where('role','user')->count();
    $totalOrders    = \App\Models\Order::count();
    $deliveredOrders= \App\Models\Order::where('status','delivered')->count();
    $totalRevenue   = \App\Models\Order::where('status','delivered')->sum('total_amount');
    $recentOrders   = \App\Models\Order::with(['vendor','user'])->latest()->take(6)->get();

    $topVendors = \App\Models\Vendor::with('category')
        ->withCount(['orders as delivered_count' => fn($q) => $q->where('status','delivered')])
        ->where('status','approved')
        ->orderByDesc('delivered_count')
        ->take(3)
        ->get();
    $maxDelivered = $topVendors->max('delivered_count') ?: 1;

    $weeklyOrders = [];
    $weeklyLabels = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = now()->subDays($i);
        $weeklyOrders[] = \App\Models\Order::whereDate('created_at', $date)->count();
        $weeklyLabels[] = $date->format('D');
    }

    $liveVendors = \App\Models\Vendor::with(['category','location'])
        ->where('status','approved')
        ->latest()->take(6)->get();
@endphp

<div class="shell">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="s-logo">
            <div class="s-logo-icon">🚐</div>
            <div>
                <div class="s-logo-name">MaaS</div>
                <div class="s-logo-sub">Admin Panel</div>
            </div>
        </div>
        <nav class="s-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-item active">
                <span class="nav-icon">🏠</span> Dashboard
            </a>
            <a href="{{ route('admin.tracking') }}" class="nav-item">
                <span class="nav-icon">🗺️</span> Live Tracking
            </a>
            <a href="{{ route('admin.vendors') }}" class="nav-item">
                <span class="nav-icon">🚐</span> Vendors
                @if($pendingVendors > 0)
                <span class="nav-badge">{{ $pendingVendors }}</span>
                @endif
            </a>
            <a href="{{ route('admin.users') }}" class="nav-item">
                <span class="nav-icon">👥</span> Users
            </a>
            <a href="{{ route('admin.orders') }}" class="nav-item">
                <span class="nav-icon">📦</span> Orders
            </a>
        </nav>
        <div class="s-user">
            <div class="u-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="u-name">{{ auth()->user()->name }}</div>
                <div class="u-role">Administrator</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin-left:auto;">
                @csrf
                <button style="background:none;border:none;color:var(--text-muted);font-size:18px;cursor:pointer;" title="Logout">🚪</button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main">
        <header class="topbar">
            <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>
            <div class="search-box">
                <span style="color:var(--text-muted);font-size:18px;">🔍</span>
                <input type="text" placeholder="Search vendors, orders, users...">
            </div>
            <div class="topbar-right">
                <div class="icon-btn">🔔<div class="notif-dot"></div></div>
                <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            </div>
        </header>

        <div class="page">

            @if(session('success'))
            <div class="flash success">✅ {{ session('success') }}</div>
            @endif

            <div class="main-grid">

                <!-- LEFT COLUMN -->
                <div>

                    <!-- Map -->
                    <div class="map-header">
                        <div class="map-title">
                            Live Vendor Tracking
                            <span class="live-dot">Live</span>
                        </div>
                        <div style="font-size:13px;color:var(--text-muted);font-weight:600;">
                            {{ $onlineVendors }} online now
                        </div>
                    </div>
                    <div class="map-container">
                        <div id="admin-map"></div>
                        <div class="map-legend">
                            <div class="legend-title">🗂️ Vendor Types</div>
                            <div class="legend-item"><div class="legend-dot" style="background:#3B82F6;"></div> Fish</div>
                            <div class="legend-item"><div class="legend-dot" style="background:#10B981;"></div> Vegetables</div>
                            <div class="legend-item"><div class="legend-dot" style="background:#F59E0B;"></div> Bakery</div>
                            <div class="legend-item"><div class="legend-dot" style="background:#EC4899;"></div> Ice Cream</div>
                            <div class="legend-item"><div class="legend-dot" style="background:#8B5CF6;"></div> Garbage</div>
                        </div>
                    </div>

                    <!-- KPI Cards -->
                    <div class="kpi-grid">
                        <div class="kpi-card">
                            <div>
                                <div class="kpi-label">Total Vendors</div>
                                <div class="kpi-value">{{ $totalVendors }}</div>
                                <div class="kpi-delta">{{ $pendingVendors }} pending approval</div>
                            </div>
                            <div class="kpi-icon" style="background:var(--info-bg);">👥</div>
                        </div>
                        <div class="kpi-card">
                            <div>
                                <div class="kpi-label">Online Now</div>
                                <div class="kpi-value">{{ $onlineVendors }}</div>
                                <div class="kpi-delta">of {{ $totalVendors }} approved</div>
                            </div>
                            <div class="kpi-icon" style="background:var(--success-bg);">📡</div>
                        </div>
                        <div class="kpi-card">
                            <div>
                                <div class="kpi-label">Total Orders</div>
                                <div class="kpi-value">{{ $totalOrders }}</div>
                                <div class="kpi-delta">{{ $deliveredOrders }} delivered</div>
                            </div>
                            <div class="kpi-icon" style="background:var(--warning-bg);">🛒</div>
                        </div>
                        <div class="kpi-card">
                            <div>
                                <div class="kpi-label">Total Revenue</div>
                                <div class="kpi-value" style="font-size:20px;">Rs {{ number_format($totalRevenue, 0) }}</div>
                                <div class="kpi-delta">from delivered orders</div>
                            </div>
                            <div class="kpi-icon" style="background:var(--purple-bg);">💰</div>
                        </div>
                    </div>

                    <!-- Bottom Grid: Chart + Top Vendors + Quick Actions -->
                    <div class="bottom-grid">

                        <!-- Orders Chart -->
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Orders This Week</div>
                                <div style="font-size:12px;color:var(--text-muted);">Last 7 days</div>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="analyticsChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Top Performing Vendors -->
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Top Vendors</div>
                                <a href="{{ route('admin.vendors') }}" class="btn-link">View All</a>
                            </div>
                            <div class="card-body">
                                @forelse($topVendors as $tv)
                                @php
                                    $pct = $maxDelivered > 0 ? round(($tv->delivered_count / $maxDelivered) * 100) : 0;
                                    $tvColor = match($tv->category->slug ?? '') {
                                        'fish'=>'#EFF6FF','vegetables'=>'#ECFDF5',
                                        'bakery'=>'#FFFBEB','ice-cream'=>'#FDF2F8',
                                        default=>'#F5F3FF'
                                    };
                                    $barColor = match($tv->category->slug ?? '') {
                                        'fish'=>'#3B82F6','vegetables'=>'#10B981',
                                        'bakery'=>'#F59E0B','ice-cream'=>'#EC4899',
                                        default=>'#8B5CF6'
                                    };
                                @endphp
                                <div class="performer-item">
                                    <div class="perf-img" style="background:{{ $tvColor }};">{{ $tv->category->emoji ?? '🚐' }}</div>
                                    <div class="perf-info">
                                        <div class="perf-name">{{ $tv->business_name }}</div>
                                        <div class="perf-bar">
                                            <div class="perf-fill" style="width:{{ $pct }}%;background:{{ $barColor }};"></div>
                                        </div>
                                    </div>
                                    <div class="perf-pct" style="color:{{ $barColor }};">{{ $tv->delivered_count }}</div>
                                </div>
                                @empty
                                <div style="text-align:center;padding:20px;color:var(--text-muted);font-size:13px;">
                                    No completed orders yet
                                </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Quick Actions</div>
                            </div>
                            <div class="card-body">
                                <div class="qa-grid">
                                    <a href="{{ route('admin.vendors') }}" class="qa-item">
                                        <div class="qa-icon">✅</div>
                                        <div class="qa-label">Approve Vendors</div>
                                        @if($pendingVendors > 0)
                                        <div style="margin-top:6px;font-size:11px;font-weight:700;color:var(--warning);">{{ $pendingVendors }} pending</div>
                                        @endif
                                    </a>
                                    <a href="{{ route('admin.users') }}" class="qa-item">
                                        <div class="qa-icon">👥</div>
                                        <div class="qa-label">Manage Users</div>
                                        <div style="margin-top:6px;font-size:11px;color:var(--text-muted);">{{ $totalUsers }} users</div>
                                    </a>
                                    <a href="{{ route('admin.orders') }}" class="qa-item">
                                        <div class="qa-icon">📦</div>
                                        <div class="qa-label">View Orders</div>
                                        <div style="margin-top:6px;font-size:11px;color:var(--text-muted);">{{ $totalOrders }} total</div>
                                    </a>
                                    <a href="{{ route('admin.tracking') }}" class="qa-item">
                                        <div class="qa-icon">🗺️</div>
                                        <div class="qa-label">Live Tracking</div>
                                        <div style="margin-top:6px;font-size:11px;color:var(--success);font-weight:700;">{{ $onlineVendors }} live</div>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- end bottom-grid -->

                    <!-- ═══ REPORTS SECTION — always visible ═══ -->
                    <div style="margin-top:28px;">
                        <div style="font-size:16px;font-weight:800;margin-bottom:16px;color:var(--text-main);display:flex;align-items:center;gap:8px;">
                            📊 Generate Reports
                        </div>
                        <div style="display:flex;flex-direction:column;gap:12px;">

                            <!-- Orders Report -->
                            <div class="report-card">
                                <div class="rc-icon" style="background:#ECFDF5;">📋</div>
                                <div class="rc-info">
                                    <div class="rc-title">Orders Report</div>
                                    <div class="rc-desc">All orders with status, revenue, and customer details</div>
                                </div>
                                <form method="GET" action="{{ route('admin.reports.orders') }}" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                                    <input type="date" name="from" value="{{ now()->startOfMonth()->format('Y-m-d') }}"
                                        style="padding:7px 10px;border:1.5px solid #e2e8f0;border-radius:8px;font-family:inherit;font-size:12px;outline:none;">
                                    <input type="date" name="to" value="{{ now()->format('Y-m-d') }}"
                                        style="padding:7px 10px;border:1.5px solid #e2e8f0;border-radius:8px;font-family:inherit;font-size:12px;outline:none;">
                                    <button type="submit" class="rc-btn" style="background:#10B981;">⬇️ PDF</button>
                                </form>
                            </div>

                            <!-- Vendors Report -->
                            <div class="report-card">
                                <div class="rc-icon" style="background:#EFF6FF;">🏪</div>
                                <div class="rc-info">
                                    <div class="rc-title">Vendors Report</div>
                                    <div class="rc-desc">All vendors with earnings, orders, ratings and status</div>
                                </div>
                                <a href="{{ route('admin.reports.vendors') }}" class="rc-btn" style="background:#3B82F6;">⬇️ PDF</a>
                            </div>

                            <!-- Users Report -->
                            <div class="report-card">
                                <div class="rc-icon" style="background:#F5F3FF;">👥</div>
                                <div class="rc-info">
                                    <div class="rc-title">Users Report</div>
                                    <div class="rc-desc">All customers with order history and spending</div>
                                </div>
                                <a href="{{ route('admin.reports.users') }}" class="rc-btn" style="background:#8B5CF6;">⬇️ PDF</a>
                            </div>

                        </div>
                    </div>
                    <!-- end reports section -->

                </div>
                <!-- end LEFT COLUMN -->

                <!-- RIGHT COLUMN -->
                <div class="right-panel">

                    <!-- Vendor List -->
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">All Vendors ({{ $totalVendors }})</div>
                            <a href="{{ route('admin.vendors') }}" class="btn-link">Manage →</a>
                        </div>
                        @forelse($liveVendors as $lv)
                        @php
                            $vColor = match($lv->category->slug ?? '') {
                                'fish'=>'#3B82F6','vegetables'=>'#10B981',
                                'bakery'=>'#F59E0B','ice-cream'=>'#EC4899',
                                'garbage'=>'#8B5CF6',default=>'#10B981'
                            };
                        @endphp
                        <div class="vendor-item">
                            <div class="vi-img" style="background:{{ $vColor }};color:#fff;">{{ $lv->category->emoji ?? '🚐' }}</div>
                            <div class="vi-info">
                                <div class="vi-name">{{ $lv->business_name }}</div>
                                <div class="vi-type">{{ $lv->category->name ?? 'Vendor' }}</div>
                            </div>
                            <span class="vi-status {{ $lv->is_online ? 'status-online' : 'status-offline' }}">
                                {{ $lv->is_online ? '● Online' : '○ Offline' }}
                            </span>
                        </div>
                        @empty
                        <div style="text-align:center;padding:32px;color:var(--text-muted);font-size:13px;">No vendors yet</div>
                        @endforelse
                    </div>

                    <!-- Activity Feed -->
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Recent Activity</div>
                            <a href="{{ route('admin.orders') }}" class="btn-link">View All</a>
                        </div>
                        @forelse($recentOrders as $ro)
                        @php
                            $feedColor = match($ro->status) {
                                'pending'=>'#F59E0B','accepted'=>'#3B82F6',
                                'on_the_way'=>'#8B5CF6','delivered'=>'#10B981',
                                'cancelled'=>'#EF4444',default=>'#64748B'
                            };
                        @endphp
                        <div class="feed-item">
                            <div class="feed-dot" style="background:{{ $feedColor }};"></div>
                            <div class="feed-text">
                                <strong>{{ $ro->user->name ?? 'Customer' }}</strong>
                                ordered from
                                <strong>{{ $ro->vendor->business_name ?? 'Vendor' }}</strong>
                                — Rs {{ number_format($ro->total_amount, 0) }}
                                <div style="margin-top:3px;">
                                    <span style="background:{{ $feedColor }}22;color:{{ $feedColor }};font-size:10px;font-weight:700;padding:2px 7px;border-radius:999px;">
                                        {{ ucwords(str_replace('_',' ',$ro->status)) }}
                                    </span>
                                </div>
                            </div>
                            <div class="feed-time">{{ $ro->created_at->diffForHumans(null, true) }}</div>
                        </div>
                        @empty
                        <div style="text-align:center;padding:32px;color:var(--text-muted);font-size:13px;">No recent activity</div>
                        @endforelse
                    </div>

                    <!-- Pending Approvals — only shows when there are pending vendors -->
                    @if($pendingVendors > 0)
                    <div class="card" style="border-color:rgba(245,158,11,0.3);background:var(--warning-bg);">
                        <div class="card-header" style="background:transparent;border-color:rgba(245,158,11,0.2);">
                            <div class="card-title" style="color:var(--warning);">⏳ Pending Approvals</div>
                            <span style="background:var(--warning);color:#fff;font-size:12px;font-weight:700;padding:4px 10px;border-radius:999px;">{{ $pendingVendors }}</span>
                        </div>
                        <div style="padding:16px 24px;">
                            @foreach(\App\Models\Vendor::with('user','category')->where('status','pending')->take(3)->get() as $pv)
                            <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid rgba(245,158,11,0.15);">
                                <div style="width:36px;height:36px;border-radius:50%;background:#fff;display:grid;place-items:center;font-size:18px;box-shadow:0 2px 6px rgba(0,0,0,0.06);">
                                    {{ $pv->category->emoji ?? '🚐' }}
                                </div>
                                <div style="flex:1;">
                                    <div style="font-size:13px;font-weight:600;">{{ $pv->business_name }}</div>
                                    <div style="font-size:11px;color:var(--text-muted);">{{ $pv->user->name }}</div>
                                </div>
                                <a href="{{ route('admin.vendors') }}" style="font-size:11px;font-weight:700;color:var(--warning);text-decoration:none;">Review →</a>
                            </div>
                            @endforeach
                            <div style="margin-top:14px;">
                                <a href="{{ route('admin.vendors') }}" style="display:block;background:var(--warning);color:#fff;text-align:center;padding:10px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;">
                                    Review All Pending ({{ $pendingVendors }})
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
                <!-- end RIGHT COLUMN -->

            </div>
        </div>
    </div>
</div>

<script>
// ══ CUSTOM HTML MARKER ══
class HtmlMarker extends google.maps.OverlayView {
    constructor(o){super();this.pos=o.position;this.html=o.html;this.ax=o.anchor?o.anchor.x:26;this.ay=o.anchor?o.anchor.y:60;this.zIndex=o.zIndex||100;this.div=null;this._clicks=[];if(o.map)this.setMap(o.map);}
    onAdd(){this.div=document.createElement('div');this.div.style.position='absolute';this.div.style.cursor='pointer';this.div.style.zIndex=this.zIndex;this.div.innerHTML=this.html;this._clicks.forEach(fn=>this.div.addEventListener('click',fn));this.getPanes().overlayMouseTarget.appendChild(this.div);}
    draw(){if(!this.div||!this.getProjection())return;const p=this.getProjection().fromLatLngToDivPixel(this.pos);if(p){this.div.style.left=(p.x-this.ax)+'px';this.div.style.top=(p.y-this.ay)+'px';}}
    onRemove(){if(this.div?.parentNode)this.div.parentNode.removeChild(this.div);this.div=null;}
    setPosition(p){this.pos=p;this.draw();}
    getPosition(){return this.pos;}
    setHtml(h){this.html=h;if(this.div)this.div.innerHTML=h;}
    addClick(fn){this._clicks.push(fn);if(this.div)this.div.addEventListener('click',fn);}
}

// ── MAP ──
const map = new google.maps.Map(document.getElementById('admin-map'), {
    center: {lat: 7.2083, lng: 79.8358},
    zoom: 12,
    mapTypeId: 'hybrid',
    zoomControl: true,
    zoomControlOptions: { position: google.maps.ControlPosition.RIGHT_BOTTOM },
    streetViewControl: false,
    mapTypeControl: false,
    fullscreenControl: false
});

setTimeout(() => loadVendors(), 200);

const markers = {};
const colors  = { 'fish':'#3B82F6','vegetables':'#10B981','bakery':'#F59E0B','ice-cream':'#EC4899','garbage':'#8B5CF6' };

function makeIconHtml(emoji, color) {
    return `<div style="width:40px;height:40px;border-radius:50%;background:${color};display:grid;place-items:center;font-size:18px;border:3px solid #fff;box-shadow:0 3px 12px rgba(0,0,0,.2);">${emoji}</div>`;
}

async function loadVendors() {
    try {
        const res     = await fetch('/api/vendors/locations?t=' + Date.now());
        const vendors = await res.json();
        const bounds  = new google.maps.LatLngBounds();
        let hasBoundsPoints = false;

        vendors.forEach(v => {
            const color = colors[v.category_slug] || '#10B981';
            const pos   = new google.maps.LatLng(v.lat, v.lng);

            if (markers[v.id]) {
                markers[v.id].setPosition(pos);
            } else {
                markers[v.id] = new HtmlMarker({
                    position: pos,
                    html: makeIconHtml(v.emoji, color),
                    anchor: { x: 20, y: 20 },
                    map: map
                });
                const infowindow = new google.maps.InfoWindow({
                    content: `<div style="font-family:'Plus Jakarta Sans',sans-serif;padding:4px;"><strong>${v.emoji} ${v.name}</strong><br><small style="color:#64748B;">${v.category}</small></div>`
                });
                markers[v.id].addClick(() => {
                    infowindow.setPosition(pos);
                    infowindow.open(map);
                });
            }
            bounds.extend(pos);
            hasBoundsPoints = true;
        });

        // Remove offline vendor markers
        Object.keys(markers).forEach(id => {
            const stillActive = vendors.some(v => v.id == id);
            if (!stillActive) {
                markers[id].setMap(null);
                delete markers[id];
            }
        });

        if (hasBoundsPoints && !window.mapFitted) {
            window.mapFitted = true;
            map.fitBounds(bounds, {top:40,bottom:40,left:40,right:40});
        }
    } catch(e) { console.log('Map error:', e); }
}

setInterval(loadVendors, 5000);

// ── CHART ──
const ctx = document.getElementById('analyticsChart').getContext('2d');
const weeklyData   = {!! json_encode($weeklyOrders) !!};
const weeklyLabels = {!! json_encode($weeklyLabels) !!};

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: weeklyLabels,
        datasets: [{
            label: 'Orders',
            data: weeklyData,
            backgroundColor: 'rgba(16,185,129,0.15)',
            borderColor: '#10B981',
            borderWidth: 2,
            borderRadius: 8,
            hoverBackgroundColor: 'rgba(16,185,129,0.3)',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: '#E2E8F0', drawBorder: false },
                ticks: { color: '#64748B', font: { family: 'Plus Jakarta Sans', size: 12 }, stepSize: 1 }
            },
            x: {
                grid: { display: false },
                ticks: { color: '#64748B', font: { family: 'Plus Jakarta Sans', size: 12 } }
            }
        }
    }
});
</script>

<div class="sidebar-backdrop" id="sidebar-backdrop" onclick="toggleSidebar(event)"></div>
<script>
function toggleSidebar(e) {
    if (e) e.stopPropagation();
    const sidebar  = document.querySelector('.sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    if (sidebar && backdrop) {
        sidebar.classList.toggle('open');
        backdrop.classList.toggle('show');
    }
}
window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
        const sidebar  = document.querySelector('.sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (sidebar && sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
            backdrop.classList.remove('show');
        }
    }
});
</script>
</body>
</html>
