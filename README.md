# Poliklinik UDINUS

Aplikasi web untuk mengelola layanan poliklinik kampus, pendaftaran pemeriksaan, antrean dokter, jadwal praktik, data obat, dan laporan administrasi. Aplikasi dibangun dengan Laravel dan Blade; seluruh proses utama berjalan pada backend Laravel dengan MySQL/MariaDB sebagai database yang disarankan.

## Fitur

- Login berbasis role: administrator, dokter, dan mahasiswa/pasien.
- Pendaftaran pemeriksaan memakai NIK 16 digit dan memilih jadwal dokter yang tersedia.
- Riwayat pendaftaran pasien, status, serta detail hasil pemeriksaan.
- Dokter mengelola jadwal, menerima pendaftaran, dan mencatat pemeriksaan.
- Administrator mengelola data dokter, pasien, poliklinik, dan obat.
- Stok obat berkurang satu kemasan saat obat dicatat pada hasil pemeriksaan.
- Ekspor data dokter, pasien, dan obat ke Excel atau PDF.
- Reset password melalui email jika layanan SMTP telah dikonfigurasi.
- Penggantian password dari halaman profil untuk semua role.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Database | MySQL atau MariaDB |
| Tampilan | Blade, Tailwind CSS, DaisyUI |
| Asset build | Vite, Node.js, npm |
| Ekspor | Laravel Excel, DomPDF |

## Struktur Proyek

```text
app/
├── Console/Commands/       # Perintah setup administrator
├── Exports/                # Format ekspor Excel
├── Http/Controllers/
│   ├── Admin/              # Dashboard dan pengelolaan admin
│   ├── Dokter/             # Dashboard, antrean, jadwal praktik
│   └── Pasien/             # Pendaftaran dan riwayat pasien
├── Http/Middleware/        # Pemeriksaan autentikasi role
└── Models/                 # Model dan relasi Eloquent
database/
├── migrations/             # Perubahan struktur database
└── seeders/                # Data contoh dan seed administrator lokal
resources/
├── css/                    # Stylesheet Tailwind dan komponen UI
├── js/                     # Bootstrap JavaScript
└── views/                  # Tampilan Blade berdasarkan role
routes/web.php              # Daftar endpoint dan middleware
```

Struktur MVC memisahkan model dan relasi data di `app/Models`, alur permintaan di controller, serta tampilan di `resources/views`. Definisi endpoint berada di `routes/web.php`; route admin, dokter, dan pasien dilindungi middleware role.

## Menjalankan Secara Lokal

Prasyarat: PHP 8.2+, Composer, MySQL/MariaDB, Node.js yang didukung Vite 7, dan npm.

1. Instal dependency PHP dan JavaScript:

   ```bash
   composer install
   npm ci
   ```

2. Buat file `.env` jika belum ada. Jangan menimpa `.env` lokal yang sudah berisi konfigurasi Anda.

   ```powershell
   Copy-Item .env.example .env
   ```

3. Atur koneksi database lokal pada `.env`, lalu buat application key:

   ```bash
   php artisan key:generate
   ```

4. Buat tabel dan data contoh obat:

   ```bash
   php artisan migrate --seed
   ```

   Data obat dari seeder merupakan data contoh. Periksa harga dan stok sebelum digunakan untuk operasional klinik.

5. Buat akun administrator lokal. Perintah akan meminta nama, email, dan password secara interaktif. Password harus sekurang-kurangnya 12 karakter.

   ```bash
   php artisan admin:create
   ```

6. Jalankan Laravel dan Vite pada dua terminal terpisah:

   ```bash
   php artisan serve
   ```

   ```bash
   npm run dev
   ```

Buka alamat yang ditampilkan Laravel, biasanya `http://127.0.0.1:8000`.

## Email Reset Password

Mailer contoh menggunakan `log`, sehingga email tidak dikirim ke inbox. Untuk lingkungan yang mengirim email sungguhan, atur `MAIL_MAILER`, `MAIL_SCHEME`, host, port, username, password SMTP, alamat pengirim, dan `APP_URL` pada environment hosting. Untuk Gmail port 587, gunakan `MAIL_SCHEME=smtp`; untuk koneksi SMTPS port 465, gunakan `MAIL_SCHEME=smtps`. Gunakan App Password Gmail dan simpan kredensial hanya di secret manager/dashboard hosting; jangan commit ke Git.

## Persiapan Produksi

1. Siapkan database MySQL/MariaDB, domain HTTPS, dan environment variable di panel hosting.
2. Atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` ke domain HTTPS, `APP_KEY` yang unik, dan `SESSION_SECURE_COOKIE=true`.
3. Jangan jalankan seeder akun demo pada produksi. Perintah `admin:create` membuat akun awal secara interaktif dan menolak email yang sudah digunakan.
4. Instal dependency dan compile asset dalam pipeline deploy:

   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```

5. Jalankan migration setelah backup database:

   ```bash
   php artisan migrate --force
   ```

6. Pastikan document root web server mengarah ke folder `public`, folder `storage` dan `bootstrap/cache` dapat ditulis oleh PHP, dan backup database disiapkan.
7. Setelah environment lengkap, jalankan perintah optimasi Laravel sesuai panel hosting. Uji login, pembatasan role, email reset, export, dan alur pemeriksaan sebelum membuka aplikasi untuk pengguna.

Kebutuhan queue, scheduler, ekstensi PHP, dan perintah panel dapat berbeda menurut penyedia hosting; verifikasi di dashboard hosting sebelum deploy.

## Pemeriksaan

```bash
php artisan test
composer validate --no-check-publish
npm run build
```

Test mencakup redirect halaman awal, ketersediaan halaman login, dan pembatasan percobaan login. Jalankan pemeriksaan tambahan untuk alur database pada lingkungan test sebelum rilis.

## Data dan Privasi

Aplikasi menyimpan data identitas mahasiswa dan catatan pemeriksaan. Batasi akses database dan export, gunakan koneksi HTTPS, kelola backup dengan aman, serta terapkan kebijakan retensi dan pemberitahuan privasi yang disetujui pengelola layanan.

## Pemilik Proyek

Jonathan Naufal Farrel
