@extends('layouts.site')

@section('title', 'Informasi Rujukan Pasien')
@section('description', 'Informasi alur rujukan pasien dan koordinasi fasilitas kesehatan di Kabupaten Ende.')
@section('breadcrumb', 'Layanan · Rujukan Pasien')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="eyebrow">Protokol pelayanan kesehatan</div>
            <h1>Informasi Rujukan Pasien Terintegrasi</h1>
            <p>Rujukan dilakukan oleh tenaga kesehatan berdasarkan kebutuhan medis pasien dan prosedur yang berlaku. Dalam kondisi darurat, segera hubungi tenaga kesehatan atau layanan gawat darurat.</p>
            <div class="button-row"><a class="button button-warm" href="tel:119">Hubungi 119</a><a class="button button-outline" href="{{ route('faskes') }}">Direktori Fasilitas</a></div>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="section-heading"><div><div class="eyebrow">Alur pelayanan</div><h2>Koordinasi Rujukan Kesehatan</h2></div><p>Langkah berikut merupakan gambaran umum. Keputusan dan pelaksanaan rujukan dilakukan oleh tenaga kesehatan.</p></div>
            <div class="card-grid">
                @foreach ([
                    ['Pemeriksaan di fasilitas pertama', 'Pasien diperiksa oleh petugas kesehatan di fasilitas pelayanan pertama.'],
                    ['Penilaian dan koordinasi', 'Tenaga kesehatan menentukan kebutuhan layanan lanjutan dan menghubungi fasilitas rujukan.'],
                    ['Transportasi dan tindak lanjut', 'Petugas mengatur tindak lanjut klinis serta transportasi sesuai kondisi pasien.'],
                ] as $index => [$title, $description])
                    <article class="card"><span class="timeline-number">{{ sprintf('%02d', $index + 1) }}</span><h3>{{ $title }}</h3><p>{{ $description }}</p></article>
                @endforeach
            </div>
            <div class="notice" style="margin-top: 17px">Keterangan: halaman ini berisi informasi umum dan tidak terhubung ke aplikasi rujukan elektronik. Untuk rujukan aktual, hubungi petugas kesehatan yang menangani pasien.</div>
        </div>
    </section>
    <section class="section section-tint">
        <div class="container split">
            <div><div class="eyebrow">Fasilitas kesehatan</div><h2>Temukan layanan terdekat</h2><p class="lead">Lihat daftar Puskesmas dan rumah sakit pemerintah di Kabupaten Ende. Data kontak fasilitas perlu dikonfirmasi kepada Dinas Kesehatan.</p><a class="button button-primary" href="{{ route('faskes') }}">Buka Direktori Faskes →</a></div>
            <article class="panel"><div class="eyebrow">Gawat darurat</div><h2>Segera cari bantuan medis</h2><p>Jangan menunda pertolongan untuk keadaan darurat. Hubungi 119 jika tersedia di wilayah Anda, atau datangi fasilitas kesehatan terdekat.</p><a class="button button-warm" href="tel:119">Telepon 119</a></article>
        </div>
    </section>
@endsection
