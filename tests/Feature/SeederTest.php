<?php

use App\Models\Criterion;
use App\Models\ExpertValue;
use App\Models\Framework;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('seeder menghasilkan 5 framework, 8 kriteria, dan 40 expert values', function () {
    $this->seed();

    expect(Framework::count())->toBe(5)
        ->and(Criterion::count())->toBe(8)
        ->and(ExpertValue::count())->toBe(40);

    $framework = Framework::where('name', 'Spring Boot')->firstOrFail();
    $criterion = Criterion::where('code', 'KK')->firstOrFail();
    $expertValue = ExpertValue::where('framework_id', $framework->id)
        ->where('criterion_id', $criterion->id)
        ->firstOrFail();

    expect((float) $expertValue->score)->toBe(9.2)
        ->and((float) $expertValue->mb)->toBe(0.92)
        ->and((float) $expertValue->md)->toBe(0.08)
        ->and((float) $expertValue->cf_pakar)->toBe(0.84);
});
