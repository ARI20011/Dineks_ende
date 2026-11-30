@extends('layouts.site')

@section('title', 'Direktori Puskesmas')
@section('description', 'Direktori fasilitas kesehatan dan Puskesmas di 21 kecamatan Kabupaten Ende.')
@section('breadcrumb', 'Layanan & Faskes · Direktori Puskesmas')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="eyebrow">Fasilitas kesehatan tingkat pertama</div>
            <h1>Direktori 28 Puskesmas Kabupaten Ende</h1>
            <p>Informasi fasilitas kesehatan yang melayani warga di 21 kecamatan. Konfirmasikan alamat, nomor telepon, dan jam layanan langsung ke fasilitas sebelum berkunjung.</p>
            <div class="stats-grid">
                <div class="stat-card"><span>Jaringan Puskesmas</span><strong>28</strong></div>
                <div class="stat-card"><span>Kecamatan</span><strong>21</strong></div>
                <div class="stat-card"><span>Rumah sakit pemerintah</span><strong>2</strong></div>
                <div class="stat-card"><span>Layanan darurat</span><strong>119</strong></div>
            </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="section-heading"><div><div class="eyebrow">Cari fasilitas</div><h2>Fasilitas Kesehatan di Kabupaten Ende</h2></div><p>Daftar berikut memuat fasilitas yang namanya tersedia. Data alamat, kontak, jadwal dokter, dan koordinat perlu dikonfirmasi sebelum dipublikasikan.</p></div>
            <div class="filter-panel">
                <label>Cari fasilitas<input id="facility-search" type="search" placeholder="Ketik nama Puskesmas atau rumah sakit..." aria-label="Cari fasilitas kesehatan"></label>
                <label>Jenis fasilitas<select id="facility-type" aria-label="Pilih jenis fasilitas"><option value="">Semua jenis fasilitas</option><option value="puskesmas">Puskesmas</option><option value="rumah-sakit">Rumah sakit pemerintah</option></select></label>
                <button class="button button-outline" id="facility-reset" type="button">Atur ulang</button>
            </div>
            <p id="facility-count" aria-live="polite" style="color: var(--muted); font-size: 10px">Menampilkan 27 fasilitas yang tercantum.</p>
            <div class="notice">Data nama yang tersedia saat ini baru mencakup 25 dari 28 Puskesmas; tiga nama dan rincian kontak/koordinat belum diberikan. Daftar ini perlu dikonfirmasi dan dilengkapi oleh Dinas Kesehatan.</div>
            <div class="facility-grid" style="margin-top: 17px">
                @foreach ([
                    'Kota Ende', 'Kota Ratu', 'Rukun Lima', 'Onekore', 'Ahmad Yani', 'Rewarangga',
                    'Nangapanda', 'Ria Raja', 'Ndetundora', 'Maukaro', 'Detusoko', 'Saga',
                    'Welamosa', 'Wolowaru', 'Wolojita', 'Kelimutu', 'Maubasa', 'Watuneso',
                    'Maurole', 'Kotabaru', 'Watunggere', 'Ngalupolo', 'Roga', 'Mukusaki', 'Ndona',
                ] as $facility)
                    <article class="facility-card" data-facility-type="puskesmas">
                        <span class="tag">Puskesmas</span>
                        <h3>Puskesmas {{ $facility }}</h3>
                        <p>Wilayah: Kabupaten Ende, Nusa Tenggara Timur</p>
                        <div class="facility-tags"><span>Layanan kesehatan dasar</span><span>Kontak perlu dikonfirmasi</span></div>
                        <button class="button button-outline" type="button" data-facility-map-search="Puskesmas {{ $facility }}">Cek lokasi</button>
                    </article>
                @endforeach
                @foreach (['RSUD Ende', 'RS Pratama Tanali'] as $facility)
                    <article class="facility-card" data-facility-type="rumah-sakit">
                        <span class="tag">Rumah sakit pemerintah</span>
                        <h3>{{ $facility }}</h3>
                        <p>Wilayah: Kabupaten Ende, Nusa Tenggara Timur</p>
                        <div class="facility-tags"><span>Informasi layanan resmi</span></div>
                        <button class="button button-outline" type="button" data-facility-map-search="{{ $facility }}">Cek lokasi</button>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    <section class="section section-tint">
        <div class="container split">
            <div>
                <div class="eyebrow">Sebaran geografis</div>
                <h2 id="facility-map-heading">Peta fasilitas kesehatan</h2>
                <p class="lead">Pilih “Cek lokasi” pada kartu Puskesmas atau rumah sakit untuk melihat lokasi pencarian di Google Maps.</p>
                <a class="button button-outline" id="facility-map-link" href="https://www.google.com/maps/search/?api=1&amp;query=Kabupaten%20Ende%2C%20Nusa%20Tenggara%20Timur" target="_blank" rel="noopener noreferrer">Buka di Google Maps ↗</a>
            </div>
            <div class="map-panel">
                <iframe
                    id="facility-map"
                    title="Peta fasilitas kesehatan Kabupaten Ende di Google Maps"
                    src="https://www.google.com/maps?q=Kabupaten%20Ende%2C%20Nusa%20Tenggara%20Timur&amp;output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
                <span class="map-label" id="facility-map-label" aria-live="polite">Kabupaten Ende · Nusa Tenggara Timur</span>
            </div>
        </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const facilitySearch = document.querySelector('#facility-search');
        const facilityType = document.querySelector('#facility-type');
        const facilityCards = [...document.querySelectorAll('.facility-card')];
        const facilityCount = document.querySelector('#facility-count');
        const facilityMap = document.querySelector('#facility-map');
        const facilityMapLabel = document.querySelector('#facility-map-label');
        const facilityMapHeading = document.querySelector('#facility-map-heading');
        const facilityMapLink = document.querySelector('#facility-map-link');

        function filterFacilities() {
            const searchTerm = facilitySearch.value.trim().toLocaleLowerCase('id');
            let visibleCount = 0;

            facilityCards.forEach((card) => {
                const matchesSearch = card.textContent.toLocaleLowerCase('id').includes(searchTerm);
                const matchesType = facilityType.value === '' || facilityType.value === card.dataset.facilityType;
                const isVisible = matchesSearch && matchesType;

                card.hidden = !isVisible;
                visibleCount += isVisible ? 1 : 0;
            });

            facilityCount.textContent = `Menampilkan ${visibleCount} fasilitas yang cocok.`;
        }

        facilitySearch.addEventListener('input', filterFacilities);
        facilityType.addEventListener('change', filterFacilities);
        document.querySelector('#facility-reset').addEventListener('click', () => {
            facilitySearch.value = '';
            facilityType.value = '';
            filterFacilities();
        });

        document.querySelectorAll('[data-facility-map-search]').forEach((button) => {
            button.addEventListener('click', () => {
                const facilityName = button.dataset.facilityMapSearch;
                const mapQuery = `${facilityName}, Kabupaten Ende, Nusa Tenggara Timur`;
                const encodedQuery = encodeURIComponent(mapQuery);

                facilityMap.src = `https://www.google.com/maps?q=${encodedQuery}&output=embed`;
                facilityMap.title = `Peta ${facilityName} di Google Maps`;
                facilityMapLabel.textContent = mapQuery;
                facilityMapHeading.textContent = `Lokasi ${facilityName}`;
                facilityMapLink.href = `https://www.google.com/maps/search/?api=1&query=${encodedQuery}`;
                facilityMap.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });
    </script>
@endpush
