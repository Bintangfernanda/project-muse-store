@extends('layouts.store')

@section('title', 'Wishlist — Muse Store')

@section('content')
    <main class="page-shell">
        <div class="page-heading">
            <p class="eyebrow">Favoritmu</p>
            <h1>Wishlist</h1>
            <p>Simpan model yang kamu suka dan kembali kapan saja.</p>
        </div>

        @if ($products === [])
            <section class="empty-cart">
                <span class="empty-cart-icon" aria-hidden="true">♡</span>
                <h2>Wishlist masih kosong.</h2>
                <p>Tekan ikon hati pada produk untuk menyimpannya di sini.</p>
                <a class="button button-dark" href="{{ route('store.index') }}#produk">Jelajahi produk</a>
            </section>
        @else
            <div class="wishlist-grid">
                @foreach ($products as $product)
                    <article class="featured-card">
                        <a href="{{ route('product.show', $product['id']) }}" class="featured-image">
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                        </a>
                        <div class="featured-info">
                            <p>{{ $product['category'] }}</p>
                            <h3><a href="{{ route('product.show', $product['id']) }}">{{ $product['name'] }}</a></h3>
                            <div class="product-rating">
                                <span class="star-rating">{{ $product['review_count'] > 0 ? str_repeat('★', (int) round($product['rating_average'])).str_repeat('☆', 5 - (int) round($product['rating_average'])) : '☆☆☆☆☆' }}</span>
                                <span>{{ $product['review_count'] }} ulasan</span>
                            </div>
                            <strong>Rp{{ number_format($product['price'], 0, ',', '.') }}</strong>
                            <div class="featured-actions">
                                <a class="small-product-link" href="{{ route('product.show', $product['id']) }}">Lihat produk</a>
                                <form action="{{ route('wishlist.toggle', $product['id']) }}" method="POST">
                                    @csrf
                                    <button class="quick-add wishlist-remove" type="submit" aria-label="Hapus {{ $product['name'] }} dari wishlist">♥</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>
@endsection
