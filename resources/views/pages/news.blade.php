@extends('layouts.site')

@section('title', 'Berita dan Edukasi')
@section('description', 'Informasi dan edukasi kesehatan masyarakat Kabupaten Ende.')
@section('breadcrumb', 'Berita & Edukasi')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="eyebrow">Informasi kesehatan</div>
            <h1>Berita &amp; Edukasi Kesehatan Ende</h1>
            <p>Informasi, edukasi, dan kabar layanan kesehatan masyarakat Kabupaten Ende.</p>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="filter-panel">
                <label>Cari informasi<input id="news-search" type="search" placeholder="Cari berita atau topik kesehatan..." aria-label="Cari berita"></label>
                <label>Kategori<select id="news-category" aria-label="Filter kategori berita"><option value="">Semua kategori</option><option value="Pelayanan">Pelayanan</option><option value="Edukasi keluarga">Edukasi kesehatan</option><option value="Kesehatan masyarakat">Program</option></select></label>
            </div>
            <p id="news-count" aria-live="polite" style="color: var(--muted); font-size: 10px">Menampilkan 3 informasi.</p>
            <div class="card-grid" id="news-grid">
                @foreach ([
                    ['news-family.jpg', 'Edukasi keluarga', 'Dinkes Ende Perkuat Edukasi Kesehatan Keluarga', 'Informasi pola hidup bersih dan sehat untuk keluarga dan masyarakat.'],
                    ['news-clinic.jpg', 'Pelayanan', 'Penguatan Layanan Kesehatan di Puskesmas', 'Kolaborasi tenaga kesehatan untuk pelayanan yang makin dekat dan berkualitas.'],
                    ['news-community.jpg', 'Kesehatan masyarakat', 'Ajak Warga Jaga Kesehatan Ibu dan Anak', 'Pemantauan tumbuh kembang dan edukasi kesehatan dimulai dari keluarga.'],
                ] as [$image, $category, $title, $description])
                    <article class="card" data-news-category="{{ $category }}" style="padding: 0; overflow: hidden">
                        <img src="{{ route('images.show', ['image' => $image]) }}" alt="{{ $category }}" style="width: 100%; height: 180px; object-fit: cover">
                        <div style="padding: 16px"><span class="tag">{{ $category }}</span><h3 style="margin-top: 10px">{{ $title }}</h3><p>{{ $description }}</p><span class="text-link">Informasi · Dinas Kesehatan Ende</span></div>
                    </article>
                @endforeach
            </div>
            <p class="notice" style="margin-top: 17px">Artikel di halaman ini merupakan materi contoh untuk tata letak. Ganti dengan berita resmi yang telah disetujui sebelum dipublikasikan.</p>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const newsSearch = document.querySelector('#news-search');
        const newsCategory = document.querySelector('#news-category');
        const newsCards = [...document.querySelectorAll('[data-news-category]')];
        const newsCount = document.querySelector('#news-count');

        function filterNews() {
            const searchTerm = newsSearch.value.trim().toLocaleLowerCase('id');
            let visibleCount = 0;

            newsCards.forEach((card) => {
                const matchesSearch = card.textContent.toLocaleLowerCase('id').includes(searchTerm);
                const matchesCategory = newsCategory.value === '' || newsCategory.value === card.dataset.newsCategory;
                const isVisible = matchesSearch && matchesCategory;

                card.hidden = !isVisible;
                visibleCount += isVisible ? 1 : 0;
            });

            newsCount.textContent = `Menampilkan ${visibleCount} informasi.`;
        }

        newsSearch.addEventListener('input', filterNews);
        newsCategory.addEventListener('change', filterNews);
    </script>
@endpush
