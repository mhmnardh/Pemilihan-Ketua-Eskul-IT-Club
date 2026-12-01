<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Voting Eskul') · IT Club</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/evoting.css') }}">
</head>

<body>
    <div class="site-shell">
        <header class="topbar">
            <a class="brand" href="{{ url('/') }}">
                <img class="brand-logo" src="{{ asset('images/it-club-logo.jpeg') }}" alt="Logo Eskul IT Club">
                <span><strong>IT Club<span class="brand-dot">.</span></strong><small>E-VOTING
                        EKSTRAKURIKULER</small></span>
            </a>
            <nav class="main-nav">
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                <a class="{{ request()->routeIs('candidates.*') ? 'active' : '' }}"
                    href="{{ route('candidates.index') }}">Kandidat</a>
                <a class="{{ request()->routeIs('results.*') ? 'active' : '' }}"
                    href="{{ route('results.index') }}">Hasil</a>
            </nav>
            @auth
                <div class="hero-actions">
                    @if (auth()->user()->is_admin)
                        <a class="btn btn-outline btn-small" href="{{ route('admin.index') }}">Admin</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-dark btn-small" type="submit">Keluar <span>↗</span></button>
                    </form>
                </div>
            @else
                <a class="btn btn-dark btn-small" href="{{ route('login') }}">Masuk <span>↗</span></a>
            @endauth
        </header>

        <main>
            @if (session('status'))
                <div class="login-help" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="login-help" role="alert">{{ $errors->first() }}</div>
            @endif
            @yield('content')
        </main>

        <footer class="footer">
            <div class="brand footer-brand"><img class="brand-logo" src="{{ asset('images/it-club-logo.jpeg') }}"
                    alt="Logo Eskul IT Club"><span><strong>IT Club<span
                            class="brand-dot">.</span></strong><small>E-VOTING EKSTRAKURIKULER</small></span></div>
            <p>Suaramu menentukan arah IT Club. Pilih dengan bijak.</p>
            <span class="footer-copy">© {{ date('Y') }} Eskul IT Club</span>
        </footer>
    </div>
    <script src="{{ asset('js/evoting.js') }}"></script>
</body>

</html>
