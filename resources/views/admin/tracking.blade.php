<!DOCTYPE html>
<html>
<head>
    <title>Live Tracking - MaaS Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; }

        .topnav {
            background: #fff; border-bottom: 1px solid #E5E7EB;
            padding: 14px 24px; display: flex;
            align-items: center; justify-content: space-between;
        }
        .topnav .logo { font-size: 18px; font-weight: 800; color: #2563EB; }
        .back { color: #2563EB; font-weight: 600; font-size: 13px; text-decoration: none; }

        .layout { display: grid; grid-template-columns: 1fr 280px; height: calc(100vh - 57px); }

        #tracking-map { height: 100%; width: 100%; }

        .vendor-panel {
            background: #fff; border-left: 1px solid #E5E7EB;
            display: flex; flex-direction: column; overflow: hidden;
        }
        .panel-head {
            padding: 16px 20px; border-bottom: 1px solid #E5E7EB;
            font-weight: 700; font-size: 15px;
        }
        .panel-head span { color: #9CA3AF; font-weight: 400; font-size: 13px; margin-left: 6px; }
        .vendor-list { flex: 1; overflow-y: auto; }

        .vendor-row {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 20px; border-bottom: 1px solid #F3F4F6;
        }
        .vr-icon { width: 36px; height: 36px; border-radius: 50%; display: grid; place-items: center; font-size: 16px; flex-shrink: 0; }
        .vr-name { font-weight: 600; font-size: 13px; }
        .vr-type { font-size: 11.5px; color: #9CA3AF; }
        .vr-online { width: 8px; height: 8px; border-radius: 50%; background: #22C55E; margin-left: auto; flex-shrink: 0; }

        /* Filters */
        .filters {
            position: absolute; top: 16px; left: 16px; z-index: 500;
            display: flex; gap: 8px; flex-wrap: wrap;
        }
        .fchip {
            background: #fff; border: 1.5px solid #E5E7EB;
            border-radius: 999px; padding: 6px 14px;
            font-size: 12px; font-weight: 500; cursor: pointer;
            font-family: 'Inter', sans-serif; transition: all .15s;
        }
        .fchip:hover, .fchip.active {
            background: #EFF6FF; border-color: #2563EB; color: #2563EB;
        }
        .map-wrap { position: relative; }
    </style>
</head>
<body>

<div class="topnav">
    <div class="logo">🗺️ Global Tracking Center</div>
    <a href="{{ route('admin.dashboard') }}" class="back">← Dashboard</a>
</div>

<div class="layout">

    <!-- Map -->
    <div class="map-wrap">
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

    <!-- Vendor List Panel -->
    <div class="vendor-panel">
        <div class="panel-head">
            Live Vendors
            <span id="vendor-count">Loading...</span>
        </div>
        <div class="vendor-list" id="vendor-list">
            <div style="text-align:center;padding:32px;color:#9CA3AF;">Loading vendors...</div>
        </div>
    </div>
</div>

<script>
const map = L.map('tracking-map').setView([7.2083, 79.8358], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

const markers = {};
const colors  = {
    'fish': '#3B82F6', 'vegetables': '#22C55E',
    'bakery': '#F97316', 'ice-cream': '#EC4899', 'garbage': '#8B5CF6'
};

function makeIcon(emoji, color) {
    return L.divIcon({
        className: '',
        html: `<div style="width:40px;height:40px;border-radius:50%;background:${color};display:grid;place-items:center;font-size:18px;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.2);">${emoji}</div>`,
        iconSize: [40,40], iconAnchor: [20,20]
    });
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
                markers[v.id].setLatLng([v.lat, v.lng]);
            } else {
                markers[v.id] = L.marker([v.lat, v.lng], { icon: makeIcon(v.emoji, color) })
                    .addTo(map)
                    .bindPopup(`<strong>${v.name}</strong><br><small>${v.category}</small>`);
            }
        });

        // Update vendor list
        const listEl = document.getElementById('vendor-list');
        document.getElementById('vendor-count').textContent = allVendors.length + ' online';

        if (allVendors.length === 0) {
            listEl.innerHTML = '<div style="text-align:center;padding:32px;color:#9CA3AF;">No vendors online</div>';
            return;
        }

        listEl.innerHTML = allVendors.map(v => `
            <div class="vendor-row">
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
                map.addLayer(marker);
            } else {
                map.removeLayer(marker);
            }
        });
    });
});

loadVendors();
setInterval(loadVendors, 5000);
</script>
</body>
</html>
