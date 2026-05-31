<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Restaurant Management')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(233, 69, 96, 0.18), transparent 26%),
                        linear-gradient(180deg, #f7f5ff 0%, #f2f4f8 35%, #ffffff 100%);
            color: #333;
        }
        .sidebar {
            width: 240px;
            background: #f8fafc;
            color: #111827;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 100;
            border-right: 1px solid #e2e8f0;
        }
        .sidebar-header { padding: 28px 24px 22px; }
        .sidebar-brand { display: flex; align-items: center; gap: 14px; }
        .site-logo { width: 44px; height: 44px; border-radius: 14px; background: #0f766e; padding: 8px; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; }
        .sidebar-header h2 { font-size: 18px; color: #0f766e; letter-spacing: 0.04em; margin: 0; }
        .sidebar-header small { font-size: 12px; color: #475569; }
        .sidebar-nav { flex: 1; padding: 20px 0; overflow-y: auto; }
        .sidebar-nav a {
            display: block;
            padding: 14px 24px;
            color: #475569;
            text-decoration: none;
            font-size: 15px;
            border-radius: 14px;
            margin: 0 16px 8px;
            transition: .25s ease;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: #dcf0ee;
            color: #0f766e;
            transform: translateX(2px);
        }
        .sidebar-nav .nav-label {
            padding: 12px 24px 8px;
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 18px;
        }
        .sidebar-footer {
            padding: 18px 24px;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
            color: #64748b;
        }
        .main-content { margin-left: 240px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar {
            background: #0f766e;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            box-shadow: 0 20px 50px rgba(15,23,42,.12);
        }
        .topbar h1 { font-size: 22px; color: #f8fafc; letter-spacing: -0.02em; margin:0; }
        .topbar-right { display: flex; align-items: center; gap: 18px; }
        .topbar-right span { font-size: 13px; color: rgba(255,255,255,.82); }
        .btn-logout {
            padding: 8px 18px;
            background: #fff;
            color: #0f766e;
            border: none;
            border-radius: 999px;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            box-shadow: 0 10px 25px rgba(15,23,42,.12);
        }
        .btn-logout:hover { background: #f8fafc; }
        .content { flex: 1; padding: 28px 36px; }
        .alert { padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; font-size: 14px; }
        .alert-success { background: #e9f7ef; color: #1f5d32; border: 1px solid #c7ebd2; }
        .alert-error { background: #ffe6e9; color: #8d1f2d; border: 1px solid #f5c2cc; }
        .card {
            background: rgba(255,255,255,0.98);
            border-radius: 24px;
            border: 1px solid rgba(206,212,218,.5);
            margin-bottom: 28px;
            box-shadow: 0 20px 50px rgba(15,23,42,.08);
        }
        .card-header {
            padding: 22px 24px;
            border-bottom: 1px solid rgba(226,232,240,.6);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-header h3 { font-size: 18px; color: #111827; }
        .card-body { padding: 24px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 14px 16px; text-align: left; border-bottom: 1px solid #f1f5f9; }
        th {
            background: #f8fafc;
            font-weight: 700;
            color: #374151;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
        tr:hover td { background: #f8fafc; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border-radius: 999px;
            font-size: 13px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all .25s ease;
            box-shadow: 0 10px 24px rgba(15,23,42,.07);
        }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary {
            background: linear-gradient(135deg, #ff7b96 0%, #e94560 100%);
            color: #fff;
        }
        .btn-secondary {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
            color: #fff;
        }
        .btn-success {
            background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
            color: #fff;
        }
        .btn-danger {
            background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
            color: #fff;
        }
        .btn-warning {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #111827;
        }
        .btn-sm { padding: 8px 14px; font-size: 12px; }
        .action-bar { margin-bottom: 22px; }
        .badge { display: inline-block; padding: 5px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .badge-primary { background: rgba(233,69,96,.12); color: #b91c1c; }
        .badge-secondary { background: rgba(107,114,128,.14); color: #374151; }
        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }
        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid rgba(148,163,184,.45);
            border-radius: 16px;
            font-size: 15px;
            background: #f8fafc;
            color: #0f172a;
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }
        .form-control:hover { transform: translateY(-1px); }
        .form-control:focus {
            border-color: #ff7b96;
            outline: none;
            box-shadow: 0 0 0 4px rgba(255,123,150,.12);
            background: #ffffff;
        }
        .form-control::placeholder { color: #94a3b8; }
        select.form-control { appearance: auto; }
        .form-row { display: flex; gap: 18px; }
        .form-row .form-group { flex: 1; }
        .inline-form { display: inline; }
        .hero-card {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 28px;
            align-items: center;
            background: linear-gradient(135deg, #ffffff 0%, #effaf9 100%);
            border-radius: 26px;
            border: 1px solid #d1fae5;
            padding: 34px;
            margin-bottom: 28px;
            box-shadow: 0 24px 70px rgba(15,23,42,.08);
        }
        .hero-card .hero-copy h2 {
            font-size: 34px;
            color: #0f172a;
            margin-bottom: 18px;
            line-height: 1.05;
        }
        .hero-card .hero-copy p {
            font-size: 16px;
            color: #475569;
            margin-bottom: 24px;
            max-width: 520px;
        }
        .hero-card .hero-copy .hero-tag {
            display: inline-flex;
            padding: 10px 16px;
            border-radius: 999px;
            background: #d1fae5;
            color: #0f766e;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 14px;
        }
        .hero-card .hero-image {
            border-radius: 24px;
            overflow: hidden;
            min-height: 320px;
            background: linear-gradient(135deg, #d1fae5 0%, #f0fdf4 100%);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .hero-card .hero-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .photo-card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 50px rgba(15,23,42,.06);
            overflow: hidden;
            margin-bottom: 28px;
        }
        .photo-card-inner {
            display: block;
            width: 100%;
            height: 420px;
            overflow: hidden;
        }
        .photo-card-inner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; margin-bottom: 28px; }
        .stat-card {
            background: #ffffff;
            border-radius: 22px;
            border: 1px solid #e2f0ea;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(15,23,42,.06);
            position: relative;
            overflow: hidden;
        }
        .stat-card .stat-value { font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 8px; }
        .stat-card .stat-label { font-size: 13px; color: #475569; text-transform: uppercase; letter-spacing: .08em; margin-bottom: 16px; }
        .stat-card .stat-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 999px;
            background: #0f766e;
            color: #fff;
            font-size: 13px;
            text-decoration: none;
        }
        .stat-card .stat-button:hover { background: #115e54; }
        .stat-card .stat-icon { position: absolute; right: 20px; top: 24px; font-size: 38px; color: rgba(15,118,110,.18); }
        .quick-actions { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; margin-bottom: 30px; }
        .quick-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 20px 45px rgba(15,23,42,.06);
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .quick-card a {
            padding: 14px 18px;
            border-radius: 18px;
            text-align: center;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 14px 32px rgba(15,23,42,.08);
        }
        .quick-card a.primary { background: #0f766e; }
        .quick-card a.secondary { background: #059669; }
        .quick-card a.warning { background: #f59e0b; }
        .quick-card a.info { background: #06b6d4; }
        .hero-card .hero-copy h2 {
            font-size: 32px;
            color: #111827;
            margin-bottom: 18px;
            line-height: 1.1;
        }
        .hero-card .hero-copy p {
            font-size: 16px;
            color: #475569;
            margin-bottom: 22px;
            max-width: 520px;
        }
        .hero-card .hero-copy .hero-tag {
            display: inline-flex;
            padding: 10px 16px;
            border-radius: 999px;
            background: rgba(255,123,150,.12);
            color: #be123c;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
        }
        .hero-card .hero-image {
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(15,23,42,.12);
            min-height: 320px;
        }
        .hero-card .hero-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 22px; margin-bottom: 30px; }
        .stat-card {
            background: linear-gradient(180deg, rgba(255,255,255,.95) 0%, rgba(248,250,252,.95) 100%);
            border-radius: 22px;
            border: 1px solid rgba(226,232,240,.9);
            padding: 24px;
            box-shadow: 0 20px 50px rgba(15,23,42,.05);
        }
        .stat-card .stat-value { font-size: 32px; font-weight: 800; color: #111827; }
        .stat-card .stat-label { font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: .1em; margin-top: 6px; }
        .stat-card .stat-icon { float: right; font-size: 34px; opacity: .22; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .mt-20 { margin-top: 20px; }
        .mb-20 { margin-bottom: 20px; }
        .pagination { display: flex; justify-content: center; gap: 6px; margin-top: 22px; }
        .pagination a, .pagination span {
            padding: 8px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 13px;
            text-decoration: none;
            color: #334155;
            background: #fff;
        }
        .pagination a:hover { background: #eef2ff; }
        .pagination .active { background: #ffe4e6; color: #b91c1c; border-color: #fecdd3; }
        input[type="number"] { width: 90px; }
        .item-row {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 14px;
            padding: 14px;
            background: #f8fafc;
            border-radius: 18px;
            border: 1px solid rgba(148,163,184,.25);
        }
        .item-row select { flex: 1; }
        .item-row .qty { width: 90px; }
        .remove-btn {
            background: #fca5a5;
            color: #7f1d1d;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            padding: 8px 12px;
            font-size: 12px;
        }
        .remove-btn:hover { background: #f87171; }
        .add-item-btn {
            margin-top: 10px;
            border-radius: 999px;
            padding: 12px 18px;
            background: #e2e8f0;
            color: #334155;
        }
        
        /* Orders Section Styles */
        .orders-section {
            margin: 28px 0;
        }
        .orders-section h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
            color: #333;
        }
        .orders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
        }
        .order-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .order-id {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
        }
        .order-status {
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .order-details p {
            margin: 4px 0;
            color: #475569;
            font-size: 14px;
        }
        .order-details strong {
            color: #334155;
        }
        /* Status Colors */
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status-preparing {
            background: #ffedd5;
            color: #9a3412;
        }
        .status-ready {
            background: #dcfce7;
            color: #166534;
        }
        .status-completed {
            background: #dbeafe;
            color: #1e40af;
        }
        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <div class="site-logo">R</div>
                <div>
                    <h2>Restaurant MS</h2>
                    <small>Management Dashboard</small>
                </div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">Navigation</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"><i class="fas fa-user"></i> My Profile</a>
            <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Customers</a>
            <a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*') ? 'active' : '' }}"><i class="fas fa-utensils"></i> Menu Items</a>
            <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="{{ route('reports.daily-revenue') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="fas fa-chart-bar"></i> Daily Report</a>
        </nav>
        <div class="sidebar-footer">
            <a href="{{ route('profile.edit') }}" style="color:#0f766e;text-decoration:none;font-size:13px;display:block;margin-bottom:6px;">Profile Settings</a>
            {{ auth()->user()->name }}
        </div>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <h1>@yield('page-title', 'Restaurant Dashboard')</h1>
            <div class="topbar-right">
                <span>{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </header>

        <main class="content">
            @if (session('alert'))
                <div class="alert alert-{{ session('alert')['type'] === 'error' ? 'error' : session('alert')['type'] }}">
                    {{ session('alert')['message'] }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0;padding-left:20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer style="padding:18px 32px;border-top:1px solid #e2e8f0;font-size:13px;color:#64748b;text-align:center;">
            &copy; {{ date('Y') }} Restaurant Management System &mdash; Built for modern restaurant operations.
        </footer>
    </div>
</body>
</html>
