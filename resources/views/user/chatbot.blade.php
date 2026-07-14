<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Chatbot — MaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #10B981;
            --primary-hover: #059669;
            --bg: #F8FAFC;
            --surface: #FFFFFF;
            --text-main: #0F172A;
            --text-muted: #64748B;
            --border: #E2E8F0;
            --success: #10B981;
            --success-bg: #ECFDF5;
            --warning: #F59E0B;
            --danger: #EF4444;
            --info: #3B82F6;
            --purple: #8B5CF6;
        }
        html, body { height: 100%; font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-main); background: var(--bg); overflow: hidden; }
        .shell { display: flex; height: 100vh; }

        /* ── Sidebar ── */
        .sidebar { width: 260px; flex-shrink: 0; background: var(--surface); border-right: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; }
        .s-logo { display: flex; align-items: center; gap: 12px; padding: 24px 28px; flex-shrink: 0; }
        .s-logo-icon { width: 40px; height: 40px; border-radius: 12px; background: var(--primary); display: grid; place-items: center; font-size: 20px; flex-shrink: 0; color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
        .s-logo-name { font-weight: 800; font-size: 20px; letter-spacing: -0.5px; }
        .s-logo-sub { font-size: 12px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }

        .s-nav { padding: 12px 16px; flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; min-height: 0; }
        .nav-item { display: flex; align-items: center; gap: 14px; padding: 12px 16px; border-radius: 12px; color: var(--text-muted); font-size: 14px; font-weight: 600; text-decoration: none; transition: all .2s; }
        .nav-item:hover { background: var(--bg); color: var(--text-main); }
        .nav-item.active { background: rgba(16,185,129,0.1); color: var(--primary); }
        .nav-icon { font-size: 18px; width: 24px; text-align: center; opacity: 0.8; }
        .nav-item.active .nav-icon { opacity: 1; }
        .nav-badge { margin-left: auto; background: var(--danger); color: #fff; border-radius: 999px; font-size: 11px; font-weight: 700; padding: 2px 8px; }

        /* ── Main ── */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }

        .topbar { height: 76px; flex-shrink: 0; background: var(--surface); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; border-bottom: 1px solid var(--border); }
        .topbar-greet .g-sub { font-size: 13px; color: var(--text-muted); font-weight: 500; }
        .topbar-greet .g-name { font-size: 18px; font-weight: 700; color: var(--text-main); }

        .page { flex: 1; overflow-y: hidden; padding: 0; display: flex; flex-direction: column; background: #fff; }

        /* Full Page Chat UI */
        .chat-container { flex: 1; background: var(--surface); display: flex; flex-direction: column; overflow: hidden; min-height: 0; border-radius: 0; border: none; box-shadow: none; }
        .chat-header { background: linear-gradient(135deg, var(--primary), var(--primary-hover)); padding: 24px 32px; display: flex; align-items: center; gap: 18px; flex-shrink: 0; border-bottom: none; }
        .chat-header-icon { width: 56px; height: 56px; border-radius: 16px; background: rgba(255,255,255,0.2); color: #fff; display: grid; place-items: center; font-size: 28px; }
        .chat-header-info { flex: 1; }
        .chat-header-title { font-weight: 800; font-size: 20px; color: #fff; margin-bottom: 4px; letter-spacing: -0.5px; }
        .chat-header-sub { font-size: 13px; color: rgba(255,255,255,0.85); font-weight: 500; }

        .chat-messages { flex: 1; overflow-y: auto; padding: 32px; display: flex; flex-direction: column; gap: 24px; background: #FAFAFC; scroll-behavior: smooth; }

        /* Custom Scrollbar for messages */
        .chat-messages::-webkit-scrollbar { width: 6px; }
        .chat-messages::-webkit-scrollbar-track { background: transparent; }
        .chat-messages::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }
        .chat-messages::-webkit-scrollbar-thumb:hover { background: #94A3B8; }

        .chat-input-area { padding: 24px 32px; border-top: 1px solid var(--border); background: #fff; display: flex; gap: 16px; flex-shrink: 0; align-items: center; }
        .chat-input { flex: 1; border: 2px solid transparent; background: #F1F5F9; border-radius: 16px; padding: 18px 24px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; outline: none; transition: all .2s; }
        .chat-input:focus { border-color: rgba(16,185,129,0.3); background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
        .chat-input::placeholder { color: #94A3B8; }
        .chat-send-btn { width: 56px; height: 56px; border-radius: 16px; background: var(--primary); color: #fff; border: none; cursor: pointer; font-size: 20px; display: grid; place-items: center; flex-shrink: 0; transition: all .2s; box-shadow: 0 4px 15px rgba(16,185,129,0.3); }
        .chat-send-btn:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 8px 25px rgba(16,185,129,0.4); }

        .quick-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: auto; padding-top: 24px; }
        .qa-btn { background: #fff; color: var(--text-main); border: 1px solid var(--border); border-radius: 12px; padding: 10px 20px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; transition: all .2s; box-shadow: 0 2px 8px rgba(0,0,0,0.02); }
        .qa-btn:hover { border-color: var(--primary); color: var(--primary); background: rgba(16,185,129,0.05); transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.05); }

        /* Message Bubbles */
        .msg-row { display: flex; gap: 16px; align-items: flex-end; }
        .msg-row.user { flex-direction: row-reverse; }
        .msg-avatar { width: 44px; height: 44px; border-radius: 50%; display: grid; place-items: center; font-size: 20px; flex-shrink: 0; font-weight: 700; }
        .msg-avatar.bot { background: rgba(16,185,129,0.1); color: var(--primary); }
        .msg-avatar.user { background: var(--primary); color: #fff; }
        .msg-bubble { background: #fff; color: var(--text-main); border-radius: 24px 24px 24px 6px; padding: 18px 24px; max-width: 75%; box-shadow: 0 4px 20px rgba(0,0,0,0.04); border: 1px solid rgba(0,0,0,0.02); font-size: 15px; line-height: 1.6; }
        .msg-row.user .msg-bubble { background: linear-gradient(135deg, var(--primary), var(--primary-hover)); color: #fff; border-radius: 24px 24px 6px 24px; border-color: transparent; box-shadow: 0 4px 20px rgba(16,185,129,0.25); }
        .msg-time { font-size: 11px; margin-top: 10px; color: var(--text-muted); font-weight: 500; }
        .msg-row.user .msg-time { color: rgba(255,255,255,0.8); text-align: right; }

        .msg-action-link { display: inline-block; margin-top: 16px; margin-right: 12px; padding: 10px 20px; border-radius: 12px; font-size: 13px; font-weight: 700; text-decoration: none; transition: all .2s; }
        .msg-action-track { background: rgba(16,185,129,0.1); color: var(--primary); border: 1px solid rgba(16,185,129,0.15); }
        .msg-action-track:hover { background: var(--primary); color: #fff; transform: translateY(-2px); box-shadow: 0 6px 15px rgba(16,185,129,0.2); }
        .msg-action-order { background: var(--primary); color: #fff; }
        .msg-action-order:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 6px 15px rgba(16,185,129,0.3); }

        @keyframes dotBounce { 0%,100%{transform:translateY(0);opacity:.4} 50%{transform:translateY(-4px);opacity:1} }
        .dot-typing { animation: dotBounce 0.8s infinite ease-in-out; }
    </style>
    <link rel="stylesheet" href="/css/responsive-mobile.css">
</head>
<body>
<div class="shell">

    <!-- ── SIDEBAR ── -->
    <aside class="sidebar">
        <div class="s-logo">
            <div class="s-logo-icon">🚐</div>
            <div>
                <div class="s-logo-name">MaaS</div>
                <div class="s-logo-sub">Mobility as a Service</div>
            </div>
        </div>

        <nav class="s-nav">
            <a href="{{ route('user.home') }}" class="nav-item">
                <span class="nav-icon">🏠</span> Home
            </a>
            <a href="{{ route('user.orders') }}" class="nav-item">
                <span class="nav-icon">🛍️</span> My Orders
            </a>
            <a href="{{ route('user.chat.history') }}" class="nav-item">
                <span class="nav-icon">💬</span> Messages
                @php $msgCount = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count(); @endphp
                @if($msgCount > 0)<span class="nav-badge">{{ $msgCount }}</span>@endif
            </a>
            <a href="{{ route('user.chatbot.view') }}" class="nav-item active">
                <span class="nav-icon">🤖</span> AI Chatbot
            </a>
            <a href="{{ route('user.cart') }}" class="nav-item">
                <span class="nav-icon">🛒</span> Cart
            </a>
            <a href="{{ route('user.profile') }}" class="nav-item">
                <span class="nav-icon">👤</span> Profile
            </a>
        </nav>

        <div style="padding:14px 20px;border-top:1px solid var(--border);flex-shrink:0;">
            <a href="{{ route('user.profile') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;margin-bottom:10px;padding:8px 10px;border-radius:12px;transition:all .2s;"
                onmouseover="this.style.background='var(--bg)'"
                onmouseout="this.style.background='transparent'">
                @if(auth()->user()->avatar && file_exists(public_path('avatars/' . auth()->user()->avatar)))
                    <img src="{{ asset('avatars/' . auth()->user()->avatar) }}" style="width:38px;height:38px;border-radius:50%;object-fit:cover;border:2px solid var(--primary);flex-shrink:0;" alt="">
                @else
                    <div style="width:38px;height:38px;border-radius:50%;background:var(--primary);color:#fff;display:grid;place-items:center;font-weight:800;font-size:14px;flex-shrink:0;">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                @endif
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:700;font-size:13px;color:var(--text-main);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                    <div style="font-size:11px;color:var(--text-muted);">Customer</div>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="width:100%;display:flex;align-items:center;justify-content:center;gap:7px;padding:10px;background:#FEF2F2;color:#EF4444;border:1.5px solid #FECACA;border-radius:11px;font-family:inherit;font-size:13px;font-weight:700;cursor:pointer;transition:all .2s;"
                    onmouseover="this.style.background='#EF4444';this.style.color='#fff';"
                    onmouseout="this.style.background='#FEF2F2';this.style.color='#EF4444';">
                    🚪 Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- ── MAIN ── -->
    <div class="main">
        <div class="mobile-profile-header" style="display:none;">
            <button class="mobile-hamburger" onclick="toggleSidebar(event)">☰</button>
            <span style="font-weight:700;font-size:16px;">AI Chatbot</span>
        </div>



        <!-- Page -->
        <div class="page">
            <div class="chat-container">
                <div class="chat-header">
                    <div class="chat-header-icon">✨</div>
                    <div class="chat-header-info">
                        <div class="chat-header-title">MaaS AI</div>
                        <div class="chat-header-sub">Your personal mobility assistant</div>
                    </div>
                </div>

                <div class="chat-messages" id="chat-messages">
                    <div class="msg-row bot">
                        <div class="msg-avatar bot">✨</div>
                        <div class="msg-bubble">
                            Hi! 👋 I'm your MaaS AI Assistant.<br><br>I can help you find nearby vendors based on your needs, track them on the map, and get you started with placing orders. What can I help you with today?
                            <div class="msg-time">Just now</div>

                            <div class="quick-actions">
                                <button class="qa-btn" onclick="sendQuick('Show me nearby fish vendors')">🐟 Fish vendors</button>
                                <button class="qa-btn" onclick="sendQuick('Find vegetable vendors near me')">🥦 Vegetables</button>
                                <button class="qa-btn" onclick="sendQuick('Which vendor is closest to me?')">📍 Nearest</button>
                                <button class="qa-btn" onclick="sendQuick('Show top rated vendors')">⭐ Top rated</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="chat-input-area">
                    <input type="text" id="chat-input" class="chat-input" placeholder="Type your message here..." onkeypress="if(event.key==='Enter') sendMessage()">
                    <button class="chat-send-btn" onclick="sendMessage()">→</button>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function addMessage(text, isUser=false, actions=null){
    const msgs = document.getElementById('chat-messages');
    const time = new Date().toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
    const div = document.createElement('div');
    div.className = `msg-row ${isUser ? 'user' : 'bot'}`;

    let actionsHtml = '';
    if(actions && actions.trackVendorId) {
        actionsHtml += `<br><a href="/user/track-vendor/${actions.trackVendorId}" class="msg-action-link msg-action-track">📍 Track Vendor</a>`;
    }
    if(actions && actions.orderVendorId) {
        actionsHtml += `<a href="/user/vendors/${actions.orderVendorId}" class="msg-action-link msg-action-order">🛒 Order Now</a>`;
    }

    const userInitial = '{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}';

    div.innerHTML = `
        <div class="msg-avatar ${isUser ? 'user' : 'bot'}">${isUser ? userInitial : '✨'}</div>
        <div class="msg-bubble">
            ${text}${actionsHtml}
            <div class="msg-time">${time}</div>
        </div>
    `;
    msgs.appendChild(div);
    msgs.scrollTop = msgs.scrollHeight;
}

function addTyping(){
    const msgs = document.getElementById('chat-messages');
    const div = document.createElement('div');
    div.id = 'typing-indicator';
    div.className = 'msg-row bot';
    div.innerHTML = `
        <div class="msg-avatar bot">✨</div>
        <div class="msg-bubble">
            <div style="display:flex;gap:4px;align-items:center;padding:4px 0;">
                <span class="dot-typing" style="width:6px;height:6px;border-radius:50%;background:var(--text-muted);display:inline-block;"></span>
                <span class="dot-typing" style="width:6px;height:6px;border-radius:50%;background:var(--text-muted);display:inline-block;animation-delay:.2s;"></span>
                <span class="dot-typing" style="width:6px;height:6px;border-radius:50%;background:var(--text-muted);display:inline-block;animation-delay:.4s;"></span>
            </div>
        </div>
    `;
    msgs.appendChild(div);
    msgs.scrollTop = msgs.scrollHeight;
}

function removeTyping(){
    const el = document.getElementById('typing-indicator');
    if(el) el.remove();
}

async function sendMessage(){
    const input = document.getElementById('chat-input');
    const msg = input.value.trim();
    if(!msg) return;

    input.value = '';
    addMessage(msg, true);
    addTyping();

    try {
        const res = await fetch('/user/chatbot', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({message: msg})
        });

        const data = await res.json();
        removeTyping();

        if(data.success) {
            addMessage(data.message, false, {
                trackVendorId: data.trackVendorId,
                orderVendorId: data.orderVendorId
            });
        } else {
            addMessage('Sorry, try again! 😅', false);
        }
    } catch(e) {
        removeTyping();
        addMessage('Connection error! 🔌', false);
    }
}

function sendQuick(msg) {
    document.getElementById('chat-input').value = msg;
    sendMessage();
}
// Live unread message count — updates badge without reload
setInterval(async () => {
    try {
        const res  = await fetch('/user/unread-count'); // or /vendor/unread-messages
        const data = await res.json();
        const badge = document.querySelector('.nav-badge[data-msg]');
        if (badge) {
            badge.textContent    = data.count;
            badge.style.display  = data.count > 0 ? 'inline-block' : 'none';
        }
    } catch(e) {}
}, 3000);
</script>
    <div class="sidebar-backdrop" id="sidebar-backdrop" onclick="toggleSidebar(event)"></div>
    <script>
        function toggleSidebar(e) {
            if (e) e.stopPropagation();
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (sidebar && backdrop) {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('show');
            }
        }
        // Auto-close sidebar on window resize if open
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                const sidebar = document.querySelector('.sidebar');
                const backdrop = document.getElementById('sidebar-backdrop');
                if (sidebar && sidebar.classList.contains('open')) {
                    sidebar.classList.remove('open');
                    backdrop.classList.remove('show');
                }
            }
        });
    </script>
</body>
</html>
