# Aturan Kelompok WEB3-05

Project: Sistem Pakar Rekomendasi Pemilihan Framework Web Menggunakan Metode Certainty Factor
Stack: Laravel 13, Livewire v3, Filament v4 (admin panel)
Kolaborasi: Git dan GitHub

## Anggota dan Pembagian Tugas

Tugas dibagi berdasarkan area file, supaya tidak ada dua orang mengedit file yang sama pada waktu yang sama.

### Orang 1 — Frontend / Tampilan

Nama: [putu wira]

- Landing page
- Halaman form 8 kriteria (pilihan tidak penting sampai sangat penting)
- Halaman hasil rekomendasi dan ranking framework
- Branch: `feature/frontend-ui`

### Orang 2 — Logika Certainty Factor

Nama: [nyoman  adi putra]

- Data 5 framework: Spring Boot, ASP.NET Core, Django, Laravel, NestJS
- Nilai MB, MD, dan CF pakar tiap framework
- Rumus CF user x CF pakar, CF combine, sampai ranking akhir
- Branch: `feature/cf-logic`

### Orang 3 — Database, Integrasi, dan Dokumentasi

Nama: [robi]

- Struktur data / seeder framework dan kriteria
- Menghubungkan form frontend ke logika CF
- README, pengujian aplikasi, dan bahan laporan mingguan
- Branch: `feature/database-docs`

## File Bersama

File routing utama (`routes/web.php`) dan layout utama hanya diubah oleh Orang 3 sebagai pengelola integrasi.

- Orang 3 membuat kerangka lebih dulu: layout utama (header, menu, footer) dan routing (`/`, `/rekomendasi`, `/tentang`), lalu menggabungkannya ke `main`.
- Orang 1 dan Orang 2 mengambil kerangka itu dengan `git pull`, lalu bekerja di file masing-masing.
- Kalau butuh halaman atau menu baru, minta ke Orang 3 lewat grup, jangan menambah sendiri di routing.
- Tujuannya: yang mengedit file bersama hanya satu orang, sehingga tidak terjadi conflict di Git.

## Aturan Git dan GitHub

1. Branch `main` tidak di-push langsung. Semua pekerjaan lewat branch masing-masing, lalu digabung dengan Pull Request.
2. Sebelum mulai kerja, `git pull` dulu dari `main`, baru buat atau lanjutkan branch.
3. Satu branch untuk satu tugas. Nama branch mengikuti pembagian tugas di atas.
4. Jangan mengedit folder atau file milik anggota lain. Kalau terpaksa, kabari dulu di grup.
5. Commit kecil-kecil dengan pesan yang jelas, contoh: `feat: buat form kriteria`, `feat: tambah rumus CF combine`, `fix: perbaiki seeder framework`.
6. File `.env` tidak di-commit. Yang di-commit cukup `.env.example`. PIN kelompok dan password juga tidak ditulis di repo.
7. Sebelum membuat Pull Request, tarik `main` terbaru ke branch sendiri dan selesaikan conflict di branch sendiri.
8. Yang me-merge Pull Request adalah anggota lain, bukan pembuatnya, sekalian memeriksa isinya.
9. Setelah Pull Request digabung, anggota lain `git pull` sebelum melanjutkan pekerjaan.

## Aturan Data dan Sumber

1. Skor framework berasal dari Arnomo dkk. (2026), Tabel 2 halaman A.136. Skor ini bukan nilai MB/MD dari jurnal.
2. Nilai MB dan MD adalah hasil konversi usulan kelompok: MB = skor / 10, MD = (10 - skor) / 10, CF pakar = MB - MD. Konversi ini masih menunggu persetujuan dosen, jadi jangan ditulis di laporan seolah-olah berasal langsung dari jurnal.
3. Bobot kriteria dari Tabel 1 halaman A.135 tidak dikalikan dengan skor. Tingkat kepentingan kriteria diwakili jawaban pengguna (CF user), supaya tidak terhitung dua kali.
4. Setiap nilai yang dipakai dicatat sumbernya: penulis, tahun, judul, nama jurnal, serta nomor tabel atau halaman.

## Aturan Komunikasi

1. Setiap selesai mengerjakan tugas, kabari di grup: apa yang selesai, branch-nya, dan apakah Pull Request sudah dibuat.
2. Kalau menemukan kendala lebih dari satu hari, sampaikan di grup supaya bisa dibantu, jangan ditunggu sampai deadline.
3. Perubahan besar (tema, metode, data, tampilan utama) harus disepakati bertiga dulu sebelum dikerjakan.

## Jadwal Laporan Mingguan

- Laporan 1: batas Sabtu, 26 Desember 2026
- Laporan 2: batas Sabtu, 2 Januari 2027
- Laporan 3: batas Sabtu, 9 Januari 2027

Progres laporan adalah persentase kumulatif 0-100 dan harus disepakati bertiga sebelum dikirim. Bukti pekerjaan (link GitHub atau Google Drive) disiapkan sebelum hari batas pengiriman.
