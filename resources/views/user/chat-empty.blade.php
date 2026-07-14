<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #F0F2F5; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background: #fff; border-radius: 24px; padding: 48px 40px; max-width: 420px; width: 100%; text-align: center; box-shadow: 0 8px 30px rgba(0,0,0,.06); }
        h2 { font-size: 22px; font-weight: 800; margin-bottom: 10px; color: #0F172A; }
        p  { font-size: 14px; color: #64748B; line-height: 1.7; margin-bottom: 28px; }
        .btn { display: inline-block; padding: 13px 28px; background: #10B981; color: #fff; border-radius: 12px; font-size: 14px; font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <div style="font-size:64px;margin-bottom:20px;">💬</div>
        <h2>No Messages Yet</h2>
        <p>You don't have any conversations yet.<br>Place an order to start chatting with vendors!</p>
        <a href="{{ route('user.home') }}" class="btn">Browse Vendors →</a>
    </div>
</body>
</html>
