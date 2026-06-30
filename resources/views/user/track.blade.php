<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Track Order — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; padding: 24px; }

        .back {
            color: #2563EB; font-weight: 600; font-size: 13px;
            text-decoration: none; display: inline-block; margin-bottom: 20px;
        }

        .layout {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 20px;
        }

        /* Map */
        #map {
            height: 500px;
            border-radius: 16px;
            border: 1px solid #E5E7EB;
        }

        /* Right panel */
        .panel { display: flex; flex-direction: column; gap: 16px; }

        /* Order hero */
        .order-hero {
            background: linear-gradient(135deg, #2563EB, #1D4ED8);
            border-radius: 16px; padding: 20px; color: #fff;
        }
        .oh-id     { font-size: 12px; opacity: .7; margin-bottom: 4px; }
        .oh-status { font-size: 20px; font-weight: 800; margin-bottom: 16px; }
        .oh-eta {
            background: rgba(255,255,255,.15); border-radius: 12px;
            padding: 14px 16px; display: flex; align-items: center; gap: 12px;
        }
        .oh-eta .num   { font-size: 32px; font-weight: 800; line-height: 1; }
        .oh-eta .label { font-size: 12px; opacity: .8; }

        /* Card */
        .card {
            background: #fff; border-radius: 16px;
            border: 1px solid #E5E7EB; padding: 20px;
        }
        .card-title { font-weight: 800; font-size: 15px; margin-bottom: 16px; }

        /* Timeline */
        .timeline { display: flex; flex-direction: column; }
        .tl-item  { display: flex; gap: 12px; padding-bottom: 20px; position: relative; }
        .tl-item:last-child { padding-bottom: 0; }
        .tl-item::before {
            content: ''; position: absolute;
            left: 15px; top: 32px; width: 2px; bottom: 0;
            background: #E5E7EB;
        }
        .tl-item:last-child::before { display: none; }
        .tl-icon {
            width: 32px; height: 32px; border-radius: 50%;
            display: grid; place-items: center; font-size: 14px;
            flex-shrink: 0; z-index: 1;
            border: 2px solid #E5E7EB; background: #fff;
        }
        .tl-item.done   .tl-icon { background: #22C55E; border-color: #22C55E; color: #fff; }
        .tl-item.active .tl-icon { background: #2563EB; border-color: #2563EB; color: #fff; }
        .tl-title { font-weight: 600; font-size: 13.5px; padding-top: 4px; }
        .tl-time  { font-size: 12px; color: #9CA3AF; margin-top: 2px; }

        /* Order items */
        .order-item {
            display: flex; justify-content: space-between;
            padding: 8px 0; border-bottom: 1px solid #F3F4F6; font-size: 13.5px;
        }
        .order-item:last-of-type { border-bottom: none; }
        .order-total {
            display: flex; justify-content: space-between;
            font-weight: 800; font-size: 15px;
            padding-top: 12px; margin-top: 4px;
            border-top: 1px solid #E5E7EB;
        }
        .order-total span:last-child { color: #2563EB; }

        /* Flash */
        .flash-success {
            background: #F0FDF4; color: #15803D;
            border: 1px solid #BBF7D0; border-radius: 10px;
            padding: 10px 14px; font-size: 13px; margin-bottom: 16px;
        }

        /* Rating modal */
        .rating-modal {
            position: fixed; inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 9999;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Inter', sans-serif;
            padding: 20px;
        }
        .rating-box {
            background: #fff; border-radius: 20px; padding: 32px;
            width: 100%; max-width: 420px; text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
        }
        .star-row { display: flex; justify-content: center; gap: 12px; margin-bottom: 20px; }
        .star-btn {
            font-size: 38px; cursor: pointer;
            transition: transform .15s; display: inline-block;
            background: none; border: none; padding: 0;
        }
        .star-btn:hover { transform: scale(1.2); }
        .rating-textarea {
            width: 100%; padding: 12px 14px;
            border: 1.5px solid #E5E7EB; border-radius: 12px;
            font-family: 'Inter', sans-serif; font-size: 13.5px;
            resize: none; outline: none; margin-bottom: 16px; line-height: 1.5;
        }
        .rating-textarea:focus { border-color: #2563EB; }
        .rating-actions { display: flex; gap: 10px; }
        .btn-skip {
            flex: 1; padding: 13px; border-radius: 12px;
            border: 1.5px solid #E5E7EB; background: #fff;
            font-family: 'Inter', sans-serif; font-size: 14px;
            font-weight: 600; cursor: pointer; color: #4B5563;
        }
        .btn-submit {
            flex: 1; padding: 13px; border-radius: 12px;
            border: none; background: #E5E7EB; color: #9CA3AF;
            font-family: 'Inter', sans-serif; font-size: 14px;
            font-weight: 700; cursor: not-allowed; transition: all .15s;
        }
        .btn-submit.ready {
            background: #2563EB; color: #fff; cursor: pointer;
        }
    </style>
</head>
<body>

<a href="{{ route('user.orders') }}" class="back">← My Orders</a>

@if(session('success'))
<div class="flash-success">✅ {{ session('success') }}</div>
@endif

<div class="layout">

    <!-- Live Map -->
    <div id="map"></div>

    <!-- Right Panel -->
    <div class="panel">

        <!-- Order Hero -->
        <div class="order-hero">
            <div class="oh-id">Order #{{ $order->order_number }}</div>
            <div class="oh-status">
                @if($order->status === 'pending')     ⏳ Waiting for vendor
                @elseif($order->status === 'accepted') ✅ Order Accepted
                @elseif($order->status === 'on_the_way') 🚐 On the Way!
                @elseif($order->status === 'delivered') 🎉 Delivered!
                @else ❌ Cancelled
                @endif
            </div>
            @if($order->status === 'on_the_way')
            <div class="oh-eta">
                <div>
                    <div class="num" id="eta-min">--</div>
                    <div class="label">minutes away</div>
                </div>
                <div style="margin-left:auto;font-size:28px;">🚐</div>
            </div>
            @endif
        </div>

        <!-- Status Timeline -->
        <div class="card">
            <div class="card-title">Order Status</div>
            <div class="timeline">

                <div class="tl-item {{ in_array($order->status, ['pending','accepted','on_the_way','delivered']) ? 'done' : '' }}">
                    <div class="tl-icon">✓</div>
                    <div>
                        <div class="tl-title">Order Placed</div>
                        <div class="tl-time">{{ $order->created_at->format('h:i A') }}</div>
                    </div>
                </div>

                <div class="tl-item {{ in_array($order->status, ['accepted','on_the_way','delivered']) ? 'done' : ($order->status === 'pending' ? 'active' : '') }}">
                    <div class="tl-icon">✓</div>
                    <div>
                        <div class="tl-title">Accepted by Vendor</div>
                        <div class="tl-time">{{ $order->status === 'pending' ? 'Waiting...' : 'Confirmed' }}</div>
                    </div>
                </div>

                <div class="tl-item {{ in_array($order->status, ['on_the_way','delivered']) ? 'done' : ($order->status === 'accepted' ? 'active' : '') }}">
                    <div class="tl-icon">🚐</div>
                    <div>
                        <div class="tl-title">On the Way</div>
                        <div class="tl-time">
                            {{ $order->status === 'on_the_way' ? 'Heading to you' : ($order->status === 'delivered' ? 'Done' : 'Pending') }}
                        </div>
                    </div>
                </div>

                <div class="tl-item {{ $order->status === 'delivered' ? 'done' : ($order->status === 'on_the_way' ? 'active' : '') }}">
                    <div class="tl-icon">🏠</div>
                    <div>
                        <div class="tl-title">Delivered</div>
                        <div class="tl-time">
                            {{ $order->status === 'delivered' ? $order->updated_at->format('h:i A') : 'Pending' }}
                        </div>
                    </div>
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

    </div>
</div>

{{-- ══ RATING MODAL (only for delivered orders not yet rated) ══ --}}
@if($order->status === 'delivered' && !$order->rating)
<div class="rating-modal" id="rating-modal">
    <div class="rating-box">
        <div style="font-size:52px;margin-bottom:16px;">🎉</div>
        <h3 style="font-size:20px;font-weight:800;margin-bottom:8px;color:#111827;">Order Delivered!</h3>
        <p style="font-size:14px;color:#4B5563;margin-bottom:24px;line-height:1.6;">
            How was your experience with<br>
            <strong>{{ $order->vendor->business_name }}</strong>?
        </p>

        <div class="star-row">
            @for($i = 1; $i <= 5; $i++)
            <button
                type="button"
                class="star-btn"
                id="star-{{ $i }}"
                onclick="setRating({{ $i }})"
                onmouseover="hoverStar({{ $i }})"
                onmouseout="resetStars()"
            >☆</button>
            @endfor
        </div>

        <form method="POST" action="{{ route('user.ratings.store') }}">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order->id }}">
            <input type="hidden" name="rating" id="rating-value" value="0">

            <textarea
                name="comment"
                class="rating-textarea"
                placeholder="Tell us about your experience (optional)..."
                rows="3"
            ></textarea>

            <div class="rating-actions">
                <button
                    type="button"
                    class="btn-skip"
                    onclick="document.getElementById('rating-modal').style.display='none'"
                >
                    Skip
                </button>
                <button type="submit" class="btn-submit" id="submit-rating">
                    Submit ⭐
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
// ══════════════════════════════════
// RATING STARS
// ══════════════════════════════════
let selectedRating = 0;

function setRating(val) {
    selectedRating = val;
    document.getElementById('rating-value').value = val;
    const btn = document.getElementById('submit-rating');
    if (btn) {
        btn.classList.add('ready');
        btn.disabled = false;
    }
    updateStars(val);
}

function hoverStar(val) { updateStars(val); }
function resetStars()   { updateStars(selectedRating); }

function updateStars(val) {
    for (let i = 1; i <= 5; i++) {
        const star = document.getElementById('star-' + i);
        if (!star) continue;
        star.textContent = i <= val ? '⭐' : '☆';
        star.style.transform = i <= val ? 'scale(1.1)' : 'scale(1)';
    }
}

// ══════════════════════════════════
// MAP
// ══════════════════════════════════
const map = L.map('map', { zoomControl: false }).setView([7.2083, 79.8358], 14);
L.control.zoom({ position: 'bottomright' }).addTo(map);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

const orderId  = {{ $order->id }};
const vendorId = {{ $order->vendor_id }};

let vendorMarker = null;
let userMarker   = null;
let routeLine    = null;

// Icons
const vendorIcon = L.divIcon({
    className: '',
    html: `<div style="width:44px;height:44px;border-radius:50%;background:#2563EB;display:grid;place-items:center;font-size:22px;border:3px solid #fff;box-shadow:0 2px 10px rgba(37,99,235,.4);">🚐</div>`,
    iconSize: [44,44], iconAnchor: [22,22]
});

const userIcon = L.divIcon({
    className: '',
    html: `<div style="width:38px;height:38px;border-radius:50%;background:#22C55E;display:grid;place-items:center;font-size:18px;border:3px solid #fff;box-shadow:0 2px 8px rgba(34,197,94,.4);">🏠</div>`,
    iconSize: [38,38], iconAnchor: [19,19]
});

// ══════════════════════════════════
// SAVE USER LOCATION
// ══════════════════════════════════
function saveUserLocation(lat, lng) {
    fetch('/user/orders/save-location', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'Accept':       'application/json',
        },
        body: JSON.stringify({ lat, lng, order_id: orderId })
    }).catch(e => console.log('Save location error:', e));
}

// ══════════════════════════════════
// DISTANCE / ETA
// ══════════════════════════════════
function calcETA(lat1, lng1, lat2, lng2) {
    const R    = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a    = Math.sin(dLat/2) * Math.sin(dLat/2) +
                 Math.cos(lat1 * Math.PI/180) * Math.cos(lat2 * Math.PI/180) *
                 Math.sin(dLng/2) * Math.sin(dLng/2);
    const dist = R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return Math.max(1, Math.round(dist / 0.5));
}

// ══════════════════════════════════
// TRACK VENDOR
// ══════════════════════════════════
async function trackVendor() {
    try {
        const res  = await fetch(`/api/vendor/${vendorId}/location`);
        const data = await res.json();

        if (!data.lat) return;

        const vLat = parseFloat(data.lat);
        const vLng = parseFloat(data.lng);

        // Update vendor marker
        if (vendorMarker) {
            vendorMarker.setLatLng([vLat, vLng]);
        } else {
            vendorMarker = L.marker([vLat, vLng], { icon: vendorIcon })
                .addTo(map)
                .bindPopup('{{ $order->vendor->business_name }}');
            map.setView([vLat, vLng], 15);
        }

        // Draw route line if user location available
        if (userMarker) {
            const uPos = userMarker.getLatLng();
            const uLat = parseFloat(uPos.lat);
            const uLng = parseFloat(uPos.lng);

            // Remove old line
            if (routeLine) {
                map.removeLayer(routeLine);
                routeLine = null;
            }

            // Draw new line
            if (vLat !== uLat || vLng !== uLng) {
                routeLine = L.polyline(
                    [[vLat, vLng], [uLat, uLng]],
                    { color: '#2563EB', weight: 5, opacity: .8, dashArray: '10 8' }
                ).addTo(map);
            }

            // Fit both markers in view
            map.fitBounds([[vLat, vLng], [uLat, uLng]], { padding: [70, 70] });

            // Update ETA
            const eta  = calcETA(vLat, vLng, uLat, uLng);
            const etaEl = document.getElementById('eta-min');
            if (etaEl) etaEl.textContent = '~' + eta;
        }

    } catch(e) {
        console.log('Tracking error:', e);
    }
}

// ══════════════════════════════════
// GET USER LOCATION
// ══════════════════════════════════
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(pos => {
        const { latitude: lat, longitude: lng } = pos.coords;

        saveUserLocation(lat, lng);

        userMarker = L.marker([lat, lng], { icon: userIcon })
            .addTo(map)
            .bindPopup('Your location');

        map.setView([lat, lng], 14);

        // Start tracking after user location set
        trackVendor();
        setInterval(trackVendor, 5000);

    }, err => {
        console.log('GPS error:', err.message);
        // Track even without user location
        trackVendor();
        setInterval(trackVendor, 5000);
    });
} else {
    trackVendor();
    setInterval(trackVendor, 5000);
}

// ══════════════════════════════════
// AUTO CHECK ORDER STATUS
// ══════════════════════════════════
async function checkStatus() {
    try {
        const res  = await fetch(`/user/orders/${orderId}/status`);
        const data = await res.json();

        if (data.status !== '{{ $order->status }}') {
            location.reload();
        }

        // Check if vendor is nearby using distance
        if (vendorMarker && userMarker) {
            const vPos = vendorMarker.getLatLng();
            const uPos = userMarker.getLatLng();
            const dist = calcETA(vPos.lat, vPos.lng, uPos.lat, uPos.lng);

            // If vendor is within 1 minute away — show browser notification
            if (dist <= 1 && !window.nearbyNotified) {
                window.nearbyNotified = true;

                // Browser notification
                if (Notification.permission === 'granted') {
                    new Notification('🚐 Vendor is almost here!', {
                        body: '{{ $order->vendor->business_name }} is within 500m of your location!',
                        icon: '/favicon.ico'
                    });
                }

                // Show on-page alert
                const alertDiv = document.createElement('div');
                alertDiv.style.cssText = `
                    position:fixed; top:20px; left:50%; transform:translateX(-50%);
                    background:#2563EB; color:#fff; padding:14px 24px;
                    border-radius:12px; font-family:Inter,sans-serif;
                    font-size:14px; font-weight:600; z-index:9999;
                    box-shadow:0 4px 20px rgba(37,99,235,.4);
                    animation:slideDown .3s ease;
                `;
                alertDiv.innerHTML = '🚐 Your vendor is almost here! Get ready!';
                document.body.appendChild(alertDiv);
                setTimeout(() => alertDiv.remove(), 6000);

                if (!document.getElementById('slide-style')) {
                    const s = document.createElement('style');
                    s.id = 'slide-style';
                    s.textContent = '@keyframes slideDown{from{transform:translateX(-50%) translateY(-20px);opacity:0}to{transform:translateX(-50%) translateY(0);opacity:1}}';
                    document.head.appendChild(s);
                }
            }
        }

    } catch(e) {}
}

setInterval(checkStatus, 8000);
</script>
</body>
</html>
