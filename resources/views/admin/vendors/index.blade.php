<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vendor Management — MaaS Admin</title>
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
        .sidebar { width: 260px; flex-shrink: 0; background: var(--surface); border-right: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; }
        .s-logo { display: flex; align-items: center; gap: 12px; padding: 24px 28px; flex-shrink: 0; }
        .s-logo-icon { width: 40px; height: 40px; border-radius: 12px; background: var(--primary); display: grid; place-items: center; font-size: 20px; flex-shrink: 0; color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
        .s-logo-name { font-weight: 800; font-size: 20px; letter-spacing: -0.5px; }
        .s-logo-sub { font-size: 12px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }
        .s-nav { padding: 12px 16px; flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; min-height: 0; }
        .nav-item { display: flex; align-items: center; gap: 14px; padding: 12px 16px; border-radius: 12px; color: var(--text-muted); font-size: 14px; font-weight: 600; text-decoration: none; transition: all .2s; }
        .nav-item:hover { background: var(--bg); color: var(--text-main); }
        .nav-item.active { background: var(--primary); color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.2); }
        .nav-icon { font-size: 18px; width: 24px; text-align: center; }
        .nav-badge { margin-left: auto; background: rgba(255,255,255,0.2); color: #fff; border-radius: 999px; font-size: 11px; font-weight: 700; padding: 2px 8px; }
        .nav-item:not(.active) .nav-badge { background: rgba(16,185,129,0.1); color: var(--primary); }
        .s-user { display: flex; align-items: center; gap: 12px; padding: 16px 24px; border-top: 1px solid var(--border); flex-shrink: 0; }
        .u-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 16px; }
        .u-name { font-weight: 600; font-size: 14px; }
        .u-role { font-size: 12px; color: var(--text-muted); }

        /* Main layout styling */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { height: 76px; flex-shrink: 0; background: var(--surface); border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; }
        .topbar-greet .g-name { font-size: 18px; font-weight: 800; }
        .topbar-greet .g-sub { font-size: 13px; color: var(--text-muted); font-weight: 500; }
        .topbar-right { display: flex; align-items: center; gap: 20px; }

        .page { flex: 1; overflow-y: auto; padding: 28px 32px; }

        /* Stats */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 28px; }
        .stat-card { background: var(--surface); border-radius: 20px; padding: 24px; border: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .sc-info { display: flex; flex-direction: column; }
        .sc-val { font-size: 28px; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 4px; }
        .sc-lbl { font-size: 12px; color: var(--text-muted); font-weight: 600; }
        .sc-icon { width: 52px; height: 52px; border-radius: 16px; display: grid; place-items: center; font-size: 24px; }

        /* Flash */
        .flash { border-radius: 12px; padding: 12px 16px; margin-bottom: 20px; font-size: 13.5px; font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .flash.success { background: var(--success-bg); color: var(--success); border: 1px solid #A7F3D0; }

        /* Table */
        .card { background: var(--surface); border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.02); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 16px 20px; text-align: left; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--text-muted); border-bottom: 1px solid var(--border); background: #FAFBFB; }
        tbody td { padding: 16px 20px; border-bottom: 1px solid var(--border); font-size: 13.5px; color: var(--text-main); }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: var(--bg); }

        /* Badge */
        .badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.3px; }
        .badge.pending  { background: var(--warning-bg); color: var(--warning); }
        .badge.approved { background: var(--success-bg); color: var(--success); }
        .badge.rejected { background: #FEF2F2; color: var(--danger); }

        /* Buttons */
        .btn-approve { background: var(--success-bg); color: var(--success); border: 1px solid #A7F3D0; padding: 7px 14px; border-radius: 10px; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit; transition: all .2s; }
        .btn-reject  { background: #FEF2F2; color: var(--danger); border: 1px solid #FECACA; padding: 7px 14px; border-radius: 10px; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit; margin-left: 6px; transition: all .2s; }
        .btn-approve:hover { background: var(--success); color: #fff; border-color: var(--success); }
        .btn-reject:hover  { background: var(--danger); color: #fff; border-color: var(--danger); }

        .actions { display: flex; gap: 6px; }
    </style>
    <link rel="stylesheet" href="/css/responsive-mobile.css">
</head>
<body>
<div class="shell">

    @php
        $pendingCount = \App\Models\Vendor::where('status','pending')->count();
        $approvedCount = \App\Models\Vendor::where('status','approved')->count();
        $rejectedCount = \App\Models\Vendor::where('status','rejected')->count();
    @endphp

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="s-logo">
            <div class="s-logo-icon">🚐</div>
            <div>
                <div class="s-logo-name">MaaS</div>
                <div class="s-logo-sub">Admin Panel</div>
            </div>
        </div>
        <nav class="s-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->is('admin') ? 'active' : '' }}">
                <span class="nav-icon">🏠</span> Dashboard
            </a>
            <a href="{{ route('admin.tracking') }}" class="nav-item {{ request()->is('admin/tracking*') ? 'active' : '' }}">
                <span class="nav-icon">🗺️</span> Live Tracking
            </a>
            <a href="{{ route('admin.vendors') }}" class="nav-item {{ request()->is('admin/vendors*') ? 'active' : '' }}">
                <span class="nav-icon">🚐</span> Vendors
                @if($pendingCount > 0)
                <span class="nav-badge">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.users') }}" class="nav-item {{ request()->is('admin/users*') ? 'active' : '' }}">
                <span class="nav-icon">👥</span> Users
            </a>
            <a href="{{ route('admin.orders') }}" class="nav-item {{ request()->is('admin/orders*') ? 'active' : '' }}">
                <span class="nav-icon">📦</span> Orders
            </a>
        </nav>

        <div class="s-user">
            <div class="u-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div style="flex:1; min-width:0; margin-left:12px;">
                <div class="u-name" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                <div class="u-role">Administrator</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin-left:auto;">
                @csrf
                <button style="background:none;border:none;color:var(--text-muted);font-size:18px;cursor:pointer;" title="Logout">🚪</button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main">
        <header class="topbar">
        <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>

            <div class="topbar-greet">
                <div class="g-name">🚐 Vendor Management</div>
                <div class="g-sub">Review and approve vendor registration requests</div>
            </div>
            <div class="topbar-right">
                <div style="font-size:13px;color:var(--text-muted);font-weight:600;">
                    {{ now()->format('D, d M Y') }}
                </div>
            </div>
        </header>

        <div class="page">
            @if(session('success'))
            <div class="flash success">✅ {{ session('success') }}</div>
            @endif

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="sc-info">
                        <div class="sc-val" style="color:var(--warning);">{{ $pendingCount }}</div>
                        <div class="sc-lbl">Pending Applications</div>
                    </div>
                    <div class="sc-icon icon-orange" style="background:var(--warning-bg);">⏳</div>
                </div>
                <div class="stat-card">
                    <div class="sc-info">
                        <div class="sc-val" style="color:var(--success);">{{ $approvedCount }}</div>
                        <div class="sc-lbl">Approved Vendors</div>
                    </div>
                    <div class="sc-icon icon-green" style="background:var(--success-bg);">✅</div>
                </div>
                <div class="stat-card">
                    <div class="sc-info">
                        <div class="sc-val" style="color:var(--danger);">{{ $rejectedCount }}</div>
                        <div class="sc-lbl">Rejected Vendors</div>
                    </div>
                    <div class="sc-icon icon-red" style="background:#FEF2F2;">❌</div>
                </div>
            </div>

            <!-- Vendors Table -->
            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>Vendor</th>
                            <th>Owner</th>
                            <th>Category</th>
                            <th>Phone</th>
                            <th>Vehicle</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendors as $vendor)
                        <tr>
                            <td><strong>{{ $vendor->business_name }}</strong></td>
                            <td>{{ $vendor->user->name }}<br><small style="color:var(--text-muted);">{{ $vendor->user->email }}</small></td>
                            <td>{{ $vendor->category->emoji }} {{ $vendor->category->name }}</td>
                            <td>{{ $vendor->phone }}</td>
                            <td>{{ $vendor->vehicle_number }}</td>
                            <td>
                                <span class="badge {{ $vendor->status }}">
                                    {{ $vendor->status }}
                                </span>
                            </td>
                            <td>
                                @if($vendor->status === 'pending')
                                <div class="actions">
                                    <form method="POST" action="{{ route('admin.vendors.approve', $vendor->id) }}">
                                        @csrf
                                        <button class="btn-approve">✓ Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.vendors.reject', $vendor->id) }}">
                                        @csrf
                                        <button class="btn-reject">✕ Reject</button>
                                    </form>
                                </div>
                                @else
                                    <span style="color:var(--text-muted);font-size:12px;font-weight:600;">Approved</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:32px;color:var(--text-muted);font-weight:600;">
                                No vendors found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div style="margin-top:20px;">
                {{ $vendors->links() }}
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
