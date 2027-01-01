<?php

use App\Models\CfUserOption;
use App\Models\Criterion;
use App\Models\ExpertValue;
use App\Models\Framework;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('seeder menghasilkan 5 framework, 8 kriteria, dan 40 expert values', function () {
    $this->seed();

    expect(Framework::count())->toBe(5)
        ->and(Criterion::count())->toBe(8)
        ->and(ExpertValue::count())->toBe(40)
        ->and(CfUserOption::count())->toBe(6);

    $framework = Framework::where('name', 'Spring Boot')->firstOrFail();
    $criterion = Criterion::where('code', 'KK')->firstOrFail();
    $expertValue = ExpertValue::where('framework_id', $framework->id)
        ->where('criterion_id', $criterion->id)
        ->firstOrFail();

    expect((float) $expertValue->cf_pakar)->toBe(0.84);

    $options = CfUserOption::orderBy('sort_order')->get();

    expect($options->pluck('label')->all())->toBe([
        'Tidak penting',
        'Kurang penting',
        'Sedikit penting',
        'Cukup penting',
        'Penting',
        'Sangat penting',
    ])
        ->and($options->pluck('value')->map(fn ($value) => (float) $value)->all())
        ->toBe([0.0, 0.2, 0.4, 0.6, 0.8, 1.0]);
});
