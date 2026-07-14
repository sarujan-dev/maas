<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart — MaaS</title>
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


        /* ── Main ── */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; min-width: 0; }

        /* Topbar */
        .topbar { height: 76px; flex-shrink: 0; background: linear-gradient(135deg, var(--primary), var(--primary-hover)); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; border-bottom: none; }
        .topbar-greet { display: flex; flex-direction: column; gap: 2px; }
        .topbar-greet .g-name { font-size: 18px; font-weight: 700; color: #fff; }
        
        .topbar-right { display: flex; align-items: center; gap: 24px; }
        .bell { position: relative; font-size: 20px; color: #fff; cursor: pointer; }
        .bell-badge { position: absolute; top: -4px; right: -6px; background: var(--danger); color: #fff; font-size: 10px; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; display: grid; place-items: center; border: 2px solid var(--primary); }

        /* Content Area */
        .content { flex: 1; overflow-y: auto; padding: 32px; background: var(--bg); }
        .content-inner { max-width: 1000px; margin: 0 auto; }

        .flash { border-radius: 12px; padding: 14px 18px; margin-bottom: 24px; font-size: 13.5px; font-weight: 600; }
        .flash.success { background: var(--success-bg); color: var(--success); border: 1px solid #A7F3D0; }
        .flash.error { background: #FEF2F2; color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.2); }

        .layout { display: grid; grid-template-columns: 1fr 360px; gap: 32px; align-items: start; }

        /* Cart items */
        .cart-card { background: var(--surface); border-radius: 20px; border: 1px solid var(--border); overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .cart-item { display: flex; align-items: center; gap: 16px; padding: 20px 24px; border-bottom: 1px solid var(--border); }
        .cart-item:last-child { border-bottom: none; }
        .ci-icon { width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.05); display: grid; place-items: center; font-size: 22px; }
        .ci-info { flex: 1; }
        .ci-name { font-weight: 700; font-size: 15px; color: var(--text-main); margin-bottom: 4px; }
        .ci-qty { font-size: 13px; color: var(--text-muted); font-weight: 500; }
        .ci-price { font-weight: 800; color: var(--primary); font-size: 16px; min-width: 90px; text-align: right; margin-right: 12px; }
        .btn-remove {
            background: #FEF2F2; color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.2);
            padding: 8px 14px; border-radius: 10px; font-size: 12px;
            font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; transition: all .2s;
        }
        .btn-remove:hover { background: var(--danger); color: #fff; border-color: var(--danger); }

        /* Summary */
        .summary { background: var(--surface); border-radius: 20px; border: 1px solid var(--border); padding: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .summary h3 { font-size: 16px; font-weight: 800; margin-bottom: 20px; }
        .sum-row { display: flex; justify-content: space-between; font-size: 13.5px; margin-bottom: 12px; color: var(--text-muted); font-weight: 500; }
        .sum-total { display: flex; justify-content: space-between; font-size: 17px; font-weight: 800; padding-top: 16px; border-top: 1px solid var(--border); margin-top: 12px; }
        .sum-total span:last-child { color: var(--primary); }

        .field { margin: 20px 0; }
        .field label { display: block; font-size: 11px; font-weight: 700; color: var(--text-muted); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        .field input, .field textarea {
            width: 100%; padding: 12px 16px;
            border: 1px solid var(--border); border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; color: var(--text-main); outline: none; background: var(--bg); transition: all .2s;
        }
        .field input:focus, .field textarea:focus { border-color: var(--primary); background: var(--surface); box-shadow: 0 0 0 4px rgba(99,102,241,0.05); }
        .field textarea { resize: vertical; min-height: 80px; }

        .btn-order {
            width: 100%; padding: 14px; background: var(--primary); color: #fff;
            border: none; border-radius: 12px; font-size: 14px; font-weight: 700;
            cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; margin-top: 12px;
            transition: all .2s; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }
        .btn-order:hover { background: var(--primary-hover); transform: translateY(-1px); }

        .btn-clear {
            width: 100%; padding: 10px; background: #fff; color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 10px; font-size: 13px;
            font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif;
            margin-top: 12px; transition: all .2s;
        }
        .btn-clear:hover { background: #FEF2F2; }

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
            <a href="{{ route('user.orders') }}" class="nav-item">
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
            <a href="{{ route('user.cart') }}" class="nav-item active">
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
                <div class="g-name">🛒 Your Cart</div>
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
                
                @if(session('success'))
                <div class="flash success">✅ {{ session('success') }}</div>
                @endif
                @if(session('error'))
                <div class="flash error">⚠️ {{ session('error') }}</div>
                @endif

                @if(empty($cart))
                <div class="empty">
                    <div class="icon">🛒</div>
                    <div class="empty-text">Your cart is empty</div>
                    <div class="empty-sub">Looks like you haven't added any products to your cart yet.</div>
                    <a href="{{ route('user.home') }}" class="btn-browse">Browse Vendors</a>
                </div>
                @else
                <div class="layout">

                    <!-- Cart Items -->
                    <div class="cart-card">
                        @foreach($cart as $item)
                        <div class="cart-item">
                            <div class="ci-icon">📦</div>
                            <div class="ci-info">
                                <div class="ci-name">{{ $item['name'] }}</div>
                                <div class="ci-qty">Qty: {{ $item['quantity'] }} {{ $item['unit'] }}</div>
                            </div>
                            <div class="ci-price">Rs {{ number_format($item['price'] * $item['quantity'], 0) }}</div>
                            <form method="POST" action="{{ route('user.cart.remove') }}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                                <button class="btn-remove">Remove</button>
                            </form>
                        </div>
                        @endforeach
                    </div>

                    <!-- Summary + Checkout -->
                    <div class="summary">
                        <h3>Order Summary</h3>

                        @foreach($cart as $item)
                        <div class="sum-row">
                            <span>{{ $item['name'] }} (x{{ $item['quantity'] }})</span>
                            <span>Rs {{ number_format($item['price'] * $item['quantity'], 0) }}</span>
                        </div>
                        @endforeach

                        <div class="sum-total">
                            <span>Total</span>
                            <span>Rs {{ number_format($total, 0) }}</span>
                        </div>

                        <form method="POST" action="{{ route('user.orders.store') }}">
                            @csrf
                            <div class="field">
                                <label>Delivery Address</label>
                                <input type="text" name="delivery_address" placeholder="e.g. No. 25, Main Street, Colombo 03" required>
                            </div>
                            <div class="field">
                                <label>Special Instructions</label>
                                <textarea name="notes" placeholder="Notes for the vendor (optional)..."></textarea>
                            </div>
                            <button type="submit" class="btn-order">Place Order →</button>
                        </form>

                        <form method="POST" action="{{ route('user.cart.clear') }}">
                            @csrf
                            <button class="btn-clear">Clear Cart</button>
                        </form>
                    </div>

                </div>
                @endif

            </div>
        </div>
    </div>

</div>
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
