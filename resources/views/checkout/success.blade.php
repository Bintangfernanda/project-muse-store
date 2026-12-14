@extends('layouts.store')

@section('title', 'Pesanan demo dibuat — Muse Store')

@section('content')
    <main class="page-shell">
        <section class="success-panel">
            <span class="success-icon" aria-hidden="true">✓</span>
            <p class="eyebrow">Checkout demo</p>
            <h1>Pesanan berhasil dibuat.</h1>
            <p class="success-disclaimer">
                Ini hanya simulasi. Tidak ada pembayaran yang diproses atau uang yang ditagihkan.
            </p>
            <div class="success-details">
                <div>
                    <span>Nomor pesanan</span>
                    <strong>{{ $order['number'] }}</strong>
                </div>
                <div>
                    <span>Kurir</span>
                    <strong>{{ $order['shipping']['name'] }}</strong>
                </div>
                <div>
                    <span>Metode pembayaran</span>
                    <strong>{{ $order['payment_method'] }}</strong>
                </div>
                <div>
                    <span>Total simulasi</span>
                    <strong>Rp{{ number_format($order['total'], 0, ',', '.') }}</strong>
                </div>
                <div>
                    <span>Status pembayaran</span>
                    <strong>{{ $order['payment_status'] ?? 'Menunggu pembayaran' }}</strong>
                </div>
                <div>
                    <span>Status pengiriman</span>
                    <strong>{{ $order['shipping_status'] ?? 'Pesanan diproses' }}</strong>
                </div>
            </div>
            <p class="success-shipping">
                Estimasi pengiriman {{ $order['shipping']['estimate'] }} · Ongkir Rp{{ number_format($order['shipping']['price'], 0, ',', '.') }} (simulasi).
            </p>
            <div class="success-order-items">
                <h2>Ringkasan produk</h2>
                @foreach ($order['items'] as $item)
                    <div class="summary-row">
                        <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                        <span>Rp{{ number_format($item['lineTotal'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <a class="button button-dark" href="{{ route('store.index') }}">
                Kembali ke toko <span aria-hidden="true">↗</span>
            </a>
        </section>
    </main>
@endsection
