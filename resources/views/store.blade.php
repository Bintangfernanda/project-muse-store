@extends('layouts.store')

@section('title', 'Muse Store — Flat shoes wanita')

@section('content')
    <main>
        <section class="hero" id="koleksi">
            <div class="hero-copy">
                <p class="eyebrow">MUSE STORE / FLAT SHOES WANITA</p>
                <h1>Anggun melangkah,<br>nyaman seharian.</h1>
                <p class="hero-description">
                    Flat shoes wanita yang ringan dan mudah dipadukan, dari agenda santai sampai hari yang panjang.
                </p>
                <a class="button button-dark" href="#produk">
                    Jelajahi koleksi <span aria-hidden="true">↗</span>
                </a>
                <div class="hero-note">
                    <span class="note-line"></span>
                    Sentuhan feminin, nyaman di setiap langkah.
                </div>
            </div>
            <div class="hero-visual">
                <img
                    src="https://images.unsplash.com/photo-1720604083961-88336789791e?auto=format&fit=crop&w=1400&q=90"
                    alt="Pilihan flat shoes wanita untuk tampilan sehari-hari"
                >
                <div class="image-caption">
                    <span>01 / 04</span>
                    <span>Gaya feminin, nyaman setiap hari</span>
                </div>
            </div>
        </section>

        <section class="benefits" id="tentang" aria-label="Keunggulan toko">
            <p>Ringan dan nyaman</p>
            <span aria-hidden="true">✳</span>
            <p>Detail feminin</p>
            <span aria-hidden="true">✳</span>
            <p>Mudah dipadukan</p>
        </section>

        <section class="featured-section" id="unggulan">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Pilihan teratas</p>
                    <h2>Produk unggulan.</h2>
                </div>
                <div class="featured-tabs" aria-label="Kategori produk unggulan">
                    <span class="is-active">Best Seller</span>
                    <span>Produk Baru</span>
                    <span>Promo</span>
                </div>
            </div>
            <div class="featured-grid">
                @foreach ($featuredProducts as $product)
                    <article class="featured-card">
                        <a href="{{ route('product.show', $product['id']) }}" class="featured-image">
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                            @if ($product['featured'] === 'sale')
                                <span class="sale-label">SALE</span>
                            @elseif ($product['featured'] === 'new')
                                <span class="product-label">BARU</span>
                            @else
                                <span class="product-label">BEST SELLER</span>
                            @endif
                        </a>
                        <div class="featured-info">
                            <p>{{ $product['category'] }}</p>
                            <h3><a href="{{ route('product.show', $product['id']) }}">{{ $product['name'] }}</a></h3>
                            <div class="product-rating">
                                <span class="star-rating" aria-label="Rating {{ number_format($product['rating_average'], 1, ',', '.') }} dari 5">
                                    {{ str_repeat('★', (int) round($product['rating_average'])).str_repeat('☆', 5 - (int) round($product['rating_average'])) }}
                                </span>
                                <span>{{ $product['review_count'] }} ulasan</span>
                            </div>
                            <div>
                                @if (isset($product['original_price']))
                                    <del>Rp{{ number_format($product['original_price'], 0, ',', '.') }}</del>
                                @endif
                                <strong>Rp{{ number_format($product['price'], 0, ',', '.') }}</strong>
                            </div>
                            <div class="featured-actions">
                                <a class="small-product-link" href="{{ route('product.show', $product['id']) }}">Lihat produk</a>
                                <form action="{{ route('cart.add', $product['id']) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="size" value="{{ $product['sizes'][0] }}">
                                    <input type="hidden" name="color" value="{{ $product['colors'][0] }}">
                                    <button class="quick-add" type="submit" aria-label="Tambah {{ $product['name'] }} ke keranjang">+</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="trust-section" aria-labelledby="trust-heading">
            <p class="eyebrow">Dibuat untuk langkahmu</p>
            <h2 id="trust-heading">Why Choose Muse Store?</h2>
            <div class="trust-grid">
                <article>
                    <span aria-hidden="true">♡</span>
                    <h3>Desain feminin</h3>
                    <p>Siluet yang mudah dipadukan untuk berbagai suasana.</p>
                </article>
                <article>
                    <span aria-hidden="true">⌁</span>
                    <h3>Detail produk jelas</h3>
                    <p>Informasi material, warna, dan ukuran tersedia sebelum membeli.</p>
                </article>
                <article>
                    <span aria-hidden="true">✓</span>
                    <h3>Pilihan ukuran terbantu</h3>
                    <p>Panduan ukuran membantu menemukan fit yang lebih pas.</p>
                </article>
                <article>
                    <span aria-hidden="true">↗</span>
                    <h3>Pesanan terpantau</h3>
                    <p>Lihat status pesanan dan pembayaran dari riwayat pesanan.</p>
                </article>
            </div>
        </section>

        <section class="category-showcase" id="kategori">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Shop by category</p>
                    <h2>Gaya yang terasa seperti kamu.</h2>
                </div>
            </div>
            <div class="category-grid">
                @foreach ($categoryHighlights as $highlight)
                    <a
                        class="category-card"
                        href="{{ route('store.index', ['category' => $highlight['name']]) }}"
                    >
                        <img src="{{ $highlight['image'] }}" alt="{{ $highlight['name'] }} untuk wanita">
                        <span class="category-card-copy">
                            <strong>{{ $highlight['name'] }}</strong>
                            <small>{{ $highlight['description'] }}</small>
                        </span>
                        <span class="category-arrow" aria-hidden="true">↗</span>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="products-section" id="produk">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Koleksi Muse Store</p>
                    <h2>Flat shoes favorit.</h2>
                </div>
                <a class="text-link" href="{{ route('store.index') }}">
                    Lihat semua <span aria-hidden="true">↗</span>
                </a>
            </div>

            <nav class="filters" aria-label="Filter kategori produk">
                @foreach ($categories as $filter)
                    <a
                        class="filter-button{{ $category === $filter ? ' is-active' : '' }}"
                        href="{{ route('store.index', array_filter([
                            'category' => $filter === 'Semua' ? null : $filter,
                            'search' => $search !== '' ? $search : null,
                        ])) }}"
                        @if ($category === $filter) aria-current="page" @endif
                    >{{ $filter }}</a>
                @endforeach
            </nav>

            <div class="catalog-toolbar">
                <form class="product-search" action="{{ route('store.index') }}" method="GET" id="product-search">
                    @if ($category !== 'Semua')
                        <input type="hidden" name="category" value="{{ $category }}">
                    @endif
                    <label class="sr-only" for="search">Cari flat shoes</label>
                    <input
                        id="search"
                        name="search"
                        type="search"
                        value="{{ $search }}"
                        maxlength="100"
                        placeholder="Cari model atau warna..."
                    >
                    <button type="submit" aria-label="Cari produk">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="10.8" cy="10.8" r="6.8"></circle>
                            <path d="m16 16 4.5 4.5"></path>
                        </svg>
                    </button>
                </form>
                @if ($search !== '')
                    <a class="clear-search" href="{{ route('store.index', $category === 'Semua' ? [] : ['category' => $category]) }}">
                        Hapus pencarian
                    </a>
                @endif
            </div>

            @if ($products === [])
                <p class="empty-search">Belum ada flat shoes yang cocok. Coba kata kunci lain.</p>
            @else
                <div class="product-grid">
                    @foreach ($products as $product)
                        <article class="product-card">
                            <a class="product-image" href="{{ route('product.show', $product['id']) }}">
                                <img src="{{ $product['image'] }}" alt="Flat shoes wanita {{ $product['name'] }}">
                                @if ($product['label'])
                                    <span class="product-label">{{ $product['label'] }}</span>
                                @endif
                            </a>
                            <div class="product-info">
                                <div>
                                    <p class="product-category">{{ $product['category'] }}</p>
                                    <h3><a href="{{ route('product.show', $product['id']) }}">{{ $product['name'] }}</a></h3>
                                    <div class="product-rating">
                                        <span class="star-rating" aria-label="Rating {{ number_format($product['rating_average'], 1, ',', '.') }} dari 5">
                                            {{ str_repeat('★', (int) round($product['rating_average'])).str_repeat('☆', 5 - (int) round($product['rating_average'])) }}
                                        </span>
                                        <span>{{ $product['review_count'] }} ulasan</span>
                                    </div>
                                    <div class="product-swatches" aria-label="Pilihan warna">
                                        @foreach ($product['colors'] as $color)
                                            <span class="color-swatch color-swatch-{{ str_replace(' ', '-', strtolower($color)) }}" title="{{ $color }}" aria-label="{{ $color }}"></span>
                                        @endforeach
                                    </div>
                                    <p class="available-sizes">Ukuran {{ $product['sizes'][0] }}–{{ $product['sizes'][count($product['sizes']) - 1] }}</p>
                                </div>
                                <p class="product-price">
                                    Rp{{ number_format($product['price'], 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="product-card-actions">
                                <a class="add-button" href="{{ route('product.show', $product['id']) }}">Lihat produk</a>
                                <form action="{{ route('cart.add', $product['id']) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="size" value="{{ $product['sizes'][0] }}">
                                    <input type="hidden" name="color" value="{{ $product['colors'][0] }}">
                                    <button class="add-button quick-add-button" type="submit">Tambah <span aria-hidden="true">+</span></button>
                                </form>
                            </div>
                            <form class="wishlist-form" action="{{ route('wishlist.toggle', $product['id']) }}" method="POST">
                                @csrf
                                <button type="submit" class="wishlist-button" aria-label="{{ in_array($product['id'], $wishlist, true) ? 'Hapus '.$product['name'].' dari wishlist' : 'Simpan '.$product['name'].' ke wishlist' }}">
                                    {{ in_array($product['id'], $wishlist, true) ? '♥' : '♡' }}
                                </button>
                            </form>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
@endsection
