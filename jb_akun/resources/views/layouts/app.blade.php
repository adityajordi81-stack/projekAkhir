<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#11111b">
    <meta name="description" content="Temukan akun game impianmu di Lootify. Pilihan akun game dari seller terpercaya, transparan, dan mudah dicari.">
    <title>@yield('title', 'Lootify — Marketplace Akun Game')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">
</head>
<body>
    <div class="announcement">
        <span class="announcement-dot"></span>
        Marketplace akun game pilihan komunitas
        <span class="announcement-separator">•</span>
        Main lebih seru, mulai dari sini
    </div>

    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('marketplace.index') }}" aria-label="Lootify, ke halaman utama">
                <span class="brand-mark">L</span>
                <span>lootify<span class="brand-period">.</span></span>
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a class="nav-link {{ request()->routeIs('marketplace.index') ? 'is-active' : '' }}" href="{{ route('marketplace.index') }}">Jelajahi</a>
                <a class="nav-link" href="{{ route('marketplace.index') }}#akun">Akun game</a>
                <a class="nav-link" href="{{ route('marketplace.index') }}#cara-aman">Cara aman</a>
            </nav>
            <a class="button button-outline header-action" href="{{ route('marketplace.index') }}#akun">
                Mulai jelajahi
            </a>
            <button class="mobile-menu-button" type="button" aria-label="Buka navigasi" aria-expanded="false">
                <span></span><span></span>
            </button>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <a class="brand footer-brand" href="{{ route('marketplace.index') }}">
                <span class="brand-mark">L</span>
                <span>lootify<span class="brand-period">.</span></span>
            </a>
            <p>Tempat akun game menemukan pemain barunya.</p>
            <span class="footer-copyright">© {{ date('Y') }} Lootify. Main dengan bijak.</span>
        </div>
    </footer>
    <script>
        const menuButton = document.querySelector('.mobile-menu-button');
        const navigation = document.querySelector('.main-nav');

        menuButton?.addEventListener('click', () => {
            const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isExpanded));
            navigation.classList.toggle('is-open', !isExpanded);
        });
    </script>
</body>
</html>
