@extends('layouts.site')

@section('title', 'Dokumen dan Publikasi')
@section('description', 'Informasi dokumen dan publikasi resmi Dinas Kesehatan Kabupaten Ende.')
@section('breadcrumb', 'Data & Dokumen')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="eyebrow">Transparansi informasi publik</div>
            <h1>Dokumen &amp; Publikasi Kesehatan</h1>
            <p>Ruang informasi untuk dokumen, pedoman, formulir, dan publikasi kesehatan Kabupaten Ende.</p>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="section-heading"><div><div class="eyebrow">Pusat unduhan</div><h2>Dokumen dan Formulir</h2></div><p>File resmi akan tersedia di sini setelah diunggah dan diverifikasi oleh pengelola.</p></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Nama dokumen</th><th>Kategori</th><th>Format</th><th>Status</th></tr></thead>
                    <tbody>
                        <tr><td>Profil Kesehatan Kabupaten Ende</td><td>Data kesehatan</td><td>PDF</td><td><span class="tag">Menunggu unggahan resmi</span></td></tr>
                        <tr><td>Standar Pelayanan Perizinan SIP/SIK</td><td>Pelayanan publik</td><td>PDF</td><td><span class="tag">Menunggu unggahan resmi</span></td></tr>
                        <tr><td>Formulir Persyaratan Perizinan Nakes</td><td>Formulir layanan</td><td>PDF</td><td><span class="tag">Menunggu unggahan resmi</span></td></tr>
                        <tr><td>Peraturan dan Pedoman Kesehatan</td><td>Regulasi</td><td>PDF</td><td><span class="tag">Menunggu unggahan resmi</span></td></tr>
                    </tbody>
                </table>
            </div>
            <p class="notice" style="margin-top: 15px">Dokumen contoh belum menyediakan berkas unduhan. Publikasikan hanya dokumen yang telah diverifikasi dan mendapat persetujuan.</p>
        </div>
    </section>
@endsection
