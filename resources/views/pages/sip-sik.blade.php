@extends('layouts.site')

@section('title', 'Standar Pelayanan SIP dan SIK')
@section('description', 'Informasi standar pelayanan perizinan Surat Izin Praktik dan Surat Izin Kerja tenaga kesehatan di Kabupaten Ende.')
@section('breadcrumb', 'Standar Pelayanan · SIP/SIK')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="eyebrow">Pelayanan publik &amp; perizinan tenaga kesehatan</div>
            <h1>Standar Pelayanan &amp; Perizinan SIP/SIK</h1>
            <p>Informasi layanan perizinan tenaga kesehatan di Kabupaten Ende. Persyaratan akhir, biaya, dan waktu proses mengikuti ketentuan resmi yang berlaku.</p>
            <div class="stats-grid">
                <div class="stat-card"><span>Informasi biaya</span><strong>Konfirmasi</strong></div>
                <div class="stat-card"><span>Standar waktu</span><strong>Konfirmasi</strong></div>
                <div class="stat-card"><span>Integrasi sistem</span><strong>Dalam persiapan</strong></div>
                <div class="stat-card"><span>Layanan informasi</span><strong>Kontak Dinkes</strong></div>
            </div>
            <div class="button-row"><a class="button button-primary" href="#kategori">Lihat Kategori Layanan ↓</a><a class="button button-outline" href="{{ route('contact') }}">Tanya Petugas</a></div>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="panel">
                <div class="eyebrow">Komitmen pelayanan</div>
                <h2>Informasi perizinan yang transparan</h2>
                <p>Informasi jenis izin dan profesi di bawah ini merupakan panduan awal. Untuk memastikan syarat, biaya resmi, kanal pendaftaran, dan target waktu terbaru, hubungi petugas Dinas Kesehatan Kabupaten Ende.</p>
            </div>
        </div>
    </section>
    <section class="section section-tint">
        <div class="container">
            <div class="section-heading"><div><div class="eyebrow">Transparansi proses</div><h2>Informasi Status Permohonan Izin</h2></div><p>Pelacakan nomor registrasi digital belum terhubung dengan sistem permohonan Dinkes Ende.</p></div>
            <div class="panel">
                <label for="application-number" style="display:block;margin-bottom:6px;font-size:10px;font-weight:700">Nomor registrasi permohonan</label>
                <div style="display:flex;flex-wrap:wrap;gap:10px">
                    <input class="form-control" id="application-number" type="text" placeholder="Contoh format: SIP-ENDE-2025-0412" disabled style="flex:1">
                    <button class="button button-primary" type="button" disabled aria-disabled="true">Pelacakan belum tersedia</button>
                </div>
                <p class="notice" style="margin-top:13px">Data status permohonan belum terhubung. Hubungi Dinas Kesehatan melalui informasi kontak resmi; jangan kirim NIK atau data pribadi melalui kanal publik.</p>
            </div>
        </div>
    </section>
    <section class="section" id="kategori">
        <div class="container">
            <div class="section-heading"><div><div class="eyebrow">Jenis pelayanan</div><h2>Kategori Perizinan Tenaga Kesehatan</h2></div><p>Konfirmasikan nomenklatur dan persyaratan terkini kepada petugas sebelum mengajukan permohonan.</p></div>
            <div class="card-grid">
                @foreach ([
                    ['Dokter umum dan spesialis', 'SIP dokter sesuai jenis praktik dan ketentuan perizinan yang berlaku.'],
                    ['Dokter gigi dan dokter gigi spesialis', 'Informasi perizinan praktik dokter gigi dan dokter gigi spesialis.'],
                    ['Perawat', 'Informasi Surat Izin Praktik Perawat dan persyaratan administratif.'],
                    ['Bidan', 'Informasi Surat Izin Praktik Bidan dan persyaratan administratif.'],
                    ['Tenaga kefarmasian', 'Informasi perizinan tenaga kefarmasian sesuai profesi.'],
                    ['Tenaga kesehatan lainnya', 'Persyaratan profesi lainnya perlu dikonfirmasi melalui layanan resmi.'],
                ] as [$profession, $description])
                    <article class="card"><span class="tag">SIP/SIK</span><h3>{{ $profession }}</h3><p>{{ $description }}</p><a class="text-link" href="{{ route('contact') }}">Konfirmasi persyaratan →</a></article>
                @endforeach
            </div>
        </div>
    </section>
    <section class="section section-tint">
        <div class="container">
            <div class="section-heading"><div><div class="eyebrow">Alur pelayanan</div><h2>Tahapan Pengurusan Perizinan</h2></div></div>
            <div class="timeline">
                @foreach ([
                    ['Pemeriksaan persyaratan', 'Pastikan persyaratan profesi sesuai informasi resmi dari petugas Dinkes.'],
                    ['Pengajuan permohonan', 'Sampaikan dokumen menggunakan kanal pengajuan yang ditetapkan instansi.'],
                    ['Verifikasi teknis', 'Petugas terkait meninjau kelengkapan dokumen dan informasi pemohon.'],
                    ['Penerbitan dan penyerahan izin', 'Pemohon menerima informasi hasil sesuai prosedur resmi.'],
                ] as $index => [$title, $description])
                    <article class="timeline-item"><span class="timeline-number">{{ sprintf('%02d', $index + 1) }}</span><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div></article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
