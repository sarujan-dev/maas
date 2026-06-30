<!DOCTYPE html>
<html>
<head>
    <title>Users - MaaS Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; padding: 24px; }
        .header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .header h1 { font-size: 22px; font-weight: 800; }
        .back { color: #2563EB; font-weight: 600; font-size: 13px; text-decoration: none; }

        .flash { border-radius: 10px; padding: 12px 16px; margin-bottom: 16px; font-size: 13px; font-weight: 500; }
        .flash.success { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }

        .card { background: #fff; border-radius: 16px; border: 1px solid #E5E7EB; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: #9CA3AF; border-bottom: 1px solid #E5E7EB; }
        tbody td { padding: 14px 16px; border-bottom: 1px solid #F3F4F6; font-size: 13.5px; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #F9FAFB; }

        .badge { display: inline-flex; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
        .badge.active  { background: #F0FDF4; color: #15803D; }
        .badge.blocked { background: #FEF2F2; color: #DC2626; }

        .btn-block   { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; padding: 5px 12px; border-radius: 7px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; }
        .btn-unblock { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; padding: 5px 12px; border-radius: 7px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; }

        .avatar { width: 32px; height: 32px; border-radius: 50%; background: #EFF6FF; color: #2563EB; display: grid; place-items: center; font-weight: 700; font-size: 13px; }
    </style>
</head>
<body>

<div class="header">
    <h1>👥 User Management</h1>
    <a href="{{ route('admin.dashboard') }}" class="back">← Dashboard</a>
</div>

@if(session('success'))
<div class="flash success">✅ {{ session('success') }}</div>
@endif

<div class="card">
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Joined</th>
                <th>Orders</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div class="avatar">{{ strtoupper(substr($user->name,0,1)) }}</div>
                        <strong>{{ $user->name }}</strong>
                    </div>
                </td>
                <td style="color:#6B7280;">{{ $user->email }}</td>
                <td style="color:#9CA3AF;font-size:12px;">{{ $user->created_at->format('M d, Y') }}</td>
                <td><strong>{{ $user->orders->count() }}</strong></td>
                <td>
                    <span class="badge {{ $user->is_blocked ? 'blocked' : 'active' }}">
                        {{ $user->is_blocked ? 'Blocked' : 'Active' }}
                    </span>
                </td>
                <td>
                    @if($user->is_blocked)
                    <form method="POST" action="{{ route('admin.users.unblock', $user->id) }}">
                        @csrf
                        <button class="btn-unblock">Unblock</button>
                    </form>
                    @else
                    <form method="POST" action="{{ route('admin.users.block', $user->id) }}">
                        @csrf
                        <button class="btn-block">Block</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;padding:32px;color:#9CA3AF;">No users found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $users->links() }}</div>

</body>
</html>
