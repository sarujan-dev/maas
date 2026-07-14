<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Products — MaaS Vendor</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        .sidebar { width: 260px; flex-shrink: 0; background: var(--surface); border-right: 1px solid var(--border); display: flex; flex-direction: column; }
        .s-logo { display: flex; align-items: center; gap: 12px; padding: 24px 28px; flex-shrink: 0; }
        .s-logo-icon { width: 40px; height: 40px; border-radius: 12px; background: var(--primary); display: grid; place-items: center; font-size: 20px; color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,.3); }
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
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { height: 72px; flex-shrink: 0; background: var(--surface); border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; }
        .topbar-title { font-size: 20px; font-weight: 800; }
        .btn-add { display: flex; align-items: center; gap: 8px; padding: 10px 20px; background: var(--primary); color: #fff; border-radius: 12px; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; border: none; transition: all .2s; box-shadow: 0 4px 12px rgba(16,185,129,.25); }
        .btn-add:hover { background: var(--primary-hover); transform: translateY(-1px); }

        /* Page */
        .page { flex: 1; overflow-y: auto; padding: 28px 32px; }

        /* Flash */
        .flash { border-radius: 12px; padding: 12px 16px; margin-bottom: 20px; font-size: 13.5px; font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .flash.success { background: var(--success-bg); color: var(--success); border: 1px solid #A7F3D0; }
        .flash.error   { background: #FEF2F2; color: var(--danger); border: 1px solid #FECACA; }

        /* Stats */
        .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
        .stat-box { background: var(--surface); border-radius: 16px; padding: 20px; border: 1px solid var(--border); display: flex; align-items: center; gap: 14px; }
        .stat-icon { width: 46px; height: 46px; border-radius: 13px; display: grid; place-items: center; font-size: 22px; flex-shrink: 0; }
        .stat-val { font-size: 24px; font-weight: 800; line-height: 1; margin-bottom: 3px; }
        .stat-lbl { font-size: 12px; color: var(--text-muted); font-weight: 500; }

        /* Bulk Add Form */
        .bulk-form { background: var(--surface); border-radius: 20px; border: 1px solid var(--border); padding: 24px; margin-bottom: 28px; display: none; }
        .bulk-form.show { display: block; }
        .bulk-form-title { font-size: 17px; font-weight: 800; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .product-rows { display: flex; flex-direction: column; gap: 12px; }
        .product-row { display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr 1fr auto; gap: 10px; align-items: start; background: var(--bg); border-radius: 12px; padding: 14px; border: 1px solid var(--border); transition: all .2s; }
        .product-row:hover { border-color: var(--primary); background: #F0FDF4; }
        .row-num { width: 26px; height: 26px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-size: 11px; font-weight: 700; flex-shrink: 0; margin-top: 8px; }
        .field-group { display: flex; flex-direction: column; gap: 4px; }
        .field-label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .4px; }
        .field-input { padding: 9px 12px; border: 1.5px solid var(--border); border-radius: 10px; font-family: inherit; font-size: 13.5px; color: var(--text-main); background: #fff; outline: none; transition: all .2s; width: 100%; }
        .field-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(16,185,129,.08); }
        .field-select { padding: 9px 12px; border: 1.5px solid var(--border); border-radius: 10px; font-family: inherit; font-size: 13.5px; color: var(--text-main); background: #fff; outline: none; cursor: pointer; width: 100%; }
        .field-select:focus { border-color: var(--primary); }
        .btn-remove-row { width: 34px; height: 34px; border-radius: 9px; background: #FEF2F2; color: var(--danger); border: 1px solid #FECACA; cursor: pointer; display: grid; place-items: center; font-size: 16px; margin-top: 20px; transition: all .2s; flex-shrink: 0; }
        .btn-remove-row:hover { background: var(--danger); color: #fff; }
        .bulk-actions { display: flex; align-items: center; gap: 12px; margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border); }
        .btn-add-row { display: flex; align-items: center; gap: 7px; padding: 9px 18px; background: var(--bg); border: 1.5px solid var(--border); border-radius: 10px; font-family: inherit; font-size: 13.5px; font-weight: 600; cursor: pointer; transition: all .2s; }
        .btn-add-row:hover { border-color: var(--primary); color: var(--primary); background: #F0FDF4; }
        .btn-save-all { display: flex; align-items: center; gap: 8px; padding: 11px 24px; background: var(--primary); color: #fff; border-radius: 12px; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; border: none; box-shadow: 0 4px 14px rgba(16,185,129,.25); transition: all .2s; }
        .btn-save-all:hover { background: var(--primary-hover); transform: translateY(-1px); }
        .btn-cancel { padding: 11px 20px; background: var(--bg); border: 1.5px solid var(--border); border-radius: 12px; font-family: inherit; font-size: 14px; font-weight: 600; cursor: pointer; color: var(--text-muted); transition: all .2s; }
        .btn-cancel:hover { border-color: var(--danger); color: var(--danger); }

        /* Products grid */
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; }

        /* Product card */
        .prod-card { background: var(--surface); border-radius: 18px; border: 1px solid var(--border); overflow: hidden; transition: all .2s; }
        .prod-card:hover { box-shadow: 0 8px 24px rgba(16,185,129,.1); border-color: rgba(16,185,129,.3); transform: translateY(-2px); }
        .prod-card.inactive { opacity: .6; border-style: dashed; }
        .pc-header { padding: 18px 20px 14px; display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .pc-icon { width: 64px; height: 64px; border-radius: 14px; background: var(--success-bg); display: grid; place-items: center; font-size: 28px; flex-shrink: 0; overflow: hidden; position: relative; cursor: pointer; border: 2px dashed var(--border); transition: all .2s; }
        .pc-icon:hover { border-color: var(--primary); }
        .pc-icon img { width: 100%; height: 100%; object-fit: cover; border-radius: 12px; }
        .pc-icon .upload-hint { position: absolute; inset: 0; background: rgba(16,185,129,.85); color: #fff; display: none; place-items: center; font-size: 20px; border-radius: 12px; }
        .pc-icon:hover .upload-hint { display: grid; }
        .pc-name { font-size: 15px; font-weight: 800; margin-bottom: 3px; line-height: 1.3; }
        .pc-unit { font-size: 12px; color: var(--text-muted); font-weight: 500; }
        .pc-toggle { width: 36px; height: 20px; border-radius: 999px; background: var(--border); cursor: pointer; border: none; position: relative; transition: all .3s; flex-shrink: 0; }
        .pc-toggle.on { background: var(--primary); }
        .pc-toggle::after { content: ''; position: absolute; left: 2px; top: 2px; width: 16px; height: 16px; border-radius: 50%; background: #fff; transition: all .3s; box-shadow: 0 1px 4px rgba(0,0,0,.2); }
        .pc-toggle.on::after { transform: translateX(16px); }
        .pc-price { padding: 0 20px 14px; font-size: 20px; font-weight: 800; color: var(--primary); }
        .pc-price span { font-size: 13px; font-weight: 500; color: var(--text-muted); }

        /* Quantity control */
        .pc-qty { padding: 0 20px 14px; }
        .qty-label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .4px; margin-bottom: 8px; }
        .qty-ctrl { display: flex; align-items: center; gap: 0; background: var(--bg); border-radius: 14px; border: 2px solid var(--border); overflow: hidden; }
        .qty-btn { width: 48px; height: 48px; border: none; background: transparent; cursor: pointer; font-size: 22px; font-weight: 700; color: var(--text-muted); transition: all .2s; display: grid; place-items: center; }
        .qty-btn:hover { background: var(--primary); color: #fff; }
        .qty-val { flex: 1; text-align: center; font-size: 17px; font-weight: 800; color: var(--text-main); padding: 10px 4px; border: none; background: transparent; outline: none; min-width: 52px; }
        .qty-badge { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 600; margin-top: 6px; }
        .qty-badge.in-stock { color: var(--success); }
        .qty-badge.low-stock { color: var(--warning); }
        .qty-badge.out-stock { color: var(--danger); }

        /* Note */
        .pc-note { padding: 0 20px 14px; font-size: 12.5px; color: var(--text-muted); font-style: italic; line-height: 1.5; }

        /* Card actions */
        .pc-actions { padding: 12px 20px; border-top: 1px solid var(--border); display: flex; gap: 8px; background: var(--bg); }
        .pc-btn { flex: 1; padding: 8px; border-radius: 9px; font-family: inherit; font-size: 12.5px; font-weight: 700; cursor: pointer; border: 1px solid transparent; transition: all .2s; text-align: center; text-decoration: none; display: block; }
        .pc-btn-edit   { background: var(--info-bg); color: var(--info); border-color: #BFDBFE; }
        .pc-btn-edit:hover { background: var(--info); color: #fff; }
        .pc-btn-delete { background: #FEF2F2; color: var(--danger); border-color: #FECACA; }
        .pc-btn-delete:hover { background: var(--danger); color: #fff; }

        /* Empty state */
        .empty { text-align: center; padding: 80px 20px; color: var(--text-muted); grid-column: 1/-1; }
        .empty .ei { font-size: 56px; margin-bottom: 16px; }
        .empty h3 { font-size: 18px; font-weight: 700; color: var(--text-main); margin-bottom: 8px; }

        /* Edit modal */
        .modal-overlay { position: fixed; inset: 0; background: rgba(15,23,42,.3); backdrop-filter: blur(6px); z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .modal-box { background: var(--surface); border-radius: 24px; padding: 32px; width: 100%; max-width: 480px; box-shadow: 0 20px 60px rgba(15,23,42,.15); }
        .modal-title { font-size: 18px; font-weight: 800; margin-bottom: 24px; }
        .modal-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .modal-grid .full { grid-column: 1/-1; }
        .modal-actions { display: flex; gap: 10px; margin-top: 24px; }
        .btn-modal-save { flex: 1; padding: 12px; background: var(--primary); color: #fff; border: none; border-radius: 12px; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; }
        .btn-modal-cancel { padding: 12px 20px; background: var(--bg); border: 1.5px solid var(--border); border-radius: 12px; font-family: inherit; font-size: 14px; font-weight: 600; cursor: pointer; color: var(--text-muted); }

        /* Search */
        .search-bar { display: flex; align-items: center; gap: 8px; background: var(--bg); border: 1.5px solid var(--border); border-radius: 12px; padding: 9px 14px; margin-bottom: 20px; max-width: 340px; transition: all .2s; }
        .search-bar:focus-within { border-color: var(--primary); background: #fff; }
        .search-bar input { border: none; outline: none; background: transparent; font-family: inherit; font-size: 13.5px; color: var(--text-main); flex: 1; }
        .search-bar input::placeholder { color: var(--text-muted); }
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

            <div class="topbar-title">📦 Products & Inventory</div>
            <div class="topbar-right" style="display:flex;align-items:center;gap:16px;">
                <!-- Online/Offline pill -->
                <div class="online-pill {{ $isOnline ? '' : 'offline' }}" id="topbar-pill">
                    <div class="dot {{ $isOnline ? '' : 'offline' }}" id="tp-dot"></div>
                    <span id="tp-label">{{ $isOnline ? 'Online' : 'Offline' }}</span>
                </div>
                <button class="btn-add" onclick="toggleBulkForm()">
                    <span style="font-size:18px;">+</span> Add Products
                </button>
            </div>
        </header>

        <div class="page">

            @if(session('success'))
            <div class="flash success">✅ {{ session('success') }}</div>
            @endif
            @if($errors->any())
            <div class="flash error">⚠️ {{ $errors->first() }}</div>
            @endif

            @php $vendor = auth()->user()->vendor; @endphp

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-icon" style="background:var(--success-bg);">📦</div>
                    <div>
                        <div class="stat-val" style="color:var(--success);">{{ $products->count() }}</div>
                        <div class="stat-lbl">Total Products</div>
                    </div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon" style="background:var(--info-bg);">✅</div>
                    <div>
                        <div class="stat-val" style="color:var(--info);">{{ $products->where('is_available', true)->count() }}</div>
                        <div class="stat-lbl">Available</div>
                    </div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon" style="background:var(--warning-bg);">⚠️</div>
                    <div>
                        <div class="stat-val" style="color:var(--warning);">{{ $products->where('stock_quantity', '<=', 5)->where('stock_quantity', '>', 0)->count() }}</div>
                        <div class="stat-lbl">Low Stock</div>
                    </div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon" style="background:#FEF2F2;">🚫</div>
                    <div>
                        <div class="stat-val" style="color:var(--danger);">{{ $products->where('stock_quantity', 0)->count() }}</div>
                        <div class="stat-lbl">Out of Stock</div>
                    </div>
                </div>
            </div>

            <!-- Bulk Add Form -->
            <div class="bulk-form" id="bulk-form">
                <div class="bulk-form-title">
                    ➕ Add Multiple Products
                    <span style="font-size:13px;font-weight:500;color:var(--text-muted);">Fill in each product row and save all at once</span>
                </div>
                <form method="POST" action="{{ route('vendor.products.store') }}" id="bulk-product-form">
                    @csrf
                    <div class="product-rows" id="product-rows">
                        <!-- Row template via JS -->
                    </div>
                    <div class="bulk-actions">
                        <button type="button" class="btn-add-row" onclick="addProductRow()">➕ Add Another Row</button>
                        <button type="submit" class="btn-save-all">💾 Save All Products</button>
                        <button type="button" class="btn-cancel" onclick="toggleBulkForm()">Cancel</button>
                    </div>
                </form>
            </div>

            <!-- Search -->
            <div class="search-bar">
                <span style="color:var(--text-muted);">🔍</span>
                <input type="text" placeholder="Search products..." id="product-search" oninput="filterProducts(this.value)">
            </div>

            <!-- Products Grid -->
            <div class="products-grid" id="products-grid">
                @forelse($products as $product)
                <div class="prod-card {{ !$product->is_available ? 'inactive' : '' }}" data-name="{{ strtolower($product->name) }}" data-id="{{ $product->id }}">
                    <div class="pc-header">
                        <div class="pc-icon" onclick="triggerUpload({{ $product->id }})" title="Click to upload photo">
    @if($product->product_image)
        <img src="{{ asset('products/' . $product->product_image) }}" alt="{{ $product->name }}">
    @else
        @php
            $emoji = match(true) {
                str_contains(strtolower($product->name), 'fish')   => '🐟',
                str_contains(strtolower($product->name), 'milk')   => '🥛',
                str_contains(strtolower($product->name), 'egg')    => '🥚',
                str_contains(strtolower($product->name), 'bread')  => '🍞',
                str_contains(strtolower($product->name), 'vegeta') => '🥦',
                str_contains(strtolower($product->name), 'rice')   => '🍚',
                str_contains(strtolower($product->name), 'ice')    => '🍦',
                default => '📦'
            };
        @endphp
        {{ $emoji }}
    @endif
    <div class="upload-hint">📷</div>
    <input type="file" id="img-{{ $product->id }}" accept="image/*" style="display:none" onchange="uploadImage({{ $product->id }}, this)">
</div>
                        <div style="flex:1;min-width:0;">
                            <div class="pc-name">{{ $product->name }}</div>
                            <div class="pc-unit">per {{ $product->unit }}</div>
                        </div>
                        <!-- Toggle availability -->
                        <form method="POST" action="{{ route('vendor.products.toggle', $product->id) }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="pc-toggle {{ $product->is_available ? 'on' : '' }}" title="{{ $product->is_available ? 'Click to hide' : 'Click to show' }}"></button>
                        </form>
                    </div>

                    <div class="pc-price">Rs {{ number_format($product->price) }} <span>/{{ $product->unit }}</span></div>

                    <!-- Quantity control -->
                    <div class="pc-qty">
                        <div class="qty-label">Stock Quantity</div>
                        <div class="qty-ctrl">
                            <button class="qty-btn" onclick="adjustQty({{ $product->id }}, -1)">−</button>
                            <input class="qty-val" id="qty-{{ $product->id }}" type="number" value="{{ $product->stock_quantity ?? 0 }}" min="0" onchange="saveQty({{ $product->id }}, this.value)">
                            <button class="qty-btn" onclick="adjustQty({{ $product->id }}, 1)">+</button>
                        </div>
                        @php $qty = $product->stock_quantity ?? 0; @endphp
                        <div class="qty-badge {{ $qty > 5 ? 'in-stock' : ($qty > 0 ? 'low-stock' : 'out-stock') }}" id="qty-badge-{{ $product->id }}">
                            @if($qty > 5) ✅ In Stock ({{ $qty }})
                            @elseif($qty > 0) ⚠️ Low Stock ({{ $qty }})
                            @else 🚫 Out of Stock
                            @endif
                        </div>
                    </div>

                    @if($product->note)
                    <div class="pc-note">📝 {{ $product->note }}</div>
                    @endif

                    <div class="pc-actions">
                        <button class="pc-btn pc-btn-edit" onclick="openEdit({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $product->unit }}', {{ $product->stock_quantity ?? 0 }}, '{{ addslashes($product->note ?? '') }}')">✏️ Edit</button>
                        <form method="POST" action="{{ route('vendor.products.destroy', $product->id) }}" onsubmit="return confirm('Delete {{ $product->name }}?')" style="flex:1;">
                            @csrf @method('DELETE')
                            <button type="submit" class="pc-btn pc-btn-delete">🗑️ Delete</button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="empty">
                    <div class="ei">📦</div>
                    <h3>No products yet</h3>
                    <p style="font-size:14px;margin-top:6px;">Click "Add Products" above to get started!</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="edit-modal" style="display:none;">
    <div class="modal-box">
        <div class="modal-title">✏️ Edit Product</div>
        <form method="POST" id="edit-form">
            @csrf @method('PUT')
            <div class="modal-grid">
                <div class="field-group full">
                    <div class="field-label">Product Name</div>
                    <input class="field-input" type="text" name="name" id="edit-name" required>
                </div>
                <div class="field-group">
                    <div class="field-label">Price (Rs)</div>
                    <input class="field-input" type="number" name="price" id="edit-price" min="0" step="0.01" required>
                </div>
                <div class="field-group">
                    <div class="field-label">Unit</div>
                    <select class="field-select" name="unit" id="edit-unit">
                        <option value="kg">kg</option>
                        <option value="piece">piece</option>
                        <option value="g">g</option>
                        <option value="litre">litre</option>
                        <option value="dozen">dozen</option>
                        <option value="packet">packet</option>
                        <option value="bunch">bunch</option>
                        <option value="box">box</option>
                    </select>
                </div>
                <div class="field-group">
                    <div class="field-label">Stock Quantity</div>
                    <input class="field-input" type="number" name="stock_quantity" id="edit-qty" min="0">
                </div>
                <div class="field-group full">
                    <div class="field-label">Note (optional)</div>
                    <input class="field-input" type="text" name="note" id="edit-note" placeholder="e.g. Fresh today, limited stock...">
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-modal-cancel" onclick="closeEdit()">Cancel</button>
                <button type="submit" class="btn-modal-save">💾 Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
const csrfToken = document.querySelector('meta[name=csrf-token]').content;
let rowCount = 0;

// ── Toggle bulk form ──
function toggleBulkForm() {
    const form = document.getElementById('bulk-form');
    form.classList.toggle('show');
    if (form.classList.contains('show') && rowCount === 0) {
        addProductRow();
        addProductRow();
    }
}

// ── Add product row ──
function addProductRow() {
    rowCount++;
    const rows = document.getElementById('product-rows');
    const div  = document.createElement('div');
    div.className = 'product-row';
    div.id = 'row-' + rowCount;
    div.innerHTML = `
        <div style="display:flex;align-items:center;gap:10px;">
            <div class="row-num">${rowCount}</div>
            <div class="field-group" style="flex:1;">
                <div class="field-label">Product Name *</div>
                <input class="field-input" type="text" name="products[${rowCount}][name]" placeholder="e.g. Fresh Fish" required>
            </div>
        </div>
        <div class="field-group">
            <div class="field-label">Price (Rs) *</div>
            <input class="field-input" type="number" name="products[${rowCount}][price]" placeholder="0.00" min="0" step="0.01" required>
        </div>
        <div class="field-group">
            <div class="field-label">Unit *</div>
            <select class="field-select" name="products[${rowCount}][unit]">
                <option value="kg">kg</option>
                <option value="piece">piece</option>
                <option value="g">g</option>
                <option value="litre">litre</option>
                <option value="dozen">dozen</option>
                <option value="packet">packet</option>
                <option value="bunch">bunch</option>
                <option value="box">box</option>
            </select>
        </div>
        <div class="field-group">
            <div class="field-label">Stock Qty</div>
            <input class="field-input" type="number" name="products[${rowCount}][stock_quantity]" placeholder="e.g. 50" min="0" value="0">
        </div>
        <div class="field-group">
            <div class="field-label">Note (optional)</div>
            <input class="field-input" type="text" name="products[${rowCount}][note]" placeholder="e.g. Fresh today">
        </div>
        <button type="button" class="btn-remove-row" onclick="removeRow('row-${rowCount}')" title="Remove">✕</button>
    `;
    rows.appendChild(div);
    div.querySelector('input[type=text]').focus();
}

function removeRow(id) {
    const row = document.getElementById(id);
    if (row) row.remove();
}

// ── Search ──
function filterProducts(q) {
    q = q.toLowerCase();
    document.querySelectorAll('.prod-card').forEach(card => {
        card.style.display = card.dataset.name.includes(q) ? '' : 'none';
    });
}

// ── Quantity control ──
function adjustQty(id, delta) {
    const input = document.getElementById('qty-' + id);
    const val   = Math.max(0, parseInt(input.value || 0) + delta);
    input.value = val;
    saveQty(id, val);
}

async function saveQty(id, val) {
    val = Math.max(0, parseInt(val) || 0);
    document.getElementById('qty-' + id).value = val;

    // Update badge
    const badge = document.getElementById('qty-badge-' + id);
    if (badge) {
        if (val > 5)      { badge.className = 'qty-badge in-stock';  badge.textContent = `✅ In Stock (${val})`; }
        else if (val > 0) { badge.className = 'qty-badge low-stock'; badge.textContent = `⚠️ Low Stock (${val})`; }
        else              { badge.className = 'qty-badge out-stock';  badge.textContent = '🚫 Out of Stock'; }
    }

    try {
        await fetch(`/vendor/products/${id}/quantity`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ quantity: val })
        });
    } catch(e) { console.log('Qty update error:', e); }
}

// ── Edit modal ──
function openEdit(id, name, price, unit, qty, note) {
    document.getElementById('edit-form').action = `/vendor/products/${id}`;
    document.getElementById('edit-name').value  = name;
    document.getElementById('edit-price').value = price;
    document.getElementById('edit-unit').value  = unit;
    document.getElementById('edit-qty').value   = qty;
    document.getElementById('edit-note').value  = note;
    document.getElementById('edit-modal').style.display = 'flex';
}
function closeEdit() {
    document.getElementById('edit-modal').style.display = 'none';
}
document.getElementById('edit-modal').addEventListener('click', function(e) {
    if (e.target === this) closeEdit();
});
function triggerUpload(id) {
    document.getElementById('img-' + id).click();
}

async function uploadImage(id, input) {
    if (!input.files[0]) return;
    const formData = new FormData();
    formData.append('image', input.files[0]);
    formData.append('_token', csrfToken);

    try {
        const res  = await fetch(`/vendor/products/${id}/image`, {
            method: 'POST',
            body: formData
        });
        const data = await res.json();
        if (data.success) {
            // Update the icon to show the uploaded image
            const icon = input.closest('.pc-icon');
            icon.innerHTML = `<img src="${data.image}" alt="product"><div class="upload-hint">📷</div><input type="file" id="img-${id}" accept="image/*" style="display:none" onchange="uploadImage(${id}, this)">`;
            showToast('✅ Photo uploaded!');
        } else {
            showToast('Upload failed');
        }
    } catch(e) { showToast('Upload error'); }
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
