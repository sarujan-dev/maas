<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Find Vendors — MaaS</title>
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
        }
        html, body { height: 100%; font-family: 'Inter', sans-serif; color: var(--text-1); overflow: hidden; }

        .shell { display: flex; height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            width: 240px; flex-shrink: 0;
            background: var(--surface); border-right: 1px solid var(--border);
            display: flex; flex-direction: column; overflow-y: auto;
        }
        .s-logo { display: flex; align-items: center; gap: 10px; padding: 20px 20px 16px; border-bottom: 1px solid var(--border); }
        .s-logo-icon { width: 38px; height: 38px; border-radius: 10px; background: var(--blue); display: grid; place-items: center; font-size: 18px; flex-shrink: 0; }
        .s-logo-name { font-weight: 800; font-size: 16px; }
        .s-logo-sub  { font-size: 10px; color: var(--text-3); }

        .s-user { display: flex; align-items: center; gap: 10px; padding: 14px 20px; border-bottom: 1px solid var(--border); background: var(--bg); }
        .s-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--blue-light); color: var(--blue); display: grid; place-items: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }
        .s-user-name { font-weight: 600; font-size: 13.5px; }
        .s-user-role { font-size: 11px; color: var(--text-3); }

        .s-nav { padding: 12px; flex: 1; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 10px; color: var(--text-2); font-size: 13.5px; font-weight: 500; text-decoration: none; transition: all .15s; margin-bottom: 2px; }
        .nav-item:hover  { background: var(--bg); color: var(--text-1); }
        .nav-item.active { background: var(--blue-light); color: var(--blue); font-weight: 600; }
        .nav-icon { font-size: 16px; width: 20px; text-align: center; }

        .s-promo { margin: 8px 12px 12px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); border-radius: 14px; padding: 16px; border: 1px solid #C7D2FE; }
        .s-promo h4 { font-size: 13px; font-weight: 700; color: var(--blue); margin-bottom: 4px; }
        .s-promo p  { font-size: 11.5px; color: var(--text-2); line-height: 1.5; }

        .s-logout { padding: 12px; border-top: 1px solid var(--border); }
        .logout-btn { width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 9px; border-radius: 10px; background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 600; cursor: pointer; }
        .logout-btn:hover { background: #FEE2E2; }

        /* ── Main ── */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; min-width: 0; }

        /* Topbar */
        .topbar { height: 60px; flex-shrink: 0; background: var(--surface); border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 12px; padding: 0 20px; }
        .topbar-greet { flex: 1; }
        .topbar-greet .g-sub  { font-size: 12px; color: var(--text-3); }
        .topbar-greet .g-name { font-size: 15px; font-weight: 800; }

        .search-box { display: flex; align-items: center; gap: 8px; background: var(--bg); border: 1.5px solid var(--border); border-radius: 999px; padding: 7px 14px; width: 220px; transition: all .2s; }
        .search-box:focus-within { border-color: var(--blue); background: var(--surface); }
        .search-box input { border: none; outline: none; background: transparent; font-family: 'Inter', sans-serif; font-size: 13px; color: var(--text-1); flex: 1; width: 100%; }
        .search-box input::placeholder { color: var(--text-3); }

        .loc-pill { display: flex; align-items: center; gap: 6px; background: var(--bg); border: 1.5px solid var(--border); border-radius: 999px; padding: 7px 12px; font-size: 12.5px; font-weight: 500; cursor: pointer; white-space: nowrap; }

        /* Bell */
        .bell-btn { position: relative; width: 38px; height: 38px; border-radius: 50%; background: var(--bg); border: 1.5px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 17px; cursor: pointer; flex-shrink: 0; transition: background .15s; }
        .bell-btn:hover { background: var(--blue-light); border-color: var(--blue); }
        .bell-count { display: none; position: absolute; top: -3px; right: -3px; width: 17px; height: 17px; border-radius: 50%; background: #EF4444; color: #fff; font-size: 9px; font-weight: 700; align-items: center; justify-content: center; border: 2px solid var(--surface); }
        .bell-count.show { display: flex; }

        /* Content */
        .content { flex: 1; display: grid; grid-template-columns: 1fr 300px; overflow: hidden; }

        /* Map */
        .map-wrap { position: relative; overflow: hidden; }
        #map { height: 100%; width: 100%; }

        .map-filters { position: absolute; top: 14px; left: 14px; right: 14px; z-index: 500; display: flex; gap: 8px; flex-wrap: wrap; }
        .fchip { background: var(--surface); border: 1.5px solid var(--border); border-radius: 999px; padding: 6px 14px; font-size: 12px; font-weight: 500; cursor: pointer; transition: all .15s; font-family: 'Inter', sans-serif; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .fchip:hover, .fchip.active { background: var(--blue); border-color: var(--blue); color: #fff; font-weight: 600; }

        /* Vendor panel */
        .vendor-panel { background: var(--surface); border-left: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; }
        .vp-head { padding: 14px 16px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; flex-shrink: 0; }
        .vp-head h3 { font-weight: 700; font-size: 14px; }
        .vp-count { background: var(--blue-light); color: var(--blue); border-radius: 999px; padding: 3px 10px; font-size: 11.5px; font-weight: 600; }

        .vp-list { flex: 1; overflow-y: auto; padding: 10px; display: flex; flex-direction: column; gap: 8px; }

        .vendor-card { border: 1.5px solid var(--border); border-radius: 12px; padding: 12px; cursor: pointer; transition: all .2s; background: var(--surface); }
        .vendor-card:hover { border-color: var(--blue); box-shadow: 0 4px 12px rgba(37,99,235,.1); }

        .vc-top { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
        .vc-icon { width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; font-size: 18px; flex-shrink: 0; }
        .vc-name { font-weight: 700; font-size: 13px; }
        .vc-type { font-size: 11px; color: var(--text-3); margin-top: 1px; }

        .online-badge { margin-left: auto; display: flex; align-items: center; gap: 4px; background: #F0FDF4; color: #15803D; border-radius: 999px; padding: 3px 8px; font-size: 10.5px; font-weight: 600; border: 1px solid #BBF7D0; white-space: nowrap; }
        .online-dot { width: 5px; height: 5px; border-radius: 50%; background: #22C55E; animation: blink 1.5s infinite; }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }

        .vc-meta { display: flex; gap: 10px; font-size: 11.5px; color: var(--text-3); margin-bottom: 10px; }

        .vc-actions { display: flex; gap: 6px; }
        .btn-view  { flex: 1; padding: 7px; border-radius: 7px; font-size: 12px; font-weight: 600; text-align: center; text-decoration: none; background: var(--bg); color: var(--text-1); border: 1.5px solid var(--border); transition: all .15s; }
        .btn-view:hover { background: var(--border); }
        .btn-order { flex: 1; padding: 7px; border-radius: 7px; font-size: 12px; font-weight: 600; text-align: center; text-decoration: none; background: var(--blue); color: #fff; border: none; transition: background .15s; }
        .btn-order:hover { background: var(--blue-dark); }

        .empty-state { text-align: center; padding: 32px 16px; color: var(--text-3); }
        .empty-state .ei { font-size: 36px; margin-bottom: 8px; }
        .empty-state p   { font-size: 13px; line-height: 1.5; }

        /* Active order tracking */
        .tracking-card { margin: 10px; border: 1.5px solid var(--blue-light); border-radius: 12px; padding: 12px; background: var(--blue-light); flex-shrink: 0; }
        .tc-title  { font-weight: 700; font-size: 12.5px; color: var(--blue); margin-bottom: 10px; }
        .tc-vendor { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
        .tc-name   { font-weight: 600; font-size: 13px; }
        .tc-sub    { font-size: 11px; color: var(--text-3); }
        .tc-live   { margin-left: auto; background: #F0FDF4; color: #15803D; border-radius: 999px; padding: 3px 8px; font-size: 10.5px; font-weight: 600; }
        .eta-bar   { background: rgba(37,99,235,.2); border-radius: 999px; height: 4px; margin-bottom: 6px; overflow: hidden; }
        .eta-fill  { height: 100%; border-radius: 999px; background: var(--blue); width: 60%; }
        .eta-text  { font-size: 11px; color: var(--text-2); text-align: center; margin-bottom: 8px; }
        .tc-btn    { display: block; width: 100%; padding: 8px; text-align: center; background: var(--blue); color: #fff; border-radius: 8px; font-size: 12px; font-weight: 600; text-decoration: none; }

        /* Notification panel */
        .notif-panel { display: none; position: fixed; top: 68px; right: 16px; z-index: 9999; width: 300px; background: var(--surface); border-radius: 14px; border: 1px solid var(--border); box-shadow: 0 8px 32px rgba(0,0,0,.12); overflow: hidden; }
        .notif-head { padding: 12px 16px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .notif-head span { font-weight: 700; font-size: 13.5px; }
        .notif-clear { background: none; border: none; cursor: pointer; font-size: 12px; color: var(--blue); font-weight: 600; font-family: 'Inter', sans-serif; }
        .notif-body { max-height: 340px; overflow-y: auto; }
        .notif-empty { text-align: center; padding: 28px; color: var(--text-3); font-size: 13px; }
        .notif-item { display: flex; gap: 10px; padding: 10px 14px; border-bottom: 1px solid #F3F4F6; align-items: flex-start; }
        .notif-item:last-child { border-bottom: none; }
        .notif-dot { width: 8px; height: 8px; border-radius: 50%; margin-top: 4px; flex-shrink: 0; }
        .notif-item-title { font-weight: 600; font-size: 12.5px; color: var(--text-1); }
        .notif-item-msg   { font-size: 11.5px; color: var(--text-2); margin-top: 2px; }
        .notif-item-time  { font-size: 11px; color: var(--text-3); margin-top: 3px; }

        /* Toast */
        .toast { position: fixed; bottom: 90px; right: 24px; z-index: 99999; background: var(--surface); border-radius: 12px; padding: 14px 16px; box-shadow: 0 8px 32px rgba(0,0,0,.15); max-width: 300px; display: flex; align-items: flex-start; gap: 10px; font-family: 'Inter', sans-serif; animation: slideUp .3s ease; }
        .toast-close { background: none; border: none; cursor: pointer; color: var(--text-3); font-size: 18px; line-height: 1; margin-left: auto; padding: 0; }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes dotBounce { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-4px)} }
    </style>
</head>
<body>
<div class="shell">

    <!-- ══ SIDEBAR ══ -->
    <aside class="sidebar">
        <div class="s-logo">
            <div class="s-logo-icon">🚐</div>
            <div>
                <div class="s-logo-name">MaaS</div>
                <div class="s-logo-sub">Mobility as a Service</div>
            </div>
        </div>

        <div class="s-user">
            <div class="s-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="s-user-name">{{ auth()->user()->name }}</div>
                <div class="s-user-role">Customer</div>
            </div>
        </div>

        <nav class="s-nav">
            <a href="{{ route('user.home') }}" class="nav-item active">
                <span class="nav-icon">🗺️</span> Live Map
            </a>
            <a href="{{ route('user.orders') }}" class="nav-item">
                <span class="nav-icon">📦</span> My Orders
            </a>
            <a href="{{ route('user.cart') }}" class="nav-item">
                <span class="nav-icon">🛒</span> Cart
            </a>
        </nav>

        <div class="s-promo">
            <h4>Track. Connect. Move.</h4>
            <p>Real-time tracking and smart mobility for a better tomorrow.</p>
        </div>

        <div class="s-logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn" type="submit">🚪 Sign Out</button>
            </form>
        </div>
    </aside>

    <!-- ══ MAIN ══ -->
    <div class="main">

        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-greet">
                <div class="g-sub">Good {{ now()->format('H') < 12 ? 'Morning' : (now()->format('H') < 17 ? 'Afternoon' : 'Evening') }},</div>
                <div class="g-name">{{ auth()->user()->name }} 👋</div>
            </div>
            <div class="search-box">
                <span style="color:var(--text-3);">🔍</span>
                <input type="text" placeholder="Search vendors..." id="search-input">
            </div>
            <div class="loc-pill">📍 Nearby &nbsp;▾</div>
            <div class="bell-btn" id="bell-btn">
                🔔
                <span class="bell-count" id="bell-count">0</span>
            </div>
        </header>

        <!-- Content -->
        <div class="content">

            <!-- Map -->
            <div class="map-wrap">
                <div class="map-filters">
                    <button class="fchip active" data-cat="all">All</button>
                    @foreach($categories as $cat)
                    <button class="fchip" data-cat="{{ $cat->slug }}">{{ $cat->emoji }} {{ $cat->name }}</button>
                    @endforeach
                </div>
                <div id="map"></div>
            </div>

            <!-- Vendor Panel -->
            <div class="vendor-panel">
                <div class="vp-head">
                    <h3>Nearby Vendors</h3>
                    <span class="vp-count">{{ $vendors->count() }} online</span>
                </div>

                <div class="vp-list" id="vendor-list">
                    @forelse($vendors as $vendor)
                    <div class="vendor-card" data-cat="{{ $vendor->category->slug }}" data-name="{{ $vendor->business_name }}">
                        <div class="vc-top">
                            <div class="vc-icon" style="background:{{ $vendor->category->color }}22;">
                                {{ $vendor->category->emoji }}
                            </div>
                            <div>
                                <div class="vc-name">{{ $vendor->business_name }}</div>
                                <div class="vc-type">{{ $vendor->category->name }}</div>
                            </div>
                            <div class="online-badge">
                                <div class="online-dot"></div> Online
                            </div>
                        </div>
                        <div class="vc-meta" id="meta-{{ $vendor->id }}">
                            <span>📍 Calculating...</span>
                            <span>🕐 --</span>
                        </div>
                         <div class="vc-actions">
                            <a href="{{ route('user.track.vendor', $vendor->id) }}" class="btn-view">📍 Track</a>
                         <a href="{{ route('user.vendor', $vendor->id) }}" class="btn-order">Order Now</a>
                          </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <div class="ei">🔍</div>
                        <p>No vendors online right now.<br>Check back soon!</p>
                    </div>
                    @endforelse
                </div>

                @php
                    $activeOrder = auth()->user()->orders()
                        ->whereIn('status', ['accepted','on_the_way'])
                        ->latest()->first();
                @endphp

                @if($activeOrder)
                <div class="tracking-card">
                    <div class="tc-title">📍 Order in Progress</div>
                    <div class="tc-vendor">
                        <div class="vc-icon" style="background:var(--blue-light);font-size:16px;width:34px;height:34px;">
                            {{ $activeOrder->vendor->category->emoji }}
                        </div>
                        <div>
                            <div class="tc-name">{{ $activeOrder->vendor->business_name }}</div>
                            <div class="tc-sub">{{ ucwords(str_replace('_',' ',$activeOrder->status)) }}</div>
                        </div>
                        <div class="tc-live">Live</div>
                    </div>
                    <div class="eta-bar"><div class="eta-fill"></div></div>
                    <div class="eta-text">Tap to see live tracking</div>
                    <a href="{{ route('user.orders.track', $activeOrder->id) }}" class="tc-btn">
                        🗺️ Track Order
                    </a>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>

<!-- ══ NOTIFICATION PANEL ══ -->
<div class="notif-panel" id="notif-panel">
    <div class="notif-head">
        <span>🔔 Notifications</span>
        <button class="notif-clear" id="notif-clear">Clear All</button>
    </div>
    <div class="notif-body" id="notif-body">
        <div class="notif-empty">No notifications yet</div>
    </div>
</div>

<!-- ══ AI CHATBOT BUTTON ══ -->
<div id="chat-btn" style="
    position:fixed; bottom:28px; right:28px; z-index:9998;
    width:56px; height:56px; border-radius:50%;
    background:linear-gradient(135deg,#2563EB,#1D4ED8);
    display:grid; place-items:center; cursor:pointer;
    box-shadow:0 4px 20px rgba(37,99,235,.45);
    font-size:24px; transition:transform .2s;
" title="AI Assistant">🤖</div>

<!-- ══ AI CHATBOT PANEL ══ -->
<div id="chat-panel" style="
    display:none; position:fixed; bottom:96px; right:28px; z-index:9997;
    width:340px; background:#fff; border-radius:20px;
    border:1px solid #E5E7EB; box-shadow:0 8px 40px rgba(0,0,0,.15);
    overflow:hidden; font-family:Inter,sans-serif;
">
    <div style="background:linear-gradient(135deg,#1e3a8a,#2563EB);padding:16px 18px;display:flex;align-items:center;gap:12px;">
        <div style="width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,.2);display:grid;place-items:center;font-size:20px;">🤖</div>
        <div>
            <div style="font-weight:700;font-size:14px;color:#fff;">MaaS AI Assistant</div>
            <div style="font-size:11.5px;color:rgba(255,255,255,.7);">Ask me anything about vendors</div>
        </div>
        <button onclick="toggleChat()" style="margin-left:auto;background:none;border:none;color:rgba(255,255,255,.8);font-size:22px;cursor:pointer;line-height:1;">×</button>
    </div>

    <div id="chat-messages" style="height:320px;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:10px;background:#F8FAFF;">
        <div style="display:flex;gap:8px;align-items:flex-start;">
            <div style="width:30px;height:30px;border-radius:50%;background:#EFF6FF;display:grid;place-items:center;font-size:14px;flex-shrink:0;">🤖</div>
            <div style="background:#fff;border-radius:12px 12px 12px 4px;padding:10px 14px;max-width:240px;box-shadow:0 1px 4px rgba(0,0,0,.08);">
                <div style="font-size:13px;color:#111827;line-height:1.5;">Hi! 👋 I'm your MaaS AI Assistant.<br>Ask me to find vendors, track them, or help you order!</div>
                <div style="font-size:10.5px;color:#9CA3AF;margin-top:4px;">Just now</div>
            </div>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:4px;">
            <button onclick="sendQuick('Show me nearby fish vendors')" style="background:#EFF6FF;color:#2563EB;border:1px solid #BFDBFE;border-radius:999px;padding:5px 12px;font-size:11.5px;font-weight:600;cursor:pointer;font-family:Inter,sans-serif;">🐟 Fish vendors</button>
            <button onclick="sendQuick('Find vegetable vendors near me')" style="background:#F0FDF4;color:#15803D;border:1px solid #BBF7D0;border-radius:999px;padding:5px 12px;font-size:11.5px;font-weight:600;cursor:pointer;font-family:Inter,sans-serif;">🥦 Vegetables</button>
            <button onclick="sendQuick('Which vendor is closest to me?')" style="background:#FFFBEB;color:#D97706;border:1px solid #FDE68A;border-radius:999px;padding:5px 12px;font-size:11.5px;font-weight:600;cursor:pointer;font-family:Inter,sans-serif;">📍 Nearest</button>
            <button onclick="sendQuick('Show top rated vendors')" style="background:#F5F3FF;color:#7C3AED;border:1px solid #DDD6FE;border-radius:999px;padding:5px 12px;font-size:11.5px;font-weight:600;cursor:pointer;font-family:Inter,sans-serif;">⭐ Top rated</button>
        </div>
    </div>

    <div style="padding:12px;border-top:1px solid #E5E7EB;display:flex;gap:8px;background:#fff;">
        <input
            type="text"
            id="chat-input"
            placeholder="Ask about vendors..."
            style="flex:1;border:1.5px solid #E5E7EB;border-radius:10px;padding:9px 12px;font-family:Inter,sans-serif;font-size:13px;outline:none;"
            onkeypress="if(event.key==='Enter') sendMessage()"
        >
        <button onclick="sendMessage()" style="width:38px;height:38px;border-radius:10px;background:#2563EB;color:#fff;border:none;cursor:pointer;font-size:18px;display:grid;place-items:center;flex-shrink:0;">→</button>
    </div>
</div>

<script>
// ══════════════════════════════════════════════
// MAP SETUP
// ══════════════════════════════════════════════
const map = L.map('map', { zoomControl: false }).setView([7.2083, 79.8358], 13);
L.control.zoom({ position: 'bottomright' }).addTo(map);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);
setTimeout(() => map.invalidateSize(), 200);

const markers = {};
const colors  = {
    'fish': '#3B82F6', 'vegetables': '#22C55E',
    'bakery': '#F97316', 'ice-cream': '#EC4899', 'garbage': '#8B5CF6'
};

function makeIcon(emoji, color) {
    return L.divIcon({
        className: '',
        html: `<div style="width:42px;height:42px;border-radius:50%;background:${color};display:grid;place-items:center;font-size:20px;border:3px solid #fff;box-shadow:0 3px 10px rgba(0,0,0,.2);">${emoji}</div>`,
        iconSize: [42,42], iconAnchor: [21,21]
    });
}

// ══════════════════════════════════════════════
// USER LOCATION
// ══════════════════════════════════════════════
let userLat = null;
let userLng = null;

if (navigator.geolocation) {
    navigator.geolocation.watchPosition(pos => {
        userLat = pos.coords.latitude;
        userLng = pos.coords.longitude;
        const userIcon = L.divIcon({
            className: '',
            html: `<div style="width:16px;height:16px;border-radius:50%;background:#2563EB;border:3px solid #fff;box-shadow:0 0 0 5px rgba(37,99,235,.2);"></div>`,
            iconSize: [16,16], iconAnchor: [8,8]
        });
        if (!window.userMarker) {
            window.userMarker = L.marker([userLat, userLng], { icon: userIcon })
                .addTo(map).bindPopup('You are here');
        } else {
            window.userMarker.setLatLng([userLat, userLng]);
        }
    }, err => console.log('GPS:', err.message));
}

// ══════════════════════════════════════════════
// DISTANCE
// ══════════════════════════════════════════════
function calcDist(lat1, lng1, lat2, lng2) {
    const R    = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a    = Math.sin(dLat/2) * Math.sin(dLat/2) +
                 Math.cos(lat1 * Math.PI/180) * Math.cos(lat2 * Math.PI/180) *
                 Math.sin(dLng/2) * Math.sin(dLng/2);
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}

// ══════════════════════════════════════════════
// NOTIFICATIONS
// ══════════════════════════════════════════════
let notifList    = [];
let notifUnread  = 0;
let notifiedVnds = new Set();

function renderNotifPanel() {
    const body = document.getElementById('notif-body');
    if (!body) return;
    if (notifList.length === 0) {
        body.innerHTML = '<div class="notif-empty">No notifications yet</div>';
        return;
    }
    body.innerHTML = notifList.map(n => `
        <div class="notif-item">
            <div class="notif-dot" style="background:${n.color};"></div>
            <div>
                <div class="notif-item-title">${n.title}</div>
                <div class="notif-item-msg">${n.msg}</div>
                <div class="notif-item-time">${n.time.toLocaleTimeString()}</div>
            </div>
        </div>
    `).join('');
}

function showToast(title, msg, color) {
    const t = document.createElement('div');
    t.className = 'toast';
    t.style.borderLeft = `4px solid ${color}`;
    t.innerHTML = `
        <div style="font-size:22px;">🔔</div>
        <div style="flex:1;">
            <div style="font-weight:700;font-size:13px;color:#111827;">${title}</div>
            <div style="font-size:12px;color:#4B5563;margin-top:2px;">${msg}</div>
        </div>
        <button class="toast-close" onclick="this.parentElement.remove()">×</button>
    `;
    document.body.appendChild(t);
    setTimeout(() => { if (t.parentElement) t.remove(); }, 5000);
}

function addNotif(title, msg, color) {
    notifList.unshift({ title, msg, color, time: new Date() });
    notifUnread++;
    const bc = document.getElementById('bell-count');
    bc.textContent = notifUnread;
    bc.classList.add('show');
    renderNotifPanel();
    showToast(title, msg, color);
    if (Notification.permission === 'granted') {
        new Notification(title, { body: msg });
    }
}

// Bell
document.getElementById('bell-btn').addEventListener('click', function(e) {
    e.stopPropagation();
    const panel  = document.getElementById('notif-panel');
    const isOpen = panel.style.display === 'block';
    panel.style.display = isOpen ? 'none' : 'block';
    if (!isOpen) {
        notifUnread = 0;
        document.getElementById('bell-count').classList.remove('show');
    }
});

document.getElementById('notif-clear').addEventListener('click', function() {
    notifList = []; notifUnread = 0;
    document.getElementById('bell-count').classList.remove('show');
    renderNotifPanel();
});

document.addEventListener('click', function(e) {
    const panel = document.getElementById('notif-panel');
    const bell  = document.getElementById('bell-btn');
    if (panel && bell && !panel.contains(e.target) && !bell.contains(e.target)) {
        panel.style.display = 'none';
    }
});

if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
}

// ══════════════════════════════════════════════
// LOAD VENDORS
// ══════════════════════════════════════════════
async function loadVendors() {
    try {
        const res     = await fetch('/api/vendors/locations');
        const vendors = await res.json();
        const bounds  = [];

        vendors.forEach(v => {
            const color = colors[v.category_slug] || '#2563EB';

            if (markers[v.id]) {
                markers[v.id].setLatLng([v.lat, v.lng]);
            } else {
                markers[v.id] = L.marker([v.lat, v.lng], { icon: makeIcon(v.emoji, color) })
                    .addTo(map)
                    .bindPopup(`
                        <div style="font-family:Inter,sans-serif;min-width:140px;">
                            <div style="font-weight:700;font-size:13px;margin-bottom:4px;">${v.name}</div>
                            <div style="font-size:11px;color:#6B7280;margin-bottom:6px;">${v.category}</div>
                            <a href="/user/vendors/${v.id}" style="display:block;background:#2563EB;color:#fff;text-align:center;padding:6px;border-radius:7px;font-size:12px;font-weight:600;text-decoration:none;">View Profile →</a>
                        </div>
                    `);
                bounds.push([v.lat, v.lng]);
            }

            if (userLat && userLng) {
                const dist = calcDist(userLat, userLng, v.lat, v.lng);
                const eta  = Math.max(1, Math.round(dist / 0.5));
                const meta = document.getElementById('meta-' + v.id);
                if (meta) {
                    meta.innerHTML = `<span>📍 ${dist.toFixed(1)} km</span><span>🕐 ~${eta} min</span>`;
                }
                if (dist <= 1.0 && !notifiedVnds.has(v.id)) {
                    notifiedVnds.add(v.id);
                    addNotif(
                        `${v.emoji} ${v.name} is nearby!`,
                        `${v.category} vendor is ${dist.toFixed(1)} km away!`,
                        color
                    );
                }
                if (dist > 2.0) notifiedVnds.delete(v.id);
            }
        });

        if (bounds.length > 0 && !window.mapReady) {
            window.mapReady = true;
            map.fitBounds(bounds, { padding: [40,40], maxZoom: 15 });
        }
    } catch(e) {
        console.log('Load error:', e);
    }
}

// ══════════════════════════════════════════════
// FILTER CHIPS
// ══════════════════════════════════════════════
document.querySelectorAll('.fchip').forEach(chip => {
    chip.addEventListener('click', function() {
        document.querySelectorAll('.fchip').forEach(c => c.classList.remove('active'));
        this.classList.add('active');
        const cat = this.dataset.cat;
        document.querySelectorAll('.vendor-card').forEach(card => {
            card.style.display = (cat === 'all' || card.dataset.cat === cat) ? 'block' : 'none';
        });
    });
});

// ══════════════════════════════════════════════
// SEARCH
// ══════════════════════════════════════════════
document.getElementById('search-input').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.vendor-card').forEach(card => {
        card.style.display = card.dataset.name.toLowerCase().includes(q) ? 'block' : 'none';
    });
});

// ══════════════════════════════════════════════
// AI CHATBOT
// ══════════════════════════════════════════════
function toggleChat() {
    const panel = document.getElementById('chat-panel');
    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
}

document.getElementById('chat-btn').addEventListener('click', toggleChat);

function addMessage(text, isUser = false, actions = null) {
    const msgs = document.getElementById('chat-messages');
    const time = new Date().toLocaleTimeString([], { hour:'2-digit', minute:'2-digit' });
    const div  = document.createElement('div');
    div.style.cssText = `display:flex;gap:8px;align-items:flex-start;${isUser ? 'flex-direction:row-reverse;' : ''}`;

    let actionsHtml = '';
    if (actions && actions.trackVendorId) {
        actionsHtml += `<a href="/user/track-vendor/${actions.trackVendorId}" style="display:inline-block;margin-top:8px;background:#2563EB;color:#fff;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;">📍 Track Vendor →</a>`;
    }
    if (actions && actions.orderVendorId) {
        actionsHtml += `<a href="/user/vendors/${actions.orderVendorId}" style="display:inline-block;margin-top:8px;margin-left:6px;background:#22C55E;color:#fff;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;">🛒 Order Now →</a>`;
    }

    const userInitial = '{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}';
    div.innerHTML = `
        ${!isUser ? '<div style="width:30px;height:30px;border-radius:50%;background:#EFF6FF;display:grid;place-items:center;font-size:14px;flex-shrink:0;">🤖</div>' : ''}
        <div style="background:${isUser ? '#2563EB' : '#fff'};color:${isUser ? '#fff' : '#111827'};border-radius:${isUser ? '12px 12px 4px 12px' : '12px 12px 12px 4px'};padding:10px 14px;max-width:240px;box-shadow:0 1px 4px rgba(0,0,0,.08);">
            <div style="font-size:13px;line-height:1.5;">${text}</div>
            ${actionsHtml}
            <div style="font-size:10.5px;color:${isUser ? 'rgba(255,255,255,.7)' : '#9CA3AF'};margin-top:4px;">${time}</div>
        </div>
        ${isUser ? `<div style="width:30px;height:30px;border-radius:50%;background:#2563EB;display:grid;place-items:center;font-size:14px;flex-shrink:0;color:#fff;font-weight:700;">${userInitial}</div>` : ''}
    `;
    msgs.appendChild(div);
    msgs.scrollTop = msgs.scrollHeight;
}

function addTyping() {
    const msgs = document.getElementById('chat-messages');
    const div  = document.createElement('div');
    div.id = 'typing-indicator';
    div.style.cssText = 'display:flex;gap:8px;align-items:flex-start;';
    div.innerHTML = `
        <div style="width:30px;height:30px;border-radius:50%;background:#EFF6FF;display:grid;place-items:center;font-size:14px;flex-shrink:0;">🤖</div>
        <div style="background:#fff;border-radius:12px 12px 12px 4px;padding:12px 16px;box-shadow:0 1px 4px rgba(0,0,0,.08);">
            <div style="display:flex;gap:4px;align-items:center;">
                <span style="width:7px;height:7px;border-radius:50%;background:#9CA3AF;animation:dotBounce .8s infinite;display:inline-block;"></span>
                <span style="width:7px;height:7px;border-radius:50%;background:#9CA3AF;animation:dotBounce .8s .15s infinite;display:inline-block;"></span>
                <span style="width:7px;height:7px;border-radius:50%;background:#9CA3AF;animation:dotBounce .8s .3s infinite;display:inline-block;"></span>
            </div>
        </div>
    `;
    msgs.appendChild(div);
    msgs.scrollTop = msgs.scrollHeight;
}

function removeTyping() {
    const el = document.getElementById('typing-indicator');
    if (el) el.remove();
}

async function sendMessage() {
    const input = document.getElementById('chat-input');
    const msg   = input.value.trim();
    if (!msg) return;
    input.value = '';
    addMessage(msg, true);
    addTyping();

    try {
        const res  = await fetch('/user/chatbot', {
            method: 'POST',
            headers: {
                'Content-Type':  'application/json',
                'X-CSRF-TOKEN':  document.querySelector('meta[name=csrf-token]').content,
                'Accept':        'application/json',
            },
            body: JSON.stringify({ message: msg })
        });
        const data = await res.json();
        removeTyping();
        if (data.success) {
            addMessage(data.message, false, {
                trackVendorId: data.trackVendorId,
                orderVendorId: data.orderVendorId,
            });
        } else {
            addMessage('Sorry, I had trouble with that. Try again! 😅', false);
        }
    } catch(e) {
        removeTyping();
        addMessage('Connection error. Check your internet! 🔌', false);
    }
}

function sendQuick(msg) {
    document.getElementById('chat-input').value = msg;
    sendMessage();
}

// ══════════════════════════════════════════════
// START
// ══════════════════════════════════════════════
loadVendors();
setInterval(loadVendors, 5000);
</script>
</body>
</html>
