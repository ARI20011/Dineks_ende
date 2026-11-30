<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07696b">
    <meta name="description" content="Portal resmi Dinas Kesehatan Kabupaten Ende. Informasi layanan kesehatan, direktori puskesmas, program, dan pengaduan masyarakat.">
    <title>Dinas Kesehatan Kabupaten Ende | Sehat Bersama</title>
    @viteReactRefresh
    @vite('resources/js/app.jsx')
    <style>
        :root {
            color-scheme: light;
            --ink: #172f35;
            --muted: #647a80;
            --teal: #08777a;
            --teal-dark: #075e62;
            --teal-light: #dff4f5;
            --sky: #effbfc;
            --line: #dcebed;
            --orange: #a53d2b;
            --white: #fff;
            --shadow: 0 16px 44px rgba(13, 69, 76, .09);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        section[id], article[id] { scroll-margin-top: 110px; }
        body {
            margin: 0;
            background: #fff;
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-size: 15px;
            line-height: 1.6;
        }
        a { color: inherit; text-decoration: none; }
        button, a { -webkit-tap-highlight-color: transparent; }
        img { display: block; max-width: 100%; }
        .container { width: min(1160px, calc(100% - 48px)); margin-inline: auto; }
        .topbar { background: #075e62; color: #e8ffff; font-size: 11px; }
        .topbar-inner { min-height: 32px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .topbar-right { display: flex; gap: 22px; align-items: center; }
        .site-header { position: sticky; z-index: 20; top: 0; background: rgba(255,255,255,.96); border-bottom: 1px solid var(--line); backdrop-filter: blur(12px); }
        .header-inner { min-height: 76px; display: flex; align-items: center; justify-content: space-between; gap: 26px; }
        .brand { display: inline-flex; align-items: center; gap: 11px; min-width: 220px; }
        .brand-mark { width: 43px; height: 43px; flex: 0 0 auto; object-fit: contain; border-radius: 50%; background: #f0faf5; }
        .brand-copy { line-height: 1.25; }
        .brand-copy strong { display: block; font-size: 14px; letter-spacing: -.3px; }
        .brand-copy span { display: block; margin-top: 3px; color: var(--muted); font-size: 10px; letter-spacing: .08em; text-transform: uppercase; }
        .main-nav { display: flex; align-items: center; gap: clamp(14px, 2.2vw, 29px); }
        .main-nav a { color: #40565b; font-size: 12px; font-weight: 650; white-space: nowrap; transition: color .2s ease; }
        .main-nav a:hover, .main-nav a.active { color: var(--teal); }
        .button { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 42px; padding: 0 17px; border: 1px solid transparent; border-radius: 9px; font: inherit; font-size: 12px; font-weight: 750; cursor: pointer; transition: transform .2s ease, background .2s ease; }
        .button:hover { transform: translateY(-2px); }
        .button-primary { background: var(--teal); color: var(--white); box-shadow: 0 7px 16px rgba(8,119,122,.16); }
        .button-primary:hover { background: var(--teal-dark); }
        .button-outline { border-color: #b6dadd; background: rgba(255,255,255,.6); color: var(--teal-dark); }
        .button-warm { background: var(--orange); color: var(--white); }
        .hero { overflow: hidden; padding: 54px 0 42px; background: linear-gradient(115deg, #f1fbfc 4%, #e8f8fa 60%, #def3f5 100%); }
        .hero-grid { display: grid; grid-template-columns: 1.04fr .96fr; gap: 48px; align-items: center; }
        .eyebrow { display: inline-flex; align-items: center; gap: 7px; color: var(--teal-dark); font-size: 10px; font-weight: 800; letter-spacing: .11em; text-transform: uppercase; }
        .eyebrow-dot { width: 7px; height: 7px; border-radius: 50%; background: #eb795f; box-shadow: 0 0 0 4px rgba(235,121,95,.12); }
        .hero h1 { max-width: 610px; margin: 17px 0 13px; font-size: clamp(34px, 4.3vw, 55px); line-height: 1.09; letter-spacing: -.055em; }
        .hero h1 span { color: var(--teal); }
        .hero-lead { max-width: 590px; margin: 0; color: #587177; font-size: 14px; line-height: 1.8; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 11px; margin-top: 24px; }
        .hero-metrics { display: flex; gap: 28px; margin-top: 27px; padding-top: 18px; border-top: 1px solid rgba(8,119,122,.15); }
        .hero-metric { min-width: 82px; }
        .hero-metric strong { display: block; color: var(--teal-dark); font-size: 21px; line-height: 1.1; }
        .hero-metric span { color: var(--muted); font-size: 10px; }
        .hero-visual { position: relative; min-height: 365px; }
        .hero-photo { position: absolute; inset: 0 18px 22px 18px; overflow: hidden; border-radius: 22px; background: linear-gradient(145deg, rgba(8,119,122,.12), rgba(7,94,98,.24)), url("{{ route('images.show', ['image' => 'healthcare-team.jpg']) }}") center 42% / cover, #b9dfe0; box-shadow: var(--shadow); }
        .photo-caption { position: absolute; right: 14px; bottom: 14px; left: 14px; padding: 14px 16px; border: 1px solid rgba(255,255,255,.62); border-radius: 13px; background: rgba(255,255,255,.92); backdrop-filter: blur(12px); }
        .photo-caption small { color: var(--teal); font-size: 9px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
        .photo-caption strong { display: block; margin-top: 3px; font-size: 13px; }
        .photo-caption span { color: var(--muted); font-size: 10px; }
        .urgent-card { position: absolute; top: 23px; left: 0; display: flex; align-items: center; gap: 10px; max-width: 205px; padding: 11px 14px; border: 1px solid #e5f0f1; border-radius: 12px; background: #fff; box-shadow: var(--shadow); }
        .urgent-icon { width: 34px; height: 34px; display: grid; flex: 0 0 auto; place-items: center; border-radius: 10px; background: #fff0ec; color: var(--orange); font-size: 17px; }
        .urgent-card strong { display: block; font-size: 10px; }
        .urgent-card span { display: block; color: var(--muted); font-size: 9px; }
        .section { padding: 70px 0; }
        .section-tint { background: var(--sky); }
        .section-heading { display: flex; justify-content: space-between; align-items: end; gap: 24px; margin-bottom: 26px; }
        .section-heading h2 { margin: 5px 0 0; font-size: clamp(23px, 3vw, 32px); line-height: 1.2; letter-spacing: -.04em; }
        .section-heading p { max-width: 420px; margin: 0; color: var(--muted); font-size: 12px; }
        .service-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
        .service-card { display: flex; min-height: 192px; flex-direction: column; align-items: flex-start; padding: 20px; border: 1px solid #e4eff0; border-radius: 14px; background: #fff; box-shadow: 0 8px 24px rgba(13,69,76,.035); transition: transform .2s ease, box-shadow .2s ease; }
        .service-card:hover, .program-card:hover, .news-card:hover { transform: translateY(-4px); box-shadow: var(--shadow); }
        .icon-box { width: 42px; height: 42px; display: grid; place-items: center; border-radius: 12px; background: var(--teal-light); color: var(--teal-dark); font-size: 18px; }
        .service-card:nth-child(3) .icon-box { background: #fff0ec; color: var(--orange); }
        .service-card h3 { margin: 15px 0 6px; font-size: 14px; }
        .service-card p { margin: 0 0 15px; color: var(--muted); font-size: 11px; line-height: 1.65; }
        .text-link { margin-top: auto; color: var(--teal-dark); font-size: 10px; font-weight: 800; }
        .text-link span { margin-left: 4px; }
        .stats-section { padding: 58px 0 64px; background: linear-gradient(135deg, #eaf9fa, #dff5f7); }
        .center-heading { margin: 0 auto 27px; text-align: center; }
        .center-heading p { margin: 0; color: var(--teal); font-size: 9px; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; }
        .center-heading h2 { margin: 6px 0 0; font-size: clamp(24px, 3vw, 34px); letter-spacing: -.04em; }
        .stat-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; }
        .stat-card { min-height: 132px; padding: 18px 17px; border: 1px solid rgba(210,233,235,.8); border-radius: 13px; background: #fff; }
        .stat-card:last-child { background: var(--teal-dark); color: #fff; }
        .stat-card .stat-label { display: flex; justify-content: space-between; gap: 6px; color: var(--muted); font-size: 9px; font-weight: 700; }
        .stat-card:last-child .stat-label { color: #c7eeee; }
        .stat-card strong { display: block; margin: 8px 0 1px; color: var(--teal-dark); font-size: 30px; line-height: 1; letter-spacing: -.05em; }
        .stat-card:last-child strong { color: #fff; }
        .stat-card p { margin: 5px 0 0; color: var(--muted); font-size: 9px; line-height: 1.5; }
        .stat-card:last-child p { color: #d6eeee; }
        .director { display: grid; grid-template-columns: 225px 1fr; gap: 32px; align-items: center; padding: 27px; border: 1px solid var(--line); border-radius: 18px; background: linear-gradient(110deg, #f2fbfc, #e9f8f9); }
        .director-photo { position: relative; display: grid; height: 235px; place-items: center; overflow: hidden; border-radius: 13px; background: linear-gradient(145deg, #f8ffff, #cde9e9); }
        .director-photo img { width: 100%; height: 100%; object-fit: cover; object-position: center 24%; }
        .director-photo span { position: absolute; right: 9px; bottom: 9px; left: 9px; padding: 5px 7px; border-radius: 6px; background: rgba(7,94,98,.88); color: #fff; text-align: center; font-size: 9px; }
        .director-copy h2 { margin: 6px 0 2px; font-size: clamp(21px, 2.5vw, 29px); letter-spacing: -.04em; }
        .director-copy .position { color: var(--teal); font-size: 11px; font-weight: 700; }
        .director-copy blockquote { margin: 16px 0; padding-left: 15px; border-left: 3px solid #91cfd0; color: #536d72; font-size: 13px; font-style: italic; line-height: 1.8; }
        .director-actions { display: flex; flex-wrap: wrap; gap: 9px; }
        .program-grid, .news-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .program-card { overflow: hidden; padding: 20px; border: 1px solid #e3edef; border-radius: 14px; background: #fff; transition: transform .2s ease, box-shadow .2s ease; }
        .program-top { display: flex; align-items: center; justify-content: space-between; }
        .program-card h3 { margin: 15px 0 7px; font-size: 15px; }
        .program-card p { min-height: 52px; margin: 0; color: var(--muted); font-size: 11px; }
        .program-foot { display: flex; justify-content: space-between; gap: 10px; margin-top: 17px; padding-top: 12px; border-top: 1px solid #edf3f4; color: var(--muted); font-size: 9px; }
        .pill { padding: 4px 8px; border-radius: 999px; background: #e9f7f8; color: var(--teal-dark); font-size: 9px; font-weight: 800; }
        .news-card { overflow: hidden; border: 1px solid #e3edef; border-radius: 14px; background: #fff; transition: transform .2s ease, box-shadow .2s ease; }
        .news-photo { height: 170px; background-color: #c9e8e7; background-position: center; background-size: cover; }
        .news-photo-one { background-image: url("{{ route('images.show', ['image' => 'news-family.jpg']) }}"); }
        .news-photo-two { background-image: url("{{ route('images.show', ['image' => 'news-clinic.jpg']) }}"); }
        .news-photo-three { background-image: url("{{ route('images.show', ['image' => 'news-community.jpg']) }}"); }
        .news-body { padding: 17px; }
        .news-date { color: var(--muted); font-size: 9px; }
        .news-body h3 { margin: 7px 0; font-size: 14px; line-height: 1.45; }
        .news-body p { margin: 0 0 14px; color: var(--muted); font-size: 10px; }
        .values-panel { padding: 31px; border-radius: 18px; background: var(--teal-dark); color: #fff; text-align: center; }
        .values-panel .eyebrow { color: #b8e4e3; }
        .values-panel h2 { max-width: 760px; margin: 9px auto 25px; font-size: clamp(21px, 3vw, 30px); line-height: 1.3; }
        .values-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; text-align: left; }
        .value-item { padding: 15px; border: 1px solid rgba(255,255,255,.16); border-radius: 11px; background: rgba(255,255,255,.08); }
        .value-item strong { display: block; font-size: 12px; }
        .value-item p { margin: 5px 0 0; color: #d1e9e9; font-size: 10px; }
        .contact-grid { display: grid; grid-template-columns: 1.05fr .95fr; gap: 18px; }
        .contact-card { padding: 24px; border: 1px solid var(--line); border-radius: 15px; background: #fff; }
        .contact-card h3 { margin: 5px 0 7px; font-size: 18px; }
        .contact-card > p { margin: 0; color: var(--muted); font-size: 11px; }
        .map-placeholder { position: relative; display: flex; min-height: 155px; align-items: center; justify-content: center; overflow: hidden; margin-top: 16px; border-radius: 11px; background-color: #d8f0ed; background-image: linear-gradient(30deg, transparent 47%, rgba(255,255,255,.8) 48%, rgba(255,255,255,.8) 51%, transparent 52%), linear-gradient(120deg, transparent 45%, rgba(255,255,255,.8) 46%, rgba(255,255,255,.8) 49%, transparent 50%); background-size: 72px 72px, 90px 90px; }
        .map-placeholder iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
        .map-pin { display: grid; width: 42px; height: 42px; place-items: center; border: 5px solid rgba(255,255,255,.85); border-radius: 50%; background: var(--teal); color: #fff; box-shadow: 0 5px 14px rgba(7,94,98,.28); }
        .map-note { position: absolute; right: 10px; bottom: 10px; left: 10px; padding: 8px 10px; border-radius: 7px; background: rgba(255,255,255,.92); color: #50696e; font-size: 9px; }
        .motion-reveal { opacity: 0; transform: translateY(18px); transition: opacity .65s ease, transform .65s cubic-bezier(.2,.7,.2,1); }
        .motion-reveal.is-visible { opacity: 1; transform: none; }
        .contact-details { display: grid; grid-template-columns: 1fr 1fr; gap: 13px; margin-top: 15px; }
        .contact-detail { display: flex; align-items: flex-start; gap: 8px; color: var(--muted); font-size: 10px; }
        .contact-detail b { display: block; color: var(--ink); font-size: 10px; }
        .complaint-card { background: linear-gradient(145deg, #f3fbfc, #e5f6f7); }
        .complaint-highlight { display: flex; gap: 12px; align-items: flex-start; margin: 18px 0; padding: 13px; border: 1px solid #d5eaec; border-radius: 10px; background: rgba(255,255,255,.75); }
        .complaint-highlight .icon-box { width: 36px; height: 36px; flex: 0 0 auto; }
        .complaint-highlight strong { display: block; font-size: 11px; }
        .complaint-highlight span { display: block; margin-top: 3px; color: var(--muted); font-size: 10px; }
        .complaint-card .button { width: 100%; }
        .site-footer { padding: 42px 0 20px; border-top: 3px solid #c6e9e9; background: #fbfefe; }
        .footer-grid { display: grid; grid-template-columns: 1.25fr 1fr 1fr 1fr; gap: 30px; }
        .footer-grid h3 { margin: 0 0 11px; font-size: 12px; }
        .footer-grid p, .footer-grid a { color: var(--muted); font-size: 10px; }
        .footer-grid p { margin: 0 0 11px; }
        .footer-links { display: grid; gap: 7px; }
        .footer-links a:hover { color: var(--teal); }
        .copyright { display: flex; justify-content: space-between; gap: 14px; margin-top: 29px; padding-top: 15px; border-top: 1px solid var(--line); color: var(--muted); font-size: 9px; }
        :focus-visible { outline: 3px solid #e9a08c; outline-offset: 3px; }

        @media (max-width: 980px) {
            .main-nav { gap: 12px; }
            .main-nav a { font-size: 10px; }
            .brand { min-width: auto; }
            .header-inner { gap: 14px; }
            .header-cta { padding-inline: 12px; font-size: 10px; }
            .hero-grid { gap: 28px; }
            .service-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 720px) {
            .container { width: min(100% - 32px, 540px); }
            .topbar-inner { min-height: 29px; font-size: 9px; }
            .topbar-right { gap: 9px; }
            .topbar-right span:first-child { display: none; }
            .header-inner { min-height: 65px; flex-wrap: wrap; padding: 9px 0; }
            .brand-mark { width: 38px; height: 38px; }
            .brand-copy strong { font-size: 12px; }
            .brand-copy span { font-size: 8px; }
            .header-cta { min-height: 37px; padding-inline: 10px; }
            .main-nav { order: 3; width: 100%; overflow-x: auto; padding: 3px 0 7px; scrollbar-width: none; }
            .main-nav::-webkit-scrollbar { display: none; }
            .main-nav a { font-size: 10px; }
            .hero { padding: 35px 0 28px; }
            .hero-grid { grid-template-columns: 1fr; gap: 26px; }
            .hero h1 { max-width: 480px; font-size: clamp(34px, 10vw, 47px); }
            .hero-lead { font-size: 12px; }
            .hero-visual { min-height: 290px; }
            .hero-photo { inset: 0 10px 14px; border-radius: 16px; }
            .urgent-card { top: 12px; }
            .hero-metrics { justify-content: space-between; gap: 8px; }
            .hero-metric { min-width: 0; }
            .hero-metric strong { font-size: 18px; }
            .hero-metric span { font-size: 8px; }
            .section { padding: 49px 0; }
            .section-heading { align-items: flex-start; flex-direction: column; gap: 8px; }
            .section-heading p { font-size: 11px; }
            .service-grid { gap: 10px; }
            .service-card { min-height: 190px; padding: 15px; }
            .service-card h3 { font-size: 12px; }
            .service-card p { font-size: 10px; }
            .stats-section { padding: 43px 0; }
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
            .stat-card { min-height: 116px; padding: 15px; }
            .stat-card:last-child { grid-column: span 2; }
            .stat-card strong { font-size: 27px; }
            .director { grid-template-columns: 1fr; gap: 18px; padding: 16px; }
            .director-photo { height: 235px; }
            .director-copy blockquote { font-size: 12px; }
            .program-grid, .news-grid { grid-template-columns: 1fr; }
            .program-card p { min-height: auto; }
            .news-photo { height: 190px; }
            .values-panel { padding: 23px 16px; }
            .values-grid { grid-template-columns: repeat(2, 1fr); }
            .value-item { padding: 12px; }
            .contact-grid { grid-template-columns: 1fr; }
            .contact-card { padding: 19px; }
            .footer-grid { grid-template-columns: repeat(2, 1fr); gap: 23px 15px; }
            .copyright { flex-direction: column; gap: 5px; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition-duration: .01ms !important; }
            .motion-reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="container topbar-inner">
            <span>PEMERINTAH KABUPATEN ENDE <b aria-hidden="true">|</b> DINAS KESEHATAN</span>
            <div class="topbar-right">
                <span>Pelayanan Kesehatan untuk Semua</span>
                <span>EN <b aria-hidden="true">/</b> ID</span>
            </div>
        </div>
    </div>

    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Dinas Kesehatan Kabupaten Ende, Beranda">
                <img class="brand-mark" src="{{ route('images.show', ['image' => 'dinkes-ende.webp']) }}" alt="">
                <span class="brand-copy">
                    <strong>Dinas Kesehatan</strong>
                    <span>Kabupaten Ende · NTT</span>
                </span>
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a class="active" href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('profil') }}">Profil</a>
                <a href="{{ route('faskes') }}">Layanan &amp; Faskes</a>
                <a href="{{ route('sip-sik') }}">SIP/SIK</a>
                <a href="{{ route('program') }}">Program</a>
                <a href="{{ route('news') }}">Berita &amp; Edukasi</a>
                <a href="{{ route('documents') }}">Dokumen</a>
                <a href="#indikator">Data</a>
                <a href="{{ route('contact') }}">Kontak</a>
            </nav>
            <a class="button button-warm header-cta" href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer">
                <span aria-hidden="true">↗</span> Pengaduan Warga
            </a>
        </div>
    </header>

    <main>
        <section class="hero" id="beranda">
            <div class="container hero-grid">
                <div>
                    <div class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span> Pusat Informasi Kesehatan Kabupaten Ende</div>
                    <h1>Bersama Menjaga Kesehatan Masyarakat <span>Bumi Kelimutu</span></h1>
                    <p class="hero-lead">Pusat informasi layanan publik, sebaran 28 Puskesmas, program prioritas penanganan stunting, serta transparansi data kesehatan bagi masyarakat Kabupaten Ende.</p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="#layanan"><span aria-hidden="true">⌖</span> Lihat Fasilitas &amp; Publik</a>
                        <a class="button button-outline" href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer"><span aria-hidden="true">▤</span> Ajukan Pengaduan</a>
                    </div>
                    <div class="hero-metrics" aria-label="Ringkasan layanan kesehatan">
                        <div class="hero-metric"><strong data-react-counter data-target="28">28</strong><span>Puskesmas</span></div>
                        <div class="hero-metric"><strong data-react-counter data-target="21">21</strong><span>Kecamatan</span></div>
                        <div class="hero-metric"><strong data-react-counter data-target="24" data-suffix="/7">24/7</strong><span>Layanan gawat darurat</span></div>
                    </div>
                </div>
                <div class="hero-visual" aria-label="Petugas kesehatan melayani masyarakat">
                    <div class="hero-photo">
                        <div class="photo-caption">
                            <small>Pelayanan kesehatan untuk semua</small>
                            <strong>Mendekatkan layanan, menguatkan masyarakat</strong>
                            <span>Kolaborasi tenaga kesehatan di seluruh Kabupaten Ende</span>
                        </div>
                    </div>
                    <div class="urgent-card">
                        <span class="urgent-icon" aria-hidden="true">✚</span>
                        <span><strong>Butuh bantuan darurat?</strong><span>Hubungi layanan kegawatdaruratan 119</span></span>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="layanan">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <div class="eyebrow">Akses pintar warga</div>
                        <h2>Layanan Administrasi &amp; Fasilitas Terpadu</h2>
                    </div>
                    <p>Akses berbagai layanan, informasi tenaga medis, serta pelaporan warga tanpa birokrasi berbelit.</p>
                </div>
                <div class="service-grid">
                    <a class="service-card" href="{{ route('faskes') }}">
                        <span class="icon-box" aria-hidden="true">▦</span>
                        <h3>Direktori Puskesmas</h3>
                        <p>Peta sebaran fasilitas kesehatan, jam operasional, dan kontak darurat di seluruh Ende.</p>
                        <span class="text-link">Buka Direktori <span aria-hidden="true">→</span></span>
                    </a>
                    <a class="service-card" href="{{ route('sip-sik') }}">
                        <span class="icon-box" aria-hidden="true">☑</span>
                        <h3>Standar Pelayanan</h3>
                        <p>Syarat, tahapan, dan informasi layanan perizinan tenaga kesehatan yang jelas.</p>
                        <span class="text-link">Lihat Alur &amp; Syarat <span aria-hidden="true">→</span></span>
                    </a>
                    <a class="service-card" href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer">
                        <span class="icon-box" aria-hidden="true">✉</span>
                        <h3>Pengaduan Masyarakat</h3>
                        <p>Sampaikan kritik, saran, dan pengaduan layanan secara aman dan bertanggung jawab.</p>
                        <span class="text-link">Kirim Aspirasi <span aria-hidden="true">→</span></span>
                    </a>
                    <a class="service-card" href="{{ route('documents') }}">
                        <span class="icon-box" aria-hidden="true">▤</span>
                        <h3>Unduh Dokumen &amp; Data</h3>
                        <p>Profil kesehatan, regulasi, dan publikasi resmi Dinas Kesehatan Kabupaten Ende.</p>
                        <span class="text-link">Unduh Berkas <span aria-hidden="true">→</span></span>
                    </a>
                </div>
            </div>
        </section>

        <section class="stats-section" id="indikator">
            <div class="container">
                <div class="center-heading">
                    <p>Transparansi data kesehatan {{ date('Y') }}</p>
                    <h2>Capaian &amp; Indikator Utama Kabupaten Ende</h2>
                </div>
                <div class="stat-grid">
                    <article class="stat-card">
                        <div class="stat-label"><span>Fasilitas kesehatan</span><span>◈</span></div>
                        <strong data-react-counter data-target="28">28</strong>
                        <p>Puskesmas melayani masyarakat di seluruh Kabupaten Ende.</p>
                    </article>
                    <article class="stat-card">
                        <div class="stat-label"><span>Wilayah layanan</span><span>⌖</span></div>
                        <strong data-react-counter data-target="21">21</strong>
                        <p>Kecamatan dalam jangkauan pelayanan kesehatan.</p>
                    </article>
                    <article class="stat-card">
                        <div class="stat-label"><span>Pelayanan rutin</span><span>♧</span></div>
                        <strong data-react-counter data-target="24" data-suffix="/7">24/7</strong>
                        <p>Layanan gawat darurat tersedia sepanjang waktu.</p>
                    </article>
                    <article class="stat-card">
                        <div class="stat-label"><span>Imunisasi lengkap</span><span>▤</span></div>
                        <strong data-react-counter data-target="89.4" data-decimals="1" data-suffix="%">89,4%</strong>
                        <p>Indikator capaian imunisasi dasar lengkap.</p>
                    </article>
                    <article class="stat-card">
                        <div class="stat-label"><span>Perlu perhatian</span><span>↘</span></div>
                        <strong data-react-counter data-target="8.9" data-decimals="1" data-suffix="%">8,9%</strong>
                        <p>Prevalensi stunting, fokus bersama menuju Ende sehat.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="profil">
            <div class="container">
                <article class="director">
                    <div class="director-photo">
                        <img src="{{ route('images.show', ['image' => 'fransisca-nusanumba-ero.jfif']) }}" alt="Fransisca Nusanumba Ero, Kepala Dinas Kesehatan Kabupaten Ende" loading="lazy">
                        <span>Profil Kepala Dinas</span>
                    </div>
                    <div class="director-copy">
                        <div class="eyebrow">Sambutan kepala dinas</div>
                        <h2>Fransisca Nusanumba Ero, S.Si.T., M.P.H.</h2>
                        <span class="position">Kepala Dinas Kesehatan Kabupaten Ende</span>
                        <blockquote>Mewujudkan masyarakat Kabupaten Ende yang sehat, mandiri, dan sejahtera melalui pelayanan kesehatan yang berkualitas, merata, dan inovatif.</blockquote>
                        <div class="director-actions">
                            <a class="button button-primary" href="{{ route('profil') }}">Profil &amp; Visi Misi <span aria-hidden="true">→</span></a>
                            <a class="button button-outline" href="{{ route('profil') }}">Struktur Organisasi</a>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="section section-tint" id="program">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <div class="eyebrow">Program unggulan</div>
                        <h2>Aksi Nyata Menuju Ende Sehat &amp; Tangguh</h2>
                    </div>
                    <p>Intervensi spesifik dan sensitif yang dikerjakan bersama di seluruh wilayah Kabupaten Ende.</p>
                </div>
                <div class="program-grid">
                    <article class="program-card">
                        <div class="program-top"><span class="icon-box" aria-hidden="true">⌂</span><span class="pill">Germas Ende</span></div>
                        <h3>Gerakan Hidup Sehat Bumi Pancasila</h3>
                        <p>Edukasi konsumsi pangan lokal bergizi seimbang dan aktivitas bersama masyarakat.</p>
                        <div class="program-foot"><span>Promosi kesehatan</span><span>Berjalan</span></div>
                    </article>
                    <article class="program-card">
                        <div class="program-top"><span class="icon-box" aria-hidden="true">♡</span><span class="pill">Prioritas stunting</span></div>
                        <h3>Percepatan Penurunan Stunting</h3>
                        <p>Intervensi terpadu untuk ibu hamil, bayi, dan keluarga melalui Posyandu.</p>
                        <div class="program-foot"><span>Gizi masyarakat</span><span>Berjalan</span></div>
                    </article>
                    <article class="program-card">
                        <div class="program-top"><span class="icon-box" aria-hidden="true">✚</span><span class="pill">Pencegahan penyakit</span></div>
                        <h3>Imunisasi Merata &amp; Imunisasi Polio</h3>
                        <p>Perluasan cakupan imunisasi dasar dan perlindungan kesehatan anak.</p>
                        <div class="program-foot"><span>Kesehatan keluarga</span><span>Berjalan</span></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="berita">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <div class="eyebrow">Warta &amp; edukasi</div>
                        <h2>Berita &amp; Penyuluhan Kesehatan Ende</h2>
                    </div>
                    <a class="button button-outline" href="#berita">Lihat Berita &amp; Artikel <span aria-hidden="true">→</span></a>
                </div>
                <div class="news-grid">
                    <article class="news-card">
                        <div class="news-photo news-photo-one" role="img" aria-label="Kegiatan edukasi kesehatan masyarakat"></div>
                        <div class="news-body">
                            <span class="news-date">Edukasi kesehatan · Kabupaten Ende</span>
                            <h3>Dinkes Ende Perkuat Edukasi Kesehatan Keluarga</h3>
                            <p>Upaya bersama meningkatkan pemahaman keluarga tentang pola hidup bersih dan sehat.</p>
                            <a class="text-link" href="{{ route('news') }}">Baca selengkapnya <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                    <article class="news-card">
                        <div class="news-photo news-photo-two" role="img" aria-label="Tenaga kesehatan memberikan pelayanan"></div>
                        <div class="news-body">
                            <span class="news-date">Pelayanan · Kabupaten Ende</span>
                            <h3>Penguatan Layanan Kesehatan di Puskesmas</h3>
                            <p>Kolaborasi tenaga kesehatan untuk pelayanan yang makin dekat dan berkualitas.</p>
                            <a class="text-link" href="{{ route('news') }}">Baca selengkapnya <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                    <article class="news-card">
                        <div class="news-photo news-photo-three" role="img" aria-label="Kegiatan kesehatan bersama warga"></div>
                        <div class="news-body">
                            <span class="news-date">Kesehatan masyarakat · Kabupaten Ende</span>
                            <h3>Ajak Warga Jaga Kesehatan Ibu dan Anak</h3>
                            <p>Pemantauan tumbuh kembang dan edukasi kesehatan dimulai dari keluarga.</p>
                            <a class="text-link" href="{{ route('news') }}">Baca selengkapnya <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section section-tint" id="nilai">
            <div class="container">
                <div class="values-panel">
                    <div class="eyebrow">Nilai pelayanan publik</div>
                    <h2>Terwujudnya Masyarakat Kabupaten Ende yang Sehat, Mandiri, dan Berkeadilan</h2>
                    <div class="values-grid">
                        <div class="value-item"><strong>Akses Faskes Berkualitas</strong><p>Pelayanan kesehatan yang bermutu dan mudah dijangkau.</p></div>
                        <div class="value-item"><strong>Pencegahan &amp; Promosi</strong><p>Mengutamakan pencegahan penyakit dan hidup sehat.</p></div>
                        <div class="value-item"><strong>Pemerataan SDM Kesehatan</strong><p>Tenaga kesehatan profesional untuk semua wilayah.</p></div>
                        <div class="value-item"><strong>Tata Kelola Transparan</strong><p>Informasi dan layanan publik yang terbuka.</p></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="kontak">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <div class="eyebrow">Hubungi kami</div>
                        <h2>Pusat Layanan Dinas Kesehatan</h2>
                    </div>
                    <p>Hubungi Dinas Kesehatan melalui alamat dan kanal resmi yang tersedia.</p>
                </div>
                <div class="contact-grid">
                    <article class="contact-card" id="puskesmas">
                        <div class="eyebrow">Kantor Dinas Kesehatan</div>
                        <h3>Dinas Kesehatan Kabupaten Ende</h3>
                        <p>Jl. Melati, Kel. Mautapaga, Kec. Ende Timur, Kabupaten Ende, Nusa Tenggara Timur 86316.</p>
                        <div class="map-placeholder">
                            <iframe title="Peta Dinas Kesehatan Kabupaten Ende di Google Maps" src="https://www.google.com/maps?q=Dinas%20Kesehatan%20Kabupaten%20Ende%2C%20Jl.%20Melati%2C%20Mautapaga%2C%20Ende&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            <span class="map-note">Jl. Melati, Kel. Mautapaga, Kec. Ende Timur, Kabupaten Ende</span>
                        </div>
                        <a class="text-link" href="https://www.google.com/maps/search/?api=1&amp;query=Dinas%20Kesehatan%20Kabupaten%20Ende%2C%20Jl.%20Melati%2C%20Mautapaga%2C%20Ende" target="_blank" rel="noopener noreferrer">Buka petunjuk arah di Google Maps ↗</a>
                        <div class="contact-details">
                            <div class="contact-detail"><span aria-hidden="true">☎</span><span><b>Telepon / Fax</b>(0381) 22239 / (0381) 22231</span></div>
                            <div class="contact-detail"><span aria-hidden="true">✉</span><span><b>Email resmi</b>admin@dinkesende.com</span></div>
                        </div>
                    </article>
                    <article class="contact-card complaint-card">
                        <div class="eyebrow">Kanal aspirasi masyarakat</div>
                        <h3>Sampaikan Saran atau Pengaduan</h3>
                        <p>Laporkan kendala layanan publik melalui kanal pengaduan resmi pemerintah.</p>
                        <div class="complaint-highlight">
                            <span class="icon-box" aria-hidden="true">✉</span>
                            <span><strong>SP4N LAPOR!</strong><span>Pengaduan Anda diteruskan ke instansi yang berwenang dan dapat dipantau.</span></span>
                        </div>
                        <a class="button button-primary" href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer"><span aria-hidden="true">↗</span> Kunjungi SP4N LAPOR!</a>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a class="brand" href="{{ route('home') }}">
                        <img class="brand-mark" src="{{ route('images.show', ['image' => 'dinkes-ende.webp']) }}" alt="">
                        <span class="brand-copy"><strong>Dinkes Ende</strong><span>Kabupaten Ende · NTT</span></span>
                    </a>
                    <p style="margin-top: 13px">Jl. Melati, Kel. Mautapaga, Kec. Ende Timur, Kabupaten Ende, NTT 86316.<br>#MelayaniDenganHati · Ende Sehat Untuk Semua</p>
                </div>
                <div>
                    <h3>Jam Layanan Kantor</h3>
                    <p>Telepon: (0381) 22239<br>Fax: (0381) 22231</p>
                    <p><a href="mailto:admin@dinkesende.com">admin@dinkesende.com</a></p>
                </div>
                <div>
                    <h3>Tautan Cepat</h3>
                    <div class="footer-links">
                        <a href="{{ route('faskes') }}">Direktori Puskesmas</a>
                        <a href="{{ route('referrals') }}">Informasi Rujukan Pasien</a>
                        <a href="{{ route('sip-sik') }}">Standar Pelayanan SIP/SIK</a>
                        <a href="{{ route('program') }}">Program Kesehatan</a>
                        <a href="{{ route('news') }}">Berita &amp; Edukasi</a>
                        <a href="#indikator">Data Kesehatan</a>
                        <a href="{{ route('documents') }}">Dokumen Publik</a>
                        <a href="{{ route('admin.login') }}">Masuk Admin / Staf</a>
                    </div>
                </div>
                <div>
                    <h3>Portal Terkait</h3>
                    <div class="footer-links">
                        <a href="https://www.instagram.com/dinkes_ende/" target="_blank" rel="noopener noreferrer">Instagram @dinkes_ende ↗</a>
                        <a href="https://www.facebook.com/p/Dinkes-Ende-100085216334066/" target="_blank" rel="noopener noreferrer">Facebook Dinkes Ende ↗</a>
                        <a href="{{ route('contact') }}">Kontak Dinas Kesehatan</a>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <span>© {{ date('Y') }} Dinas Kesehatan Kabupaten Ende, Nusa Tenggara Timur. Hak cipta dilindungi.</span>
                <span>Kebijakan Privasi · Syarat &amp; Ketentuan · Aksesibilitas</span>
            </div>
        </div>
    </footer>
    <div id="motion-enhancements" aria-hidden="true"></div>
</body>
</html>
