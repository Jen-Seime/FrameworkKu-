# Tugas Orang 1 — Frontend / Tampilan

Kelompok WEB3-05 — Sistem Pakar Rekomendasi Pemilihan Framework Web (Certainty Factor)
Stack: Laravel 13, Livewire v3, Filament v4 (admin panel)
Branch: `feature/frontend-ui`
Nama: [isi nama]

## Sebelum Mulai

1. Pastikan fondasi dari Orang 3 sudah digabung ke `main`.
2. Jalankan `git pull` dari `main`, lalu buat branch `feature/frontend-ui`.
3. Baca `ATURAN-KELOMPOK.md` dan `PROMPT-PONDASI.md` di repo.

## Tugas

Kerjakan tampilan halaman publik dengan Livewire v3, memakai layout utama dan routing yang sudah dibuat Orang 3:

1. **Landing page** (`Home`, route `home` / `/`)
   - Judul aplikasi dan penjelasan singkat tentang sistem pakar pemilihan framework web
   - Tombol menuju halaman rekomendasi
   - Daftar 5 framework yang direkomendasikan: Spring Boot, ASP.NET Core, Django, Laravel, NestJS
   - Penjelasan singkat 8 kriteria penilaian

2. **Halaman form rekomendasi** (`RecommendationForm`, route `recommendation` / `/rekomendasi`)
   - Menampilkan 8 pertanyaan kriteria dari tabel `criteria`: Kualitas Kode dan Struktur, Stabilitas dan Mature, Ekosistem dan Dukungan, Keamanan, Skalabilitas, Performa, Biaya Maintenance, Kemudahan Integrasi
   - Setiap pertanyaan punya 6 pilihan jawaban tingkat kepentingan: Tidak penting (0), Kurang penting (0,2), Sedikit penting (0,4), Cukup penting (0,6), Penting (0,8), Sangat penting (1)
   - Validasi: semua pertanyaan harus dijawab sebelum hasil ditampilkan
   - Tombol untuk melihat hasil dan tombol untuk mengulang jawaban

3. **Halaman hasil rekomendasi**
   - Menampilkan ranking framework dari nilai CF tertinggi sampai terendah
   - Framework peringkat pertama ditampilkan paling menonjol sebagai rekomendasi utama
   - Setiap framework menampilkan nilai CF akhir dalam persen
   - Hasil perhitungan diambil dari `CertaintyFactorService` yang dibuat Orang 2, jangan menghitung sendiri di tampilan

4. **Halaman tentang** (`About`, route `about` / `/tentang`)
   - Penjelasan metode Certainty Factor secara singkat
   - Sumber data: skor framework dari Arnomo dkk. (2026) Tabel 2 halaman A.136, rumus CF dari Rohman dan Sulianta (2023) halaman 792
   - Catatan bahwa konversi skor menjadi MB dan MD adalah usulan kelompok

## Batasan Area Kerja

- Boleh mengubah: komponen Livewire halaman publik, file Blade tampilan publik, dan file CSS/JS khusus tampilan publik.
- Tidak boleh mengubah: `routes/web.php`, layout utama, migration, seeder, `CertaintyFactorService`, dan resource Filament.
- Kalau butuh halaman atau menu baru, minta ke Orang 3 lewat grup.
- Kalau format data hasil dari Orang 2 belum jelas, tanyakan dulu di grup sebelum membuat tampilan hasil.

## Selesai Jika

- [ ] Landing page, form rekomendasi, halaman hasil, dan halaman tentang bisa dibuka tanpa error
- [ ] Form tidak bisa dikirim kalau ada pertanyaan yang belum dijawab
- [ ] Tampilan rapi di layar HP dan laptop
- [ ] Sudah commit dengan pesan yang jelas dan membuat Pull Request ke `main`
- [ ] Sudah kabari di grup bahwa Pull Request siap diperiksa
