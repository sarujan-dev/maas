<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Route — MaaS Vendor</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #10B981; --primary-hover: #059669;
            --bg: #F8FAFC; --surface: #FFFFFF;
            --text-main: #0F172A; --text-muted: #64748B;
            --border: #E2E8F0; --success: #10B981; --success-bg: #ECFDF5;
            --warning: #F59E0B; --danger: #EF4444;
        }
        html, body { height: 100%; font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-main); background: var(--bg); overflow: hidden; }
        .shell { display: flex; height: 100vh; }

        /* Sidebar */
        .sidebar { width: 260px; flex-shrink: 0; background: var(--surface); border-right: 1px solid var(--border); display: flex; flex-direction: column; }
        .s-logo { display: flex; align-items: center; gap: 12px; padding: 24px 28px; flex-shrink: 0; }
        .s-logo-icon { width: 40px; height: 40px; border-radius: 12px; background: var(--primary); display: grid; place-items: center; font-size: 20px; color: #fff; }
        .s-logo-name { font-weight: 800; font-size: 20px; }
        .s-logo-sub  { font-size: 12px; color: var(--text-muted); }
        .s-nav { padding: 12px 16px; flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; }
        .nav-item { display: flex; align-items: center; gap: 14px; padding: 12px 16px; border-radius: 12px; color: var(--text-muted); font-size: 14px; font-weight: 600; text-decoration: none; transition: all .2s; }
        .nav-item:hover { background: var(--bg); color: var(--text-main); }
        .nav-item.active { background: var(--primary); color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.2); }
        .nav-icon { font-size: 18px; width: 24px; text-align: center; }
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

        /* Main */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { height: 72px; flex-shrink: 0; background: var(--surface); border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 28px; }
        .topbar-title { font-size: 20px; font-weight: 800; }
        .topbar-right { display: flex; align-items: center; gap: 16px; }

        .online-pill { display: flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 999px; border: 1px solid #A7F3D0; background: var(--success-bg); font-size: 13px; font-weight: 600; color: var(--success); transition: all .3s; }
        .online-pill.offline { border-color: var(--border); background: var(--bg); color: var(--text-muted); }
        .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; }
        .dot.offline { background: var(--text-muted); animation: none; }
        @keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(16,185,129,.4)} 70%{box-shadow:0 0 0 6px rgba(16,185,129,0)} 100%{box-shadow:0 0 0 0 rgba(16,185,129,0)} }

        /* Content */
        .content { flex: 1; display: grid; grid-template-columns: 1fr 340px; overflow: hidden; }

        /* Map */
        .map-wrap { position: relative; }
        #route-map { height: 100%; width: 100%; }

        /* Map toolbar */
        .map-toolbar { position: absolute; top: 16px; left: 16px; z-index: 500; display: flex; gap: 8px; flex-wrap: wrap; }
        .tb-btn { display: flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: 10px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 600; cursor: pointer; border: none; transition: all .2s; box-shadow: 0 2px 10px rgba(0,0,0,.1); }
        .tb-btn-primary { background: var(--primary); color: #fff; }
        .tb-btn-primary:hover { background: var(--primary-hover); }
        .tb-btn-success { background: var(--success); color: #fff; }
        .tb-btn-success:hover { opacity: .9; }
        .tb-btn-danger  { background: var(--danger); color: #fff; }
        .tb-btn-danger:hover  { opacity: .9; }
        .tb-btn-white   { background: #fff; color: var(--text-main); }
        .tb-btn-white:hover   { background: var(--bg); }
        .tb-btn:disabled { opacity: .5; cursor: not-allowed; }

        /* Mode indicator */
        .mode-indicator { position: absolute; bottom: 16px; left: 16px; z-index: 500; background: rgba(255,255,255,.95); backdrop-filter: blur(8px); border-radius: 12px; padding: 12px 16px; box-shadow: 0 4px 16px rgba(0,0,0,.1); min-width: 220px; }
        .mi-title { font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; }
        .mi-status { font-size: 14px; font-weight: 700; color: var(--text-main); }
        .mi-hint { font-size: 12px; color: var(--text-muted); margin-top: 4px; }

        /* Panel */
        .panel { background: var(--surface); border-left: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; }
        .panel-header { padding: 20px 24px; border-bottom: 1px solid var(--border); flex-shrink: 0; }
        .panel-title { font-size: 16px; font-weight: 800; margin-bottom: 4px; }
        .panel-sub   { font-size: 13px; color: var(--text-muted); }
        .panel-body  { flex: 1; overflow-y: auto; padding: 20px 24px; display: flex; flex-direction: column; gap: 16px; }

        /* Stats cards */
        .stat-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .stat-card { background: var(--bg); border-radius: 14px; padding: 16px; border: 1px solid var(--border); text-align: center; }
        .stat-val { font-size: 22px; font-weight: 800; color: var(--primary); margin-bottom: 4px; }
        .stat-lbl { font-size: 12px; color: var(--text-muted); font-weight: 600; }

        /* Route name input */
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field label { font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .5px; }
        .field input { padding: 10px 14px; border: 1.5px solid var(--border); border-radius: 10px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; outline: none; transition: border-color .2s; }
        .field input:focus { border-color: var(--primary); }

        /* Waypoints list */
        .waypoints-title { font-size: 13px; font-weight: 700; color: var(--text-main); margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between; }
        .waypoint-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; background: var(--bg); border-radius: 10px; border: 1px solid var(--border); margin-bottom: 6px; }
        .wp-num  { width: 24px; height: 24px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-size: 11px; font-weight: 700; flex-shrink: 0; }
        .wp-coords { font-size: 12px; color: var(--text-muted); flex: 1; }
        .wp-remove { background: none; border: none; cursor: pointer; color: var(--danger); font-size: 16px; padding: 0; flex-shrink: 0; }

        /* Instructions */
        .instructions { background: rgba(16,185,129,.05); border: 1px solid rgba(16,185,129,.15); border-radius: 14px; padding: 16px; }
        .inst-title { font-size: 13px; font-weight: 700; color: var(--primary); margin-bottom: 10px; }
        .inst-item  { display: flex; align-items: flex-start; gap: 8px; font-size: 12.5px; color: var(--text-muted); margin-bottom: 8px; line-height: 1.5; }
        .inst-item:last-child { margin-bottom: 0; }
        .inst-num { width: 20px; height: 20px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-size: 10px; font-weight: 700; flex-shrink: 0; margin-top: 1px; }

        /* Action buttons */
        .action-btn { width: 100%; padding: 13px; border-radius: 12px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; cursor: pointer; border: none; transition: all .2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .action-btn-primary { background: var(--primary); color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,.25); }
        .action-btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); }
        .action-btn-danger  { background: #FEF2F2; color: var(--danger); border: 1px solid #FECACA; }
        .action-btn-danger:hover  { background: var(--danger); color: #fff; }
        .action-btn:disabled { opacity: .5; cursor: not-allowed; transform: none; }

        /* Existing route badge */
        .existing-badge { display: flex; align-items: center; gap: 8px; padding: 12px 14px; background: var(--success-bg); border: 1px solid #A7F3D0; border-radius: 12px; font-size: 13px; font-weight: 600; color: var(--success); }

        /* Toast */
        .toast { position: fixed; bottom: 28px; right: 28px; z-index: 9999; background: var(--surface); border-radius: 14px; padding: 14px 18px; box-shadow: 0 8px 28px rgba(0,0,0,.12); display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 600; border: 1px solid var(--border); animation: slideUp .3s ease; }
        .toast.success { border-left: 4px solid var(--success); }
        .toast.error   { border-left: 4px solid var(--danger); }
        @keyframes slideUp { from{transform:translateY(20px);opacity:0} to{transform:translateY(0);opacity:1} }
    </style>
    <link rel="stylesheet" href="/css/responsive-mobile.css">
</head>
<body>
<div class="shell">

    <!-- Sidebar -->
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

            <div class="topbar-title">🗺️ My Route</div>
            <div class="topbar-right" style="display:flex;align-items:center;gap:16px;">
                <!-- Online/Offline pill -->
                <div class="online-pill {{ $isOnline ? '' : 'offline' }}" id="topbar-pill">
                    <div class="dot {{ $isOnline ? '' : 'offline' }}" id="tp-dot"></div>
                    <span id="tp-label">{{ $isOnline ? 'Online' : 'Offline' }}</span>
                </div>
                <div style="font-size:13px;color:var(--text-muted);font-weight:600;">Draw your daily travel route</div>
            </div>
        </header>

        <div class="content">

            <!-- Map -->
            <div class="map-wrap">
                <div class="map-toolbar">
                    <button class="tb-btn tb-btn-primary" id="btn-draw" onclick="startDrawing()">✏️ Draw Route</button>
                    <button class="tb-btn tb-btn-white"   id="btn-undo"  onclick="undoLastPoint()" disabled>↩ Undo</button>
                    <button class="tb-btn tb-btn-white"   id="btn-clear" onclick="clearRoute()" disabled>🗑 Clear</button>
                    <button class="tb-btn tb-btn-success" id="btn-save"  onclick="saveRoute()" disabled>💾 Save Route</button>
                </div>

                <div class="mode-indicator">
                    <div class="mi-title">Mode</div>
                    <div class="mi-status" id="mode-status">👆 Click "Draw Route" to start</div>
                    <div class="mi-hint"   id="mode-hint">Your route will be shown to customers</div>
                </div>

                <div id="route-map"></div>
            </div>

            <!-- Panel -->
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Route Details</div>
                    <div class="panel-sub">Plan your daily delivery path</div>
                </div>

                <div class="panel-body">

                    @if($route)
                    <div class="existing-badge">
                        ✅ Active route saved
                        <span style="margin-left:auto;font-size:12px;color:var(--text-muted);">{{ $route->updated_at->format('M d, h:i A') }}</span>
                    </div>
                    @endif

                    <!-- Stats -->
                    <div class="stat-row">
                        <div class="stat-card">
                            <div class="stat-val" id="stat-points">{{ $route ? count($route->route_coordinates ?? []) : 0 }}</div>
                            <div class="stat-lbl">Waypoints</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-val" id="stat-dist">{{ $route ? number_format($route->total_distance ?? 0, 1) : '0' }} km</div>
                            <div class="stat-lbl">Total Distance</div>
                        </div>
                    </div>

                    <!-- Route name -->
                    <div class="field">
                        <label>Route Name</label>
                        <input type="text" id="route-name" placeholder="e.g. Morning Market Route" value="{{ $route->route_name ?? '' }}">
                    </div>

                    <!-- Waypoints list -->
                    <div>
                        <div class="waypoints-title">
                            <span>Waypoints</span>
                            <span style="font-size:12px;color:var(--text-muted);font-weight:500;" id="wp-count">0 points</span>
                        </div>
                        <div id="waypoints-list" style="max-height:200px;overflow-y:auto;">
                            <div style="text-align:center;padding:24px;color:var(--text-muted);font-size:13px;">
                                No waypoints yet.<br>Draw your route on the map.
                            </div>
                        </div>
                    </div>

                    <!-- Instructions -->
                    <div class="instructions">
                        <div class="inst-title">📋 How to draw your route</div>
                        <div class="inst-item"><div class="inst-num">1</div> Click "Draw Route" to start drawing mode</div>
                        <div class="inst-item"><div class="inst-num">2</div> Click points on the map along your delivery path</div>
                        <div class="inst-item"><div class="inst-num">3</div> The route follows real roads automatically</div>
                        <div class="inst-item"><div class="inst-num">4</div> Click "Save Route" when done</div>
                        <div class="inst-item"><div class="inst-num">5</div> Customers tracking you will see your route in red</div>
                    </div>

                    <!-- Save button -->
                    <button class="action-btn action-btn-primary" id="save-btn" onclick="saveRoute()" disabled>
                        💾 Save Route
                    </button>

                    @if($route)
                    <button class="action-btn action-btn-danger" onclick="deleteRoute()">
                        🗑 Delete Route
                    </button>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

<script>
const csrfToken = document.querySelector('meta[name=csrf-token]').content;

// ══ CUSTOM HTML MARKER ══
class HtmlMarker extends google.maps.OverlayView {
    constructor(o){super();this.pos=o.position;this.html=o.html;this.ax=o.anchor?o.anchor.x:13;this.ay=o.anchor?o.anchor.y:13;this.div=null;if(o.map)this.setMap(o.map);}
    onAdd(){this.div=document.createElement('div');this.div.style.position='absolute';this.div.style.cursor='pointer';this.div.innerHTML=this.html;this.getPanes().overlayMouseTarget.appendChild(this.div);}
    draw(){if(!this.div||!this.getProjection())return;const p=this.getProjection().fromLatLngToDivPixel(this.pos);if(p){this.div.style.left=(p.x-this.ax)+'px';this.div.style.top=(p.y-this.ay)+'px';}}
    onRemove(){if(this.div?.parentNode)this.div.parentNode.removeChild(this.div);this.div=null;}
    setPosition(p){this.pos=p;this.draw();}
    getPosition(){return this.pos;}
}

// ══ MAP ══
const map = new google.maps.Map(document.getElementById('route-map'), {
    center: {lat: 7.2083, lng: 79.8358},
    zoom: 13,
    mapTypeId: 'hybrid',
    zoomControl: true,
    zoomControlOptions: { position: google.maps.ControlPosition.RIGHT_BOTTOM },
    streetViewControl: false,
    mapTypeControl: false,
    fullscreenControl: false
});

const directionsService = new google.maps.DirectionsService();

// ══ STATE ══
let isDrawing     = false;
let waypoints     = [];
let routeSegments = [];
let routePolylines= [];
let waypointMarkers=[];
let vendorMarker  = null;
let totalDistance = 0;

// ══ LOAD EXISTING ROUTE ══
@if($route && $route->route_coordinates && count($route->route_coordinates) > 0)
(function() {
    const coords = {!! json_encode($route->route_coordinates) !!};
    if (coords && coords.length > 0) {
        const path = coords.map(c => ({lat: parseFloat(c.lat), lng: parseFloat(c.lng)}));
        const existingLine = new google.maps.Polyline({
            path: path,
            strokeColor: '#EF4444',
            strokeWeight: 4,
            strokeOpacity: 0.8,
            map: map
        });

        const bounds = new google.maps.LatLngBounds();
        coords.forEach((c, i) => {
            const lat = parseFloat(c.lat), lng = parseFloat(c.lng);
            addWaypointMarker(lat, lng, i+1);
            waypoints.push([lat, lng]);
            bounds.extend({lat, lng});
        });
        map.fitBounds(bounds, {top:40,bottom:40,left:40,right:40});

        routePolylines.push(existingLine);
        updateStats();
        document.getElementById('btn-clear').disabled = false;
        document.getElementById('btn-save').disabled  = false;
        document.getElementById('save-btn').disabled  = false;
    }
})();
@endif

// ══ VENDOR GPS ══
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(pos => {
        const lat = pos.coords.latitude;
        const lng = pos.coords.longitude;
        const vPos = new google.maps.LatLng(lat, lng);
        const html = `<div style="width:40px;height:40px;border-radius:50%;background:#6366F1;display:grid;place-items:center;font-size:18px;border:3px solid #fff;box-shadow:0 3px 12px rgba(99,102,241,.4);">🚐</div>`;
        vendorMarker = new HtmlMarker({position: vPos, html: html, anchor:{x:20,y:20}, map: map});
        if (waypoints.length === 0) { map.setCenter(vPos); map.setZoom(14); }
    }, ()=>{}, {enableHighAccuracy:true});
}

// ══ DRAWING MODE ══
function startDrawing() {
    isDrawing = true;
    map.setOptions({draggableCursor: 'crosshair'});
    document.getElementById('btn-draw').textContent = '✏️ Drawing... (click to add)';
    document.getElementById('btn-draw').style.background = '#10B981';
    document.getElementById('mode-status').textContent = '✏️ Drawing mode — click on map';
    document.getElementById('mode-hint').textContent   = 'Click along your delivery path';
    document.getElementById('btn-undo').disabled  = false;
    document.getElementById('btn-clear').disabled = false;
}

// Double-click to stop drawing
map.addListener('dblclick', function(e) {
    if (isDrawing) { stopDrawing(); }
});

function stopDrawing() {
    isDrawing = false;
    map.setOptions({draggableCursor: null});
    document.getElementById('btn-draw').textContent = '✏️ Draw Route';
    document.getElementById('btn-draw').style.background = '';
    document.getElementById('mode-status').textContent = '✅ Drawing stopped';
    document.getElementById('mode-hint').textContent   = 'Click Save Route to save';
}

// ══ MAP CLICK — add waypoint ══
map.addListener('click', async function(e) {
    if (!isDrawing) return;

    const lat = e.latLng.lat();
    const lng = e.latLng.lng();

    waypoints.push([lat, lng]);
    addWaypointMarker(lat, lng, waypoints.length);

    if (waypoints.length >= 2) {
        const prev = waypoints[waypoints.length-2];
        const curr = waypoints[waypoints.length-1];
        await drawRoadSegment(prev[0], prev[1], curr[0], curr[1]);
    }

    updateStats();
    document.getElementById('btn-save').disabled = false;
    document.getElementById('save-btn').disabled = false;
});

// ══ ADD WAYPOINT MARKER ══
function addWaypointMarker(lat, lng, num) {
    const html = `<div style="width:26px;height:26px;border-radius:50%;background:#EF4444;color:#fff;display:grid;place-items:center;font-size:11px;font-weight:700;border:2px solid #fff;box-shadow:0 2px 8px rgba(239,68,68,.4);">${num}</div>`;
    const m = new HtmlMarker({position: new google.maps.LatLng(lat, lng), html: html, anchor:{x:13,y:13}, map: map});
    waypointMarkers.push(m);
}

// ══ DRAW ROAD SEGMENT via Google Directions ══
async function drawRoadSegment(lat1, lng1, lat2, lng2) {
    try {
        const request = {
            origin: new google.maps.LatLng(lat1, lng1),
            destination: new google.maps.LatLng(lat2, lng2),
            travelMode: google.maps.TravelMode.DRIVING
        };

        return new Promise((resolve) => {
            directionsService.route(request, function(result, status) {
                if (status === 'OK' && result.routes[0]) {
                    const leg = result.routes[0].legs[0];
                    const path = result.routes[0].overview_path.map(p => ({lat: p.lat(), lng: p.lng()}));
                    const dist = leg.distance.value / 1000;

                    totalDistance += dist;

                    const poly = new google.maps.Polyline({
                        path: path,
                        strokeColor: '#EF4444',
                        strokeWeight: 4,
                        strokeOpacity: 0.85,
                        map: map
                    });

                    routePolylines.push(poly);
                    routeSegments.push({ coords: path, dist });
                } else {
                    // Fallback straight line
                    const poly = new google.maps.Polyline({
                        path: [{lat:lat1,lng:lng1},{lat:lat2,lng:lng2}],
                        strokeColor: '#EF4444',
                        strokeWeight: 3,
                        strokeOpacity: 0.5,
                        strokeDashArray: [8, 6],
                        map: map
                    });
                    routePolylines.push(poly);
                    routeSegments.push({ coords: [{lat:lat1,lng:lng1},{lat:lat2,lng:lng2}], dist: 0 });
                }
                resolve();
            });
        });
    } catch(e) {
        const poly = new google.maps.Polyline({
            path: [{lat:lat1,lng:lng1},{lat:lat2,lng:lng2}],
            strokeColor: '#EF4444', strokeWeight: 3, strokeOpacity: 0.5,
            map: map
        });
        routePolylines.push(poly);
        routeSegments.push({ coords: [{lat:lat1,lng:lng1},{lat:lat2,lng:lng2}], dist: 0 });
    }
}

// ══ UNDO LAST POINT ══
function undoLastPoint() {
    if (waypoints.length === 0) return;
    waypoints.pop();

    const lastMarker = waypointMarkers.pop();
    if (lastMarker) lastMarker.setMap(null);

    const lastPoly = routePolylines.pop();
    if (lastPoly) lastPoly.setMap(null);

    const lastSeg = routeSegments.pop();
    if (lastSeg) totalDistance -= lastSeg.dist;

    updateStats();
    if (waypoints.length === 0) {
        document.getElementById('btn-save').disabled = true;
        document.getElementById('save-btn').disabled = true;
        document.getElementById('btn-undo').disabled = true;
    }
}

// ══ CLEAR ROUTE ══
function clearRoute() {
    if (!confirm('Clear the entire route?')) return;
    waypoints = [];
    routeSegments  = [];
    totalDistance  = 0;

    routePolylines.forEach(p => p.setMap(null));
    routePolylines = [];

    waypointMarkers.forEach(m => m.setMap(null));
    waypointMarkers = [];

    stopDrawing();
    updateStats();
    document.getElementById('btn-save').disabled = true;
    document.getElementById('save-btn').disabled = true;
    document.getElementById('btn-undo').disabled = true;
    document.getElementById('btn-clear').disabled= true;
    document.getElementById('mode-status').textContent = '👆 Click "Draw Route" to start';
}

// ══ UPDATE STATS + WAYPOINTS LIST ══
function updateStats() {
    const count = waypoints.length;
    const dist  = totalDistance.toFixed(1);

    document.getElementById('stat-points').textContent = count;
    document.getElementById('stat-dist').textContent   = dist + ' km';
    document.getElementById('wp-count').textContent    = count + ' points';

    const list = document.getElementById('waypoints-list');
    if (count === 0) {
        list.innerHTML = '<div style="text-align:center;padding:24px;color:var(--text-muted);font-size:13px;">No waypoints yet.<br>Draw your route on the map.</div>';
        return;
    }
    list.innerHTML = waypoints.map((wp, i) => `
        <div class="waypoint-item">
            <div class="wp-num">${i+1}</div>
            <div class="wp-coords">${wp[0].toFixed(4)}, ${wp[1].toFixed(4)}</div>
            <button class="wp-remove" onclick="removeWaypoint(${i})" title="Remove">×</button>
        </div>
    `).join('');
}

// ══ REMOVE SPECIFIC WAYPOINT ══
async function removeWaypoint(idx) {
    waypoints.splice(idx, 1);
    waypointMarkers.forEach(m => m.setMap(null));
    routePolylines.forEach(p => p.setMap(null));
    waypointMarkers = [];
    routePolylines  = [];
    routeSegments   = [];
    totalDistance   = 0;

    waypoints.forEach((wp, i) => addWaypointMarker(wp[0], wp[1], i+1));

    for (let i = 0; i < waypoints.length-1; i++) {
        await drawRoadSegment(waypoints[i][0], waypoints[i][1], waypoints[i+1][0], waypoints[i+1][1]);
    }
    updateStats();
}

// ══ SAVE ROUTE ══
async function saveRoute() {
    if (waypoints.length < 2) {
        showToast('Add at least 2 waypoints first!', 'error');
        return;
    }

    const allCoords = [];
    routeSegments.forEach(seg => {
        seg.coords.forEach(c => allCoords.push({ lat: c.lat, lng: c.lng }));
    });

    const routeName = document.getElementById('route-name').value || 'My Route';

    try {
       const res = await fetch('/vendor/route/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                route_coordinates: JSON.stringify(allCoords),
                total_distance:    totalDistance.toFixed(2),
                route_name:        routeName,
            })
        });
        const data = await res.json();
        if (data.success) {
            showToast('✅ Route saved! Customers can now see your route.', 'success');
            stopDrawing();
        } else {
            showToast('Failed to save route', 'error');
        }
    } catch(e) {
        showToast('Connection error', 'error');
    }
}

// ══ DELETE ROUTE ══
async function deleteRoute() {
    if (!confirm('Delete your saved route? Customers will no longer see it.')) return;
    try {
        const res  = await fetch('/vendor/route', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (data.success) {
            clearRoute();
            showToast('Route deleted', 'success');
            setTimeout(() => location.reload(), 1500);
        }
    } catch(e) {
        showToast('Error deleting route', 'error');
    }
}

// ══ TOAST ══
function showToast(msg, type='success') {
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<span>${msg}</span>`;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 4000);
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
                        await fetch('/vendor/location/update', {
                            method: 'POST',
                            headers: { 
                                'Content-Type': 'application/json', 
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 
                                'Accept': 'application/json' 
                            },
                            body: JSON.stringify({ lat: pos.coords.latitude, lng: pos.coords.longitude })
                        });
                    } catch (e) {
                        console.log('GPS update error:', e);
                    }
                }
            },
            err => console.warn('GPS watch error:', err),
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
        }
    }

    if (isOnline) {
        startGpsTracking();
    }

    document.getElementById('st-btn').addEventListener('click', toggleOnline);
})();

// Double-click to stop drawing
map.on('dblclick', function(e) {
    if (isDrawing) { stopDrawing(); e.originalEvent.preventDefault(); }
});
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
