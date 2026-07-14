<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Profile — MaaS</title>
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
        .main { flex: 1; overflow-y: auto; background: var(--bg); }

        /* Hero */
        .hero { height: 160px; background: linear-gradient(135deg, #064E3B 0%, #059669 55%, #34D399 100%); position: relative; overflow: visible; }
        .hero-shapes { position: absolute; inset: 0; overflow: hidden; }
        .hero-shapes span { position: absolute; border-radius: 50%; background: rgba(255,255,255,.06); }
        .hero-shapes span:nth-child(1) { width:200px;height:200px;top:-60px;right:60px; }
        .hero-shapes span:nth-child(2) { width:120px;height:120px;bottom:-30px;right:200px; }
        .hero-shapes span:nth-child(3) { width:80px;height:80px;top:40px;right:280px; }

        /* Avatar */
        .avatar-section { position: absolute; bottom: -60px; left: 40px; display: flex; flex-direction: column; align-items: center; gap: 10px; z-index: 10; }
        .av-circle { width: 120px; height: 120px; border-radius: 50%; border: 5px solid #fff; box-shadow: 0 8px 32px rgba(16,185,129,.35); background: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 46px; font-weight: 800; color: #fff; overflow: hidden; cursor: pointer; position: relative; }
        .av-circle img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .av-overlay { position: absolute; inset: 0; background: rgba(0,0,0,.45); border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px; opacity: 0; transition: opacity .2s; }
        .av-circle:hover .av-overlay { opacity: 1; }
        .av-overlay span { font-size: 20px; }
        .av-overlay p { font-size: 10px; font-weight: 700; color: #fff; }
        .upload-pill { display: flex; align-items: center; gap: 6px; padding: 7px 16px; background: var(--primary); color: #fff; border: none; border-radius: 999px; font-family: inherit; font-size: 12px; font-weight: 700; cursor: pointer; box-shadow: 0 3px 10px rgba(16,185,129,.35); transition: all .2s; white-space: nowrap; }
        .upload-pill:hover { background: var(--primary-hover); transform: translateY(-1px); }

        /* Spacer */
        .hero-spacer { height: 80px; }

        /* Profile meta */
        .profile-meta { padding: 0 40px 0 180px; display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
        .pm-name  { font-size: 26px; font-weight: 800; letter-spacing: -0.5px; }
        .pm-email { font-size: 14px; color: var(--text-muted); margin-top: 3px; }
        .pm-badge { display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; background: var(--success-bg); color: var(--success); border-radius: 999px; padding: 5px 14px; font-size: 12px; font-weight: 700; border: 1px solid #A7F3D0; }

        /* Stats */
        .stats-strip { margin: 24px 40px 0; display: grid; grid-template-columns: repeat(3,1fr); gap: 14px; }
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
        .fc-header { padding: 20px 28px; border-bottom: 1px solid var(--border); background: linear-gradient(135deg,#F0FDF4,#ECFDF5); }
        .fc-title  { font-size: 15px; font-weight: 800; display: flex; align-items: center; gap: 8px; }
        .fc-sub    { font-size: 12.5px; color: var(--text-muted); margin-top: 3px; }
        .fc-body   { padding: 28px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-grid .full { grid-column: 1/-1; }
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .4px; }
        .field input { padding: 11px 14px; border: 1.5px solid var(--border); border-radius: 11px; font-family: inherit; font-size: 13.5px; color: var(--text-main); outline: none; transition: all .2s; background: #FAFFFE; }
        .field input:focus { border-color: var(--primary); background: #fff; box-shadow: 0 0 0 3px rgba(16,185,129,.08); }
        .field input:disabled { background: var(--bg); color: var(--text-muted); cursor: not-allowed; }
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

        /* Recent orders */
        .order-row { background: var(--surface); border-radius: 14px; border: 1px solid var(--border); padding: 14px 18px; display: flex; align-items: center; gap: 14px; margin-bottom: 10px; }
        .or-badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; flex-shrink: 0; }
        .badge-delivered  { background: var(--success-bg); color: var(--success); }
        .badge-pending    { background: #FFFBEB; color: #D97706; }
        .badge-cancelled  { background: #FEF2F2; color: var(--danger); }
        .badge-accepted   { background: #EFF6FF; color: #2563EB; }
        .badge-on_the_way { background: #F5F3FF; color: #7C3AED; }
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
            <a href="{{ route('user.profile') }}" class="nav-item active">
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
        <div class="mobile-profile-header" style="display:none;">
            <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>
            <span style="font-weight:700;font-size:16px;">Profile</span>
        </div>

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
            <div class="pm-email">{{ auth()->user()->email }}</div>
            <div class="pm-badge" style="margin-top:8px;">🛒 Customer · Since {{ auth()->user()->created_at->format('M Y') }}</div>
        </div>
    </div>
    <a href="{{ route('user.orders') }}" style="display:flex;align-items:center;gap:7px;padding:10px 20px;background:var(--primary);color:#fff;border-radius:12px;font-size:13px;font-weight:700;text-decoration:none;box-shadow:0 4px 14px rgba(16,185,129,.25);margin-bottom:8px;">
        📦 My Orders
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
            $totalOrders     = \App\Models\Order::where('user_id', auth()->id())->count();
            $deliveredOrders = \App\Models\Order::where('user_id', auth()->id())->where('status','delivered')->count();
            $totalSpent      = \App\Models\Order::where('user_id', auth()->id())->where('status','delivered')->sum('total_amount');
        @endphp
        <div class="stats-strip">
            <div class="stat-card">
                <div class="sc-icon" style="background:rgba(16,185,129,.1);">📦</div>
                <div class="sc-val" style="color:var(--primary);">{{ $totalOrders }}</div>
                <div class="sc-lbl">Total Orders</div>
            </div>
            <div class="stat-card">
                <div class="sc-icon" style="background:var(--success-bg);">✅</div>
                <div class="sc-val" style="color:var(--success);">{{ $deliveredOrders }}</div>
                <div class="sc-lbl">Delivered</div>
            </div>
            <div class="stat-card">
                <div class="sc-icon" style="background:#FFFBEB;">💰</div>
                <div class="sc-val" style="color:#D97706;font-size:17px;">Rs {{ number_format($totalSpent, 0) }}</div>
                <div class="sc-lbl">Total Spent</div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">

            <!-- Left: Info card -->
            <div class="info-card">
                <div class="ic-header"><div class="ic-title">🪪 My Info</div></div>
                <div>
                    <div class="info-row">
                        <div class="ir-icon" style="background:#EFF6FF;">📧</div>
                        <div><div class="ir-label">Email</div><div class="ir-value">{{ auth()->user()->email }}</div></div>
                    </div>
                    <div class="info-row">
                        <div class="ir-icon" style="background:var(--success-bg);">📞</div>
                        <div><div class="ir-label">Phone</div><div class="ir-value">{{ auth()->user()->phone ?? '—' }}</div></div>
                    </div>
                    <div class="info-row">
                        <div class="ir-icon" style="background:#FFF7ED;">🏙️</div>
                        <div><div class="ir-label">City</div><div class="ir-value">{{ auth()->user()->city ?? '—' }}</div></div>
                    </div>
                    <div class="info-row">
                        <div class="ir-icon" style="background:#F5F3FF;">📅</div>
                        <div><div class="ir-label">Member Since</div><div class="ir-value">{{ auth()->user()->created_at->format('d M Y') }}</div></div>
                    </div>
                    <div class="info-row">
                        <div class="ir-icon" style="background:var(--success-bg);">✅</div>
                        <div><div class="ir-label">Account Type</div><div class="ir-value" style="color:var(--success);">● Verified Customer</div></div>
                    </div>
                </div>
            </div>

            <!-- Right: Edit form -->
            <div class="form-card">
                <div class="fc-header">
                    <div class="fc-title">✏️ Edit Profile</div>
                    <div class="fc-sub">Update your personal information</div>
                </div>

                <!-- Hidden avatar form -->
                <form method="POST" action="{{ route('user.profile.avatar') }}" enctype="multipart/form-data" id="avatar-form">
                    @csrf
                    <input type="file" id="avatar-input" name="avatar" accept="image/*" style="display:none" onchange="previewAndUpload(this)">
                </form>

                <form method="POST" action="{{ route('user.profile.update') }}">
                    @csrf @method('PUT')
                    <div class="fc-body">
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
                            <div class="field">
                                <label>Phone Number</label>
                                <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="e.g. 0771234567">
                            </div>
                            <div class="field">
                                <label>City</label>
                                <input type="text" name="city" value="{{ old('city', auth()->user()->city ?? '') }}" placeholder="e.g. Colombo">
                            </div>
                        </div>
                    </div>
                    <div class="fc-footer">
                        <button type="submit" class="btn-save">💾 Save Changes</button>
                        <a href="{{ route('user.home') }}" class="btn-cancel">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Recent Orders -->
        @php $recentOrders = \App\Models\Order::with('vendor')->where('user_id', auth()->id())->latest()->take(4)->get(); @endphp
        @if($recentOrders->count() > 0)
        <div style="margin:0 40px 40px;">
            <div style="font-size:16px;font-weight:800;margin-bottom:14px;">Recent Orders</div>
            @foreach($recentOrders as $order)
            <div class="order-row">
                <span class="or-badge badge-{{ $order->status }}">{{ ucwords(str_replace('_',' ',$order->status)) }}</span>
                <div style="flex:1;">
                    <div style="font-size:13.5px;font-weight:700;">{{ $order->vendor->business_name }}</div>
                    <div style="font-size:12px;color:var(--text-muted);">#{{ $order->order_number }} · {{ $order->created_at->format('d M Y') }}</div>
                </div>
                <div style="font-size:14px;font-weight:800;color:var(--primary);">Rs {{ number_format($order->total_amount,0) }}</div>
                <a href="{{ route('user.orders.track', $order->id) }}" style="font-size:12px;font-weight:700;color:var(--primary);text-decoration:none;white-space:nowrap;">Track →</a>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</div>

<script>
function previewAndUpload(input) {
    if (!input.files[0]) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        const display = document.getElementById('avatar-display');
        display.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;display:block;"><div class="av-overlay"><span>📷</span><p>Change</p></div>`;
    };
    reader.readAsDataURL(input.files[0]);
    document.getElementById('avatar-form').submit();
}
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
