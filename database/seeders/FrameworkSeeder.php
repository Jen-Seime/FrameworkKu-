<?php

namespace Database\Seeders;

use App\Models\Framework;
use Illuminate\Database\Seeder;

class FrameworkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $frameworks = [
            [
                'name' => 'Spring Boot',
                'language' => 'Java',
                'description' => 'Cocok untuk aplikasi perusahaan berskala besar yang membutuhkan struktur kode yang rapi, keamanan yang kuat, dan skalabilitas tinggi.',
            ],
            [
                'name' => 'ASP.NET Core',
                'language' => 'C#',
                'description' => 'Cocok untuk aplikasi berskala besar yang membutuhkan performa tinggi, keamanan yang kuat, dan integrasi dengan ekosistem Microsoft.',
            ],
            [
                'name' => 'Django',
                'language' => 'Python',
                'description' => 'Cocok untuk pengembangan aplikasi yang cepat dengan fitur bawaan yang lengkap, terutama untuk aplikasi berbasis data dan panel admin.',
            ],
            [
                'name' => 'Laravel',
                'language' => 'PHP',
                'description' => 'Cocok untuk pengembangan aplikasi web yang cepat dengan ekosistem dan dokumentasi yang besar, serta biaya maintenance yang relatif rendah.',
            ],
            [
                'name' => 'NestJS',
                'language' => 'TypeScript',
                'description' => 'Cocok untuk aplikasi backend modern berbasis TypeScript dengan struktur modular yang rapi dan performa yang baik.',
            ],
        ];

        foreach ($frameworks as $framework) {
            Framework::updateOrCreate(
                ['name' => $framework['name']],
                $framework,
            );
        }
    }
}
