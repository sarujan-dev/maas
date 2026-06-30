<!DOCTYPE html>
<html>
<head>
    <title>Cart - MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; padding: 24px; }
        .back { color: #2563EB; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        h1 { font-size: 22px; font-weight: 800; margin-bottom: 20px; }

        .flash { border-radius: 10px; padding: 12px 16px; margin-bottom: 16px; font-size: 13px; font-weight: 500; }
        .flash.success { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }
        .flash.error   { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }

        .layout { display: grid; grid-template-columns: 1fr 340px; gap: 20px; align-items: start; }

        /* Cart items */
        .cart-card { background: #fff; border-radius: 16px; border: 1px solid #E5E7EB; overflow: hidden; }
        .cart-item { display: flex; align-items: center; gap: 14px; padding: 16px 20px; border-bottom: 1px solid #F3F4F6; }
        .cart-item:last-child { border-bottom: none; }
        .ci-name  { font-weight: 600; font-size: 14px; flex: 1; }
        .ci-qty   { font-size: 13px; color: #6B7280; }
        .ci-price { font-weight: 700; color: #2563EB; font-size: 14px; min-width: 80px; text-align: right; }
        .ci-remove {
            background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA;
            padding: 5px 10px; border-radius: 7px; font-size: 12px;
            font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;
        }

        /* Summary */
        .summary { background: #fff; border-radius: 16px; border: 1px solid #E5E7EB; padding: 20px; }
        .summary h3 { font-size: 16px; font-weight: 800; margin-bottom: 16px; }
        .sum-row { display: flex; justify-content: space-between; font-size: 13.5px; margin-bottom: 10px; }
        .sum-total { display: flex; justify-content: space-between; font-size: 16px; font-weight: 800; padding-top: 12px; border-top: 1px solid #E5E7EB; margin-top: 8px; }
        .sum-total span:last-child { color: #2563EB; }

        .field { margin: 16px 0; }
        .field label { display: block; font-size: 12px; font-weight: 600; color: #6B7280; margin-bottom: 6px; text-transform: uppercase; }
        .field input, .field textarea {
            width: 100%; padding: 11px 14px;
            border: 1.5px solid #E5E7EB; border-radius: 10px;
            font-family: 'Inter', sans-serif; font-size: 13.5px; outline: none;
        }
        .field input:focus, .field textarea:focus { border-color: #2563EB; }
        .field textarea { resize: vertical; min-height: 70px; }

        .btn-order {
            width: 100%; padding: 14px; background: #2563EB; color: #fff;
            border: none; border-radius: 12px; font-size: 15px; font-weight: 700;
            cursor: pointer; font-family: 'Inter', sans-serif; margin-top: 12px;
            transition: background .15s;
        }
        .btn-order:hover { background: #1D4ED8; }

        .btn-clear {
            width: 100%; padding: 10px; background: #FEF2F2; color: #DC2626;
            border: 1px solid #FECACA; border-radius: 10px; font-size: 13px;
            font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;
            margin-top: 8px;
        }

        .empty { text-align: center; padding: 48px; color: #9CA3AF; }
        .empty .icon { font-size: 48px; margin-bottom: 12px; }
    </style>
</head>
<body>

<a href="{{ route('user.home') }}" class="back">← Back to Map</a>
<h1>🛒 Your Cart</h1>

@if(session('success'))
<div class="flash success">✅ {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="flash error">⚠️ {{ session('error') }}</div>
@endif

@if(empty($cart))
<div class="empty">
    <div class="icon">🛒</div>
    <div>Your cart is empty.</div>
    <a href="{{ route('user.home') }}" style="color:#2563EB;font-weight:600;font-size:13px;">Browse Vendors →</a>
</div>
@else
<div class="layout">

    <!-- Cart Items -->
    <div class="cart-card">
        @foreach($cart as $item)
        <div class="cart-item">
            <div class="ci-name">{{ $item['name'] }}</div>
            <div class="ci-qty">× {{ $item['quantity'] }} {{ $item['unit'] }}</div>
            <div class="ci-price">Rs {{ number_format($item['price'] * $item['quantity'], 0) }}</div>
            <form method="POST" action="{{ route('user.cart.remove') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                <button class="ci-remove">Remove</button>
            </form>
        </div>
        @endforeach
    </div>

    <!-- Summary + Checkout -->
    <div class="summary">
        <h3>Order Summary</h3>

        @foreach($cart as $item)
        <div class="sum-row">
            <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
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
                <input type="text" name="delivery_address" placeholder="No. 25, Main Street, Colombo" required>
            </div>
            <div class="field">
                <label>Notes (optional)</label>
                <textarea name="notes" placeholder="Any special instructions..."></textarea>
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

</body>
</html>
