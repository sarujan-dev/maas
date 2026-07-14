<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Track Order — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #10B981; --primary-hover: #059669;
            --bg: #F8FAFC; --surface: #FFFFFF;
            --text-main: #0F172A; --text-muted: #64748B;
            --border: #E2E8F0; --success: #10B981; --success-bg: #ECFDF5;
            --warning: #F59E0B; --danger: #EF4444;
            --info: #3B82F6; --purple: #8B5CF6;
        }
        html, body { height: 100%; font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-main); overflow: hidden; background: var(--bg); }
        .shell { display: grid; grid-template-columns: 1fr 400px; height: 100vh; }

        /* Map */
        .map-wrap { position: relative; }
        #map { height: 100%; width: 100%; }

        /* Route legend */
        .map-legend { position: absolute; bottom: 30px; left: 16px; z-index: 500; background: rgba(255,255,255,.95); backdrop-filter: blur(8px); border-radius: 12px; padding: 12px 16px; box-shadow: 0 4px 14px rgba(0,0,0,.1); border: 1px solid var(--border); }
        .legend-row { display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 600; color: var(--text-main); margin-bottom: 6px; }
        .legend-row:last-child { margin-bottom: 0; }
        .legend-line { width: 22px; height: 4px; border-radius: 2px; flex-shrink: 0; }

        /* Panel */
        .panel { background: var(--surface); border-left: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; }
        .panel-header { padding: 24px; border-bottom: 1px solid var(--border); background: linear-gradient(135deg, #1E1B4B, #312E81); color: #fff; flex-shrink: 0; }
        .ph-back { display: inline-flex; align-items: center; gap: 8px; color: rgba(255,255,255,.8); font-size: 13.5px; font-weight: 600; text-decoration: none; margin-bottom: 20px; transition: color .2s; }
        .ph-back:hover { color: #fff; }
        .ph-title { font-size: 18px; font-weight: 800; letter-spacing: -0.5px; }
        .panel-body { flex: 1; overflow-y: auto; display: flex; flex-direction: column; min-height: 0; }

        .order-hero { margin: 20px 24px 10px; background: linear-gradient(135deg, #10B981, #059669); border-radius: 18px; padding: 20px; color: #fff; box-shadow: 0 4px 15px rgba(16,185,129,0.2); }
        .oh-id { font-size: 12px; opacity: .8; font-weight: 600; margin-bottom: 6px; letter-spacing: 0.5px; }
        .oh-status { font-size: 20px; font-weight: 800; margin-bottom: 16px; letter-spacing: -0.5px; }
        .oh-eta { background: rgba(255,255,255,.15); border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; gap: 12px; border: 1px solid rgba(255,255,255,0.1); }
        .oh-eta .num { font-size: 32px; font-weight: 800; line-height: 1; }
        .oh-eta .lbl { font-size: 12px; opacity: .9; font-weight: 500; }
        .oh-route { margin-top: 12px; background: rgba(255,255,255,.1); border-radius: 10px; padding: 10px 14px; font-size: 12.5px; font-weight: 600; display: flex; align-items: center; gap: 8px; }

        .otp-banner { margin: 10px 24px 10px; background: rgba(16,185,129,.05); border: 1px dashed var(--primary); border-radius: 14px; padding: 14px 16px; display: flex; align-items: center; justify-content: space-between; }
        .otp-title { font-size: 12px; font-weight: 700; color: var(--text-muted); }
        .otp-code { font-size: 18px; font-weight: 800; color: var(--primary); letter-spacing: 2px; }

        .card { background: var(--surface); border-radius: 18px; border: 1px solid var(--border); padding: 20px; margin: 10px 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .card-title { font-weight: 800; font-size: 14px; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-main); }

        .timeline { display: flex; flex-direction: column; }
        .tl-item { display: flex; gap: 14px; padding-bottom: 20px; position: relative; }
        .tl-item:last-child { padding-bottom: 0; }
        .tl-item::before { content: ''; position: absolute; left: 15px; top: 32px; width: 2px; bottom: 0; background: var(--border); }
        .tl-item:last-child::before { display: none; }
        .tl-icon { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; font-size: 13px; flex-shrink: 0; z-index: 1; border: 2px solid var(--border); background: var(--surface); font-weight: bold; color: var(--text-muted); }
        .tl-item.done .tl-icon { background: var(--success); border-color: var(--success); color: #fff; }
        .tl-item.active .tl-icon { background: var(--primary); border-color: var(--primary); color: #fff; box-shadow: 0 0 0 4px rgba(16,185,129,.15); }
        .tl-info { padding-top: 4px; }
        .tl-title { font-weight: 700; font-size: 13.5px; color: var(--text-main); }
        .tl-time { font-size: 12px; color: var(--text-muted); margin-top: 2px; font-weight: 500; }

        .order-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 13.5px; font-weight: 500; }
        .order-item:last-of-type { border-bottom: none; }
        .order-total { display: flex; justify-content: space-between; font-weight: 800; font-size: 16px; padding-top: 14px; margin-top: 8px; border-top: 1px solid var(--border); }
        .order-total span:last-child { color: var(--primary); }

        .flash-success { background: var(--success-bg); color: var(--success); border: 1px solid #A7F3D0; border-radius: 12px; padding: 14px 18px; font-size: 13.5px; font-weight: 600; margin: 20px 24px 0; }

        /* Rating modal */
        .rating-modal { position: fixed; inset: 0; background: rgba(15,23,42,.3); backdrop-filter: blur(8px); z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .rating-box { background: var(--surface); border-radius: 24px; padding: 32px; width: 100%; max-width: 420px; text-align: center; box-shadow: 0 20px 60px rgba(15,23,42,.15); border: 1px solid var(--border); }
        .star-row { display: flex; justify-content: center; gap: 12px; margin-bottom: 24px; }
        .star-btn { font-size: 38px; cursor: pointer; transition: transform .15s; display: inline-block; background: none; border: none; padding: 0; }
        .star-btn:hover { transform: scale(1.2); }
        .rating-textarea { width: 100%; padding: 14px; border: 1px solid var(--border); border-radius: 12px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; resize: none; outline: none; margin-bottom: 20px; line-height: 1.5; background: var(--bg); transition: all .2s; }
        .rating-textarea:focus { border-color: var(--primary); background: var(--surface); }
        .rating-actions { display: flex; gap: 12px; }
        .btn-skip { flex: 1; padding: 12px; border-radius: 12px; border: 1.5px solid var(--border); background: var(--surface); font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 600; cursor: pointer; color: var(--text-muted); transition: all .2s; }
        .btn-submit { flex: 1; padding: 12px; border-radius: 12px; border: none; background: var(--border); color: var(--text-muted); font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 700; cursor: not-allowed; transition: all .2s; }
        .btn-submit.ready { background: var(--primary); color: #fff; cursor: pointer; box-shadow: 0 4px 12px rgba(16,185,129,.2); }
    </style>
    <link rel="stylesheet" href="/css/responsive-mobile.css">
</head>
<body>
<div class="shell">

    <!-- Map -->
    <div class="map-wrap">
        <div id="map"></div>
        <div class="map-legend" id="map-legend">
    <div class="legend-row"><div class="legend-line" style="background:#EF4444;"></div> Vendor planned route</div>
    <div class="legend-row"><div class="legend-line" style="background:#10B981;"></div> Real road to you</div>
</div>
    </div>

    <!-- Panel -->
    <div class="panel">
        <div class="panel-header">
            <a href="{{ route('user.orders') }}" class="ph-back">← My Orders</a>
            <div class="ph-title">Tracking Delivery</div>
        </div>

        <div class="panel-body">

            @if(session('success'))
            <div class="flash-success">✅ {{ session('success') }}</div>
            @endif

            <!-- Hero -->
            <div class="order-hero">
                <div class="oh-id">Order #{{ $order->order_number }}</div>
                <div class="oh-status">
                    @if($order->status === 'pending')     ⏳ Waiting for vendor
                    @elseif($order->status === 'accepted') ✅ Confirmed by Vendor
                    @elseif($order->status === 'on_the_way') 🚐 Out for Delivery!
                    @elseif($order->status === 'delivered') 🎉 Successfully Delivered
                    @else ❌ Order Cancelled
                    @endif
                </div>
                @if($order->status === 'on_the_way')
                <div class="oh-eta">
                    <div>
                        <div class="num" id="eta-min">--</div>
                        <div class="lbl">minutes away</div>
                    </div>
                    <div style="margin-left:8px;">
                        <div style="font-size:13px;font-weight:700;" id="eta-dist">-- km</div>
                        <div style="font-size:11px;opacity:.8;" id="eta-mode">Calculating...</div>
                    </div>
                    <div style="margin-left:auto;font-size:28px;">🚐</div>
                </div>
                <div class="oh-route" id="oh-route" style="display:none;">
                    <span>🛣️</span><span id="route-desc">Loading route...</span>
                </div>
                @endif
            </div>

            <!-- OTP Banner -->
            @if(in_array($order->status, ['accepted','on_the_way']) && $order->delivery_code)
            <div class="otp-banner">
                <div>
                    <div class="otp-title">Share this code to confirm delivery</div>
                    <div style="font-size:11px;color:var(--text-muted);font-weight:500;margin-top:2px;">Delivery Verification Code</div>
                </div>
                <div class="otp-code">{{ $order->delivery_code }}</div>
            </div>
            @endif

            <!-- Timeline -->
            <div class="card">
                <div class="card-title">Order Status</div>
                <div class="timeline">
                    <div class="tl-item {{ in_array($order->status, ['pending','accepted','on_the_way','delivered']) ? 'done' : '' }}">
                        <div class="tl-icon">✓</div>
                        <div class="tl-info"><div class="tl-title">Order Placed</div><div class="tl-time">{{ $order->created_at->format('h:i A') }}</div></div>
                    </div>
                    <div class="tl-item {{ in_array($order->status, ['accepted','on_the_way','delivered']) ? 'done' : ($order->status === 'pending' ? 'active' : '') }}">
                        <div class="tl-icon">✓</div>
                        <div class="tl-info"><div class="tl-title">Accepted by Vendor</div><div class="tl-time">{{ $order->status === 'pending' ? 'Waiting...' : 'Confirmed' }}</div></div>
                    </div>
                    <div class="tl-item {{ in_array($order->status, ['on_the_way','delivered']) ? 'done' : ($order->status === 'accepted' ? 'active' : '') }}">
                        <div class="tl-icon">🚐</div>
                        <div class="tl-info"><div class="tl-title">On the Way</div><div class="tl-time">{{ $order->status === 'on_the_way' ? 'Heading to you' : ($order->status === 'delivered' ? 'Done' : 'Pending') }}</div></div>
                    </div>
                    <div class="tl-item {{ $order->status === 'delivered' ? 'done' : ($order->status === 'on_the_way' ? 'active' : '') }}">
                        <div class="tl-icon">🏠</div>
                        <div class="tl-info"><div class="tl-title">Delivered</div><div class="tl-time">{{ $order->status === 'delivered' ? $order->updated_at->format('h:i A') : 'Pending' }}</div></div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card">
                <div class="card-title">Order Items</div>
                @foreach($order->items as $item)
                <div class="order-item">
                    <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                    <span style="font-weight:600;">Rs {{ number_format($item->subtotal, 0) }}</span>
                </div>
                @endforeach
                <div class="order-total">
                    <span>Total</span>
                    <span>Rs {{ number_format($order->total_amount, 0) }}</span>
                </div>
            </div>

            <!-- Chat button -->
            <div style="padding:0 24px 24px;">
                <a href="{{ route('user.chat', $order->id) }}"
                   style="display:flex;align-items:center;justify-content:center;gap:10px;padding:14px;background:#ECFDF5;color:#10B981;border-radius:14px;font-size:14px;font-weight:700;text-decoration:none;border:1.5px solid rgba(16,185,129,.2);">
                    💬 Chat with {{ $order->vendor->business_name }}
                    @php $unreadCount = \App\Models\Message::where('order_id',$order->id)->where('receiver_id',auth()->id())->where('is_read',false)->count(); @endphp
                    @if($unreadCount > 0)
                    <span style="background:#EF4444;color:#fff;border-radius:999px;font-size:11px;font-weight:700;padding:2px 8px;">{{ $unreadCount }} new</span>
                    @endif
                </a>
            </div>

        </div>
    </div>
</div>

@if($order->status === 'delivered' && !$order->rating)
<div class="rating-modal" id="rating-modal">
    <div class="rating-box">
        <div style="font-size:52px;margin-bottom:16px;">🎉</div>
        <h3 style="font-size:20px;font-weight:800;margin-bottom:8px;">Order Delivered!</h3>
        <p style="font-size:14px;color:#4B5563;margin-bottom:24px;line-height:1.6;">How was your experience with<br><strong>{{ $order->vendor->business_name }}</strong>?</p>
        <div class="star-row">
            @for($i = 1; $i <= 5; $i++)
            <button type="button" class="star-btn" id="star-{{ $i }}" onclick="setRating({{ $i }})" onmouseover="hoverStar({{ $i }})" onmouseout="resetStars()">☆</button>
            @endfor
        </div>
        <form method="POST" action="{{ route('user.ratings.store') }}">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order->id }}">
            <input type="hidden" name="rating" id="rating-value" value="0">
            <textarea name="comment" class="rating-textarea" placeholder="Tell us about your experience (optional)..." rows="3"></textarea>
            <div class="rating-actions">
                <button type="button" class="btn-skip" onclick="document.getElementById('rating-modal').style.display='none'">Skip</button>
                <button type="submit" class="btn-submit" id="submit-rating">Submit ⭐</button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
// ══ RATING ══
let selectedRating = 0;
function setRating(val) {
    selectedRating = val;
    document.getElementById('rating-value').value = val;
    const btn = document.getElementById('submit-rating');
    if (btn) { btn.classList.add('ready'); btn.disabled = false; }
    updateStars(val);
}
function hoverStar(val) { updateStars(val); }
function resetStars()   { updateStars(selectedRating); }
function updateStars(val) {
    for (let i = 1; i <= 5; i++) {
        const s = document.getElementById('star-' + i);
        if (!s) continue;
        s.textContent = i <= val ? '⭐' : '☆';
        s.style.transform = i <= val ? 'scale(1.1)' : 'scale(1)';
    }
}

// ══ CUSTOM HTML MARKER ══
class HtmlMarker extends google.maps.OverlayView {
    constructor(o){super();this.pos=o.position;this.html=o.html;this.ax=o.anchor?o.anchor.x:24;this.ay=o.anchor?o.anchor.y:24;this.div=null;this._clicks=[];if(o.map)this.setMap(o.map);}
    onAdd(){this.div=document.createElement('div');this.div.style.position='absolute';this.div.style.cursor='pointer';this.div.innerHTML=this.html;this._clicks.forEach(fn=>this.div.addEventListener('click',fn));this.getPanes().overlayMouseTarget.appendChild(this.div);}
    draw(){if(!this.div||!this.getProjection())return;const p=this.getProjection().fromLatLngToDivPixel(this.pos);if(p){this.div.style.left=(p.x-this.ax)+'px';this.div.style.top=(p.y-this.ay)+'px';}}
    onRemove(){if(this.div?.parentNode)this.div.parentNode.removeChild(this.div);this.div=null;}
    setPosition(p){this.pos=p;this.draw();}
    getPosition(){return this.pos;}
    setHtml(h){this.html=h;if(this.div)this.div.innerHTML=h;}
    addClick(fn){this._clicks.push(fn);if(this.div)this.div.addEventListener('click',fn);}
}

// ══ MAP — Google Maps Satellite ══
const map = new google.maps.Map(document.getElementById('map'), {
    center: {lat: 7.2083, lng: 79.8358},
    zoom: 14,
    mapTypeId: 'hybrid',
    zoomControl: true,
    zoomControlOptions: { position: google.maps.ControlPosition.RIGHT_BOTTOM },
    streetViewControl: false,
    mapTypeControl: false,
    fullscreenControl: false
});

const orderId  = {{ $order->id }};
const vendorId = {{ $order->vendor_id }};

let vendorMarker = null;
let userMarker   = null;
let routeRenderer = null;
let redRouteLine = null;
let lastRouteTime = 0;
let userLat = null, userLng = null;

const directionsService = new google.maps.DirectionsService();

// ── Distance ──
function calcDist(lat1, lng1, lat2, lng2) {
    const R=6371, dLat=(lat2-lat1)*Math.PI/180, dLng=(lng2-lng1)*Math.PI/180;
    const a=Math.sin(dLat/2)**2+Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLng/2)**2;
    return R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));
}

// ── Save user location ──
function saveUserLocation(lat, lng) {
    fetch('/user/orders/save-location', {
        method: 'POST',
        headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept':'application/json' },
        body: JSON.stringify({ lat, lng, order_id: orderId })
    }).catch(e => {});
}

// ══ DRAW REAL ROAD ROUTE via Google Directions ══
async function drawRoadRoute(vLat, vLng, uLat, uLng) {
    if (Date.now() - lastRouteTime < 8000) return;
    lastRouteTime = Date.now();

    try {
        const request = {
            origin: new google.maps.LatLng(vLat, vLng),
            destination: new google.maps.LatLng(uLat, uLng),
            travelMode: google.maps.TravelMode.DRIVING
        };

        directionsService.route(request, function(result, status) {
            if (status === 'OK') {
                // Remove old route
                if (routeRenderer) routeRenderer.setMap(null);

                routeRenderer = new google.maps.DirectionsRenderer({
                    map: map,
                    directions: result,
                    suppressMarkers: true,
                    polylineOptions: { strokeColor: '#10B981', strokeWeight: 8, strokeOpacity: 0.95 }
                });

                const leg = result.routes[0].legs[0];
                const duration = Math.max(1, Math.round(leg.duration.value / 60));
                const distance = (leg.distance.value / 1000).toFixed(1);

                const etaMin  = document.getElementById('eta-min');
                const etaDist = document.getElementById('eta-dist');
                const etaMode = document.getElementById('eta-mode');
                const ohRoute = document.getElementById('oh-route');
                const routeDesc = document.getElementById('route-desc');

                if (etaMin)  etaMin.textContent  = '~' + duration;
                if (etaDist) etaDist.textContent  = distance + ' km';
                if (etaMode) etaMode.textContent  = '🛣️ Via real roads';
                if (ohRoute) ohRoute.style.display = 'flex';
                if (routeDesc) routeDesc.textContent = `${distance} km · ~${duration} min via real roads`;

                document.getElementById('map-legend').style.display = 'block';
            } else {
                // Fallback straight line
                if (routeRenderer) routeRenderer.setMap(null);
                const dist = calcDist(vLat, vLng, uLat, uLng);
                const eta  = Math.max(1, Math.round(dist / 0.5));

                const etaMin  = document.getElementById('eta-min');
                const etaDist = document.getElementById('eta-dist');
                const etaMode = document.getElementById('eta-mode');
                if (etaMin)  etaMin.textContent  = '~' + eta;
                if (etaDist) etaDist.textContent  = dist.toFixed(1) + ' km';
                if (etaMode) etaMode.textContent  = '📏 Straight-line estimate';
            }
        });
    } catch(e) {
        console.log('Directions fallback:', e);
    }
}

// ══ TRACK VENDOR ══
async function trackVendor() {
    try {
        const res  = await fetch(`/api/vendor/${vendorId}/location?t=` + Date.now());
        const data = await res.json();
        if (!data.lat) return;

        const vLat = parseFloat(data.lat);
        const vLng = parseFloat(data.lng);
        const vPos = new google.maps.LatLng(vLat, vLng);

        if (vendorMarker) {
            vendorMarker.setPosition(vPos);
        } else {
            @php
                $colors = [ 'fish'=>'#3B82F6','vegetables'=>'#10B981','bakery'=>'#F59E0B','ice-cream'=>'#EC4899','garbage'=>'#8B5CF6' ];
                $vColor = $colors[$order->vendor->category->slug] ?? '#10B981';
            @endphp
            const vendorHtml = `<div style="width:48px;height:48px;border-radius:50%;background:{{ $vColor }};display:grid;place-items:center;font-size:22px;border:3px solid #fff;box-shadow:0 4px 14px {{ $vColor }}80;">🚐</div>`;
            vendorMarker = new HtmlMarker({position: vPos, html: vendorHtml, anchor:{x:24,y:24}, map: map});
            map.setCenter(vPos);
            map.setZoom(15);
        }

        if (userLat !== null && userLng !== null) {
            drawRoadRoute(vLat, vLng, userLat, userLng);
        }

        if (userLat !== null && !window.nearbyNotified) {
            const dist = calcDist(vLat, vLng, userLat, userLng);
            if (dist <= 0.5) {
                window.nearbyNotified = true;
                showNearbyAlert();
            }
        }

    } catch(e) { console.log('Track error:', e); }
}

function showNearbyAlert() {
    if (window.Notification && Notification.permission === 'granted') {
        new Notification('🚐 Vendor is almost here!', { body: '{{ $order->vendor->business_name }} is within 500m!' });
    }
    const alertDiv = document.createElement('div');
    alertDiv.style.cssText = 'position:fixed;top:20px;left:50%;transform:translateX(-50%);background:#10B981;color:#fff;padding:14px 24px;border-radius:12px;font-family:Plus Jakarta Sans,sans-serif;font-size:14px;font-weight:600;z-index:9999;box-shadow:0 4px 20px rgba(16,185,129,.4);';
    alertDiv.textContent = '🚐 Your vendor is almost here! Get ready!';
    document.body.appendChild(alertDiv);
    setTimeout(() => alertDiv.remove(), 6000);
}

// ══ GET USER LOCATION ══
if (navigator.geolocation) {
    navigator.geolocation.watchPosition(pos => {
        userLat = pos.coords.latitude;
        userLng = pos.coords.longitude;
        const uPos = new google.maps.LatLng(userLat, userLng);

        saveUserLocation(userLat, userLng);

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
            userMarker = new HtmlMarker({position: uPos, html: userHtml, anchor:{x:11,y:11}, map: map});
            map.setCenter(uPos);
            map.setZoom(14);
        } else {
            userMarker.setPosition(uPos);
        }

    }, err => console.log('GPS:', err.message), { enableHighAccuracy: true, maximumAge: 0 });
}

// ══ CHECK STATUS ══
let currentStatus = '{{ $order->status }}';

async function checkStatus() {
    try {
        const res  = await fetch(`/user/orders/${orderId}/status`);
        const data = await res.json();
        if (data.status !== currentStatus) {
            currentStatus = data.status;
            updateStatusUI(data.status);
        }
    } catch(e) {}
}

function updateStatusUI(status) {
    const statusMap = {
        'pending':     '⏳ Waiting for vendor',
        'accepted':    '✅ Confirmed by Vendor',
        'on_the_way':  '🚐 Out for Delivery!',
        'delivered':   '🎉 Successfully Delivered',
        'cancelled':   '❌ Order Cancelled',
    };
    // Update hero status text
    const oh = document.querySelector('.oh-status');
    if (oh) oh.textContent = statusMap[status] || status;

    // Show/hide ETA card
    const etaCard = document.querySelector('.oh-eta');
    if (etaCard) etaCard.style.display = status === 'on_the_way' ? 'flex' : 'none';

    // Update timeline
    const steps = ['pending', 'accepted', 'on_the_way', 'delivered'];
    const idx   = steps.indexOf(status);
    document.querySelectorAll('.tl-item').forEach((item, i) => {
        item.classList.remove('done', 'active');
        if (i < idx)      item.classList.add('done');
        else if (i === idx) item.classList.add('active');
    });

    // If delivered — show rating modal without reload
    if (status === 'delivered') {
        const modal = document.getElementById('rating-modal');
        if (modal) modal.style.display = 'flex';
    }

    // Show OTP banner if accepted
    if (status === 'accepted' || status === 'on_the_way') {
        fetch(`/user/orders/${orderId}/otp`)
            .then(r => r.json())
            .then(d => {
                if (d.otp) {
                    let banner = document.getElementById('otp-live-banner');
                    if (!banner) {
                        banner = document.createElement('div');
                        banner.id = 'otp-live-banner';
                        banner.className = 'otp-banner';
                        banner.innerHTML = `<div><div class="otp-title">Share this code to confirm delivery</div></div><div class="otp-code">${d.otp}</div>`;
                        document.querySelector('.panel-body').insertBefore(banner, document.querySelector('.card'));
                    }
                }
            }).catch(()=>{});
    }
}

// ══ LOAD VENDOR PLANNED ROUTE (RED LINE) ══
async function loadVendorRoute() {
    try {
        const res  = await fetch(`/api/vendor/${vendorId}/route`);
        const data = await res.json();

        if (!data.route || !data.route.route_coordinates) return;

        const coords = data.route.route_coordinates;
        if (!Array.isArray(coords) || coords.length < 2) return;

        const path = coords.map(c => ({lat: parseFloat(c.lat), lng: parseFloat(c.lng)}));

        if (redRouteLine) redRouteLine.setMap(null);

        redRouteLine = new google.maps.Polyline({
            path: path,
            strokeColor: '#EF4444',
            strokeWeight: 8,
            strokeOpacity: 0.95,
            map: map
        });

        document.getElementById('map-legend').style.display = 'block';

    } catch(e) { console.log('Route error:', e); }
}

// ══ START ══
loadVendorRoute();
trackVendor();
setInterval(trackVendor, 3000);
setInterval(checkStatus, 8000);

if (window.Notification && Notification.permission === 'default') Notification.requestPermission();
</script>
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
