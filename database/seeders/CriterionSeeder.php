<?php

namespace Database\Seeders;

use App\Models\Criterion;
use Illuminate\Database\Seeder;

class CriterionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $criteria = [
            ['code' => 'KK', 'name' => 'Kualitas Kode dan Struktur', 'question' => 'Seberapa penting kualitas kode dan struktur yang rapi bagi proyek Anda?', 'sort_order' => 1],
            ['code' => 'SM', 'name' => 'Stabilitas dan Mature', 'question' => 'Seberapa penting stabilitas dan kematangan framework bagi proyek Anda?', 'sort_order' => 2],
            ['code' => 'ED', 'name' => 'Ekosistem dan Dukungan', 'question' => 'Seberapa penting ekosistem dan dukungan komunitas bagi proyek Anda?', 'sort_order' => 3],
            ['code' => 'K', 'name' => 'Keamanan', 'question' => 'Seberapa penting keamanan aplikasi bagi proyek Anda?', 'sort_order' => 4],
            ['code' => 'S', 'name' => 'Skalabilitas', 'question' => 'Seberapa penting kemampuan skalabilitas aplikasi bagi proyek Anda?', 'sort_order' => 5],
            ['code' => 'P', 'name' => 'Performa', 'question' => 'Seberapa penting performa aplikasi bagi proyek Anda?', 'sort_order' => 6],
            ['code' => 'BM', 'name' => 'Biaya Maintenance', 'question' => 'Seberapa penting biaya maintenance yang rendah bagi proyek Anda?', 'sort_order' => 7],
            ['code' => 'KI', 'name' => 'Kemudahan Integrasi', 'question' => 'Seberapa penting kemudahan integrasi dengan layanan lain bagi proyek Anda?', 'sort_order' => 8],
        ];

        foreach ($criteria as $criterion) {
            Criterion::updateOrCreate(
                ['code' => $criterion['code']],
                $criterion,
            );
        }
    }
}
