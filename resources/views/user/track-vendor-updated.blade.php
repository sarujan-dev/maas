<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Track {{ $vendor->business_name }} — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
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
        html, body { height: 100%; font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-main); overflow: hidden; background: var(--bg); }
        .shell { display: grid; grid-template-columns: 1fr 400px; height: 100vh; }

        /* Map */
        .map-wrap { position: relative; }
        #track-map { height: 100%; width: 100%; }
        .map-controls { position: absolute; top: 14px; left: 14px; z-index: 500; display: flex; gap: 8px; }
        .map-ctrl-btn { background: #fff; border: none; border-radius: 10px; padding: 9px 14px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12.5px; font-weight: 600; cursor: pointer; box-shadow: 0 2px 10px rgba(0,0,0,.12); transition: all .15s; }
        .map-ctrl-btn:hover { background: var(--primary); color: #fff; }
        .live-badge { position: absolute; top: 14px; right: 14px; z-index: 500; background: #fff; border-radius: 10px; padding: 8px 14px; box-shadow: 0 2px 10px rgba(0,0,0,.12); display: flex; align-items: center; gap: 7px; font-size: 12.5px; font-weight: 600; }
        .live-dot { width: 8px; height: 8px; border-radius: 50%; background: #22C55E; animation: blink 1.5s infinite; }

        /* Map legend */
        .map-legend { position: absolute; bottom: 16px; left: 16px; z-index: 500; background: rgba(255,255,255,.95); backdrop-filter: blur(8px); border-radius: 12px; padding: 12px 16px; box-shadow: 0 4px 14px rgba(0,0,0,.1); }
        .legend-item { display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 600; color: var(--text-main); margin-bottom: 6px; }
        .legend-item:last-child { margin-bottom: 0; }
        .legend-line { width: 24px; height: 4px; border-radius: 2px; flex-shrink: 0; }

        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }

        /* Panel */
        .panel { background: var(--surface); border-left: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; }
        .panel-header { padding: 24px; border-bottom: 1px solid var(--border); background: linear-gradient(135deg, #1E1B4B, #312E81); color: #fff; flex-shrink: 0; }
        .ph-back { display: inline-flex; align-items: center; gap: 8px; color: rgba(255,255,255,.8); font-size: 13.5px; font-weight: 600; text-decoration: none; margin-bottom: 20px; transition: color .2s; }
        .ph-back:hover { color: #fff; }
        .ph-vendor { display: flex; align-items: center; gap: 16px; }
        .ph-icon { width: 56px; height: 56px; border-radius: 16px; background: rgba(255,255,255,.1); display: grid; place-items: center; font-size: 26px; border: 1.5px solid rgba(255,255,255,.15); flex-shrink: 0; }
        .ph-name { font-size: 18px; font-weight: 800; letter-spacing: -0.5px; }
        .ph-type { font-size: 13px; color: rgba(255,255,255,.7); margin-top: 3px; font-weight: 500; }
        .ph-live { display: inline-flex; align-items: center; gap: 6px; background: rgba(16,185,129,0.15); color: #34D399; border-radius: 999px; padding: 4px 12px; font-size: 12px; font-weight: 700; margin-top: 10px; border: 1px solid rgba(52,211,153,0.2); }
        .ph-live .dot { width: 7px; height: 7px; border-radius: 50%; background: #34D399; animation: blink 1.5s infinite; }
        #live-status { font-size: 11px; color: rgba(255,255,255,.65); margin-top: 5px; }

        .panel-body { flex: 1; overflow-y: auto; display: flex; flex-direction: column; min-height: 0; }

        /* ETA card */
        .eta-card { margin: 20px 24px; background: rgba(99,102,241,.05); border: 1px solid rgba(99,102,241,.15); border-radius: 18px; padding: 20px; }
        .eta-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
        .eta-num  { font-size: 32px; font-weight: 800; color: var(--primary); line-height: 1; }
        .eta-unit { font-size: 12px; color: var(--text-muted); font-weight: 600; margin-top: 4px; }
        .eta-dist { font-size: 18px; font-weight: 800; color: var(--text-main); }
        .eta-mode { font-size: 11.5px; color: var(--primary); font-weight: 600; margin-top: 4px; }
        .eta-bar  { background: var(--border); border-radius: 999px; height: 6px; overflow: hidden; margin-top: 14px; }
        .eta-fill { height: 100%; border-radius: 999px; background: var(--primary); width: 50%; transition: width 1s ease; }

        /* Route info */
        .route-card { margin: 0 24px 16px; border-radius: 14px; padding: 14px; border: 1px solid; font-size: 13px; font-weight: 600; display: none; }

        /* Proximity card */
        .proximity-card { margin: 0 24px 16px; border-radius: 14px; padding: 12px 14px; border: 1px solid var(--border); font-size: 13px; font-weight: 600; display: none; }

        /* Info */
        .info-section { padding: 0 24px 20px; }
        .info-title { font-weight: 800; font-size: 13px; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-row { display: flex; align-items: center; gap: 14px; padding: 12px 0; border-bottom: 1px solid var(--border); }
        .info-row:last-child { border-bottom: none; }
        .info-icon { width: 38px; height: 38px; border-radius: 12px; display: grid; place-items: center; font-size: 18px; flex-shrink: 0; }
        .info-label { font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; }
        .info-value { font-size: 14px; font-weight: 600; color: var(--text-main); margin-top: 2px; }

        /* Actions */
        .actions { padding: 0 24px 20px; display: flex; flex-direction: column; gap: 10px; }
        .btn { width: 100%; padding: 12px; border-radius: 12px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; text-align: center; transition: all .2s; border: none; }
        .btn-primary { background: var(--primary); color: #fff; box-shadow: 0 4px 12px rgba(99,102,241,.2); }
        .btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); }
        .btn-outline { background: var(--surface); color: var(--text-main); border: 1.5px solid var(--border); }
        .btn-outline:hover { background: var(--bg); }
        .btn-danger { background: #FEF2F2; color: var(--danger); border: 1px solid rgba(239,68,68,.2); }
        .btn-danger:hover { background: var(--danger); color: #fff; }

        /* Products */
        .products-preview { padding: 0 24px 24px; border-top: 1px solid var(--border); margin-top: 10px; padding-top: 20px; }
        .product-item { display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border); }
        .product-item:last-child { border-bottom: none; }
        .pi-name  { font-weight: 600; font-size: 13.5px; }
        .pi-price { font-weight: 700; color: var(--primary); font-size: 13.5px; }
    </style>
</head>
<body>
<div class="shell">

    <!-- MAP -->
    <div class="map-wrap">
        <div class="map-controls">
            <button class="map-ctrl-btn" onclick="centerOnVendor()">🚐 Vendor</button>
            <button class="map-ctrl-btn" onclick="centerOnUser()">🧍 Me</button>
            <button class="map-ctrl-btn" onclick="fitBoth()">⛶ Both</button>
        </div>
        <div class="live-badge">
            <div class="live-dot"></div>
            <span id="map-status">Live</span>
        </div>
        <!-- Map legend -->
        <div class="map-legend">
            <div class="legend-item"><div class="legend-line" style="background:#EF4444;"></div> Vendor's route</div>
            <div class="legend-item"><div class="legend-line" style="background:#3B82F6;"></div> Distance to vendor</div>
            <div class="legend-item"><div class="legend-line" style="background:#10B981;border:2px dashed #10B981;height:0;border-top:3px dashed #10B981;width:24px;"></div> On vendor's route</div>
        </div>
        <div id="track-map"></div>
    </div>

    <!-- PANEL -->
    <div class="panel">
        <div class="panel-header">
            <a href="{{ route('user.home') }}" class="ph-back">← Back to Map</a>
            <div class="ph-vendor">
                <div class="ph-icon">{{ $vendor->category->emoji }}</div>
                <div>
                    <div class="ph-name">{{ $vendor->business_name }}</div>
                    <div class="ph-type">{{ $vendor->category->name }} · {{ $vendor->user->name }}</div>
                    <div class="ph-live"><span class="dot"></span> Live Tracking</div>
                    <div id="live-status">Connecting...</div>
                </div>
            </div>
        </div>

        <div class="panel-body">

            <!-- ETA Card -->
            <div class="eta-card">
                <div class="eta-top">
                    <div>
                        <div class="eta-num" id="eta-min">--</div>
                        <div class="eta-unit">minutes away</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="eta-dist" id="eta-dist">--</div>
                        <div class="eta-mode" id="eta-mode">Calculating...</div>
                        <div style="font-size:11px;color:var(--text-muted);margin-top:2px;" id="eta-updated"></div>
                    </div>
                </div>
                <div class="eta-bar"><div class="eta-fill" id="eta-bar-fill"></div></div>
            </div>

            <!-- Route status -->
            <div class="route-card" id="route-info">
                <span id="route-status">Loading route...</span>
            </div>

            <!-- Proximity status -->
            <div class="proximity-card" id="proximity-status"></div>

            <!-- Vendor Info -->
            <div class="info-section">
                <div class="info-title">Vendor Information</div>
                <div class="info-row">
                    <div class="info-icon" style="background:var(--info-bg);">📞</div>
                    <div>
                        <div class="info-label">Phone</div>
                        <div class="info-value">{{ $vendor->phone ?? 'Not available' }}</div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon" style="background:var(--success-bg);">🚐</div>
                    <div>
                        <div class="info-label">Vehicle</div>
                        <div class="info-value">{{ $vendor->vehicle_number ?? 'Not available' }}</div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon" style="background:var(--warning-bg);">⭐</div>
                    <div>
                        <div class="info-label">Rating</div>
                        <div class="info-value" id="vendor-rating">Loading...</div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon" style="background:var(--purple-bg);">📦</div>
                    <div>
                        <div class="info-label">Products</div>
                        <div class="info-value">{{ $vendor->products->count() }} available</div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="actions">
                <a href="{{ route('user.vendor', $vendor->id) }}" class="btn btn-primary">🛒 Order from this Vendor</a>
                <button class="btn btn-outline" onclick="fitBoth()">⛶ Fit Both on Map</button>
                <a href="{{ route('user.home') }}" class="btn btn-danger">✕ Stop Tracking</a>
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
                <a href="{{ route('user.vendor', $vendor->id) }}" style="font-size:13px;color:var(--primary);font-weight:600;display:block;margin-top:12px;text-decoration:none;">
                    View all {{ $vendor->products()->where('is_available', true)->count() }} products →
                </a>
                @endif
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

const vendorId = {{ $vendor->id }};

// ══ MAP ══
const map = new google.maps.Map(document.getElementById('track-map'), {
    center: {lat: 7.2083, lng: 79.8358},
    zoom: 15,
    mapTypeId: 'hybrid',
    zoomControl: true,
    zoomControlOptions: { position: google.maps.ControlPosition.RIGHT_BOTTOM },
    streetViewControl: false,
    mapTypeControl: false,
    fullscreenControl: false
});

const directionsService = new google.maps.DirectionsService();

const colors = { 'fish':'#3B82F6','vegetables':'#10B981','bakery':'#F59E0B','ice-cream':'#EC4899','garbage':'#8B5CF6' };
const vendorColor = colors['{{ $vendor->category->slug }}'] || '#10B981';

// ══ ICON BUILDERS ══
function makeVendorHtml(bearing) {
    return `<div style="width:52px;height:60px;filter:drop-shadow(0 3px 8px ${vendorColor}80)">
        <div style="width:0;height:0;border-left:7px solid transparent;border-right:7px solid transparent;border-bottom:12px solid ${vendorColor};margin:0 auto;margin-bottom:-2px;transform:rotate(${bearing}deg);"></div>
        <div style="width:52px;height:52px;border-radius:50%;background:${vendorColor};display:grid;place-items:center;font-size:24px;border:3px solid #fff;box-shadow:0 3px 12px ${vendorColor}66;">{{ $vendor->category->emoji }}</div>
    </div>`;
}

// ══ STATE ══
let vendorMarker  = null;
let userMarker    = null;
let blueRenderer  = null;   // BLUE — distance to vendor
let greenLine     = null;   // GREEN — customer to nearest route point
let redRoute      = null;   // RED — vendor's planned route
let userLat=null, userLng=null;
let lastVendorLat=null, lastVendorLng=null;
let lastRouteTime=0, currentBearing=0, routeLoaded=false;
let vendorRouteCoords=[];

// ══ DISTANCE CALC ══
function calcDist(lat1,lng1,lat2,lng2) {
    const R=6371,dLat=(lat2-lat1)*Math.PI/180,dLng=(lng2-lng1)*Math.PI/180;
    const a=Math.sin(dLat/2)**2+Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLng/2)**2;
    return R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));
}

// ══ BEARING ══
function calcBearing(lat1,lng1,lat2,lng2) {
    const dLng=(lng2-lng1)*Math.PI/180;
    const y=Math.sin(dLng)*Math.cos(lat2*Math.PI/180);
    const x=Math.cos(lat1*Math.PI/180)*Math.sin(lat2*Math.PI/180)-Math.sin(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.cos(dLng);
    return (Math.atan2(y,x)*180/Math.PI+360)%360;
}

// ══ MAP CONTROLS ══
function centerOnVendor() { if(vendorMarker) { map.panTo(vendorMarker.getPosition()); map.setZoom(16); } }
function centerOnUser()   { if(userLat) { map.panTo(new google.maps.LatLng(userLat,userLng)); map.setZoom(16); } }
function fitBoth() {
    const bounds = new google.maps.LatLngBounds();
    let hasPoints = false;
    if(vendorMarker) { bounds.extend(vendorMarker.getPosition()); hasPoints=true; }
    if(userLat) { bounds.extend(new google.maps.LatLng(userLat,userLng)); hasPoints=true; }
    vendorRouteCoords.forEach(c => { bounds.extend(new google.maps.LatLng(c[0],c[1])); hasPoints=true; });
    if(hasPoints) map.fitBounds(bounds, {top:50,bottom:50,left:50,right:50});
}

// ══ LOAD VENDOR PLANNED ROUTE (RED) ══
async function loadVendorRoute() {
    if (routeLoaded) return;
    routeLoaded = true;
    try {
        const res  = await fetch(`/api/vendor/${vendorId}/route?t=`+Date.now());
        const data = await res.json();

        if (!data.route || !data.route.route_coordinates) {
            document.getElementById('route-status').textContent = '⚠️ No route set by vendor';
            document.getElementById('route-info').style.display = 'block';
            document.getElementById('route-info').style.background = '#FFFBEB';
            document.getElementById('route-info').style.borderColor = '#FDE68A';
            document.getElementById('route-info').style.color = '#D97706';
            return;
        }

        const coords = data.route.route_coordinates;
        if (!Array.isArray(coords) || coords.length < 2) return;

        const path = coords.map(c => ({lat: parseFloat(c.lat), lng: parseFloat(c.lng)}));
        vendorRouteCoords = coords.map(c => [parseFloat(c.lat), parseFloat(c.lng)]);

        if (redRoute) redRoute.setMap(null);

        redRoute = new google.maps.Polyline({
            path: path,
            strokeColor: '#EF4444',
            strokeWeight: 4,
            strokeOpacity: 0.75,
            map: map
        });

        const bounds = new google.maps.LatLngBounds();
        path.forEach(p => bounds.extend(p));
        map.fitBounds(bounds, {top:40,bottom:40,left:40,right:40});

        document.getElementById('route-status').textContent = '🔴 Vendor\'s planned route';
        document.getElementById('route-info').style.display = 'block';
        document.getElementById('route-info').style.background = '#FEF2F2';
        document.getElementById('route-info').style.borderColor = '#FECACA';
        document.getElementById('route-info').style.color = '#DC2626';

    } catch(e) { console.log('Route error:', e); }
}

// ══ CHECK PROXIMITY TO VENDOR ROUTE ══
function isNearRoute(lat, lng, threshold=0.5) {
    for (const coord of vendorRouteCoords) {
        if (calcDist(lat, lng, coord[0], coord[1]) <= threshold) return true;
    }
    return false;
}

function getNearestRoutePoint(lat, lng) {
    let minDist = Infinity, nearest = null;
    vendorRouteCoords.forEach(c => {
        const d = calcDist(lat, lng, c[0], c[1]);
        if (d < minDist) { minDist=d; nearest=c; }
    });
    return nearest;
}

// ══ REAL ROAD ROUTE via Google Directions (BLUE) ══
async function updateRoadRoute(vLat,vLng,uLat,uLng) {
    if (Date.now()-lastRouteTime<6000) return;
    lastRouteTime=Date.now();

    // Remove old green line
    if (greenLine) { greenLine.setMap(null); greenLine=null; }

    try {
        const request = {
            origin: new google.maps.LatLng(vLat, vLng),
            destination: new google.maps.LatLng(uLat, uLng),
            travelMode: google.maps.TravelMode.DRIVING
        };

        directionsService.route(request, function(result, status) {
            if (status === 'OK') {
                if (blueRenderer) blueRenderer.setMap(null);
                blueRenderer = new google.maps.DirectionsRenderer({
                    map: map,
                    directions: result,
                    suppressMarkers: true,
                    polylineOptions: { strokeColor: '#3B82F6', strokeWeight: 5, strokeOpacity: 0.8 }
                });

                const leg = result.routes[0].legs[0];
                const duration = Math.max(1, Math.round(leg.duration.value / 60));
                const distance = (leg.distance.value / 1000).toFixed(1);

                document.getElementById('eta-min').textContent  = '~'+duration;
                document.getElementById('eta-dist').textContent = distance+' km';
                document.getElementById('eta-mode').textContent = '🔵 Via real roads';
                document.getElementById('eta-updated').textContent = 'Updated '+new Date().toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
                document.getElementById('map-status').textContent = duration+' min';

                const pct=Math.max(10,Math.min(90,100-(parseFloat(distance)/5*100)));
                document.getElementById('eta-bar-fill').style.width=pct+'%';
            } else {
                // Fallback straight line
                if (blueRenderer) blueRenderer.setMap(null);
                const dist=calcDist(vLat,vLng,uLat,uLng);
                const eta=Math.max(1,Math.round(dist/0.5));
                document.getElementById('eta-min').textContent  = '~'+eta;
                document.getElementById('eta-dist').textContent = dist.toFixed(1)+' km';
                document.getElementById('eta-mode').textContent = '📏 Straight-line estimate';
            }
        });
    } catch(e) {
        console.log('Directions error:', e);
    }

    // ══ PROXIMITY CHECK ══
    if (vendorRouteCoords.length > 0) {
        const nearRoute = isNearRoute(uLat, uLng, 0.5);
        const proximityEl = document.getElementById('proximity-status');
        proximityEl.style.display = 'block';

        if (nearRoute) {
            proximityEl.textContent = '✅ You are on the vendor\'s route!';
            proximityEl.style.background  = '#ECFDF5';
            proximityEl.style.color       = '#059669';
            proximityEl.style.borderColor = '#A7F3D0';

            const nearest = getNearestRoutePoint(uLat, uLng);
            if (nearest) {
                greenLine = new google.maps.Polyline({
                    path: [{lat:uLat,lng:uLng},{lat:nearest[0],lng:nearest[1]}],
                    strokeColor: '#10B981', strokeWeight: 3, strokeOpacity: 0.8,
                    icons: [{icon:{path:'M 0,-1 0,1',strokeOpacity:1,scale:3},offset:'0',repeat:'12px'}],
                    map: map
                });
            }
        } else {
            proximityEl.textContent = '⚠️ You are not on the vendor\'s route';
            proximityEl.style.background  = '#FFFBEB';
            proximityEl.style.color       = '#D97706';
            proximityEl.style.borderColor = '#FDE68A';
        }
    }
}

// ══ UPDATE VENDOR POSITION ══
function updatePosition(newLat, newLng) {
    const moved=lastVendorLat!==null&&(Math.abs(newLat-lastVendorLat)>0.000001||Math.abs(newLng-lastVendorLng)>0.000001);
    const newPos = new google.maps.LatLng(newLat, newLng);

    if (vendorMarker) {
        if (moved) {
            currentBearing=calcBearing(lastVendorLat,lastVendorLng,newLat,newLng);
            vendorMarker.setHtml(makeVendorHtml(currentBearing));
            vendorMarker.setPosition(newPos);
            map.panTo(newPos);
            document.getElementById('live-status').textContent='🚐 Moving...';
            document.getElementById('map-status').textContent='Moving';
        } else {
            document.getElementById('live-status').textContent='📍 Standing by';
        }
    } else {
        vendorMarker = new HtmlMarker({position: newPos, html: makeVendorHtml(0), anchor:{x:26,y:60}, map: map});
        map.panTo(newPos);
        map.setZoom(16);
        document.getElementById('live-status').textContent='✅ Connected';
    }

    lastVendorLat=newLat; lastVendorLng=newLng;
    if (userLat&&userLng) updateRoadRoute(newLat,newLng,userLat,userLng);
}

// ══ USER LOCATION ══
if (navigator.geolocation) {
    navigator.geolocation.watchPosition(pos=>{
        userLat=pos.coords.latitude; userLng=pos.coords.longitude;
        const uPos = new google.maps.LatLng(userLat, userLng);
        if (!userMarker) {
            const userHtml = `<div style="position:relative;width:22px;height:22px;background:#4285F4;border:3px solid #fff;border-radius:50%;box-shadow:0 0 10px rgba(66,133,244,0.6);display:grid;place-items:center;">
                <div style="position:absolute;width:100%;height:100%;background:#4285F4;border-radius:50%;opacity:0.3;animation:pulseBlue 2s infinite;z-index:-1;"></div>
                <style>
                    @keyframes pulseBlue {
                        0% { transform: scale(1); opacity: 0.4; }
                        70% { transform: scale(2.2); opacity: 0; }
                        100% { transform: scale(1); opacity: 0; }
                    }
                </style>
            </div>`;
            userMarker = new HtmlMarker({position: uPos, html: userHtml, anchor:{x:11,y:11}, zIndex: 9999, map: map});
            map.setCenter(uPos);
            map.setZoom(15);
        } else {
            userMarker.setPosition(uPos);
        }
    }, err=>console.log('GPS:',err.message), {enableHighAccuracy:true,maximumAge:0});
}

// ══ LOAD INITIAL ══
async function loadInitialPosition() {
    try {
        const res=await fetch(`/api/vendor/${vendorId}/location?t=`+Date.now());
        const data=await res.json();
        if(data.lat) updatePosition(parseFloat(data.lat),parseFloat(data.lng));
    } catch(e){}
}

// ══ RATING ══
async function loadRating() {
    try {
        const res=await fetch(`/api/vendor/${vendorId}/rating`);
        const data=await res.json();
        const el=document.getElementById('vendor-rating');
        if(el) el.textContent=data.rating>0?`⭐ ${data.rating}/5 (${data.total} reviews)`:'No ratings yet';
    } catch(e){}
}

// ══ PUSHER ══
@if(env('PUSHER_APP_KEY'))
try {
    const pusher=new Pusher('{{ env("PUSHER_APP_KEY") }}',{cluster:'{{ env("PUSHER_APP_CLUSTER") }}'});
    const channel=pusher.subscribe('vendor.'+vendorId);
    channel.bind('location.updated',data=>updatePosition(parseFloat(data.lat),parseFloat(data.lng)));
    channel.bind('pusher:subscription_succeeded',()=>{document.getElementById('live-status').textContent='🟢 Real-time connected';});
    pusher.connection.bind('disconnected',()=>{document.getElementById('live-status').textContent='🔴 Reconnecting...';});
} catch(e){}
@endif

// ══ POLLING ══
setInterval(async()=>{
    try {
        const res=await fetch(`/api/vendor/${vendorId}/location?t=`+Date.now());
        const data=await res.json();
        if(data.lat){
            const lat=parseFloat(data.lat),lng=parseFloat(data.lng);
            if(lat!==lastVendorLat||lng!==lastVendorLng) updatePosition(lat,lng);
        }
    } catch(e){}
},1000);

// ══ START ══
loadInitialPosition();
loadVendorRoute();
loadRating();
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
</body>
</html>
