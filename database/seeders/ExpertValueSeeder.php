<?php

namespace Database\Seeders;

use App\Models\Criterion;
use App\Models\ExpertValue;
use App\Models\Framework;
use Illuminate\Database\Seeder;

class ExpertValueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Skor berasal dari Arnomo dkk. (2026), Tabel 2 halaman A.136.
     * Konversi skor menjadi MB dan MD adalah usulan kelompok:
     * MB = skor / 10, MD = (10 - skor) / 10, CF pakar = MB - MD.
     */
    public function run(): void
    {
        $criterionCodes = ['KK', 'SM', 'ED', 'K', 'S', 'P', 'BM', 'KI'];

        $scores = [
            'Spring Boot' => [9.2, 9.5, 9.0, 9.3, 9.0, 8.8, 8.5, 9.0],
            'ASP.NET Core' => [9.0, 9.3, 8.8, 9.2, 9.0, 8.9, 8.6, 9.0],
            'Django' => [8.5, 8.8, 9.2, 9.0, 8.2, 7.5, 8.8, 8.5],
            'Laravel' => [8.0, 8.5, 9.5, 8.8, 8.0, 7.8, 9.0, 8.5],
            'NestJS' => [8.7, 8.0, 8.5, 8.5, 8.8, 8.7, 8.0, 8.5],
        ];

        $frameworks = Framework::whereIn('name', array_keys($scores))->get()->keyBy('name');
        $criteria = Criterion::whereIn('code', $criterionCodes)->get()->keyBy('code');

        foreach ($scores as $frameworkName => $frameworkScores) {
            $framework = $frameworks[$frameworkName];

            foreach ($criterionCodes as $index => $code) {
                $score = $frameworkScores[$index];
                $mb = round($score / 10, 2);
                $md = round((10 - $score) / 10, 2);

                ExpertValue::updateOrCreate(
                    [
                        'framework_id' => $framework->id,
                        'criterion_id' => $criteria[$code]->id,
                    ],
                    [
                        'score' => $score,
                        'mb' => $mb,
                        'md' => $md,
                        'cf_pakar' => round($mb - $md, 2),
                    ],
                );
            }
        }
    }
}
