<?php

namespace Database\Seeders;

use App\Models\CfUserOption;
use Illuminate\Database\Seeder;

class CfUserOptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $options = [
            ['label' => 'Tidak penting', 'value' => 0, 'sort_order' => 1],
            ['label' => 'Kurang penting', 'value' => 0.2, 'sort_order' => 2],
            ['label' => 'Sedikit penting', 'value' => 0.4, 'sort_order' => 3],
            ['label' => 'Cukup penting', 'value' => 0.6, 'sort_order' => 4],
            ['label' => 'Penting', 'value' => 0.8, 'sort_order' => 5],
            ['label' => 'Sangat penting', 'value' => 1, 'sort_order' => 6],
        ];

        foreach ($options as $option) {
            CfUserOption::updateOrCreate(
                ['label' => $option['label']],
                $option,
            );
        }
    }
}
