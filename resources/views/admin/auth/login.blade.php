@extends('admin.layout')

@section('title', 'Masuk Admin / Staf')

@section('content')
    <section class="admin-login-card">
        <div class="eyebrow">Area internal</div>
        <h1>Masuk Admin / Staf</h1>
        <p>Gunakan username dan password akun Dinas Kesehatan yang sudah terdaftar.</p>
        <form class="admin-form" method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <div class="admin-field">
                <label for="username">Username</label>
                <input class="admin-input" id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" maxlength="50" required autofocus>
                @error('username')<span class="admin-error">{{ $message }}</span>@enderror
            </div>
            <div class="admin-field">
                <label for="password">Password</label>
                <input class="admin-input" id="password" name="password" type="password" autocomplete="current-password" required>
                @error('password')<span class="admin-error">{{ $message }}</span>@enderror
            </div>
            <button class="admin-button admin-button-primary" type="submit">Masuk ke Dashboard</button>
        </form>
        <p style="margin:18px 0 0"><a href="{{ route('home') }}">← Kembali ke situs publik</a></p>
    </section>
@endsection
