<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Find Vendors — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #10B981;
            --primary-hover: #059669;
            --bg: #F8FAFC;
            --surface: #FFFFFF;
            --text-main: #0F172A;
            --text-muted: #64748B;
            --border: #E2E8F0;
            --success: #10B981;
            --success-bg: #ECFDF5;
            --warning: #F59E0B;
            --danger: #EF4444;
            --info: #3B82F6;
            --purple: #8B5CF6;
        }
        html, body { height: 100%; font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-main); background: var(--bg); overflow: hidden; }
        .shell { display: flex; height: 100vh; }

        /* ── Sidebar ── */
        .sidebar { width: 260px; flex-shrink: 0; background: var(--surface); border-right: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; }
        .s-logo { display: flex; align-items: center; gap: 12px; padding: 24px 28px; flex-shrink: 0; }
        .s-logo-icon { width: 40px; height: 40px; border-radius: 12px; background: var(--primary); display: grid; place-items: center; font-size: 20px; flex-shrink: 0; color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
        .s-logo-name { font-weight: 800; font-size: 20px; letter-spacing: -0.5px; }
        .s-logo-sub { font-size: 12px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }

        .s-nav { padding: 12px 16px; flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; min-height: 0; }
        .nav-item { display: flex; align-items: center; gap: 14px; padding: 12px 16px; border-radius: 12px; color: var(--text-muted); font-size: 14px; font-weight: 600; text-decoration: none; transition: all .2s; }
        .nav-item:hover { background: var(--bg); color: var(--text-main); }
        .nav-item.active { background: rgba(16,185,129,0.1); color: var(--primary); }
        .nav-icon { font-size: 18px; width: 24px; text-align: center; opacity: 0.8; }
        .nav-item.active .nav-icon { opacity: 1; }
        .nav-badge { margin-left: auto; background: var(--danger); color: #fff; border-radius: 999px; font-size: 11px; font-weight: 700; padding: 2px 8px; }

        .s-promo { margin: 16px; padding: 20px; border-radius: 16px; background: rgba(16,185,129,0.05); position: relative; overflow: hidden; flex-shrink: 0; }
        .s-promo h4 { font-size: 14px; font-weight: 700; color: var(--text-main); margin-bottom: 6px; }
        .s-promo p { font-size: 12px; color: var(--text-muted); line-height: 1.5; margin-bottom: 16px; }
        .btn-learn { display: inline-block; padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: 600; background: var(--primary); color: #fff; text-decoration: none; transition: all .2s; }
        .btn-learn:hover { background: var(--primary-hover); }

        .s-user { display: flex; align-items: center; gap: 12px; padding: 16px 24px; border-top: 1px solid var(--border); cursor: pointer; flex-shrink: 0; }
        .u-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 16px; }
        .u-name { font-weight: 600; font-size: 14px; color: var(--text-main); }
        .u-role { font-size: 12px; color: var(--text-muted); }

        /* ── Main ── */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }

        .topbar { height: 76px; flex-shrink: 0; background: linear-gradient(135deg, var(--primary), var(--primary-hover)); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; border-bottom: none; }
        .topbar-greet { display: flex; flex-direction: column; gap: 2px; }
        .topbar-greet .g-sub { font-size: 13px; color: rgba(255,255,255,0.85); font-weight: 500; }
        .topbar-greet .g-name { font-size: 18px; font-weight: 700; color: #fff; }
        .search-box { display: flex; align-items: center; gap: 12px; background: var(--bg); border-radius: 12px; padding: 10px 16px; width: 360px; border: 1px solid transparent; transition: all .2s; }
        .search-box:focus-within { border-color: var(--primary); background: var(--surface); box-shadow: 0 0 0 4px rgba(16,185,129,0.1); }
        .search-box input { border: none; outline: none; background: transparent; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; color: var(--text-main); flex: 1; }
        .topbar-right { display: flex; align-items: center; gap: 24px; }
        .loc-pill { display: flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 999px; border: 1px solid rgba(255,255,255,0.35); font-size: 13px; font-weight: 600; cursor: pointer; color: #fff; background: rgba(255,255,255,0.1); transition: all 0.2s; }
        .loc-pill:hover { background: rgba(255,255,255,0.2); border-color: rgba(255,255,255,0.5); }
        .bell { position: relative; font-size: 20px; color: #fff; cursor: pointer; }
        .bell-badge { position: absolute; top: -4px; right: -6px; background: var(--danger); color: #fff; font-size: 10px; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; display: grid; place-items: center; border: 2px solid var(--primary); }

        .page { flex: 1; overflow-y: auto; padding: 32px; }
        .main-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 32px; }

        .section-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 20px; }
        .sec-title { font-size: 20px; font-weight: 700; color: var(--text-main); margin-bottom: 4px; }
        .sec-sub { font-size: 14px; color: var(--text-muted); }

        /* Map */
        .map-container { position: relative; height: 360px; border-radius: 20px; overflow: hidden; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 32px; }
        #map { width: 100%; height: 100%; }



        .map-location-card { position: absolute; top: 20px; left: 20px; z-index: 1000; background: #fff; padding: 12px 16px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 12px; }

        /* Categories */
        .categories-grid { display: grid; grid-template-columns: repeat(6, 1fr); gap: 16px; margin-bottom: 24px; }
        .cat-item { display: flex; flex-direction: column; align-items: center; text-align: center; cursor: pointer; }
        .cat-icon-wrap { width: 64px; height: 64px; border-radius: 20px; display: grid; place-items: center; font-size: 28px; margin-bottom: 12px; transition: all .2s; box-shadow: 0 4px 10px rgba(0,0,0,0.03); border: 2px solid transparent; }
        .cat-item:hover .cat-icon-wrap { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.08); }
        .cat-item.active .cat-icon-wrap { transform: scale(1.05); border-color: var(--primary); box-shadow: 0 4px 15px rgba(16,185,129,0.15); }
        .cat-name { font-size: 13px; font-weight: 700; color: var(--text-main); margin-bottom: 4px; }
        .cat-count { font-size: 11px; color: var(--text-muted); font-weight: 500; }

        /* Top Rated */
        .top-rated-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .tr-card { display: flex; align-items: center; gap: 16px; padding: 16px; background: var(--surface); border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: all .2s; cursor: pointer; }
        .tr-card:hover { border-color: var(--primary); box-shadow: 0 4px 15px rgba(99,102,241,0.1); }
        .tr-img { width: 48px; height: 48px; border-radius: 12px; display: grid; place-items: center; font-size: 24px; flex-shrink: 0; }
        .tr-name { font-size: 14px; font-weight: 700; margin-bottom: 4px; }
        .tr-type { font-size: 12px; color: var(--text-muted); }
        .tr-rating { font-size: 13px; font-weight: 700; }

        /* Right Panel */
        .right-panel { background: #fff; border-radius: 20px; border: 1px solid var(--border); padding: 24px; display: flex; flex-direction: column; box-shadow: 0 4px 15px rgba(0,0,0,0.02); height: 100%; }
        .rp-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .rp-title { font-size: 16px; font-weight: 700; }
        .btn-link { font-size: 13px; font-weight: 600; color: var(--primary); text-decoration: none; }

        .nearby-list { display: flex; flex-direction: column; gap: 12px; flex: 1; overflow-y: auto; padding-right: 4px; margin-bottom: 24px; }

        /* Vendor card */
        .nb-item { display: flex; align-items: flex-start; gap: 12px; padding: 14px; border-radius: 14px; transition: all .2s; border: 1px solid transparent; background: var(--bg); }
        .nb-item:hover { background: #fff; border-color: var(--border); box-shadow: 0 4px 12px rgba(0,0,0,0.04); }
        .nb-icon { width: 44px; height: 44px; border-radius: 50%; display: grid; place-items: center; font-size: 20px; flex-shrink: 0; border: 2px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .nb-info { flex: 1; min-width: 0; }
        .nb-name { font-size: 14px; font-weight: 700; color: var(--text-main); margin-bottom: 2px; }
        .nb-type { font-size: 12px; color: var(--text-muted); }
        .nb-dist { font-size: 11px; color: var(--success); font-weight: 600; display: flex; align-items: center; gap: 4px; margin-top: 4px; }
        .nb-time { text-align: right; flex-shrink: 0; }
        .nb-time-val { font-size: 14px; font-weight: 700; color: var(--text-main); }
        .nb-time-lbl { font-size: 11px; color: var(--text-muted); }

        /* Track & Order buttons */
        .nb-actions { display: flex; gap: 6px; margin-top: 10px; }
        .nb-btn-track {
            flex: 1; padding: 7px 0; border-radius: 8px;
            background: #EEF2FF; color: var(--primary);
            font-size: 12px; font-weight: 700; text-align: center;
            text-decoration: none; border: 1px solid rgba(99,102,241,0.2);
            transition: all .2s; font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .nb-btn-track:hover { background: var(--primary); color: #fff; }
        .nb-btn-order {
            flex: 1; padding: 7px 0; border-radius: 8px;
            background: var(--primary); color: #fff;
            font-size: 12px; font-weight: 700; text-align: center;
            text-decoration: none; border: none;
            transition: all .2s; font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .nb-btn-order:hover { background: var(--primary-hover); }

        /* Tracking Card */
        .track-card { background: var(--surface); border: 1px solid rgba(99,102,241,0.2); border-radius: 16px; padding: 20px; box-shadow: 0 10px 30px rgba(99,102,241,0.1); }
        .tc-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .tc-title { font-size: 15px; font-weight: 700; }
        .tc-sub { font-size: 12px; color: var(--text-muted); }
        .tc-vendor { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
        .progress-bar { height: 6px; background: var(--border); border-radius: 999px; margin-bottom: 8px; position: relative; }
        .progress-fill { position: absolute; top: 0; left: 0; height: 100%; background: var(--primary); border-radius: 999px; width: 65%; }
        .progress-car { position: absolute; top: -14px; left: 65%; transform: translateX(-50%); font-size: 20px; }
        .tc-meta { display: flex; justify-content: space-between; font-size: 12px; font-weight: 600; color: var(--text-muted); margin-bottom: 20px; }
        .tc-actions { display: flex; gap: 12px; }
        .btn-view-map { flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px; background: rgba(99,102,241,0.1); color: var(--primary); font-weight: 600; font-size: 13px; padding: 10px; border-radius: 10px; text-decoration: none; transition: all .2s; }
        .btn-view-map:hover { background: var(--primary); color: #fff; }
        .btn-cancel { flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px; background: #fff; color: var(--danger); font-weight: 600; font-size: 13px; padding: 10px; border-radius: 10px; border: 1px solid rgba(239,68,68,0.2); cursor: pointer; transition: all .2s; font-family: 'Plus Jakarta Sans', sans-serif; }
        .btn-cancel:hover { background: var(--danger); color: #fff; }

        /* Notification panel */
        .notif-panel { display: none; position: absolute; top: 86px; right: 32px; z-index: 1000; width: 320px; background: var(--surface); border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 10px 30px rgba(0,0,0,0.08); overflow: hidden; }
        .notif-head { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .notif-head span { font-weight: 700; font-size: 14px; }
        .notif-clear { background: none; border: none; cursor: pointer; font-size: 12px; color: var(--primary); font-weight: 600; font-family: inherit; }
        .notif-body { max-height: 320px; overflow-y: auto; }
        .notif-empty { text-align: center; padding: 32px; color: var(--text-muted); font-size: 13px; }
        .notif-item { display: flex; gap: 12px; padding: 12px 20px; border-bottom: 1px solid var(--border); align-items: flex-start; }
        .notif-item:last-child { border-bottom: none; }
        .notif-dot { width: 8px; height: 8px; border-radius: 50%; margin-top: 5px; flex-shrink: 0; }
        .notif-item-title { font-weight: 700; font-size: 13px; }
        .notif-item-msg { font-size: 12px; color: var(--text-muted); margin-top: 2px; line-height: 1.4; }
        .notif-item-time { font-size: 11px; color: var(--text-muted); margin-top: 4px; }

        /* Toast */
        .toast { position: fixed; bottom: 32px; right: 32px; z-index: 9999; background: var(--surface); border-radius: 16px; padding: 16px 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 320px; display: flex; align-items: flex-start; gap: 12px; border: 1px solid var(--border); animation: slideUp 0.3s ease; }
        .toast-close { background: none; border: none; cursor: pointer; color: var(--text-muted); font-size: 18px; line-height: 1; margin-left: auto; }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes float { 0%,100%{transform:translateY(0) scale(1)} 50%{transform:translateY(-6px) scale(1.05)} }
        @keyframes dotBounce { 0%,100%{transform:translateY(0);opacity:.4} 50%{transform:translateY(-4px);opacity:1} }
        .dot-typing { animation: dotBounce 0.8s infinite ease-in-out; }
    </style>
    <link rel="stylesheet" href="/css/responsive-mobile.css">
</head>
<body>
<div class="shell">

    <!-- ── SIDEBAR ── -->
    <aside class="sidebar">
        <div class="s-logo">
            <div class="s-logo-icon">🚐</div>
            <div>
                <div class="s-logo-name">MaaS</div>
                <div class="s-logo-sub">Mobility as a Service</div>
            </div>
        </div>

        <nav class="s-nav">
            <a href="{{ route('user.home') }}" class="nav-item active">
                <span class="nav-icon">🏠</span> Home
            </a>
            <a href="{{ route('user.orders') }}" class="nav-item">
                <span class="nav-icon">🛍️</span> My Orders
            </a>
            <a href="{{ route('user.chat.history') }}" class="nav-item">
                <span class="nav-icon">💬</span> Messages
                @php $msgCount = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count(); @endphp
                @if($msgCount > 0)<span class="nav-badge badge-red">{{ $msgCount }}</span>@endif
            </a>
            <a href="{{ route('user.cart') }}" class="nav-item">
                <span class="nav-icon">🛒</span> Cart
            </a>
            <a href="{{ route('user.chatbot.view') }}" class="nav-item">
                <span class="nav-icon">🤖</span> AI Chatbot
            </a>
            <a href="{{ route('user.profile') }}" class="nav-item">
                <span class="nav-icon">👤</span> Profile
            </a>
        </nav>


        <div style="padding:14px 20px;border-top:1px solid var(--border);flex-shrink:0;">
    <a href="{{ route('user.profile') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;margin-bottom:10px;padding:8px 10px;border-radius:12px;transition:all .2s;"
        onmouseover="this.style.background='var(--bg)'"
        onmouseout="this.style.background='transparent'">
        @if(auth()->user()->avatar && file_exists(public_path('avatars/' . auth()->user()->avatar)))
            <img src="{{ asset('avatars/' . auth()->user()->avatar) }}" style="width:38px;height:38px;border-radius:50%;object-fit:cover;border:2px solid var(--primary);flex-shrink:0;" alt="">
        @else
            <div style="width:38px;height:38px;border-radius:50%;background:var(--primary);color:#fff;display:grid;place-items:center;font-weight:800;font-size:14px;flex-shrink:0;">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
        @endif
        <div style="flex:1;min-width:0;">
            <div style="font-weight:700;font-size:13px;color:var(--text-main);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
            <div style="font-size:11px;color:var(--text-muted);">Customer</div>
        </div>
    </a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" style="width:100%;display:flex;align-items:center;justify-content:center;gap:7px;padding:10px;background:#FEF2F2;color:#EF4444;border:1.5px solid #FECACA;border-radius:11px;font-family:inherit;font-size:13px;font-weight:700;cursor:pointer;transition:all .2s;"
            onmouseover="this.style.background='#EF4444';this.style.color='#fff';"
            onmouseout="this.style.background='#FEF2F2';this.style.color='#EF4444';">
            🚪 Logout
        </button>
    </form>
</div>
    </aside>

    <!-- ── MAIN ── -->
    <div class="main">

        <!-- Topbar -->
        <header class="topbar">
        <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>

            <div class="topbar-greet">
                <div class="g-sub">Good {{ now()->format('H') < 12 ? 'Morning' : (now()->format('H') < 17 ? 'Afternoon' : 'Evening') }},</div>
                <div class="g-name">{{ auth()->user()->name }} 👋</div>
            </div>
          <div class="topbar-right">
    <div class="bell" id="bell-btn">
        🔔
        <div class="bell-badge" id="bell-badge" style="display:none;">0</div>
    </div>
</div>
        </header>

        <!-- Page -->
        <div class="page">
            <div class="main-grid">

                <!-- Left Column -->
                <div>
                    <div class="section-header">
                        <div>
                            <h2 class="sec-title">Track Vendors Live</h2>
                            <div class="sec-sub">See real-time locations of all vendors near you</div>
                        </div>
                    </div>

                    <!-- Map -->
                    <div class="map-container">

                        <div class="map-location-card">
                            <span style="font-size:20px;">🎯</span>
                            <div>
                                <div style="font-size:11px;color:var(--text-muted);font-weight:600;">Your Location</div>
                                <div style="font-size:13px;font-weight:700;" id="user-location-label">Detecting...</div>
                            </div>
                        </div>
                        <div id="map"></div>
                    </div>

                    <!-- Categories -->
                    <div class="section-header">
                        <div>
                            <h2 class="sec-title" style="font-size:18px;">Categories</h2>
                            <div class="sec-sub">Explore vendors by category</div>
                        </div>
                    </div>
                    <div class="categories-grid">
                        <div class="cat-item" onclick="filterByCategory('fish')">
                            <div class="cat-icon-wrap" style="background:#EFF6FF;">🐟</div>
                            <div class="cat-name">Fish</div>
                            <div class="cat-count">Vendors</div>
                        </div>
                        <div class="cat-item" onclick="filterByCategory('vegetables')">
                            <div class="cat-icon-wrap" style="background:#ECFDF5;">🥦</div>
                            <div class="cat-name">Vegetables</div>
                            <div class="cat-count">Vendors</div>
                        </div>
                        <div class="cat-item" onclick="filterByCategory('bakery')">
                            <div class="cat-icon-wrap" style="background:#FFFBEB;">🍞</div>
                            <div class="cat-name">Bakery</div>
                            <div class="cat-count">Vendors</div>
                        </div>
                        <div class="cat-item" onclick="filterByCategory('ice-cream')">
                            <div class="cat-icon-wrap" style="background:#FDF2F8;">🍦</div>
                            <div class="cat-name">Ice Cream</div>
                            <div class="cat-count">Vendors</div>
                        </div>
                        <div class="cat-item" onclick="filterByCategory('garbage')">
                            <div class="cat-icon-wrap" style="background:#F5F3FF;">🗑️</div>
                            <div class="cat-name">Garbage</div>
                            <div class="cat-count">Vendors</div>
                        </div>
                        <div class="cat-item" onclick="filterByCategory('all')">
                            <div class="cat-icon-wrap" style="background:#F8FAFC;">🔠</div>
                            <div class="cat-name">All</div>
                            <div class="cat-count">Vendors</div>
                        </div>
                    </div>



                    <!-- Top Rated Vendors -->
                    <div class="section-header">
                        <div>
                            <h2 class="sec-title" style="font-size:18px;">Top Rated Vendors</h2>
                            <div class="sec-sub">Based on customer reviews</div>
                        </div>
                    </div>
                    <div class="top-rated-grid">
                        @foreach($vendors->take(4) as $v)
                        @php
                            $bg = match($v->category->slug) {
                                'fish' => '#EFF6FF', 'vegetables' => '#ECFDF5',
                                'bakery' => '#FFFBEB', 'ice-cream' => '#FDF2F8',
                                default => '#F5F3FF'
                            };
                        @endphp
                        <div class="tr-card" onclick="window.location.href='{{ $v->category->slug === 'garbage' ? route('user.track.vendor', $v->id) : route('user.vendor', $v->id) }}'">
                            <div class="tr-img" style="background:{{ $bg }};">{{ $v->category->emoji }}</div>
                            <div class="tr-info">
                                <div class="tr-name">{{ $v->business_name }}</div>
                                <div class="tr-type">{{ $v->category->name }}</div>
                            </div>
                            <div class="tr-rating">⭐ {{ number_format($v->averageRating(), 1) ?: 'New' }}</div>
                        </div>
                        @endforeach
                    </div>

                </div>

                <!-- Right Column -->
                <div>
                    <div class="right-panel">

                        <div class="rp-header">
                            <div class="rp-title">Nearby Vendors <span style="background:rgba(99,102,241,0.1);color:var(--primary);border-radius:999px;padding:2px 10px;font-size:12px;font-weight:700;margin-left:6px;">{{ $vendors->count() }} online</span></div>
                        </div>

                        <div class="nearby-list" id="vendor-list">
                            @forelse($vendors as $vendor)
                            @php
                                $color = match($vendor->category->slug) {
                                    'fish' => '#3B82F6', 'vegetables' => '#10B981',
                                    'bakery' => '#F59E0B', 'ice-cream' => '#EC4899',
                                    'garbage' => '#8B5CF6', default => '#10B981'
                                };
                            @endphp
                            <div class="nb-item vendor-card" data-id="{{ $vendor->id }}" data-cat="{{ $vendor->category->slug }}" data-name="{{ $vendor->business_name }}">
                                <div class="nb-icon" style="background:{{ $color }};color:#fff;">
                                    {{ $vendor->category->emoji }}
                                </div>
                                <div class="nb-info">
                                    <div class="nb-name">{{ $vendor->business_name }}</div>
                                    <div class="nb-type">{{ $vendor->category->name }}</div>
@php $vRating = $vendor->averageRating(); $vTotal = $vendor->totalRatings(); @endphp
@if($vRating > 0)
<div style="display:flex;align-items:center;gap:4px;margin-top:3px;">
    <span style="color:#F59E0B;font-size:12px;letter-spacing:1px;">{{ str_repeat('★', round($vRating)) }}{{ str_repeat('☆', 5 - round($vRating)) }}</span>
    <span style="font-size:11px;font-weight:700;color:var(--text-muted);">{{ number_format($vRating,1) }} ({{ $vTotal }})</span>
</div>
@else
<div style="font-size:11px;color:var(--text-muted);margin-top:3px;">No ratings yet</div>
@endif
<div class="nb-dist">
                                        <span style="display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--success);"></span>
                                        <span id="dist-{{ $vendor->id }}">Calculating...</span>
                                    </div>
                                    <!-- Track & Order buttons -->
                                    <div class="nb-actions">
                                        <a href="{{ route('user.track.vendor', $vendor->id) }}" class="nb-btn-track" onclick="event.stopPropagation();">
                                            📍 Track
                                        </a>
                                        @if($vendor->category->slug !== 'garbage')
                                        <a href="{{ route('user.vendor', $vendor->id) }}" class="nb-btn-order" onclick="event.stopPropagation();">
                                            🛒 Order
                                        </a>
                                        @endif
                                    </div>
                                </div>
                                <div class="nb-time">
                                    <div class="nb-time-val" id="eta-{{ $vendor->id }}">--</div>
                                    <div class="nb-time-lbl">min</div>
                                </div>
                            </div>
                            @empty
                            <div style="text-align:center;padding:40px 20px;color:var(--text-muted);">
                                <div style="font-size:40px;margin-bottom:12px;">🔍</div>
                                <div style="font-weight:600;margin-bottom:4px;color:var(--text-main);">No vendors nearby</div>
                                <div style="font-size:13px;">Check back later.</div>
                            </div>
                            @endforelse
                        </div>

                        <!-- Active Order Tracking Card -->
                        @php
                            $activeOrder = auth()->user()->orders()
    ->whereIn('status', ['accepted','on_the_way'])
    ->where('updated_at', '>=', now()->subHours(2))
    ->latest()->first();
                        @endphp
                        @if($activeOrder)
                        <div class="track-card">
                            <div class="tc-header">
                                <div>
                                    <div class="tc-title">📍 Order in Progress</div>
                                    <div class="tc-sub">Live tracking active</div>
                                </div>
                                <div style="background:rgba(16,185,129,0.1);color:var(--success);padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;">Live</div>
                            </div>
                            <div class="tc-vendor">
                                <div class="nb-icon" style="background:{{ match($activeOrder->vendor->category->slug) { 'fish'=>'#3B82F6','vegetables'=>'#10B981','bakery'=>'#F59E0B','ice-cream'=>'#EC4899',default=>'#8B5CF6' } }};color:#fff;">
                                    {{ $activeOrder->vendor->category->emoji }}
                                </div>
                                <div>
                                    <div class="nb-name">{{ $activeOrder->vendor->business_name }}</div>
                                    <div class="nb-type">{{ ucwords(str_replace('_',' ',$activeOrder->status)) }}</div>
                                </div>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill"></div>
                                <div class="progress-car">🛵</div>
                            </div>
                            <div class="tc-meta">
                                <span>On the way to you</span>
                                <span style="color:var(--success);font-weight:700;">Live tracking</span>
                            </div>
                            <div class="tc-actions">
                               <a href="{{ route('user.orders.track', $activeOrder->id) }}" class="btn-view-map" style="text-decoration:none;">🗺️ Track Order</a>
                            </div>
                        </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Notification Panel -->
<div class="notif-panel" id="notif-panel">
    <div class="notif-head">
        <span>🔔 Notifications</span>
        <button class="notif-clear" id="notif-clear">Clear All</button>
    </div>
    <div class="notif-body" id="notif-body">
        <div class="notif-empty">No notifications yet</div>
    </div>
</div>

<!-- AI Chatbot Button -->
<a href="{{ route('user.chatbot.view') }}" id="chat-btn" style="position:fixed;bottom:28px;right:28px;z-index:9998;width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-hover));display:grid;place-items:center;cursor:pointer;box-shadow:0 8px 24px rgba(99,102,241,0.35);font-size:24px;transition:all .3s;animation:float 4s ease-in-out infinite;text-decoration:none;">🤖</a>


<script>
// ══ CUSTOM HTML MARKER ══
class HtmlMarker extends google.maps.OverlayView {
    constructor(o){super();this.pos=o.position;this.html=o.html;this.ax=o.anchor?o.anchor.x:22;this.ay=o.anchor?o.anchor.y:22;this.div=null;this._clicks=[];if(o.map)this.setMap(o.map);}
    onAdd(){this.div=document.createElement('div');this.div.style.position='absolute';this.div.style.cursor='pointer';this.div.innerHTML=this.html;this._clicks.forEach(fn=>this.div.addEventListener('click',fn));this.getPanes().overlayMouseTarget.appendChild(this.div);}
    draw(){if(!this.div||!this.getProjection())return;const p=this.getProjection().fromLatLngToDivPixel(this.pos);if(p){this.div.style.left=(p.x-this.ax)+'px';this.div.style.top=(p.y-this.ay)+'px';}}
    onRemove(){if(this.div?.parentNode)this.div.parentNode.removeChild(this.div);this.div=null;}
    setPosition(p){this.pos=p;this.draw();}
    getPosition(){return this.pos;}
    setHtml(h){this.html=h;if(this.div)this.div.innerHTML=h;}
    addClick(fn){this._clicks.push(fn);if(this.div)this.div.addEventListener('click',fn);}
}

// ══ MAP ══
const map = new google.maps.Map(document.getElementById('map'), {
    center: {lat: 7.2083, lng: 79.8358},
    zoom: 13,
    mapTypeId: 'hybrid',
    zoomControl: true,
    zoomControlOptions: { position: google.maps.ControlPosition.RIGHT_BOTTOM },
    streetViewControl: false,
    mapTypeControl: false,
    fullscreenControl: false
});

const markers = {};
const infoWindows = {};
const colors  = { 'fish':'#3B82F6','vegetables':'#10B981','bakery':'#F59E0B','ice-cream':'#EC4899','garbage':'#8B5CF6' };
let activeCategory = 'all';
const vendorCategories = {};
let activeInfoWindow = null;

function makeMarkerHtml(emoji, color) {
    return `<div style="width:44px;height:44px;border-radius:50%;background:${color};display:grid;place-items:center;font-size:20px;border:3px solid #fff;box-shadow:0 3px 10px rgba(0,0,0,.2);color:#fff;">${emoji}</div>`;
}

// ══ USER LOCATION ══
let userLat = null, userLng = null;
let userMarker = null;

if (navigator.geolocation) {
    navigator.geolocation.watchPosition(pos => {
        userLat = pos.coords.latitude;
        userLng = pos.coords.longitude;
        const userPos = new google.maps.LatLng(userLat, userLng);
        const userHtml = `<div style="width:20px;height:20px;border-radius:50%;background:#111827;border:3px solid #fff;box-shadow:0 0 0 5px rgba(17,24,39,.1);display:grid;place-items:center;"><div style="width:6px;height:6px;border-radius:50%;background:#fff;"></div></div>`;
        if (!userMarker) {
            userMarker = new HtmlMarker({position: userPos, html: userHtml, anchor:{x:10,y:10}, map: map});
            map.setCenter(userPos);
            map.setZoom(15);
            document.getElementById('user-location-label').textContent = userLat.toFixed(4)+', '+userLng.toFixed(4);
        } else {
            userMarker.setPosition(userPos);
        }
        loadVendors();
    }, err=>{}, {enableHighAccuracy:true,maximumAge:3000,timeout:10000});
}

function calcDist(lat1,lng1,lat2,lng2) {
    const R=6371,dLat=(lat2-lat1)*Math.PI/180,dLng=(lng2-lng1)*Math.PI/180;
    const a=Math.sin(dLat/2)**2+Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLng/2)**2;
    return R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));
}

// ══ LOAD VENDORS ══
let notifiedVnds = new Set();

async function loadVendors() {
    try {
        const res=await fetch('/api/vendors/locations?t='+Date.now());
        const vendors=await res.json();
        const bounds = new google.maps.LatLngBounds();
        let hasNewMarkers = false;

        vendors.forEach(v => {
            vendorCategories[v.id] = v.category_slug;
            const color=colors[v.category_slug]||'#10B981';
            const lat=parseFloat(v.lat), lng=parseFloat(v.lng);
            const pos = new google.maps.LatLng(lat, lng);

            let marker = markers[v.id];
            if (marker) {
                const cur = marker.getPosition();
                if (Math.abs(cur.lat() - lat) > 0.000001 || Math.abs(cur.lng() - lng) > 0.000001) {
                    marker.setPosition(pos);
                }
            } else {
                marker = new HtmlMarker({
                    position: pos,
                    html: makeMarkerHtml(v.emoji, color),
                    anchor: {x:22, y:22},
                    map: (activeCategory === 'all' || v.category_slug === activeCategory) ? map : null
                });

                const orderBtn = v.category_slug !== 'garbage'
                     ? `<a href="/user/vendors/${v.id}" style="display:block;background:#10B981;color:#fff;text-align:center;padding:8px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;margin-bottom:6px;">🛒 Order Now</a>`
                     : '';
                const trackStyle = v.category_slug === 'garbage'
                     ? 'display:block;background:#10B981;color:#fff;text-align:center;padding:8px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;'
                     : 'display:block;background:#ECFDF5;color:#10B981;text-align:center;padding:8px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;';

                const iw = new google.maps.InfoWindow({
                    content: `<div style="font-family:'Plus Jakarta Sans',sans-serif;min-width:160px;">
                        <div style="font-weight:800;font-size:14px;margin-bottom:4px;">${v.emoji} ${v.name}</div>
                        <div style="font-size:12px;color:#64748B;margin-bottom:10px;">${v.category}</div>
                        ${orderBtn}
                        <a href="/user/track-vendor/${v.id}" style="${trackStyle}">📍 Track</a>
                    </div>`
                });
                infoWindows[v.id] = iw;
                marker.addClick(() => {
                    if(activeInfoWindow) activeInfoWindow.close();
                    iw.setPosition(pos);
                    iw.open(map);
                    activeInfoWindow = iw;
                });
                markers[v.id] = marker;
                hasNewMarkers = true;
                bounds.extend(pos);
            }

            // Show or hide based on active category
            if (activeCategory !== 'all' && v.category_slug !== activeCategory) {
                if (marker.getMap()) marker.setMap(null);
            } else {
                if (!marker.getMap()) marker.setMap(map);
            }

            const cLat=userLat||map.getCenter().lat();
            const cLng=userLng||map.getCenter().lng();
            const dist=calcDist(cLat,cLng,lat,lng);
            const eta=Math.max(1,Math.round(dist/0.5));
            const distEl=document.getElementById('dist-'+v.id);
            const etaEl=document.getElementById('eta-'+v.id);
            if(distEl) distEl.textContent=dist.toFixed(1)+' km away';
            if(etaEl)  etaEl.textContent=eta+'-'+(eta+5);

            const cardEl=document.querySelector(`.vendor-card[data-id="${v.id}"]`);
            if(cardEl) cardEl.dataset.dist=dist;

            if(dist<=1.0&&!notifiedVnds.has(v.id)){
                notifiedVnds.add(v.id);
                addNotif(`${v.emoji} ${v.name} is nearby!`,`${v.category} vendor is ${dist.toFixed(1)} km away!`,color);
            }
            if(dist>2.0) notifiedVnds.delete(v.id);
        });

        // Sort the DOM elements by distance in ascending order
        const vendorListEl = document.getElementById('vendor-list');
        if (vendorListEl) {
            const cards = Array.from(vendorListEl.querySelectorAll('.vendor-card'));
            cards.sort((a, b) => {
                const distA = parseFloat(a.dataset.dist) || 99999;
                const distB = parseFloat(b.dataset.dist) || 99999;
                return distA - distB;
            });
            cards.forEach(card => vendorListEl.appendChild(card));
        }

        // Clean up markers of vendors no longer reported
        Object.keys(markers).forEach(id => {
            const stillActive = vendors.some(v => v.id == id);
            if (!stillActive) {
                markers[id].setMap(null);
                delete markers[id];
                delete vendorCategories[id];
            }
        });

        if(bounds.length>0&&!window.mapReady){
            window.mapReady=true;
            map.fitBounds(bounds,{padding:[40,40],maxZoom:15});
        }
    } catch(e){ console.error('loadVendors:',e); }
}

// ══ NOTIFICATIONS ══
let notifList=[], notifUnread=0;

function renderNotifPanel() {
    const body=document.getElementById('notif-body');
    if(!body) return;
    body.innerHTML=notifList.length===0
        ?'<div class="notif-empty">No notifications yet</div>'
        :notifList.map(n=>`<div class="notif-item"><div class="notif-dot" style="background:${n.color};"></div><div><div class="notif-item-title">${n.title}</div><div class="notif-item-msg">${n.msg}</div><div class="notif-item-time">${n.time.toLocaleTimeString()}</div></div></div>`).join('');
}

function showToast(title,msg,color) {
    const t=document.createElement('div');
    t.className='toast'; t.style.borderLeft=`4px solid ${color}`;
    t.innerHTML=`<div style="font-size:22px;">🔔</div><div style="flex:1;"><div style="font-weight:700;font-size:13px;">${title}</div><div style="font-size:12px;color:#4B5563;margin-top:2px;">${msg}</div></div><button class="toast-close" onclick="this.parentElement.remove()">×</button>`;
    document.body.appendChild(t);
    setTimeout(()=>{if(t.parentElement)t.remove();},5000);
}

function addNotif(title,msg,color) {
    notifList.unshift({title,msg,color,time:new Date()});
    notifUnread++;
    const bb=document.getElementById('bell-badge');
    const nb=document.getElementById('nav-notif-badge');
    if(bb){bb.textContent=notifUnread;bb.style.display='grid';}
    if(nb){nb.textContent=notifUnread;nb.style.display='inline-block';}
    renderNotifPanel();
    showToast(title,msg,color);
    if(Notification.permission==='granted') new Notification(title,{body:msg});
}

function toggleNotifPanel(e) {
    if(e) e.stopPropagation();
    const panel=document.getElementById('notif-panel');
    const isOpen=panel.style.display==='block';
    panel.style.display=isOpen?'none':'block';
    if(!isOpen){
        notifUnread=0;
        const bb=document.getElementById('bell-badge');
        const nb=document.getElementById('nav-notif-badge');
        if(bb) bb.style.display='none';
        if(nb) nb.style.display='none';
    }
}

document.getElementById('bell-btn').addEventListener('click',toggleNotifPanel);
document.getElementById('nav-notif-btn').addEventListener('click',toggleNotifPanel);
document.getElementById('notif-clear').addEventListener('click',function(){
    notifList=[];notifUnread=0;
    document.getElementById('bell-badge').style.display='none';
    document.getElementById('nav-notif-badge').style.display='none';
    renderNotifPanel();
});
document.addEventListener('click',function(e){
    const panel=document.getElementById('notif-panel');
    const bell=document.getElementById('bell-btn');
    const nav=document.getElementById('nav-notif-btn');
    if(panel&&!panel.contains(e.target)&&!bell.contains(e.target)&&!nav.contains(e.target)) panel.style.display='none';
});
if(Notification.permission==='default') Notification.requestPermission();

// ══ FILTER ══
function filterByCategory(cat) {
    activeCategory = cat;

    // Toggle active state for grid categories .cat-item
    document.querySelectorAll('.cat-item').forEach(c=>{
        const onclickAttr = c.getAttribute('onclick') || '';
        c.classList.toggle('active', onclickAttr.includes(`'${cat}'`));
    });

    // Filter vendor cards in the sidebar list
    document.querySelectorAll('.vendor-card').forEach(card=>{
        card.style.display=(cat==='all'||card.dataset.cat===cat)?'flex':'none';
    });

    // Filter Leaflet markers in real-time
    Object.keys(markers).forEach(id => {
        const marker = markers[id];
        const vCat = vendorCategories[id];
        if (vCat) {
            if (cat === 'all' || vCat === cat) {
                if (!map.hasLayer(marker)) map.addLayer(marker);
            } else {
                if (map.hasLayer(marker)) map.removeLayer(marker);
            }
        }
    });
}

// ══ SEARCH ══
document.getElementById('search-input').addEventListener('input',function(){
    const q=this.value.toLowerCase();
    document.querySelectorAll('.vendor-card').forEach(card=>{
        card.style.display=(card.dataset.name.toLowerCase().includes(q)||card.dataset.cat.toLowerCase().includes(q))?'flex':'none';
    });
});



// ══ START ══
loadVendors();
setInterval(loadVendors, 1000);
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
