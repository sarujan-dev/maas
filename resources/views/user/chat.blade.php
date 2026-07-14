<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Messages — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #10B981; --primary-hover: #059669;
            --bg: #F0F2F5; --surface: #FFFFFF;
            --text-main: #0F172A; --text-muted: #64748B;
            --border: #E2E8F0; --success: #10B981;
            --danger: #EF4444;
        }
        html, body { height: 100%; font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); overflow: hidden; color: var(--text-main); }
        .shell { display: flex; height: 100vh; }

        /* ── Sidebar ── */
        .sidebar { width: 280px; flex-shrink: 0; background: var(--surface); display: flex; flex-direction: column; border-right: 1px solid var(--border); }

        .s-logo { display: flex; align-items: center; gap: 12px; padding: 20px 22px; border-bottom: 1px solid var(--border); flex-shrink: 0; }
        .s-logo-icon { width: 38px; height: 38px; border-radius: 11px; background: var(--primary); display: grid; place-items: center; font-size: 19px; color: #fff; flex-shrink: 0; }
        .s-logo-name { font-weight: 800; font-size: 18px; }
        .s-logo-sub  { font-size: 11px; color: var(--text-muted); }

        .s-nav { padding: 8px 12px; border-bottom: 1px solid var(--border); flex-shrink: 0; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 10px 14px; border-radius: 10px; color: var(--text-muted); font-size: 13.5px; font-weight: 600; text-decoration: none; transition: all .15s; }
        .nav-item:hover  { background: var(--bg); color: var(--text-main); }
        .nav-item.active { background: rgba(16,185,129,.1); color: var(--primary); }
        .nav-icon { font-size: 16px; width: 20px; text-align: center; flex-shrink: 0; }
        .nav-badge { margin-left: auto; background: var(--danger); color: #fff; border-radius: 999px; font-size: 10px; font-weight: 700; padding: 2px 7px; }

        /* Conversations */
        .conv-header { padding: 16px 20px 12px; flex-shrink: 0; }
        .conv-title { font-size: 17px; font-weight: 800; margin-bottom: 12px; }
        .conv-search { display: flex; align-items: center; gap: 8px; background: var(--bg); border-radius: 10px; padding: 8px 12px; border: 1.5px solid transparent; transition: all .2s; }
        .conv-search:focus-within { border-color: var(--primary); background: #fff; }
        .conv-search input { border: none; outline: none; background: transparent; font-family: inherit; font-size: 13px; color: var(--text-main); flex: 1; }
        .conv-search input::placeholder { color: var(--text-muted); }

        .conv-list { flex: 1; overflow-y: auto; }
        .conv-item { display: flex; align-items: center; gap: 12px; padding: 13px 20px; cursor: pointer; transition: all .15s; border-left: 3px solid transparent; text-decoration: none; color: inherit; }
        .conv-item:hover  { background: var(--bg); }
        .conv-item.active { background: rgba(99,102,241,.07); border-left-color: var(--primary); }
        .conv-item + .conv-item { border-top: 1px solid #F8FAFC; }
        .ci-av { width: 46px; height: 46px; border-radius: 50%; display: grid; place-items: center; font-size: 21px; flex-shrink: 0; position: relative; border: 2px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .ci-online { position: absolute; bottom: 1px; right: 1px; width: 12px; height: 12px; border-radius: 50%; background: var(--success); border: 2px solid var(--surface); }
        .ci-name    { font-size: 13.5px; font-weight: 700; margin-bottom: 3px; }
        .ci-preview { font-size: 12px; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; }
        .ci-meta  { margin-left: auto; text-align: right; flex-shrink: 0; }
        .ci-time  { font-size: 11px; color: var(--text-muted); margin-bottom: 4px; }
        .ci-badge { background: var(--primary); color: #fff; border-radius: 999px; font-size: 10px; font-weight: 700; padding: 2px 7px; display: inline-block; }

        .s-user { display: flex; align-items: center; gap: 10px; padding: 14px 20px; border-top: 1px solid var(--border); flex-shrink: 0; }
        .u-av   { width: 34px; height: 34px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 13px; flex-shrink: 0; }
        .u-name { font-weight: 600; font-size: 13px; }
        .u-role { font-size: 11px; color: var(--text-muted); }

        /* ── No chat selected ── */
        .no-chat { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 16px; text-align: center; padding: 40px; background: var(--bg); }
        .no-chat-icon { width: 90px; height: 90px; border-radius: 50%; background: rgba(99,102,241,.1); display: grid; place-items: center; font-size: 42px; }
        .no-chat h3 { font-size: 22px; font-weight: 800; }
        .no-chat p  { font-size: 14px; color: var(--text-muted); max-width: 300px; line-height: 1.6; }

        /* ── Main chat ── */
        .chat-main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }

        .chat-topbar { display: flex; align-items: center; gap: 14px; padding: 14px 22px; background: linear-gradient(135deg, var(--primary), var(--primary-hover)); border-bottom: none; flex-shrink: 0; box-shadow: 0 1px 4px rgba(0,0,0,.04); }
        .ctb-back { display: flex; align-items: center; gap: 6px; color: #fff; font-size: 13px; font-weight: 600; text-decoration: none; padding: 7px 14px; border-radius: 9px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); transition: all .2s; }
        .ctb-back:hover { color: #fff; border-color: #fff; background: rgba(255,255,255,0.2); }
        .ctb-avatar { width: 42px; height: 42px; border-radius: 50%; display: grid; place-items: center; font-size: 20px; flex-shrink: 0; border: 2px solid rgba(255,255,255,0.2); }
        .ctb-name { font-size: 16px; font-weight: 800; color: #fff; }
        .ctb-sub  { font-size: 12px; color: rgba(255,255,255,0.85); margin-top: 2px; display: flex; align-items: center; gap: 6px; }
        .ctb-live { width: 7px; height: 7px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; }
        @keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(16,185,129,.4)} 70%{box-shadow:0 0 0 5px rgba(16,185,129,0)} 100%{box-shadow:0 0 0 0 rgba(16,185,129,0)} }
        .ctb-actions { margin-left: auto; display: flex; gap: 8px; }
        .ctb-btn { width: 36px; height: 36px; border-radius: 10px; background: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.2); display: grid; place-items: center; font-size: 16px; cursor: pointer; text-decoration: none; transition: all .2s; }
        .ctb-btn:hover { background: rgba(255,255,255,0.2); border-color: #fff; }

        .order-strip { display: flex; align-items: center; gap: 10px; padding: 9px 22px; background: rgba(16,185,129,.05); border-bottom: 1px solid rgba(16,185,129,.1); flex-shrink: 0; flex-wrap: wrap; }
        .os-lbl  { font-size: 12.5px; font-weight: 600; color: var(--text-muted); }
        .os-num  { color: var(--primary); font-weight: 800; font-size: 12.5px; }
        .os-sep  { color: var(--border); }
        .os-badge { padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
        .os-badge.pending    { background: #FFFBEB; color: #D97706; }
        .os-badge.accepted   { background: #ECFDF5; color: #10B981; }
        .os-badge.on_the_way { background: #F5F3FF; color: #7C3AED; }
        .os-badge.delivered  { background: #ECFDF5; color: #059669; }
        .os-badge.cancelled  { background: #FEF2F2; color: #DC2626; }
        .os-track { margin-left: auto; background: var(--primary); color: #fff; padding: 5px 14px; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; }

        /* Messages */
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
        .msg-block.sent     .bubble { background: var(--primary); color: #fff; border-bottom-right-radius: 4px; box-shadow: 0 2px 8px rgba(99,102,241,.25); }
        .msg-time { font-size: 10.5px; font-weight: 500; color: var(--text-muted); margin-top: 3px; }
        .msg-block.sent .msg-time     { text-align: right; padding-right: 40px; }
        .msg-block.received .msg-time { padding-left: 40px; }

        .chat-empty { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; text-align: center; padding: 40px; }
        .chat-empty-icon { width: 80px; height: 80px; border-radius: 50%; background: rgba(99,102,241,.1); display: grid; place-items: center; font-size: 36px; }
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
        .send-btn { width: 42px; height: 42px; border-radius: 12px; background: var(--primary); color: #fff; border: none; cursor: pointer; display: grid; place-items: center; flex-shrink: 0; transition: all .2s; box-shadow: 0 3px 10px rgba(99,102,241,.35); }
        .send-btn:hover    { background: var(--primary-hover); transform: scale(1.06); }
        .send-btn:disabled { background: #CBD5E1; box-shadow: none; cursor: not-allowed; transform: none; }
        .input-hint { font-size: 11px; color: var(--text-muted); text-align: center; margin-top: 8px; }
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
            <a href="{{ route('user.home') }}" class="nav-item">
                <span class="nav-icon">🏠</span> Home
            </a>
            <a href="{{ route('user.orders') }}" class="nav-item">
                <span class="nav-icon">🛍️</span> My Orders
            </a>
            <a href="{{ route('user.chat.history') }}" class="nav-item active">
                <span class="nav-icon">💬</span> Messages
                @php $msgCount = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count(); @endphp
                @if($msgCount > 0)<span class="nav-badge badge-red">{{ $msgCount }}</span>@endif
            </a>
            <a href="{{ route('user.chatbot.view') }}" class="nav-item">
                <span class="nav-icon">🤖</span> AI Chatbot
            </a>
            <a href="{{ route('user.cart') }}" class="nav-item">
                <span class="nav-icon">🛒</span> Cart
            </a>
            <a href="{{ route('user.profile') }}" class="nav-item">
                <span class="nav-icon">👤</span> Profile
            </a>
        </nav>

        <div class="conv-header">
            <div class="conv-title">Messages</div>
            <div class="conv-search">
                <span style="color:var(--text-muted);">🔍</span>
                <input type="text" placeholder="Search conversations..." id="conv-search">
            </div>
        </div>

        <div class="conv-list">
            @php
                $myOrders = \App\Models\Order::with(['vendor.category'])
                    ->where('user_id', auth()->id())
                    ->latest()->get();
            @endphp

            @if($myOrders->isEmpty())
            <div style="text-align:center;padding:32px 20px;color:var(--text-muted);">
                <div style="font-size:40px;margin-bottom:12px;">💬</div>
                <div style="font-weight:600;font-size:13px;">No conversations yet</div>
                <div style="font-size:12px;margin-top:4px;">Place an order to start chatting!</div>
            </div>
            @else
            @foreach($myOrders as $oo)
            @php
                $ooUnread = \App\Models\Message::where('order_id',$oo->id)->where('receiver_id',auth()->id())->where('is_read',false)->count();
                $lastMsg  = \App\Models\Message::where('order_id',$oo->id)->latest()->first();
                $catColor = match($oo->vendor->category->slug ?? '') {
                    'fish'=>'#3B82F6','vegetables'=>'#10B981','bakery'=>'#F59E0B',
                    'ice-cream'=>'#EC4899','garbage'=>'#8B5CF6',default=>'#10B981'
                };
            @endphp
            <a href="{{ route('user.chat', $oo->id) }}" class="conv-item {{ $oo->id == $order->id ? 'active' : '' }}" data-name="{{ $oo->vendor->business_name }}" style="text-decoration:none;color:inherit;">
                <div class="ci-av" style="background:{{ $catColor }}22;">
                    {{ $oo->vendor->category->emoji ?? '🚐' }}
                    <div class="ci-online"></div>
                </div>
                <div style="flex:1;min-width:0;">
                    <div class="ci-name">{{ $oo->vendor->business_name }}</div>
                    <div class="ci-preview">
                        @if($lastMsg)
                            {{ $lastMsg->sender_id === auth()->id() ? 'You: ' : '' }}{{ $lastMsg->message }}
                        @else
                            Order #{{ $oo->order_number }}
                        @endif
                    </div>
                </div>
                <div class="ci-meta">
                    <div class="ci-time">{{ $lastMsg ? $lastMsg->created_at->format('h:i A') : $oo->created_at->format('M d') }}</div>
                    @if($ooUnread > 0)<div><span class="ci-badge">{{ $ooUnread }}</span></div>@endif
                </div>
            </a>
            @endforeach
            @endif
        </div>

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
                    onmouseout="this.style.background:#FEF2F2;this.style.color='#EF4444';">
                    🚪 Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- ── CHAT MAIN ── -->
    <div class="chat-main">

        <!-- Top bar -->
        <div class="chat-topbar">
        <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>

            <a href="{{ route('user.orders.track', $order->id) }}" class="ctb-back">← Back</a>
            @php
                $catColor = match($order->vendor->category->slug ?? '') {
                    'fish'=>'#3B82F6','vegetables'=>'#10B981','bakery'=>'#F59E0B',
                    'ice-cream'=>'#EC4899','garbage'=>'#8B5CF6',default=>'#10B981'
                };
            @endphp
            <div class="ctb-avatar" style="background:{{ $catColor }}22;">{{ $order->vendor->category->emoji ?? '🚐' }}</div>
            <div style="flex:1;">
                <div class="ctb-name">{{ $order->vendor->business_name }}</div>
                <div class="ctb-sub">
                    <span class="ctb-live"></span>
                    Online · {{ $order->vendor->category->name }} · {{ $order->vendor->user->name }}
                </div>
            </div>
            <div class="ctb-actions">
                <a href="{{ route('user.orders.track', $order->id) }}" class="ctb-btn" title="Track Order">📍</a>
                <a href="{{ route('user.vendor', $order->vendor_id) }}" class="ctb-btn" title="Order Again">🛒</a>
            </div>
        </div>

        <!-- Order strip -->
        <div class="order-strip">
            <span class="os-lbl">Order</span>
            <span class="os-num">#{{ $order->order_number }}</span>
            <span class="os-sep">·</span>
            <span class="os-badge {{ $order->status }}">{{ ucwords(str_replace('_',' ',$order->status)) }}</span>
            <span class="os-sep">·</span>
            <span class="os-lbl">Rs {{ number_format($order->total_amount,0) }}</span>
            @if(in_array($order->status,['accepted','on_the_way']))
            <a href="{{ route('user.orders.track', $order->id) }}" class="os-track">📍 Track Live</a>
            @endif
        </div>

        <!-- Messages -->
        <div class="messages-area" id="messages-area">
            @if($messages->count() === 0)
            <div class="chat-empty">
                <div class="chat-empty-icon">💬</div>
                <h3>Start the conversation</h3>
                <p>Send a message to {{ $order->vendor->business_name }} about your order.</p>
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
                            @if($isLastInGrp)<div class="msg-av" style="background:{{ $catColor }};">{{ strtoupper(substr($msg->sender->name,0,1)) }}</div>
                            @else<div class="msg-av ghost"></div>@endif
                        @endif
                        <div class="bubble" id="msg-{{ $msg->id }}">{{ $msg->message }}</div>
                        @if($isSent)
                            @if($isLastInGrp)<div class="msg-av" style="background:var(--primary);">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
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

        <!-- Typing -->
        <div class="typing-wrap" id="typing-wrap">
            <div class="typing-bubble">
                <div class="td"></div><div class="td"></div><div class="td"></div>
            </div>
        </div>

        <!-- Input -->
        <div class="input-zone">
            <div class="input-box">
                <textarea class="msg-input" id="msg-input"
                    placeholder="Message {{ $order->vendor->business_name }}..."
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
const vendorColor   = '{{ $catColor }}';
const vendorInitial = '{{ strtoupper(substr($order->vendor->user->name,0,1)) }}';
const csrfToken     = document.querySelector('meta[name=csrf-token]').content;
let   lastMsgId     = {{ $messages->last()?->id ?? 0 }};

const area = document.getElementById('messages-area');
function scrollBottom(smooth=false) { area.scrollTo({ top: area.scrollHeight, behavior: smooth ? 'smooth' : 'auto' }); }
scrollBottom();

function autoGrow(el) { el.style.height='auto'; el.style.height=Math.min(el.scrollHeight,120)+'px'; }
function handleKey(e) { if(e.key==='Enter'&&!e.shiftKey){e.preventDefault();sendMessage();} }

// Search conversations
document.getElementById('conv-search').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#conv-list a, .conv-list a').forEach(a => {
        const name = (a.dataset.name || '').toLowerCase();
        a.style.display = name.includes(q) ? '' : 'none';
    });
});

// Render message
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
    av.style.background = isSent ? 'var(--primary)' : vendorColor;
    av.textContent = isSent ? myInitial : vendorInitial;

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

// Send message
async function sendMessage() {
    const input = document.getElementById('msg-input');
    const msg   = input.value.trim();
    if (!msg) return;

    const btn = document.getElementById('send-btn');
    btn.disabled = true;
    input.value  = '';
    input.style.height = 'auto';

    try {
        const res  = await fetch(`/user/orders/${orderId}/chat`, {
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

// Pusher real-time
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
} catch(e) { console.log('Pusher:', e); }
@endif

// Polling every 1s
setInterval(async () => {
    try {
        const res  = await fetch(`/user/orders/${orderId}/chat/poll?last_id=${lastMsgId}`, {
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
// Live unread message count — updates badge without reload
setInterval(async () => {
    try {
        const res  = await fetch('/user/unread-count'); // or /vendor/unread-messages
        const data = await res.json();
        const badge = document.querySelector('.nav-badge[data-msg]');
        if (badge) {
            badge.textContent    = data.count;
            badge.style.display  = data.count > 0 ? 'inline-block' : 'none';
        }
    } catch(e) {}
}, 3000);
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
