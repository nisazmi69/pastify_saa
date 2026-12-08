# Pastify — Media Pembelajaran Sejarah Indonesia Kelas XI

**Pastify** adalah aplikasi web pembelajaran **Sejarah Indonesia Kelas XI (Kurikulum Merdeka, Fase F)** berbasis **Laravel 13** dan **MySQL** dengan tampilan responsif (mobile-first) bertema cokelat dan krem klasik.

---

## Tech Stack

- **Backend**: Laravel 13 (`PHP 8.3+`), MySQL
- **Frontend**: Blade + Bootstrap 5.3, Bootstrap Icons, jQuery, DataTables Bootstrap 5, SortableJS (seluruhnya via CDN, tanpa Node.js/Vite) + `public/css/custom.css`
- **Autentikasi**: Manual (`AuthController` untuk login, logout, dan register siswa; tanpa Breeze/Jetstream/Fortify)
- **DataTable**: `yajra/laravel-datatables-oracle`
- **QR Code**: `simplesoftwareio/simple-qrcode` (format SVG, tanpa ketergantungan `gd`)
- **Export Excel**: `maatwebsite/excel`
- **Export PDF**: `barryvdh/laravel-dompdf`

---

## Langkah Setup Lengkap di Laragon (Windows)

1. **Pastikan Lingkungan & Ekstensi PHP Aktif**
   - Gunakan Laragon dengan **PHP 8.3** atau lebih baru dan **Composer**.
   - Aktifkan ekstensi PHP berikut melalui **Laragon > Menu > PHP > Extensions**:
     `gd`, `zip`, `mbstring`, `fileinfo`, `pdo_mysql`, `openssl`, `curl`.
   - Node.js dan npm tidak diperlukan.

2. **Siapkan Project di Direktori Laragon**
   - Letakkan atau clone project ke `C:\laragon\www\pastify`, lalu buka terminal di folder tersebut:
     ```bash
     git clone <url-repository-anda> C:\laragon\www\pastify
     cd C:\laragon\www\pastify
     composer install
     ```

3. **Konfigurasi File `.env` & App Key**
   - Salin `.env.example` menjadi `.env` lalu buat application key:
     ```bash
     copy .env.example .env
     php artisan key:generate
     ```
   - Pastikan pengaturan berikut di `.env`:
     ```env
     APP_NAME=Pastify
     APP_URL=http://pastify.test
     APP_LOCALE=id

     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=pastify
     DB_USERNAME=root
     DB_PASSWORD=
     ```

4. **Buat Database, Migrasi, Seeder, dan Storage Link**
   - Jalankan **Apache/Nginx** dan **MySQL** di Laragon.
   - Buat database bernama `pastify` melalui HeidiSQL, phpMyAdmin, atau klien MySQL bawaan Laragon.
   - Jalankan migrasi sekaligus seeder dan buat symlink storage:
     ```bash
     php artisan migrate:fresh --seed
     php artisan storage:link
     ```

5. **Jalankan Aplikasi**
   - Akses melalui virtual host otomatis Laragon di browser:
     **`http://pastify.test`**

---

## Cara Demo QR Code Lewat HP

Link `.test` hanya berjalan di laptop, sehingga untuk memindai QR Code dari HP:
1. Pastikan laptop dan HP terhubung ke jaringan Wi-Fi yang sama.
2. Cek IP laptop (misalnya `192.168.1.10` melalui `ipconfig`), lalu ubah `APP_URL` di `.env`:
   ```env
   APP_URL=http://192.168.1.10:8000
   ```
3. Jalankan server Artisan agar dapat diakses dari perangkat lain:
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```
4. Buka detail materi atau detail kuis, lalu scan QR Code menggunakan kamera HP.

---

## Akun Demo

| Role | Email | Kata Sandi | Keterangan |
| --- | --- | --- | --- |
| **Guru** | `guru@gmail.com` | `password` | Akses penuh manajemen & hasil siswa |
| **Siswa** | `siswa1@gmail.com` s/d `siswa5@gmail.com` | `password` | Terdaftar di kelas `XI-1` |

> Siswa baru juga dapat mendaftar sendiri di `/register` (otomatis mendapat role `siswa` dan memilih kelas; tidak ada pendaftaran akun guru).

---

## Checklist Demo 9 Syarat Wajib Guru

| No | Syarat Wajib | Bukti Implementasi (File & Halaman) |
| --- | --- | --- |
| **1** | **Minimal 6 tabel database** (Pastify memakai **11 tabel**) | `database/migrations/`: `roles`, `classes`, `users`, `chapters`, `materials`, `quizzes`, `questions`, `attempts`, `attempt_answers`, `game_items`, `game_scores` |
| **2** | **Login (register opsional)** | Manual tanpa starter kit di `app/Http/Controllers/AuthController.php`, view `resources/views/auth/login.blade.php` (`/login`) & `resources/views/auth/register.blade.php` (`/register`) |
| **3** | **Multi-role dengan pembatasan akses lewat middleware** | Middleware `app/Http/Middleware/RoleMiddleware.php` (alias `role` di `bootstrap/app.php`), dipakai di `routes/web.php` (`role:guru` dan `role:siswa`), halaman tolak akses `resources/views/errors/403.blade.php` |
| **4** | **CRUD Data Master** | Khusus guru (tambah, lihat, ubah, hapus dengan modal konfirmasi Bootstrap & Form Request): `StudentController` (`/guru/students`), `SchoolClassController` (`/guru/classes`), `ChapterController` (`/guru/chapters`), `MaterialController` (`/guru/materials`), `QuizController` (`/guru/quizzes`), `QuestionController` (`/guru/quizzes/{quiz}/questions`), `GameItemController` (`/guru/game-items`) |
| **5** | **ORM: CRUD, Filter, Sorting (Eloquent)** | `app/Services/QuizResultQueryService.php` (`with`, `where`, `whereHas`, `whereBetween`, `orderBy`) & `app/Http/Controllers/Guru/ResultController.php`, halaman `/guru/results` (`resources/views/guru/results/index.blade.php`) |
| **6** | **Relasi antar tabel** | Seluruh model di `app/Models/` (`hasMany`, `belongsTo`), termasuk relasi **many-to-many** `User::attemptedQuizzes()` dan `Quiz::users()` melalui tabel pivot `attempts` (`withPivot('score', 'started_at', 'finished_at')`) |
| **7** | **Transaksi antar tabel (`DB::transaction`)** | `app/Services/QuizSubmissionService.php` (method `submit()` menyimpan ke `attempts`, `attempt_answers`, hitung & update `score`, serta rollback otomatis di blok `try/catch`), dipanggil oleh `app/Http/Controllers/Siswa/QuizController.php` saat submit kuis |
| **8** | **Export data (PDF dan Excel)** | Excel: `app/Exports/QuizResultsExport.php` (`/guru/results/export/excel`); PDF: `resources/views/guru/results/pdf.blade.php` (`/guru/results/export/pdf`), keduanya mengikuti filter & sorting aktif dari `/guru/results` |
| **9** | **Package tambahan: QRCode dan DataTable** | **QR Code (SVG)**: `app/Services/QrCodeService.php` (`simplesoftwareio/simple-qrcode`), tampil/download/cetak di halaman detail materi (`/guru/materials/{id}`, `/siswa/materials/{id}`) & detail kuis (`/guru/quizzes/{id}`, `/siswa/quizzes/{id}`). **DataTables**: `yajra/laravel-datatables-oracle` (`DataTables::of`) di semua tabel master guru, hasil kuis guru (`/guru/results`), dashboard guru (`/guru/dashboard`), dan riwayat nilai siswa (`/siswa/attempts`, `/siswa/dashboard`) |

---

## Menjalankan Pengujian Otomatis

```bash
php artisan test
```
