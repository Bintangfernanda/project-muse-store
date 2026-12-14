@extends('layouts.store')

@section('title', 'Riwayat Pesanan — Muse Store')

@section('content')
    <main class="page-shell">
        <div class="page-heading">
            <p class="eyebrow">Akun / Pesanan</p>
            <h1>Riwayat pesanan</h1>
        </div>

        @if ($orders === [])
            <section class="empty-cart">
                <h2>Belum ada pesanan.</h2>
                <p>Pesanan demo yang berhasil dibuat akan muncul di halaman ini.</p>
                <a class="button button-dark" href="{{ route('store.index') }}">Belanja sekarang</a>
            </section>
        @else
            <div class="order-list">
                @foreach ($orders as $order)
                    <article class="order-card">
                        <div class="order-card-head">
                            <div>
                                <p class="eyebrow">{{ $order['number'] }}</p>
                                <strong>Rp{{ number_format($order['total'], 0, ',', '.') }}</strong>
                            </div>
                            <div class="order-statuses">
                                <span>{{ $order['payment_status'] ?? 'Menunggu pembayaran' }}</span>
                                <span>{{ $order['shipping_status'] ?? 'Pesanan diproses' }}</span>
                            </div>
                        </div>
                        @foreach ($order['items'] as $item)
                            <div class="checkout-item">
                                <img src="{{ $item['image'] }}" alt="">
                                <div>
                                    <strong>{{ $item['name'] }}</strong>
                                    <span>{{ $item['quantity'] }} × Rp{{ number_format($item['price'], 0, ',', '.') }}</span>
                                </div>
                                <b>Rp{{ number_format($item['lineTotal'], 0, ',', '.') }}</b>
                            </div>
                        @endforeach
                        <a class="text-link" href="{{ route('checkout.success', $order['number']) }}">Lihat detail pesanan ↗</a>
                    </article>
                @endforeach
            </div>
        @endif
    </main>
@endsection
