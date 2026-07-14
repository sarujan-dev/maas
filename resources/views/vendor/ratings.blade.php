<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ratings & Reviews — MaaS Vendor</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #10B981; --primary-hover: #059669;
            --bg: #F8FAFC; --surface: #FFFFFF;
            --text-main: #0F172A; --text-muted: #64748B;
            --border: #E2E8F0; --success: #10B981; --success-bg: #ECFDF5;
            --danger: #EF4444; --warning: #F59E0B;
            --star: #F59E0B;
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

        /* Page */
        .page { flex: 1; overflow-y: auto; padding: 28px 32px; }

        /* Hero rating card */
        .hero-card { background: linear-gradient(135deg, #064E3B, #059669, #34D399); border-radius: 24px; padding: 32px; color: #fff; display: flex; align-items: center; gap: 40px; margin-bottom: 24px; position: relative; overflow: hidden; }
        .hero-card::after { content:''; position:absolute; inset:0; background:radial-gradient(ellipse at top right, rgba(255,255,255,.1), transparent 60%); }
        .big-rating { font-size: 72px; font-weight: 800; line-height: 1; letter-spacing: -2px; }
        .big-stars  { font-size: 28px; margin: 8px 0; letter-spacing: 2px; }
        .big-count  { font-size: 14px; opacity: .8; font-weight: 500; }
        .hero-divider { width: 1px; height: 100px; background: rgba(255,255,255,.2); flex-shrink: 0; }

        /* Star breakdown */
        .breakdown { display: flex; flex-direction: column; gap: 10px; flex: 1; }
        .br-row { display: flex; align-items: center; gap: 12px; }
        .br-label { font-size: 13px; font-weight: 600; opacity: .9; white-space: nowrap; min-width: 36px; }
        .br-bar { flex: 1; height: 8px; background: rgba(255,255,255,.2); border-radius: 999px; overflow: hidden; }
        .br-fill  { height: 100%; background: #fff; border-radius: 999px; transition: width .5s ease; }
        .br-count { font-size: 12px; font-weight: 600; opacity: .8; min-width: 24px; text-align: right; }

        /* Sentiment */
        .sentiment-row { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 24px; }
        .sent-card { background: var(--surface); border-radius: 18px; border: 1px solid var(--border); padding: 20px; text-align: center; }
        .sent-icon { font-size: 32px; margin-bottom: 8px; }
        .sent-val  { font-size: 24px; font-weight: 800; margin-bottom: 3px; }
        .sent-lbl  { font-size: 12px; color: var(--text-muted); font-weight: 500; }

        /* Reviews */
        .reviews-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
        .reviews-title  { font-size: 17px; font-weight: 800; }
        .filter-tabs { display: flex; gap: 8px; }
        .ftab { padding: 6px 16px; border-radius: 999px; font-size: 12.5px; font-weight: 600; cursor: pointer; border: 1.5px solid var(--border); background: var(--surface); transition: all .2s; color: var(--text-muted); }
        .ftab:hover  { border-color: var(--primary); color: var(--primary); }
        .ftab.active { background: var(--primary); color: #fff; border-color: var(--primary); }

        /* Review card */
        .review-card { background: var(--surface); border-radius: 18px; border: 1px solid var(--border); padding: 20px 24px; margin-bottom: 14px; transition: all .2s; }
        .review-card:hover { box-shadow: 0 4px 16px rgba(16,185,129,.08); border-color: rgba(16,185,129,.2); }
        .rc-header { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; }
        .rc-av { width: 44px; height: 44px; border-radius: 50%; display: grid; place-items: center; font-weight: 800; font-size: 17px; color: #fff; flex-shrink: 0; }
        .rc-name  { font-size: 14px; font-weight: 700; margin-bottom: 2px; }
        .rc-date  { font-size: 12px; color: var(--text-muted); }
        .rc-stars { margin-left: auto; font-size: 16px; letter-spacing: 1px; }
        .rc-comment { font-size: 14px; color: var(--text-muted); line-height: 1.65; background: var(--bg); border-radius: 12px; padding: 14px 16px; }
        .rc-product { display: inline-flex; align-items: center; gap: 6px; margin-top: 10px; background: var(--success-bg); color: var(--success); border-radius: 999px; padding: 4px 12px; font-size: 12px; font-weight: 600; border: 1px solid #A7F3D0; }

        .empty { text-align: center; padding: 60px 20px; color: var(--text-muted); }
        .empty .ei { font-size: 52px; margin-bottom: 14px; }
        .empty h3 { font-size: 18px; font-weight: 700; color: var(--text-main); margin-bottom: 6px; }
    </style>
    <link rel="stylesheet" href="/css/responsive-mobile.css">
</head>
<body>
<div class="shell">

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

    <div class="main">
        <header class="topbar">
        <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>

            <div class="topbar-title">⭐ Ratings & Reviews</div>
            <div class="topbar-right" style="display:flex;align-items:center;gap:16px;">
                <!-- Online/Offline pill -->
                <div class="online-pill {{ $isOnline ? '' : 'offline' }}" id="topbar-pill">
                    <div class="dot {{ $isOnline ? '' : 'offline' }}" id="tp-dot"></div>
                    <span id="tp-label">{{ $isOnline ? 'Online' : 'Offline' }}</span>
                </div>
                <div style="font-size:13px;color:var(--text-muted);font-weight:600;">{{ now()->format('D, d M Y') }}</div>
            </div>
        </header>

        <div class="page">
            @php
                $vendor  = auth()->user()->vendor;
                $ratings = $vendor ? \App\Models\Rating::with(['order.user'])->whereHas('order', fn($q) => $q->where('vendor_id', $vendor->id))->latest()->get() : collect();

                $total   = $ratings->count();
                $avg     = $total > 0 ? round($ratings->avg('rating'), 1) : 0;

                // Star breakdown
                $breakdown = [];
                for ($i = 5; $i >= 1; $i--) {
                    $count = $ratings->where('rating', $i)->count();
                    $breakdown[$i] = [
                        'count' => $count,
                        'pct'   => $total > 0 ? round(($count / $total) * 100) : 0,
                    ];
                }

                $positive = $ratings->where('rating', '>=', 4)->count();
                $neutral  = $ratings->where('rating', 3)->count();
                $negative = $ratings->where('rating', '<=', 2)->count();

                $avatarColors = ['#3B82F6','#10B981','#F59E0B','#EC4899','#8B5CF6','#6366F1','#EF4444'];
            @endphp

            <!-- Hero -->
            <div class="hero-card">
                <div style="text-align:center;flex-shrink:0;">
                    <div class="big-rating">{{ $avg > 0 ? $avg : '—' }}</div>
                    <div class="big-stars">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= round($avg) ? '★' : '☆' }}
                        @endfor
                    </div>
                    <div class="big-count">{{ $total }} review{{ $total !== 1 ? 's' : '' }}</div>
                </div>

                <div class="hero-divider"></div>

                <div class="breakdown">
                    @for($i = 5; $i >= 1; $i--)
                    <div class="br-row">
                        <div class="br-label">{{ $i }} ★</div>
                        <div class="br-bar"><div class="br-fill" style="width:{{ $breakdown[$i]['pct'] }}%;"></div></div>
                        <div class="br-count">{{ $breakdown[$i]['count'] }}</div>
                    </div>
                    @endfor
                </div>
            </div>

            <!-- Sentiment cards -->
            <div class="sentiment-row">
                <div class="sent-card">
                    <div class="sent-icon">😊</div>
                    <div class="sent-val" style="color:var(--success);">{{ $positive }}</div>
                    <div class="sent-lbl">Positive (4-5 ★)</div>
                    <div style="font-size:18px;font-weight:800;color:var(--success);margin-top:4px;">{{ $total > 0 ? round(($positive/$total)*100) : 0 }}%</div>
                </div>
                <div class="sent-card">
                    <div class="sent-icon">😐</div>
                    <div class="sent-val" style="color:var(--warning);">{{ $neutral }}</div>
                    <div class="sent-lbl">Neutral (3 ★)</div>
                    <div style="font-size:18px;font-weight:800;color:var(--warning);margin-top:4px;">{{ $total > 0 ? round(($neutral/$total)*100) : 0 }}%</div>
                </div>
                <div class="sent-card">
                    <div class="sent-icon">😞</div>
                    <div class="sent-val" style="color:var(--danger);">{{ $negative }}</div>
                    <div class="sent-lbl">Negative (1-2 ★)</div>
                    <div style="font-size:18px;font-weight:800;color:var(--danger);margin-top:4px;">{{ $total > 0 ? round(($negative/$total)*100) : 0 }}%</div>
                </div>
            </div>

            <!-- Reviews list -->
            <div class="reviews-header">
                <div class="reviews-title">Customer Reviews</div>
                <div class="filter-tabs">
                    <div class="ftab active" onclick="filterRatings('all',this)">All</div>
                    <div class="ftab" onclick="filterRatings(5,this)">5 ★</div>
                    <div class="ftab" onclick="filterRatings(4,this)">4 ★</div>
                    <div class="ftab" onclick="filterRatings(3,this)">3 ★</div>
                    <div class="ftab" onclick="filterRatings(2,this)">2 ★</div>
                    <div class="ftab" onclick="filterRatings(1,this)">1 ★</div>
                </div>
            </div>

            @if($ratings->count() === 0)
            <div class="empty">
                <div class="ei">⭐</div>
                <h3>No reviews yet</h3>
                <p>When customers rate their orders, reviews will appear here.</p>
            </div>
            @else
            <div id="reviews-list">
                @foreach($ratings as $rating)
                @php
                    $customer = $rating->order->user ?? null;
                    $color    = $avatarColors[abs(crc32($customer->name ?? 'X')) % count($avatarColors)];
                    $stars    = str_repeat('★', $rating->rating) . str_repeat('☆', 5 - $rating->rating);
                    $starColor = $rating->rating >= 4 ? '#F59E0B' : ($rating->rating == 3 ? '#94A3B8' : '#EF4444');
                @endphp
                <div class="review-card" data-rating="{{ $rating->rating }}">
                    <div class="rc-header">
                        <div class="rc-av" style="background:{{ $color }};">{{ strtoupper(substr($customer->name ?? 'U', 0, 1)) }}</div>
                        <div>
                            <div class="rc-name">{{ $customer->name ?? 'Customer' }}</div>
                            <div class="rc-date">{{ $rating->created_at->format('d M Y · h:i A') }} · Order #{{ $rating->order->order_number }}</div>
                        </div>
                        <div class="rc-stars" style="color:{{ $starColor }};">{{ $stars }}</div>
                    </div>
                    @if($rating->comment)
                    <div class="rc-comment">{{ $rating->comment }}</div>
                    @else
                    <div class="rc-comment" style="color:var(--text-muted);font-style:italic;">No written review</div>
                    @endif
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:10px;">
                        <span class="rc-product">📦 Rs {{ number_format($rating->order->total_amount, 0) }}</span>
                        <span style="font-size:12px;color:var(--text-muted);">{{ $rating->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function filterRatings(val, el) {
    document.querySelectorAll('.ftab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    document.querySelectorAll('.review-card').forEach(card => {
        card.style.display = (val === 'all' || parseInt(card.dataset.rating) === val) ? 'block' : 'none';
    });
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
