@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="admin-heading">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Selamat datang, {{ auth()->user()->nama }}. Peran Anda: {{ str_replace('_', ' ', auth()->user()->role) }}.</p>
        </div>
    </div>

    @can('manage-admin')
        <section class="admin-grid" aria-label="Ringkasan data portal">
            @foreach ($counts as $item)
                <article class="admin-card">
                    <span class="admin-stat-label">{{ $item['label'] }}</span>
                    <strong class="admin-stat-value">{{ number_format($item['count'], 0, ',', '.') }}</strong>
                </article>
            @endforeach
        </section>

        <section class="admin-module-grid" aria-label="Modul pengelolaan">
            @foreach ($resources as $resourceKey => $resourceDefinition)
                <a class="admin-module-card" href="{{ route('admin.resources.index', ['resource' => $resourceKey]) }}">
                    <strong>{{ $resourceDefinition['title'] }}</strong>
                    <span>Kelola, tambah, ubah, dan hapus data →</span>
                </a>
            @endforeach
        </section>
    @else
        <section class="admin-panel">
            <h2 style="margin-top:0">Akses staf</h2>
            <p>Akun Anda berhasil masuk. Untuk sementara, pengelolaan penuh hanya tersedia bagi Super Admin. Hubungi administrator jika membutuhkan akses modul tertentu.</p>
        </section>
    @endcan
@endsection
