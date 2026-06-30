<!DOCTYPE html>
<html>
<head>
    <title>Setup Vendor Profile - MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; min-height: 100vh; display: grid; place-items: center; padding: 24px; }
        .card { background: #fff; border-radius: 20px; padding: 40px; width: 100%; max-width: 520px; box-shadow: 0 8px 32px rgba(0,0,0,.08); }
        .logo { font-size: 28px; font-weight: 800; color: #2563EB; text-align: center; margin-bottom: 4px; }
        .sub { text-align: center; color: #6B7280; font-size: 14px; margin-bottom: 28px; }
        h2 { font-size: 22px; font-weight: 800; text-align: center; margin-bottom: 24px; }
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 12px; font-weight: 600; color: #6B7280; margin-bottom: 6px; text-transform: uppercase; letter-spacing: .4px; }
        .field input, .field select, .field textarea {
            width: 100%; padding: 12px 14px;
            border: 1.5px solid #E5E7EB; border-radius: 10px;
            font-family: 'Inter', sans-serif; font-size: 14px;
            outline: none; transition: border-color .15s;
            background: #fff;
        }
        .field input:focus, .field select:focus, .field textarea:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }
        .field textarea { resize: vertical; min-height: 80px; }
        .err { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; border-radius: 10px; padding: 10px 14px; font-size: 13px; margin-bottom: 16px; }
        .btn {
            width: 100%; padding: 14px;
            background: #2563EB; color: #fff;
            border: none; border-radius: 12px;
            font-size: 15px; font-weight: 700;
            cursor: pointer; margin-top: 8px;
            transition: background .15s;
        }
        .btn:hover { background: #1D4ED8; }
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">🚐 MaaS</div>
    <div class="sub">Mobility as a Service</div>
    <h2>Setup Your Vendor Profile</h2>

    @if($errors->any())
    <div class="err">⚠️ {{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('vendor.profile.store') }}">
        @csrf

        <div class="field">
            <label>Business Name</label>
            <input type="text" name="business_name" placeholder="e.g. Nimal Fresh Fish" value="{{ old('business_name') }}" required>
        </div>

        <div class="grid2">
            <div class="field">
                <label>Category</label>
                <select name="category_id" required>
                    <option value="">Select category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->emoji }} {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="07X XXX XXXX" value="{{ old('phone') }}" required>
            </div>
        </div>

        <div class="field">
            <label>Vehicle / Registration Number</label>
            <input type="text" name="vehicle_number" placeholder="e.g. WP CAB 1234" value="{{ old('vehicle_number') }}" required>
        </div>

        <div class="field">
            <label>Description (optional)</label>
            <textarea name="description" placeholder="Tell customers about your products...">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn">Submit for Approval →</button>
    </form>
</div>
</body>
</html>
