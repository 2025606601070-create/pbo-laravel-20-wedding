# NURFIF.W.O — Wedding Organizer & Vendor Management System

Aplikasi manajemen wedding organizer untuk project PBO Laravel 1–14.
Admin aplikasi: **NURUL AFIFAH**.

## Teknologi
- PHP 8.0+
- Laravel 9.x
- MySQL / MariaDB
- Bootstrap 5 (CDN)

> Paket ini adalah source-code overlay. Buat project Laravel 9 terlebih dahulu, lalu salin folder `app`, `database`, `resources`, `routes`, dan `tests` dari paket ini ke project Laravel tersebut.

## Instalasi XAMPP (PHP 8.0.30)
Laravel 9 dipilih agar sesuai dengan PHP 8.0.30 yang terdeteksi pada XAMPP sebelumnya.
1. Jalankan Apache dan MySQL dari XAMPP.
2. Buka terminal pada `C:\xampp\htdocs`.
3. Buat project: `composer create-project laravel/laravel:^9.0 nurfif-wo`
4. Salin isi folder paket ini ke folder `nurfif-wo`, setujui penggabungan folder.
5. Buka `app/Http/Kernel.php`, tambahkan alias `'admin' => \\App\\Http\\Middleware\\AdminMiddleware::class,` ke array `$routeMiddleware` (contoh ada di `app/Http/Kernel.php.instructions.txt`).
6. Buat database MySQL bernama `nurfif_wo`.
7. Atur `.env`: `DB_DATABASE=nurfif_wo`, `DB_USERNAME=root`, `DB_PASSWORD=`.
8. Jalankan
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
9. Buka `http://127.0.0.1:8000`.

## Akun awal
- Admin: `admin@nurfifwo.test`
- Password: `password`
- Nama admin: **NURUL AFIFAH**

Segera ganti password setelah login. Akun User dapat dibuat melalui registrasi yang dapat ditambahkan sesuai kebutuhan kelas.

## Fitur
- Login/logout dan role Admin/User.
- Dashboard statistik.
- CRUD calon pengantin, paket, vendor, booking, checklist, dan pembayaran.
- Relasi Eloquent, pencarian/filter, laporan pembayaran.
- Fitur khas: checklist persiapan pernikahan berdasarkan booking.
- Validasi input dan custom business exception.

## Pemetaan 14 Materi PBO
| Materi | Implementasi |
|---|---|
| Class & Object | `app/Domain/Wedding/CoupleProfile.php`, `WeddingBooking.php`, `PaymentRecord.php`, `VendorProfile.php`, `ChecklistTask.php` |
| Property & Method | Property dan method pada seluruh class domain |
| Constructor & Destructor | `CoupleProfile::__construct()` dan `__destruct()` |
| Encapsulation | Property private/protected + getter/setter |
| Inheritance | `WeddingPackage` diturunkan ke `IntimateWedding` dan `GrandBallroomWedding` |
| Polymorphism | Override `calculateBasePrice()` pada kedua child class |
| Abstraction | `WeddingPackage` abstract |
| Interface | `ChecklistInterface` diimplementasikan `ChecklistTask` |
| Static, Final, Trait | `WeddingRules::minimumDeposit()`, `final` method, `Has rupiah formatting` trait |
| Exception | `InvalidWeddingBookingException` dan try-catch pada service |
| Relasi objek & DB | Model Eloquent pada `app/Models` dan migration |
| MVC & Service Layer | `OrganizerController`, `WeddingManagementService`, routes, models, views |
| Testing | `tests/Feature/WeddingDashboardTest.php` |
| Publikasi | README, GitHub, commit bertahap, video demo (dikerjakan mahasiswa) |

## Struktur database
`users`, `couples`, `wedding_packages`, `vendors`, `bookings`, `event_tasks`, `payments`.
Relasi utama: Couple hasMany Booking; WeddingPackage hasMany Booking; Booking hasMany EventTask dan Payment; Vendor belongsToMany Booking.

## GitHub 
Nama repository: `pbo-laravel-20-wedding`.


## Catatan pengembangan
Paket ini merupakan fondasi project praktikum. Uji semua alur di komputer sendiri, lengkapi screenshot, identitas NPM/kelas, link video YouTube, dan sesuaikan tampilan serta kebutuhan  sebelum publikasi.
