# Muse Store

Toko flat shoes wanita sederhana menggunakan PHP, Laravel, Blade, dan CSS biasa. Tidak memerlukan Node.js atau build frontend.

## Referensi visual

Terinspirasi dari [Vivi Nici Indonesia](https://vivinici.com/id), terutama susunan kategori visual dan pilihan produk. Foto flat shoes menggunakan gambar Unsplash.

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer

## Menjalankan aplikasi

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan serve
```

Buka `http://127.0.0.1:8000`. Katalog, keranjang, checkout, pilihan kurir, dan chat demo memakai session; database tidak diperlukan. Chat belum terhubung ke admin dan balasannya otomatis. Tarif kurir adalah estimasi demo tetap, bukan tarif real-time. Pilihan pembayaran transfer bank, e-wallet, dan COD hanya simulasi, bukan transaksi sungguhan.

## Pengujian

```powershell
php artisan test
```
