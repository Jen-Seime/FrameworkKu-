# Sistem Pakar Rekomendasi Pemilihan Framework Web

Aplikasi berbasis Laravel 13 yang menggunakan metode **Certainty Factor** untuk merekomendasikan framework web terbaik (Spring Boot, ASP.NET Core, Django, Laravel, NestJS) berdasarkan 8 kriteria penilaian. Aplikasi dilengkapi panel admin Filament untuk mengelola data.

- **Stack:** Laravel 13, Livewire v3, Filament v4, Pest
- **PHP:** 8.3+ (disarankan PHP 8.5)
- **Database:** MySQL 8+

---

## Persyaratan Sistem

Pastikan sudah terpasang di komputer:

- PHP 8.3 ke atas beserta ekstensi `pdo_mysql` dan `mysqli`
- Composer 2
- MySQL 8+ (misal XAMPP/Laragon/MariaDB server)
- Node.js 20+ dan npm
- Git

Cek versi dengan:

```bash
php -v
composer -V
node -v
npm -v
```

---

## Langkah Pemasangan

### 1. Clone Repository

```bash
git clone <url-repository> FrameworkKu
cd FrameworkKu
```

### 2. Install Dependensi PHP

```bash
composer install
```

### 3. Salin File Environment

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Buat Database MySQL

Buat database baru di MySQL, misalnya:

```bash
mysql -u root -p -e "CREATE DATABASE frameworkku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Atau lewat phpMyAdmin: buat database bernama `frameworkku`.

### 6. Konfigurasi Koneksi Database di `.env`

Buka file `.env` lalu sesuaikan bagian database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=frameworkku
DB_USERNAME=root
DB_PASSWORD=
```

> Isi `DB_PASSWORD` dengan password MySQL Anda (kosongkan jika memakai root tanpa password, seperti di XAMPP/Laragon). Jangan lupa set `APP_URL` sesuai alamat aplikasi (misal `http://localhost:8000`).

### 7. Jalankan Migrasi dan Seeder

```bash
php artisan migrate --seed
```

### 8. Buat Akun Admin Filament

Buat akun untuk login ke panel admin:

```bash
php artisan make:filament-user --name="Admin" --email="[EMAIL_314d7d17]" --password="password" --no-interaction
```

> Password minimal 8 karakter, dan email harus unik (belum terdaftar). Ganti `name`, `email`, dan `password` sesuai kebutuhan.
>
> Untuk membuat akun admin tambahan, jalankan perintah yang sama dengan email berbeda. Tanpa opsi apa pun, perintah ini akan menanyakan name, email, dan password secara interaktif:
>
> ```bash
> php artisan make:filament-user
> ```
>
> Simpan kredensial ini — dipakai untuk login ke panel admin Filament.

### 9. Install Dependensi Frontend

```bash
npm install
```

### 10. Build Aset Frontend

```bash
npm run build
```

### 11. Jalankan Aplikasi

```bash
php artisan serve
```

Buka di browser:

- Aplikasi: `http://localhost:8000`
- Panel Admin Filament: `http://localhost:8000/admin`

Login panel admin menggunakan akun yang dibuat pada langkah 8.

---

## Mode Development

Untuk menjalankan server, Vite dev server, queue, dan log sekaligus:

```bash
composer run dev
```

Atau jalankan terpisah di dua terminal:

```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

---

## Menjalankan Pengujian

```bash
php artisan test --compact
```

---

## Ringkasan Perintah Cepat

```bash
mysql -u root -p -e "CREATE DATABASE frameworkku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
composer install
cp .env.example .env
# sesuaikan DB_CONNECTION=mysql dan kredensial di .env
php artisan key:generate
php artisan migrate --seed
php artisan make:filament-user --name="Admin" --email="[EMAIL_314d7d17]" --password="password" --no-interaction
npm install
npm run build
php artisan serve
```

---

## Struktur Singkat

- `routes/web.php` — routing aplikasi
- `app/Models/` — model Eloquent
- `app/Providers/Filament/AdminPanelProvider.php` — konfigurasi panel admin
- `database/migrations/` — migrasi tabel
- `database/seeders/` — data awal framework dan kriteria
- `resources/views/` — tampilan Blade/Livewire
- `doc/` — dokumentasi rancangan basis data dan pembagian tugas

---

## Kontribusi

Lihat `doc/rules.md` untuk pembagian area kerja dan alur kolaborasi tim.
