<?php

use App\Livewire\RecommendationForm;
use App\Models\CfUserOption;
use App\Models\Criterion;
use Database\Seeders\CfUserOptionSeeder;
use Database\Seeders\CriterionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

/**
 * @return array<int, int>
 */
function answerAllCriteriaWith(string $optionLabel): array
{
    $option = CfUserOption::where('label', $optionLabel)->firstOrFail();

    return array_fill_keys(Criterion::pluck('id')->all(), $option->id);
}

test('form menampilkan 8 pertanyaan dengan 6 pilihan jawaban', function () {
    $this->seed([CriterionSeeder::class, CfUserOptionSeeder::class]);

    $response = $this->get(route('recommendation'));

    $response->assertOk()
        ->assertSeeInOrder(Criterion::orderBy('sort_order')->pluck('question')->all())
        ->assertSeeInOrder(['Tidak penting', 'Kurang penting', 'Sedikit penting', 'Cukup penting', 'Penting', 'Sangat penting']);
    expect(substr_count($response->getContent(), 'type="radio"'))->toBe(48);
});

test('form ditolak jika semua pertanyaan belum dijawab', function () {
    $this->seed([CriterionSeeder::class, CfUserOptionSeeder::class]);

    Livewire::test(RecommendationForm::class)
        ->call('submit')
        ->assertHasErrors(Criterion::pluck('id')->map(fn (int $id): string => "answers.{$id}")->all())
        ->assertSet('isSubmitted', false);
});

test('form ditolak dan menunjuk pertanyaan yang terlewat', function () {
    $this->seed([CriterionSeeder::class, CfUserOptionSeeder::class]);
    $skipped = Criterion::where('code', 'K')->firstOrFail();
    $answers = answerAllCriteriaWith('Penting');
    $answers[$skipped->id] = null;

    Livewire::test(RecommendationForm::class)
        ->set('answers', $answers)
        ->call('submit')
        ->assertHasErrors(["answers.{$skipped->id}" => 'required'])
        ->assertSee('Pilih satu jawaban untuk pertanyaan ini.')
        ->assertDispatched('answers-incomplete', criterionId: $skipped->id)
        ->assertSet('isSubmitted', false);
});

test('form ditolak jika jawaban di luar pilihan yang tersedia', function () {
    $this->seed([CriterionSeeder::class, CfUserOptionSeeder::class]);
    $criterion = Criterion::where('code', 'KK')->firstOrFail();
    $answers = answerAllCriteriaWith('Penting');
    $answers[$criterion->id] = 999;

    Livewire::test(RecommendationForm::class)
        ->set('answers', $answers)
        ->call('submit')
        ->assertHasErrors(["answers.{$criterion->id}" => 'in'])
        ->assertSet('isSubmitted', false);
});

test('form diterima jika semua pertanyaan dijawab', function (string $optionLabel) {
    $this->seed([CriterionSeeder::class, CfUserOptionSeeder::class]);

    Livewire::test(RecommendationForm::class)
        ->set('answers', answerAllCriteriaWith($optionLabel))
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('isSubmitted', true)
        ->assertSee('Jawaban Anda sudah lengkap')
        ->assertSee($optionLabel);
})->with([
    'nilai terendah' => 'Tidak penting',
    'nilai tertinggi' => 'Sangat penting',
]);

test('jawaban tetap tersimpan saat pengguna kembali mengubahnya', function () {
    $this->seed([CriterionSeeder::class, CfUserOptionSeeder::class]);
    $answers = answerAllCriteriaWith('Penting');

    Livewire::test(RecommendationForm::class)
        ->set('answers', $answers)
        ->call('submit')
        ->call('editAnswers')
        ->assertSet('isSubmitted', false)
        ->assertSet('answers', $answers);
});

test('tombol ulangi mengosongkan semua jawaban', function () {
    $this->seed([CriterionSeeder::class, CfUserOptionSeeder::class]);

    Livewire::test(RecommendationForm::class)
        ->set('answers', answerAllCriteriaWith('Penting'))
        ->call('submit')
        ->call('resetAnswers')
        ->assertSet('isSubmitted', false)
        ->assertSet('answers', array_fill_keys(Criterion::pluck('id')->all(), null));
});

test('form memberi tahu jika data pertanyaan belum diisi', function () {
    $this->get(route('recommendation'))
        ->assertOk()
        ->assertSee('Pertanyaan belum tersedia');
});
