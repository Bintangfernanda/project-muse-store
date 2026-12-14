<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StoreController extends Controller
{
    private const CATEGORIES = ['Semua', 'Ballet Flats', 'Mary Jane', 'Loafers'];

    private const CATEGORY_HIGHLIGHTS = [
        [
            'name' => 'Ballet Flats',
            'description' => 'Siluet klasik dan manis',
            'image' => 'https://images.unsplash.com/photo-1758542988664-49951c5b1999?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'name' => 'Mary Jane',
            'description' => 'Sentuhan feminin yang timeless',
            'image' => 'https://images.unsplash.com/photo-1720604083961-88336789791e?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'name' => 'Loafers',
            'description' => 'Rapi untuk gaya sehari-hari',
            'image' => 'https://images.unsplash.com/photo-1632748914020-941675839f2a?auto=format&fit=crop&w=900&q=85',
        ],
    ];

    private const PRODUCTS = [
        [
            'id' => 1,
            'name' => 'Ballet Classic Mesh',
            'category' => 'Ballet Flats',
            'color' => 'Black / Mesh',
            'price' => 489000,
            'image' => 'https://images.unsplash.com/photo-1758542988664-49951c5b1999?auto=format&fit=crop&w=900&q=85',
            'label' => 'Terlaris',
            'featured' => 'best',
            'stock' => 18,
            'material' => 'Mesh premium, leather lining, rubber outsole',
            'description' => 'Ballet flat klasik dengan detail mesh elegan dan bantalan lembut untuk aktivitas sepanjang hari.',
            'sizes' => ['36', '37', '38', '39', '40'],
            'colors' => ['Black', 'Warm Gray'],
            'photos' => [
                'https://images.unsplash.com/photo-1758542988664-49951c5b1999?auto=format&fit=crop&w=1200&q=90',
                'https://images.unsplash.com/photo-1712512343634-f64161d3daa6?auto=format&fit=crop&w=1200&q=90',
            ],
        ],
        [
            'id' => 2,
            'name' => 'Mary Jane Soft',
            'category' => 'Mary Jane',
            'color' => 'Nude / Classic',
            'price' => 559000,
            'image' => 'https://images.unsplash.com/photo-1720604083961-88336789791e?auto=format&fit=crop&w=900&q=85',
            'label' => 'Favorit',
            'featured' => 'new',
            'stock' => 12,
            'material' => 'Satin premium, leather insole, synthetic outsole',
            'description' => 'Mary Jane modern dengan tali anggun dan bentuk yang mengikuti alur kaki.',
            'sizes' => ['35', '36', '37', '38', '39'],
            'colors' => ['Burgundy', 'White', 'Black'],
            'photos' => [
                'https://images.unsplash.com/photo-1720604083961-88336789791e?auto=format&fit=crop&w=1200&q=90',
                'https://images.unsplash.com/photo-1632748914020-941675839f2a?auto=format&fit=crop&w=1200&q=90',
            ],
        ],
        [
            'id' => 3,
            'name' => 'Loafer Amora',
            'category' => 'Loafers',
            'color' => 'Butter Yellow',
            'price' => 629000,
            'image' => 'https://images.unsplash.com/photo-1632748914020-941675839f2a?auto=format&fit=crop&w=900&q=85',
            'label' => 'Baru',
            'featured' => 'sale',
            'original_price' => 749000,
            'stock' => 8,
            'material' => 'Soft leather, microfiber lining, flexible rubber sole',
            'description' => 'Loafer feminin dengan siluet bersih, mudah dipadukan untuk kerja maupun acara santai.',
            'sizes' => ['36', '37', '38', '39', '40', '41'],
            'colors' => ['Burgundy', 'Warm Gray'],
            'photos' => [
                'https://images.unsplash.com/photo-1632748914020-941675839f2a?auto=format&fit=crop&w=1200&q=90',
                'https://images.unsplash.com/photo-1758542988664-49951c5b1999?auto=format&fit=crop&w=1200&q=90',
            ],
        ],
        [
            'id' => 4,
            'name' => 'Ballet Pointed',
            'category' => 'Ballet Flats',
            'color' => 'Black / Minimal',
            'price' => 529000,
            'image' => 'https://images.unsplash.com/photo-1712512343634-f64161d3daa6?auto=format&fit=crop&w=900&q=85',
            'label' => '',
            'featured' => 'best',
            'stock' => 20,
            'material' => 'Premium faux leather, cushioned insole, rubber outsole',
            'description' => 'Ballet pointed minimalis dengan ujung runcing yang memperpanjang tampilan kaki.',
            'sizes' => ['36', '37', '38', '39', '40'],
            'colors' => ['Black', 'White'],
            'photos' => [
                'https://images.unsplash.com/photo-1712512343634-f64161d3daa6?auto=format&fit=crop&w=1200&q=90',
                'https://images.unsplash.com/photo-1720604083961-88336789791e?auto=format&fit=crop&w=1200&q=90',
            ],
        ],
    ];

    private const SHIPPING_METHODS = [
        'jne_reg' => [
            'name' => 'JNE REG',
            'price' => 18000,
            'estimate' => '2–4 hari kerja',
        ],
        'jnt_ez' => [
            'name' => 'J&T Express EZ',
            'price' => 20000,
            'estimate' => '2–3 hari kerja',
        ],
        'sicepat_reg' => [
            'name' => 'SiCepat REG',
            'price' => 19000,
            'estimate' => '1–3 hari kerja',
        ],
        'pos_reg' => [
            'name' => 'Pos Indonesia REG',
            'price' => 15000,
            'estimate' => '2–5 hari kerja',
        ],
    ];

    private const PAYMENT_METHODS = [
        'bank_transfer' => 'Transfer bank (simulasi)',
        'ewallet' => 'E-wallet (simulasi)',
        'cod' => 'Bayar di tempat (COD)',
    ];

    public function index(Request $request): View
    {
        $category = $request->query('category', 'Semua');
        abort_unless(in_array($category, self::CATEGORIES, true), 404);

        $search = $request->query('search', '');
        abort_unless(is_string($search), 404);
        $search = mb_substr(trim($search), 0, 100);
        $searchTerm = mb_strtolower($search);

        $products = array_values(array_filter(
            self::PRODUCTS,
            fn (array $product): bool => ($category === 'Semua' || $product['category'] === $category)
                && ($searchTerm === '' || str_contains(
                    mb_strtolower($product['name'].' '.$product['category'].' '.$product['color']),
                    $searchTerm,
                )),
        ));
        return view('store', [
            'categories' => self::CATEGORIES,
            'categoryHighlights' => self::CATEGORY_HIGHLIGHTS,
            'category' => $category,
            'search' => $search,
            'products' => $this->withReviewSummaries($products, $request),
            'featuredProducts' => $this->withReviewSummaries($products, $request),
            'wishlist' => $request->session()->get('wishlist', []),
        ]);
    }

    public function wishlist(Request $request): View
    {
        $wishlistIds = $request->session()->get('wishlist', []);
        $products = array_values(array_filter(
            self::PRODUCTS,
            fn (array $product): bool => in_array($product['id'], $wishlistIds, true),
        ));

        return view('wishlist.index', [
            'products' => $this->withReviewSummaries($products, $request),
        ]);
    }

    public function toggleWishlist(Request $request, int $product): RedirectResponse
    {
        abort_if($this->findProduct($product) === null, 404);

        $wishlist = $request->session()->get('wishlist', []);

        if (in_array($product, $wishlist, true)) {
            $wishlist = array_values(array_diff($wishlist, [$product]));
            $notice = 'Produk dihapus dari wishlist.';
        } else {
            $wishlist[] = $product;
            $notice = 'Produk ditambahkan ke wishlist.';
        }

        $request->session()->put('wishlist', $wishlist);

        return back()->with('notice', $notice);
    }

    public function show(Request $request, int $product): View
    {
        $item = $this->findProduct($product);
        abort_if($item === null, 404);

        $reviews = $request->session()->get("reviews.$product", []);

        return view('product.show', [
            'product' => $this->withReviewSummaries([$item], $request)[0],
            'reviews' => $reviews,
            'canReview' => $this->customerPurchasedProduct($request, $product),
        ]);
    }

    public function addToCart(Request $request, int $product): RedirectResponse
    {
        $item = $this->findProduct($product);
        abort_if($item === null, 404);

        $validated = $request->validate([
            'size' => ['nullable', 'in:35,36,37,38,39,40,41'],
            'color' => ['nullable', 'string', 'max:30'],
        ]);

        $cart = $request->session()->get('cart', []);
        $quantity = (int) ($cart[$product] ?? 0);

        if ($quantity >= 99) {
            return back()->with('notice', 'Maksimum 99 item untuk satu produk.');
        }

        $cart[$product] = $quantity + 1;
        $request->session()->put('cart', $cart);
        $options = $request->session()->get('cart_options', []);
        $options[$product] = [
            'size' => $validated['size'] ?? $item['sizes'][0],
            'color' => $validated['color'] ?? $item['colors'][0],
        ];
        $request->session()->put('cart_options', $options);

        return back()->with('notice', $item['name'].' ditambahkan ke keranjang');
    }

    public function submitReview(Request $request, int $product): RedirectResponse
    {
        $item = $this->findProduct($product);
        abort_if($item === null, 404);
        abort_unless($this->customerPurchasedProduct($request, $product), 403);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $reviews = $request->session()->get("reviews.$product", []);
        $reviews[] = [
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'],
            'created_at' => now()->toIso8601String(),
        ];
        $request->session()->put("reviews.$product", $reviews);

        return back()->with('notice', 'Ulasanmu berhasil ditambahkan.');
    }

    public function orderHistory(Request $request): View
    {
        return view('orders.index', [
            'orders' => array_reverse($request->session()->get('orders', [])),
        ]);
    }

    public function cart(Request $request): View
    {
        $items = $this->cartItems($request);

        return view('cart.index', [
            'items' => $items,
            'subtotal' => array_sum(array_column($items, 'lineTotal')),
        ]);
    }

    public function updateCart(Request $request, int $product): RedirectResponse
    {
        abort_if($this->findProduct($product) === null, 404);
        abort_unless($request->session()->has("cart.$product"), 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = $request->session()->get('cart', []);
        $cart[$product] = (int) $validated['quantity'];
        $request->session()->put('cart', $cart);

        return back()->with('notice', 'Jumlah produk diperbarui');
    }

    public function removeFromCart(Request $request, int $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        abort_unless(array_key_exists($product, $cart), 404);

        unset($cart[$product]);
        $request->session()->put('cart', $cart);

        return back()->with('notice', 'Produk dihapus dari keranjang');
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $items = $this->cartItems($request);

        if ($items === []) {
            return redirect()->route('cart.index')->with('notice', 'Keranjang masih kosong.');
        }

        $shippingCode = $request->query('shipping', 'jne_reg');
        abort_unless(is_string($shippingCode) && array_key_exists($shippingCode, self::SHIPPING_METHODS), 404);
        $shipping = self::SHIPPING_METHODS[$shippingCode];
        $subtotal = array_sum(array_column($items, 'lineTotal'));

        return view('checkout.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shippingCode' => $shippingCode,
            'shippingMethods' => self::SHIPPING_METHODS,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping['price'],
            'paymentMethods' => self::PAYMENT_METHODS,
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $items = $this->cartItems($request);

        if ($items === []) {
            return redirect()->route('cart.index')->with('notice', 'Keranjang masih kosong.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:2000'],
            'payment_method' => ['required', 'in:bank_transfer,ewallet,cod'],
            'shipping_method' => ['required', 'in:jne_reg,jnt_ez,sicepat_reg,pos_reg'],
        ]);

        $orderNumber = 'DEMO-'.Str::upper(Str::random(8));
        $subtotal = array_sum(array_column($items, 'lineTotal'));
        $shipping = self::SHIPPING_METHODS[$validated['shipping_method']];

        $request->session()->put('last_order', [
            'number' => $orderNumber,
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping['price'],
            'payment_method' => self::PAYMENT_METHODS[$validated['payment_method']],
            'created_at' => now()->toIso8601String(),
            'payment_status' => 'Menunggu pembayaran',
            'shipping_status' => 'Pesanan diproses',
        ]);
        $orders = $request->session()->get('orders', []);
        $newOrder = $request->session()->get('last_order');
        $orders[] = $newOrder;
        $request->session()->put('orders', $orders);
        $request->session()->forget('cart');
        $request->session()->forget('cart_options');

        return redirect()->route('checkout.success', ['order' => $orderNumber]);
    }

    public function orderConfirmation(Request $request, string $order): View
    {
        $lastOrder = $request->session()->get('last_order');
        $storedNumber = is_array($lastOrder) ? ($lastOrder['number'] ?? null) : null;
        abort_unless(is_string($storedNumber) && hash_equals($storedNumber, $order), 404);

        return view('checkout.success', ['order' => $lastOrder]);
    }

    private function customerPurchasedProduct(Request $request, int $productId): bool
    {
        foreach ($request->session()->get('orders', []) as $order) {
            foreach (($order['items'] ?? []) as $item) {
                if (($item['id'] ?? null) === $productId) {
                    return true;
                }
            }
        }

        return false;
    }

    private function withReviewSummaries(array $products, Request $request): array
    {
        return array_map(function (array $product) use ($request): array {
            $reviews = $request->session()->get("reviews.{$product['id']}", []);
            $reviewCount = count($reviews);

            return [
                ...$product,
                'review_count' => $reviewCount,
                'rating_average' => $reviewCount > 0
                    ? array_sum(array_column($reviews, 'rating')) / $reviewCount
                    : 0,
            ];
        }, $products);
    }

    private function cartItems(Request $request): array
    {
        $cart = $request->session()->get('cart', []);
        $options = $request->session()->get('cart_options', []);
        $items = [];

        foreach (self::PRODUCTS as $product) {
            $quantity = (int) ($cart[$product['id']] ?? 0);

            if ($quantity < 1) {
                continue;
            }

            $items[] = [
                ...$product,
                'quantity' => $quantity,
                'lineTotal' => $product['price'] * $quantity,
                'selected_size' => $options[$product['id']]['size'] ?? $product['sizes'][0],
                'selected_color' => $options[$product['id']]['color'] ?? $product['colors'][0],
            ];
        }

        return $items;
    }

    private function findProduct(int $id): ?array
    {
        foreach (self::PRODUCTS as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }
}
