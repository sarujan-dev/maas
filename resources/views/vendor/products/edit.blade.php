<!DOCTYPE html>
<html>
<head>
    <title>Edit Product - MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; min-height: 100vh; display: grid; place-items: center; padding: 24px; }
        .card { background: #fff; border-radius: 20px; padding: 40px; width: 100%; max-width: 480px; box-shadow: 0 8px 32px rgba(0,0,0,.08); }
        h2 { font-size: 22px; font-weight: 800; margin-bottom: 24px; }
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 12px; font-weight: 600; color: #6B7280; margin-bottom: 6px; text-transform: uppercase; letter-spacing: .4px; }
        .field input, .field select, .field textarea {
            width: 100%; padding: 12px 14px;
            border: 1.5px solid #E5E7EB; border-radius: 10px;
            font-family: 'Inter', sans-serif; font-size: 14px;
            outline: none; transition: border-color .15s;
        }
        .field input:focus, .field select:focus, .field textarea:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }
        .field textarea { resize: vertical; min-height: 80px; }
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .err { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; border-radius: 10px; padding: 10px 14px; font-size: 13px; margin-bottom: 16px; }
        .btn { width: 100%; padding: 14px; background: #2563EB; color: #fff; border: none; border-radius: 12px; font-size: 15px; font-weight: 700; cursor: pointer; margin-top: 8px; transition: background .15s; font-family: 'Inter', sans-serif; }
        .btn:hover { background: #1D4ED8; }
        .back { display: block; text-align: center; margin-top: 16px; color: #6B7280; font-size: 13px; }
        .back a { color: #2563EB; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
<div class="card">
    <h2>✏️ Edit Product</h2>

    @if($errors->any())
    <div class="err">⚠️ {{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('vendor.products.update', $product->id) }}">
        @csrf
        @method('PUT')

        <div class="field">
            <label>Product Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="grid2">
            <div class="field">
                <label>Price (Rs)</label>
                <input type="number" name="price" step="0.01" value="{{ old('price', $product->price) }}" required>
            </div>
            <div class="field">
                <label>Unit</label>
                <select name="unit" required>
                    <option value="kg"     {{ old('unit',$product->unit)=='kg'    ?'selected':'' }}>Per kg</option>
                    <option value="500g"   {{ old('unit',$product->unit)=='500g'  ?'selected':'' }}>Per 500g</option>
                    <option value="piece"  {{ old('unit',$product->unit)=='piece' ?'selected':'' }}>Per piece</option>
                    <option value="dozen"  {{ old('unit',$product->unit)=='dozen' ?'selected':'' }}>Per dozen</option>
                    <option value="litre"  {{ old('unit',$product->unit)=='litre' ?'selected':'' }}>Per litre</option>
                    <option value="packet" {{ old('unit',$product->unit)=='packet'?'selected':'' }}>Per packet</option>
                </select>
            </div>
        </div>

        <div class="field">
            <label>Description (optional)</label>
            <textarea name="description">{{ old('description', $product->description) }}</textarea>
        </div>

        <button type="submit" class="btn">Update Product →</button>
    </form>

    <div class="back">
        <a href="{{ route('vendor.products.index') }}">← Back to Products</a>
    </div>
</div>
</body>
</html>
