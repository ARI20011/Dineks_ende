<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#075e62">
    <title>@yield('title', 'Admin') · Dinas Kesehatan Kabupaten Ende</title>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    <style>
        :root { color-scheme: light; --admin-ink: #173238; --admin-muted: #647a80; --admin-teal: #08777a; --admin-dark: #075e62; --admin-line: #dcebed; --admin-surface: #f3f9f9; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--admin-surface); color: var(--admin-ink); font-family: var(--font-sans); font-size: 14px; line-height: 1.6; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        .admin-topbar { display: flex; min-height: 68px; align-items: center; justify-content: space-between; gap: 20px; padding: 12px clamp(18px, 4vw, 56px); border-bottom: 1px solid var(--admin-line); background: #fff; }
        .admin-brand { display: flex; align-items: center; gap: 12px; font-weight: 750; }
        .admin-brand img { width: 42px; height: 42px; object-fit: contain; }
        .admin-brand small { display: block; color: var(--admin-muted); font-size: 10px; font-weight: 500; }
        .admin-top-actions { display: flex; align-items: center; gap: 15px; color: var(--admin-muted); font-size: 12px; }
        .admin-shell { display: grid; min-height: calc(100vh - 68px); grid-template-columns: 248px minmax(0, 1fr); }
        .admin-sidebar { padding: 24px 16px; border-right: 1px solid var(--admin-line); background: #fff; }
        .admin-sidebar-label { margin: 0 10px 12px; color: var(--admin-muted); font-size: 10px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
        .admin-nav { display: grid; gap: 4px; }
        .admin-nav a { padding: 10px 12px; border-radius: 9px; color: #466066; font-size: 12px; font-weight: 650; }
        .admin-nav a:hover, .admin-nav a.active { background: #e7f6f7; color: var(--admin-dark); }
        .admin-main { min-width: 0; padding: clamp(20px, 4vw, 46px); }
        .admin-content { width: min(1120px, 100%); margin: 0 auto; }
        .admin-heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 18px; margin-bottom: 24px; }
        .admin-heading h1 { margin: 0; font-size: clamp(24px, 3vw, 34px); letter-spacing: -.04em; }
        .admin-heading p { margin: 5px 0 0; color: var(--admin-muted); font-size: 12px; }
        .admin-button { display: inline-flex; min-height: 39px; align-items: center; justify-content: center; gap: 7px; padding: 8px 14px; border: 1px solid #c8dfe0; border-radius: 8px; background: #fff; color: var(--admin-dark); font-size: 11px; font-weight: 750; cursor: pointer; }
        .admin-button:hover { border-color: var(--admin-teal); }
        .admin-button-primary { border-color: var(--admin-teal); background: var(--admin-teal); color: #fff; }
        .admin-button-danger { border-color: #efcaca; color: #a53d2b; }
        .admin-panel, .admin-card { padding: 20px; border: 1px solid var(--admin-line); border-radius: 13px; background: #fff; box-shadow: 0 8px 24px rgba(13,69,76,.035); }
        .admin-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; }
        .admin-stat-label { color: var(--admin-muted); font-size: 11px; }
        .admin-stat-value { display: block; margin-top: 6px; color: var(--admin-dark); font-size: 30px; font-weight: 800; line-height: 1; }
        .admin-module-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 13px; margin-top: 22px; }
        .admin-module-card { padding: 17px; border: 1px solid var(--admin-line); border-radius: 12px; background: #fff; transition: transform .18s ease, box-shadow .18s ease; }
        .admin-module-card:hover { transform: translateY(-2px); box-shadow: 0 12px 26px rgba(13,69,76,.08); }
        .admin-module-card strong { display: block; color: var(--admin-dark); font-size: 13px; }
        .admin-module-card span { display: block; margin-top: 4px; color: var(--admin-muted); font-size: 10px; }
        .admin-alert { margin-bottom: 18px; padding: 11px 14px; border: 1px solid #bbdfd2; border-radius: 9px; background: #edfaf3; color: #245c48; font-size: 12px; }
        .admin-alert-error { border-color: #f0caca; background: #fff4f1; color: #8d342b; }
        .admin-form { display: grid; gap: 16px; }
        .admin-field { display: grid; gap: 6px; }
        .admin-field label { color: #40565b; font-size: 11px; font-weight: 750; }
        .admin-input { width: 100%; min-height: 41px; padding: 9px 11px; border: 1px solid #d5e5e7; border-radius: 8px; background: #fbfefe; color: var(--admin-ink); }
        textarea.admin-input { min-height: 130px; resize: vertical; }
        .admin-input:focus { border-color: var(--admin-teal); outline: 3px solid #08777a20; }
        .admin-error { color: #a53d2b; font-size: 10px; }
        .admin-table-wrap { overflow-x: auto; border: 1px solid var(--admin-line); border-radius: 12px; background: #fff; }
        .admin-table { width: 100%; border-collapse: collapse; text-align: left; }
        .admin-table th, .admin-table td { padding: 11px 13px; border-bottom: 1px solid #edf3f4; font-size: 11px; vertical-align: middle; }
        .admin-table th { background: #e9f6f7; color: var(--admin-dark); font-size: 9px; text-transform: uppercase; white-space: nowrap; }
        .admin-table tr:last-child td { border-bottom: 0; }
        .admin-actions { display: flex; align-items: center; gap: 7px; }
        .admin-inline { display: inline; }
        .admin-search { display: flex; gap: 9px; margin-bottom: 15px; }
        .admin-search .admin-input { max-width: 380px; }
        .admin-login-wrap { display: grid; min-height: calc(100vh - 68px); place-items: center; padding: 28px 16px; }
        .admin-login-card { width: min(440px, 100%); padding: 30px; border: 1px solid var(--admin-line); border-radius: 16px; background: #fff; box-shadow: 0 20px 50px rgba(13,69,76,.08); }
        .admin-login-card h1 { margin: 0; font-size: 25px; letter-spacing: -.04em; }
        .admin-login-card > p { margin: 6px 0 22px; color: var(--admin-muted); font-size: 12px; }
        .admin-pagination { padding: 16px; }
        :focus-visible { outline: 3px solid #e9a08c; outline-offset: 3px; }
        @media (max-width: 760px) {
            .admin-shell { grid-template-columns: 1fr; }
            .admin-sidebar { padding: 11px 13px; border-right: 0; border-bottom: 1px solid var(--admin-line); }
            .admin-sidebar-label { display: none; }
            .admin-nav { display: flex; gap: 5px; overflow-x: auto; }
            .admin-nav a { flex: 0 0 auto; }
            .admin-main { padding: 20px 14px 32px; }
            .admin-heading { align-items: stretch; flex-direction: column; }
            .admin-topbar { align-items: flex-start; }
            .admin-top-actions { flex-direction: column; align-items: flex-end; gap: 4px; }
            .admin-login-card { padding: 23px; }
        }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
    </style>
</head>
<body>
    <header class="admin-topbar">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ route('images.show', ['image' => 'dinkes-ende.webp']) }}" alt="">
            <span>Dinkes Ende<small>Panel Administrasi</small></span>
        </a>
        <div class="admin-top-actions">
            @auth
                <span>{{ auth()->user()->nama }} · {{ str_replace('_', ' ', auth()->user()->role) }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="admin-button" type="submit">Keluar</button>
                </form>
            @endauth
            <a href="{{ route('home') }}">Lihat situs ↗</a>
        </div>
    </header>
    @auth
        <div class="admin-shell">
            <aside class="admin-sidebar">
                <p class="admin-sidebar-label">Administrasi</p>
                <nav class="admin-nav" aria-label="Navigasi admin">
                    <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Ringkasan</a>
                    @can('manage-admin')
                        @foreach (config('admin.resources') as $resourceKey => $resourceDefinition)
                            <a class="{{ request()->route('resource') === $resourceKey ? 'active' : '' }}" href="{{ route('admin.resources.index', ['resource' => $resourceKey]) }}">{{ $resourceDefinition['title'] }}</a>
                        @endforeach
                    @endcan
                </nav>
            </aside>
            <main class="admin-main">
                <div class="admin-content">
                    @if (session('status'))
                        <div class="admin-alert" role="status">{{ session('status') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="admin-alert admin-alert-error" role="alert">{{ $errors->first() }}</div>
                    @endif
                    @yield('content')
                </div>
            </main>
        </div>
    @else
        <main class="admin-login-wrap">
            @if ($errors->any())
                <div class="admin-alert admin-alert-error" role="alert">{{ $errors->first() }}</div>
            @endif
            @yield('content')
        </main>
    @endauth
</body>
</html>
