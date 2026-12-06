<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Ruang Kayu

Website ini memakai Laravel MVC, Blade, Tailwind CSS, dan MySQL/MariaDB. Buat database `ruang_kayu` di server MySQL/MariaDB, lalu atur `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

Contoh membuat database dan user MariaDB:

```sql
CREATE DATABASE ruang_kayu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'ruang_kayu_user'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD_LOKAL';
GRANT ALL PRIVILEGES ON ruang_kayu.* TO 'ruang_kayu_user'@'localhost';
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan user tersebut, kemudian jalankan:

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. View dipisah ke `resources/views/layouts`, `pages`, `auth`, dan `dashboards`. Model `User` menyimpan akun dan role; controller menangani request; middleware membatasi dashboard berdasarkan role. Login memakai satu form dan logika autentikasi; role dari akun menentukan dashboard tujuan. `/login` adalah URL utama, sementara `/admin/login` dan `/user/login` memakai form serta handler yang sama sebagai alias kompatibilitas.

Skema SQLite lengkap untuk import manual tersedia di `database/schema.sql`. Pilih salah satu: jalankan migration di atas, atau import SQL lalu jalankan `php artisan db:seed`.

Akun admin lokal dibaca dari `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` (jangan commit file ini). Atur nilainya lalu jalankan `php artisan db:seed` untuk memperbarui akun admin yang sudah ada; password otomatis di-hash. Jangan gunakan password development pada deployment publik.

### Pesanan dan pembayaran (mode demo)

Alur: keranjang → checkout (pilih metode: Virtual Account BCA/BNI/Mandiri, QRIS, atau e-wallet GoPay/OVO/DANA) → halaman bayar dengan nomor VA/kode QR dan hitung mundur → tombol **Simulasikan pembayaran berhasil**. Tidak ada uang sungguhan; pembayaran hanya disimulasikan.

- Stok produk langsung dikurangi saat pesanan dibuat (dicadangkan). Jika pesanan dibatalkan (oleh pembeli atau admin) atau melewati batas waktu bayar, stok dikembalikan otomatis, sekali saja.
- Setelah "dibayar", status pembayaran menjadi `paid`, status pesanan otomatis `diproses`, dan pesanan muncul di `/admin/orders` lengkap dengan barang, metode, dan waktu bayar. Admin mengubah status ke `dikirim`/`selesai`, bisa menandai lunas, atau membatalkan pesanan yang belum dibayar.
- Dashboard admin menampilkan omzet hari ini (hanya pesanan lunas), jumlah pesanan menunggu bayar/perlu diproses, pesanan terbaru, dan produk dengan stok menipis.
- Batas waktu bayar: `PAYMENT_EXPIRY_HOURS` (default 24). Pesanan kedaluwarsa dibatalkan oleh `php artisan orders:expire-unpaid` (dijadwalkan tiap menit; jalankan `php artisan schedule:work` saat development) dan juga dicek saat halaman terkait dibuka.
- `PAYMENT_DEMO_MODE=true` mengaktifkan tombol simulasi. **Set `false` bila situs dipakai sungguhan**, karena selama `true` siapa pun bisa "membayar" tanpa membayar. Untuk gateway asli, panggil `OrderPaymentService::markPaid()` dari webhook yang sudah diverifikasi signature-nya.

Ongkir memakai flat-rate dari `SHIPPING_FLAT_RATE` (default Rp25.000).

Katalog mendukung pencarian nama/deskripsi, kategori, jenis kayu, serta batas harga. Gambar utama dan galeri yang diunggah admin otomatis diorientasi, dibatasi maksimal 1200 px, dikompresi menjadi WebP, dan disimpan di `storage/app/public/images`. Detail produk menampilkan spesifikasi serta ulasan; hanya user dengan pesanan berbayar untuk produk tersebut yang dapat mengulas.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
