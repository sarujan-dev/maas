<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Profile — MaaS Vendor</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #10B981; --primary-hover: #059669;
            --bg: #F0FDF8; --surface: #FFFFFF;
            --text-main: #0F172A; --text-muted: #64748B;
            --border: #E2E8F0; --success: #10B981; --success-bg: #ECFDF5;
            --danger: #EF4444; --warning: #F59E0B;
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

        .online-pill { display: flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 999px; border: 1px solid #A7F3D0; background: var(--success-bg); font-size: 13px; font-weight: 600; color: var(--success); transition: all .3s; }
        .online-pill.offline { border-color: var(--border); background: var(--bg); color: var(--text-muted); }
        .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; }
        .dot.offline { background: var(--text-muted); animation: none; }
        @keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(16,185,129,.4)} 70%{box-shadow:0 0 0 6px rgba(16,185,129,0)} 100%{box-shadow:0 0 0 0 rgba(16,185,129,0)} }

        /* Main */
        .main { flex: 1; overflow-y: auto; background: var(--bg); }

        /* Hero — tall enough so avatar fits */
        .hero { height: 240px; background: linear-gradient(135deg, #064E3B 0%, #059669 55%, #34D399 100%); position: relative; overflow: visible; }
        .hero-shapes { position: absolute; inset: 0; overflow: hidden; }
        .hero-shapes span { position: absolute; border-radius: 50%; background: rgba(255,255,255,.06); }
        .hero-shapes span:nth-child(1) { width:200px;height:200px;top:-60px;right:60px; }
        .hero-shapes span:nth-child(2) { width:120px;height:120px;bottom:-30px;right:200px; }
        .hero-shapes span:nth-child(3) { width:80px;height:80px;top:40px;right:280px; }

        /* Avatar sits inside hero, bottom-aligned with overflow visible */
        .avatar-section { position: absolute; bottom: -60px; left: 40px; display: flex; flex-direction: column; align-items: center; gap: 10px; z-index: 10; }
        .av-circle { width: 120px; height: 120px; border-radius: 50%; border: 5px solid #fff; box-shadow: 0 8px 32px rgba(16,185,129,.35); background: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 46px; font-weight: 800; color: #fff; overflow: hidden; cursor: pointer; position: relative; }
        .av-circle img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .av-overlay { position: absolute; inset: 0; background: rgba(0,0,0,.45); border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px; opacity: 0; transition: opacity .2s; }
        .av-circle:hover .av-overlay { opacity: 1; }
        .av-overlay span { font-size: 20px; }
        .av-overlay p { font-size: 10px; font-weight: 700; color: #fff; }
        .upload-pill { display: flex; align-items: center; gap: 6px; padding: 7px 16px; background: var(--primary); color: #fff; border: none; border-radius: 999px; font-family: inherit; font-size: 12px; font-weight: 700; cursor: pointer; box-shadow: 0 3px 10px rgba(16,185,129,.35); transition: all .2s; white-space: nowrap; }
        .upload-pill:hover { background: var(--primary-hover); transform: translateY(-1px); }

        /* Space after hero for avatar overflow */
        .hero-spacer { height: 80px; }

        /* Profile meta */
        .profile-meta { padding: 0 40px 0 180px; display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
        .pm-name  { font-size: 26px; font-weight: 800; letter-spacing: -0.5px; }
        .pm-biz   { font-size: 15px; color: var(--text-muted); margin-top: 3px; }
        .pm-badge { display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; background: var(--success-bg); color: var(--success); border-radius: 999px; padding: 5px 14px; font-size: 12px; font-weight: 700; border: 1px solid #A7F3D0; }

        /* Stats */
        .stats-strip { margin: 24px 40px 0; display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; }
        .stat-card { background: var(--surface); border-radius: 18px; padding: 18px 20px; border: 1px solid var(--border); box-shadow: 0 2px 12px rgba(16,185,129,.06); }
        .sc-icon { width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center; font-size: 18px; margin-bottom: 10px; }
        .sc-val { font-size: 20px; font-weight: 800; line-height: 1; margin-bottom: 3px; }
        .sc-lbl { font-size: 11px; color: var(--text-muted); font-weight: 500; }

        /* Content grid */
        .content-grid { margin: 24px 40px 40px; display: grid; grid-template-columns: 1fr 1.4fr; gap: 20px; }

        /* Info card */
        .info-card { background: var(--surface); border-radius: 22px; border: 1px solid var(--border); overflow: hidden; box-shadow: 0 4px 20px rgba(16,185,129,.06); height: fit-content; }
        .ic-header { padding: 20px 24px; border-bottom: 1px solid var(--border); background: linear-gradient(135deg,#F0FDF4,#ECFDF5); }
        .ic-title  { font-size: 15px; font-weight: 800; display: flex; align-items: center; gap: 8px; }
        .info-row  { display: flex; align-items: center; gap: 14px; padding: 14px 24px; border-bottom: 1px solid #F8FAFC; }
        .info-row:last-child { border-bottom: none; }
        .ir-icon  { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; font-size: 16px; flex-shrink: 0; }
        .ir-label { font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: .4px; margin-bottom: 2px; }
        .ir-value { font-size: 13.5px; font-weight: 600; color: var(--text-main); }

        /* Form card */
        .form-card { background: var(--surface); border-radius: 22px; border: 1px solid var(--border); overflow: hidden; box-shadow: 0 4px 20px rgba(16,185,129,.06); }
        .fc-tabs { display: flex; border-bottom: 1px solid var(--border); background: #FAFFFE; }
        .fc-tab { flex: 1; padding: 16px; text-align: center; font-size: 13px; font-weight: 700; color: var(--text-muted); cursor: pointer; transition: all .2s; border-bottom: 3px solid transparent; }
        .fc-tab.active { color: var(--primary); border-bottom-color: var(--primary); background: var(--surface); }
        .fc-body { padding: 28px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-grid .full { grid-column: 1/-1; }
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .4px; }
        .field input, .field textarea { padding: 11px 14px; border: 1.5px solid var(--border); border-radius: 11px; font-family: inherit; font-size: 13.5px; color: var(--text-main); outline: none; transition: all .2s; background: #FAFFFE; }
        .field input:focus, .field textarea:focus { border-color: var(--primary); background: #fff; box-shadow: 0 0 0 3px rgba(16,185,129,.08); }
        .field input:disabled { background: var(--bg); color: var(--text-muted); cursor: not-allowed; }
        .field textarea { resize: none; }
        .field-hint { font-size: 11px; color: var(--text-muted); }
        .fc-footer { padding: 16px 28px; border-top: 1px solid var(--border); background: #FAFFFE; display: flex; gap: 10px; }
        .btn-save { display: flex; align-items: center; gap: 8px; padding: 12px 26px; background: var(--primary); color: #fff; border: none; border-radius: 12px; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; transition: all .2s; box-shadow: 0 4px 16px rgba(16,185,129,.3); }
        .btn-save:hover { background: var(--primary-hover); transform: translateY(-1px); }
        .btn-cancel { padding: 12px 18px; background: transparent; border: 1.5px solid var(--border); border-radius: 12px; font-family: inherit; font-size: 14px; font-weight: 600; cursor: pointer; color: var(--text-muted); text-decoration: none; display: flex; align-items: center; transition: all .2s; }
        .btn-cancel:hover { border-color: var(--danger); color: var(--danger); }

        .flash-wrap { padding: 16px 40px 0; }
        .flash { border-radius: 14px; padding: 13px 18px; font-size: 13.5px; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        .flash.success { background: var(--success-bg); color: var(--success); border: 1px solid #A7F3D0; }
        .flash.error   { background: #FEF2F2; color: var(--danger); border: 1px solid #FECACA; }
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
        <div class="mobile-profile-header" style="display:none;">
            <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>
            <span style="font-weight:700;font-size:16px;">Profile</span>
        </div>
        @php $vendor = auth()->user()->vendor; @endphp

        <!-- Hero with avatar outside overflow -->
        <div style="position:relative;">
            <div class="hero">
                <div class="hero-shapes"><span></span><span></span><span></span></div>
            </div>

        </div>

       <!-- Profile meta row — avatar + name side by side -->
<div style="display:flex;align-items:flex-end;justify-content:space-between;padding:0 40px;margin-top:-48px;position:relative;z-index:10;">
    <div style="display:flex;align-items:flex-end;gap:20px;">
        <!-- Avatar -->
        <div style="display:flex;flex-direction:column;align-items:center;gap:8px;">
            <div class="av-circle" id="avatar-display" onclick="document.getElementById('avatar-input').click()">
                @if(auth()->user()->avatar && file_exists(public_path('avatars/' . auth()->user()->avatar)))
                    <img src="{{ asset('avatars/' . auth()->user()->avatar) }}" alt="Profile">
                @else
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                @endif
                <div class="av-overlay"><span>📷</span><p>Change</p></div>
            </div>
            <button class="upload-pill" type="button" onclick="document.getElementById('avatar-input').click()">
                📷 Upload Photo
            </button>
        </div>
        <!-- Name beside avatar -->
        <div style="padding-bottom:8px;">
            <div class="pm-name">{{ auth()->user()->name }}</div>
            <div class="pm-biz">{{ $vendor->business_name ?? '' }} · {{ $vendor->category->name ?? '' }}</div>
            <div class="pm-badge" style="margin-top:8px;">🚐 Verified Vendor · Since {{ auth()->user()->created_at->format('M Y') }}</div>
        </div>
    </div>
    <a href="{{ route('vendor.dashboard') }}" style="display:flex;align-items:center;gap:7px;padding:10px 20px;background:var(--primary);color:#fff;border-radius:12px;font-size:13px;font-weight:700;text-decoration:none;box-shadow:0 4px 14px rgba(16,185,129,.25);margin-bottom:8px;">
        🏠 Dashboard
    </a>
</div>
<div style="height:20px;"></div>

        @if(session('success'))
        <div class="flash-wrap"><div class="flash success">✅ {{ session('success') }}</div></div>
        @endif
        @if($errors->any())
        <div class="flash-wrap"><div class="flash error">⚠️ {{ $errors->first() }}</div></div>
        @endif

        <!-- Stats -->
        @php
            $totalOrders     = $vendor ? \App\Models\Order::where('vendor_id',$vendor->id)->count() : 0;
            $deliveredOrders = $vendor ? \App\Models\Order::where('vendor_id',$vendor->id)->where('status','delivered')->count() : 0;
            $totalEarned     = $vendor ? \App\Models\Order::where('vendor_id',$vendor->id)->where('status','delivered')->sum('total_amount') : 0;
            $avgRating       = $vendor ? $vendor->averageRating() : 0;
        @endphp
        <div class="stats-strip">
            <div class="stat-card">
                <div class="sc-icon" style="background:rgba(16,185,129,.1);">📋</div>
                <div class="sc-val" style="color:var(--primary);">{{ $totalOrders }}</div>
                <div class="sc-lbl">Total Orders</div>
            </div>
            <div class="stat-card">
                <div class="sc-icon" style="background:var(--success-bg);">🎉</div>
                <div class="sc-val" style="color:var(--success);">{{ $deliveredOrders }}</div>
                <div class="sc-lbl">Delivered</div>
            </div>
            <div class="stat-card">
                <div class="sc-icon" style="background:#FFFBEB;">💰</div>
                <div class="sc-val" style="color:#D97706;font-size:16px;">Rs {{ number_format($totalEarned,0) }}</div>
                <div class="sc-lbl">Total Earned</div>
            </div>
            <div class="stat-card">
                <div class="sc-icon" style="background:#FFF7ED;">⭐</div>
                <div class="sc-val" style="color:#EA580C;">{{ $avgRating > 0 ? number_format($avgRating,1).' ★' : '—' }}</div>
                <div class="sc-lbl">Avg Rating</div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">

            <!-- Left: Info card -->
            <div class="info-card">
                <div class="ic-header"><div class="ic-title">🪪 Vendor Info</div></div>
                <div>
                    <div class="info-row">
                        <div class="ir-icon" style="background:#EFF6FF;">📧</div>
                        <div><div class="ir-label">Email</div><div class="ir-value">{{ auth()->user()->email }}</div></div>
                    </div>
                    <div class="info-row">
                        <div class="ir-icon" style="background:var(--success-bg);">📞</div>
                        <div><div class="ir-label">Phone</div><div class="ir-value">{{ $vendor->phone ?? '—' }}</div></div>
                    </div>
                    <div class="info-row">
                        <div class="ir-icon" style="background:#FFF7ED;">🚐</div>
                        <div><div class="ir-label">Vehicle</div><div class="ir-value">{{ $vendor->vehicle_number ?? '—' }}</div></div>
                    </div>
                    <div class="info-row">
                        <div class="ir-icon" style="background:#F5F3FF;">🏷️</div>
                        <div><div class="ir-label">Category</div><div class="ir-value">{{ $vendor->category->emoji ?? '' }} {{ $vendor->category->name ?? '—' }}</div></div>
                    </div>
                    <div class="info-row">
                        <div class="ir-icon" style="background:var(--success-bg);">✅</div>
                        <div><div class="ir-label">Status</div><div class="ir-value" style="color:var(--success);">● Approved Vendor</div></div>
                    </div>
                    @if($vendor && $vendor->description)
                    <div class="info-row">
                        <div class="ir-icon" style="background:#F0FDF4;">📝</div>
                        <div><div class="ir-label">About</div><div class="ir-value" style="font-size:13px;line-height:1.5;">{{ $vendor->description }}</div></div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Right: Edit form with tabs -->
            <div class="form-card">
                <div class="fc-tabs">
                    <div class="fc-tab active" onclick="switchTab('personal', this)">👤 Personal</div>
                    <div class="fc-tab"        onclick="switchTab('business', this)">🏪 Business</div>
                </div>

                <!-- Hidden avatar form -->
                <form method="POST" action="{{ route('vendor.profile.avatar') }}" enctype="multipart/form-data" id="avatar-form">
                    @csrf
                    <input type="file" id="avatar-input" name="avatar" accept="image/*" style="display:none" onchange="previewAndUpload(this)">
                </form>

                <form method="POST" action="{{ route('vendor.profile.update') }}">
                    @csrf @method('PUT')

                    <div id="tab-personal" class="fc-body">
                        <div class="form-grid">
                            <div class="field">
                                <label>Full Name</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                            </div>
                            <div class="field">
                                <label>Email Address</label>
                                <input type="email" value="{{ auth()->user()->email }}" disabled>
                                <div class="field-hint">Cannot be changed</div>
                            </div>
                        </div>
                    </div>

                    <div id="tab-business" class="fc-body" style="display:none;">
                        <div class="form-grid">
                            <div class="field">
                                <label>Business Name</label>
                                <input type="text" name="business_name" value="{{ old('business_name', $vendor->business_name ?? '') }}" required>
                            </div>
                            <div class="field">
                                <label>Phone</label>
                                <input type="tel" name="phone" value="{{ old('phone', $vendor->phone ?? '') }}" placeholder="0771234567">
                            </div>
                            <div class="field">
                                <label>Vehicle Number</label>
                                <input type="text" name="vehicle_number" value="{{ old('vehicle_number', $vendor->vehicle_number ?? '') }}" placeholder="e.g. EP ACS 2876">
                            </div>
                            <div class="field">
                                <label>Category</label>
                                <input type="text" value="{{ $vendor->category->name ?? '' }}" disabled>
                                <div class="field-hint">Contact admin to change</div>
                            </div>
                            <div class="field full">
                                <label>About / Description</label>
                                <textarea name="description" rows="3" placeholder="Tell customers about your business...">{{ old('description', $vendor->description ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="fc-footer">
                        <button type="submit" class="btn-save">💾 Save Changes</button>
                        <a href="{{ route('vendor.dashboard') }}" class="btn-cancel">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function switchTab(tab, el) {
    document.querySelectorAll('.fc-tab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('tab-personal').style.display = tab === 'personal' ? 'block' : 'none';
    document.getElementById('tab-business').style.display = tab === 'business' ? 'block' : 'none';
}

function previewAndUpload(input) {
    if (!input.files[0]) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        const display = document.getElementById('avatar-display');
        // Keep overlay, replace content
        display.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;display:block;"><div class="av-overlay"><span>📷</span><p>Change</p></div>`;
    };
    reader.readAsDataURL(input.files[0]);
    document.getElementById('avatar-form').submit();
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
