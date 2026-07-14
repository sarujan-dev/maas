<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Track Orders — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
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

        /* Sidebar styling */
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

        /* Main layout styling */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { height: 76px; flex-shrink: 0; background: var(--surface); border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; }
        .topbar-greet .g-name { font-size: 18px; font-weight: 800; }
        .topbar-greet .g-sub { font-size: 13px; color: var(--text-muted); font-weight: 500; }
        .topbar-right { display: flex; align-items: center; gap: 24px; }
        .online-pill { display: flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 999px; border: 1px solid #A7F3D0; background: var(--success-bg); font-size: 13px; font-weight: 600; color: var(--success); transition: all .3s; }
        .online-pill.offline { border-color: var(--border); background: var(--bg); color: var(--text-muted); }
        .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; }
        .dot.offline { background: var(--text-muted); animation: none; }
        @keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(16,185,129,.4)} 70%{box-shadow:0 0 0 6px rgba(16,185,129,0)} 100%{box-shadow:0 0 0 0 rgba(16,185,129,0)} }

        .page { flex: 1; overflow: hidden; padding: 24px 32px; display: flex; flex-direction: column; }
        .main-grid { display: flex; gap: 24px; height: 100%; flex: 1; min-height: 0; }
        .left-col { flex: 1; display: flex; flex-direction: column; height: 100%; min-height: 0; }
        .right-col { width: 360px; display: flex; flex-direction: column; height: 100%; min-height: 0; flex-shrink: 0; }

        .card { background: var(--surface); border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.02); display: flex; flex-direction: column; overflow: hidden; height: 100%; }
        .card-header { padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-shrink: 0; }
        .card-title { font-size: 15px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
        .badge-live { background: var(--success-bg); color: var(--success); font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; border: 1px solid #A7F3D0; }
        .map-container { flex: 1; position: relative; min-height: 0; }
        #track-map { height: 100%; width: 100%; z-index: 1; }

        /* Map Legend */
        .map-legend { position: absolute; bottom: 20px; right: 20px; z-index: 1000; background: rgba(255,255,255,.95); backdrop-filter: blur(8px); border-radius: 12px; padding: 12px 16px; border: 1px solid var(--border); box-shadow: 0 4px 14px rgba(0,0,0,.08); }
        .legend-item { display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 600; color: var(--text-main); margin-bottom: 6px; }
        .legend-item:last-child { margin-bottom: 0; }
        .legend-line { width: 22px; height: 4px; border-radius: 2px; flex-shrink: 0; }
        .legend-dot  { width: 12px; height: 12px; border-radius: 50%; flex-shrink: 0; }

        .gps-bar { padding: 10px 24px; background: var(--bg); border-top: 1px solid var(--border); display: flex; align-items: center; gap: 10px; font-size: 12px; font-weight: 600; color: var(--text-muted); flex-shrink: 0; }

        /* Active Deliveries List in Right Col */
        .card-body { padding: 20px; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 14px; min-height: 0; }
        
        .active-order-item {
            background: #FAFBFC;
            border: 1.5px solid var(--border);
            border-radius: 14px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: all .2s;
            cursor: pointer;
        }
        .active-order-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.04);
        }
        .active-order-item.selected {
            background: #FAFFFC;
        }
        .aoi-header { display: flex; justify-content: space-between; align-items: flex-start; }
        .aoi-customer { font-weight: 700; font-size: 14.5px; color: var(--text-main); }
        .aoi-num { font-size: 11.5px; color: var(--text-muted); font-weight: 600; margin-top: 2px; }
        .aoi-status { font-size: 10px; font-weight: 700; text-transform: uppercase; padding: 4px 8px; border-radius: 999px; letter-spacing: 0.3px; }
        .aoi-status.accepted { background: var(--info-bg); color: var(--info); }
        .aoi-status.on_the_way { background: var(--purple-bg); color: var(--purple); }

        .aoi-stats { display: flex; gap: 10px; margin-top: 4px; }
        .aoi-stat-pill { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; border: 1px solid transparent; }
        .aoi-stat-pill.distance { background: var(--info-bg); color: var(--info); border-color: rgba(59,130,246,0.15); }
        .aoi-stat-pill.time { background: var(--warning-bg); color: var(--warning); border-color: rgba(245,158,11,0.15); }

        .empty-state { text-align: center; padding: 48px 20px; color: var(--text-muted); margin: auto 0; }
        .empty-state .ei { font-size: 48px; margin-bottom: 12px; }
        .empty-state p { font-size: 13.5px; font-weight: 500; line-height: 1.5; }
    </style>
    <link rel="stylesheet" href="/css/responsive-mobile.css">
</head>
<body>
<div class="shell">

    @php
        $vendor = auth()->user()->vendor;
        $categoryName = strtolower($vendor->category->name ?? 'vegetables');
        
        $colors = [
            'fish'        => '#3B82F6',
            'vegetables'  => '#10B981',
            'bakery'      => '#F59E0B',
            'ice-cream'   => '#EC4899',
            'garbage'     => '#8B5CF6',
        ];
        $categoryColor = $colors[$categoryName] ?? '#10B981';
    @endphp

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="s-logo">
            <div class="s-logo-icon">🚐</div>
            <div>
                <div class="s-logo-name">MaaS</div>
                <div class="s-logo-sub">Vendor Dashboard</div>
            </div>
        </div>
        <nav class="s-nav">
            <a href="{{ route('vendor.dashboard') }}" class="nav-item {{ request()->is('vendor/dashboard') ? 'active' : '' }}"><span class="nav-icon">🏠</span> Dashboard</a>
            <a href="{{ route('vendor.orders') }}" class="nav-item {{ request()->is('vendor/orders*') ? 'active' : '' }}">
                <span class="nav-icon">📋</span> Orders
                @php $pendingCount = auth()->user()->vendor ? \App\Models\Order::where('vendor_id', auth()->user()->vendor->id)->where('status','pending')->count() : 0; @endphp
                @if($pendingCount > 0)<span class="nav-badge">{{ $pendingCount }}</span>@endif
            </a>
            <a href="{{ route('vendor.products.index') }}" class="nav-item {{ request()->is('vendor/products*') ? 'active' : '' }}"><span class="nav-icon">📦</span> Products</a>
            <a href="/vendor/route" class="nav-item {{ request()->is('vendor/route*') ? 'active' : '' }}"><span class="nav-icon">🗺️</span> My Route</a>
            <a href="/vendor/track-order" class="nav-item {{ request()->is('vendor/track-order*') ? 'active' : '' }}"><span class="nav-icon">📍</span> Track Order</a>
            <a href="{{ route('vendor.chat.history') }}" class="nav-item {{ request()->is('vendor/chat*') ? 'active' : '' }}">
                <span class="nav-icon">💬</span> Messages
                @php $vendorUnread = auth()->user()->vendor ? \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count() : 0; @endphp
                @if($vendorUnread > 0)<span class="nav-badge">{{ $vendorUnread }}</span>@endif
            </a>
            <a href="{{ route('vendor.profile') }}" class="nav-item {{ request()->is('vendor/profile*') ? 'active' : '' }}"><span class="nav-icon">👤</span> Profile</a>
            <a href="{{ route('vendor.ratings') }}" class="nav-item {{ request()->is('vendor/ratings*') ? 'active' : '' }}"><span class="nav-icon">⭐</span> Ratings</a>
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

    <!-- MAIN -->
    <div class="main">
        <header class="topbar">
        <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>

            <div class="topbar-greet">
                <div class="g-name">📍 Live Order Tracking</div>
                <div class="g-sub">Track active customer routes and calculate delivery times</div>
            </div>
            <div class="topbar-right">
                <div class="online-pill {{ $isOnline ? '' : 'offline' }}" id="topbar-pill">
                    <div class="dot {{ $isOnline ? '' : 'offline' }}" id="tp-dot"></div>
                    <span id="tp-label">{{ $isOnline ? 'Online' : 'Offline' }}</span>
                </div>
                <div style="font-size:13px;color:var(--text-muted);font-weight:600;">
                    {{ now()->format('D, d M Y') }}
                </div>
            </div>
        </header>

        <div class="page">
            <div class="main-grid">
                <div class="left-col">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                🗺️ Live Delivery Map
                                <span class="badge-live">Live</span>
                            </div>
                            <span style="font-size:12px;color:var(--text-muted);font-weight:600;" id="gps-icon">{{ $isOnline ? '📡 Getting GPS...' : '⏸️ Offline' }}</span>
                        </div>
                        <div class="map-container">
                            <div id="track-map"></div>
                            
                            <!-- Map Legend -->
                            <div class="map-legend" id="map-legend">
                                <div class="legend-item" id="legend-red-route" style="display:none;"><div class="legend-line" style="background:#EF4444; height: 5px; width: 22px;"></div> Planned Route</div>
                                <div class="legend-item"><div class="legend-line" style="background:{{ $categoryColor }}; height: 5px; width: 22px;"></div> Bold Route ({{ ucfirst($categoryName) }})</div>
                                <div class="legend-item"><div class="legend-dot" style="background:#3B82F6;"></div> Your Position</div>
                                <div class="legend-item"><div class="legend-dot" style="background:#EC4899;"></div> Customer Destination</div>
                            </div>
                        </div>
                        <div class="gps-bar">
                            <span id="gps-text">{{ $isOnline ? '📡 Waiting for GPS signal...' : '⏸️ Offline — GPS paused' }}</span>
                        </div>
                    </div>
                </div>

                <div class="right-col">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">🛍️ Active Deliveries</div>
                        </div>
                        <div class="card-body" id="orders-list-box">
                            <div class="empty-state">
                                <div class="ei">🛍️</div>
                                <p>No active orders currently. Go online and wait for customer orders!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const csrfToken = document.querySelector('meta[name=csrf-token]').content;
    const categoryColor = '{{ $categoryColor }}';

    // Initialize Map
    class HtmlMarker extends google.maps.OverlayView {
        constructor(opts) {
            super();
            this.pos = opts.position;
            this.html = opts.html;
            this.ax = opts.anchor ? opts.anchor.x : 14;
            this.ay = opts.anchor ? opts.anchor.y : 14;
            this.div = null;
            this._iw = null;
            if (opts.map) this.setMap(opts.map);
        }
        onAdd() {
            this.div = document.createElement('div');
            this.div.style.position = 'absolute';
            this.div.style.cursor = 'pointer';
            this.div.innerHTML = this.html;
            if (this._iw) {
                const self = this;
                this.div.addEventListener('click', () => {
                    self._iw.setPosition(self.pos);
                    self._iw.open(self.getMap());
                });
            }
            this.getPanes().overlayMouseTarget.appendChild(this.div);
        }
        draw() {
            if (!this.div || !this.getProjection()) return;
            const p = this.getProjection().fromLatLngToDivPixel(this.pos);
            if (p) {
                this.div.style.left = (p.x - this.ax) + 'px';
                this.div.style.top = (p.y - this.ay) + 'px';
            }
        }
        onRemove() {
            if (this.div && this.div.parentNode) {
                this.div.parentNode.removeChild(this.div);
            }
            this.div = null;
        }
        setPosition(p) {
            this.pos = p;
            this.draw();
        }
        getPosition() {
            return this.pos;
        }
        bindPopup(content) {
            this._iw = new google.maps.InfoWindow({ content });
            if (this.div) {
                const self = this;
                this.div.addEventListener('click', () => {
                    self._iw.setPosition(self.pos);
                    self._iw.open(self.getMap());
                });
            }
            return this;
        }
        updatePopup(content) {
            if (this._iw) this._iw.setContent(content);
        }
        openPopup() {
            if (this._iw) {
                this._iw.setPosition(this.pos);
                this._iw.open(this.getMap());
            }
        }
    }

    const defaultLat = {{ auth()->user()->vendor && auth()->user()->vendor->location ? auth()->user()->vendor->location->lat : 7.2083 }};
    const defaultLng = {{ auth()->user()->vendor && auth()->user()->vendor->location ? auth()->user()->vendor->location->lng : 79.8358 }};

    const map = new google.maps.Map(document.getElementById('track-map'), {
        center: {lat: defaultLat, lng: defaultLng},
        zoom: 12,
        mapTypeId: 'hybrid',
        zoomControl: true,
        streetViewControl: false,
        mapTypeControl: false,
        fullscreenControl: false
    });

    // Custom Icons
    const vendorHtml = `<div style="background:#3B82F6; width:20px; height:20px; border-radius:50%; border:3px solid #fff; box-shadow:0 0 10px rgba(59,130,246,0.8); display:grid; place-items:center;">🚐</div>`;
    let vendorMarker = new HtmlMarker({
        position: new google.maps.LatLng(defaultLat, defaultLng),
        html: vendorHtml,
        anchor: {x: 10, y: 10},
        map: map
    });

    function makeCustomerHtml(name) {
        return `<div style="background:#EC4899; width:28px; height:28px; border-radius:50%; border:3px solid #fff; box-shadow:0 4px 10px rgba(236,72,153,0.4); display:grid; place-items:center; color:#fff; font-size:11px; font-weight:800;">${name.substr(0, 1)}</div>`;
    }

    // State Variables
    let customerMarkers = {};
    let routePolylines = {};
    let lastVendorCoords = null;
    let computedRoutesData = {}; 
    let activeOrdersList = [];

    // Helper: Straight line distance (fallback)
    function calcStraightLineDist(lat1, lng1, lat2, lng2) {
        const R = 6371; 
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLng = (lng2 - lng1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLng/2) * Math.sin(dLng/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    // Render Active Deliveries Sidebar
    function renderSidebarList() {
        const box = document.getElementById('orders-list-box');
        if (activeOrdersList.length === 0) {
            box.innerHTML = `
                <div class="empty-state">
                    <div class="ei">🛍️</div>
                    <p>No active orders currently. Go online and wait for customer orders!</p>
                </div>
            `;
            return;
        }

        let html = '';
        activeOrdersList.forEach(o => {
            const rData = computedRoutesData[o.id] || { distance: 'Calculating...', duration: 'Calculating...' };
            
            html += `
                <div class="active-order-item" onclick="focusOnOrder(${o.id})">
                    <div class="aoi-header">
                        <div>
                            <div class="aoi-customer">🏠 ${o.customer}</div>
                            <div class="aoi-num">Order #${o.order_number}</div>
                        </div>
                        <span class="aoi-status ${o.status}">${o.status.replace('_', ' ')}</span>
                    </div>
                    <div class="aoi-stats">
                        <div class="aoi-stat-pill distance">📏 ${rData.distance}</div>
                        <div class="aoi-stat-pill time">⏱️ ${rData.duration}</div>
                    </div>
                </div>
            `;
        });
        box.innerHTML = html;
    }

    // Pan map to order marker and open popup
    window.focusOnOrder = function(orderId) {
        const marker = customerMarkers[orderId];
        if (marker) {
            map.panTo(marker.getPosition());
            map.setZoom(15);
            marker.openPopup();
        }
    };

    // Main: Poll and update active order routes
    async function updateActiveOrderRoutes() {
        try {
            const res = await fetch('/vendor/active-orders-locations');
            const data = await res.json();
            if (!data.orders) return;

            activeOrdersList = data.orders.filter(o => o.lat && o.lng);
            const vPos = vendorMarker.getPosition();

            // Clear old layers for completed/cancelled orders
            Object.keys(customerMarkers).forEach(id => {
                if (!activeOrdersList.some(o => o.id == id)) {
                    customerMarkers[id].setMap(null);
                    delete customerMarkers[id];
                }
            });
            Object.keys(routePolylines).forEach(id => {
                if (!activeOrdersList.some(o => o.id == id)) {
                    routePolylines[id].setMap(null);
                    delete routePolylines[id];
                }
            });

            // Calculate routes and plot them
            const bounds = new google.maps.LatLngBounds();
            bounds.extend(vPos);
            
            const directionsService = new google.maps.DirectionsService();

            for (let i = 0; i < activeOrdersList.length; i++) {
                const order = activeOrdersList[i];
                const lat = parseFloat(order.lat);
                const lng = parseFloat(order.lng);
                const name = order.customer.split(' ')[0];
                const destLatLng = new google.maps.LatLng(lat, lng);

                bounds.extend(destLatLng);

                // Create or update customer marker
                const popupContent = `
                    <div style="font-family:'Plus Jakarta Sans',sans-serif;min-width:180px;">
                        <div style="font-weight:800;font-size:14px;margin-bottom:6px;">🏠 ${order.customer}</div>
                        <div style="font-size:12px;color:#64748B;margin-bottom:4px;">Order #${order.order_number}</div>
                        <div style="font-size:13px;font-weight:700;color:#10B981;margin-bottom:6px;">Rs ${Number(order.total).toLocaleString()}</div>
                        <div style="font-size:11px;font-weight:700;color:#6366F1;margin-bottom:6px;" id="popup-dist-${order.id}">Calculating route...</div>
                    </div>
                `;

                if (customerMarkers[order.id]) {
                    customerMarkers[order.id].setPosition(destLatLng);
                } else {
                    customerMarkers[order.id] = new HtmlMarker({
                        position: destLatLng,
                        html: makeCustomerHtml(name),
                        anchor: {x: 14, y: 14},
                        map: map
                    }).bindPopup(popupContent);
                }

                // Check cache or calculate Google route
                let shouldFetch = !computedRoutesData[order.id];
                if (lastVendorCoords) {
                    const diff = calcStraightLineDist(lastVendorCoords.lat, lastVendorCoords.lng, vPos.lat(), vPos.lng());
                    if (diff > 0.015) { 
                        shouldFetch = true;
                    }
                }

                if (shouldFetch) {
                    directionsService.route({
                        origin: vPos,
                        destination: destLatLng,
                        travelMode: google.maps.TravelMode.DRIVING
                    }, function(response, status) {
                        if (status === 'OK') {
                            const leg = response.routes[0].legs[0];
                            const distKm = (leg.distance.value / 1000).toFixed(2);
                            const durationMin = Math.round(leg.duration.value / 60);

                            computedRoutesData[order.id] = {
                                distance: `${distKm} km`,
                                duration: `${durationMin} mins`
                            };

                            if (routePolylines[order.id]) {
                                routePolylines[order.id].setMap(null);
                            }

                            routePolylines[order.id] = new google.maps.Polyline({
                                path: response.routes[0].overview_path,
                                strokeColor: categoryColor,
                                strokeWeight: 8,
                                strokeOpacity: 0.95,
                                map: map
                            });

                            const popupText = `📏 ${distKm} km away · ⏱️ ~${durationMin} min`;
                            customerMarkers[order.id].updatePopup(`
                                <div style="font-family:'Plus Jakarta Sans',sans-serif;min-width:180px;">
                                    <div style="font-weight:800;font-size:14px;margin-bottom:6px;">🏠 ${order.customer}</div>
                                    <div style="font-size:12px;color:#64748B;margin-bottom:4px;">Order #${order.order_number}</div>
                                    <div style="font-size:13px;font-weight:700;color:#10B981;margin-bottom:6px;">Rs ${Number(order.total).toLocaleString()}</div>
                                    <div style="font-size:11px;font-weight:700;color:#6366F1;margin-bottom:6px;">${popupText}</div>
                                </div>
                            `);
                            renderSidebarList();
                        } else {
                            const distKm = calcStraightLineDist(vPos.lat(), vPos.lng(), lat, lng).toFixed(2);
                            const durationMin = Math.max(1, Math.round(distKm / 0.5));
                            
                            computedRoutesData[order.id] = {
                                distance: `${distKm} km (est)`,
                                duration: `${durationMin} mins (est)`
                            };

                            if (routePolylines[order.id]) {
                                routePolylines[order.id].setMap(null);
                            }
                            routePolylines[order.id] = new google.maps.Polyline({
                                path: [vPos, destLatLng],
                                strokeColor: categoryColor,
                                strokeWeight: 8,
                                strokeOpacity: 0.85,
                                map: map
                            });
                            renderSidebarList();
                        }
                    });
                }
            }

            // Record last updated position
            lastVendorCoords = { lat: vPos.lat(), lng: vPos.lng() };

            // Fit map bounds on first load or when active orders count changes
            const ordersChanged = typeof window.lastActiveOrdersCount === 'undefined' || window.lastActiveOrdersCount !== activeOrdersList.length;
            if (activeOrdersList.length > 0 && ordersChanged) {
                map.fitBounds(bounds, { padding: [50, 50] });
                window.lastActiveOrdersCount = activeOrdersList.length;
            }

            renderSidebarList();

        } catch (e) {
            console.error('Active orders route update error:', e);
        }
    }

    // Local GPS UI updates callbacks
    window.updateLocalGpsUI = function(lat, lng, success) {
        if (success) {
            vendorMarker.setPosition(new google.maps.LatLng(lat, lng));
            document.getElementById('gps-icon').textContent = '✅ GPS Active';
            document.getElementById('gps-text').textContent = `✅ GPS Active · ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        }
    };

    window.handleLocalGpsError = function(err) {
        document.getElementById('gps-icon').textContent = '❌';
        document.getElementById('gps-text').textContent = '❌ GPS error: ' + err.message;
    };

    window.handleLocalOfflineUI = function() {
        document.getElementById('gps-text').textContent = '⏸️ Offline — GPS paused';
    };

    const vendorId = {{ auth()->user()->vendor ? auth()->user()->vendor->id : 'null' }};
    let redRoute = null;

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

            document.getElementById('legend-red-route').style.display = 'block';
        } catch(e) { console.log('Route load error:', e); }
    }

    // Start polling every 1 second (1000ms)
    // Run initial update immediately
    updateActiveOrderRoutes();
    setInterval(updateActiveOrderRoutes, 1000);

    loadVendorRoute();
    setInterval(loadVendorRoute, 60000);
</script>

<script>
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
                                'X-CSRF-TOKEN': csrfToken, 
                                'Accept': 'application/json' 
                            },
                            body: JSON.stringify({ lat: pos.coords.latitude, lng: pos.coords.longitude })
                        });
                        const data = await res.json();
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
                                'X-CSRF-TOKEN': csrfToken, 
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
                        'X-CSRF-TOKEN': csrfToken, 
                        'Accept': 'application/json' 
                    }
                });
            } catch(e) {}
            if (typeof window.handleLocalOfflineUI === 'function') {
                window.handleLocalOfflineUI();
            }
        }
    }

    if (isOnline) {
        startGpsTracking();
    }

    document.getElementById('st-btn').addEventListener('click', toggleOnline);
})();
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
