# Prompt Pondasi Aplikasi — Sistem Pakar Pemilihan Framework Web (Certainty Factor)

Kelompok WEB3-05. Stack: Laravel 13, Livewire v3, Filament v4 (admin panel).

Catatan pemakaian: prompt ini dijalankan oleh anggota yang bertugas sebagai pengelola integrasi (Orang 3), karena dia yang memegang routing dan layout utama. Setelah fondasi digabung ke `main`, anggota lain mulai dari branch masing-masing.

---

Buatkan fondasi aplikasi web Sistem Pakar Rekomendasi Pemilihan Framework Web menggunakan metode Certainty Factor. Gunakan Laravel 13, Livewire v3 untuk halaman publik, dan Filament v4 untuk admin panel. Fokus tahap ini hanya pondasi aplikasi, jangan dulu membuat perhitungan Certainty Factor dan jangan dulu membuat desain halaman yang lengkap.

Struktur yang harus dibuat:

1. Layout utama publik dengan header, menu navigasi, area konten, dan footer. Menu berisi Beranda, Rekomendasi, dan Tentang. Layout ini akan dipakai semua halaman publik.

2. Routing publik dengan nama route yang jelas: `home` untuk `/`, `recommendation` untuk `/rekomendasi`, dan `about` untuk `/tentang`. Halaman dibuat sebagai komponen Livewire full-page bernama `Home`, `RecommendationForm`, dan `About`, isinya sementara placeholder sederhana yang rapi.

3. Database dengan tabel `frameworks` (nama, bahasa pemrograman, deskripsi), `criteria` (kode, nama, pertanyaan untuk pengguna, urutan tampil), dan `expert_values` (framework_id, criterion_id, skor, mb, md, cf_pakar) dengan relasi antar tabel dan foreign key cascade.

4. Seeder berisi 5 framework: Spring Boot, ASP.NET Core, Django, Laravel, dan NestJS. Seeder juga berisi 8 kriteria: KK Kualitas Kode dan Struktur, SM Stabilitas dan Mature, ED Ekosistem dan Dukungan, K Keamanan, S Skalabilitas, P Performa, BM Biaya Maintenance, dan KI Kemudahan Integrasi. Setiap kriteria diberi pertanyaan seberapa penting kriteria tersebut bagi pengguna.

5. Seeder `expert_values` berisi skor tiap framework pada 8 kriteria dengan urutan KK, SM, ED, K, S, P, BM, KI. Spring Boot: 9.2, 9.5, 9.0, 9.3, 9.0, 8.8, 8.5, 9.0. ASP.NET Core: 9.0, 9.3, 8.8, 9.2, 9.0, 8.9, 8.6, 9.0. Django: 8.5, 8.8, 9.2, 9.0, 8.2, 7.5, 8.8, 8.5. Laravel: 8.0, 8.5, 9.5, 8.8, 8.0, 7.8, 9.0, 8.5. NestJS: 8.7, 8.0, 8.5, 8.5, 8.8, 8.7, 8.0, 8.5. Nilai mb dihitung dari skor dibagi 10, md dari 10 dikurangi skor lalu dibagi 10, dan cf_pakar dari mb dikurangi md. Tulis komentar di seeder bahwa skor berasal dari Arnomo dkk. (2026) Tabel 2 halaman A.136 dan konversi skor menjadi MB dan MD adalah usulan kelompok.
6. Admin panel Filament di `/admin` dengan login admin, berisi resource Framework, Criterion, dan ExpertValue agar data framework, kriteria, dan nilai pakar bisa dilihat dan diubah dari admin panel.
7. Class kosong `app/Services/CertaintyFactorService.php` sebagai tempat logika perhitungan CF nanti, beri komentar TODO bahwa isinya akan dibuat pada tahap berikutnya.
8. File `.env.example` yang lengkap, `.env` tidak ikut ter-commit, dan README berisi cara install, cara menjalankan migration dan seeder, cara membuat akun admin Filament, dan cara menjalankan aplikasi.
9. Tambahkan test sederhana yang memastikan halaman `/`, `/rekomendasi`, dan `/tentang` bisa dibuka, serta data seeder menghasilkan 5 framework, 8 kriteria, dan 40 expert values.

10. Di README tambahkan aturan kolaborasi Git kelompok 3 orang: branch `main` tidak di-push langsung, frontend di branch `feature/frontend-ui`, logika CF di branch `feature/cf-logic`, database dan dokumentasi di branch `feature/database-docs`, file routing dan layout utama hanya diubah satu orang yang bertugas sebagai pengelola integrasi.

Setelah selesai, tampilkan ringkasan file yang dibuat, perintah untuk menjalankan migration dan seeder, dan hasil testnya.
