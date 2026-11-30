@extends('layouts.site')

@section('title', 'Profil Dinas Kesehatan')
@section('description', 'Profil, visi, misi, tugas dan struktur organisasi Dinas Kesehatan Kabupaten Ende.')
@section('breadcrumb', 'Profil Dinas')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="eyebrow">Mengenal kami</div>
            <h1>Profil Dinas Kesehatan Kabupaten Ende</h1>
            <p>Meningkatkan derajat kesehatan masyarakat melalui pelayanan promotif, preventif, kuratif, dan rehabilitatif yang berkualitas dan merata.</p>
            <div class="button-row"><a class="button button-primary" href="#struktur">Lihat Struktur Organisasi ↓</a><a class="button button-outline" href="{{ route('contact') }}">Informasi Kontak</a></div>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <article class="profile-card">
                <img class="profile-photo" src="{{ route('images.show', ['image' => 'fransisca-nusanumba-ero.jfif']) }}" alt="Fransisca Nusanumba Ero, Kepala Dinas Kesehatan Kabupaten Ende" loading="lazy">
                <div>
                    <div class="eyebrow">Kepala Dinas Kesehatan</div>
                    <h2>Fransisca Nusanumba Ero, S.Si.T., M.P.H.</h2>
                    <p>Kepala Dinas Kesehatan Kabupaten Ende.</p>
                    <span class="tag">#MelayaniDenganHati</span>
                </div>
            </article>
        </div>
    </section>
    <section class="section section-tint">
        <div class="container split">
            <article class="panel">
                <div class="eyebrow">Visi pelayanan</div>
                <h2>Masyarakat Ende yang sehat, mandiri, dan sejahtera</h2>
                <p>Mewujudkan masyarakat Kabupaten Ende yang sehat, mandiri, dan sejahtera melalui pelayanan kesehatan yang berkualitas, merata, dan inovatif.</p>
            </article>
            <article class="panel">
                <div class="eyebrow">Tugas utama</div>
                <h2>Meningkatkan derajat kesehatan masyarakat</h2>
                <p>Menyelenggarakan upaya kesehatan promotif, preventif, kuratif, dan rehabilitatif melalui kerja sama lintas bidang dan fasilitas kesehatan.</p>
            </article>
        </div>
    </section>
    <section class="section" id="struktur">
        <div class="container">
            <div class="section-heading"><div><div class="eyebrow">Organisasi</div><h2>Struktur Organisasi</h2></div><p>Ringkasan unit kerja Dinas Kesehatan Kabupaten Ende berdasarkan informasi yang tersedia.</p></div>
            <div class="card-grid">
                @foreach ([
                    ['Sekretariat', 'Umum dan kepegawaian, keuangan, serta perencanaan.'],
                    ['Bidang Kesehatan Masyarakat', 'Kesehatan keluarga dan gizi, promosi kesehatan, serta kesehatan lingkungan.'],
                    ['Bidang Pencegahan dan Pengendalian Penyakit', 'Surveilans dan imunisasi, pengendalian penyakit menular, penyakit tidak menular, dan kesehatan jiwa.'],
                    ['Bidang Pelayanan Kesehatan', 'Pelayanan kesehatan primer dan rujukan, mutu pelayanan, serta akreditasi.'],
                    ['Bidang Sumber Daya Kesehatan', 'Kefarmasian, alat kesehatan, perbekalan, dan sumber daya manusia kesehatan.'],
                    ['UPTD', 'Puskesmas dan Laboratorium Kesehatan Daerah.'],
                ] as [$title, $description])
                    <article class="card"><span class="icon-box" aria-hidden="true">✚</span><h3>{{ $title }}</h3><p>{{ $description }}</p></article>
                @endforeach
            </div>
        </div>
    </section>
    <section class="section section-tint">
        <div class="container">
            <div class="section-heading"><div><div class="eyebrow">Nilai dasar</div><h2>Pelayanan dengan integritas</h2></div></div>
            <div class="stats-grid">
                @foreach (['Profesionalisme', 'Integritas', 'Kepedulian', 'Inovasi', 'Kerja Sama', 'Keadilan', 'Komitmen'] as $value)
                    <div class="stat-card"><strong>{{ $value }}</strong><span>Nilai dasar pelayanan</span></div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
