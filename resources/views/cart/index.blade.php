@extends('layouts.store')

@section('title', 'Keranjang — Muse Store')

@section('content')
    <main class="page-shell">
        <div class="page-heading">
            <p class="eyebrow">Pilihanmu</p>
            <h1>Keranjang belanja</h1>
            <p>Periksa kembali flat shoes pilihanmu sebelum memilih kurir dan checkout.</p>
        </div>

        @if ($items === [])
            <section class="empty-cart">
                <span class="empty-cart-icon" aria-hidden="true">＋</span>
                <h2>Keranjangmu masih kosong.</h2>
                <p>Yuk, temukan flat shoes wanita favoritmu untuk menemani setiap langkah.</p>
                <a class="button button-dark" href="{{ route('store.index') }}#produk">
                    Lihat koleksi <span aria-hidden="true">↗</span>
                </a>
            </section>
        @else
            <div class="cart-layout">
                <section class="cart-items" aria-label="Produk di keranjang">
                    @foreach ($items as $item)
                        <article class="cart-item">
                            <img class="cart-item-image" src="{{ $item['image'] }}" alt="Flat shoes wanita {{ $item['name'] }}">
                            <div class="cart-item-details">
                                <p class="product-category">{{ $item['category'] }}</p>
                                <h2>{{ $item['name'] }}</h2>
                                <p class="product-color">{{ $item['color'] }}</p>
                                <p class="product-color">Ukuran {{ $item['selected_size'] }} · {{ $item['selected_color'] }}</p>
                                <p class="cart-item-price">Rp{{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <div class="cart-item-actions">
                                <form class="quantity-form" action="{{ route('cart.update', $item['id']) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <label for="quantity-{{ $item['id'] }}">Jumlah</label>
                                    <div>
                                        <input
                                            id="quantity-{{ $item['id'] }}"
                                            name="quantity"
                                            type="number"
                                            min="1"
                                            max="99"
                                            value="{{ $item['quantity'] }}"
                                            required
                                        >
                                        <button type="submit">Perbarui</button>
                                    </div>
                                </form>
                                <p class="cart-line-total">
                                    Rp{{ number_format($item['lineTotal'], 0, ',', '.') }}
                                </p>
                                <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="remove-button" type="submit">Hapus</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </section>

                <aside class="summary-card">
                    <h2>Ringkasan pesanan</h2>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Pengiriman</span>
                        <span>Pilih di checkout</span>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Subtotal sementara</span>
                        <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <a class="button button-dark button-full" href="{{ route('checkout.index') }}">
                        Pilih kurir lalu checkout <span aria-hidden="true">↗</span>
                    </a>
                    <a class="continue-shopping" href="{{ route('store.index') }}#produk">Lanjut belanja</a>
                </aside>
            </div>
        @endif
    </main>
@endsection
