<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Messages — MaaS Vendor</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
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
        html, body { height: 100%; font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); overflow: hidden; color: var(--text-main); }
        .shell { display: flex; height: 100vh; }

        .sidebar { width: 280px; flex-shrink: 0; background: var(--surface); display: flex; flex-direction: column; border-right: 1px solid var(--border); }
        .s-logo { display: flex; align-items: center; gap: 12px; padding: 20px 22px; border-bottom: 1px solid var(--border); flex-shrink: 0; }
        .s-logo-icon { width: 38px; height: 38px; border-radius: 11px; background: var(--primary); display: grid; place-items: center; font-size: 19px; color: #fff; flex-shrink: 0; }
        .s-logo-name { font-weight: 800; font-size: 18px; }
        .s-logo-sub  { font-size: 11px; color: var(--text-muted); }
        .s-nav { padding: 12px 16px; flex-shrink: 0; display: flex; flex-direction: column; gap: 4px; border-bottom: 1px solid var(--border); }
        .nav-item { display: flex; align-items: center; gap: 14px; padding: 12px 16px; border-radius: 12px; color: var(--text-muted); font-size: 14px; font-weight: 600; text-decoration: none; transition: all .2s; }
        .nav-item:hover { background: var(--bg); color: var(--text-main); }
        .nav-item.active { background: var(--primary); color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.2); }
        .nav-icon { font-size: 18px; width: 24px; text-align: center; opacity: 0.8; }
        .nav-item.active .nav-icon { opacity: 1; }
        .nav-badge { margin-left: auto; background: rgba(16,185,129,0.1); color: var(--primary); border-radius: 999px; font-size: 11px; font-weight: 700; padding: 2px 8px; }
        .nav-item.active .nav-badge { background: rgba(255,255,255,0.2); color: #fff; }
        
        .s-status-card { margin: 12px 16px; padding: 16px; border-radius: 14px; background: linear-gradient(145deg, #ECFDF5, #D1FAE5); border: 1px solid #A7F3D0; text-align: center; flex-shrink: 0; transition: all .3s; }
        .s-status-card.offline { background: linear-gradient(145deg, #F8FAFC, #F1F5F9); border-color: var(--border); }
        .s-status-icon { font-size: 32px; margin-bottom: 8px; }
        .s-status-title { font-size: 13px; font-weight: 700; color: var(--success); margin-bottom: 4px; }
        .s-status-card.offline .s-status-title { color: var(--text-muted); }
        .s-status-sub { font-size: 11px; color: var(--text-muted); line-height: 1.4; margin-bottom: 10px; }
        .btn-toggle { width: 100%; padding: 8px; border-radius: 8px; font-weight: 700; background: var(--danger); color: #fff; border: none; cursor: pointer; transition: all .2s; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; }
        .btn-toggle.offline { background: var(--primary); }

        .u-avatar { width: 38px; height: 38px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 15px; flex-shrink: 0; overflow: hidden; }
        .u-name { font-weight: 600; font-size: 13.5px; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .u-role { font-size: 11px; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .online-pill { display: flex; align-items: center; gap: 8px; padding: 6px 12px; border-radius: 999px; border: 1px solid #A7F3D0; background: var(--success-bg); font-size: 12px; font-weight: 600; color: var(--success); transition: all .3s; }
        .online-pill.offline { border-color: var(--border); background: var(--bg); color: var(--text-muted); }
        .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; }
        .dot.offline { background: var(--text-muted); animation: none; }
        .conv-header { padding: 16px 20px 12px; flex-shrink: 0; }
        .conv-title { font-size: 17px; font-weight: 800; margin-bottom: 12px; }
        .conv-search { display: flex; align-items: center; gap: 8px; background: var(--bg); border-radius: 10px; padding: 8px 12px; border: 1.5px solid transparent; transition: all .2s; }
        .conv-search:focus-within { border-color: var(--primary); background: #fff; }
        .conv-search input { border: none; outline: none; background: transparent; font-family: inherit; font-size: 13px; color: var(--text-main); flex: 1; }
        .conv-search input::placeholder { color: var(--text-muted); }
        .conv-list { flex: 1; overflow-y: auto; }
        .conv-item { display: flex; align-items: center; gap: 12px; padding: 13px 20px; cursor: pointer; transition: all .15s; border-left: 3px solid transparent; text-decoration: none; color: inherit; }
        .conv-item:hover  { background: var(--bg); }
        .conv-item.active { background: rgba(16,185,129,.07); border-left-color: var(--primary); }
        .conv-item + .conv-item { border-top: 1px solid #F8FAFC; }
        .ci-av { width: 46px; height: 46px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 18px; flex-shrink: 0; }
        .ci-name    { font-size: 13.5px; font-weight: 700; margin-bottom: 3px; }
        .ci-preview { font-size: 12px; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 140px; }
        .ci-meta  { margin-left: auto; text-align: right; flex-shrink: 0; }
        .ci-time  { font-size: 11px; color: var(--text-muted); margin-bottom: 4px; }
        .ci-badge { background: var(--primary); color: #fff; border-radius: 999px; font-size: 10px; font-weight: 700; padding: 2px 7px; display: inline-block; }
        .s-user { display: flex; align-items: center; gap: 10px; padding: 14px 20px; border-top: 1px solid var(--border); flex-shrink: 0; }
        .u-av { width: 34px; height: 34px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 13px; flex-shrink: 0; }

        .chat-main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .chat-topbar { display: flex; align-items: center; gap: 14px; padding: 14px 22px; background: var(--surface); border-bottom: 1px solid var(--border); flex-shrink: 0; box-shadow: 0 1px 4px rgba(0,0,0,.04); }
        .ctb-back { display: flex; align-items: center; gap: 6px; color: var(--text-muted); font-size: 13px; font-weight: 600; text-decoration: none; padding: 7px 14px; border-radius: 9px; border: 1px solid var(--border); transition: all .2s; }
        .ctb-back:hover { color: var(--primary); border-color: var(--primary); }
        .ctb-avatar { width: 42px; height: 42px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 17px; flex-shrink: 0; }
        .ctb-name { font-size: 16px; font-weight: 800; }
        .ctb-sub  { font-size: 12px; color: var(--text-muted); margin-top: 2px; display: flex; align-items: center; gap: 6px; }
        .ctb-live { width: 7px; height: 7px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; }
        @keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(16,185,129,.4)} 70%{box-shadow:0 0 0 5px rgba(16,185,129,0)} 100%{box-shadow:0 0 0 0 rgba(16,185,129,0)} }
        .ctb-actions { margin-left: auto; display: flex; gap: 8px; }
        .ctb-btn { width: 36px; height: 36px; border-radius: 10px; background: var(--bg); border: 1px solid var(--border); display: grid; place-items: center; font-size: 16px; cursor: pointer; text-decoration: none; transition: all .2s; }
        .ctb-btn:hover { background: rgba(16,185,129,.1); border-color: var(--primary); }
        .order-strip { display: flex; align-items: center; gap: 10px; padding: 9px 22px; background: rgba(16,185,129,.05); border-bottom: 1px solid rgba(16,185,129,.1); flex-shrink: 0; flex-wrap: wrap; }
        .os-lbl  { font-size: 12.5px; font-weight: 600; color: var(--text-muted); }
        .os-num  { color: var(--primary); font-weight: 800; font-size: 12.5px; }
        .os-sep  { color: var(--border); }
        .os-badge { padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
        .os-badge.pending    { background: #FFFBEB; color: #D97706; }
        .os-badge.accepted   { background: #EFF6FF; color: #2563EB; }
        .os-badge.on_the_way { background: #F5F3FF; color: #7C3AED; }
        .os-badge.delivered  { background: #ECFDF5; color: #059669; }
        .os-contact { font-size: 12.5px; font-weight: 600; color: var(--success); margin-left: auto; }

        .messages-area { flex: 1; overflow-y: auto; padding: 20px 22px; display: flex; flex-direction: column; gap: 2px; }
        .messages-area::-webkit-scrollbar { width: 5px; }
        .messages-area::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }
        .date-chip { text-align: center; margin: 14px 0 10px; }
        .date-chip span { background: rgba(255,255,255,.85); color: var(--text-muted); font-size: 11.5px; font-weight: 600; padding: 5px 14px; border-radius: 999px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .msg-block { display: flex; flex-direction: column; margin-bottom: 14px; }
        .msg-block.sent     { align-items: flex-end; }
        .msg-block.received { align-items: flex-start; }
        .msg-sender { font-size: 11.5px; font-weight: 700; color: var(--text-muted); margin-bottom: 5px; padding-left: 44px; }
        .msg-row { display: flex; align-items: flex-end; gap: 8px; margin-bottom: 2px; }
        .msg-row.sent { flex-direction: row-reverse; }
        .msg-av { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; font-size: 13px; font-weight: 700; color: #fff; flex-shrink: 0; }
        .msg-av.ghost { visibility: hidden; }
        .bubble { max-width: 460px; padding: 10px 15px; border-radius: 18px; font-size: 14px; line-height: 1.55; word-break: break-word; }
        .msg-block.received .bubble { background: #fff; color: var(--text-main); border-bottom-left-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .msg-block.sent     .bubble { background: var(--primary); color: #fff; border-bottom-right-radius: 4px; box-shadow: 0 2px 8px rgba(16,185,129,.25); }
        .msg-time { font-size: 10.5px; font-weight: 500; color: var(--text-muted); margin-top: 3px; }
        .msg-block.sent .msg-time     { text-align: right; padding-right: 40px; }
        .msg-block.received .msg-time { padding-left: 40px; }
        .chat-empty { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; text-align: center; padding: 40px; }
        .chat-empty-icon { width: 80px; height: 80px; border-radius: 50%; background: rgba(16,185,129,.1); display: grid; place-items: center; font-size: 36px; }
        .chat-empty h3 { font-size: 18px; font-weight: 800; }
        .chat-empty p  { font-size: 13.5px; color: var(--text-muted); max-width: 260px; line-height: 1.6; }
        .typing-wrap { padding: 0 22px 6px; display: none; }
        .typing-wrap.show { display: block; }
        .typing-bubble { background: #fff; border-radius: 18px 18px 18px 4px; padding: 12px 16px; display: inline-flex; gap: 5px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .td { width: 7px; height: 7px; border-radius: 50%; background: #CBD5E1; animation: td .8s infinite ease-in-out; }
        .td:nth-child(2) { animation-delay:.15s; }
        .td:nth-child(3) { animation-delay:.3s; }
        @keyframes td { 0%,100%{transform:translateY(0);opacity:.5} 50%{transform:translateY(-5px);opacity:1} }
        .input-zone { padding: 14px 20px; background: var(--surface); border-top: 1px solid var(--border); flex-shrink: 0; }
        .input-box { display: flex; align-items: flex-end; gap: 10px; background: #F0F2F5; border-radius: 14px; padding: 6px 6px 6px 16px; }
        .msg-input { flex: 1; border: none; outline: none; background: transparent; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; color: var(--text-main); resize: none; max-height: 120px; line-height: 1.5; padding: 6px 0; }
        .msg-input::placeholder { color: var(--text-muted); }
        .send-btn { width: 42px; height: 42px; border-radius: 12px; background: var(--primary); color: #fff; border: none; cursor: pointer; display: grid; place-items: center; flex-shrink: 0; transition: all .2s; box-shadow: 0 3px 10px rgba(16,185,129,.35); }
        .send-btn:hover    { background: var(--primary-hover); transform: scale(1.06); }
        .send-btn:disabled { background: #CBD5E1; box-shadow: none; cursor: not-allowed; transform: none; }
        .input-hint { font-size: 11px; color: var(--text-muted); text-align: center; margin-top: 8px; }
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
            <a href="{{ route('vendor.orders') }}" class="nav-item {{ request()->is('vendor/orders*') ? 'active' : '' }}"><span class="nav-icon">📋</span> Orders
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

        <div class="conv-header">
            <div class="conv-title">Customer Chats</div>
            <div class="conv-search">
                <span style="color:var(--text-muted);">🔍</span>
                <input type="text" placeholder="Search customers..." id="conv-search">
            </div>
        </div>

        <div class="conv-list">
            @php
                $vendor       = auth()->user()->vendor;
                $vendorOrders = \App\Models\Order::with(['user'])
                    ->where('vendor_id', $vendor->id)
                    ->latest()->get();
                $custColors = ['#3B82F6','#10B981','#F59E0B','#EC4899','#8B5CF6','#6366F1'];
            @endphp

            @if($vendorOrders->isEmpty())
            <div style="text-align:center;padding:32px 20px;color:var(--text-muted);">
                <div style="font-size:40px;margin-bottom:12px;">💬</div>
                <div style="font-weight:600;font-size:13px;">No orders yet</div>
            </div>
            @else
            @foreach($vendorOrders as $vo)
            @php
                $voUnread  = \App\Models\Message::where('order_id',$vo->id)->where('receiver_id',auth()->id())->where('is_read',false)->count();
                $lastMsg   = \App\Models\Message::where('order_id',$vo->id)->latest()->first();
                $custColor = $custColors[abs(crc32($vo->user->name)) % count($custColors)];
                $custInit  = strtoupper(substr($vo->user->name,0,1));
            @endphp
            <a href="{{ route('vendor.chat', $vo->id) }}" class="conv-item {{ $vo->id == $order->id ? 'active' : '' }}" data-name="{{ $vo->user->name }}" style="text-decoration:none;color:inherit;">
                <div class="ci-av" style="background:{{ $custColor }};font-size:16px;">{{ $custInit }}</div>
                <div style="flex:1;min-width:0;">
                    <div class="ci-name">{{ $vo->user->name }}</div>
                    <div class="ci-preview">
                        @if($lastMsg)
                            {{ $lastMsg->sender_id === auth()->id() ? 'You: ' : '' }}{{ $lastMsg->message }}
                        @else
                            #{{ $vo->order_number }}
                        @endif
                    </div>
                </div>
                <div class="ci-meta">
                    <div class="ci-time">{{ $lastMsg ? $lastMsg->created_at->format('h:i A') : $vo->created_at->format('M d') }}</div>
                    @if($voUnread > 0)<div><span class="ci-badge">{{ $voUnread }}</span></div>@endif
                </div>
            </a>
            @endforeach
            @endif
        </div>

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

    <!-- Chat main -->
    <div class="chat-main">

        @php $custColorMain = $custColors[abs(crc32($order->user->name)) % count($custColors)]; @endphp

        <div class="chat-topbar">
        <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>

            <a href="{{ route('vendor.orders') }}" class="ctb-back">← Orders</a>
            <div class="ctb-avatar" style="background:{{ $custColorMain }};">{{ strtoupper(substr($order->user->name,0,1)) }}</div>
            <div style="flex:1;">
                <div class="ctb-name">{{ $order->user->name }}</div>
                <div class="ctb-sub">
                    <span class="ctb-live"></span>
                    Customer @if($order->contact_number) · 📞 {{ $order->contact_number }} @endif
                </div>
            </div>
            <div class="ctb-actions">
                <a href="{{ route('vendor.orders') }}" class="ctb-btn" title="View Order">📋</a>
            </div>
        </div>

        <div class="order-strip">
            <span class="os-lbl">Order</span>
            <span class="os-num">#{{ $order->order_number }}</span>
            <span class="os-sep">·</span>
            <span class="os-badge {{ $order->status }}">{{ ucwords(str_replace('_',' ',$order->status)) }}</span>
            <span class="os-sep">·</span>
            <span class="os-lbl">Rs {{ number_format($order->total_amount,0) }}</span>
            @if($order->contact_number)
            <span class="os-contact">📞 {{ $order->contact_number }}</span>
            @endif
        </div>

        <div class="messages-area" id="messages-area">
            @if($messages->count() === 0)
            <div class="chat-empty">
                <div class="chat-empty-icon">💬</div>
                <h3>No messages yet</h3>
                <p>Reply to {{ $order->user->name }} about their order.</p>
            </div>
            @else
            @php $lastDate = null; $lastSenderId = null; @endphp
            @foreach($messages as $idx => $msg)
                @php
                    $isSent      = $msg->sender_id === auth()->id();
                    $dateKey     = $msg->created_at->format('Y-m-d');
                    $dateLabel   = $msg->created_at->isToday() ? 'Today' : ($msg->created_at->isYesterday() ? 'Yesterday' : $msg->created_at->format('M d, Y'));
                    $nextMsg     = $messages[$idx+1] ?? null;
                    $isLastInGrp = !$nextMsg || $nextMsg->sender_id !== $msg->sender_id;
                    $isFirstInGrp= $lastSenderId !== $msg->sender_id;
                @endphp
                @if($dateKey !== $lastDate)
                <div class="date-chip"><span>{{ $dateLabel }}</span></div>
                @php $lastDate = $dateKey; $lastSenderId = null; @endphp
                @endif
                @if($isFirstInGrp)
                <div class="msg-block {{ $isSent ? 'sent' : 'received' }}">
                    @if(!$isSent)<div class="msg-sender">{{ $msg->sender->name }}</div>@endif
                @endif
                    <div class="msg-row {{ $isSent ? 'sent' : 'received' }}">
                        @if(!$isSent)
                            @if($isLastInGrp)<div class="msg-av" style="background:{{ $custColorMain }};">{{ strtoupper(substr($msg->sender->name,0,1)) }}</div>
                            @else<div class="msg-av ghost"></div>@endif
                        @endif
                        <div class="bubble" id="msg-{{ $msg->id }}">{{ $msg->message }}</div>
                        @if($isSent)
                            @if($isLastInGrp)<div class="msg-av" style="background:#10B981;">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                            @else<div class="msg-av ghost"></div>@endif
                        @endif
                    </div>
                @if($isLastInGrp)
                    <div class="msg-time">{{ $msg->created_at->format('h:i A') }}</div>
                </div>
                @php $lastSenderId = null; @endphp
                @else
                @php $lastSenderId = $msg->sender_id; @endphp
                @endif
                @php if(!$isLastInGrp) $lastSenderId = $msg->sender_id; @endphp
            @endforeach
            @endif
        </div>

        <div class="typing-wrap" id="typing-wrap">
            <div class="typing-bubble">
                <div class="td"></div><div class="td"></div><div class="td"></div>
            </div>
        </div>

        <div class="input-zone">
            <div class="input-box">
                <textarea class="msg-input" id="msg-input"
                    placeholder="Reply to {{ $order->user->name }}..."
                    rows="1" maxlength="1000"
                    onkeydown="handleKey(event)"
                    oninput="autoGrow(this)"></textarea>
                <button class="send-btn" id="send-btn" onclick="sendMessage()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </button>
            </div>
            <div class="input-hint">Enter to send &nbsp;·&nbsp; Shift+Enter for new line</div>
        </div>
    </div>
</div>

<script>
const orderId       = {{ $order->id }};
const myId          = {{ auth()->id() }};
const myInitial     = '{{ strtoupper(substr(auth()->user()->name,0,1)) }}';
const custInitial   = '{{ strtoupper(substr($order->user->name,0,1)) }}';
const custColor     = '{{ $custColorMain }}';
const csrfToken     = document.querySelector('meta[name=csrf-token]').content;
let   lastMsgId     = {{ $messages->last()?->id ?? 0 }};

const area = document.getElementById('messages-area');
function scrollBottom(smooth=false) { area.scrollTo({ top: area.scrollHeight, behavior: smooth ? 'smooth' : 'auto' }); }
scrollBottom();

function autoGrow(el) { el.style.height='auto'; el.style.height=Math.min(el.scrollHeight,120)+'px'; }
function handleKey(e) { if(e.key==='Enter'&&!e.shiftKey){e.preventDefault();sendMessage();} }

document.getElementById('conv-search').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.conv-list a[data-name]').forEach(a => {
        a.style.display = (a.dataset.name||'').toLowerCase().includes(q) ? '' : 'none';
    });
});

function renderMessage(data, isSent) {
    const empty = area.querySelector('.chat-empty');
    if (empty) empty.remove();

    const block = document.createElement('div');
    block.className = `msg-block ${isSent ? 'sent' : 'received'}`;

    if (!isSent) {
        const sn = document.createElement('div');
        sn.className = 'msg-sender';
        sn.textContent = data.sender_name;
        block.appendChild(sn);
    }

    const row = document.createElement('div');
    row.className = `msg-row ${isSent ? 'sent' : 'received'}`;

    const av = document.createElement('div');
    av.className = 'msg-av';
    av.style.background = isSent ? '#10B981' : custColor;
    av.textContent = isSent ? myInitial : custInitial;

    const bubble = document.createElement('div');
    bubble.className = 'bubble';
    bubble.id = 'msg-' + data.id;
    bubble.textContent = data.message;

    if (!isSent) { row.appendChild(av); row.appendChild(bubble); }
    else          { row.appendChild(bubble); row.appendChild(av); }
    block.appendChild(row);

    const time = document.createElement('div');
    time.className = 'msg-time';
    time.textContent = data.created_at;
    block.appendChild(time);

    area.appendChild(block);
    scrollBottom(true);
}

async function sendMessage() {
    const input = document.getElementById('msg-input');
    const msg   = input.value.trim();
    if (!msg) return;

    const btn = document.getElementById('send-btn');
    btn.disabled = true;
    input.value  = '';
    input.style.height = 'auto';

    try {
        const res  = await fetch(`/vendor/orders/${orderId}/chat`, {
            method: 'POST',
            headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN':csrfToken, 'Accept':'application/json' },
            body: JSON.stringify({ message: msg })
        });
        if (!res.ok) { btn.disabled=false; return; }
        const data = await res.json();
        if (data.success) {
            if (!document.getElementById('msg-'+data.id)) renderMessage(data, true);
            lastMsgId = data.id;
        }
    } catch(e) { console.log('Send error:', e); }

    btn.disabled = false;
    input.focus();
}

@if(env('PUSHER_APP_KEY'))
try {
    const pusher  = new Pusher('{{ env("PUSHER_APP_KEY") }}', { cluster: '{{ env("PUSHER_APP_CLUSTER") }}' });
    const channel = pusher.subscribe('order.' + orderId);
    channel.bind('new.message', function(data) {
        if (data.sender_id !== myId && !document.getElementById('msg-' + data.id)) {
            document.getElementById('typing-wrap').classList.remove('show');
            renderMessage(data, false);
            lastMsgId = data.id;
        }
    });
} catch(e) {}
@endif

setInterval(async () => {
    try {
        const res  = await fetch(`/vendor/orders/${orderId}/chat/poll?last_id=${lastMsgId}`, {
            headers: { 'Accept':'application/json', 'X-CSRF-TOKEN':csrfToken }
        });
        if (!res.ok) return;
        const data = await res.json();
        if (data.messages?.length > 0) {
            data.messages.forEach(m => {
                if (!document.getElementById('msg-' + m.id)) {
                    renderMessage(m, m.sender_id === myId);
                    lastMsgId = m.id;
                }
            });
        }
    } catch(e) {}
}, 1000);

document.getElementById('msg-input').focus();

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
