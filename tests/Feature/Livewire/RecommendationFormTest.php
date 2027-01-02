<?php

use App\Livewire\RecommendationForm;
use App\Models\CfUserOption;
use App\Models\Criterion;
use App\Models\Framework;
use App\Services\CertaintyFactorService;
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

/**
 * @param  array<string, float>  $percentages
 */
function fakeRanking(array $percentages): CertaintyFactorService
{
    $service = new class($percentages) extends CertaintyFactorService
    {
        /** @var array<int, float> */
        public array $receivedAnswers = [];

        /** @param  array<string, float>  $percentages */
        public function __construct(private array $percentages) {}

        /**
         * @param  array<int, float>  $answers
         * @return list<array{framework: Framework, cf: float, percentage: float}>
         */
        public function calculate(array $answers): array
        {
            $this->receivedAnswers = $answers;

            return collect($this->percentages)->map(fn (float $percentage, string $name): array => [
                'framework' => Framework::where('name', $name)->firstOrFail(),
                'cf' => $percentage / 100,
                'percentage' => $percentage,
            ])->values()->all();
        }
    };
    app()->instance(CertaintyFactorService::class, $service);

    return $service;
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

test('ringkasan jawaban ditampilkan selama perhitungan belum tersedia', function (string $optionLabel) {
    $this->seed([CriterionSeeder::class, CfUserOptionSeeder::class]);
    app()->instance(CertaintyFactorService::class, new stdClass);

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

test('hasil menampilkan ranking dengan peringkat pertama sebagai rekomendasi utama', function () {
    $this->seed();
    $service = fakeRanking(['Laravel' => 99.137, 'Django' => 98.412, 'Spring Boot' => 97.972]);
    $answers = answerAllCriteriaWith('Penting');

    Livewire::test(RecommendationForm::class)
        ->set('answers', $answers)
        ->call('submit')
        ->assertSee('Laravel paling cocok untuk proyek Anda')
        ->assertSeeInOrder(['Peringkat framework', 'Laravel', '99,14%', 'Django', '98,41%', 'Spring Boot', '97,97%']);
    expect($service->receivedAnswers)->toBe(array_fill_keys(Criterion::orderBy('sort_order')->pluck('id')->all(), 0.8));
});

test('hasil menjelaskan alasan dari jawaban terpenting pengguna', function () {
    $this->seed();
    fakeRanking(['Laravel' => 99.1, 'Spring Boot' => 97.9]);
    $answers = answerAllCriteriaWith('Tidak penting');
    $veryImportant = CfUserOption::where('label', 'Sangat penting')->firstOrFail()->id;
    $answers[Criterion::where('code', 'BM')->firstOrFail()->id] = $veryImportant;
    $answers[Criterion::where('code', 'K')->firstOrFail()->id] = CfUserOption::where('label', 'Penting')->firstOrFail()->id;
    $answers[Criterion::where('code', 'ED')->firstOrFail()->id] = CfUserOption::where('label', 'Kurang penting')->firstOrFail()->id;

    $component = Livewire::test(RecommendationForm::class)->set('answers', $answers)->call('submit');

    $reasons = $component->instance()->reasonsFor(Framework::where('name', 'Laravel')->firstOrFail());
    expect($reasons->all())->toBe([
        ['criterion' => 'Biaya Maintenance', 'answer' => 'Sangat penting', 'expertValue' => 0.8, 'isHighest' => true],
        ['criterion' => 'Keamanan', 'answer' => 'Penting', 'expertValue' => 0.76, 'isHighest' => false],
    ]);
});

test('desimal persentase bertambah jika nilainya hampir sama', function () {
    $this->seed();
    fakeRanking(['Spring Boot' => 99.999871, 'ASP.NET Core' => 99.999735]);

    Livewire::test(RecommendationForm::class)
        ->set('answers', answerAllCriteriaWith('Sangat penting'))
        ->call('submit')
        ->assertSee('99,9999%')
        ->assertSee('99,9997%')
        ->assertSee('Selisihnya tipis');
});

test('peringatan selisih tipis tidak muncul jika jaraknya satu poin persen atau lebih', function () {
    $this->seed();
    fakeRanking(['Laravel' => 80.0, 'Django' => 79.0]);

    Livewire::test(RecommendationForm::class)
        ->set('answers', answerAllCriteriaWith('Penting'))
        ->call('submit')
        ->assertSee('Laravel paling cocok')
        ->assertDontSee('Selisihnya tipis');
});

test('filter bahasa mempersempit ranking dan menyebut peringkat pertama tanpa filter', function () {
    $this->seed();
    fakeRanking(['Spring Boot' => 90.0, 'Laravel' => 80.0, 'Django' => 70.0]);

    $component = Livewire::test(RecommendationForm::class)
        ->set('answers', answerAllCriteriaWith('Penting'))
        ->call('submit')
        ->set('languages', ['Python', 'PHP'])
        ->assertSee('Laravel paling cocok untuk proyek Anda')
        ->assertSee('Menampilkan 2 dari 3 framework.')
        ->assertSee('Tanpa pilihan bahasa, peringkat pertama adalah Spring Boot.');
    expect($component->instance()->filteredRanking->pluck('framework.name')->all())->toBe(['Laravel', 'Django']);
});

test('filter bahasa yang tidak dikenal menampilkan semua framework', function () {
    $this->seed();
    fakeRanking(['Spring Boot' => 90.0, 'Laravel' => 80.0]);

    Livewire::test(RecommendationForm::class)
        ->set('answers', answerAllCriteriaWith('Penting'))
        ->call('submit')
        ->set('languages', ['COBOL'])
        ->assertSee('Menampilkan 2 dari 2 framework.');
});

test('tidak ada framework yang direkomendasikan jika semua jawaban tidak penting', function () {
    $this->seed();
    fakeRanking(['Spring Boot' => 0.0, 'Laravel' => 0.0]);

    Livewire::test(RecommendationForm::class)
        ->set('answers', answerAllCriteriaWith('Tidak penting'))
        ->call('submit')
        ->assertSee('Belum ada framework yang lebih unggul')
        ->assertDontSee('paling cocok');
});
