@extends('layouts.site')

@section('title', 'Program Kesehatan')
@section('description', 'Program kesehatan masyarakat Dinas Kesehatan Kabupaten Ende.')
@section('breadcrumb', 'Program Kesehatan')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="eyebrow">Program unggulan</div>
            <h1>Aksi Bersama Menuju Ende Sehat</h1>
            <p>Program kesehatan masyarakat untuk memperluas skrining, memperkuat layanan primer, mencegah penyakit, dan mendampingi keluarga di seluruh Kabupaten Ende.</p>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="card-grid">
                @foreach ([
                    ['Pemeriksaan / Cek Kesehatan Gratis (PKG/CKG)', 'Skrining dan deteksi dini penyakit bagi masyarakat melalui Puskesmas.', 'Deteksi dini'],
                    ['Posyandu Integrasi Layanan Primer', 'Layanan kesehatan terpadu berbasis siklus hidup, dari bayi hingga warga lanjut usia.', 'Layanan primer'],
                    ['Percepatan Penurunan Stunting', 'Pemantauan pertumbuhan, edukasi ASI eksklusif, kelas ibu hamil, dan pendampingan gizi.', 'Kesehatan keluarga'],
                    ['Pemberantasan Penyakit Menular', 'Skrining tuberkulosis dan penguatan imunisasi rutin, serta mempertahankan status bebas malaria dan frambusia.', 'Pencegahan penyakit'],
                    ['GERMAS dan PHBS', 'Kampanye hidup bersih dan sehat, sanitasi, serta perilaku aktif dan sehat.', 'Promosi kesehatan'],
                    ['Skrining Penyakit Tidak Menular', 'Deteksi dini risiko hipertensi, diabetes, dan masalah kesehatan lainnya.', 'Kesehatan masyarakat'],
                ] as [$title, $description, $category])
                    <article class="card">
                        <div class="icon-box" aria-hidden="true">✚</div>
                        <span class="tag" style="margin-top: 13px">{{ $category }}</span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $description }}</p>
                    </article>
                @endforeach
            </div>
            <p class="notice" style="margin-top: 17px">Rincian jadwal, target capaian, dan status program perlu diperbarui oleh Dinas Kesehatan agar sesuai dengan pelaksanaan terkini.</p>
        </div>
    </section>
    <section class="section section-tint">
        <div class="container split">
            <div><div class="eyebrow">Mulai dari fasilitas terdekat</div><h2>Temukan layanan kesehatan di sekitar Anda</h2><p class="lead">Hubungi Puskesmas di wilayah Anda untuk mendapatkan informasi jadwal skrining, imunisasi, dan layanan kesehatan keluarga.</p><a class="button button-primary" href="{{ route('faskes') }}">Lihat Direktori Puskesmas →</a></div>
            <img src="{{ route('images.show', ['image' => 'news-family.jpg']) }}" alt="Kegiatan kesehatan keluarga dan masyarakat" style="width: 100%; height: 245px; object-fit: cover; border-radius: 13px">
        </div>
    </section>
@endsection
