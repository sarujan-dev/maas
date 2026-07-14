<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Orders — MaaS Vendor</title>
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

        /* Sidebar */
        .sidebar { width: 260px; flex-shrink: 0; background: var(--surface); border-right: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; }
        .s-logo { display: flex; align-items: center; gap: 12px; padding: 24px 28px; flex-shrink: 0; }
        .s-logo-icon { width: 40px; height: 40px; border-radius: 12px; background: var(--primary); display: grid; place-items: center; font-size: 20px; color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
        .s-logo-name { font-weight: 800; font-size: 20px; letter-spacing: -0.5px; }
        .s-logo-sub { font-size: 12px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }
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
        .topbar { height: 72px; flex-shrink: 0; background: var(--surface); border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; }
        .topbar-title { font-size: 20px; font-weight: 800; }
        .topbar-right { display: flex; align-items: center; gap: 16px; }

        .online-pill { display: flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 999px; border: 1px solid #A7F3D0; background: var(--success-bg); font-size: 13px; font-weight: 600; color: var(--success); transition: all .3s; }
        .online-pill.offline { border-color: var(--border); background: var(--bg); color: var(--text-muted); }
        .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; }
        .dot.offline { background: var(--text-muted); animation: none; }
        @keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(16,185,129,.4)} 70%{box-shadow:0 0 0 6px rgba(16,185,129,0)} 100%{box-shadow:0 0 0 0 rgba(16,185,129,0)} }

        /* Stats */
        .stats-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 24px; }
        .stat-box { background: var(--surface); border-radius: 16px; padding: 18px 20px; border: 1px solid var(--border); box-shadow: 0 2px 8px rgba(0,0,0,.02); display: flex; align-items: center; gap: 14px; }
        .stat-icon { width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; font-size: 20px; flex-shrink: 0; }
        .stat-val { font-size: 22px; font-weight: 800; line-height: 1; margin-bottom: 3px; }
        .stat-lbl { font-size: 12px; color: var(--text-muted); font-weight: 500; }

        /* Tabs */
        .tabs { display: flex; gap: 8px; margin-bottom: 20px; }
        .tab { padding: 8px 18px; border-radius: 999px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1.5px solid var(--border); background: var(--surface); transition: all .2s; }
        .tab:hover { border-color: var(--primary); color: var(--primary); }
        .tab.active { background: var(--primary); color: #fff; border-color: var(--primary); }

        /* Page */
        .page { flex: 1; overflow-y: auto; padding: 28px 32px; }

        /* Order card */
        .order-card {
            background: var(--surface); border-radius: 18px; border: 1px solid var(--border);
            margin-bottom: 16px; overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,.03); transition: all .2s;
        }
        .order-card:hover { box-shadow: 0 6px 20px rgba(99,102,241,.07); border-color: rgba(99,102,241,.2); }
        .order-card.pending-card { border-color: rgba(245,158,11,.4); background: linear-gradient(to right, #FFFBEB, #fff); }

        /* Card header */
        .oc-header { display: flex; align-items: center; gap: 16px; padding: 20px 24px; border-bottom: 1px solid var(--border); }
        .oc-icon { width: 48px; height: 48px; border-radius: 14px; background: rgba(99,102,241,.08); display: grid; place-items: center; font-size: 22px; flex-shrink: 0; }
        .oc-num { font-weight: 800; font-size: 16px; margin-bottom: 2px; }
        .oc-meta { font-size: 12.5px; color: var(--text-muted); }
        .badge { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
        .badge::before { content:''; width:6px; height:6px; border-radius:50%; background:currentColor; }
        .badge.pending    { background: var(--warning-bg); color: var(--warning); }
        .badge.accepted   { background: var(--info-bg); color: var(--info); }
        .badge.on_the_way { background: var(--purple-bg); color: var(--purple); }
        .badge.delivered  { background: var(--success-bg); color: var(--success); }
        .badge.cancelled  { background: #FEF2F2; color: var(--danger); }

        /* Card body — 2 columns */
        .oc-body { display: grid; grid-template-columns: 1fr 1fr; gap: 0; }
        .oc-left  { padding: 20px 24px; border-right: 1px solid var(--border); }
        .oc-right { padding: 20px 24px; }

        /* Info rows */
        .info-label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 4px; }
        .info-value { font-size: 13.5px; font-weight: 600; color: var(--text-main); margin-bottom: 14px; display: flex; align-items: center; gap: 6px; }
        .info-value:last-child { margin-bottom: 0; }

        /* Distance pill */
        .dist-pill { display: inline-flex; align-items: center; gap: 6px; background: var(--success-bg); color: var(--success); border-radius: 999px; padding: 4px 12px; font-size: 12px; font-weight: 700; border: 1px solid #A7F3D0; }
        .dist-pill.calculating { background: var(--warning-bg); color: var(--warning); border-color: #FDE68A; }

        /* Mini map */
        .mini-map { height: 160px; border-radius: 12px; overflow: hidden; border: 1px solid var(--border); margin-bottom: 14px; }

        /* Items list */
        .items-box { background: var(--bg); border-radius: 10px; padding: 12px 14px; margin-bottom: 14px; }
        .item-row { display: flex; justify-content: space-between; font-size: 13px; padding: 5px 0; border-bottom: 1px solid var(--border); }
        .item-row:last-child { border-bottom: none; }
        .item-total { display: flex; justify-content: space-between; font-size: 15px; font-weight: 800; padding-top: 10px; margin-top: 6px; border-top: 1.5px solid var(--border); }
        .item-total span:last-child { color: var(--primary); }

        /* Actions */
        .oc-actions { padding: 16px 24px; border-top: 1px solid var(--border); background: var(--bg); display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .btn { padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; font-family: 'Plus Jakarta Sans', sans-serif; transition: all .2s; display: inline-flex; align-items: center; gap: 6px; }
        .btn:hover { opacity: .9; transform: translateY(-1px); }
        .btn-accept  { background: var(--success-bg); color: var(--success); border: 1.5px solid #A7F3D0; }
        .btn-onway   { background: var(--purple-bg); color: var(--purple); border: 1.5px solid #DDD6FE; }
        .btn-reject  { background: #FEF2F2; color: var(--danger); border: 1.5px solid #FECACA; }
        .btn-primary { background: var(--primary); color: #fff; }
        .otp-form { display: flex; gap: 8px; align-items: center; flex: 1; }
        .otp-input { flex: 1; padding: 9px 12px; border: 1.5px solid var(--border); border-radius: 10px; font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: 3px; text-align: center; outline: none; max-width: 180px; }
        .otp-input:focus { border-color: var(--primary); }
        .otp-hint { background: var(--info-bg); color: var(--info); border: 1px solid #BFDBFE; border-radius: 8px; padding: 8px 12px; font-size: 12px; font-weight: 600; }

        /* Flash */
        .flash { border-radius: 12px; padding: 12px 16px; margin-bottom: 16px; font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .flash.success { background: var(--success-bg); color: var(--success); border: 1px solid #A7F3D0; }
        .flash.error   { background: #FEF2F2; color: var(--danger); border: 1px solid #FECACA; }

        .empty { text-align: center; padding: 60px 20px; background: var(--surface); border-radius: 20px; border: 1px dashed var(--text-muted); color: var(--text-muted); }
        .empty .ei { font-size: 48px; margin-bottom: 14px; }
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

    <div class="main">
        <header class="topbar">
        <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>

            <div class="topbar-title">📋 Orders</div>
            <div class="topbar-right" style="display:flex;align-items:center;gap:16px;">
                <!-- Online/Offline pill -->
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

            @if(session('success'))
            <div class="flash success">✅ {{ session('success') }}</div>
            @endif
            @if($errors->any())
            <div class="flash error">⚠️ {{ $errors->first() }}</div>
            @endif

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-icon" style="background:var(--warning-bg);">⏳</div>
                    <div><div class="stat-val" style="color:var(--warning);">{{ $pendingCount }}</div><div class="stat-lbl">Pending</div></div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon" style="background:var(--info-bg);">✅</div>
                    <div><div class="stat-val" style="color:var(--info);">{{ $acceptedCount }}</div><div class="stat-lbl">Accepted</div></div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon" style="background:var(--success-bg);">🎉</div>
                    <div><div class="stat-val" style="color:var(--success);">{{ $deliveredCount }}</div><div class="stat-lbl">Delivered</div></div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon" style="background:var(--purple-bg);">💰</div>
                    <div>
                        <div class="stat-val" style="color:var(--purple);font-size:16px;">Rs {{ number_format($orders->where('status','delivered')->sum('total_amount'),0) }}</div>
                        <div class="stat-lbl">Total Earned</div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="tabs">
                <div class="tab active" onclick="filterOrders('all',this)">All ({{ $orders->count() }})</div>
                <div class="tab" onclick="filterOrders('pending',this)">⏳ Pending ({{ $pendingCount }})</div>
                <div class="tab" onclick="filterOrders('accepted',this)">✅ Accepted ({{ $acceptedCount }})</div>
                <div class="tab" onclick="filterOrders('on_the_way',this)">🚐 On the Way</div>
                <div class="tab" onclick="filterOrders('delivered',this)">🎉 Delivered ({{ $deliveredCount }})</div>
            </div>

            <!-- Orders -->
            @forelse($orders as $order)
            <div class="order-card {{ $order->status === 'pending' ? 'pending-card' : '' }}" data-status="{{ $order->status }}">

                <!-- Card Header -->
                <div class="oc-header">
                    <div class="oc-icon">{{ $order->vendor->category->emoji ?? '🛍️' }}</div>
                    <div style="flex:1;">
                        <div class="oc-num">#{{ $order->order_number }}</div>
                        <div class="oc-meta">
                            👤 {{ $order->user->name }}
                            @if($order->contact_number)
                                · 📞 {{ $order->contact_number }}
                            @endif
                            · {{ $order->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <span class="badge {{ $order->status }}">
                        {{ ucwords(str_replace('_',' ',$order->status)) }}
                    </span>
                </div>

                <!-- Card Body -->
                <div class="oc-body">

                    <!-- LEFT — Customer location info -->
                    <div class="oc-left">
                        <div class="info-label">Customer Details</div>

                        <div class="info-value">
                            👤 {{ $order->user->name }}
                        </div>

                        @if($order->contact_number)
                        <div class="info-value">
                            📞 <a href="tel:{{ $order->contact_number }}" style="color:var(--info);text-decoration:none;font-weight:700;">{{ $order->contact_number }}</a>
                        </div>
                        @endif

                        @if($order->delivery_address)
                        <div class="info-label">Delivery Address</div>
                        <div class="info-value" style="font-size:13px;line-height:1.5;">
                            📍 {{ $order->delivery_address }}
                        </div>
                        @endif

                        @if($order->notes)
                        <div class="info-label">Notes</div>
                        <div class="info-value" style="background:var(--warning-bg);padding:8px 12px;border-radius:8px;font-size:12.5px;color:var(--warning);border:1px solid #FDE68A;">
                            📝 {{ $order->notes }}
                        </div>
                        @endif

                        <!-- Distance from vendor -->
                        @if($order->delivery_lat && $order->delivery_lng)
                        <div class="info-label" style="margin-top:14px;">Distance from You</div>
                        <div class="dist-pill calculating" id="dist-{{ $order->id }}">
                            📡 Calculating...
                        </div>

                        <!-- Mini Map -->
                        <div class="mini-map" id="map-{{ $order->id }}" style="margin-top:12px;"></div>

                        <script>
                        (function() {
                            const orderId   = {{ $order->id }};
                            const custLat   = {{ $order->delivery_lat }};
                            const custLng   = {{ $order->delivery_lng }};

                            // Init mini map after DOM ready
                            setTimeout(function() {
                                try {
                                    const mapEl = document.getElementById('map-' + orderId);
                                    if (!mapEl) return;

                                    const miniMap = new google.maps.Map(mapEl, {
                                        center: {lat: custLat, lng: custLng},
                                        zoom: 15,
                                        mapTypeId: 'hybrid',
                                        zoomControl: false,
                                        streetViewControl: false,
                                        mapTypeControl: false,
                                        fullscreenControl: false,
                                        gestureHandling: 'none'
                                    });

                                    // Custom HTML Overlay for markers
                                    class SimpleHtmlMarker extends google.maps.OverlayView {
                                        constructor(pos, html, map) {
                                            super();
                                            this.pos = pos;
                                            this.html = html;
                                            this.div = null;
                                            this.setMap(map);
                                        }
                                        onAdd() {
                                            this.div = document.createElement('div');
                                            this.div.style.position = 'absolute';
                                            this.div.innerHTML = this.html;
                                            this.getPanes().overlayMouseTarget.appendChild(this.div);
                                        }
                                        draw() {
                                            if (!this.div || !this.getProjection()) return;
                                            const p = this.getProjection().fromLatLngToDivPixel(this.pos);
                                            if (p) {
                                                this.div.style.left = (p.x - 16) + 'px';
                                                this.div.style.top = (p.y - 16) + 'px';
                                            }
                                        }
                                        onRemove() {
                                            if (this.div && this.div.parentNode) {
                                                this.div.parentNode.removeChild(this.div);
                                            }
                                            this.div = null;
                                        }
                                    }

                                    // Customer marker
                                    const custHtml = '<div style="width:32px;height:32px;border-radius:50%;background:#10B981;display:grid;place-items:center;font-size:16px;border:3px solid #fff;box-shadow:0 2px 8px rgba(16,185,129,.4);">🏠</div>';
                                    new SimpleHtmlMarker(new google.maps.LatLng(custLat, custLng), custHtml, miniMap);

                                    // Get vendor location and draw route
                                    fetch('/api/vendor/{{ auth()->user()->vendor->id }}/location')
                                        .then(r => r.json())
                                        .then(function(data) {
                                            if (!data.lat) return;
                                            const vLat = parseFloat(data.lat);
                                            const vLng = parseFloat(data.lng);

                                            // Vendor marker
                                            const vendorHtml = '<div style="width:32px;height:32px;border-radius:50%;background:#6366F1;display:grid;place-items:center;font-size:16px;border:3px solid #fff;box-shadow:0 2px 8px rgba(99,102,241,.4);">🚐</div>';
                                            new SimpleHtmlMarker(new google.maps.LatLng(vLat, vLng), vendorHtml, miniMap);

                                            // Fit map bounds to both markers
                                            const bounds = new google.maps.LatLngBounds();
                                            bounds.extend({lat: custLat, lng: custLng});
                                            bounds.extend({lat: vLat, lng: vLng});
                                            miniMap.fitBounds(bounds, 20);

                                            // Draw route
                                            const directionsService = new google.maps.DirectionsService();
                                            directionsService.route({
                                                origin: {lat: vLat, lng: vLng},
                                                destination: {lat: custLat, lng: custLng},
                                                travelMode: google.maps.TravelMode.DRIVING
                                            }, function(response, status) {
                                                if (status === 'OK') {
                                                    new google.maps.DirectionsRenderer({
                                                        map: miniMap,
                                                        directions: response,
                                                        suppressMarkers: true,
                                                        polylineOptions: {
                                                            strokeColor: '#6366F1',
                                                            strokeWeight: 4,
                                                            strokeOpacity: 0.8
                                                        }
                                                    });

                                                    const leg = response.routes[0].legs[0];
                                                    const distance = (leg.distance.value / 1000).toFixed(1);
                                                    const duration = Math.max(1, Math.round(leg.duration.value / 60));

                                                    const distEl = document.getElementById('dist-' + orderId);
                                                    if (distEl) {
                                                        distEl.className = 'dist-pill';
                                                        distEl.innerHTML = `🛣️ ${distance} km by road · ~${duration} min`;
                                                    }
                                                } else {
                                                    // Fallback straight line
                                                    new google.maps.Polyline({
                                                        path: [{lat: vLat, lng: vLng}, {lat: custLat, lng: custLng}],
                                                        strokeColor: '#6366F1',
                                                        strokeWeight: 3,
                                                        strokeOpacity: 0.5,
                                                        map: miniMap
                                                    });
                                                }
                                            });

                                        })
                                        .catch(function() {
                                            // If no vendor location, just show customer
                                            miniMap.setCenter({lat: custLat, lng: custLng});
                                            const distEl = document.getElementById('dist-' + orderId);
                                            if (distEl) {
                                                distEl.className = 'dist-pill calculating';
                                                distEl.innerHTML = '📍 Go online to see distance';
                                            }
                                        });
                                } catch(e) {
                                    console.log('Map init error:', e);
                                }
                            }, 300);
                        })();
                        </script>

                        @else
                        <div style="margin-top:14px;background:var(--bg);border:1px solid var(--border);border-radius:10px;padding:12px;font-size:12.5px;color:var(--text-muted);text-align:center;">
                            📍 Customer location not shared
                        </div>
                        @endif
                    </div>

                    <!-- RIGHT — Order items -->
                    <div class="oc-right">
                        <div class="info-label">Order Items</div>
                        <div class="items-box">
                            @foreach($order->items as $item)
                            <div class="item-row">
                                <span>{{ $item->product->name }} <span style="color:var(--text-muted);">× {{ $item->quantity }}</span></span>
                                <span style="font-weight:700;">Rs {{ number_format($item->subtotal, 0) }}</span>
                            </div>
                            @endforeach
                            <div class="item-total">
                                <span>Total</span>
                                <span>Rs {{ number_format($order->total_amount, 0) }}</span>
                            </div>
                        </div>

                        <div class="info-label">Order Info</div>
                        <div style="display:flex;flex-direction:column;gap:8px;">
                            <div style="display:flex;justify-content:space-between;font-size:13px;">
                                <span style="color:var(--text-muted);">Placed</span>
                                <span style="font-weight:600;">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;font-size:13px;">
                                <span style="color:var(--text-muted);">Status</span>
                                <span class="badge {{ $order->status }}">{{ ucwords(str_replace('_',' ',$order->status)) }}</span>
                            </div>
                            @if($order->delivery_lat && $order->delivery_lng)
                            <div style="display:flex;justify-content:space-between;font-size:13px;">
                                <span style="color:var(--text-muted);">GPS</span>
                                <span style="font-weight:600;color:var(--success);">✅ Location shared</span>
                            </div>
                            @endif
                        </div>

                        @if($order->status === 'on_the_way')
                        <div style="margin-top:16px;background:var(--info-bg);border:1px solid #BFDBFE;border-radius:10px;padding:12px;">
                            <div style="font-size:12px;font-weight:700;color:var(--info);margin-bottom:8px;">🔑 Ask customer for 6-digit delivery code</div>
                            <form method="POST" action="{{ route('vendor.orders.verify-otp', $order->id) }}" style="display:flex;gap:8px;">
                                @csrf
                                <input type="text" name="otp" maxlength="6" placeholder="Enter code" class="otp-input">
                                <button type="submit" class="btn btn-primary">✓ Confirm</button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="oc-actions">
                    @if($order->status === 'pending')
                        <form method="POST" action="{{ route('vendor.orders.accept', $order->id) }}">
                            @csrf
                            <button class="btn btn-accept">✓ Accept Order</button>
                        </form>
                        <form method="POST" action="{{ route('vendor.orders.reject', $order->id) }}">
                            @csrf
                            <button class="btn btn-reject">✕ Reject</button>
                        </form>
                        @if($order->delivery_lat)
                        <span style="font-size:12.5px;color:var(--success);font-weight:600;margin-left:auto;">
                            ✅ Customer location available — check map above before accepting
                        </span>
                        @endif

                    @elseif($order->status === 'accepted')
                        <form method="POST" action="{{ route('vendor.orders.ontheway', $order->id) }}">
                            @csrf
                            <button class="btn btn-onway">🚐 Mark On the Way</button>
                        </form>

                    @elseif($order->status === 'on_the_way')
                        <span style="font-size:12.5px;color:var(--purple);font-weight:600;">🚐 Currently delivering — enter OTP above to confirm</span>

                    @elseif($order->status === 'delivered')
                        <span style="font-size:13px;color:var(--success);font-weight:700;">🎉 Delivered on {{ $order->updated_at->format('d M Y h:i A') }}</span>

                    @elseif($order->status === 'cancelled')
                        <span style="font-size:13px;color:var(--danger);font-weight:600;">❌ Order was cancelled</span>
                    @endif
                    @if($order->status !== 'pending')
                    <a href="{{ route('vendor.chat.history', ['order_id' => $order->id]) }}"
                       style="display:inline-flex;align-items:center;gap:6px;padding:10px 16px;border-radius:10px;background:#ECFDF5;color:#10B981;border:1.5px solid rgba(16,185,129,.2);font-size:13px;font-weight:700;text-decoration:none;transition:all .2s;">
                        💬 Chat
                        @php
                            $unread = \App\Models\Message::where('order_id',$order->id)->where('receiver_id',auth()->id())->where('is_read',false)->count();
                        @endphp
                        @if($unread > 0)
                        <span style="background:#EF4444;color:#fff;border-radius:999px;font-size:10px;font-weight:700;padding:2px 7px;">{{ $unread }}</span>
                        @endif
                    </a>
                    @endif

                </div>

            </div>
            @empty
            <div class="empty">
                <div class="ei">📋</div>
                <div style="font-weight:700;font-size:16px;color:var(--text-main);margin-bottom:6px;">No orders yet</div>
                <div style="font-size:13px;">Go online and customers will start ordering!</div>
            </div>
            @endforelse

        </div>
    </div>
</div>

<script>
// ── Filter tabs ──
function filterOrders(status, tab) {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    document.querySelectorAll('.order-card').forEach(card => {
        card.style.display = (status === 'all' || card.dataset.status === status) ? 'block' : 'none';
    });
}

// ── Auto refresh every 1 second ──
setInterval(() => {
    // Refresh distance for each order that has a location
    document.querySelectorAll('[id^="dist-"]').forEach(el => {
        const orderId = el.id.replace('dist-', '');
        // Already handled by the inline scripts
    });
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
