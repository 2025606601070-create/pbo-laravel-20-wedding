# NURFIF.W.O — Wedding Organizer & Vendor Management

Aplikasi Laravel untuk mengelola layanan wedding organizer: data calon pengantin, paket pernikahan, vendor, booking acara, checklist persiapan, dan pembayaran. Fitur khas aplikasi adalah **checklist persiapan pernikahan per booking** serta aturan minimal DP 30% melalui service/domain logic.

> Repository ini berisi struktur project Laravel 9. Folder `vendor/`, file `.env`, dan `composer.lock` tidak disertakan; dependensi akan dipasang di komputer pengguna dengan Composer.

## Identitas Mahasiswa

- Nama: **Nurul Afifah**
- NPM: **2025606601070**
- Kelas: **3 B**
- Nomor urut/tema: **20 — Wedding Organizer** (pastikan sesuai pembagian resmi dosen).

## Teknologi

- PHP 8.0 atau lebih baru yang kompatibel dengan Laravel 9
- Laravel 9.x
- MySQL/MariaDB (XAMPP)
- Bootstrap 5 melalui CDN

## Fitur

1. Login dan logout.
2. Role `Admin` dan `User`; pengelolaan data dibatasi untuk Admin.
3. Dashboard ringkasan jumlah calon pengantin, paket, vendor, booking, checklist selesai, dan pembayaran terverifikasi.
4. CRUD enam entitas: calon pengantin, paket, vendor, booking, checklist acara, pembayaran.
5. Database tujuh tabel domain ditambah tabel bawaan Laravel.
6. Validasi form dan aturan bisnis minimal DP 30% dari harga paket.
7. Pencarian data melalui kolom pencarian pada halaman pengelolaan.
8. Laporan pembayaran dan total pembayaran terverifikasi.
9. UI responsif berbasis Bootstrap.
10. Fitur pembeda: checklist persiapan pernikahan yang terhubung ke booking dan dapat ditandai selesai.

## Pemetaan 14 Materi PBO

| Materi | Implementasi | Lokasi |
|---|---|---|
| 1–2 Class & Object | `CoupleProfile`, `WeddingBooking`, `PaymentRecord`, `VendorProfile`, `ChecklistTask`, `WeddingPackage` | `app/Domain/Wedding/` |
| 3 Property & Method | Atribut dan method domain | `app/Domain/Wedding/*.php` |
| 4 Constructor & Destructor | `CoupleProfile::__construct()` dan `__destruct()` | `app/Domain/Wedding/CoupleProfile.php` |
| 5 Encapsulation | Properti `private`/`protected` dan getter/setter | `app/Domain/Wedding/` |
| 6 Inheritance | `IntimateWedding` dan `GrandBallroomWedding` mewarisi `WeddingPackage` | `app/Domain/Wedding/` |
| 7 Polymorphism | Kedua child class meng-override `calculateBasePrice()` | `app/Domain/Wedding/` |
| 8 Abstraction | `WeddingPackage` adalah abstract class | `app/Domain/Wedding/WeddingPackage.php` |
| 9 Interface | `ChecklistTask implements ChecklistInterface` | `app/Interfaces/ChecklistInterface.php`, `app/Domain/Wedding/ChecklistTask.php` |
| 10 Static, Final, Trait | `WeddingRules::minimumDeposit()`, method `final getName()`, trait `FormatsRupiah` | `app/Support/WeddingRules.php`, `app/Domain/Wedding/WeddingPackage.php`, `app/Traits/FormatsRupiah.php` |
| 11 Exception Handling | `InvalidWeddingBookingException`, `try-catch` pada service/controller | `app/Exceptions/InvalidWeddingBookingException.php`, `app/Services/WeddingManagementService.php` |
| 12 Relasi objek & DB | Eloquent `hasMany`, `belongsTo`, `belongsToMany` | `app/Models/` dan `database/migrations/` |
| 13 MVC & Service Layer | Route → Controller → Service/domain → Model → Blade | `routes/web.php`, `app/Http/Controllers/`, `app/Services/`, `app/Models/`, `resources/views/` |
| 14 Testing & Publikasi | Test, README, commit Git bertahap, screenshot dan video demo | `tests/`, repository GitHub, bagian publikasi di bawah |

## Struktur database

Tabel domain:
- `couples`
- `wedding_packages`
- `vendors`
- `bookings`
- `booking_vendor` (pivot many-to-many)
- `event_tasks`
- `payments`

Relasi inti:
- Couple `hasMany` Booking; Booking `belongsTo` Couple.
- WeddingPackage `hasMany` Booking; Booking `belongsTo` WeddingPackage.
- Booking `hasMany` EventTask dan Payment.
- Booking `belongsToMany` Vendor melalui `booking_vendor`.

## Instalasi pada XAMPP (Windows)

1. Pastikan PHP CLI yang dipakai Composer adalah PHP 8.0+ dan cocok dengan Laravel 9. Cek dengan `php -v`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Ekstrak ZIP ke `C:\\xampp\\htdocs\\REPOpbo` (atau clone repository GitHub), lalu buka terminal pada folder project tersebut.
4. Pasang dependensi:
   ```bash
   composer install
   ```
5. Buat database MySQL bernama `nurfif_wo` melalui phpMyAdmin.
6. Salin `.env.example` menjadi `.env` jika belum dibuat Composer, lalu atur:
   ```env
   APP_NAME="NURFIF W.O"
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nurfif_wo
   DB_USERNAME=root
   DB_PASSWORD=
   ```
7. Jalankan:
   ```bash
   php artisan key:generate
   php artisan config:clear
   php artisan migrate --seed
   php artisan serve
   ```
8. Buka `http://127.0.0.1:8000/login`.

Jika ada error versi PHP, pastikan `where php` menunjuk ke versi XAMPP yang benar dan Composer memakai versi yang sama. Project ini tidak menyertakan `vendor/`; Composer wajib dijalankan sebelum `php artisan`.

## Akun demo hasil seeder

| Role | Email | Password |
|---|---|---|
| Admin | `admin@nurfifwo.test` | `password` |
| User | `user@nurfifwo.test` | `password` |

Ganti password demo sebelum aplikasi dipublikasikan. Jangan gunakan kredensial demo untuk server publik.

## Pengujian

Jalankan:
```bash
php artisan test
```
Lakukan pengujian manual juga untuk login/logout, akses Admin vs User, CRUD keenam entitas, validasi DP, pencarian, checklist, dan laporan. Simpan screenshot hasil aktual ke folder `docs/screenshots/`. Jangan memasukkan screenshot contoh yang tidak berasal dari aplikasi yang benar-benar berjalan.

## GitHub dan publikasi

Nama repository mengikuti format dosen, misalnya `pbo-laravel-20-wedding`. Repository ini memiliki riwayat commit awal. Lanjutkan commit secara bertahap sesuai progres praktikum yang benar-benar dikerjakan; **jangan membuat commit mundur/palsu untuk mengesankan pekerjaan dilakukan pada tanggal sebelumnya**.

Contoh commit berikutnya:
```bash
git add .
git commit -m "praktikum: lengkapi autentikasi dan role"
git commit -m "praktikum: implementasi domain PBO"
git commit -m "praktikum: tambah service dan aturan DP"
git commit -m "praktikum: lengkapi CRUD dan laporan"
git commit -m "praktikum: dokumentasi dan pengujian"
git push origin main
```
Jalankan `git add` dan `git commit` terpisah setelah setiap bagian benar-benar selesai; contoh di atas adalah pola pesan, bukan instruksi membuat commit kosong.

### Bukti yang wajib dilengkapi mahasiswa sebelum pengumpulan

- [ ] Isi nama, NPM, kelas, dan pastikan nomor tema sesuai pembagian dosen.
- [ ] Tambahkan screenshot aplikasi berjalan ke `docs/screenshots/` dan tautkan pada README.
- [ ] Rekam video demonstrasi login, role, fitur CRUD, relasi, fitur checklist, laporan, serta penjelasan 14 materi PBO.
- [ ] Unggah video ke YouTube dan isi tautannya di bawah.
- [ ] Pastikan repository GitHub dapat diakses dosen.

Link repository: ** https://github.com/2025606601070-create/pbo-laravel-20-wedding.git **

Link video YouTube: **[ISI URL VIDEO DEMONSTRASI]**
