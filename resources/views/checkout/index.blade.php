@extends('layouts.store')

@section('title', 'Checkout demo — Muse Store')

@section('content')
    <main class="page-shell">
        <div class="page-heading">
            <p class="eyebrow">Satu langkah lagi</p>
            <h1>Checkout</h1>
            <p>Isi detail penerima, pilih kurir, lalu pilih pembayaran simulasi.</p>
        </div>

        <div class="checkout-note" role="note">
            <strong>Mode demo:</strong> pembayaran ini tidak memproses uang sungguhan dan tidak terhubung ke payment gateway.
        </div>

        @if ($errors->any())
            <div class="form-errors" role="alert">
                <p>Periksa kembali data checkout:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="checkout-layout">
            <div class="checkout-flow">
                <form class="shipping-form" action="{{ route('checkout.index') }}" method="GET">
                    <section class="form-section">
                        <h2>Pilih kurir</h2>
                        <p class="shipping-demo-note">
                            Ongkir di bawah adalah estimasi demo tetap, bukan tarif real-time dari kurir.
                        </p>
                        <div class="shipping-options">
                            @foreach ($shippingMethods as $code => $method)
                                <label class="shipping-choice">
                                    <input
                                        type="radio"
                                        name="shipping"
                                        value="{{ $code }}"
                                        @checked($shippingCode === $code)
                                        required
                                    >
                                    <span>
                                        <strong>{{ $method['name'] }}</strong>
                                        <small>{{ $method['estimate'] }}</small>
                                    </span>
                                    <b>Rp{{ number_format($method['price'], 0, ',', '.') }}</b>
                                </label>
                            @endforeach
                        </div>
                        <button class="button button-outline button-full" type="submit">Terapkan kurir</button>
                    </section>
                </form>

            <form class="checkout-form" action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <input type="hidden" name="shipping_method" value="{{ old('shipping_method', $shippingCode) }}">
                <section class="form-section">
                    <h2>Detail penerima</h2>
                    <div class="form-grid">
                        <label class="field" for="customer-name">
                            Nama lengkap
                            <input id="customer-name" name="customer_name" type="text" value="{{ old('customer_name') }}" autocomplete="name" maxlength="120" required>
                        </label>
                        <label class="field" for="customer-email">
                            Email
                            <input id="customer-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="254" required>
                        </label>
                        <label class="field" for="customer-phone">
                            Nomor telepon
                            <input id="customer-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="30" required>
                        </label>
                        <label class="field field-wide" for="customer-address">
                            Alamat pengiriman
                            <textarea id="customer-address" name="address" rows="4" autocomplete="street-address" maxlength="2000" required>{{ old('address') }}</textarea>
                        </label>
                    </div>
                </section>

                <section class="form-section">
                    <h2>Metode pembayaran</h2>
                    <div class="payment-options">
                        @foreach ($paymentMethods as $value => $label)
                            <label class="payment-choice">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="{{ $value }}"
                                    @checked(old('payment_method', 'bank_transfer') === $value)
                                    required
                                >
                                <span>
                                    <strong>{{ $label }}</strong>
                                    <small>
                                        @if ($value === 'cod')
                                            Simulasi bayar saat pesanan diterima.
                                        @else
                                            Alur konfirmasi pembayaran hanya simulasi.
                                        @endif
                                    </small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </section>

                <button class="button button-dark button-full" type="submit">
                    Buat pesanan demo <span aria-hidden="true">↗</span>
                </button>
            </form>
            </div>

            <aside class="summary-card checkout-summary">
                <h2>Pesananmu</h2>
                @foreach ($items as $item)
                    <div class="checkout-item">
                        <img src="{{ $item['image'] }}" alt="">
                        <div>
                            <strong>{{ $item['name'] }}</strong>
                            <span>{{ $item['quantity'] }} × Rp{{ number_format($item['price'], 0, ',', '.') }}</span>
                        </div>
                        <b>Rp{{ number_format($item['lineTotal'], 0, ',', '.') }}</b>
                    </div>
                @endforeach
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span>Pengiriman</span>
                    <span>{{ $shipping['name'] }}</span>
                </div>
                <div class="summary-row">
                    <span>Ongkir · {{ $shipping['estimate'] }}</span>
                    <span>Rp{{ number_format($shipping['price'], 0, ',', '.') }}</span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </aside>
        </div>
    </main>
@endsection
