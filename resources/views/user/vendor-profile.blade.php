<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $vendor->business_name }} — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #10B981; --primary-hover: #059669;
            --bg: #F8FAFC; --surface: #FFFFFF;
            --text-main: #0F172A; --text-muted: #64748B;
            --border: #E2E8F0; --success: #10B981; --success-bg: #ECFDF5;
            --warning: #F59E0B; --warning-bg: #FFFBEB;
            --danger: #EF4444; --info: #3B82F6;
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


        /* Main */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; min-width: 0; }
        .topbar { height: 68px; flex-shrink: 0; background: linear-gradient(135deg, var(--primary), var(--primary-hover)); display: flex; align-items: center; justify-content: space-between; padding: 0 28px; border-bottom: none; }
        .btn-back { display: flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); font-size: 13px; font-weight: 600; text-decoration: none; color: #fff; transition: all .2s; }
        .btn-back:hover { border-color: #fff; color: #fff; background: rgba(255,255,255,0.2); }
        .topbar-title { font-size: 17px; font-weight: 800; color: #fff; }

        /* Content split */
        .content-split { flex: 1; display: flex; overflow: hidden; }

        /* Products side */
        .products-side { flex: 1; overflow-y: auto; padding: 28px; min-width: 0; }

        /* Vendor hero */
        .vendor-hero { background: var(--surface); border-radius: 20px; padding: 22px 24px; border: 1px solid var(--border); margin-bottom: 24px; display: flex; align-items: center; gap: 20px; box-shadow: 0 2px 10px rgba(0,0,0,.02); }
        .vh-icon { width: 64px; height: 64px; border-radius: 18px; display: grid; place-items: center; font-size: 32px; flex-shrink: 0; }
        .vh-name { font-size: 20px; font-weight: 800; margin-bottom: 3px; }
        .vh-type { font-size: 13px; color: var(--text-muted); margin-bottom: 12px; }
        .vh-meta { display: flex; gap: 8px; flex-wrap: wrap; }
        .meta-pill { display: flex; align-items: center; gap: 5px; background: var(--bg); border: 1px solid var(--border); border-radius: 999px; padding: 5px 12px; font-size: 12px; font-weight: 600; }
        .online-badge { display: inline-flex; align-items: center; gap: 6px; background: var(--success-bg); color: var(--success); border: 1px solid #A7F3D0; border-radius: 999px; padding: 6px 14px; font-size: 12.5px; font-weight: 700; margin-left: auto; flex-shrink: 0; }
        .online-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; }
        @keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(16,185,129,.4)} 70%{box-shadow:0 0 0 5px rgba(16,185,129,0)} 100%{box-shadow:0 0 0 0 rgba(16,185,129,0)} }

        /* Search */
        .search-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
        .sec-title { font-size: 16px; font-weight: 800; }
        .search-box { display: flex; align-items: center; gap: 8px; background: var(--surface); border: 1.5px solid var(--border); border-radius: 10px; padding: 8px 14px; transition: all .2s; }
        .search-box:focus-within { border-color: var(--primary); }
        .search-box input { border: none; outline: none; background: transparent; font-family: inherit; font-size: 13px; color: var(--text-main); width: 180px; }
        .search-box input::placeholder { color: var(--text-muted); }

        /* Products grid */
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 14px; }

        /* Product card */
        .product-card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; transition: all .2s; display: flex; flex-direction: column; }
        .product-card:hover:not(.out-of-stock) { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(16,185,129,.1); border-color: rgba(16,185,129,.3); }
        .product-card.out-of-stock { opacity: .55; }

        .pc-img { height: 100px; display: grid; place-items: center; font-size: 38px; border-bottom: 1px solid var(--border); position: relative; }
        .oos-banner { position: absolute; top: 8px; right: 8px; background: var(--danger); color: #fff; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 6px; }
        .low-banner { position: absolute; top: 8px; right: 8px; background: var(--warning); color: #fff; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 6px; }

        .pc-body { padding: 14px; flex: 1; }
        .pc-name { font-weight: 700; font-size: 14px; margin-bottom: 4px; }
        .pc-note { font-size: 11.5px; color: var(--text-muted); line-height: 1.4; margin-top: 4px; font-style: italic; }

        /* Stock badge */
        .pc-stock { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 600; margin-top: 8px; padding: 3px 9px; border-radius: 6px; }
        .pc-stock.in  { background: var(--success-bg); color: var(--success); }
        .pc-stock.low { background: var(--warning-bg); color: var(--warning); }
        .pc-stock.out { background: #FEF2F2; color: var(--danger); }

        .pc-foot { padding: 12px 14px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; background: var(--bg); }
        .pc-price { font-weight: 800; font-size: 15px; color: var(--primary); }
        .pc-unit  { font-size: 11px; color: var(--text-muted); font-weight: 500; margin-top: 1px; }
        .btn-add { background: var(--primary); color: #fff; border: none; padding: 7px 14px; border-radius: 9px; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit; transition: all .2s; }
        .btn-add:hover { background: var(--primary-hover); }
        .btn-add:disabled { background: #CBD5E1; cursor: not-allowed; }

        .empty { text-align: center; padding: 60px 20px; color: var(--text-muted); background: var(--surface); border-radius: 16px; border: 1px dashed var(--border); grid-column: 1/-1; }
        .empty .ei { font-size: 48px; margin-bottom: 12px; }

        /* Cart panel */
        .cart-panel { width: 360px; flex-shrink: 0; background: var(--surface); border-left: 1px solid var(--border); display: flex; flex-direction: column; }
        .cp-header { padding: 20px 22px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .cp-title { font-size: 17px; font-weight: 800; display: flex; align-items: center; gap: 8px; }
        .cp-count { background: var(--primary); color: #fff; border-radius: 999px; font-size: 11px; font-weight: 700; padding: 2px 8px; }
        .cp-body { flex: 1; overflow-y: auto; padding: 16px; display: flex; flex-direction: column; gap: 10px; background: var(--bg); }

        /* Empty cart */
        .cart-empty { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px; text-align: center; color: var(--text-muted); padding: 32px; }
        .cart-empty .ce-icon { font-size: 44px; }

        /* Cart item */
        .cart-item { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border-radius: 14px; border: 1px solid var(--border); background: var(--surface); }
        .ci-icon { width: 38px; height: 38px; border-radius: 10px; background: var(--success-bg); display: grid; place-items: center; font-size: 18px; flex-shrink: 0; }
        .ci-name  { font-size: 13px; font-weight: 700; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 120px; }
        .ci-price { font-size: 12px; font-weight: 600; color: var(--primary); }
        .ci-unit  { font-size: 10.5px; color: var(--text-muted); }
        .qty-ctrl { display: flex; align-items: center; gap: 4px; background: var(--bg); border: 1px solid var(--border); border-radius: 8px; padding: 2px 4px; margin-left: auto; flex-shrink: 0; }
        .qb { background: none; border: none; font-size: 14px; font-weight: 700; cursor: pointer; width: 22px; height: 22px; display: grid; place-items: center; border-radius: 5px; color: var(--text-main); }
        .qb:hover { background: rgba(0,0,0,.06); }
        .qv { font-size: 13px; font-weight: 700; min-width: 16px; text-align: center; }
        .ci-rm { background: none; border: none; font-size: 14px; cursor: pointer; color: var(--text-muted); padding: 4px; transition: color .2s; }
        .ci-rm:hover { color: var(--danger); }

        /* Cart footer */
        .cp-footer { padding: 20px; border-top: 1px solid var(--border); }
        .summary-row { display: flex; justify-content: space-between; font-size: 13px; color: var(--text-muted); margin-bottom: 6px; }
        .summary-total { display: flex; justify-content: space-between; font-size: 16px; font-weight: 800; margin: 12px 0 18px; padding-top: 12px; border-top: 1px dashed var(--border); }
        .summary-total span:last-child { color: var(--primary); }

        /* Checkout form */
        .field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 12px; }
        .field label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .4px; }
        .field input, .field textarea { border: 1.5px solid var(--border); border-radius: 10px; padding: 9px 12px; font-family: inherit; font-size: 13px; outline: none; transition: all .2s; resize: none; }
        .field input:focus, .field textarea:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(16,185,129,.08); }
        .loc-btn { display: flex; align-items: center; justify-content: center; gap: 6px; width: 100%; padding: 8px; border-radius: 9px; border: 1.5px solid var(--primary); background: var(--success-bg); color: var(--primary); font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit; margin-bottom: 8px; transition: all .2s; }
        .loc-btn:hover { background: var(--primary); color: #fff; }
        .btn-order { width: 100%; padding: 13px; background: var(--primary); color: #fff; border: none; border-radius: 12px; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; transition: all .2s; box-shadow: 0 4px 14px rgba(16,185,129,.25); }
        .btn-order:hover { background: var(--primary-hover); transform: translateY(-1px); }
        .btn-clear { width: 100%; padding: 9px; background: none; border: 1px solid var(--border); border-radius: 10px; font-family: inherit; font-size: 12.5px; font-weight: 600; cursor: pointer; color: var(--text-muted); margin-top: 8px; transition: all .2s; }
        .btn-clear:hover { border-color: var(--danger); color: var(--danger); }

        /* Toast */
        .toast { position: fixed; bottom: 28px; left: 50%; transform: translateX(-50%) translateY(80px); background: #0F172A; color: #fff; padding: 12px 22px; border-radius: 12px; font-size: 13.5px; font-weight: 600; z-index: 9999; transition: transform .3s ease; pointer-events: none; }
        .toast.show { transform: translateX(-50%) translateY(0); }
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

    <!-- MAIN -->
    <div class="main">
        <header class="topbar">
        <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>

            <div style="display:flex;align-items:center;gap:14px;">
                <a href="{{ route('user.home') }}" class="btn-back">← Back</a>
                <div class="topbar-title">{{ $vendor->business_name }}</div>
            </div>
            <a href="{{ route('user.orders.track', optional(\App\Models\Order::where('user_id', auth()->id())->latest()->first())->id ?? 0) }}"
               style="font-size:13px;font-weight:600;color:var(--text-muted);text-decoration:none;">📦 My Orders</a>
        </header>

        <div class="content-split">

            <!-- Products -->
            <div class="products-side">

                <!-- Vendor Hero -->
                <div class="vendor-hero">
                    <div class="vh-icon" style="background:{{ $vendor->category->color ?? '#ECFDF5' }}22;">
                        {{ $vendor->category->emoji }}
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div class="vh-name">{{ $vendor->business_name }}</div>
                        <div class="vh-type">{{ $vendor->user->name }} · {{ $vendor->category->name }}</div>
                        <div class="vh-meta">
                            @if($vendor->phone)<span class="meta-pill">📞 {{ $vendor->phone }}</span>@endif
                            @if($vendor->vehicle_number)<span class="meta-pill">🚐 {{ $vendor->vehicle_number }}</span>@endif
                            @php
                                $avgRating = $vendor->averageRating();
                                $totalRatings = $vendor->totalRatings();
                            @endphp
                            @if($avgRating > 0)<span class="meta-pill">⭐ {{ number_format($avgRating,1) }} ({{ $totalRatings }})</span>@endif
                        </div>
                    </div>
                    <div class="online-badge"><span class="online-dot"></span> Online</div>
                </div>

                <!-- Search + title -->
                <div class="search-row">
                    <div class="sec-title">Products ({{ $products->where('is_available', true)->count() }} available)</div>
                    <div class="search-box">
                        <span style="color:var(--text-muted);">🔍</span>
                        <input type="text" placeholder="Search products..." oninput="filterProducts(this.value)" id="prod-search">
                    </div>
                </div>

                <!-- Grid -->
                <div class="products-grid" id="products-grid">
                    @forelse($products as $product)
                    @php
                        $qty     = $product->stock_quantity ?? 0;
                        $isOut   = !$product->is_available || $qty === 0;
                        $isLow   = !$isOut && $qty > 0 && $qty <= 5;
                        $isIn    = !$isOut && $qty > 5;
                    @endphp
                    <div class="product-card {{ $isOut ? 'out-of-stock' : '' }}" data-name="{{ strtolower($product->name) }}">
                        <div class="pc-img" style="background:{{ $vendor->category->color ?? '#ECFDF5' }}11; padding:0; overflow:hidden;">
                          @if($product->product_image && file_exists(public_path('products/' . $product->product_image)))
                          <img src="{{ asset('products/' . $product->product_image) }}" alt="{{ $product->name }}"
                            style="width:100%;height:100%;object-fit:cover;">
                            @else
                          {{ $vendor->category->emoji }}
                            @endif
                          @if($isOut)<span class="oos-banner">Out of Stock</span>
                        @elseif($isLow)<span class="low-banner">Only {{ $qty }} left!</span>
                           @endif
                        </div>
                        <div class="pc-body">
                            <div class="pc-name">{{ $product->name }}</div>
                            @if($product->note)
                            <div class="pc-note">📝 {{ $product->note }}</div>
                            @endif
                            @if($qty !== null)
                            <div class="pc-stock {{ $isOut ? 'out' : ($isLow ? 'low' : 'in') }}">
                                @if($isOut) 🚫 Out of Stock
                                @elseif($isLow) ⚠️ {{ $qty }} left
                                @else ✅ {{ $qty }} in stock
                                @endif
                            </div>
                            @endif
                        </div>
                        <div class="pc-foot">
                            <div>
                                <div class="pc-price">Rs {{ number_format($product->price, 0) }}</div>
                                <div class="pc-unit">per {{ $product->unit }}</div>
                            </div>
                            @if($isOut)
                            <button class="btn-add" disabled>Unavailable</button>
                            @else
                            <button class="btn-add" onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $product->unit }}', {{ $vendor->id }})">+ Add</button>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="empty">
                        <div class="ei">📦</div>
                        <div style="font-weight:700;font-size:15px;margin-bottom:6px;">No products yet</div>
                        <div style="font-size:13px;">Check back later!</div>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Cart Panel -->
            <div class="cart-panel">
                <div class="cp-header">
                    <div class="cp-title">🛒 Cart <span class="cp-count" id="cart-count">0</span></div>
                </div>

                <div class="cp-body" id="cart-body">
                    <div class="cart-empty">
                        <div class="ce-icon">🛒</div>
                        <div style="font-weight:700;font-size:14px;color:var(--text-main);">Cart is empty</div>
                        <div style="font-size:12.5px;">Add products from the list!</div>
                    </div>
                </div>

                <div class="cp-footer" id="cart-footer" style="display:none;">
                    <div class="summary-row"><span>Subtotal</span><span id="cart-subtotal">Rs 0</span></div>
                    <div class="summary-row"><span>Delivery</span><span>Rs 50</span></div>
                    <div class="summary-total"><span>Total</span><span id="cart-total">Rs 0</span></div>

                    <form method="POST" action="{{ route('user.orders.store') }}">
                        @csrf
                        <div class="field">
                            <label>📞 Contact Number</label>
                            <input type="tel" name="contact_number" placeholder="Your phone number" value="{{ auth()->user()->phone ?? '' }}" required>
                        </div>
                        <div class="field">
                            <label>📍 Delivery Location</label>
                            <button type="button" class="loc-btn" onclick="useMyLocation()">📡 Use My Location</button>
                            <input type="text" name="delivery_address" id="delivery_address" placeholder="Or type your address..." required>
                        </div>
                        <div class="field">
                            <label>📝 Notes (optional)</label>
                            <textarea name="notes" rows="2" placeholder="Special instructions..."></textarea>
                        </div>
                        <input type="hidden" name="delivery_lat" id="order_lat">
                        <input type="hidden" name="delivery_lng" id="order_lng">
                        <button type="submit" class="btn-order">Place Order →</button>
                    </form>
                    <button class="btn-clear" onclick="clearCart()">Clear Cart</button>
                </div>
            </div>

        </div><!-- end content-split -->
    </div><!-- end main -->
</div><!-- end shell -->

<div class="toast" id="toast"></div>

<script>
const CSRF = document.querySelector('meta[name=csrf-token]').content;
let cartData = [];

function showToast(msg, duration=2200) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), duration);
}

// ── SEARCH ──
function filterProducts(q) {
    q = q.toLowerCase();
    document.querySelectorAll('.product-card').forEach(card => {
        card.style.display = card.dataset.name.includes(q) ? '' : 'none';
    });
}

// ── LOAD CART ──
async function loadCart() {
    try {
        const res  = await fetch('{{ route("user.cart.json") }}', { headers: { 'Accept': 'application/json' } });
        const data = await res.json();
        if (data.success) { cartData = data.cart; renderCart(data.cart, data.total); }
    } catch(e) {}
}

// ── RENDER CART ──
function renderCart(items, total) {
    const body   = document.getElementById('cart-body');
    const footer = document.getElementById('cart-footer');
    const count  = items.reduce((s, i) => s + i.quantity, 0);
    document.getElementById('cart-count').textContent = count;

    if (items.length === 0) {
        body.innerHTML = `<div class="cart-empty"><div class="ce-icon">🛒</div><div style="font-weight:700;font-size:14px;color:var(--text-main);">Cart is empty</div><div style="font-size:12.5px;">Add products from the list!</div></div>`;
        footer.style.display = 'none';
        return;
    }

    body.innerHTML = items.map(item => `
        <div class="cart-item">
            <div class="ci-icon">📦</div>
            <div style="flex:1;min-width:0;">
                <div class="ci-name" title="${item.name}">${item.name}</div>
                <div class="ci-price">Rs ${parseInt(item.price).toLocaleString()}</div>
                <div class="ci-unit">per ${item.unit}</div>
            </div>
            <div class="qty-ctrl">
                <button class="qb" onclick="updateQty(${item.product_id}, ${item.quantity - 1})">−</button>
                <span class="qv">${item.quantity}</span>
                <button class="qb" onclick="updateQty(${item.product_id}, ${item.quantity + 1})">+</button>
            </div>
            <button class="ci-rm" onclick="removeItem(${item.product_id})">🗑️</button>
        </div>
    `).join('');

    document.getElementById('cart-subtotal').textContent = 'Rs ' + parseInt(total).toLocaleString();
    document.getElementById('cart-total').textContent    = 'Rs ' + parseInt(total + 50).toLocaleString();
    footer.style.display = 'block';
}

// ── ADD TO CART ──
async function addToCart(productId, name, price, unit, vendorId) {
    try {
        const res  = await fetch('{{ route("user.cart.add") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ product_id: productId, quantity: 1 })
        });
        const data = await res.json();

        if (data.success) {
            renderCart(data.cart, data.total);
            showToast(`✅ ${name} added to cart!`);
        } else if (data.message && data.message.includes('vendor')) {
            if (confirm(data.message + '\n\nClear cart and add this item?')) {
                await clearCart();
                addToCart(productId, name, price, unit, vendorId);
            }
        } else {
            showToast(data.message || 'Could not add item');
        }
    } catch(e) { showToast('Connection error'); }
}

// ── UPDATE QTY ──
async function updateQty(productId, qty) {
    if (qty < 1) { removeItem(productId); return; }
    try {
        const res  = await fetch('{{ route("user.cart.update") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ product_id: productId, quantity: qty })
        });
        const data = await res.json();
        if (data.success) renderCart(data.cart, data.total);
    } catch(e) {}
}

// ── REMOVE ITEM ──
async function removeItem(productId) {
    try {
        const res  = await fetch('{{ route("user.cart.remove") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ product_id: productId })
        });
        const data = await res.json();
        if (data.success) { renderCart(data.cart, data.total); showToast('Item removed'); }
    } catch(e) {}
}

// ── CLEAR CART ──
async function clearCart() {
    try {
        const res  = await fetch('{{ route("user.cart.clear") }}', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
        });
        const data = await res.json();
        if (data.success) { renderCart([], 0); showToast('Cart cleared'); }
    } catch(e) {}
}

// ── GPS ──
function useMyLocation() {
    if (!navigator.geolocation) { showToast('GPS not supported'); return; }
    showToast('📡 Getting your location...');
    navigator.geolocation.getCurrentPosition(async pos => {
        const lat = pos.coords.latitude;
        const lng = pos.coords.longitude;
        document.getElementById('order_lat').value = lat;
        document.getElementById('order_lng').value = lng;
        try {
            const res  = await fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`);
            const data = await res.json();
            document.getElementById('delivery_address').value = data.display_name || `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        } catch(e) {
            document.getElementById('delivery_address').value = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        }
        showToast('✅ Location detected!');
    }, err => showToast('GPS error: ' + err.message), { enableHighAccuracy: true, timeout: 10000 });
}

// Auto GPS on load
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(pos => {
        document.getElementById('order_lat').value = pos.coords.latitude;
        document.getElementById('order_lng').value = pos.coords.longitude;
    }, () => {}, { enableHighAccuracy: true });
}

loadCart();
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
