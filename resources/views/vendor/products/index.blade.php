<!DOCTYPE html>
<html>
<head>
    <title>My Products - MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; padding: 24px; }
        .header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .header h1 { font-size: 22px; font-weight: 800; }
        .btn-add { background: #2563EB; color: #fff; padding: 10px 20px; border-radius: 10px; font-weight: 600; font-size: 13px; text-decoration: none; }
        .btn-add:hover { background: #1D4ED8; }

        .flash { border-radius: 10px; padding: 12px 16px; margin-bottom: 16px; font-size: 13px; font-weight: 500; }
        .flash.success { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }

        .card { background: #fff; border-radius: 16px; border: 1px solid #E5E7EB; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: #9CA3AF; border-bottom: 1px solid #E5E7EB; }
        tbody td { padding: 14px 16px; border-bottom: 1px solid #F3F4F6; font-size: 13.5px; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #F9FAFB; }

        .badge { display: inline-flex; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
        .badge.available   { background: #F0FDF4; color: #15803D; }
        .badge.unavailable { background: #FEF2F2; color: #DC2626; }

        .btn-edit   { background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE; padding: 5px 12px; border-radius: 7px; font-size: 12px; font-weight: 600; text-decoration: none; }
        .btn-toggle { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; padding: 5px 12px; border-radius: 7px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; }
        .btn-delete { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; padding: 5px 12px; border-radius: 7px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; }

        .actions { display: flex; gap: 6px; align-items: center; }
        .empty { text-align: center; padding: 48px; color: #9CA3AF; }
        .empty .icon { font-size: 48px; margin-bottom: 12px; }
        .nav { display: flex; gap: 16px; margin-bottom: 20px; }
        .nav a { color: #2563EB; font-weight: 600; font-size: 13px; text-decoration: none; }
    </style>
</head>
<body>

<div class="nav">
    <a href="{{ route('vendor.dashboard') }}">← Dashboard</a>
    <a href="{{ route('vendor.products.index') }}">My Products</a>
</div>

<div class="header">
    <h1>📦 My Products</h1>
    <a href="{{ route('vendor.products.create') }}" class="btn-add">+ Add Product</a>
</div>

@if(session('success'))
<div class="flash success">✅ {{ session('success') }}</div>
@endif

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Unit</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td><strong>{{ $product->name }}</strong></td>
                <td><strong style="color:#2563EB;">Rs {{ number_format($product->price, 2) }}</strong></td>
                <td>{{ $product->unit }}</td>
                <td style="color:#6B7280;max-width:200px;">{{ $product->description ?? '—' }}</td>
                <td>
                    <span class="badge {{ $product->is_available ? 'available' : 'unavailable' }}">
                        {{ $product->is_available ? 'Available' : 'Unavailable' }}
                    </span>
                </td>
                <td>
                    <div class="actions">
                        <a href="{{ route('vendor.products.edit', $product->id) }}" class="btn-edit">Edit</a>

                        <form method="POST" action="{{ route('vendor.products.toggle', $product->id) }}">
                            @csrf
                            <button class="btn-toggle">
                                {{ $product->is_available ? 'Hide' : 'Show' }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('vendor.products.destroy', $product->id) }}"
                            onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">
                    <div class="empty">
                        <div class="icon">📦</div>
                        <div>No products yet.</div>
                        <a href="{{ route('vendor.products.create') }}" style="color:#2563EB;font-weight:600;">Add your first product →</a>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
