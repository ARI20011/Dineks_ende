@extends('admin.layout')

@section('title', $definition['title'])

@section('content')
    <div class="admin-heading">
        <div>
            <h1>{{ $definition['title'] }}</h1>
            <p>Kelola data modul ini. Pengubahan dan penghapusan dicatat di audit log.</p>
        </div>
        <a class="admin-button admin-button-primary" href="{{ route('admin.resources.create', ['resource' => $resource]) }}">+ Tambah data</a>
    </div>

    <form class="admin-search" method="GET" action="{{ route('admin.resources.index', ['resource' => $resource]) }}">
        <input class="admin-input" type="search" name="search" value="{{ $search }}" placeholder="Cari {{ strtolower($definition['title']) }}..." aria-label="Cari data">
        <button class="admin-button" type="submit">Cari</button>
    </form>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    @foreach ($definition['columns'] as $column)
                        <th>{{ str_replace('_', ' ', $column) }}</th>
                    @endforeach
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $record)
                    <tr>
                        @foreach ($definition['columns'] as $column)
                            <td>
                                @if (in_array($column, ['aktif', 'terbit', 'ugd_24jam', 'wajib'], true))
                                    {{ $record->{$column} ? 'Ya' : 'Tidak' }}
                                @elseif (in_array($column, ['isi', 'catatan'], true))
                                    {{ \Illuminate\Support\Str::limit($record->{$column}, 90) }}
                                @else
                                    {{ $record->{$column} ?? '—' }}
                                @endif
                            </td>
                        @endforeach
                        <td>
                            <div class="admin-actions">
                                @if (! empty($record->file_url) || ! empty($record->gambar))
                                    <a class="admin-button" href="{{ route('admin.resources.download', ['resource' => $resource, 'id' => $record->id]) }}">Berkas</a>
                                @endif
                                <a class="admin-button" href="{{ route('admin.resources.edit', ['resource' => $resource, 'id' => $record->id]) }}">Ubah</a>
                                <form class="admin-inline" method="POST" action="{{ route('admin.resources.destroy', ['resource' => $resource, 'id' => $record->id]) }}" onsubmit="return confirm('Hapus data ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="admin-button admin-button-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($definition['columns']) + 1 }}">Belum ada data untuk ditampilkan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="admin-pagination">{{ $records->links() }}</div>
    </div>
@endsection
