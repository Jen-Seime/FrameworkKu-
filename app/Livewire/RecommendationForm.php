<?php

namespace App\Livewire;

use App\Models\CfUserOption;
use App\Models\Criterion;
use Illuminate\Database\Eloquent\Collection;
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
     * Memeriksa kelengkapan jawaban sebelum hasil ditampilkan.
     *
     * Ranking framework belum dihitung di sini karena CertaintyFactorService
     * dan format hasilnya masih dikerjakan di branch feature/cf-logic.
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

    private function clearAnswers(): void
    {
        $this->answers = array_fill_keys($this->criteria->modelKeys(), null);
    }
}
