<!DOCTYPE html>
<html>
<head>
    <title>Pending Approval - MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; min-height: 100vh; display: grid; place-items: center; padding: 24px; }
        .card { background: #fff; border-radius: 20px; padding: 48px 40px; width: 100%; max-width: 480px; box-shadow: 0 8px 32px rgba(0,0,0,.08); text-align: center; }
        .icon { font-size: 56px; margin-bottom: 20px; }
        h2 { font-size: 22px; font-weight: 800; margin-bottom: 10px; }
        .msg { font-size: 14px; color: #6B7280; line-height: 1.6; margin-bottom: 24px; }
        .status-box { border-radius: 12px; padding: 14px 20px; margin-bottom: 24px; }
        .status-box.pending  { background: #FFFBEB; border: 1px solid #FDE68A; color: #D97706; }
        .status-box.rejected { background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; }
        .status-box .s-title { font-weight: 700; font-size: 14px; margin-bottom: 4px; }
        .status-box .s-desc  { font-size: 13px; }
        .btn { display: inline-block; background: #2563EB; color: #fff; padding: 12px 28px; border-radius: 10px; font-weight: 700; font-size: 14px; text-decoration: none; }
        form { display: inline; }
        .btn-logout { background: none; border: none; color: #9CA3AF; font-size: 13px; cursor: pointer; margin-top: 16px; display: block; width: 100%; font-family: 'Inter', sans-serif; }
    </style>
</head>
<body>
<div class="card">
    @if($vendor->status === 'pending')
        <div class="icon">⏳</div>
        <h2>Waiting for Approval</h2>
        <p class="msg">Your vendor profile has been submitted. Our admin team will review and approve your account shortly.</p>
        <div class="status-box pending">
            <div class="s-title">Status: Under Review</div>
            <div class="s-desc">You will receive an email once approved.</div>
        </div>
    @else
        <div class="icon">❌</div>
        <h2>Application Rejected</h2>
        <p class="msg">Unfortunately your vendor application was not approved. Please contact support for more information.</p>
        <div class="status-box rejected">
            <div class="s-title">Status: Rejected</div>
            <div class="s-desc">Contact support@maas.com for help.</div>
        </div>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn-logout" type="submit">Logout</button>
    </form>
</div>
</body>
</html>
