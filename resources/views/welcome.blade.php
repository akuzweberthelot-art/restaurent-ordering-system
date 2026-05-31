<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Restaurant') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                :root { color-scheme: light; }
                * { box-sizing: border-box; }
                body { margin: 0; font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; background: #FDFDFC; color: #1b1b18; }
                img { max-width: 100%; display: block; }
                a { color: inherit; text-decoration: none; }
                .page-container { min-height: 100vh; display: flex; flex-direction: column; background: radial-gradient(circle at top right, rgba(245,48,3,.14), transparent 30%), linear-gradient(180deg, #ffffff 0%, #fbf7f4 100%); }
                .topbar { width: min(1200px, calc(100% - 32px)); margin: 0 auto; padding: 24px 0; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
                .brand { display: flex; align-items: center; gap: 14px; }
                .brand-logo { width: 52px; height: 52px; }
                .brand-title { display: flex; flex-direction: column; line-height: 1.1; }
                .brand-title strong { font-size: 1rem; color: #F53003; letter-spacing: 0.24em; text-transform: uppercase; }
                .brand-title span { font-size: 1.05rem; font-weight: 700; }
                .nav-actions { display: flex; flex-wrap: wrap; gap: 12px; justify-content: flex-end; }
                .button, .button-alt { display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; padding: 14px 26px; font-weight: 700; transition: transform 0.2s ease, box-shadow 0.2s ease; }
                .button { background: #F53003; color: #fff; box-shadow: 0 18px 40px rgba(245,48,3,0.17); }
                .button:hover { transform: translateY(-1px); }
                .button-alt { background: rgba(255,255,255,0.9); border: 1px solid rgba(27,27,24,0.12); color: #1b1b18; }
                .page-content { width: min(1200px, calc(100% - 32px)); margin: 0 auto; padding-bottom: 48px; display: grid; grid-template-columns: 1fr; gap: 32px; }
                .hero { display: grid; grid-template-columns: 1fr; align-items: center; gap: 32px; padding-top: 24px; }
                .hero-copy { max-width: 680px; }
                .eyebrow { margin: 0 0 18px; color: #F53003; font-size: 0.82rem; font-weight: 800; letter-spacing: 0.24em; text-transform: uppercase; }
                .hero-title { margin: 0; font-size: clamp(2.8rem, 4vw, 4.6rem); line-height: 0.95; letter-spacing: -0.04em; max-width: 12ch; }
                .hero-text { margin: 24px 0 0; color: #57524f; font-size: 1.05rem; line-height: 1.85; max-width: 42rem; }
                .hero-links { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 32px; }
                .feature-row { display: grid; gap: 16px; margin-top: 30px; }
                .feature-card { padding: 26px; background: rgba(255,255,255,0.9); border: 1px solid rgba(27,27,24,0.08); border-radius: 24px; box-shadow: 0 20px 60px rgba(27,27,24,0.08); }
                .feature-card strong { display: block; margin-bottom: 10px; font-size: 1rem; }
                .feature-card p { margin: 0; color: #5f5b57; line-height: 1.8; }
                .image-frame { width: 100%; padding: 22px; background: #fff; border: 1px solid rgba(27,27,24,0.08); border-radius: 32px; box-shadow: 0 30px 80px rgba(27,27,24,0.08); }
                .hero-image { width: 100%; height: auto; display: block; border-radius: 24px; }
                .stats { display: grid; grid-template-columns: repeat(1, minmax(0,1fr)); gap: 16px; margin-top: 24px; }
                .stat-card { background: rgba(255,255,255,0.95); border-radius: 22px; padding: 22px; border: 1px solid rgba(27,27,24,0.08); box-shadow: 0 20px 48px rgba(27,27,24,0.08); }
                .stat-card strong { display: block; font-size: 1.75rem; margin-bottom: 6px; }
                .stat-card span { color: #6a6763; font-size: 0.98rem; line-height: 1.7; }
                .footer { width: min(1200px, calc(100% - 32px)); margin: 0 auto; padding-top: 16px; color: #6d6b68; font-size: 0.95rem; text-align: center; }
                @media (min-width: 768px) { .hero { grid-template-columns: 1.05fr 0.95fr; } .feature-row { grid-template-columns: repeat(2, minmax(0, 1fr)); } .stats { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
                @media (min-width: 1024px) { .topbar { padding: 32px 0; } }
            </style>
        @endif
    </head>
    <body class="page-container">
        <div class="topbar">
            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('images/restaurant-logo.svg') }}" alt="{{ config('app.name', 'Restaurant') }}" class="brand-logo" />
                <div class="brand-title">
                    <strong>{{ config('app.name', 'Restaurant') }}</strong>
                    <span>Modern restaurant experience</span>
                </div>
            </a>
            <div class="nav-actions">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="button">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="button">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="button-alt">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>

        <main class="page-content">
            <section class="hero">
                <div class="hero-copy">
                    <p class="eyebrow">Restaurant management</p>
                    <h1 class="hero-title">Serve more guests with a beautiful restaurant dashboard and fast order billing.</h1>
                    <p class="hero-text">
                        Create menus, manage customers, build orders, and track daily sales from one easy interface. Perfect for restaurants, cafes, and food services that want a polished and welcoming online command center.
                    </p>
                    <div class="hero-links">
                        <a href="{{ route('login') }}" class="button">Start free</a>
                        <a href="#features" class="button-alt">View features</a>
                    </div>

                    <div class="feature-row" id="features">
                        <article class="feature-card">
                            <strong>Menu & pricing</strong>
                            <p>Easily add items, set prices, and highlight popular dishes for every shift.</p>
                        </article>
                        <article class="feature-card">
                            <strong>Order billing</strong>
                            <p>Process orders quickly, calculate totals automatically, and close bills with confidence.</p>
                        </article>
                        <article class="feature-card">
                            <strong>Customer insights</strong>
                            <p>Keep guest details and purchase history on hand for faster service and repeat business.</p>
                        </article>
                        <article class="feature-card">
                            <strong>Revenue reports</strong>
                            <p>See weekly sales, order counts, and top menu items in one clean view.</p>
                        </article>
                    </div>

                    <div class="stats">
                        <div class="stat-card">
                            <strong>Fast setup</strong>
                            <span>Get the restaurant dashboard running in minutes.</span>
                        </div>
                        <div class="stat-card">
                            <strong>Mobile friendly</strong>
                            <span>Use the system on tablets, phones, and desktop screens.</span>
                        </div>
                        <div class="stat-card">
                            <strong>Built for teams</strong>
                            <span>Keep menus, orders, and customers synced across staff.</span>
                        </div>
                    </div>
                </div>

                <aside class="image-frame">
                    <img src="{{ asset('images/restaurant-hero.svg') }}" alt="Restaurant illustration" class="hero-image" />
                </aside>
            </section>
        </main>

        <footer class="footer">
            <p>Powered by {{ config('app.name', 'Restaurant') }} — simple restaurant management designed to attract guests and streamline service.</p>
        </footer>
    </body>
</html>
