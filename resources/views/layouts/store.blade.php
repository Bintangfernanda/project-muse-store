<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FAF6F2">
    <title>@yield('title', 'Muse Store — Flat shoes wanita')</title>
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}">
</head>
<body>
    <div class="announcement">
        Flat shoes nyaman untuk setiap langkah <span>—</span> Pilih kurir favoritmu
    </div>
    <header class="site-header">
        <a class="wordmark" href="{{ route('store.index') }}" aria-label="Muse Store, beranda">
            Muse <span>Store</span>
        </a>
        <nav class="main-nav" aria-label="Navigasi utama">
            <a href="{{ route('store.index') }}#kategori">Kategori</a>
            <a href="{{ route('store.index') }}#produk">Flat shoes</a>
            <a href="{{ route('store.index') }}#tentang">Tentang</a>
        </nav>
        <div class="header-actions">
            <a class="header-icon wishlist-icon" href="{{ route('wishlist.index') }}" aria-label="Wishlist, {{ count(session('wishlist', [])) }} produk">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20.8 8.7c0 5.2-8.8 10.1-8.8 10.1S3.2 13.9 3.2 8.7A4.2 4.2 0 0 1 12 6.5a4.2 4.2 0 0 1 8.8 2.2Z"></path>
                </svg>
                @if (count(session('wishlist', [])) > 0)
                    <span class="cart-count">{{ count(session('wishlist', [])) }}</span>
                @endif
            </a>
            <a class="header-icon" href="{{ route('store.index') }}#product-search" aria-label="Cari flat shoes">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8"></circle>
                    <path d="m16 16 4.5 4.5"></path>
                </svg>
            </a>
            <a class="header-icon cart-icon" href="{{ route('cart.index') }}" aria-label="Keranjang, {{ array_sum(session('cart', [])) }} item">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 1.9-1.4L22 8H6"></path>
                    <circle cx="10" cy="20" r="1"></circle>
                    <circle cx="18" cy="20" r="1"></circle>
                </svg>
                @if (array_sum(session('cart', [])) > 0)
                    <span class="cart-count">{{ array_sum(session('cart', [])) }}</span>
                @endif
            </a>
        </div>
    </header>

    @yield('content')

    <a class="chat-fab" href="{{ route('chat.index') }}" aria-label="Buka simulasi chat tanya admin">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H6l-3 2v-6a7.5 7.5 0 1 1 17-3.5Z"></path>
            <path d="M8 11h8M8 14h5"></path>
        </svg>
        <span>Tanya produk</span>
    </a>

    <footer class="site-footer" id="akun">
        <a class="wordmark" href="{{ route('store.index') }}" aria-label="Muse Store, beranda">
            Muse <span>Store</span>
        </a>
        <p>Flat shoes wanita untuk setiap langkah.</p>
        <span>© {{ date('Y') }}</span>
    </footer>

    @if (session('notice'))
        <div class="toast" role="status">{{ session('notice') }}</div>
    @endif
</body>
</html>
