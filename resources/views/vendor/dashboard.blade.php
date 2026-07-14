<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vendor Dashboard — MaaS</title>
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

        .sidebar { width: 260px; flex-shrink: 0; background: var(--surface); border-right: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; }
        .s-logo { display: flex; align-items: center; gap: 12px; padding: 24px 28px; flex-shrink: 0; }
        .s-logo-icon { width: 40px; height: 40px; border-radius: 12px; background: var(--primary); display: grid; place-items: center; font-size: 20px; flex-shrink: 0; color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
        .s-logo-name { font-weight: 800; font-size: 20px; letter-spacing: -0.5px; }
        .s-logo-sub { font-size: 12px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }
        .s-nav { padding: 12px 16px; flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; min-height: 0; }
        .nav-item { display: flex; align-items: center; gap: 14px; padding: 12px 16px; border-radius: 12px; color: var(--text-muted); font-size: 14px; font-weight: 600; text-decoration: none; transition: all .2s; }
        .nav-item:hover { background: var(--bg); color: var(--text-main); }
        .nav-item.active { background: var(--primary); color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.2); }
        .nav-icon { font-size: 18px; width: 24px; text-align: center; opacity: 0.8; }
        .nav-item.active .nav-icon { opacity: 1; }
        .nav-badge { margin-left: auto; background: rgba(16,185,129,0.1); color: var(--primary); border-radius: 999px; font-size: 11px; font-weight: 700; padding: 2px 8px; }
        .nav-item.active .nav-badge { background: rgba(255,255,255,0.2); color: #fff; }
        .s-status-card { margin: 16px; padding: 20px; border-radius: 16px; background: linear-gradient(145deg, #ECFDF5, #D1FAE5); border: 1px solid #A7F3D0; text-align: center; flex-shrink: 0; transition: all .3s; }
        .s-status-card.offline { background: linear-gradient(145deg, #F8FAFC, #F1F5F9); border-color: var(--border); }
        .s-status-icon { font-size: 40px; margin-bottom: 10px; }
        .s-status-title { font-size: 14px; font-weight: 700; color: var(--success); margin-bottom: 4px; }
        .s-status-card.offline .s-status-title { color: var(--text-muted); }
        .s-status-sub { font-size: 12px; color: var(--text-muted); line-height: 1.5; margin-bottom: 14px; }
        .btn-toggle { width: 100%; padding: 10px; border-radius: 10px; font-weight: 700; background: var(--danger); color: #fff; border: none; cursor: pointer; transition: all .2s; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; }
        .btn-toggle.offline { background: var(--primary); }

        .s-user { display: flex; align-items: center; padding: 16px 24px; border-top: 1px solid var(--border); flex-shrink: 0; }
        .u-avatar { width: 38px; height: 38px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 15px; flex-shrink: 0; overflow: hidden; }
        .u-name { font-weight: 600; font-size: 13.5px; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .u-role { font-size: 11px; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { height: 76px; flex-shrink: 0; background: var(--surface); border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; }
        .topbar-greet .g-sub { font-size: 13px; color: var(--text-muted); font-weight: 500; }
        .topbar-greet .g-name { font-size: 18px; font-weight: 700; }
        .topbar-right { display: flex; align-items: center; gap: 24px; }
        .online-pill { display: flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 999px; border: 1px solid #A7F3D0; background: var(--success-bg); font-size: 13px; font-weight: 600; color: var(--success); transition: all .3s; }
        .online-pill.offline { border-color: var(--border); background: var(--bg); color: var(--text-muted); }
        .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; }
        .dot.offline { background: var(--text-muted); animation: none; }
        @keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(16,185,129,.4)} 70%{box-shadow:0 0 0 6px rgba(16,185,129,0)} 100%{box-shadow:0 0 0 0 rgba(16,185,129,0)} }
        .u-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 16px; }
        .u-name { font-weight: 600; font-size: 14px; }
        .u-role { font-size: 12px; color: var(--primary); font-weight: 500; }

        .page { flex: 1; overflow-y: auto; padding: 32px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-bottom: 24px; }
        .stat-card { background: var(--surface); border-radius: 20px; padding: 24px; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .stat-card.clickable { cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; }
        .stat-card.clickable:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        .sc-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
        .sc-title { font-size: 13px; color: var(--text-muted); font-weight: 600; }
        .sc-icon { width: 48px; height: 48px; border-radius: 14px; display: grid; place-items: center; font-size: 22px; }
        .icon-green { background: var(--success-bg); } .icon-blue { background: var(--info-bg); } .icon-orange { background: var(--warning-bg); } .icon-purple { background: var(--purple-bg); }
        .sc-value { font-size: 28px; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 6px; }
        .sc-change { font-size: 12px; font-weight: 600; color: var(--text-muted); }
        .change-up { color: var(--success); }

        .main-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; }
        .left-col { display: flex; flex-direction: column; gap: 24px; }
        .right-col { display: flex; flex-direction: column; gap: 24px; }

        .card { background: var(--surface); border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.02); overflow: hidden; }
        .card-header { padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        .card-title { font-size: 16px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
        .card-body { padding: 24px; }
        .btn-link { font-size: 13px; font-weight: 600; color: var(--primary); text-decoration: none; }
        .badge-live { background: var(--success-bg); color: var(--success); font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; border: 1px solid #A7F3D0; }

        /* Map legend */
        .map-legend { position: absolute; bottom: 20px; right: 20px; z-index: 1000; background: rgba(255,255,255,.95); backdrop-filter: blur(8px); border-radius: 12px; padding: 12px 16px; border: 1px solid var(--border); box-shadow: 0 4px 14px rgba(0,0,0,.08); }
        .legend-item { display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 600; color: var(--text-main); margin-bottom: 6px; }
        .legend-item:last-child { margin-bottom: 0; }
        .legend-line { width: 22px; height: 4px; border-radius: 2px; flex-shrink: 0; }
        .legend-dot  { width: 12px; height: 12px; border-radius: 50%; flex-shrink: 0; }

        .map-container { height: 400px; position: relative; }
        #vendor-map { height: 100%; width: 100%; }
        .map-overlay { position: absolute; bottom: 20px; left: 20px; z-index: 1000; background: rgba(255,255,255,0.95); backdrop-filter: blur(8px); padding: 14px 18px; border-radius: 14px; border: 1px solid var(--border); box-shadow: 0 8px 24px rgba(0,0,0,0.08); min-width: 200px; }
        .mo-title { font-size: 12px; font-weight: 700; color: var(--text-muted); margin-bottom: 4px; }
        .mo-val { font-size: 13px; font-weight: 600; }
        .gps-bar { padding: 10px 24px; background: var(--bg); border-top: 1px solid var(--border); display: flex; align-items: center; gap: 10px; font-size: 12px; font-weight: 600; color: var(--text-muted); }

        .chart-container { height: 240px; }
        .order-item { padding: 16px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 12px; transition: background .2s; }
        .order-item:hover { background: var(--bg); }
        .order-item:last-child { border-bottom: none; }
        .oi-badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; flex-shrink: 0; }
        .badge-pending  { background: var(--warning-bg); color: var(--warning); }
        .badge-accepted { background: var(--info-bg); color: var(--info); }
        .badge-way      { background: var(--purple-bg); color: var(--purple); }
        .badge-done     { background: var(--success-bg); color: var(--success); }
        .oi-info { flex: 1; }
        .oi-name { font-size: 14px; font-weight: 600; margin-bottom: 3px; }
        .oi-desc { font-size: 12px; color: var(--text-muted); }
        .oi-right { text-align: right; font-size: 12px; font-weight: 600; color: var(--text-muted); flex-shrink: 0; }
        .oi-amount { color: var(--success); font-size: 13px; font-weight: 700; }
        .activity-item { display: flex; gap: 14px; padding: 14px 24px; border-bottom: 1px solid var(--border); }
        .activity-item:last-child { border-bottom: none; }
        .ai-icon { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; font-size: 14px; flex-shrink: 0; }
        .ai-title { font-size: 13.5px; font-weight: 600; margin-bottom: 2px; }
        .ai-desc { font-size: 12px; color: var(--text-muted); }
        .ai-time { font-size: 11px; color: var(--text-muted); font-weight: 500; margin-left: auto; white-space: nowrap; }
        .empty-state { text-align: center; padding: 32px 20px; color: var(--text-muted); }
        .empty-state .ei { font-size: 36px; margin-bottom: 10px; }
        .empty-state p { font-size: 13px; line-height: 1.6; }
        .logout-btn { background: none; border: none; color: var(--danger); font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit; }
    </style>
    <link rel="stylesheet" href="/css/responsive-mobile.css">
</head>
<body>
<div class="shell">

    <aside class="sidebar">
        <div class="s-logo">
            <div class="s-logo-icon">🚐</div>
            <div>
                <div class="s-logo-name">MaaS</div>
                <div class="s-logo-sub">Vendor Dashboard</div>
            </div>
        </div>
        <nav class="s-nav">
            <a href="{{ route('vendor.dashboard') }}" class="nav-item {{ request()->is('vendor/dashboard') || request()->is('vendor') ? 'active' : '' }}"><span class="nav-icon">🏠</span> Dashboard</a>
            @if(optional(auth()->user()->vendor->category)->slug !== 'garbage')
            <a href="{{ route('vendor.orders') }}" class="nav-item {{ request()->is('vendor/orders*') ? 'active' : '' }}">
                <span class="nav-icon">📋</span> Orders
                @php $pendingCount = auth()->user()->vendor ? \App\Models\Order::where('vendor_id', auth()->user()->vendor->id)->where('status','pending')->count() : 0; @endphp
                @if($pendingCount > 0)<span class="nav-badge">{{ $pendingCount }}</span>@endif
            </a>
            <a href="{{ route('vendor.products.index') }}" class="nav-item {{ request()->is('vendor/products*') ? 'active' : '' }}"><span class="nav-icon">📦</span> Products</a>
            @endif
            <a href="/vendor/route" class="nav-item {{ request()->is('vendor/route*') ? 'active' : '' }}"><span class="nav-icon">🗺️</span> My Route</a>
            @if(optional(auth()->user()->vendor->category)->slug !== 'garbage')
            <a href="/vendor/track-order" class="nav-item {{ request()->is('vendor/track-order*') ? 'active' : '' }}"><span class="nav-icon">📍</span> Track Order</a>
            <a href="{{ route('vendor.chat.history') }}" class="nav-item {{ request()->is('vendor/chat*') ? 'active' : '' }}">
                <span class="nav-icon">💬</span> Messages
                @php $vendorUnread = auth()->user()->vendor ? \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count() : 0; @endphp
                @if($vendorUnread > 0)<span class="nav-badge">{{ $vendorUnread }}</span>@endif
            </a>
            @endif
            <a href="{{ route('vendor.profile') }}" class="nav-item {{ request()->is('vendor/profile*') ? 'active' : '' }}"><span class="nav-icon">👤</span> Profile</a>
            @if(optional(auth()->user()->vendor->category)->slug !== 'garbage')
            <a href="{{ route('vendor.ratings') }}" class="nav-item {{ request()->is('vendor/ratings*') ? 'active' : '' }}"><span class="nav-icon">⭐</span> Ratings</a>
            @endif
        </nav>

        @php
            $isOnline = auth()->user()->vendor && auth()->user()->vendor->is_online;
        @endphp
        <div class="s-status-card {{ $isOnline ? '' : 'offline' }}" id="status-card">
            <div class="s-status-icon">🚐</div>
            <div class="s-status-title" id="st-status">{{ $isOnline ? 'You are Online' : 'You are Offline' }}</div>
            <div class="s-status-sub" id="st-sub">{{ $isOnline ? 'Customers can see your location and place orders.' : 'Hidden from customers' }}</div>
            <button class="btn-toggle {{ $isOnline ? '' : 'offline' }}" id="st-btn" type="button">{{ $isOnline ? 'Go Offline' : 'Go Online' }}</button>
        </div>

        <div class="s-user" style="display: block; padding: 14px 20px;">
            <a href="{{ route('vendor.profile') }}" style="display:flex;align-items:center;text-decoration:none;margin-bottom:10px;padding:8px 10px;border-radius:12px;transition:all .2s;"
                onmouseover="this.style.background='var(--bg)'"
                onmouseout="this.style.background='transparent'">
                <div class="u-avatar" style="width:38px;height:38px;border-radius:50%;background:var(--primary);color:#fff;display:grid;place-items:center;font-weight:800;font-size:14px;flex-shrink:0;">
                    @if(auth()->user()->avatar && file_exists(public_path('avatars/' . auth()->user()->avatar)))
                        <img src="{{ asset('avatars/' . auth()->user()->avatar) }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;" alt="">
                    @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @endif
                </div>
                <div style="flex:1;min-width:0;margin-left:12px;">
                    <div class="u-name" style="font-weight:700;font-size:13px;color:var(--text-main);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                    <div class="u-role" style="font-size:11px;color:var(--text-muted);">{{ auth()->user()->vendor->business_name ?? 'Vendor' }}</div>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="width:100%;display:flex;align-items:center;justify-content:center;gap:7px;padding:10px;background:#FEF2F2;color:#EF4444;border:1.5px solid #FECACA;border-radius:11px;font-family:inherit;font-size:13px;font-weight:700;cursor:pointer;transition:all .2s;"
                    onmouseover="this.style.background='#EF4444';this.style.color='#fff';"
                    onmouseout="this.style.background:#FEF2F2;this.style.color='#EF4444';">
                    🚪 Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
        <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>

            <div class="topbar-greet">
                <div class="g-sub">Good {{ now()->format('H') < 12 ? 'Morning' : (now()->format('H') < 17 ? 'Afternoon' : 'Evening') }},</div>
                <div class="g-name">{{ auth()->user()->name }} 👋</div>
            </div>
            <div class="topbar-right">
                <!-- Online/Offline pill -->
                <div class="online-pill {{ $isOnline ? '' : 'offline' }}" id="topbar-pill">
                    <div class="dot {{ $isOnline ? '' : 'offline' }}" id="tp-dot"></div>
                    <span id="tp-label">{{ $isOnline ? 'Online' : 'Offline' }}</span>
                </div>
            </div>
        </header>

        <div class="page">
            @php
                $vendor        = auth()->user()->vendor;
                $todayEarnings = $vendor ? \App\Models\Order::where('vendor_id',$vendor->id)->whereDate('created_at',today())->where('status','delivered')->sum('total_amount') : 0;
                $todayOrders   = $vendor ? \App\Models\Order::where('vendor_id',$vendor->id)->whereDate('created_at',today())->where('status','delivered')->count() : 0;
                $pendingOrders = $vendor ? \App\Models\Order::where('vendor_id',$vendor->id)->where('status','pending')->count() : 0;
                $avgRating     = $vendor ? $vendor->averageRating() : 0;
                $totalRatings  = $vendor ? $vendor->totalRatings() : 0;
                $weeklyEarnings = [];
                for ($i = 6; $i >= 0; $i--) {
                    $date = now()->subDays($i);
                    $weeklyEarnings[] = $vendor ? \App\Models\Order::where('vendor_id',$vendor->id)->whereDate('created_at',$date)->where('status','delivered')->sum('total_amount') : 0;
                }
                $recentOrders   = $vendor ? \App\Models\Order::with(['user'])->where('vendor_id',$vendor->id)->latest()->take(5)->get() : collect();
                $recentActivity = $vendor ? \App\Models\Order::with(['user'])->where('vendor_id',$vendor->id)->whereIn('status',['delivered','accepted','on_the_way'])->latest()->take(4)->get() : collect();
                
                $isOnline = $vendor && $vendor->is_online;
                $location = $vendor ? $vendor->location : null;
                $gpsStatus = 'Offline';
                $gpsTime = 'Offline — GPS paused';
                if ($isOnline) {
                    if ($location) {
                        $gpsStatus = 'Active';
                        $updatedAt = \Carbon\Carbon::parse($location->updated_at)->timezone('Asia/Colombo');
                        $gpsTime = 'Updated ' . ($updatedAt->isToday() ? $updatedAt->format('h:i A') : $updatedAt->format('M d, h:i A'));
                    } else {
                        $gpsStatus = 'Waiting';
                        $gpsTime = 'Allow GPS to start';
                    }
                }

                $activeRoute = $vendor ? \App\Models\VendorRoute::where('vendor_id', $vendor->id)->where('is_active', true)->latest()->first() : null;
                $routeCoords = $activeRoute ? (is_string($activeRoute->route_coordinates) ? json_decode($activeRoute->route_coordinates, true) : $activeRoute->route_coordinates) : null;
                $routeWaypoints = is_array($routeCoords) ? count($routeCoords) : 0;

                $defaultLat = 6.9271;
                $defaultLng = 79.8612;
                if ($location) {
                    $defaultLat = $location->lat;
                    $defaultLng = $location->lng;
                } elseif (is_array($routeCoords) && count($routeCoords) > 0) {
                    $defaultLat = $routeCoords[0]['lat'];
                    $defaultLng = $routeCoords[0]['lng'];
                }
            @endphp

            @if(optional(auth()->user()->vendor->category)->slug === 'garbage')
            <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 24px;">
                <div class="stat-card">
                    <div class="sc-top"><div class="sc-title">GPS Status</div><div class="sc-icon icon-orange">📍</div></div>
                    <div class="sc-value" style="font-size:20px;" id="stat-gps">{{ $gpsStatus }}</div>
                    <div class="sc-change" id="stat-gps-time">{{ $gpsTime }}</div>
                </div>
                <div class="stat-card clickable" onclick="window.location.href='/vendor/route'">
                    <div class="sc-top"><div class="sc-title">Planned Route</div><div class="sc-icon icon-blue">🗺️</div></div>
                    <div class="sc-value" style="font-size:20px;">{{ $activeRoute ? 'Active' : 'Inactive' }}</div>
                    <div class="sc-change">{{ $activeRoute ? $routeWaypoints . ' waypoints defined' : 'No planned route set' }}</div>
                </div>
                <div class="stat-card clickable" onclick="window.location.href='{{ route('vendor.profile') }}'">
                    <div class="sc-top"><div class="sc-title">Profile Status</div><div class="sc-icon icon-green">👤</div></div>
                    <div class="sc-value" style="font-size:20px;">{{ ucfirst($vendor->status ?? 'Approved') }}</div>
                    <div class="sc-change">Manage your business profile</div>
                </div>
            </div>

            <div class="main-grid" style="grid-template-columns: 1fr;">
                <div class="left-col">
                    <!-- Live Map -->
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                Live Map
                                <span class="badge-live" id="gps-badge">Live Tracking</span>
                            </div>
                            <span style="font-size:12px;color:var(--text-muted);font-weight:600;" id="gps-icon">{{ $isOnline ? ($location ? '✅ GPS Active' : '📡 Getting GPS...') : '⏸️ Offline' }}</span>
                        </div>
                        <div class="map-container">
                            <div id="vendor-map"></div>
                            <div class="map-overlay">
                                <div class="mo-title">Your Van</div>
                                <div class="mo-val" id="map-coords">{{ $isOnline ? ($location ? number_format($location->lat, 4) . ', ' . number_format($location->lng, 4) : 'Getting GPS...') : '⏸️ Offline — GPS paused' }}</div>
                            </div>
                            <!-- Map Legend -->
                            <div class="map-legend" id="map-legend" style="display:none;">
                                <div class="legend-item"><div class="legend-line" style="background:#EF4444;"></div> Your planned route</div>
                                <div class="legend-item"><div class="legend-dot" style="background:#6366F1;"></div> Your position</div>
                            </div>
                        </div>
                        <div class="gps-bar">
                            <span id="gps-text">{{ $isOnline ? ($location ? '✅ GPS Active · ' . number_format($location->lat, 5) . ', ' . number_format($location->lng, 5) : '📡 Waiting for GPS signal...') : '⏸️ Offline — GPS paused' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="stats-grid">
                <div class="stat-card clickable" onclick="window.location.href='{{ route('vendor.orders') }}'">
                    <div class="sc-top"><div class="sc-title">Today's Earnings</div><div class="sc-icon icon-green">💳</div></div>
                    <div class="sc-value" id="stat-earnings">Rs. {{ number_format($todayEarnings) }}</div>
                    <div class="sc-change change-up">{{ $todayOrders }} orders delivered today</div>
                </div>
                <div class="stat-card clickable" onclick="window.location.href='{{ route('vendor.orders') }}'">
                    <div class="sc-top"><div class="sc-title">Orders Completed</div><div class="sc-icon icon-blue">🛍️</div></div>
                    <div class="sc-value" id="stat-orders">{{ $todayOrders }}</div>
                    <div class="sc-change">@if($pendingOrders > 0)<span style="color:var(--warning);">{{ $pendingOrders }} pending</span>@else<span>No pending</span>@endif</div>
                </div>
                <div class="stat-card">
                    <div class="sc-top"><div class="sc-title">GPS Status</div><div class="sc-icon icon-orange">📍</div></div>
                    <div class="sc-value" style="font-size:20px;" id="stat-gps">{{ $gpsStatus }}</div>
                    <div class="sc-change" id="stat-gps-time">{{ $gpsTime }}</div>
                </div>
                <div class="stat-card clickable" onclick="window.location.href='{{ route('vendor.ratings') }}'">
                    <div class="sc-top"><div class="sc-title">Customer Rating</div><div class="sc-icon icon-purple">⭐</div></div>
                    <div class="sc-value">@if($avgRating > 0){{ number_format($avgRating, 1) }} <span style="color:var(--warning);font-size:24px;">★</span>@else<span style="font-size:18px;color:var(--text-muted);">No ratings</span>@endif</div>
                    <div class="sc-change">{{ $totalRatings }} review{{ $totalRatings !== 1 ? 's' : '' }}</div>
                </div>
            </div>

            <div class="main-grid">
                <div class="left-col">

                    <!-- Live Map -->
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                Live Map
                                <span class="badge-live" id="gps-badge">Live Tracking</span>
                            </div>
                            <span style="font-size:12px;color:var(--text-muted);font-weight:600;" id="gps-icon">{{ $isOnline ? ($location ? '✅ GPS Active' : '📡 Getting GPS...') : '⏸️ Offline' }}</span>
                        </div>
                        <div class="map-container">
                            <div id="vendor-map"></div>
                            <div class="map-overlay">
                                <div class="mo-title">Your Van</div>
                                <div class="mo-val" id="map-coords">{{ $isOnline ? ($location ? number_format($location->lat, 4) . ', ' . number_format($location->lng, 4) : 'Getting GPS...') : '⏸️ Offline — GPS paused' }}</div>
                            </div>
                            <!-- Map Legend -->
                            <div class="map-legend" id="map-legend" style="display:none;">
                                <div class="legend-item"><div class="legend-line" style="background:#EF4444;"></div> Your planned route</div>
                                <div class="legend-item"><div class="legend-dot" style="background:#6366F1;"></div> Your position</div>
                                <div class="legend-item"><div class="legend-dot" style="background:#10B981;"></div> Customer location</div>
                            </div>
                        </div>
                        <div class="gps-bar">
                            <span id="gps-text">{{ $isOnline ? ($location ? '✅ GPS Active · ' . number_format($location->lat, 5) . ', ' . number_format($location->lng, 5) : '📡 Waiting for GPS signal...') : '⏸️ Offline — GPS paused' }}</span>
                            <span id="customer-count" style="margin-left:auto;"></span>
                        </div>
                    </div>

                    <!-- Chart -->
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Earnings This Week</div>
                            <div style="font-size:13px;color:var(--text-muted);">Last 7 days</div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container"><canvas id="earningsChart"></canvas></div>
                        </div>
                    </div>
                </div>

                <div class="right-col">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Recent Orders</div>
                            <a href="{{ route('vendor.orders') }}" class="btn-link">View All →</a>
                        </div>
                        @forelse($recentOrders as $order)
                        <div class="order-item">
                            <span class="oi-badge {{ match($order->status) { 'pending'=>'badge-pending','accepted'=>'badge-accepted','on_the_way'=>'badge-way','delivered'=>'badge-done',default=>'badge-pending' } }}">
                                {{ match($order->status) { 'pending'=>'Pending','accepted'=>'Accepted','on_the_way'=>'On Way','delivered'=>'Done',default=>ucfirst($order->status) } }}
                            </span>
                            <div class="oi-info">
                                <div class="oi-name">{{ $order->user->name }}</div>
                                <div class="oi-desc">#{{ $order->order_number }} · {{ $order->created_at->format('h:i A') }}</div>
                            </div>
                            <div class="oi-right">
                                <div class="oi-amount">Rs {{ number_format($order->total_amount, 0) }}</div>
                                <div style="margin-top:4px;">{{ $order->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state"><div class="ei">📋</div><p>No orders yet.<br>Go online to start receiving orders!</p></div>
                        @endforelse
                        <div style="padding:14px 24px;border-top:1px solid var(--border);text-align:center;">
                            <a href="{{ route('vendor.orders') }}" style="display:block;background:var(--purple-bg);color:var(--purple);padding:10px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;">View All Orders</a>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header"><div class="card-title">Recent Activity</div></div>
                        @forelse($recentActivity as $order)
                        <div class="activity-item">
                            <div class="ai-icon" style="background:{{ match($order->status) { 'delivered'=>'var(--success-bg)','accepted'=>'var(--info-bg)','on_the_way'=>'var(--purple-bg)',default=>'var(--warning-bg)' } }};">
                                {{ match($order->status) { 'delivered'=>'✓','accepted'=>'✅','on_the_way'=>'🚐',default=>'⏳' } }}
                            </div>
                            <div style="flex:1;">
                                <div class="ai-title">{{ match($order->status) { 'delivered'=>'Order Delivered','accepted'=>'Order Accepted','on_the_way'=>'On the Way',default=>'Order Received' } }}</div>
                                <div class="ai-desc">#{{ $order->order_number }} · {{ $order->user->name }} · Rs {{ number_format($order->total_amount, 0) }}</div>
                            </div>
                            <div class="ai-time">{{ $order->updated_at->format('h:i A') }}</div>
                        </div>
                        @empty
                        <div class="empty-state"><div class="ei">📊</div><p>No recent activity yet.</p></div>
                        @endforelse
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
const isGarbageVendor = {{ optional(auth()->user()->vendor->category)->slug === 'garbage' ? 'true' : 'false' }};

// ══ CHART ══
if (!isGarbageVendor) {
    const ctx = document.getElementById('earningsChart').getContext('2d');
    const weeklyData = {!! json_encode($weeklyEarnings) !!};
    const weekLabels = [];
    for (let i = 6; i >= 0; i--) {
        const d = new Date(); d.setDate(d.getDate() - i);
        weekLabels.push(d.toLocaleDateString('en', { weekday: 'short' }));
    }
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: weekLabels,
            datasets: [{ label: 'Earnings (Rs)', data: weeklyData, backgroundColor: 'rgba(99,102,241,0.15)', borderColor: '#6366F1', borderWidth: 2, borderRadius: 8, hoverBackgroundColor: 'rgba(99,102,241,0.3)' }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#E2E8F0' }, ticks: { color: '#64748B', font: { family: 'Plus Jakarta Sans', size: 12 }, callback: val => 'Rs. ' + val } },
                x: { grid: { display: false }, ticks: { color: '#64748B', font: { family: 'Plus Jakarta Sans', size: 12 } } }
            }
        }
    });
}

// ══ CUSTOM HTML MARKER ══
class HtmlMarker extends google.maps.OverlayView {
    constructor(o){super();this.pos=o.position;this.html=o.html;this.ax=o.anchor?o.anchor.x:24;this.ay=o.anchor?o.anchor.y:24;this.div=null;this._clicks=[];this._iw=null;if(o.map)this.setMap(o.map);}
    onAdd(){this.div=document.createElement('div');this.div.style.position='absolute';this.div.style.cursor='pointer';this.div.innerHTML=this.html;this._clicks.forEach(fn=>this.div.addEventListener('click',fn));if(this._iw){const self=this;this.div.addEventListener('click',()=>{self._iw.setPosition(self.pos);self._iw.open(self.getMap());});}this.getPanes().overlayMouseTarget.appendChild(this.div);}
    draw(){if(!this.div||!this.getProjection())return;const p=this.getProjection().fromLatLngToDivPixel(this.pos);if(p){this.div.style.left=(p.x-this.ax)+'px';this.div.style.top=(p.y-this.ay)+'px';}}
    onRemove(){if(this.div?.parentNode)this.div.parentNode.removeChild(this.div);this.div=null;}
    setPosition(p){this.pos=p;this.draw();}
    getPosition(){return this.pos;}
    setHtml(h){this.html=h;if(this.div)this.div.innerHTML=h;}
    addClick(fn){this._clicks.push(fn);if(this.div)this.div.addEventListener('click',fn);}
    bindPopup(content){this._iw=new google.maps.InfoWindow({content});if(this.div){const self=this;this.div.addEventListener('click',()=>{self._iw.setPosition(self.pos);self._iw.open(self.getMap());});}return this;}
    updatePopup(content){if(this._iw)this._iw.setContent(content);}
}

// ══ MAP ══
const defaultLat = {{ $defaultLat }};
const defaultLng = {{ $defaultLng }};
const vendorId   = {{ auth()->user()->vendor->id ?? 'null' }};

const map = new google.maps.Map(document.getElementById('vendor-map'), {
    center: {lat: defaultLat, lng: defaultLng},
    zoom: 15,
    mapTypeId: 'hybrid',
    zoomControl: true,
    zoomControlOptions: { position: google.maps.ControlPosition.RIGHT_BOTTOM },
    streetViewControl: false,
    mapTypeControl: false,
    fullscreenControl: false
});

// ── State ──
const vendorHtml = `<div style="width:48px;height:48px;border-radius:50%;background:#6366F1;display:grid;place-items:center;font-size:22px;border:3px solid #fff;box-shadow:0 4px 14px rgba(99,102,241,.5);">🚐</div>`;
let vendorMarker = new HtmlMarker({position: new google.maps.LatLng(defaultLat, defaultLng), html: vendorHtml, anchor:{x:24,y:24}, map: map});
let isOnline      = {{ auth()->user()->vendor && auth()->user()->vendor->is_online ? 'true' : 'false' }};
let redRoute      = null;
let customerMarkers = {};
let dashedLines     = {};

function makeCustomerHtml(name) {
    return `<div style="text-align:center;">
        <div style="background:#0F172A;color:#fff;font-size:9px;font-weight:700;padding:2px 6px;border-radius:999px;white-space:nowrap;margin-bottom:3px;">${name}</div>
        <div style="width:36px;height:36px;border-radius:50%;background:#10B981;display:grid;place-items:center;font-size:16px;border:3px solid #fff;box-shadow:0 3px 10px rgba(16,185,129,.4);margin:0 auto;">🏠</div>
    </div>`;
}

// ══ LOAD VENDOR PLANNED ROUTE (RED LINE) ══
async function loadVendorRoute() {
    if (!vendorId) return;
    try {
        const res  = await fetch(`/api/vendor/${vendorId}/route`);
        const data = await res.json();
        if (!data.route || !data.route.route_coordinates) return;

        const coords = data.route.route_coordinates;
        if (!Array.isArray(coords) || coords.length < 2) return;

        const path = coords.map(c => ({lat: parseFloat(c.lat), lng: parseFloat(c.lng)}));

        if (redRoute) redRoute.setMap(null);

        redRoute = new google.maps.Polyline({
            path: path,
            strokeColor: '#EF4444',
            strokeWeight: 5,
            strokeOpacity: 0.8,
            map: map
        });

        document.getElementById('map-legend').style.display = 'block';
    } catch(e) { console.log('Route load error:', e); }
}

// ══ LOCAL GPS UI UPDATES ══
window.updateLocalGpsUI = function(lat, lng, success) {
    if (success) {
        if (vendorMarker) {
            vendorMarker.setPosition(new google.maps.LatLng(lat, lng));
        }
        document.getElementById('gps-icon').textContent      = '✅ GPS Active';
        document.getElementById('gps-text').textContent      = `✅ GPS Active · ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        const mapCoordsEl = document.getElementById('map-coords');
        if (mapCoordsEl) {
            mapCoordsEl.textContent = `${lat.toFixed(4)}, ${lng.toFixed(4)} 📍`;
        }
        document.getElementById('stat-gps').textContent      = 'Active';
        document.getElementById('stat-gps-time').textContent = 'Updated ' + new Date().toLocaleTimeString();
    }
};

window.handleLocalGpsError = function(err) {
    document.getElementById('gps-icon').textContent = '❌';
    document.getElementById('gps-text').textContent = '❌ GPS error: ' + err.message;
    document.getElementById('stat-gps').textContent = 'Error';
};

window.handleLocalOfflineUI = function() {
    document.getElementById('gps-icon').textContent = '⏸️ Offline';
    document.getElementById('gps-text').textContent = '⏸️ Offline — GPS paused';
    const mapCoordsEl = document.getElementById('map-coords');
    if (mapCoordsEl) {
        mapCoordsEl.textContent = '⏸️ Offline — GPS paused';
    }
    document.getElementById('stat-gps').textContent = 'Offline';
    document.getElementById('stat-gps-time').textContent = 'Offline — GPS paused';
};

// ══ LOAD CUSTOMER LOCATIONS ══
function calcDistKm(lat1, lng1, lat2, lng2) {
    const R=6371, dLat=(lat2-lat1)*Math.PI/180, dLng=(lng2-lng1)*Math.PI/180;
    const a=Math.sin(dLat/2)**2+Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLng/2)**2;
    return R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));
}

async function loadCustomerLocations() {
    try {
        const res  = await fetch('/vendor/active-orders-locations');
        const data = await res.json();
        if (!data.orders) return;

        const vPos = vendorMarker.getPosition();
        const vLat = vPos.lat();
        const vLng = vPos.lng();

        // Remove old dashed lines
        Object.values(dashedLines).forEach(l => l.setMap(null));
        dashedLines = {};

        const activeCount = data.orders.filter(o => o.lat && o.lng).length;
        document.getElementById('customer-count').textContent = activeCount > 0
            ? `🏠 ${activeCount} customer${activeCount > 1 ? 's' : ''} active`
            : '';

        data.orders.forEach(order => {
            if (!order.lat || !order.lng) return;
            const lat  = parseFloat(order.lat);
            const lng  = parseFloat(order.lng);
            const name = order.customer.split(' ')[0];

            const dist    = calcDistKm(vLat, vLng, lat, lng);
            const eta     = Math.max(1, Math.round(dist / 0.5));
            const distTxt = `📍 ${dist.toFixed(1)} km away · ~${eta} min`;

            const popup = `
                <div style="font-family:'Plus Jakarta Sans',sans-serif;min-width:200px;">
                    <div style="font-weight:800;font-size:14px;margin-bottom:6px;">🏠 ${order.customer}</div>
                    <div style="font-size:12px;color:#64748B;margin-bottom:4px;">Order #${order.order_number}</div>
                    <div style="font-size:14px;font-weight:700;color:#10B981;margin-bottom:6px;">Rs ${Number(order.total).toLocaleString()}</div>
                    <div style="font-size:12px;font-weight:700;color:#6366F1;margin-bottom:8px;">${distTxt}</div>
                    <div style="background:#ECFDF5;color:#10B981;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;display:inline-block;">● ${order.status.replace('_',' ')}</div>
                </div>
            `;

            const pos = new google.maps.LatLng(lat, lng);

            if (customerMarkers[order.id]) {
                customerMarkers[order.id].setPosition(pos);
                customerMarkers[order.id].updatePopup(popup);
            } else {
                customerMarkers[order.id] = new HtmlMarker({
                    position: pos,
                    html: makeCustomerHtml(name),
                    anchor: {x:30, y:56},
                    map: map
                });
                customerMarkers[order.id].bindPopup(popup);
            }

            // Green dashed line vendor → customer
            dashedLines[order.id] = new google.maps.Polyline({
                path: [{lat:vLat,lng:vLng},{lat,lng}],
                strokeColor: '#10B981', strokeWeight: 2, strokeOpacity: 0.5,
                icons: [{icon:{path:'M 0,-1 0,1',strokeOpacity:1,scale:2},offset:'0',repeat:'14px'}],
                map: map
            });

            document.getElementById('map-legend').style.display = 'block';
        });

        // Remove markers for completed orders
        Object.keys(customerMarkers).forEach(id => {
            if (!data.orders.some(o => o.id == id)) {
                customerMarkers[id].setMap(null);
                delete customerMarkers[id];
            }
        });

    } catch(e) { console.log('Customer locations error:', e); }
}

// ══ BACKGROUND GPS TRACKING & ONLINE/OFFLINE TOGGLE ══
(function() {
    let isOnline = {{ auth()->user()->vendor && auth()->user()->vendor->is_online ? 'true' : 'false' }};
    let gpsWatchId = null;
    let lastGpsUpdate = 0;

    function startGpsTracking() {
        if (!navigator.geolocation) return;
        gpsWatchId = navigator.geolocation.watchPosition(
            async pos => {
                const now = Date.now();
                // Send location update every 1 second
                if (now - lastGpsUpdate >= 1000) {
                    lastGpsUpdate = now;
                    try {
                        const res = await fetch('/vendor/location/update', {
                            method: 'POST',
                            headers: { 
                                'Content-Type': 'application/json', 
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 
                                'Accept': 'application/json' 
                            },
                            body: JSON.stringify({ lat: pos.coords.latitude, lng: pos.coords.longitude })
                        });
                        const data = await res.json();
                        // Call local UI callback if registered
                        if (typeof window.updateLocalGpsUI === 'function') {
                            window.updateLocalGpsUI(pos.coords.latitude, pos.coords.longitude, data.success);
                        }
                    } catch (e) {
                        console.log('GPS update error:', e);
                    }
                }
            },
            err => {
                console.warn('GPS watch error:', err);
                if (typeof window.handleLocalGpsError === 'function') {
                    window.handleLocalGpsError(err);
                }
            },
            { enableHighAccuracy: true, maximumAge: 0, timeout: 10000 }
        );
    }

    function stopGpsTracking() {
        if (gpsWatchId !== null) {
            navigator.geolocation.clearWatch(gpsWatchId);
            gpsWatchId = null;
        }
    }

    async function toggleOnline() {
        isOnline = !isOnline;
        const statusCard = document.getElementById('status-card');
        const stStatus   = document.getElementById('st-status');
        const stSub      = document.getElementById('st-sub');
        const stBtn      = document.getElementById('st-btn');
        const topbarPill = document.getElementById('topbar-pill');
        const tpDot      = document.getElementById('tp-dot');
        const tpLabel    = document.getElementById('tp-label');

        if (isOnline) {
            if (statusCard) statusCard.classList.remove('offline');
            if (stStatus) stStatus.textContent = 'You are Online';
            if (stSub) stSub.textContent = 'Customers can see your location and place orders.';
            if (stBtn) {
                stBtn.textContent = 'Go Offline';
                stBtn.className = 'btn-toggle';
            }
            if (topbarPill) topbarPill.classList.remove('offline');
            if (tpDot) tpDot.classList.remove('offline');
            if (tpLabel) tpLabel.textContent = 'Online';
            
            navigator.geolocation.getCurrentPosition(
                async pos => {
                    lastGpsUpdate = Date.now();
                    try {
                        await fetch('/vendor/location/update', {
                            method: 'POST',
                            headers: { 
                                'Content-Type': 'application/json', 
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 
                                'Accept': 'application/json' 
                            },
                            body: JSON.stringify({ lat: pos.coords.latitude, lng: pos.coords.longitude })
                        });
                        startGpsTracking();
                        if (typeof window.updateLocalGpsUI === 'function') {
                            window.updateLocalGpsUI(pos.coords.latitude, pos.coords.longitude, true);
                        }
                    } catch(e) {}
                },
                err => {
                    console.log('Error getting initial GPS position:', err);
                    startGpsTracking();
                }
            );
        } else {
            if (statusCard) statusCard.classList.add('offline');
            if (stStatus) stStatus.textContent = 'You are Offline';
            if (stSub) stSub.textContent = 'Hidden from customers';
            if (stBtn) {
                stBtn.textContent = 'Go Online';
                stBtn.className = 'btn-toggle offline';
            }
            if (topbarPill) topbarPill.classList.add('offline');
            if (tpDot) tpDot.classList.add('offline');
            if (tpLabel) tpLabel.textContent = 'Offline';
            
            stopGpsTracking();
            try {
                await fetch('/vendor/location/offline', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 
                        'Accept': 'application/json' 
                    }
                });
            } catch(e) {}
            if (typeof window.handleLocalOfflineUI === 'function') {
                window.handleLocalOfflineUI();
            }
        }
    }

    // Initialize GPS tracking if starting online
    if (isOnline) {
        startGpsTracking();
    }

    document.getElementById('st-btn').addEventListener('click', toggleOnline);
})();

// ══ STATS ══
async function loadStats() {
    try {
        const res  = await fetch('/vendor/stats');
        const data = await res.json();
        document.getElementById('stat-earnings').textContent = 'Rs. ' + Number(data.earnings || 0).toLocaleString();
        document.getElementById('stat-orders').textContent   = data.orders || 0;
    } catch(e) {}
}

// ══ START ══
loadVendorRoute();          // Load RED planned route
if (!isGarbageVendor) {
    loadCustomerLocations();    // Load customer GREEN pins
    loadStats();
    
    setInterval(loadCustomerLocations, 2000);  // Refresh customers every 2s
    setInterval(loadStats, 10000);
}
setInterval(loadVendorRoute, 60000);       // Refresh route every 60s
</script>
    <div class="sidebar-backdrop" id="sidebar-backdrop" onclick="toggleSidebar(event)"></div>
    <script>
        function toggleSidebar(e) {
            if (e) e.stopPropagation();
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (sidebar && backdrop) {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('show');
            }
        }
        // Auto-close sidebar on window resize if open
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                const sidebar = document.querySelector('.sidebar');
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
