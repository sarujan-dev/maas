<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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

        /* ── Main ── */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; min-width: 0; }

        /* Topbar */
        .topbar { height: 76px; flex-shrink: 0; background: linear-gradient(135deg, var(--primary), var(--primary-hover)); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; border-bottom: none; }
        .topbar-greet { display: flex; flex-direction: column; gap: 2px; }
        .topbar-greet .g-sub { font-size: 13px; color: rgba(255,255,255,0.85); font-weight: 500; }
        .topbar-greet .g-name { font-size: 18px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px; }

        .topbar-right { display: flex; align-items: center; gap: 24px; }
        .bell { position: relative; font-size: 20px; color: #fff; cursor: pointer; }
        .bell-badge { position: absolute; top: -4px; right: -6px; background: var(--danger); color: #fff; font-size: 10px; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; display: grid; place-items: center; border: 2px solid var(--primary); }

        /* Content Area */
        .content { flex: 1; overflow-y: auto; padding: 32px; background: var(--bg); }
        .content-inner { max-width: 1000px; margin: 0 auto; }

        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .page-title { font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; }

        /* Stats */
        .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 32px; }
        .stat-box { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 20px 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 16px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: grid; place-items: center; font-size: 20px; flex-shrink: 0; }
        .stat-val { font-size: 24px; font-weight: 800; line-height: 1; margin-bottom: 4px; }
        .stat-lbl { font-size: 13px; color: var(--text-muted); font-weight: 500; }

        /* Orders */
        .orders-list { display: flex; flex-direction: column; gap: 16px; }

        .order-card {
            background: var(--surface);
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.08);
            border-color: rgba(99, 102, 241, 0.3);
        }

        .oc-left { display: flex; align-items: center; gap: 16px; }
        .oc-icon {
            width: 52px; height: 52px; border-radius: 14px;
            background: rgba(99, 102, 241, 0.05); color: var(--primary);
            display: grid; place-items: center; font-size: 22px; flex-shrink: 0;
            border: 1px solid rgba(99, 102, 241, 0.1);
        }

        .oc-num { font-weight: 700; font-size: 16px; color: var(--text-main); margin-bottom: 2px; }
        .oc-vendor { font-size: 13px; color: var(--text-muted); font-weight: 500; }

        .oc-middle { display: flex; flex-direction: column; gap: 6px; min-width: 120px; }
        .oc-date { font-size: 12.5px; color: var(--text-muted); font-weight: 500; display: flex; align-items: center; gap: 4px; }

        .oc-right { display: flex; align-items: center; gap: 24px; text-align: right; }
        .oc-total { font-weight: 800; font-size: 18px; color: var(--text-main); }

        .badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 12px; border-radius: 999px;
            font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .badge.pending    { background: #FFFBEB; color: #D97706; }
        .badge.accepted   { background: rgba(99, 102, 241, 0.1); color: var(--primary); }
        .badge.on_the_way { background: #F5F3FF; color: #7C3AED; }
        .badge.delivered  { background: #F0FDF4; color: #15803D; }
        .badge.cancelled  { background: #FEF2F2; color: #DC2626; }

        .btn-action {
            padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 600;
            text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
            transition: all .2s; font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .btn-track { background: var(--primary); color: #fff; box-shadow: 0 4px 10px rgba(99, 102, 241, 0.2); }
        .btn-track:hover { background: var(--primary-hover); transform: translateY(-1px); }

        .btn-view { background: var(--bg); color: var(--text-muted); border: 1px solid var(--border); }
        .btn-view:hover { background: var(--border); color: var(--text-main); }

        .btn-chat { background: #ECFDF5; color: #10B981; border: 1px solid rgba(16,185,129,0.3); }
        .btn-chat:hover { background: #D1FAE5; }

        .empty { text-align: center; padding: 60px 20px; background: var(--surface); border-radius: 20px; border: 1px dashed var(--text-muted); }
        .empty .icon { font-size: 48px; margin-bottom: 16px; opacity: 0.8; }
        .empty-text { font-size: 16px; font-weight: 600; color: var(--text-main); margin-bottom: 6px; }
        .empty-sub { font-size: 13px; color: var(--text-muted); margin-bottom: 20px; }
        .btn-browse { background: var(--primary); color: #fff; padding: 10px 20px; border-radius: 10px; font-weight: 600; text-decoration: none; display: inline-block; font-size: 13px; }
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
            <a href="{{ route('user.orders') }}" class="nav-item active">
                <span class="nav-icon">🛍️</span> My Orders
            </a>
            <a href="{{ route('user.chat.history') }}" class="nav-item">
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

    <!-- ══ MAIN ══ -->
    <div class="main">
        <!-- Topbar -->
        <header class="topbar">
        <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>

            <div class="topbar-greet">
                <div class="g-name">📦 Order History</div>
            </div>
            <div class="topbar-right">
                <div class="bell">
                    🔔
                    <div class="bell-badge">3</div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <div class="content">
            <div class="content-inner">

                <div class="page-header">
                    <h1 class="page-title">My Orders</h1>
                </div>

                @php
                    $activeCount = $orders->whereIn('status', ['pending', 'accepted', 'on_the_way'])->count();
                    $completedCount = $orders->where('status', 'delivered')->count();
                    $totalSpent = $orders->where('status', 'delivered')->sum('total_amount');
                @endphp

                <!-- Stats Overview -->
                <div class="stats-row">
                    <div class="stat-box">
                        <div class="stat-icon" style="background: #EFF6FF; color: #3B82F6;">🏃</div>
                        <div>
                            <div class="stat-val">{{ $activeCount }}</div>
                            <div class="stat-lbl">Active Orders</div>
                        </div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-icon" style="background: #ECFDF5; color: #10B981;">✅</div>
                        <div>
                            <div class="stat-val">{{ $completedCount }}</div>
                            <div class="stat-lbl">Completed Orders</div>
                        </div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-icon" style="background: #FFFBEB; color: #F59E0B;">💰</div>
                        <div>
                            <div class="stat-val">Rs {{ number_format($totalSpent, 0) }}</div>
                            <div class="stat-lbl">Total Spent</div>
                        </div>
                    </div>
                </div>

                <!-- Orders List -->
                <div class="orders-list">
                    @forelse($orders as $order)
                    <div class="order-card">
                        <div class="oc-left">
                            <div class="oc-icon">
                                {{ $order->vendor->category->emoji ?? '🛍️' }}
                            </div>
                            <div>
                                <div class="oc-num">#{{ $order->order_number }}</div>
                                <div class="oc-vendor">From {{ $order->vendor->business_name }}</div>
                            </div>
                        </div>

                        <div class="oc-middle">
                            <span class="badge {{ $order->status }}">
                                {{ ucwords(str_replace('_',' ',$order->status)) }}
                            </span>
                            <div class="oc-date">
                                🕒 {{ $order->created_at->format('M d, Y') }}
                            </div>
                        </div>

                        <div class="oc-right">
                            <div class="oc-total">Rs {{ number_format($order->total_amount, 0) }}</div>

                            @if(in_array($order->status, ['pending', 'accepted', 'on_the_way']))
                                <div style="display:flex;gap:8px;justify-content:flex-end;">
                                    <a href="{{ route('user.orders.track', $order->id) }}" class="btn-action btn-track">
                                        📍 Track Live
                                    </a>
                                    <a href="{{ route('user.chat.history', ['order_id' => $order->id]) }}" class="btn-action btn-chat">
                                        💬 Chat
                                    </a>
                                </div>
                            @else
                                <a href="{{ route('user.orders.track', $order->id) }}" class="btn-action btn-view">
                                    📄 View Details
                                </a>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="empty">
                        <div class="icon">🛒</div>
                        <div class="empty-text">No orders yet</div>
                        <div class="empty-sub">Looks like you haven't placed any orders yet.</div>
                        <a href="{{ route('user.home') }}" class="btn-browse">Browse Nearby Vendors</a>
                    </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>

</div>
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
