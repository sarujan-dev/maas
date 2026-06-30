<!DOCTYPE html>
<html>
<head>
    <title>{{ $vendor->business_name }} - MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; padding: 24px; }

        .back { color: #2563EB; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 20px; }

        /* Vendor hero */
        .vendor-hero {
            background: #fff; border-radius: 16px; padding: 24px;
            border: 1px solid #E5E7EB; margin-bottom: 20px;
            display: flex; align-items: center; gap: 20px;
        }
        .vh-icon {
            width: 70px; height: 70px; border-radius: 50%;
            display: grid; place-items: center; font-size: 32px; flex-shrink: 0;
        }
        .vh-name { font-size: 22px; font-weight: 800; margin-bottom: 4px; }
        .vh-type { font-size: 13px; color: #6B7280; margin-bottom: 12px; }
        .vh-meta { display: flex; gap: 16px; flex-wrap: wrap; }
        .meta-pill {
            display: flex; align-items: center; gap: 6px;
            background: #F9FAFB; border: 1px solid #E5E7EB;
            border-radius: 999px; padding: 5px 12px;
            font-size: 12.5px; font-weight: 500;
        }
        .online-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0;
            border-radius: 999px; padding: 5px 12px;
            font-size: 12.5px; font-weight: 600; margin-left: auto;
        }
        .online-badge .dot { width: 7px; height: 7px; border-radius: 50%; background: #22C55E; }

        /* Products */
        .section-title { font-size: 17px; font-weight: 800; margin-bottom: 16px; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 14px; }

        .product-card {
            background: #fff; border: 1px solid #E5E7EB; border-radius: 14px;
            overflow: hidden; transition: box-shadow .2s;
        }
        .product-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,.08); }

        .pc-img {
            height: 100px; background: #F9FAFB;
            display: grid; place-items: center; font-size: 40px;
        }
        .pc-body { padding: 12px; }
        .pc-name  { font-weight: 700; font-size: 13.5px; margin-bottom: 4px; }
        .pc-desc  { font-size: 12px; color: #9CA3AF; margin-bottom: 8px; }
        .pc-foot  {
            padding: 10px 12px; border-top: 1px solid #F3F4F6;
            display: flex; align-items: center; justify-content: space-between;
        }
        .pc-price { font-weight: 800; font-size: 15px; color: #2563EB; }
        .pc-unit  { font-size: 11px; color: #9CA3AF; font-weight: 400; }

        .btn-add {
            background: #2563EB; color: #fff; border: none;
            padding: 7px 14px; border-radius: 8px; font-size: 12px;
            font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;
        }
        .btn-add:hover { background: #1D4ED8; }

        .empty { text-align: center; padding: 48px; color: #9CA3AF; font-size: 14px; }
    </style>
</head>
<body>

<a href="{{ route('user.home') }}" class="back">← Back to Map</a>
<a href="{{ route('user.cart') }}" style="float:right;background:#2563EB;color:#fff;padding:8px 16px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;">🛒 View Cart</a>

<!-- Vendor Hero -->
<div class="vendor-hero">
    <div class="vh-icon" style="background:{{ $vendor->category->color }}22;">
        {{ $vendor->category->emoji }}
    </div>
    <div style="flex:1;">
        <div class="vh-name">{{ $vendor->business_name }}</div>
        <div class="vh-type">{{ $vendor->user->name }} · {{ $vendor->category->name }}</div>
        <div class="vh-meta">
            <span class="meta-pill">📞 {{ $vendor->phone }}</span>
            <span class="meta-pill">🚐 {{ $vendor->vehicle_number }}</span>
            @if($vendor->description)
            <span class="meta-pill">📝 {{ $vendor->description }}</span>
            @endif
        </div>
    </div>
    <div class="online-badge">
        <span class="dot"></span>
        Online
    </div>
</div>

<!-- Products -->
<div class="section-title">Available Products ({{ $products->count() }})</div>

@if($products->count() > 0)
<div class="products-grid">
    @foreach($products as $product)
    <div class="product-card">
        <div class="pc-img">
            {{ $vendor->category->emoji }}
        </div>
        <div class="pc-body">
            <div class="pc-name">{{ $product->name }}</div>
            <div class="pc-desc">{{ $product->description ?? 'Fresh and quality product' }}</div>
        </div>
        <div class="pc-foot">
            <div>
                <span class="pc-price">Rs {{ number_format($product->price, 0) }}</span>
                <span class="pc-unit">/ {{ $product->unit }}</span>
            </div>
           <form method="POST" action="{{ route('user.cart.add') }}">
    @csrf
    <input type="hidden" name="product_id" value="{{ $product->id }}">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="btn-add">+ Add</button>
</form>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="empty">
    No products available right now.
</div>
@endif

</body>
</html>
