<!-- # E-Suara — Frontend Laravel Blade

Paket ini berisi mockup frontend untuk website pemilihan ketua ekstrakurikuler.

## Isi
- `resources/views/layouts/app.blade.php`
- `resources/views/pages/home.blade.php`
- `resources/views/pages/candidates.blade.php`
- `resources/views/pages/login.blade.php`
- `resources/views/pages/results.blade.php`
- `resources/views/pages/admin.blade.php`
- `public/css/evoting.css`
- `public/js/evoting.js`

## Cara memasang ke Laravel 13
Salin folder `resources` dan `public` ke root project Laravel kamu, gabungkan jika folder sudah ada.

Tambahkan route berikut ke `routes/web.php`:

```php
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home');
Route::view('/kandidat', 'pages.candidates');
Route::view('/login', 'pages.login');
Route::view('/hasil', 'pages.results');
Route::view('/admin', 'pages.admin');
```

Jalankan:
```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Catatan
Ini hanya frontend/demo. Data kandidat, login, voting, hasil, dan dashboard masih berupa data contoh.
Belum ada autentikasi, database, atau penyimpanan suara. Jangan gunakan untuk pemilihan sungguhan sebelum backend dan pengamanan voting selesai.


## Identitas IT Club
Logo yang kamu kirim sudah disimpan sebagai `public/images/it-club-logo.webp` dan dipakai pada navbar serta footer. Tema warna disesuaikan dengan logo: hitam, kuning, teal, merah, dan ungu. -->
