@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
    <section class="login-wrap">
        <div class="login-art">
            <div class="eyebrow">SELAMAT DATANG DI E-SUARA</div>
            <h1>Suaramu punya<br><span>arti.</span></h1>
            <p>Masuk untuk ikut menentukan siapa yang akan memimpin IT Clubmu.</p>
            <div class="login-decoration">“</div><small>ONE STUDENT. ONE VOICE. ONE FUTURE.</small>
        </div>
        <div class="login-panel">
            <div class="eyebrow">AKUN PEMILIH</div>
            <h2>Masuk ke akunmu</h2>
            <p class="login-sub">Masukkan NISN dan nama lengkap sebagai password.</p>
            <form class="demo-form" action="{{ route('login.store') }}" method="POST">
                @csrf
                <label for="nis">NISN</label><input id="nis" name="nis" value="{{ old('nis') }}"
                    inputmode="numeric" autocomplete="username" placeholder="Masukkan NISN" required>
                @error('nis')
                    <small role="alert">{{ $message }}</small>
                @enderror
                <label for="password">Nama Lengkap sebagai Password</label>
                <div class="password-field"><input id="password" type="password" name="password"
                        autocomplete="current-password" placeholder="Masukkan nama lengkap" required><button type="button"
                        id="togglePassword">Lihat</button></div>
                <button class="btn btn-primary login-submit" type="submit">Masuk <span>→</span></button>
            </form>
            <div class="login-help"><span>ⓘ</span> Kesulitan masuk? Hubungi panitia pemilihan atau admin sekolah.</div>
        </div>
    </section>
@endsection
