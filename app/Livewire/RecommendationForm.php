<?php

namespace App\Livewire;

use App\Models\CfUserOption;
use App\Models\Criterion;
use App\Models\ExpertValue;
use App\Models\Framework;
use App\Services\CertaintyFactorService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.public')]
#[Title('Rekomendasi')]
class RecommendationForm extends Component
{
    /**
     * Pilihan jawaban pengguna: ID kriteria => ID pilihan di tabel cf_user_options.
     *
     * @var array<int, int|string|null>
     */
    public array $answers = [];

    /**
     * Bahasa pemrograman yang dipilih untuk mempersempit hasil.
     *
     * @var list<string>
     */
    public array $languages = [];

    #[Locked]
    public bool $isSubmitted = false;

    public function mount(): void
    {
        $this->clearAnswers();
    }

    /**
     * @return Collection<int, Criterion>
     */
    #[Computed]
    public function criteria(): Collection
    {
        return Criterion::query()->orderBy('sort_order')->get();
    }

    /**
     * @return Collection<int, CfUserOption>
     */
    #[Computed]
    public function options(): Collection
    {
        return CfUserOption::query()->orderBy('sort_order')->get();
    }

    /**
     * Ranking dari CertaintyFactorService, atau null selama perhitungannya belum tersedia.
     *
     * Format ini masih usulan dan perlu disepakati dengan pengelola feature/cf-logic:
     * calculate(array<int, float> $answers) menerima ID kriteria => CF user, lalu
     * mengembalikan semua framework terurut dari CF tertinggi tanpa pembulatan.
     *
     * @return SupportCollection<int, array{framework: Framework, cf: float, percentage: float}>|null
     */
    #[Computed]
    public function ranking(): ?SupportCollection
    {
        $service = app(CertaintyFactorService::class);

        if (! $this->isSubmitted || ! method_exists($service, 'calculate')) {
            return null;
        }

        $certaintyFactors = $this->criteria
            ->mapWithKeys(fn (Criterion $criterion): array => [$criterion->id => $this->answerValue($criterion->id)])
            ->all();

        $ranking = collect($service->calculate($certaintyFactors))->values();
        Collection::make($ranking->pluck('framework'))->loadMissing('expertValues');

        return $ranking;
    }

    /**
     * @return SupportCollection<int, array{framework: Framework, cf: float, percentage: float}>
     */
    #[Computed]
    public function filteredRanking(): SupportCollection
    {
        $languages = $this->availableLanguages->intersect($this->languages);

        if ($languages->isEmpty()) {
            return $this->ranking;
        }

        return $this->ranking
            ->filter(fn (array $result): bool => $languages->contains($result['framework']->language))
            ->values();
    }

    /**
     * @return SupportCollection<int, string>
     */
    #[Computed]
    public function availableLanguages(): SupportCollection
    {
        return $this->ranking->map(fn (array $result): string => $result['framework']->language)->unique()->sort()->values();
    }

    #[Computed]
    public function hasNoPreference(): bool
    {
        return (float) $this->ranking->max('percentage') === 0.0;
    }

    /**
     * Jumlah desimal terkecil (2 sampai 6) yang membuat setiap persentase terlihat berbeda.
     */
    #[Computed]
    public function percentageDecimals(): int
    {
        $percentages = $this->ranking->pluck('percentage')->unique();

        for ($decimals = 2; $decimals < 6; $decimals++) {
            $formatted = $percentages->map(fn (float $percentage): string => number_format($percentage, $decimals));

            if ($formatted->unique()->count() === $percentages->count()) {
                return $decimals;
            }
        }

        return 6;
    }

    /**
     * Maksimal tiga kriteria yang paling mendukung framework, diurutkan dari jawaban terpenting lalu nilai pakar tertinggi.
     * Hanya kriteria yang jawabannya paling banyak satu tingkat (0,2) di bawah jawaban terpenting pengguna.
     *
     * @return SupportCollection<int, array{criterion: string, answer: string, expertValue: float, isHighest: bool}>
     */
    public function reasonsFor(Framework $framework): SupportCollection
    {
        $expertValues = $this->ranking->flatMap(fn (array $result): Collection => $result['framework']->expertValues);

        $highestAnswer = $this->criteria->max(fn (Criterion $criterion): float => $this->answerValue($criterion->id));
        $minimumAnswer = max(0.1, round($highestAnswer - 0.2, 1));

        return $framework->expertValues
            ->filter(fn (ExpertValue $value): bool => $this->answerValue($value->criterion_id) >= $minimumAnswer)
            ->sort(fn (ExpertValue $first, ExpertValue $second): int => [$this->answerValue($second->criterion_id), (float) $second->cf_pakar]
                <=> [$this->answerValue($first->criterion_id), (float) $first->cf_pakar])
            ->take(3)
            ->map(fn (ExpertValue $value): array => [
                'criterion' => $this->criteria->find($value->criterion_id)->name,
                'answer' => $this->options->find($this->answers[$value->criterion_id])->label,
                'expertValue' => (float) $value->cf_pakar,
                'isHighest' => (float) $value->cf_pakar >= (float) $expertValues->where('criterion_id', $value->criterion_id)->max('cf_pakar'),
            ])
            ->toBase()
            ->values();
    }

    /**
     * Memeriksa kelengkapan jawaban sebelum hasil ditampilkan.
     */
    public function submit(): void
    {
        if ($this->criteria->isEmpty() || $this->options->isEmpty()) {
            return;
        }

        $this->withValidator(function (Validator $validator): void {
            $validator->after(function (Validator $validator): void {
                $firstInvalidField = $validator->errors()->keys()[0] ?? null;

                if ($firstInvalidField !== null) {
                    $this->dispatch('answers-incomplete', criterionId: (int) str($firstInvalidField)->after('answers.')->toString());
                }
            });
        })->validate();

        $this->isSubmitted = true;
    }

    public function editAnswers(): void
    {
        $this->isSubmitted = false;
    }

    public function resetAnswers(): void
    {
        $this->clearAnswers();
        $this->reset('languages');
        $this->resetValidation();
        $this->isSubmitted = false;
    }

    public function render(): View
    {
        return view('livewire.recommendation-form');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        return $this->criteria
            ->mapWithKeys(fn (Criterion $criterion): array => [
                "answers.{$criterion->id}" => ['required', Rule::in($this->options->modelKeys())],
            ])
            ->all();
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'answers.*.required' => 'Pilih satu jawaban untuk pertanyaan ini.',
            'answers.*.in' => 'Jawaban ini tidak tersedia. Pilih salah satu dari daftar.',
        ];
    }

    private function answerValue(int $criterionId): float
    {
        return (float) $this->options->find($this->answers[$criterionId] ?? null)?->value;
    }

    private function clearAnswers(): void
    {
        $this->answers = array_fill_keys($this->criteria->modelKeys(), null);
    }
}
