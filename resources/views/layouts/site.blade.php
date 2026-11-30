<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07696b">
    <meta name="description" content="@yield('description', 'Portal resmi Dinas Kesehatan Kabupaten Ende, Nusa Tenggara Timur. Informasi layanan publik, puskesmas, program, dan kesehatan masyarakat.')">
    <title>@yield('title') | Dinas Kesehatan Kabupaten Ende</title>
    @viteReactRefresh
    @vite('resources/js/app.jsx')
    <style>
        :root {
            color-scheme: light;
            --ink: #173238;
            --muted: #647a80;
            --teal: #08777a;
            --dark: #075e62;
            --mint: #e8f7f8;
            --line: #dcebed;
            --orange: #a53d2b;
            --shadow: 0 16px 42px rgba(13, 69, 76, .08);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; background: #fff; color: var(--ink); font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; font-size: 15px; line-height: 1.65; }
        a { color: inherit; text-decoration: none; }
        img { display: block; max-width: 100%; }
        button, a { -webkit-tap-highlight-color: transparent; }
        :focus-visible { outline: 3px solid #e9a08c; outline-offset: 3px; }
        .container { width: min(1160px, calc(100% - 48px)); margin-inline: auto; }
        .topbar { background: var(--dark); color: #e8ffff; font-size: 10px; }
        .topbar-inner { min-height: 30px; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .topbar-right { display: flex; gap: 18px; align-items: center; }
        .site-header { position: sticky; z-index: 20; top: 0; background: rgba(255,255,255,.97); border-bottom: 1px solid var(--line); backdrop-filter: blur(12px); }
        .header-inner { min-height: 75px; display: flex; align-items: center; justify-content: space-between; gap: 18px; }
        .brand { display: inline-flex; align-items: center; gap: 10px; flex: 0 0 auto; }
        .brand-mark { width: 43px; height: 43px; object-fit: contain; border-radius: 50%; background: #f0faf5; }
        .brand-copy { line-height: 1.25; }
        .brand-copy strong { display: block; font-size: 13px; letter-spacing: -.3px; }
        .brand-copy span { display: block; margin-top: 3px; color: var(--muted); font-size: 9px; letter-spacing: .07em; text-transform: uppercase; }
        .main-nav { display: flex; align-items: center; justify-content: center; gap: clamp(10px, 1.4vw, 20px); }
        .main-nav a { color: #40565b; font-size: 10px; font-weight: 700; white-space: nowrap; }
        .main-nav a:hover, .main-nav a.active { color: var(--teal); }
        .button { display: inline-flex; min-height: 41px; align-items: center; justify-content: center; gap: 8px; padding: 0 16px; border: 1px solid transparent; border-radius: 9px; font: inherit; font-size: 11px; font-weight: 750; cursor: pointer; transition: transform .2s ease, background .2s ease; }
        .button:hover { transform: translateY(-2px); }
        .button-primary { background: var(--teal); color: #fff; }
        .button-warm { background: var(--orange); color: #fff; }
        .button-outline { border-color: #b6dadd; background: #fff; color: var(--dark); }
        .hero { overflow: hidden; padding: 52px 0; background: linear-gradient(120deg, #f1fbfc, #e1f5f7); }
        .hero-grid { display: grid; grid-template-columns: 1fr .9fr; gap: 42px; align-items: center; }
        .eyebrow { color: var(--teal); font-size: 9px; font-weight: 850; letter-spacing: .12em; text-transform: uppercase; }
        h1, h2, h3, p { overflow-wrap: anywhere; }
        .hero h1 { margin: 9px 0 12px; font-size: clamp(31px, 4vw, 47px); line-height: 1.1; letter-spacing: -.05em; }
        .hero p, .lead { max-width: 700px; color: #587177; font-size: 13px; }
        .hero-actions, .button-row { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
        .hero-photo { position: relative; min-height: 300px; overflow: hidden; border-radius: 18px; background: linear-gradient(0deg, rgba(7,94,98,.45), transparent 55%), url("{{ route('images.show', ['image' => 'healthcare-team.jpg']) }}") center / cover, #b9dfe0; box-shadow: var(--shadow); }
        .photo-caption { position: absolute; right: 12px; bottom: 12px; left: 12px; padding: 13px 15px; border-radius: 11px; background: rgba(255,255,255,.94); font-size: 11px; }
        .section { padding: 54px 0; }
        .section-tint { background: #f0fafb; }
        .section-heading { display: flex; justify-content: space-between; align-items: end; gap: 20px; margin-bottom: 23px; }
        .section-heading h2 { margin: 5px 0 0; font-size: clamp(22px, 3vw, 30px); line-height: 1.2; letter-spacing: -.04em; }
        .section-heading p { max-width: 450px; margin: 0; color: var(--muted); font-size: 11px; }
        .breadcrumb { padding: 13px 0 0; color: var(--muted); font-size: 10px; }
        .breadcrumb a { color: var(--teal); }
        .page-hero { padding: 25px 0 38px; background: linear-gradient(120deg, #eaf8fa, #f5fcfc); }
        .page-hero h1 { max-width: 820px; margin: 11px 0 9px; font-size: clamp(29px, 4vw, 43px); line-height: 1.12; letter-spacing: -.045em; }
        .page-hero p { max-width: 730px; margin: 0; color: #587177; font-size: 12px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 22px; }
        .stat-card, .card, .panel { padding: 19px; border: 1px solid var(--line); border-radius: 13px; background: #fff; box-shadow: 0 7px 22px rgba(13,69,76,.035); }
        .stat-card span { color: var(--muted); font-size: 9px; }
        .stat-card strong { display: block; margin-top: 4px; color: var(--dark); font-size: 24px; line-height: 1.25; }
        .card-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        .card h3 { margin: 5px 0 7px; font-size: 14px; line-height: 1.4; }
        .card p, .panel p { color: var(--muted); font-size: 11px; }
        .card p:last-child, .panel p:last-child { margin-bottom: 0; }
        .tag { display: inline-flex; padding: 4px 8px; border-radius: 30px; background: #e7f6f7; color: var(--dark); font-size: 9px; font-weight: 800; }
        .icon-box { width: 39px; height: 39px; display: grid; place-items: center; border-radius: 11px; background: var(--mint); color: var(--dark); font-size: 17px; }
        .split { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; align-items: stretch; }
        .contact-list, .link-list { display: grid; gap: 9px; padding: 0; list-style: none; }
        .contact-list li, .link-list li { padding: 11px 13px; border: 1px solid var(--line); border-radius: 9px; background: #fff; font-size: 11px; }
        .contact-list strong { display: block; font-size: 10px; }
        .map-panel { position: relative; min-height: 230px; overflow: hidden; border-radius: 13px; background-color: #dff1ed; background-image: linear-gradient(30deg, transparent 47%, rgba(255,255,255,.85) 48%, rgba(255,255,255,.85) 51%, transparent 52%), linear-gradient(120deg, transparent 45%, rgba(255,255,255,.8) 46%, rgba(255,255,255,.8) 49%, transparent 50%); background-size: 72px 72px, 90px 90px; }
        .map-panel iframe { display: block; width: 100%; height: 230px; border: 0; }
        .map-label { position: absolute; right: 10px; bottom: 10px; left: 10px; padding: 9px; border-radius: 8px; background: #fff; color: var(--muted); font-size: 9px; }
        .facility-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 13px; }
        .facility-card { padding: 17px; border: 1px solid var(--line); border-top: 3px solid var(--teal); border-radius: 12px; background: #fff; }
        .facility-card h3 { margin: 9px 0 4px; font-size: 13px; }
        .facility-card p { margin: 4px 0; color: var(--muted); font-size: 10px; }
        .facility-tags { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 10px; }
        .facility-tags span { padding: 3px 6px; border-radius: 5px; background: var(--mint); color: var(--dark); font-size: 8px; }
        .filter-panel { display: flex; flex-wrap: wrap; gap: 11px; margin: 20px 0; padding: 15px; border: 1px solid var(--line); border-radius: 12px; background: #fff; }
        .filter-panel label { display: grid; flex: 1 1 190px; gap: 5px; color: var(--muted); font-size: 9px; }
        .filter-panel input, .filter-panel select, .form-control { min-height: 40px; padding: 9px 11px; border: 1px solid #d5e5e7; border-radius: 8px; background: #f8fcfc; color: var(--ink); font: inherit; font-size: 11px; }
        .table-wrap { overflow-x: auto; border: 1px solid var(--line); border-radius: 12px; background: #fff; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 12px 14px; border-bottom: 1px solid #edf3f4; font-size: 10px; }
        th { background: #e7f5f7; color: var(--dark); font-size: 9px; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        .profile-card { display: grid; grid-template-columns: 140px 1fr; gap: 20px; align-items: center; padding: 21px; border-radius: 14px; background: linear-gradient(120deg, #e5f5f6, #f4fbfb); }
        .profile-initials { display: grid; width: 130px; height: 150px; place-items: center; border: 1px solid #c9e7e8; border-radius: 12px; background: linear-gradient(145deg, #fff, #d6edef); color: var(--teal); font-size: 41px; font-weight: 800; }
        .profile-photo { width: 130px; height: 150px; border: 1px solid #c9e7e8; border-radius: 12px; object-fit: cover; object-position: center 24%; }
        .profile-card h2 { margin: 5px 0; font-size: 21px; }
        .timeline { display: grid; gap: 12px; }
        .timeline-item { display: grid; grid-template-columns: 45px 1fr; gap: 12px; padding: 15px; border: 1px solid var(--line); border-radius: 11px; background: #fff; }
        .timeline-number { display: grid; width: 36px; height: 36px; place-items: center; border-radius: 10px; background: var(--teal); color: #fff; font-size: 12px; font-weight: 800; }
        .timeline-item h3 { margin: 0 0 3px; font-size: 12px; }
        .timeline-item p { margin: 0; color: var(--muted); font-size: 10px; }
        .notice { padding: 14px 16px; border-left: 4px solid #e4a36f; border-radius: 9px; background: #fff7ee; color: #6b5140; font-size: 10px; }
        .motion-reveal { opacity: 0; transform: translateY(18px); transition: opacity .65s ease, transform .65s cubic-bezier(.2,.7,.2,1); }
        .motion-reveal.is-visible { opacity: 1; transform: none; }
        .site-footer { padding: 37px 0 18px; border-top: 3px solid #c6e9e9; background: #fbfefe; }
        .footer-grid { display: grid; grid-template-columns: 1.25fr 1fr 1fr 1fr; gap: 25px; }
        .footer-grid h3 { margin: 0 0 10px; font-size: 11px; }
        .footer-grid p, .footer-grid a { color: var(--muted); font-size: 9px; }
        .footer-links { display: grid; gap: 6px; }
        .copyright { display: flex; justify-content: space-between; gap: 14px; margin-top: 22px; padding-top: 14px; border-top: 1px solid var(--line); color: var(--muted); font-size: 8px; }
        @media (max-width: 1000px) {
            .header-inner { flex-wrap: wrap; gap: 10px; padding: 10px 0; }
            .main-nav { order: 3; width: 100%; justify-content: flex-start; overflow-x: auto; padding: 2px 0 6px; scrollbar-width: none; }
            .main-nav::-webkit-scrollbar { display: none; }
            .card-grid, .facility-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 650px) {
            .container { width: min(100% - 32px, 540px); }
            .topbar-inner { font-size: 8px; }
            .topbar-right { gap: 8px; }
            .topbar-right span:first-child { display: none; }
            .header-inner { min-height: 62px; }
            .brand-mark { width: 38px; height: 38px; }
            .header-cta { min-height: 36px; padding: 0 10px; font-size: 9px; }
            .main-nav { gap: 15px; }
            .main-nav a { font-size: 10px; }
            .hero { padding: 36px 0; }
            .hero-grid, .split { grid-template-columns: 1fr; gap: 20px; }
            .hero-photo { min-height: 240px; }
            .section { padding: 39px 0; }
            .section-heading { align-items: flex-start; flex-direction: column; gap: 7px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .card-grid, .facility-grid { grid-template-columns: 1fr; }
            .profile-card { grid-template-columns: 1fr; }
            .profile-initials { width: 100%; height: 115px; }
            .profile-photo { width: 100%; height: 230px; }
            .footer-grid { grid-template-columns: repeat(2, 1fr); gap: 20px 13px; }
            .copyright { flex-direction: column; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .motion-reveal { opacity: 1; transform: none; transition: none; }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="container topbar-inner">
            <span>PEMERINTAH KABUPATEN ENDE <b aria-hidden="true">|</b> DINAS KESEHATAN</span>
            <div class="topbar-right"><span>#MelayaniDenganHati · Ende Sehat Untuk Semua</span><span>NTT <b aria-hidden="true">/</b> ID</span></div>
        </div>
    </div>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Dinas Kesehatan Kabupaten Ende, Beranda">
                <img class="brand-mark" src="{{ route('images.show', ['image' => 'dinkes-ende.webp']) }}" alt="">
                <span class="brand-copy"><strong>Dinas Kesehatan</strong><span>Kabupaten Ende · NTT</span></span>
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                <a class="{{ request()->routeIs('profil') ? 'active' : '' }}" href="{{ route('profil') }}">Profil</a>
                <a class="{{ request()->routeIs('faskes') ? 'active' : '' }}" href="{{ route('faskes') }}">Layanan &amp; Faskes</a>
                <a class="{{ request()->routeIs('sip-sik') ? 'active' : '' }}" href="{{ route('sip-sik') }}">SIP/SIK</a>
                <a class="{{ request()->routeIs('program') ? 'active' : '' }}" href="{{ route('program') }}">Program</a>
                <a class="{{ request()->routeIs('news') ? 'active' : '' }}" href="{{ route('news') }}">Berita</a>
                <a class="{{ request()->routeIs('documents') ? 'active' : '' }}" href="{{ route('documents') }}">Dokumen</a>
                <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a>
            </nav>
            <a class="button button-warm header-cta" href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer">↗ Pengaduan Warga</a>
        </div>
    </header>
    <main>
        <div class="container breadcrumb"><a href="{{ route('home') }}">Beranda</a> <span aria-hidden="true">›</span> @yield('breadcrumb')</div>
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a class="brand" href="{{ route('home') }}">
                        <img class="brand-mark" src="{{ route('images.show', ['image' => 'dinkes-ende.webp']) }}" alt="">
                        <span class="brand-copy"><strong>Dinkes Ende</strong><span>Kabupaten Ende · NTT</span></span>
                    </a>
                    <p>Dinas Kesehatan Kabupaten Ende · #MelayaniDenganHati · Ende Sehat Untuk Semua</p>
                </div>
                <div>
                    <h3>Alamat &amp; Kontak</h3>
                    <p>Jl. Melati, Kel. Mautapaga, Kec. Ende Timur, Kabupaten Ende, NTT 86316</p>
                    <p>Telepon (0381) 22239 · Fax (0381) 22231<br><a href="mailto:admin@dinkesende.com">admin@dinkesende.com</a></p>
                </div>
                <div>
                    <h3>Layanan Publik</h3>
                    <div class="footer-links">
                        <a href="{{ route('faskes') }}">Direktori Puskesmas</a>
                        <a href="{{ route('referrals') }}">Informasi Rujukan Pasien</a>
                        <a href="{{ route('sip-sik') }}">Pelayanan SIP/SIK</a>
                        <a href="{{ route('program') }}">Program Kesehatan</a>
                        <a href="{{ route('documents') }}">Unduh Dokumen</a>
                    </div>
                </div>
                <div>
                    <h3>Ikuti &amp; Hubungi</h3>
                    <div class="footer-links">
                        <a href="https://www.instagram.com/dinkes_ende/" target="_blank" rel="noopener noreferrer">Instagram @dinkes_ende ↗</a>
                        <a href="https://www.facebook.com/p/Dinkes-Ende-100085216334066/" target="_blank" rel="noopener noreferrer">Facebook Dinkes Ende ↗</a>
                        <a href="https://dinkesende.com/" target="_blank" rel="noopener noreferrer">dinkesende.com ↗</a>
                        <a href="{{ route('contact') }}">Jam layanan &amp; lokasi</a>
                        <a href="{{ route('admin.login') }}">Masuk Admin / Staf</a>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <span>© {{ date('Y') }} Dinas Kesehatan Kabupaten Ende, Nusa Tenggara Timur.</span>
                <span>Kebijakan Privasi · Aksesibilitas · Informasi Kontak</span>
            </div>
        </div>
    </footer>
    <div id="motion-enhancements" aria-hidden="true"></div>
    @stack('scripts')
</body>
</html>
