@extends('admin.layout')

@section('title', ($record ? 'Ubah ' : 'Tambah ').$definition['title'])

@section('content')
    <div class="admin-heading">
        <div>
            <h1>{{ $record ? 'Ubah' : 'Tambah' }} {{ $definition['title'] }}</h1>
            <p>Isi kolom yang diperlukan, lalu simpan perubahan.</p>
        </div>
        <a class="admin-button" href="{{ route('admin.resources.index', ['resource' => $resource]) }}">Kembali</a>
    </div>

    <form class="admin-panel admin-form" method="POST" enctype="multipart/form-data" action="{{ $record ? route('admin.resources.update', ['resource' => $resource, 'id' => $record['id']]) : route('admin.resources.store', ['resource' => $resource]) }}">
        @csrf
        @if ($record)
            @method('PUT')
        @endif

        @foreach ($definition['fields'] as $name => $field)
            @php
                $column = $field['column'] ?? $name;
                $value = old($name, data_get($record, $column, $field['default'] ?? ''));
                if ($field['type'] === 'datetime-local' && is_string($value) && $value !== '') {
                    $value = str_replace(' ', 'T', substr($value, 0, 16));
                }
            @endphp
            <div class="admin-field">
                <label for="{{ $name }}">{{ $field['label'] }}</label>
                @if ($field['type'] === 'textarea')
                    <textarea class="admin-input" id="{{ $name }}" name="{{ $name }}" rows="5" @required(in_array('required', $field['rules'], true))>{{ $value }}</textarea>
                @elseif ($field['type'] === 'select' || $field['type'] === 'relation')
                    <select class="admin-input" id="{{ $name }}" name="{{ $name }}" @required(in_array('required', $field['rules'], true))>
                        @if ($field['type'] === 'relation')
                            @if (in_array('nullable', $field['rules'], true))
                                <option value="">Tidak dipilih</option>
                            @endif
                            @foreach ($options[$name] as $option)
                                <option value="{{ $option['id'] }}" @selected((string) $value === (string) $option['id'])>{{ $option['label'] }}</option>
                            @endforeach
                        @else
                            @foreach ($field['options'] as $optionValue => $optionLabel)
                                <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                            @endforeach
                        @endif
                    </select>
                @elseif ($field['type'] === 'checkbox')
                    <label><input id="{{ $name }}" name="{{ $name }}" type="checkbox" value="1" @checked((bool) $value)> {{ $field['label'] }}</label>
                @elseif ($field['type'] === 'file')
                    @if ($record && ! empty($record[$column]))
                        <a href="{{ route('admin.resources.download', ['resource' => $resource, 'id' => $record['id']]) }}">Berkas saat ini</a>
                    @endif
                    <input class="admin-input" id="{{ $name }}" name="{{ $name }}" type="file" @required(! $record && in_array('required', $field['rules'], true))>
                @else
                    <input
                        class="admin-input"
                        id="{{ $name }}"
                        name="{{ $name }}"
                        type="{{ $field['type'] }}"
                        value="{{ $field['type'] === 'password' ? '' : $value }}"
                        @if (isset($field['step'])) step="{{ $field['step'] }}" @endif
                        @if ($field['type'] === 'password' && $record) placeholder="Kosongkan jika tidak ingin mengganti password" @endif
                        @required(! ($record && $field['type'] === 'password') && in_array('required', $field['rules'], true))
                    >
                @endif
                @error($name)<span class="admin-error">{{ $message }}</span>@enderror
            </div>
        @endforeach

        <div class="admin-actions">
            <button class="admin-button admin-button-primary" type="submit">Simpan</button>
            <a class="admin-button" href="{{ route('admin.resources.index', ['resource' => $resource]) }}">Batal</a>
        </div>
    </form>
@endsection
