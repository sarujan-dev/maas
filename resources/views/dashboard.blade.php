<!DOCTYPE html>
<html>
<body>
    <h1>Vendor Dashboard</h1>
    <p>Welcome {{ auth()->user()->name }}</p>
    <nav style="margin:16px 0;">
        <a href="{{ route('vendor.products.index') }}"
           style="background:#2563EB;color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:600;">
            Manage Products
        </a>
    </nav>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>
