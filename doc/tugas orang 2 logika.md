# Tugas Orang 2 — Logika Certainty Factor

Kelompok WEB3-05 — Sistem Pakar Rekomendasi Pemilihan Framework Web (Certainty Factor)
Stack: Laravel 13, Livewire v3, Filament v4 (admin panel)
Branch: `feature/cf-logic`
Nama: [isi nama]

## Sebelum Mulai

1. Pastikan fondasi dari Orang 3 sudah digabung ke `main`.
2. Jalankan `git pull` dari `main`, lalu buat branch `feature/cf-logic`.
3. Baca `ATURAN-KELOMPOK.md` dan `PROMPT-PONDASI.md` di repo.

## Tugas

Kerjakan logika perhitungan Certainty Factor di `app/Services/CertaintyFactorService.php`:

1. **Data yang dipakai**
   - 5 framework: Spring Boot, ASP.NET Core, Django, Laravel, NestJS
   - 8 kriteria: KK Kualitas Kode dan Struktur, SM Stabilitas dan Mature, ED Ekosistem dan Dukungan, K Keamanan, S Skalabilitas, P Performa, BM Biaya Maintenance, KI Kemudahan Integrasi
   - Nilai pakar diambil dari tabel `expert_values` (skor, mb, md, cf_pakar), jangan menulis ulang angkanya di dalam kode

2. **Rumus yang diterapkan**
   - CF pakar = MB - MD (sudah tersimpan di tabel `expert_values`)
   - CF tiap kriteria = CF user x CF pakar
   - CF user berasal dari jawaban pengguna: 0, 0,2, 0,4, 0,6, 0,8, atau 1
   - CF gabungan dihitung berurutan untuk 8 kriteria: CF combine = CF1 + CF2 x (1 - CF1)
   - Bobot kriteria dari jurnal tidak dikalikan, karena tingkat kepentingan kriteria sudah diwakili CF user

3. **Hasil yang dikembalikan service**
   - Daftar semua framework beserta nilai CF akhir, terurut dari tertinggi sampai terendah
   - Nilai CF akhir juga disediakan dalam bentuk persen untuk ditampilkan Orang 1
   - Sepakati format hasil ini dengan Orang 1 di grup sebelum tampilan hasil dibuat

4. **Pengujian**
   - Buat test perhitungan dengan contoh yang bisa dicek manual, misalnya satu framework dengan jawaban pengguna yang sudah ditentukan
   - Pastikan hasil ranking masuk akal: framework yang kuat di kriteria yang dianggap sangat penting oleh pengguna harus naik peringkatnya
   - Pastikan aplikasi tidak error kalau semua jawaban pengguna 0

## Catatan Sumber Data

- Skor framework berasal dari Arnomo dkk. (2026), Tabel 2 halaman A.136. Skor ini bukan nilai MB/MD dari jurnal.
- MB = skor / 10 dan MD = (10 - skor) / 10 adalah konversi usulan kelompok, masih menunggu persetujuan dosen. Tulis catatan ini sebagai komentar di service.
- Rumus CF = MB - MD berasal dari Rohman dan Sulianta (2023), halaman 792 persamaan (1).

## Batasan Area Kerja

- Boleh mengubah: `app/Services/CertaintyFactorService.php` dan file test perhitungan CF.
- Tidak boleh mengubah: `routes/web.php`, layout utama, tampilan halaman publik, migration, seeder, dan resource Filament.
- Kalau data di tabel `expert_values` dirasa kurang atau salah, sampaikan di grup, jangan mengubah seeder sendiri.

## Selesai Jika

- [ ] Service bisa menerima jawaban 8 kriteria dan mengembalikan ranking 5 framework
- [ ] Perhitungan sesuai rumus CF user x CF pakar dan CF combine berurutan
- [ ] Test perhitungan lulus dan contoh hitung manual cocok dengan hasil service
- [ ] Format hasil sudah disepakati dengan Orang 1
- [ ] Sudah commit dengan pesan yang jelas dan membuat Pull Request ke `main`
- [ ] Sudah kabari di grup bahwa Pull Request siap diperiksa
