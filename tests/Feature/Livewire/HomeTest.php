<?php

use App\Livewire\Home;
use App\Models\Criterion;
use App\Models\ExpertValue;
use App\Models\Framework;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

test('beranda menampilkan framework, kriteria, dan tautan ke form rekomendasi', function () {
    $this->seed();

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Sistem Pakar Pemilihan Framework Web')
        ->assertSeeInOrder(['Spring Boot', 'ASP.NET Core', 'Django', 'Laravel', 'NestJS'])
        ->assertSeeInOrder([
            'Kualitas Kode dan Struktur',
            'Stabilitas dan Mature',
            'Ekosistem dan Dukungan',
            'Keamanan',
            'Skalabilitas',
            'Performa',
            'Biaya Maintenance',
            'Kemudahan Integrasi',
        ])
        ->assertSee(route('recommendation'));
});

test('beranda menampilkan logo setiap framework', function (string $name, string $logo) {
    Framework::create(['name' => $name, 'language' => 'PHP']);

    Livewire::test(Home::class)->assertSeeHtml("images/frameworks/{$logo}");
    expect(public_path("images/frameworks/{$logo}"))->toBeFile();
})->with([
    'Spring Boot' => ['Spring Boot', 'spring-boot.svg'],
    'ASP.NET Core' => ['ASP.NET Core', 'aspnet-core.svg'],
    'Django' => ['Django', 'django.svg'],
    'Laravel' => ['Laravel', 'laravel.svg'],
    'NestJS' => ['NestJS', 'nestjs.svg'],
]);

test('beranda tetap menampilkan framework yang belum punya logo', function () {
    Framework::create(['name' => 'Framework Baru', 'language' => 'Go']);

    Livewire::test(Home::class)
        ->assertSee('Framework Baru')
        ->assertDontSeeHtml('images/frameworks/');
});

test('detail framework menampilkan kelebihan dan kekurangan dari nilai pakar', function (string $name, array $strengths, array $weaknesses) {
    $this->seed();
    $framework = Framework::where('name', $name)->firstOrFail();

    $ratings = Livewire::test(Home::class)->viewData('ratings')[$framework->id];

    $toCodes = fn (ExpertValue $value): string => $value->criterion->code;
    expect($ratings['strengths']->map($toCodes)->all())->toBe($strengths)
        ->and($ratings['weaknesses']->map($toCodes)->all())->toBe($weaknesses);
})->with([
    'dua tertinggi dan dua terendah' => ['Django', ['ED', 'K'], ['P', 'S']],
    'nilai seri di kekurangan' => ['Laravel', ['ED', 'BM'], ['P', 'KK', 'S']],
    'nilai seri di kelebihan' => ['NestJS', ['S', 'KK', 'P'], ['SM', 'BM']],
]);

test('kriteria tidak tampil sebagai kelebihan sekaligus kekurangan', function () {
    $framework = Framework::create(['name' => 'Framework Baru', 'language' => 'Go']);
    $criterion = Criterion::create(['code' => 'K', 'name' => 'Keamanan', 'question' => 'Seberapa penting keamanan?', 'sort_order' => 1]);
    ExpertValue::forceCreate(['framework_id' => $framework->id, 'criterion_id' => $criterion->id, 'cf_pakar' => 0.5]);

    Livewire::test(Home::class)
        ->assertSee('Kelebihan')
        ->assertSee('0,50')
        ->assertDontSee('Kekurangan');
});

test('detail framework menampilkan contoh pengguna beserta sumbernya', function () {
    $this->seed();

    Livewire::test(Home::class)
        ->assertSeeInOrder(['Netflix', 'Microsoft Teams', 'Instagram', 'Invoice Ninja', 'Adidas'])
        ->assertSeeHtml('href="https://docs.djangoproject.com/en/stable/faq/general/"');
});

test('framework tanpa nilai pakar dan contoh pengguna tidak punya tombol detail', function () {
    Framework::create(['name' => 'Framework Baru', 'language' => 'Go']);

    Livewire::test(Home::class)
        ->assertSee('Framework Baru')
        ->assertDontSee('Lihat detail');
});

test('beranda memakai pertanyaan kriteria jika penjelasannya belum ada', function () {
    Criterion::create(['code' => 'XX', 'name' => 'Kriteria Baru', 'question' => 'Seberapa penting kriteria baru?', 'sort_order' => 1]);

    Livewire::test(Home::class)->assertSee('Seberapa penting kriteria baru?');
});

test('beranda tetap terbuka saat data belum diisi', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Data framework belum diisi')
        ->assertSee('Data kriteria belum diisi');
});
