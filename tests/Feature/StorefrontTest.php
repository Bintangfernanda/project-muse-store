<?php

namespace Tests\Feature;

use Tests\TestCase;

class StorefrontTest extends TestCase
{
    public function test_storefront_displays_products(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Muse Store')
            ->assertSee('Ballet Classic Mesh')
            ->assertSee('Mary Jane Soft')
            ->assertSee('Flat shoes wanita');
    }

    public function test_product_cards_show_real_review_counts_variants_and_actions(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('0 ulasan')
            ->assertSee('Ukuran 36–40')
            ->assertSee('Pilihan warna')
            ->assertSee('Lihat produk')
            ->assertSee('Why Choose Muse Store?');
    }

    public function test_category_filter_only_shows_matching_products(): void
    {
        $this->get('/?category=Ballet%20Flats')
            ->assertOk()
            ->assertSee('Ballet Classic Mesh')
            ->assertSee('Ballet Pointed')
            ->assertDontSee('Mary Jane Soft');
    }

    public function test_storefront_search_matches_product_model_and_color(): void
    {
        $this->get('/?search=mesh')
            ->assertOk()
            ->assertSee('Ballet Classic Mesh')
            ->assertDontSee('Mary Jane Soft');

        $this->get('/?search=butter')
            ->assertOk()
            ->assertSee('Loafer Amora')
            ->assertDontSee('Ballet Pointed');
    }

    public function test_adding_a_product_updates_the_session_cart(): void
    {
        $this->post(route('cart.add', 1))
            ->assertRedirect('/')
            ->assertSessionHas('cart.1', 1)
            ->assertSessionHas('notice', 'Ballet Classic Mesh ditambahkan ke keranjang');

        $this->get('/')
            ->assertOk()
            ->assertSee('aria-label="Keranjang, 1 item"', false);
    }

    public function test_unknown_product_cannot_be_added_to_the_cart(): void
    {
        $this->post(route('cart.add', 999))->assertNotFound();
    }

    public function test_cart_displays_items_and_total(): void
    {
        $this->post(route('cart.add', 1));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Ballet Classic Mesh')
            ->assertSee('Rp489.000')
            ->assertSee('Pilih kurir lalu checkout');
    }

    public function test_cart_quantity_can_be_updated_and_item_removed(): void
    {
        $this->withSession(['cart' => [1 => 1]]);

        $this->put(route('cart.update', 1), ['quantity' => 3])
            ->assertRedirect()
            ->assertSessionHas('cart.1', 3);

        $this->get(route('cart.index'))->assertSee('Rp1.467.000');

        $this->delete(route('cart.remove', 1))
            ->assertRedirect()
            ->assertSessionMissing('cart.1');

        $this->get(route('cart.index'))->assertSee('Keranjangmu masih kosong.');
    }

    public function test_checkout_requires_a_cart_item(): void
    {
        $this->get(route('checkout.index'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('notice', 'Keranjang masih kosong.');
    }

    public function test_checkout_shows_demo_payment_methods(): void
    {
        $this->withSession(['cart' => [1 => 1]])
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Mode demo')
            ->assertSee('Transfer bank (simulasi)')
            ->assertSee('E-wallet (simulasi)')
            ->assertSee('Bayar di tempat (COD)')
            ->assertSee('JNE REG')
            ->assertSee('J&T Express EZ')
            ->assertSee('SiCepat REG')
            ->assertSee('Pos Indonesia REG');
    }

    public function test_selected_courier_updates_the_demo_shipping_total(): void
    {
        $this->withSession(['cart' => [1 => 1]])
            ->get('/checkout?shipping=sicepat_reg')
            ->assertOk()
            ->assertSee('SiCepat REG')
            ->assertSee('Rp19.000')
            ->assertSee('Rp508.000');

        $this->withSession(['cart' => [1 => 1]])
            ->get('/checkout?shipping=unknown')
            ->assertNotFound();
    }

    public function test_demo_checkout_creates_a_receipt_without_processing_payment(): void
    {
        $this->withSession(['cart' => [1 => 2]]);

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Dina',
            'email' => 'dina@example.com',
            'phone' => '08123456789',
            'address' => 'Jalan Melati 10, Jakarta',
            'payment_method' => 'bank_transfer',
            'shipping_method' => 'jnt_ez',
        ]);

        $response->assertRedirect();
        $this->assertStringContainsString('/checkout/success/DEMO-', $response->headers->get('Location'));
        $response->assertSessionHas('last_order.payment_method', 'Transfer bank (simulasi)');
        $response->assertSessionHas('last_order.shipping.name', 'J&T Express EZ');
        $response->assertSessionHas('last_order.total', 998000);
        $response->assertSessionMissing('cart');
        $response->assertSessionMissing('last_order.email');

        $this->get($response->headers->get('Location'))
            ->assertOk()
            ->assertSee('Checkout demo')
            ->assertSee('Tidak ada pembayaran yang diproses atau uang yang ditagihkan.')
            ->assertSee('J&T Express EZ')
            ->assertSee('Rp998.000');
    }

    public function test_invalid_quantity_and_payment_method_are_rejected(): void
    {
        $this->withSession(['cart' => [1 => 1]])
            ->from(route('cart.index'))
            ->put(route('cart.update', 1), ['quantity' => 0])
            ->assertSessionHasErrors('quantity');

        $this->from(route('checkout.index'))
            ->post(route('checkout.store'), [
                'customer_name' => 'Dina',
                'email' => 'dina@example.com',
                'phone' => '08123456789',
                'address' => 'Jalan Melati 10, Jakarta',
                'payment_method' => 'real_gateway',
                'shipping_method' => 'jnt_ez',
            ])
            ->assertSessionHasErrors('payment_method')
            ->assertSessionHas('cart.1', 1);

        $this->from(route('checkout.index'))
            ->post(route('checkout.store'), [
                'customer_name' => 'Dina',
                'email' => 'dina@example.com',
                'phone' => '08123456789',
                'address' => 'Jalan Melati 10, Jakarta',
                'payment_method' => 'bank_transfer',
                'shipping_method' => 'unlisted_courier',
            ])
            ->assertSessionHasErrors('shipping_method')
            ->assertSessionHas('cart.1', 1);
    }

    public function test_product_quantity_cannot_exceed_cart_limit(): void
    {
        $this->withSession(['cart' => [1 => 99]])
            ->post(route('cart.add', 1))
            ->assertSessionHas('cart.1', 99)
            ->assertSessionHas('notice', 'Maksimum 99 item untuk satu produk.');
    }

    public function test_order_confirmation_is_only_available_for_current_session(): void
    {
        $this->get('/checkout/success/DEMO-UNKNOWN')->assertNotFound();
    }

    public function test_product_detail_shows_sizes_colors_stock_material_and_gallery(): void
    {
        $this->get(route('product.show', 1))
            ->assertOk()
            ->assertSee('Ballet Classic Mesh')
            ->assertSee('Stok tersedia')
            ->assertSee('Pilih ukuran')
            ->assertSee('Pilih warna')
            ->assertSee('Lihat panduan ukuran')
            ->assertSee('Panjang kaki (perkiraan)')
            ->assertSee('Mesh premium');
    }

    public function test_wishlist_adds_and_removes_products(): void
    {
        $this->post(route('wishlist.toggle', 1))
            ->assertRedirect()
            ->assertSessionHas('wishlist', [1]);

        $this->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee('Ballet Classic Mesh');

        $this->post(route('wishlist.toggle', 1))
            ->assertRedirect()
            ->assertSessionHas('wishlist', []);

        $this->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee('Wishlist masih kosong.');

        $this->post(route('wishlist.toggle', 999))
            ->assertNotFound()
            ->assertSessionHas('wishlist', []);
    }

    public function test_review_requires_a_purchase_and_order_history_tracks_status(): void
    {
        $this->post(route('product.review', 1), [
            'rating' => 5,
            'comment' => 'Nyaman dipakai.',
        ])->assertForbidden();

        $this->withSession(['cart' => [1 => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Dina',
                'email' => 'dina@example.com',
                'phone' => '08123456789',
                'address' => 'Jalan Melati 10',
                'payment_method' => 'cod',
                'shipping_method' => 'jne_reg',
            ])
            ->assertRedirect();

        $this->post(route('product.review', 1), [
            'rating' => 5,
            'comment' => 'Nyaman dipakai.',
        ])->assertRedirect();

        $this->get(route('product.show', 1))
            ->assertOk()
            ->assertSee('Nyaman dipakai.');

        $this->get('/')
            ->assertOk()
            ->assertSee('1 ulasan')
            ->assertSee('★★★★★');

        $this->get(route('orders.index'))
            ->assertOk()
            ->assertSee('Menunggu pembayaran')
            ->assertSee('Pesanan diproses');
    }

    public function test_chat_page_is_clearly_marked_as_a_simulation(): void
    {
        $this->get(route('chat.index'))
            ->assertOk()
            ->assertSee('Chat simulasi')
            ->assertSee('admin belum terhubung')
            ->assertSee('Muse Store · Simulasi');
    }

    public function test_chat_keeps_the_question_and_simulated_reply_in_the_session(): void
    {
        $this->post(route('chat.send'), ['message' => 'Apakah Ballet Classic Mesh tersedia?'])
            ->assertRedirect(route('chat.index'))
            ->assertSessionHas('support_chat_messages.0.message', 'Apakah Ballet Classic Mesh tersedia?')
            ->assertSessionHas('support_chat_messages.1.sender', 'simulation');

        $this->get(route('chat.index'))
            ->assertOk()
            ->assertSee('Apakah Ballet Classic Mesh tersedia?')
            ->assertSee('admin belum terhubung');
    }

    public function test_chat_rejects_empty_or_oversized_messages(): void
    {
        $this->from(route('chat.index'))
            ->post(route('chat.send'), ['message' => ''])
            ->assertSessionHasErrors('message');

        $this->from(route('chat.index'))
            ->post(route('chat.send'), ['message' => str_repeat('x', 1001)])
            ->assertSessionHasErrors('message');
    }
}
