@extends('layouts.site')

@section('title', 'Kontak dan Pengaduan')
@section('description', 'Alamat kantor, telepon, email, dan kanal pengaduan Dinas Kesehatan Kabupaten Ende.')
@section('breadcrumb', 'Kontak')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="eyebrow">Kami siap membantu</div>
            <h1>Kontak Dinas Kesehatan Kabupaten Ende</h1>
            <p>Hubungi kantor Dinas Kesehatan untuk informasi layanan, program kesehatan, dan fasilitas kesehatan di Kabupaten Ende.</p>
        </div>
    </section>
    <section class="section">
        <div class="container split">
            <article class="panel">
                <div class="eyebrow">Informasi resmi</div>
                <h2>Dinas Kesehatan Kabupaten Ende</h2>
                <ul class="contact-list">
                    <li><strong>Alamat kantor</strong>Jl. Melati, Kel. Mautapaga, Kec. Ende Timur, Kabupaten Ende, Nusa Tenggara Timur 86316</li>
                    <li><strong>Telepon</strong><a href="tel:+6238122239">(0381) 22239</a></li>
                    <li><strong>Fax</strong>(0381) 22231</li>
                    <li><strong>Email</strong><a href="mailto:admin@dinkesende.com">admin@dinkesende.com</a></li>
                    <li><strong>Website</strong><a href="https://dinkesende.com/" target="_blank" rel="noopener noreferrer">dinkesende.com ↗</a></li>
                </ul>
            </article>
            <article class="panel">
                <div class="eyebrow">Lokasi kantor</div>
                <h2>Ende Timur, Kabupaten Ende</h2>
                <div class="map-panel">
                    <iframe title="Peta Dinas Kesehatan Kabupaten Ende di Google Maps" src="https://www.google.com/maps?q=Dinas%20Kesehatan%20Kabupaten%20Ende%2C%20Jl.%20Melati%2C%20Mautapaga%2C%20Ende&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <span class="map-label">Jl. Melati · Kelurahan Mautapaga · Kecamatan Ende Timur · NTT 86316</span>
                </div>
                <p><a class="button button-outline" href="https://www.google.com/maps/search/?api=1&amp;query=Dinas%20Kesehatan%20Kabupaten%20Ende%2C%20Jl.%20Melati%2C%20Mautapaga%2C%20Ende" target="_blank" rel="noopener noreferrer">Buka petunjuk arah di Google Maps ↗</a></p>
                <p>Konfirmasikan petunjuk arah dan jam layanan melalui telepon kantor sebelum berkunjung.</p>
            </article>
        </div>
    </section>
    <section class="section section-tint">
        <div class="container">
            <div class="section-heading"><div><div class="eyebrow">Kanal komunikasi</div><h2>Hubungi dan sampaikan aspirasi</h2></div><p>Gunakan kanal resmi sesuai kebutuhan Anda.</p></div>
            <div class="card-grid">
                <article class="card"><span class="icon-box">✉</span><h3>Pengaduan Masyarakat</h3><p>Sampaikan pengaduan melalui kanal SP4N LAPOR! untuk diteruskan ke instansi yang berwenang.</p><a class="button button-primary" href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer">Buka SP4N LAPOR! ↗</a></article>
                <article class="card"><span class="icon-box">◎</span><h3>Instagram</h3><p>Ikuti informasi kesehatan dan kegiatan melalui akun resmi Dinas Kesehatan Ende.</p><a class="button button-outline" href="https://www.instagram.com/dinkes_ende/" target="_blank" rel="noopener noreferrer">@dinkes_ende ↗</a></article>
                <article class="card"><span class="icon-box">f</span><h3>Facebook</h3><p>Temukan informasi dan publikasi Dinkes Ende di Facebook.</p><a class="button button-outline" href="https://www.facebook.com/p/Dinkes-Ende-100085216334066/" target="_blank" rel="noopener noreferrer">Facebook Dinkes Ende ↗</a></article>
            </div>
        </div>
    </section>
@endsection
