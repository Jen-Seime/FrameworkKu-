# Rancangan Basis Data — Sistem Pakar Pemilihan Framework Web (Certainty Factor)

Kelompok WEB3-05
Stack: Laravel 13, Livewire v3, Filament v4 (admin panel)

Basis data terdiri dari 4 tabel utama, ditambah tabel `users` bawaan Laravel untuk login admin Filament.

Aturan nilai: yang disimpan di basis data langsung nilai CF pakar, maksimal 1. CF user dan CF gabungan juga tidak boleh lebih dari 1.

## 1. Tabel `frameworks`

Daftar framework yang direkomendasikan. Isi awal 5 baris.

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint, primary key | ID framework |
| `name` | string | Spring Boot, ASP.NET Core, Django, Laravel, NestJS |
| `language` | string | Bahasa pemrograman, misalnya Java, C#, Python, PHP, TypeScript |
| `description` | text, nullable | Penjelasan singkat framework |
| `created_at` | timestamp | Bawaan Laravel |
| `updated_at` | timestamp | Bawaan Laravel |

Isi awal dan deskripsi rekomendasi tiap framework:

| Framework | Bahasa | Deskripsi Rekomendasi |
| --- | --- | --- |
| Spring Boot | Java | Cocok untuk aplikasi perusahaan berskala besar yang membutuhkan struktur kode yang rapi, keamanan yang kuat, dan skalabilitas tinggi. |
| ASP.NET Core | C# | Cocok untuk aplikasi berskala besar yang membutuhkan performa tinggi, keamanan yang kuat, dan integrasi dengan ekosistem Microsoft. |
| Django | Python | Cocok untuk pengembangan aplikasi yang cepat dengan fitur bawaan yang lengkap, terutama untuk aplikasi berbasis data dan panel admin. |
| Laravel | PHP | Cocok untuk pengembangan aplikasi web yang cepat dengan ekosistem dan dokumentasi yang besar, serta biaya maintenance yang relatif rendah. |
| NestJS | TypeScript | Cocok untuk aplikasi backend modern berbasis TypeScript dengan struktur modular yang rapi dan performa yang baik. |

## 2. Tabel `criteria`

Daftar kriteria penilaian. Isi awal 8 baris.

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint, primary key | ID kriteria |
| `code` | string, unique | KK, SM, ED, K, S, P, BM, KI |
| `name` | string | Nama kriteria |
| `question` | string | Pertanyaan yang tampil ke pengguna |
| `sort_order` | unsigned integer | Urutan tampil pertanyaan |
| `created_at` | timestamp | Bawaan Laravel |
| `updated_at` | timestamp | Bawaan Laravel |

Isi kriteria:

| Kode | Nama Kriteria |
| --- | --- |
| KK | Kualitas Kode dan Struktur |
| SM | Stabilitas dan Mature |
| ED | Ekosistem dan Dukungan |
| K | Keamanan |
| S | Skalabilitas |
| P | Performa |
| BM | Biaya Maintenance |
| KI | Kemudahan Integrasi |

## 3. Tabel `expert_values`

Nilai pakar untuk setiap pasangan framework dan kriteria. Isi awal 40 baris (5 framework x 8 kriteria). Tabel ini adalah tabel penghubung antara `frameworks` dan `criteria`.

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint, primary key | ID nilai pakar |
| `framework_id` | foreign key ke `frameworks.id`, cascade on delete | Framework pemilik nilai |
| `criterion_id` | foreign key ke `criteria.id`, cascade on delete | Kriteria yang dinilai |
| `cf_expert` | decimal(3,2) | Nilai CF pakar yang langsung dipakai dalam perhitungan, nilai 0 sampai 1 |
| `created_at` | timestamp | Bawaan Laravel |
| `updated_at` | timestamp | Bawaan Laravel |

Tambahkan unique index gabungan pada `framework_id` dan `criterion_id`, supaya satu framework tidak punya dua nilai untuk kriteria yang sama.

Contoh satu baris:

| Framework | Kriteria | CF Pakar |
| --- | --- | --- |
| Spring Boot | KK Kualitas Kode dan Struktur | 0,84 |

## 4. Tabel `cf_user_options`

Pilihan jawaban pengguna untuk setiap pertanyaan kriteria. Isi awal 6 baris. Tabel ini menyimpan skala nilai CF user, bukan jawaban pengguna.

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint, primary key | ID pilihan jawaban |
| `label` | string | Teks pilihan yang tampil ke pengguna |
| `value` | decimal(2,1) | Nilai CF user, maksimal 1 |
| `sort_order` | unsigned integer | Urutan tampil pilihan |
| `created_at` | timestamp | Bawaan Laravel |
| `updated_at` | timestamp | Bawaan Laravel |

Isi awal:

| Pilihan Jawaban | Nilai CF User |
| --- | --- |
| Tidak penting | 0 |
| Kurang penting | 0,2 |
| Sedikit penting | 0,4 |
| Cukup penting | 0,6 |
| Penting | 0,8 |
| Sangat penting | 1 |

Contoh pemakaian: pengguna menjawab kriteria Keamanan "Sangat penting", maka CF user untuk kriteria Keamanan adalah 1. Nilai ini dikalikan dengan CF pakar tiap framework pada kriteria Keamanan.

## Aturan Nilai Maksimal 1

1. `cf_expert` harus antara 0 dan 1.
2. CF user dari jawaban pengguna hanya boleh 0, 0,2, 0,4, 0,6, 0,8, atau 1.
3. CF tiap kriteria = CF user x CF pakar, hasilnya maksimal 1.
4. CF gabungan dihitung berurutan dengan rumus CF combine = CF1 + CF2 x (1 - CF1), hasilnya tetap maksimal 1.
5. Di form admin Filament, kolom `cf_expert` diberi validasi minimal 0 dan maksimal 1.

## Asal Nilai CF Pakar

Yang disimpan di basis data hanya nilai CF pakar. Nilai ini dihitung sebelum dimasukkan ke seeder, dari skor framework Arnomo dkk. (2026), Tabel 2 halaman A.136, dengan konversi usulan kelompok:

- MB = skor / 10
- MD = (10 - skor) / 10
- CF pakar = MB - MD

Contoh: skor Spring Boot pada kriteria KK adalah 9,2, sehingga MB 0,92, MD 0,08, dan CF pakar 0,84. Angka 0,84 inilah yang disimpan di kolom `cf_expert`.

Nilai CF pakar awal untuk 8 kriteria dengan urutan KK, SM, ED, K, S, P, BM, KI:

| Framework | KK | SM | ED | K | S | P | BM | KI |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| Spring Boot | 0,84 | 0,90 | 0,80 | 0,86 | 0,80 | 0,76 | 0,70 | 0,80 |
| ASP.NET Core | 0,80 | 0,86 | 0,76 | 0,84 | 0,80 | 0,78 | 0,72 | 0,80 |
| Django | 0,70 | 0,76 | 0,84 | 0,80 | 0,64 | 0,50 | 0,76 | 0,70 |
| Laravel | 0,60 | 0,70 | 0,90 | 0,76 | 0,60 | 0,56 | 0,80 | 0,70 |
| NestJS | 0,74 | 0,60 | 0,70 | 0,70 | 0,76 | 0,74 | 0,60 | 0,70 |

Catatan: nilai CF pakar ini bukan nilai yang tertulis langsung di jurnal Arnomo, melainkan hasil konversi usulan kelompok dari skor jurnal. Konversi ini masih menunggu persetujuan dosen. Rumus CF = MB - MD berasal dari Rohman dan Sulianta (2023), halaman 792 persamaan (1).

Bobot kriteria dari Tabel 1 halaman A.135 tidak disimpan dan tidak dikalikan dengan skor, karena tingkat kepentingan kriteria diwakili oleh CF user.

## Relasi Antar Tabel

- Satu framework memiliki banyak nilai pakar: `frameworks` 1 ke banyak `expert_values`.
- Satu kriteria memiliki banyak nilai pakar: `criteria` 1 ke banyak `expert_values`.
- Satu baris `expert_values` milik satu framework dan satu kriteria.

Dengan struktur ini, menambah framework atau kriteria baru cukup dengan menambah baris data, tanpa mengubah struktur tabel.

## Data yang Tidak Disimpan

Jawaban pengguna dan hasil rekomendasi tidak disimpan di basis data. Yang disimpan hanya skala pilihan CF user di tabel `cf_user_options`. Jawaban dan hasil dihitung langsung saat pengguna mengisi form. Tabel riwayat rekomendasi hanya ditambahkan nanti jika kelompok memutuskan ada fitur riwayat.
