<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Tracking — MaaS Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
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

        .page { flex: 1; overflow: hidden; padding: 24px 32px; display: flex; flex-direction: column; }
        .main-grid { display: flex; gap: 24px; height: 100%; flex: 1; min-height: 0; }
        .left-col { flex: 1; display: flex; flex-direction: column; height: 100%; min-height: 0; }
        .right-col { width: 320px; display: flex; flex-direction: column; height: 100%; min-height: 0; flex-shrink: 0; }

        .card { background: var(--surface); border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.02); display: flex; flex-direction: column; overflow: hidden; height: 100%; }
        .card-header { padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-shrink: 0; }
        .card-title { font-size: 15px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
        .map-container { flex: 1; position: relative; min-height: 0; }
        #tracking-map { height: 100%; width: 100%; z-index: 1; }

        /* Filters */
        .filters { position: absolute; top: 16px; left: 16px; z-index: 1000; display: flex; gap: 8px; flex-wrap: wrap; }
        .fchip { background: #fff; border: 1.5px solid var(--border); border-radius: 999px; padding: 6px 14px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: inherit; transition: all .15s; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .fchip:hover, .fchip.active { background: var(--success-bg); border-color: var(--primary); color: var(--primary); }

        /* Sidebar / Vendor Panel List */
        .card-body { padding: 0; overflow-y: auto; flex: 1; min-height: 0; }
        .vendor-row { display: flex; align-items: center; gap: 12px; padding: 14px 20px; border-bottom: 1px solid var(--border); cursor: pointer; transition: all .15s; }
        .vendor-row:hover { background: var(--bg); }
        .vr-icon { width: 38px; height: 38px; border-radius: 50%; display: grid; place-items: center; font-size: 18px; flex-shrink: 0; }
        .vr-name { font-weight: 700; font-size: 13.5px; color: var(--text-main); }
        .vr-type { font-size: 11.5px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }
        .vr-online { width: 8px; height: 8px; border-radius: 50%; background: #22C55E; margin-left: auto; flex-shrink: 0; box-shadow: 0 0 8px rgba(34,197,94,0.5); }
    </style>
    <link rel="stylesheet" href="/css/responsive-mobile.css">
</head>
<body>
<div class="shell">

    @php
        $pendingVendors = \App\Models\Vendor::where('status','pending')->count();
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
                @if($pendingVendors > 0)
                <span class="nav-badge">{{ $pendingVendors }}</span>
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
                <div class="g-name">🗺️ Live Vendor Tracking</div>
                <div class="g-sub">Monitor dynamic vendor delivery coordinates in real time</div>
            </div>
            <div class="topbar-right">
                <div style="font-size:13px;color:var(--text-muted);font-weight:600;">
                    {{ now()->format('D, d M Y') }}
                </div>
            </div>
        </header>

        <div class="page">
            <div class="main-grid">
                <div class="left-col">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                🗺️ Live Operations Map
                                <span class="badge-live">Live</span>
                            </div>
                        </div>
                        <div class="map-container">
                            <div class="filters">
                                <button class="fchip active" data-cat="all">All Vendors</button>
                                <button class="fchip" data-cat="fish">🐟 Fish</button>
                                <button class="fchip" data-cat="vegetables">🥦 Veg</button>
                                <button class="fchip" data-cat="bakery">🥖 Bakery</button>
                                <button class="fchip" data-cat="ice-cream">🍦 Ice Cream</button>
                                <button class="fchip" data-cat="garbage">♻️ Garbage</button>
                            </div>
                            <div id="tracking-map"></div>
                        </div>
                    </div>
                </div>

                <div class="right-col">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Live Vendors <span id="vendor-count" style="font-size:12px;color:var(--text-muted);font-weight:600;margin-left:6px;">Loading...</span></div>
                        </div>
                        <div class="card-body" id="vendor-list">
                            <div style="text-align:center;padding:32px;color:var(--text-muted);">Loading vendors...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// ══ CUSTOM HTML MARKER ══
class HtmlMarker extends google.maps.OverlayView {
    constructor(o){super();this.pos=o.position;this.html=o.html;this.ax=o.anchor?o.anchor.x:26;this.ay=o.anchor?o.anchor.y:60;this.zIndex=o.zIndex||100;this.div=null;this._clicks=[];if(o.map)this.setMap(o.map);}
    onAdd(){this.div=document.createElement('div');this.div.style.position='absolute';this.div.style.cursor='pointer';this.div.style.zIndex=this.zIndex;this.div.innerHTML=this.html;this._clicks.forEach(fn=>this.div.addEventListener('click',fn));this.getPanes().overlayMouseTarget.appendChild(this.div);}
    draw(){if(!this.div||!this.getProjection())return;const p=this.getProjection().fromLatLngToDivPixel(this.pos);if(p){this.div.style.left=(p.x-this.ax)+'px';this.div.style.top=(p.y-this.ay)+'px';}}
    onRemove(){if(this.div?.parentNode)this.div.parentNode.removeChild(this.div);this.div=null;}
    setPosition(p){this.pos=p;this.draw();}
    getPosition(){return this.pos;}
    setHtml(h){this.html=h;if(this.div)this.div.innerHTML=h;}
    addClick(fn){this._clicks.push(fn);if(this.div)this.div.addEventListener('click',fn);}
}

const map = new google.maps.Map(document.getElementById('tracking-map'), {
    center: {lat: 7.2083, lng: 79.8358},
    zoom: 12,
    mapTypeId: 'hybrid',
    zoomControl: true,
    zoomControlOptions: { position: google.maps.ControlPosition.RIGHT_BOTTOM },
    streetViewControl: false,
    mapTypeControl: false,
    fullscreenControl: false
});

const markers = {};
const colors  = {
    'fish': '#3B82F6', 'vegetables': '#10B981',
    'bakery': '#F59E0B', 'ice-cream': '#EC4899', 'garbage': '#8B5CF6'
};

function makeIconHtml(emoji, color) {
    return `<div style="width:40px;height:40px;border-radius:50%;background:${color};display:grid;place-items:center;font-size:18px;border:3px solid #fff;box-shadow:0 4px 10px rgba(0,0,0,0.15);">${emoji}</div>`;
}

let allVendors = [];

async function loadVendors() {
    try {
        const res = await fetch('/api/vendors/locations');
        allVendors = await res.json();

        // Update markers
        allVendors.forEach(v => {
            const color = colors[v.category_slug] || '#2563EB';
            if (markers[v.id]) {
                markers[v.id].setPosition(new google.maps.LatLng(v.lat, v.lng));
            } else {
                markers[v.id] = new HtmlMarker({
                    position: new google.maps.LatLng(v.lat, v.lng),
                    html: makeIconHtml(v.emoji, color),
                    anchor: { x: 20, y: 20 },
                    map: map
                });
                const infowindow = new google.maps.InfoWindow({
                    content: `<strong>${v.name}</strong><br><small>${v.category}</small>`
                });
                markers[v.id].addClick(() => {
                    infowindow.setPosition(new google.maps.LatLng(v.lat, v.lng));
                    infowindow.open(map);
                });
            }
        });

        // Update vendor list
        const listEl = document.getElementById('vendor-list');
        document.getElementById('vendor-count').textContent = allVendors.length + ' online';

        if (allVendors.length === 0) {
            listEl.innerHTML = '<div style="text-align:center;padding:32px;color:var(--text-muted);">No vendors online</div>';
            return;
        }

        listEl.innerHTML = allVendors.map(v => `
            <div class="vendor-row" onclick="focusVendor(${v.id})">
                <div class="vr-icon" style="background:${colors[v.category_slug] || '#EFF6FF'}22;">
                    ${v.emoji}
                </div>
                <div>
                    <div class="vr-name">${v.name}</div>
                    <div class="vr-type">${v.category}</div>
                </div>
                <div class="vr-online"></div>
            </div>
        `).join('');

    } catch(e) {
        console.log('Error:', e);
    }
}

window.focusVendor = function(id) {
    const marker = markers[id];
    if (marker) {
        map.panTo(marker.getPosition());
        map.setZoom(15);
    }
};

// Filter chips
document.querySelectorAll('.fchip').forEach(chip => {
    chip.addEventListener('click', function() {
        document.querySelectorAll('.fchip').forEach(c => c.classList.remove('active'));
        this.classList.add('active');

        const cat = this.dataset.cat;
        Object.entries(markers).forEach(([id, marker]) => {
            const vendor = allVendors.find(v => v.id == id);
            if (!vendor) return;

            if (cat === 'all' || vendor.category_slug === cat) {
                marker.setMap(map);
            } else {
                marker.setMap(null);
            }
        });
    });
});

loadVendors();
setInterval(loadVendors, 1000); // Poll every 1 second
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
