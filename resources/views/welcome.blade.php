<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MaaS — Mobility as a Service</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #10B981; /* Premium Green */
            --primary-hover: #059669;
            --primary-glow: rgba(16, 185, 129, 0.15);
            --secondary: #6366F1; /* Indigo */
            --bg: #F8FAFC;
            --surface: #FFFFFF;
            --text-main: #0F172A;
            --text-muted: #475569;
            --border: #E2E8F0;
            --success: #10B981;
            --success-bg: #ECFDF5;
        }

        html, body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            background: #FFFFFF;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ── Scroll Animations Classes ── */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.reveal-active {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }

        /* ── Header ── */
        header {
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            z-index: 100;
            transition: all 0.3s;
        }
        header.scrolled {
            height: 76px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            border-bottom-color: rgba(226, 232, 240, 0.8);
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-main);
            transition: transform 0.2s;
        }
        .logo:hover {
            transform: scale(1.02);
        }
        .logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: var(--primary);
            display: grid;
            place-items: center;
            font-size: 20px;
            color: #fff;
            box-shadow: 0 4px 12px var(--primary-glow);
        }
        .logo-name {
            font-weight: 800;
            font-size: 22px;
            letter-spacing: -0.5px;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 36px;
        }
        .nav-link {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
            position: relative;
            padding: 4px 0;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.2s ease;
        }
        .nav-link:hover {
            color: var(--primary);
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .auth-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .btn-login {
            text-decoration: none;
            color: var(--text-main);
            font-size: 14px;
            font-weight: 700;
            padding: 11px 22px;
            border-radius: 12px;
            border: 1px solid var(--border);
            transition: all 0.2s;
        }
        .btn-login:hover {
            border-color: var(--text-main);
            background: #F8FAFC;
        }
        .btn-register {
            text-decoration: none;
            color: #fff;
            background: var(--primary);
            font-size: 14px;
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 12px;
            box-shadow: 0 4px 14px var(--primary-glow);
            transition: all 0.2s;
        }
        .btn-register:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--primary-glow);
        }

        /* ── Hero Section ── */
        .hero {
            padding: 90px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
        }
        .hero-left {
            flex: 1.1;
            max-width: 580px;
            opacity: 0;
            transform: translateX(-30px);
            animation: slideInLeft 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes slideInLeft {
            to { opacity: 1; transform: translateX(0); }
        }
        .hero-h1 {
            font-size: 54px;
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -2px;
            color: var(--text-main);
            margin-bottom: 20px;
        }
        .hero-h1 span {
            color: var(--primary);
            position: relative;
            display: inline-block;
        }
        .hero-desc {
            font-size: 16.5px;
            line-height: 1.65;
            color: var(--text-muted);
            margin-bottom: 36px;
        }
        .hero-ctas {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .btn-hero-primary {
            text-decoration: none;
            color: #fff;
            background: var(--primary);
            font-size: 15px;
            font-weight: 700;
            padding: 14px 32px;
            border-radius: 14px;
            box-shadow: 0 6px 20px var(--primary-glow);
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-hero-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px var(--primary-glow);
        }
        .btn-hero-secondary {
            text-decoration: none;
            color: var(--text-main);
            font-size: 15px;
            font-weight: 700;
            padding: 14px 32px;
            border-radius: 14px;
            border: 1px solid var(--border);
            transition: all 0.2s;
        }
        .btn-hero-secondary:hover {
            border-color: var(--text-main);
            background: var(--bg);
        }
        .hero-right {
            flex: 0.9;
            display: flex;
            justify-content: center;
            opacity: 0;
            transform: scale(0.95);
            animation: zoomIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            animation-delay: 0.2s;
        }
        @keyframes zoomIn {
            to { opacity: 1; transform: scale(1); }
        }
        .hero-img {
            max-width: 100%;
            height: auto;
            border-radius: 24px;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.06));
            transition: transform 0.3s;
        }
        .hero-img:hover {
            transform: scale(1.01) translateY(-2px);
        }

        /* ── Services/Categories Section ── */
        .section {
            padding: 80px 0;
        }
        .section-header {
            text-align: center;
            margin-bottom: 48px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .section-title {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: var(--text-main);
            margin-bottom: 12px;
        }
        .section-subtitle {
            font-size: 14.5px;
            color: var(--text-muted);
            line-height: 1.5;
        }
        .services-scroll {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            padding: 8px 8px 24px 8px;
            scrollbar-width: none;
        }
        .services-scroll::-webkit-scrollbar {
            display: none;
        }
        .service-card {
            min-width: 210px;
            flex: 1;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 28px 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.01);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .service-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
            box-shadow: 0 10px 30px var(--primary-glow);
        }
        .service-emoji {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            margin: 0 auto 18px auto;
            display: grid;
            place-items: center;
            font-size: 26px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
            transition: transform 0.3s;
        }
        .service-card:hover .service-emoji {
            transform: scale(1.1);
        }
        .service-name {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 6px;
        }
        .service-desc {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.45;
        }

        /* ── Guide / How It Works Section ── */
        .guide-section {
            background: #F8FAFC;
            padding: 90px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }
        .guide-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 32px;
            margin-top: 48px;
        }
        .guide-card {
            background: #fff;
            border-radius: 24px;
            padding: 36px 32px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 15px rgba(0,0,0,0.01);
            position: relative;
            transition: all 0.25s;
        }
        .guide-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.03);
            border-color: var(--primary);
        }
        .guide-num {
            position: absolute;
            top: 24px;
            right: 24px;
            font-size: 40px;
            font-weight: 900;
            color: rgba(16, 185, 129, 0.08);
            line-height: 1;
        }
        .guide-icon {
            font-size: 36px;
            margin-bottom: 20px;
        }
        .guide-h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 10px;
        }
        .guide-p {
            font-size: 13.5px;
            line-height: 1.55;
            color: var(--text-muted);
        }

        /* ── Guide Tab Switcher Styles ── */
        .tab-btn {
            background: transparent;
            color: var(--text-muted);
            border: none;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            font-family: inherit;
            outline: none;
        }
        .tab-btn.active {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 4px 12px var(--primary-glow);
        }

        /* ── Top Rated Vendors Section ── */
        .vendors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        .vendor-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 15px rgba(0,0,0,0.01);
            display: flex;
            flex-direction: column;
        }
        .vendor-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.04);
            border-color: var(--primary);
        }
        .vendor-img-wrap {
            height: 130px;
            position: relative;
            display: grid;
            place-items: center;
            font-size: 56px;
            border-bottom: 1px solid var(--border);
            transition: background 0.3s;
        }
        .vendor-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: var(--success-bg);
            color: var(--success);
            border: 1px solid #A7F3D0;
            border-radius: 999px;
            padding: 3px 8px;
            font-size: 10px;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);
        }
        .vendor-body {
            padding: 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .vendor-category {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 6px;
        }
        .vendor-name {
            font-size: 15px;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 8px;
            text-decoration: none;
            transition: color 0.2s;
        }
        .vendor-name:hover {
            color: var(--primary);
        }
        .vendor-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            padding-top: 10px;
            border-top: 1px solid #F1F5F9;
        }
        .vendor-dist {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .vendor-rating {
            font-size: 11px;
            font-weight: 800;
            color: var(--primary);
            background: var(--primary-glow);
            padding: 3px 8px;
            border-radius: 6px;
        }

        /* ── Contact Section Styles ── */
        .contact-section {
            background: #FFFFFF;
            padding: 90px 0;
            border-top: 1px solid var(--border);
        }
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 60px;
            margin-top: 48px;
            align-items: start;
        }
        .contact-info-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .contact-info-card {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            background: #F8FAFC;
            border-radius: 18px;
            border: 1px solid var(--border);
            transition: all 0.25s;
        }
        .contact-info-card:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }
        .contact-info-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--primary-glow);
            color: var(--primary);
            display: grid;
            place-items: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .contact-info-content h4 {
            font-size: 11px;
            font-weight: 800;
            color: var(--text-muted);
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .contact-info-content p {
            font-size: 14.5px;
            font-weight: 700;
            color: var(--text-main);
        }
        .contact-form-card {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.02);
        }
        .contact-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .contact-form-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .contact-form-field label {
            font-size: 11px;
            font-weight: 800;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .contact-form-field input, .contact-form-field textarea {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px 16px;
            font-family: inherit;
            font-size: 13.5px;
            outline: none;
            transition: all 0.2s;
            background: #F8FAFC;
        }
        .contact-form-field input:focus, .contact-form-field textarea:focus {
            border-color: var(--primary);
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        }
        .btn-contact-submit {
            width: 100%;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px var(--primary-glow);
            font-family: inherit;
        }
        .btn-contact-submit:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px var(--primary-glow);
        }

        @media(max-width: 768px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding: 40px 0;
                gap: 40px;
            }
            .hero-left {
                max-width: 100%;
            }
            .hero-h1 {
                font-size: 38px;
            }
            .hero-ctas {
                justify-content: center;
            }
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .contact-form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }

        /* ── FOOTER ── */
        footer {
            background: var(--text-main);
            color: #fff;
            padding: 70px 0 50px 0;
            margin-top: 100px;
            border-top: 1px solid #1E293B;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 60px;
            border-bottom: 1px solid #334155;
            padding-bottom: 40px;
            margin-bottom: 30px;
        }
        .footer-col h4 {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 18px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #94A3B8;
        }
        .footer-col a {
            display: block;
            text-decoration: none;
            color: #CBD5E1;
            font-size: 13px;
            margin-bottom: 12px;
            transition: color 0.2s;
        }
        .footer-col a:hover {
            color: var(--primary);
        }
        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            color: #94A3B8;
        }
    </style>
</head>
<body>

    <!-- ══ HEADER ══ -->
    <header id="header">
        <div class="container" style="width:100%; display:flex; align-items:center; justify-content:space-between;">
            <a href="/" class="logo">
                <div class="logo-icon">🚐</div>
                <div class="logo-name">MaaS</div>
            </a>

            <nav class="nav-links">
                <a href="#services" class="nav-link">Services</a>
                <a href="#how-it-works" class="nav-link">How it Works</a>
                <a href="#vendors" class="nav-link">Top Vendors</a>
                <a href="#contact" class="nav-link">Contact</a>
            </nav>

<div class="auth-buttons">
    @auth
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="btn-register">Dashboard</a>
        @elseif(auth()->user()->role === 'vendor')
            @php $vendor = auth()->user()->vendor; @endphp
            @if($vendor && $vendor->status === 'approved')
                <a href="{{ route('vendor.dashboard') }}" class="btn-register">Dashboard</a>
            @else
                <a href="{{ route('vendor.pending') }}" class="btn-register" style="background:#F59E0B;">⏳ Pending Approval</a>
            @endif
        @else
            <a href="{{ route('user.home') }}" class="btn-register">Dashboard</a>
        @endif
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn-login" style="cursor:pointer;border:none;background:transparent;font-family:inherit;">Logout</button>
        </form>
    @else
        <a href="{{ route('login') }}" class="btn-login">Login</a>
        <a href="{{ route('register') }}" class="btn-register">Register</a>
    @endauth
</div>
        </div>
    </header>

    <!-- ══ HERO SECTION ══ -->
    <div class="container">
        <section class="hero">
            <div class="hero-left">
                <h1 class="hero-h1">Find Mobile<br><span>Vendors</span> Near You</h1>
                <p class="hero-desc">Get the best mobile services at your fingertips. Fast, reliable and nearby. Track active vans on a live map, add items to your cart, and track your delivery in real-time.</p>

                <div class="hero-ctas">
                    @auth
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="btn-hero-primary">Go to Dashboard →</a>
    @elseif(auth()->user()->role === 'vendor')
        @php $vendor = auth()->user()->vendor; @endphp
        @if($vendor && $vendor->status === 'approved')
            <a href="{{ route('vendor.dashboard') }}" class="btn-hero-primary">Go to Dashboard →</a>
        @else
            <a href="{{ route('vendor.pending') }}" class="btn-hero-primary" style="background:#F59E0B;">⏳ Awaiting Approval</a>
        @endif
    @else
        <a href="{{ route('user.home') }}" class="btn-hero-primary">Start Ordering Now →</a>
    @endif
@else
    <a href="{{ route('register') }}" class="btn-hero-primary">Get Started Now →</a>
@endauth
                </div>
            </div>
            <div class="hero-right">
                <img src="/maas_hero_banner.png" alt="MaaS Delivery Illustration" class="hero-img">
            </div>
        </section>
    </div>

    <!-- ══ OUR SERVICES (CATEGORIES) ══ -->
    <div class="container" id="services">
        <section class="section reveal">
            <div class="section-header">
                <h2 class="section-title">Our Services</h2>
                <p class="section-subtitle">Browse through different categories of approved mobile vehicles operating dynamically in your neighborhood.</p>
            </div>
            <div class="services-scroll">
                @forelse($categories as $category)
                    <div class="service-card reveal reveal-delay-1">
                        <div class="service-emoji" style="background: {{ $category->color }}15; color: {{ $category->color }};">
                            {{ $category->emoji }}
                        </div>
                        <div class="service-name">{{ $category->name }}</div>
                        <div class="service-desc">Fresh {{ strtolower($category->name) }} at your doorstep</div>
                    </div>
                @empty
                    <div class="service-card">
                        <div class="service-emoji" style="background: #EFF6FF; color: #2563EB;">🐟</div>
                        <div class="service-name">Fish Vendors</div>
                        <div class="service-desc">Fresh fish at your doorstep</div>
                    </div>
                    <div class="service-card">
                        <div class="service-emoji" style="background: #FFFDF2; color: #D97706;">🍦</div>
                        <div class="service-name">Ice Cream Vans</div>
                        <div class="service-desc">Delicious ice cream near you</div>
                    </div>
                    <div class="service-card">
                        <div class="service-emoji" style="background: #FDF4E3; color: #B45309;">🥖</div>
                        <div class="service-name">Bakery Vans</div>
                        <div class="service-desc">Fresh bakery items daily</div>
                    </div>
                    <div class="service-card">
                        <div class="service-emoji" style="background: #F0FDF4; color: #16A34A;">🥦</div>
                        <div class="service-name">Vegetable Vendors</div>
                        <div class="service-desc">Fresh vegetables available</div>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <!-- ══ HOW IT WORKS (GUIDE SECTION) ══ -->
    <div class="guide-section" id="how-it-works">
        <div class="container">
            <div class="section-header reveal">
                <h2 class="section-title">How MaaS Guides You</h2>
                <p class="section-subtitle">MaaS connects customers with moving vendors in real-time. Choose your pathway to see how to use the system:</p>
            </div>

            <!-- Tab Switcher -->
            <div style="display:flex; justify-content:center; margin-top:-10px; margin-bottom:48px;" class="reveal">
                <div style="background:#E2E8F0; padding:6px; border-radius:16px; display:inline-flex; gap:6px;">
                    <button class="tab-btn active" id="btnCustomerTab" onclick="switchTab('customer')">👤 For Customers</button>
                    <button class="tab-btn" id="btnVendorTab" onclick="switchTab('vendor')">🚐 For Vendors</button>
                </div>
            </div>

            <!-- Customer Guide Grid -->
            <div class="guide-grid" id="customerGuide">
                <div class="guide-card reveal reveal-delay-1">
                    <div class="guide-num">01</div>
                    <div class="guide-icon">🔑</div>
                    <h3 class="guide-h3">Register or Login</h3>
                    <p class="guide-p">Create a customer account. Authenticate securely to unlock your real-time tracking dashboard.</p>
                </div>
                <div class="guide-card reveal reveal-delay-2">
                    <div class="guide-num">02</div>
                    <div class="guide-icon">📍</div>
                    <h3 class="guide-h3">Live Map Tracking</h3>
                    <p class="guide-p">See active mobile vendors moving live on our openstreetmap interface near your exact coordinates.</p>
                </div>
                <div class="guide-card reveal reveal-delay-3">
                    <div class="guide-num">03</div>
                    <div class="guide-icon">🛒</div>
                    <h3 class="guide-h3">Select Products</h3>
                    <p class="guide-p">Click on any online vendor to view their profile menu, select items, and update your shopping cart instantly.</p>
                </div>
                <div class="guide-card reveal reveal-delay-1">
                    <div class="guide-num">04</div>
                    <div class="guide-icon">🚚</div>
                    <h3 class="guide-h3">Place Order & Watch ETA</h3>
                    <p class="guide-p">Submit order details and track the moving vendor's live distance and ETA directly as they drive to your door.</p>
                </div>
            </div>

            <!-- Vendor Guide Grid (Hidden by default) -->
            <div class="guide-grid" id="vendorGuide" style="display:none;">
                <div class="guide-card">
                    <div class="guide-num">01</div>
                    <div class="guide-icon">📝</div>
                    <h3 class="guide-h3">Apply as Vendor</h3>
                    <p class="guide-p">Sign up your business. Submit your vehicle details, phone number, and category to receive admin approval.</p>
                </div>
                <div class="guide-card">
                    <div class="guide-num">02</div>
                    <div class="guide-icon">📶</div>
                    <h3 class="guide-h3">Turn Online Toggle</h3>
                    <p class="guide-p">Go online from your vendor dashboard to start streaming your live GPS coordinate updates onto the map.</p>
                </div>
                <div class="guide-card">
                    <div class="guide-num">03</div>
                    <div class="guide-icon">🥬</div>
                    <h3 class="guide-h3">Manage Products</h3>
                    <p class="guide-p">Post items, fresh groceries, baked goods, or fish along with active prices and units for local users to browse.</p>
                </div>
                <div class="guide-card">
                    <div class="guide-num">04</div>
                    <div class="guide-icon">📦</div>
                    <h3 class="guide-h3">Fulfill Orders</h3>
                    <p class="guide-p">Receive incoming customer order alerts, prepare items, and drive directly to customer coordinates to deliver.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ══ TOP RATED VENDORS ══ -->
    <div class="container" id="vendors">
        <section class="section reveal">
            <div class="section-header">
                <h2 class="section-title">Top Rated Vendors</h2>
                <p class="section-subtitle">Meet the single highest rated approved local mobile provider in each of our active categories.</p>
            </div>

            <div class="vendors-grid">
                @if(!$useFallbackMock)
                    @foreach($topVendors as $vendor)
                        @php
                            $avg = $vendor->averageRating();
                            $percentage = $avg > 0 ? round(($avg / 5) * 100) : 95;
                        @endphp
                        <div class="vendor-card reveal reveal-delay-1">
                            <div class="vendor-img-wrap" style="background: {{ $vendor->category->color }}05;">
                                {{ $vendor->category->emoji }}
                                <span class="vendor-badge">Top Rated</span>
                            </div>
                            <div class="vendor-body">
                                <span class="vendor-category" style="color: {{ $vendor->category->color }};">{{ $vendor->category->name }}</span>
                                <a href="{{ route('login') }}" class="vendor-name">{{ $vendor->business_name }}</a>
                                <div class="vendor-meta">
                                    <span class="vendor-dist">⭐ Category Top</span>
                                    <span class="vendor-rating">📈 {{ $percentage }}% Rating</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <!-- Fallback Mock Cards showing exactly one per category -->
                    <div class="vendor-card reveal reveal-delay-1">
                        <div class="vendor-img-wrap" style="background: #EFF6FF;">
                            🐟
                            <span class="vendor-badge">Top Rated</span>
                        </div>
                        <div class="vendor-body">
                            <span class="vendor-category" style="color: #2563EB;">Fish Vendor</span>
                            <a href="{{ route('login') }}" class="vendor-name">Fresh Fish Vendor</a>
                            <div class="vendor-meta">
                                <span class="vendor-dist">⭐ Category Top</span>
                                <span class="vendor-rating">📈 96% Rating</span>
                            </div>
                        </div>
                    </div>
                    <div class="vendor-card reveal reveal-delay-2">
                        <div class="vendor-img-wrap" style="background: #FFFDF2;">
                            🍦
                            <span class="vendor-badge">Top Rated</span>
                        </div>
                        <div class="vendor-body">
                            <span class="vendor-category" style="color: #D97706;">Ice Cream Vans</span>
                            <a href="{{ route('login') }}" class="vendor-name">Sweet Delight Ice Cream</a>
                            <div class="vendor-meta">
                                <span class="vendor-dist">⭐ Category Top</span>
                                <span class="vendor-rating">📈 94% Rating</span>
                            </div>
                        </div>
                    </div>
                    <div class="vendor-card reveal reveal-delay-3">
                        <div class="vendor-img-wrap" style="background: #FDF4E3;">
                            🥖
                            <span class="vendor-badge">Top Rated</span>
                        </div>
                        <div class="vendor-body">
                            <span class="vendor-category" style="color: #B45309;">Bakery Vans</span>
                            <a href="{{ route('login') }}" class="vendor-name">Colombo Bread Oven</a>
                            <div class="vendor-meta">
                                <span class="vendor-dist">⭐ Category Top</span>
                                <span class="vendor-rating">📈 98% Rating</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>

    <!-- ══ CONTACT SECTION ══ -->
    <div class="contact-section" id="contact">
        <div class="container">
            <div class="section-header reveal">
                <h2 class="section-title">Get in Touch</h2>
                <p class="section-subtitle">Have questions about MaaS? We'd love to hear from you. Send us a message and our support team will respond shortly.</p>
            </div>

            <div class="contact-grid reveal reveal-delay-1">
                <!-- Contact Info Column -->
                <div class="contact-info-list">
                    <div class="contact-info-card">
                        <div class="contact-info-icon">📞</div>
                        <div class="contact-info-content">
                            <h4>Phone</h4>
                            <p>+94 77 677 2705</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="contact-info-icon">✉️</div>
                        <div class="contact-info-content">
                            <h4>Email</h4>
                            <p>maas.tracking@gmail.com</p>
                        </div>
                    </div>
                </div>

                <!-- Contact Form Column -->
                <div class="contact-form-card">
                    <form onsubmit="handleContactSubmit(event)" id="contactForm">
                        <div class="contact-form-row">
                            <div class="contact-form-field">
                                <label>Full Name</label>
                                <input type="text" placeholder="Your name" required>
                            </div>
                            <div class="contact-form-field">
                                <label>Email Address</label>
                                <input type="email" placeholder="Your email" required>
                            </div>
                        </div>
                        <div class="contact-form-field" style="margin-bottom: 20px;">
                            <label>Subject</label>
                            <input type="text" placeholder="How can we help?" required>
                        </div>
                        <div class="contact-form-field" style="margin-bottom: 20px;">
                            <label>Message</label>
                            <textarea rows="4" placeholder="Your message here..." required></textarea>
                        </div>
                        <button type="submit" class="btn-contact-submit">Send Message →</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ══ FOOTER ══ -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3 style="font-weight: 800; font-size: 24px; color:#fff; margin-bottom:14px; display:flex; align-items:center; gap:8px;">🚐 MaaS</h3>
                    <p style="font-size:14px; color:#94A3B8; line-height:1.65; margin-bottom: 24px;">Mobility as a Service platform connecting local communities with real-time active mobile service providers. Shop, track, and support local business on the move.</p>
                    <div style="font-size:12px; color:#64748B;">Colombo, Sri Lanka</div>
                </div>
                <div class="footer-col">
                    <h4>Explore</h4>
                    <a href="#services">Our Services</a>
                    <a href="#how-it-works">How it Works</a>
                    <a href="#vendors">Top Vendors</a>
                    <a href="#contact">Get in Touch</a>
                </div>
                <div class="footer-col">
                    <h4>For Vendors</h4>
                    <a href="{{ route('register') }}">Register Business</a>
                    <a href="{{ route('login') }}">Vendor Dashboard</a>
                    <a href="#">Guidelines</a>
                    <a href="#">Terms & Conditions</a>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 MaaS. All rights reserved.</p>
                <div style="display:flex; gap:20px;">
                    <a href="#" style="color:#94A3B8; text-decoration:none;">Privacy Policy</a>
                    <a href="#" style="color:#94A3B8; text-decoration:none;">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // ── SCROLL DETECT HEADER STYLE ──
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // ── TAB SWITCHER LOGIC ──
        function switchTab(role) {
            const btnCust = document.getElementById('btnCustomerTab');
            const btnVend = document.getElementById('btnVendorTab');
            const gridCust = document.getElementById('customerGuide');
            const gridVend = document.getElementById('vendorGuide');

            if (role === 'customer') {
                btnCust.classList.add('active');
                btnVend.classList.remove('active');
                gridVend.style.display = 'none';
                gridCust.style.display = 'grid';
            } else {
                btnVend.classList.add('active');
                btnCust.classList.remove('active');
                gridCust.style.display = 'none';
                gridVend.style.display = 'grid';
            }
        }

        // ── CONTACT SUBMIT LOGIC ──
        function handleContactSubmit(e) {
            e.preventDefault();
            alert("Thank you for reaching out! Our team has received your message and will get back to you within 24 hours.");
            document.getElementById('contactForm').reset();
        }

        // ── INTERSECTION OBSERVER (FADE IN SCROLL ANIMATIONS) ──
        document.addEventListener('DOMContentLoaded', function() {
            const reveals = document.querySelectorAll('.reveal');

            const observerOptions = {
                root: null,
                threshold: 0.1, // Trigger when 10% of element is visible
                rootMargin: '0px 0px -50px 0px' // Offset slightly before reaching viewport
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('reveal-active');
                        // Stop observing once revealed
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            reveals.forEach(el => observer.observe(el));
        });
    </script>
</body>
</html>
