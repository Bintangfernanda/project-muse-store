@extends('layouts.store')

@section('title', $product['name'].' — Muse Store')

@section('content')
    <main class="page-shell product-page">
        <div class="product-detail">
            <div class="product-gallery">
                @foreach ($product['photos'] as $index => $photo)
                    <img src="{{ $photo }}" alt="{{ $product['name'] }} tampak {{ $index + 1 }}" class="{{ $index === 0 ? 'gallery-main' : '' }}">
                @endforeach
            </div>
            <section class="product-detail-info">
                <p class="eyebrow">{{ $product['category'] }} / {{ $product['label'] ?: 'Koleksi' }}</p>
                <h1>{{ $product['name'] }}</h1>
                <p class="detail-rating">
                    <span class="star-rating">{{ $product['review_count'] > 0 ? str_repeat('★', (int) round($product['rating_average'])).str_repeat('☆', 5 - (int) round($product['rating_average'])) : '☆☆☆☆☆' }}</span>
                    {{ number_format($product['rating_average'], 1, ',', '.') }} · {{ $product['review_count'] }} ulasan
                </p>
                <div class="detail-price">
                    @if (isset($product['original_price']))
                        <del>Rp{{ number_format($product['original_price'], 0, ',', '.') }}</del>
                    @endif
                    <strong>Rp{{ number_format($product['price'], 0, ',', '.') }}</strong>
                </div>
                <p class="stock-status"><span></span> Stok tersedia · {{ $product['stock'] }} pasang</p>
                <p class="detail-description">{{ $product['description'] }}</p>

                <form action="{{ route('cart.add', $product['id']) }}" method="POST">
                    @csrf
                    <fieldset class="option-group">
                        <legend>Pilih ukuran</legend>
                        <div class="size-options">
                            @foreach ($product['sizes'] as $size)
                                <label>
                                    <input type="radio" name="size" value="{{ $size }}" @checked($loop->first)>
                                    <span>{{ $size }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <fieldset class="option-group">
                        <legend>Pilih warna</legend>
                        <div class="color-options">
                            @foreach ($product['colors'] as $color)
                                <label>
                                    <input type="radio" name="color" value="{{ $color }}" @checked($loop->first)>
                                    <span>{{ $color }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <button class="button button-dark button-full" type="submit">
                        Tambah ke Keranjang <span aria-hidden="true">+</span>
                    </button>
                </form>

                <details class="size-guide">
                    <summary>Lihat panduan ukuran</summary>
                    <p>Ukur panjang telapak kaki dari tumit hingga ujung jari terpanjang saat berdiri.</p>
                    <div class="size-table-wrap">
                        <table>
                            <thead><tr><th>Ukuran</th><th>Panjang kaki (perkiraan)</th></tr></thead>
                            <tbody>
                                <tr><td>35</td><td>22 cm</td></tr>
                                <tr><td>36</td><td>22,5 cm</td></tr>
                                <tr><td>37</td><td>23 cm</td></tr>
                                <tr><td>38</td><td>23,5 cm</td></tr>
                                <tr><td>39</td><td>24 cm</td></tr>
                                <tr><td>40</td><td>24,5 cm</td></tr>
                                <tr><td>41</td><td>25 cm</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <small>Ukuran dapat berbeda antar model. Jika berada di antara dua ukuran, pertimbangkan ukuran yang lebih besar.</small>
                </details>

                <dl class="material-details">
                    <div><dt>Material</dt><dd>{{ $product['material'] }}</dd></div>
                    <div><dt>Gaya</dt><dd>{{ $product['category'] }} · {{ $product['color'] }}</dd></div>
                </dl>
            </section>
        </div>

        <section class="review-section">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Pengalaman pelanggan</p>
                    <h2>Rating & ulasan.</h2>
                </div>
            </div>
            @if ($canReview)
                <form class="review-form" action="{{ route('product.review', $product['id']) }}" method="POST">
                    @csrf
                    <label>
                        Rating
                        <select name="rating" required>
                            @for ($rating = 5; $rating >= 1; $rating--)
                                <option value="{{ $rating }}">{{ $rating }} bintang</option>
                            @endfor
                        </select>
                    </label>
                    <label>
                        Komentar
                        <textarea name="comment" rows="4" minlength="3" maxlength="1000" required placeholder="Ceritakan pengalamanmu..."></textarea>
                    </label>
                    <button class="button button-dark" type="submit">Kirim ulasan</button>
                </form>
            @else
                <p class="review-notice">Ulasan dapat ditulis setelah produk ini dibeli pada pesananmu.</p>
            @endif

            @forelse ($reviews as $review)
                <article class="review-card">
                    <strong>{{ str_repeat('★', $review['rating']) }}{{ str_repeat('☆', 5 - $review['rating']) }}</strong>
                    <p>{{ $review['comment'] }}</p>
                </article>
            @empty
                <p class="review-empty">Belum ada ulasan untuk produk ini.</p>
            @endforelse
        </section>
    </main>
@endsection
