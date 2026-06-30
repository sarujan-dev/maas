<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Track {{ $vendor->business_name }} — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --blue:      #2563EB;
            --blue-dark: #1D4ED8;
            --blue-light:#EFF6FF;
            --text-1:    #111827;
            --text-2:    #4B5563;
            --text-3:    #9CA3AF;
            --border:    #E5E7EB;
            --surface:   #FFFFFF;
            --bg:        #F8FAFF;
        }
        html, body { height: 100%; font-family: 'Inter', sans-serif; color: var(--text-1); overflow: hidden; }

        .shell { display: grid; grid-template-columns: 1fr 360px; height: 100vh; }

        /* Map */
        #track-map { height: 100%; width: 100%; }

        /* Panel */
        .panel {
            background: var(--surface); border-left: 1px solid var(--border);
            display: flex; flex-direction: column; overflow-y: auto;
        }

        /* Header */
        .panel-header {
            padding: 20px; border-bottom: 1px solid var(--border);
            background: linear-gradient(135deg, #1e3a8a, #2563EB);
            color: #fff;
        }
        .ph-back {
            display: inline-flex; align-items: center; gap: 6px;
            color: rgba(255,255,255,.8); font-size: 13px; font-weight: 500;
            text-decoration: none; margin-bottom: 16px;
            transition: color .15s;
        }
        .ph-back:hover { color: #fff; }
        .ph-vendor { display: flex; align-items: center; gap: 14px; }
        .ph-icon { width: 52px; height: 52px; border-radius: 50%; background: rgba(255,255,255,.2); display: grid; place-items: center; font-size: 24px; border: 2px solid rgba(255,255,255,.3); flex-shrink: 0; }
        .ph-name { font-size: 18px; font-weight: 800; }
        .ph-type { font-size: 13px; color: rgba(255,255,255,.7); margin-top: 2px; }
        .ph-live { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.15); border-radius: 999px; padding: 4px 12px; font-size: 12px; font-weight: 600; margin-top: 8px; }
        .ph-live .dot { width: 7px; height: 7px; border-radius: 50%; background: #4ADE80; animation: blink 1.5s infinite; }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }

        /* ETA card */
        .eta-card {
            margin: 16px; background: var(--blue-light);
            border: 1.5px solid #BFDBFE; border-radius: 14px; padding: 16px;
        }
        .eta-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .eta-num  { font-size: 32px; font-weight: 800; color: var(--blue); line-height: 1; }
        .eta-unit { font-size: 13px; color: var(--text-2); margin-top: 2px; }
        .eta-dist { font-size: 18px; font-weight: 700; color: var(--text-1); }
        .eta-dist-unit { font-size: 12px; color: var(--text-3); }
        .eta-bar  { background: #BFDBFE; border-radius: 999px; height: 6px; overflow: hidden; margin-top: 12px; }
        .eta-fill { height: 100%; border-radius: 999px; background: var(--blue); width: 50%; transition: width 1s ease; }

        /* Info section */
        .info-section { padding: 16px; }
        .info-title { font-weight: 700; font-size: 14px; margin-bottom: 12px; color: var(--text-1); }

        .info-row {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 0; border-bottom: 1px solid var(--border);
        }
        .info-row:last-child { border-bottom: none; }
        .info-icon { width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center; font-size: 16px; flex-shrink: 0; }
        .info-label { font-size: 12px; color: var(--text-3); }
        .info-value { font-size: 13.5px; font-weight: 600; color: var(--text-1); margin-top: 1px; }

        /* Actions */
        .actions { padding: 16px; display: flex; flex-direction: column; gap: 10px; }
        .btn {
            width: 100%; padding: 13px; border-radius: 12px;
            font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 600;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            gap: 8px; text-decoration: none; text-align: center;
            transition: all .15s; border: none;
        }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-primary:hover { background: var(--blue-dark); }
        .btn-outline { background: var(--surface); color: var(--text-1); border: 1.5px solid var(--border); }
        .btn-outline:hover { background: var(--bg); }
        .btn-danger  { background: #FEF2F2; color: #DC2626; border: 1.5px solid #FECACA; }
        .btn-danger:hover { background: #FEE2E2; }

        /* Products preview */
        .products-preview { padding: 0 16px 16px; }
        .product-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 10px 0; border-bottom: 1px solid var(--border);
        }
        .product-item:last-child { border-bottom: none; }
        .pi-name  { font-weight: 500; font-size: 13.5px; }
        .pi-price { font-weight: 700; color: var(--blue); font-size: 13.5px; }
    </style>
</head>
<body>
<div class="shell">

    <!-- MAP -->
    <div id="track-map"></div>

    <!-- PANEL -->
    <div class="panel">

        <!-- Header -->
        <div class="panel-header">
            <a href="{{ route('user.home') }}" class="ph-back">← Back to Map</a>
            <div class="ph-vendor">
                <div class="ph-icon">{{ $vendor->category->emoji }}</div>
                <div>
                    <div class="ph-name">{{ $vendor->business_name }}</div>
                    <div class="ph-type">{{ $vendor->category->name }} · {{ $vendor->user->name }}</div>
                    <div class="ph-live"><span class="dot"></span> Live Tracking</div>
                </div>
            </div>
        </div>

        <!-- ETA Card -->
        <div class="eta-card">
            <div class="eta-top">
                <div>
                    <div class="eta-num" id="eta-min">--</div>
                    <div class="eta-unit">minutes away</div>
                </div>
                <div style="text-align:right;">
                    <div class="eta-dist" id="eta-dist">-- <span class="eta-dist-unit">km</span></div>
                    <div style="font-size:12px;color:var(--text-3);margin-top:2px;">from you</div>
                </div>
            </div>
            <div class="eta-bar"><div class="eta-fill" id="eta-bar-fill"></div></div>
        </div>

        <!-- Vendor Info -->
        <div class="info-section">
            <div class="info-title">Vendor Information</div>
            <div class="info-row">
                <div class="info-icon" style="background:#EFF6FF;">📞</div>
                <div>
                    <div class="info-label">Phone</div>
                    <div class="info-value">{{ $vendor->phone ?? 'Not available' }}</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-icon" style="background:#F0FDF4;">🚐</div>
                <div>
                    <div class="info-label">Vehicle</div>
                    <div class="info-value">{{ $vendor->vehicle_number ?? 'Not available' }}</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-icon" style="background:#FFFBEB;">⭐</div>
                <div>
                    <div class="info-label">Rating</div>
                    <div class="info-value" id="vendor-rating">Loading...</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-icon" style="background:#F5F3FF;">📦</div>
                <div>
                    <div class="info-label">Products</div>
                    <div class="info-value">{{ $vendor->products->count() }} available</div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="actions">
            <a href="{{ route('user.vendor', $vendor->id) }}" class="btn btn-primary">
                🛒 Order from this Vendor
            </a>
            <button class="btn btn-outline" onclick="centerOnVendor()">
                📍 Center on Vendor
            </button>
            <a href="{{ route('user.home') }}" class="btn btn-danger">
                ✕ Stop Tracking
            </a>
        </div>

        <!-- Products Preview -->
        <div class="products-preview">
            <div class="info-title">Available Products</div>
            @foreach($vendor->products()->where('is_available', true)->take(5)->get() as $product)
            <div class="product-item">
                <span class="pi-name">{{ $product->name }}</span>
                <span class="pi-price">Rs {{ number_format($product->price) }}/{{ $product->unit }}</span>
            </div>
            @endforeach
            @if($vendor->products()->where('is_available', true)->count() > 5)
            <a href="{{ route('user.vendor', $vendor->id) }}" style="font-size:13px;color:var(--blue);font-weight:600;display:block;margin-top:10px;">
                View all {{ $vendor->products()->where('is_available', true)->count() }} products →
            </a>
            @endif
        </div>

    </div>
</div>

<script>
const vendorId = {{ $vendor->id }};
const map = L.map('track-map', { zoomControl: false }).setView([7.2083, 79.8358], 14);
L.control.zoom({ position: 'bottomright' }).addTo(map);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

setTimeout(() => map.invalidateSize(), 200);

// Icons
const vendorIcon = L.divIcon({
    className: '',
    html: `<div style="width:48px;height:48px;border-radius:50%;background:#2563EB;display:grid;place-items:center;font-size:22px;border:3px solid #fff;box-shadow:0 3px 12px rgba(37,99,235,.4);">{{ $vendor->category->emoji }}</div>`,
    iconSize: [48,48], iconAnchor: [24,24]
});

const userIcon = L.divIcon({
    className: '',
    html: `<div style="width:16px;height:16px;border-radius:50%;background:#22C55E;border:3px solid #fff;box-shadow:0 0 0 5px rgba(34,197,94,.2);"></div>`,
    iconSize: [16,16], iconAnchor: [8,8]
});

let vendorMarker = null;
let userMarker   = null;
let routeLine    = null;
let userLat      = null;
let userLng      = null;

// Get user location
if (navigator.geolocation) {
    navigator.geolocation.watchPosition(pos => {
        userLat = pos.coords.latitude;
        userLng = pos.coords.longitude;

        if (!userMarker) {
            userMarker = L.marker([userLat, userLng], { icon: userIcon })
                .addTo(map).bindPopup('You are here');
        } else {
            userMarker.setLatLng([userLat, userLng]);
        }
    });
}

// Calculate distance
function calcDist(lat1, lng1, lat2, lng2) {
    const R    = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a    = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLng/2)**2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}

// Center on vendor
function centerOnVendor() {
    if (vendorMarker) map.setView(vendorMarker.getLatLng(), 16);
}

// Track vendor
async function trackVendor() {
    try {
        const res  = await fetch(`/api/vendor/${vendorId}/location`);
        const data = await res.json();

        if (!data.lat) return;

        // Update marker
        if (vendorMarker) {
            vendorMarker.setLatLng([data.lat, data.lng]);
        } else {
            vendorMarker = L.marker([data.lat, data.lng], { icon: vendorIcon })
                .addTo(map).bindPopup('{{ $vendor->business_name }}');
            map.setView([data.lat, data.lng], 15);
        }

        // Update ETA and distance
        if (userLat && userLng) {
            const dist = calcDist(userLat, userLng, data.lat, data.lng);
            const eta  = Math.max(1, Math.round(dist / 0.5));

            document.getElementById('eta-min').textContent  = '~' + eta;
            document.getElementById('eta-dist').innerHTML   = dist.toFixed(1) + ' <span class="eta-dist-unit">km</span>';

            // Update progress bar
            const maxDist = 5;
            const pct = Math.max(10, 100 - (dist/maxDist*100));
            document.getElementById('eta-bar-fill').style.width = pct + '%';

            // Draw route line
            if (routeLine) map.removeLayer(routeLine);
            routeLine = L.polyline(
                [[data.lat, data.lng], [userLat, userLng]],
                { color: '#2563EB', weight: 4, opacity: .7, dashArray: '10 8' }
            ).addTo(map);

            // Fit both in view
            map.fitBounds([
                [data.lat, data.lng],
                [userLat, userLng]
            ], { padding: [60, 60] });
        }

    } catch(e) {
        console.log('Track error:', e);
    }
}

// Load vendor rating
async function loadRating() {
    try {
        const res  = await fetch(`/api/vendor/${vendorId}/rating`);
        const data = await res.json();
        const el   = document.getElementById('vendor-rating');
        if (el) {
            el.textContent = data.rating > 0
                ? `⭐ ${data.rating}/5 (${data.total} reviews)`
                : 'No ratings yet';
        }
    } catch(e) {}
}

trackVendor();
loadRating();
setInterval(trackVendor, 5000);
</script>
</body>
</html>
